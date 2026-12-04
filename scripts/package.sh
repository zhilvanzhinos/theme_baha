#!/usr/bin/env bash
set -euo pipefail

root=$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")/.." && pwd)
output=$(realpath -m -- "${1:-$root/dist}")
version=$(awk '/^Version: / {print $2}' "$root/style.css")
if [[ ! $version =~ ^[0-9]+\.[0-9]+\.[0-9]+$ ]]; then
    echo "style.css must declare Version: X.Y.Z" >&2
    exit 1
fi
if [[ -n ${GITHUB_REF_NAME:-} && ${GITHUB_REF_TYPE:-} == tag && $GITHUB_REF_NAME != "v$version" ]]; then
    echo "Tag $GITHUB_REF_NAME does not match style.css version $version" >&2
    exit 1
fi

stage=$(mktemp -d)
trap 'rm -rf -- "$stage"' EXIT
mkdir -p "$stage/theme_baha" "$output"
cp -R "$root"/{assets,inc,template-parts,style.css,functions.php,header.php,footer.php,index.php,front-page.php} "$stage/theme_baha/"
(cd "$stage" && zip -q -r theme_baha.zip theme_baha)
mv -- "$stage/theme_baha.zip" "$output/theme_baha.zip"
echo "$output/theme_baha.zip"
