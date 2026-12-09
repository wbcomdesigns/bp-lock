# What's new in 2.4.2

2.4.2 lets translations from WordPress.org load for the plugin.

## Translations

- **Language packs from translate.wordpress.org now load.** The plugin uses `lock-my-bp`, its WordPress.org slug, as its text domain. Before 2.4.2 it used `bp-lock`, so WordPress.org language packs for the plugin were never applied.
- **Nothing else changes.** Your settings, protected URLs and login limits are kept as they are.

## Retest after updating

1. Go to **Settings > General** and set the site language to one that has a translation on translate.wordpress.org, then go to **Dashboard > Updates** and update translations.
2. Open the plugin's settings screen and the members-only screen while logged out: the plugin's text appears in that language.
