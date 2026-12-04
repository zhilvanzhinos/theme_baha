#!/usr/bin/env bash
# Install and activate official Dokan Lite only on the local staging site.
set -euo pipefail

temp=$(mktemp -d)
trap 'rm -rf -- "$temp"' EXIT
if ! docker exec baha-wp test -f /var/www/html/wp-content/plugins/dokan-lite/dokan.php; then
    curl -fsSL 'https://github.com/getdokan/dokan/releases/download/v5.3.8/dokan-lite.zip' -o "$temp/dokan-lite.zip"
    printf '%s  %s\n' 3ca0c7d63a65f7b4d42316a8467d8ac4255ed4bccaffbcccea6e75cddc66c6de "$temp/dokan-lite.zip" | sha256sum -c -
    unzip -q "$temp/dokan-lite.zip" -d "$temp"
    tar -C "$temp" -cf - dokan-lite | docker exec -i -u www-data baha-wp tar -C /var/www/html/wp-content/plugins -xf -
fi

docker exec -i -u www-data baha-wp php <<'PHP'
<?php
// The staging image serves requests with Apache, while PHP CLI has no server signature.
$_SERVER['SERVER_SOFTWARE'] = 'Apache';
require '/var/www/html/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';
require_once ABSPATH . 'wp-admin/includes/misc.php';
wp_set_current_user( 1 );
$result = activate_plugin( 'dokan-lite/dokan.php' );
if ( is_wp_error( $result ) ) {
    fwrite( STDERR, $result->get_error_message() . PHP_EOL );
    exit( 1 );
}
if ( ! get_option( 'permalink_structure' ) ) {
    global $wp_rewrite;
    $wp_rewrite->set_permalink_structure( '/%postname%/' );
}
flush_rewrite_rules( false );
if ( ! save_mod_rewrite_rules() ) {
    fwrite( STDERR, 'Unable to configure the Apache rewrite rules for local staging.' . PHP_EOL );
    exit( 1 );
}
echo 'Dokan Lite is active on local staging.', PHP_EOL;
PHP
