#!/usr/bin/env bash
set -euo pipefail

plugin_root="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
plugin_version="$(sed -n 's/^ \* Version: //p' "$plugin_root/assistmyshop.php" | head -1)"
plugin_slug="pryvus-assist-my-shop-conversational-product-search"
output_dir="${1:-$plugin_root/dist}"

if [[ $# -gt 1 ]]; then
  echo "Usage: $0 [output_dir]" >&2
  exit 1
fi

if [[ ! "$plugin_version" =~ ^[0-9]+(\.[0-9]+)+$ ]]; then
  echo "Invalid plugin version: $plugin_version" >&2
  exit 1
fi

mkdir -p "$output_dir"
output_dir="$(cd "$output_dir" && pwd)"
build_dir="$(mktemp -d)"
trap 'rm -rf "$build_dir"' EXIT

package_dir="$build_dir/$plugin_slug"
mkdir -p "$package_dir"
cp "$plugin_root/assistmyshop.php" "$plugin_root/assistmyshop-autoloader.php" "$plugin_root/readme.txt" "$package_dir/"
cp -R "$plugin_root/includes" "$plugin_root/templates" "$plugin_root/assets" "$plugin_root/languages" "$package_dir/"

with_translations="$output_dir/$plugin_slug-$plugin_version-with-translations.zip"
without_translations="$output_dir/$plugin_slug-$plugin_version-without-translations.zip"

rm -f "$with_translations" "$without_translations"
(cd "$build_dir" && zip -qr "$with_translations" "$plugin_slug")

rm -rf "$package_dir/languages"
mkdir "$package_dir/languages"
(cd "$build_dir" && zip -qr "$without_translations" "$plugin_slug")

echo "$with_translations"
echo "$without_translations"
