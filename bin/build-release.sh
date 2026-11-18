#!/usr/bin/env bash
# Build dist/bp-lock-<version>.zip from the committed tree (git archive), minus .distignore.
set -euo pipefail
cd "$(dirname "$0")/.."
slug=bp-lock
bin/local-ci.sh
version=$(grep -m1 -E '^\s*\*\s*Version:' bp-lock.php | awk '{print $NF}')
rm -rf dist && mkdir -p "dist/$slug"
git archive HEAD | tar -x -C "dist/$slug"
while IFS= read -r rule; do
	rule=${rule#/}
	[ -z "$rule" ] && continue
	# shellcheck disable=SC2086
	( cd "dist/$slug" && rm -rf -- $rule )
done < .distignore
( cd dist && zip -qr "$slug-$version.zip" "$slug" )
leaks=$(unzip -l "dist/$slug-$version.zip" | grep -iE '/(audit|bin|docs|tests|vendor|node_modules)/|CLAUDE|\.md$' || true)
[ -z "$leaks" ] || { echo "Zip contains dev files:"; echo "$leaks"; exit 1; }
echo "Built dist/$slug-$version.zip"
