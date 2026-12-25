#!/bin/bash
# Runs the tests and makes dist/gesloten-dagen-<version>.zip and dist/version.txt.
set -euo pipefail
cd "$(dirname "$0")"
slug=gesloten-dagen
version=$(sed -n 's/^ \* Version: *//p' "$slug.php" | tr -d '\r')
[[ "$version" =~ ^[0-9]+\.[0-9]+\.[0-9]+$ ]] || { echo "No valid version in $slug.php"; exit 1; }
grep -q "^ \* v$version " "$slug.php" || { echo "Add v$version to the changelog in $slug.php first."; exit 1; }
php -l "$slug.php" >/dev/null
php tests/test.php
rm -rf dist
mkdir -p "dist/$slug"
cp "$slug.php" "dist/$slug/"
(cd dist && zip -qr "$slug-$version.zip" "$slug" && rm -r "$slug")
echo "$version" > dist/version.txt
echo "Built dist/$slug-$version.zip"
