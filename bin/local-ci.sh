#!/usr/bin/env bash
# Local CI for Private Community for BuddyPress. Exit 1 on any failure.
set -uo pipefail
cd "$(dirname "$0")/.."
fail=0
step() { printf '\n== %s\n' "$1"; }
bad() { echo "FAIL: $1"; fail=1; }

step "PHP lint"
while IFS= read -r f; do php -l "$f" >/dev/null || bad "lint $f"; done < <(find . -name '*.php' -not -path './vendor/*' -not -path './dist/*')

step "WPCS"
vendor/bin/phpcs -q || bad "WPCS"

step "PHPStan"
vendor/bin/phpstan analyse --no-progress --memory-limit=1G || bad "PHPStan"

step "Version triangulation"
hv=$(grep -m1 -E '^\s*\*\s*Version:' bp-lock.php | awk '{print $NF}')
cv=$(grep -m1 "define( 'BPLOCK_PLUGIN_VERSION'" bp-lock.php | grep -oE "[0-9]+\.[0-9]+\.[0-9]+")
rv=$(grep -m1 -i 'Stable tag' readme.txt | tr -d '\r' | awk '{print $NF}')
echo "header=$hv const=$cv readme=$rv"
[ "$hv" = "$cv" ] && [ "$cv" = "$rv" ] || bad "version mismatch"

step "No inline <script>/<style> in PHP"
grep -rln '<script\|<style' --include='*.php' bp-lock.php includes public && bad "inline script/style"

step "i18n: POT"
if command -v wp >/dev/null; then
	out=$(wp i18n make-pot . languages/lock-my-bp.pot --domain=lock-my-bp --exclude=vendor,dist,bin,docs,audit,tests 2>&1)
	echo "$out" | grep -qi warning && { echo "$out"; bad "make-pot warnings"; }
else
	echo "wp-cli not found - skipped"
fi

[ $fail -eq 0 ] && echo -e "\nALL CHECKS PASSED" || echo -e "\nCHECKS FAILED"
exit $fail
