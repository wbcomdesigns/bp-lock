# Settings reference

All settings live under **WB Plugins → Private Community**. Each tab saves independently, so save before switching tabs.

## Tabs

| Tab | What it does |
|---|---|
| Welcome | Shows which mode is active and links to the other tabs. |
| Partial Protection | Lock individual BuddyPress components and URL rules. |
| Full Protection | Lock the whole site and list the URLs that stay public. |
| Protection Rules | Choose what logged-out visitors see on a locked page. |
| Support | Documentation, support and feedback links. |
| Discover | Other free Wbcom tools. |

## Partial Protection

**BuddyPress components** - tick any component to require login for it. Members, Groups and Activity are the usual choices.

**Locked URLs** - one rule per line. Lines starting with `#` are comments. See [How URL rules match](#how-url-rules-match).

## Full Protection

**Lock entire site** - when on, every request from a logged-out visitor is locked unless it matches the whitelist. This overrides Partial Protection.

**Whitelist URLs** - one rule per line, using the same syntax as locked URLs. Anything listed here stays public.

Some paths stay reachable automatically so people are never locked out of signing in:

- `wp-login.php`
- The BuddyPress registration and activation pages
- The redirect page, when you have chosen the redirect option
- AJAX requests used by the built-in login and registration forms

**Add all pages** - fills the whitelist with your published pages. It stops at 500 pages by default; for larger sites use a wildcard rule such as `/public/*` instead. Raise the limit with the `bplock_get_all_pages_limit` filter.

## Protection Rules

**Show Login Form** - the built-in card. A registration tab appears when WordPress or BuddyPress registration is open.

**Show Custom Content** - your own message. Shortcodes run here, so you can embed a form from another plugin.

**Redirect to Another Page** - choose a published page. The picker lists 200 pages by default; a page you have already saved always stays in the list even if it falls outside that limit. Raise the limit with the `bplock_redirect_page_limit` filter.

**Restriction message** - the text shown above the login form.

## How URL rules match

Both lists - locked URLs and the whitelist - use identical matching. This matters: before 2.4.0 the whitelist used loose substring matching, so whitelisting `secret` also exposed `/secret-area/payroll/`.

A rule matches the exact path, or any path directly beneath it.

| Rule | Matches | Does not match |
|---|---|---|
| `/about` | `/about`, `/about/team` | `/about-us`, `/company/about` |
| `/premium/*` | `/premium/guide`, `/premium/a/b` | `/premium`, `/premium-plus` |
| `/premium*` | `/premium`, `/premium-plus`, `/premium/a` | `/plans/premium` |
| `/` | The front page only | Every other page |
| `42` | The page whose ID is 42 | Anything else |

Notes:

- Leading and trailing slashes do not matter. `/about/`, `about` and `/about` are the same rule.
- Matching ignores the query string and fragment, and is case-insensitive.
- A page is matched by its real permalink, so a locked page cannot be reached through `?page_id=42`.
- Full URLs work too: `https://example.com/about` is treated as `/about`.
- On a subdirectory install, write rules relative to the site root.

### Choosing between a path rule and a wildcard

`/premium` already covers everything beneath it, so `/premium/*` is only needed when you want the children locked but the section landing page public.

## What gets locked

| Surface | Partial Protection | Full Protection |
|---|---|---|
| Pages and posts | Only those matching your rules | Everything except the whitelist |
| BuddyPress components | Only those you tick | All |
| Site search results | Locked pages are removed | Everything except the whitelist is removed |
| REST API | BuddyPress routes and user listings when a component is locked | All routes except the login allowlist |
| RSS feeds | Left open | Blocked |
| XML sitemaps | Left open | Blocked |

Logged-in users are never affected by any of this.

## Where settings are stored

Everything lives in a single option, `bplock_general_settings`.

| Key | Meaning |
|---|---|
| `bplock-complete-site` | `on` when Full Protection is enabled |
| `bplock-whitelist-urls` | Whitelist textarea |
| `locked-urls` | Locked URL textarea |
| `bp-components` | Locked BuddyPress components |
| `lr-form` | `plugin_form`, `custom_form` or `page_redirect` |
| `custom_form_content` | Custom content shown to visitors |
| `locked_content` | Restriction message |
| `logout_redirect_page` | Redirect target page ID |

Uninstalling the plugin removes its options. Deactivating it leaves them in place.
