#!/usr/bin/env bash
# Check the PHP, then make the two zips WordPress installs from. Output: dist/
set -euo pipefail
cd "$(dirname "$0")/.."

find prowebcare prowebcare-child -name '*.php' -print0 | xargs -0 -n1 php -l > /dev/null

rm -rf dist
mkdir dist
for theme in prowebcare prowebcare-child; do
	cp -r "$theme" dist/
	cp LICENSE "dist/$theme/LICENSE"
	(cd dist && zip -qrX "$theme.zip" "$theme" && rm -r "$theme")
done
ls -l dist
