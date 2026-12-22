#!/bin/sh
set -eu
mkdir -p dist
stage=$(mktemp -d)
trap 'rm -rf "$stage"' EXIT
mkdir "$stage/plandalf"
cp -R action.php syntax.php Markup.php conf lang style.css plugin.info.txt LICENSE README.md CHANGELOG.md logo.png toolbar.png "$stage/plandalf"
archive="$PWD/dist/plandalf-1.0.0.zip"
(cd "$stage" && zip -Xqr release.zip plandalf)
mv "$stage/release.zip" "$archive"
