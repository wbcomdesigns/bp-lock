#!/usr/bin/env bash
# Build dist/lock-my-bp-<version>.zip (folder = WordPress.org slug) from the committed tree (git archive), minus .distignore.
set -euo pipefail
cd "$(dirname "$0")/.."
slug=lock-my-bp
main=bp-lock.php
bin/local-ci.sh
version=$(grep -m1 -E '^\s*\*\s*Version:' "$main" | awk '{print $NF}')
rm -rf dist && mkdir -p "dist/$slug"
git archive HEAD | tar -x -C "dist/$slug"
while IFS= read -r rule; do
	rule=${rule#/}
	[ -z "$rule" ] && continue
	# shellcheck disable=SC2086
	( cd "dist/$slug" && rm -rf -- $rule )
done < .distignore
# Deflate every entry: a PHP file stored uncompressed trips the store's upload firewall.
( cd dist && python3 -I -c 'import os,sys,zipfile
out,top=sys.argv[1],sys.argv[2]
with zipfile.ZipFile(out,"w",zipfile.ZIP_DEFLATED,compresslevel=9) as z:
    for r,d,f in os.walk(top):
        d.sort()
        for n in sorted(f): z.write(os.path.join(r,n))' "$slug-$version.zip" "$slug" )
zip="dist/$slug-$version.zip"
# --- WordPress.org folder lock (Wbcom standard - do not edit) ----------------------
entries=$(unzip -Z1 "$zip")   # read the whole list once: no early-exit pipe, safe under pipefail
top=${entries%%/*}
[ "$top" = "$slug" ] || { echo "Zip folder '$top' is not the WordPress.org slug '$slug'"; exit 1; }
grep -qx "$slug/$main" <<<"$entries" || { echo "Main file $slug/$main missing from zip"; exit 1; }
[ "$(LC_ALL=C grep -a -c '<?php' "$zip" || true)" = 0 ] || { echo "Zip has plain-text PHP (upload firewall)"; exit 1; }
# -----------------------------------------------------------------------------------
leaks=$(unzip -l "dist/$slug-$version.zip" | grep -iE '/(audit|bin|docs|tests|vendor|node_modules)/|CLAUDE|\.md$' || true)
[ -z "$leaks" ] || { echo "Zip contains dev files:"; echo "$leaks"; exit 1; }
echo "Built dist/$slug-$version.zip"
