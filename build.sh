#!/bin/bash
# Runs the tests and makes the zip, version.txt and changelog.txt in dist/.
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
# The changelog entry of this version: title, then one "- " line per item (tags removed, wrapped lines joined)
awk -v start=" * v$version " '
  index($0, start) == 1 { on = 1; print substr($0, 4); print ""; next }
  !on { next }
  /^ \*[ \r]*$/ { exit }
  { sub(/^ \* */, ""); sub(/\r$/, "") }
  /^\[[A-Z]+\]/ { if (item) print "- " item; sub(/^\[[A-Z]+\] */, ""); item = $0; next }
  { item = item " " $0 }
  END { if (item) print "- " item }
' "$slug.php" > dist/changelog.txt
grep -q "^- " dist/changelog.txt || { echo "The v$version changelog entry has no [TAG] items."; exit 1; }
echo "Built dist/$slug-$version.zip"
