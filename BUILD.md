# Build

No Node build step: the front-end CSS and JS ship as written.

```bash
composer install          # dev tools: PHPCS, PHPStan
bin/local-ci.sh           # lint, WPCS, PHPStan, version check, POT
bin/build-release.sh      # runs local CI, then dist/bp-lock-<version>.zip
```

- Translations: `wp i18n make-pot . languages/bp-lock.pot --domain=bp-lock --exclude=vendor,dist,bin,docs,audit,tests` (run by local CI).
- The zip is built with `git archive` from the committed tree, minus every path in `.distignore`, so uncommitted files never ship.
