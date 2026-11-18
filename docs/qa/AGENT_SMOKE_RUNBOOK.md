# Agent smoke runbook - Private Community for BuddyPress

Executed by `/wp-plugin-smoke`. Read `docs/qa/qa-config.json` first.

**The one rule for this plugin:** every front-end check runs with **no cookies**. This plugin's entire job is what a logged-out visitor cannot see. A check performed while logged in proves nothing, and a smoke run that only visits pages while authenticated has verified nothing at all.

## Preconditions

1. BuddyPress is active. Without it bp-lock deactivates itself and every check below is vacuous.
2. Note the starting value of `bplock_general_settings` and restore it at the end.
3. Create a disposable page under a parent, e.g. `/smoke-area/secret/`, with a unique token in its content such as `SMOKETOKEN`. Record its ID and delete it **by ID** afterwards.

## A. Boot and admin render

| # | Check | Pass |
|---|---|---|
| A1 | Activate the plugin | No fatal, no notice |
| A2 | Each `admin_routes` entry | HTTP 200, sidebar and cards render, no PHP notice |
| A3 | Version badge in the header | Matches `BPLOCK_PLUGIN_VERSION` |
| A4 | Admin at 390px | Sidebar stacks, no horizontal scroll |

## B. Partial Protection

Set `locked-urls` to `/smoke-area/*`, ensure `bplock-complete-site` is unset.

| # | Check (logged out) | Pass |
|---|---|---|
| B1 | Visit `/smoke-area/secret/` | Members-only screen, `SMOKETOKEN` absent |
| B2 | **Search `/?s=SMOKETOKEN`** | Page absent from results: no title, no URL, no excerpt |
| B3 | Visit an unrelated public page | Renders normally |
| B4 | Search for a word on a public page | Still found - filtering must not break search |

> B2 is the 2.4.0 regression check. Before 2.4.0 the page was correctly blocked at B1 while its title, URL and excerpt were still served at B2. Verifying B1 alone is exactly how that shipped.

## C. Full Protection

Set `bplock-complete-site` to `on`.

| # | Check (logged out) | Pass |
|---|---|---|
| C1 | Any page | Members-only screen |
| C2 | `/wp-json/` | 401 |
| C3 | `/wp-json/wp/v2/users` | 401 |
| C4 | `/feed/` | 403 |
| C5 | `/wp-sitemap.xml` | 403 |
| C6 | `wp-login.php` | Reachable - never lock people out of logging in |
| C7 | Logged **in**, same URLs | All 200 |

## D. Whitelist boundary

With Full Protection on, set the whitelist to a **prefix of** the smoke page's path, e.g. `smoke` when the page is `/smoke-area/secret/`.

| # | Check (logged out) | Pass |
|---|---|---|
| D1 | Visit `/smoke-area/secret/` | Still locked. `SMOKETOKEN` absent |
| D2 | Set whitelist to the exact path, revisit | Now public |

> D1 is the second 2.4.0 regression check. Substring matching made a whitelist entry un-protect every URL containing it; a one-character entry made the whole site public.

## E. Protection Rules

| # | Check | Pass |
|---|---|---|
| E1 | Show Login Form | Card renders, styled, fields usable |
| E2 | Show Custom Content | Custom text renders, shortcodes run |
| E3 | Redirect to Another Page | Visitor lands on the chosen page, and that page is reachable |
| E4 | Redirect picker | Populated; a previously saved page stays listed |
| E5 | Locked screen at 390px | Card fits, no horizontal scroll |
| E6 | Locked screen in a dark theme | Text readable against the card |

## F. Login form

| # | Check | Pass |
|---|---|---|
| F1 | Wrong password x6 | Rate limited after 5 within 15 minutes |
| F2 | Correct credentials | Logs in and lands on the intended page |
| F3 | Registration tab | Present when registration is open, absent when closed |

## G. Restore

1. Restore `bplock_general_settings` to its recorded value.
2. Delete the smoke page **by ID**.
3. Confirm the page count matches the starting count.

## Report

Write `docs/qa/.last-smoke-pass.json`:

```json
{
  "slug": "bp-lock",
  "version": "<BPLOCK_PLUGIN_VERSION>",
  "timestamp": "<ISO8601>",
  "mode": "single",
  "result": "pass|fail",
  "checks": { "total": 0, "passed": 0, "failed": 0 },
  "failures": []
}
```

`bin/build-release.sh` reads this file as a release gate.
