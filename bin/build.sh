#!/usr/bin/env bash
# Check the PHP, then make the two zips WordPress installs from. Output: dist/
set -euo pipefail
cd "$(dirname "$0")/.."

find prowebcare prowebcare-child -name '*.php' -print0 | xargs -0 -n1 php -l > /dev/null

mkdir -p dist
for theme in prowebcare prowebcare-child; do
	rm -rf "dist/$theme" "dist/$theme.zip"
	cp -r "$theme" dist/
	find "dist/$theme" \( -name '.*' -o -name '*.bak' -o -name '*.orig' -o -name '*.sw?' -o -name '*~' \) -type f -delete
	cp LICENSE "dist/$theme/LICENSE"
	(cd dist && zip -qrX "$theme.zip" "$theme" && rm -r "$theme")
done
ls -l dist
