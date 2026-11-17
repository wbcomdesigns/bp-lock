# Getting started

Private Community for BuddyPress locks your site for logged-out visitors. You choose whether that means a few areas or the whole site, and what visitors see instead.

## Requirements

| | |
|---|---|
| WordPress | 5.9 or newer |
| PHP | 7.4 or newer |
| BuddyPress | Required. The plugin deactivates itself if BuddyPress is not active. |

## Install

1. Upload the plugin to `/wp-content/plugins/`, or install it from the Plugins screen.
2. Activate **Wbcom Designs - Private Community for BuddyPress**.
3. Open **WB Plugins → Private Community** in the admin sidebar.

> The settings live under **WB Plugins**, not under Settings. WB Plugins is a shared menu used by all Wbcom plugins, so you will find Private Community alongside any other Wbcom plugins you run.

## Choose a mode

The plugin has two modes. Pick one; Full Protection overrides Partial Protection when both are configured.

### Partial Protection

Keeps your site public and locks the parts you name. Use it for a public marketing site with a members-only community area.

1. Open the **Partial Protection** tab.
2. Tick the BuddyPress components to lock (Members, Groups, Activity and so on).
3. Optionally add URL rules, one per line, to lock individual pages or whole sections.
4. Save.

### Full Protection

Locks the entire site and lets you list the pages that stay public. Use it for an intranet, a paid community, or a private group site.

1. Open the **Full Protection** tab.
2. Turn on the site-wide lock.
3. Add the URLs that must stay public to the whitelist, one per line. Your login, registration and contact pages usually belong here.
4. Save.

Under Full Protection the REST API, RSS feeds and XML sitemaps are also closed to logged-out visitors, so private content is not syndicated or enumerated.

## Decide what visitors see

Open the **Protection Rules** tab and choose one:

- **Show Login Form** - the built-in members-only card with a login form, and a registration tab when registration is open.
- **Show Custom Content** - your own message or shortcode, so you can drop in a form from another plugin.
- **Redirect to Another Page** - send visitors to a specific page. That page stays reachable automatically.

## Verify it works

Do not trust the admin screen alone. Open a private browsing window, so you are logged out, and check:

1. A locked page shows the members-only screen rather than its content.
2. Searching your site for a word that only appears on a locked page returns nothing.
3. Under Full Protection, `/wp-json/`, `/feed/` and `/wp-sitemap.xml` all refuse the request.
4. A whitelisted page still opens normally.

If any locked content is still visible, see [URL rules](../settings/settings.md#how-url-rules-match) - the most common cause is a rule that does not match the path you expected.

## Next steps

- [Settings reference](../settings/settings.md) - every option, and exactly how URL matching works.
- [Developer guide](../developer-guide/README.md) - hooks, filters and template overrides.
