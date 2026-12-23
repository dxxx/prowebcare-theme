#!/usr/bin/env bash
# Make a renamed child theme for one site. Output: dist/<slug>.zip
# Run it again after editing dist/<slug>: it only packs the folder anew.
# Use:  bash bin/new-site.sh acme-site "Acme"
set -euo pipefail
cd "$(dirname "$0")/.."

slug=${1:-}
name=${2:-}
if ! [[ $slug =~ ^[a-z][a-z0-9]*(-[a-z0-9]+)+$ ]] || ! [[ $name =~ ^[[:alnum:]\ .\&\'-]+$ ]]; then
	echo 'Use: bash bin/new-site.sh <slug-with-a-dash> "<Site name>"' >&2
	exit 1
fi

out="dist/$slug"

pack() {
	php -l "$out/functions.php" > /dev/null
	php -l "$out/site.php" > /dev/null
	(cd dist && rm -f "$slug.zip" && zip -qrX "$slug.zip" "$slug" -x '*/.*')
}

if [[ -d $out ]]; then
	pack
	echo "Packed $out again into $out.zip."
	exit
fi

mkdir -p dist
cp -r prowebcare-child "$out"
cp LICENSE "$out/LICENSE"

SLUG=$slug NAME=$name perl -pi -e '
	s/^(Theme Name:\s+).*/$1$ENV{NAME}/;
	s/^(Version:\s+).*/${1}1.0.0/;
	s/^(Description:\s+).*/$1Child theme of ProWebCare for $ENV{NAME}./;
	s/prowebcare-child/$ENV{SLUG}/g;
	($f = $ENV{SLUG}) =~ tr/-/_/;
	s/prowebcare_child/$f/g;
' "$out/style.css" "$out/functions.php"

pack
echo "Made $out and $out.zip. Next: fill in $out/site.php, then run this again to pack it."
