#!/usr/bin/env bash
# Install official Persian language packs in the isolated staging container.
set -euo pipefail

temp=$(mktemp -d)
trap 'rm -rf -- "$temp"' EXIT

read -r core woo < <(docker exec -u www-data baha-wp php -r '
    require "/var/www/html/wp-load.php";
    echo $wp_version, " ", WC_VERSION, PHP_EOL;
')

install_pack() {
    local type=$1 version=$2 destination=$3 package
    local query="version=$version"
    if [[ $type == plugins ]]; then
        query="$query&slug=woocommerce"
    fi

    curl -fsS --max-time 20 "https://api.wordpress.org/translations/$type/1.0/?$query" -o "$temp/$type.json" || return 1
    package=$(python3 - "$temp/$type.json" <<'PY'
import json
import sys
from urllib.parse import urlparse

with open(sys.argv[1], encoding="utf-8") as stream:
    translations = json.load(stream).get("translations", [])
for translation in translations:
    url = translation.get("package", "")
    target = urlparse(url)
    if translation.get("language") == "fa_IR" and target.scheme == "https" and target.netloc == "downloads.wordpress.org":
        print(url)
        break
else:
    sys.exit("No official fa_IR language pack was returned for this version.")
PY
    ) || return 1
    curl -fsSL --proto '=https' --proto-redir '=https' --max-time 30 "$package" -o "$temp/$type.zip" || return 1
    mkdir -p "$temp/$type" || return 1
    unzip -oq "$temp/$type.zip" -d "$temp/$type" || return 1
    docker exec -u www-data baha-wp mkdir -p "$destination" || return 1
    tar -C "$temp/$type" -cf - . | docker exec -i -u www-data baha-wp tar -C "$destination" -xf - || return 1
    echo "Installed fa_IR language pack for $type $version."
}

languages=/var/www/html/wp-content/languages
failed=0
if docker exec baha-wp test -f "$languages/fa_IR.mo" || install_pack core "$core" "$languages"; then
    docker exec -u www-data baha-wp php -r '
        require "/var/www/html/wp-load.php";
        update_option( "WPLANG", "fa_IR" );
        if ( "fa_IR" !== get_option( "WPLANG" ) ) {
            exit( 1 );
        }
    ' || failed=1
else
    failed=1
fi

if ! docker exec baha-wp test -f "$languages/plugins/woocommerce-fa_IR.mo"; then
    install_pack plugins "$woo" "$languages/plugins" || failed=1
fi
exit "$failed"
