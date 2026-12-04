#!/usr/bin/env bash
set -euo pipefail

plugin_root="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
plugin_version="$(sed -n 's/^ \* Version: //p' "$plugin_root/ams.php" | head -1)"
output_dir="${1:-$plugin_root/dist}"

if [[ ! "$plugin_version" =~ ^[0-9]+(\.[0-9]+)+$ ]]; then
  echo "Invalid plugin version: $plugin_version" >&2
  exit 1
fi

mkdir -p "$output_dir"
output_dir="$(cd "$output_dir" && pwd)"
build_dir="$(mktemp -d)"
trap 'rm -rf "$build_dir"' EXIT

package_dir="$build_dir/assist-my-shop"
mkdir -p "$package_dir"
cp "$plugin_root/ams.php" "$plugin_root/psr0.php" "$plugin_root/readme.txt" "$package_dir/"
cp -R "$plugin_root/includes" "$plugin_root/templates" "$plugin_root/assets" "$plugin_root/languages" "$package_dir/"

zip_file="$output_dir/assist-my-shop-$plugin_version.zip"
(cd "$build_dir" && zip -qr "$zip_file" assist-my-shop)
echo "$zip_file"
