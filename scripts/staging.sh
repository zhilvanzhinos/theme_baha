#!/usr/bin/env bash
# Isolated local WordPress and WooCommerce for development.
set -euo pipefail

root=$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")/.." && pwd)
state=${BAHA_STAGING_DIR:-/workspace/scratch/baha-staging}
port=${BAHA_STAGING_PORT:-3000}
wp_image=wordpress@sha256:5514072bf6fadd563e98959724880fbc0afb99455a8644e878d373aabf7706d5
db_image=mariadb@sha256:221c31c85c2243416cd7067326bc803694243bcf1d1edd3e655bee3e3124a476
woo_version=11.3.1
woo_hash=8fe15ed36796eefd8aebc84363520ea10b95e034071353ba3e4773333f09f278
mkdir -p "$state"
if [[ ! -s $state/password ]]; then
    (umask 077; openssl rand -hex 24 > "$state/password")
fi
password=$(< "$state/password")
temp=$(mktemp -d)
trap 'rm -rf -- "$temp"' EXIT

docker network inspect baha-staging >/dev/null 2>&1 || docker network create baha-staging >/dev/null
if docker container inspect baha-db >/dev/null 2>&1; then
    docker start baha-db >/dev/null
else
    docker run -d --name baha-db --network baha-staging -v baha-db:/var/lib/mysql \
        -e MARIADB_DATABASE=wordpress -e MARIADB_USER=wordpress -e MARIADB_PASSWORD="$password" \
        -e MARIADB_RANDOM_ROOT_PASSWORD=yes "$db_image" >/dev/null
fi
if docker container inspect baha-wp >/dev/null 2>&1; then
    docker start baha-wp >/dev/null
else
    docker run -d --name baha-wp --network baha-staging -p "127.0.0.1:$port:80" -v baha-wp:/var/www/html \
        -e WORDPRESS_DB_HOST=baha-db -e WORDPRESS_DB_USER=wordpress \
        -e WORDPRESS_DB_PASSWORD="$password" -e WORDPRESS_DB_NAME=wordpress "$wp_image" >/dev/null
fi

url="http://127.0.0.1:$port"
for attempt in {1..45}; do
    if curl --noproxy 127.0.0.1 -fsS -o /dev/null "$url/wp-admin/install.php"; then
        break
    fi
    if [[ $attempt == 45 ]]; then
        echo 'WordPress failed to become ready.' >&2
        exit 1
    fi
    sleep 2
done

if ! docker exec baha-wp test -f /var/www/html/wp-content/plugins/woocommerce/woocommerce.php; then
    curl -fsSL "https://github.com/woocommerce/woocommerce/releases/download/$woo_version/woocommerce.zip" -o "$temp/woocommerce.zip"
    printf '%s  %s\n' "$woo_hash" "$temp/woocommerce.zip" | sha256sum -c -
    unzip -q "$temp/woocommerce.zip" -d "$temp"
    tar -C "$temp" -cf - woocommerce | docker exec -i -u www-data baha-wp tar -C /var/www/html/wp-content/plugins -xf -
fi

bash "$root/scripts/package.sh" "$temp"
unzip -q "$temp/theme_baha.zip" -d "$temp"
tar -C "$temp" -cf - theme_baha | docker exec -i -u www-data baha-wp tar -C /var/www/html/wp-content/themes -xf -
docker exec -i -u www-data -e BAHA_STAGING_URL="$url" -e BAHA_STAGING_PASSWORD="$password" baha-wp php <<'PHP'
<?php
$url = getenv( 'BAHA_STAGING_URL' );
$_SERVER['HTTP_HOST'] = parse_url( $url, PHP_URL_HOST ) . ':' . parse_url( $url, PHP_URL_PORT );
$_SERVER['REQUEST_URI'] = '/wp-admin/install.php';
define( 'WP_INSTALLING', true );
require '/var/www/html/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/upgrade.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';
if ( ! is_blog_installed() ) {
    wp_install( 'باها', 'baha-admin', 'admin@example.test', false, '', getenv( 'BAHA_STAGING_PASSWORD' ) );
    update_option( 'blogdescription', '' );
}
update_option( 'siteurl', $url );
update_option( 'home', $url );
update_option( 'WPLANG', 'fa_IR' );
update_option( 'woocommerce_coming_soon', 'no' );
switch_theme( 'theme_baha' );
if ( ! is_plugin_active( 'woocommerce/woocommerce.php' ) ) {
    $result = activate_plugin( 'woocommerce/woocommerce.php' );
    if ( is_wp_error( $result ) ) {
        fwrite( STDERR, $result->get_error_message() . PHP_EOL );
        exit( 1 );
    }
    if ( class_exists( 'WC_Install' ) ) {
        WC_Install::create_pages();
    }
}
PHP
if ! docker exec baha-wp sh -c 'test -f /var/www/html/wp-content/languages/fa_IR.mo && test -f /var/www/html/wp-content/languages/plugins/woocommerce-fa_IR.mo'; then
    bash "$root/scripts/staging-persian.sh" || echo 'Persian packages are pending. See README.md for the required WordPress.org access.' >&2
fi
echo "WordPress: $url"
echo "Local admin: baha-admin. Password file: $state/password"
