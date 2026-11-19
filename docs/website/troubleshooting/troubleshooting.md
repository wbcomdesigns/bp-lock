# Troubleshooting

## Protected pages are still visible

- You are probably logged in. Logged-in users always bypass protection. Test in a private or incognito window.
- Clear your page cache, any caching plugin, and your CDN cache. Cached pages can be served before the plugin runs.
- Check that the URL is entered correctly in Partial Protection, or that Full Protection is enabled.
- Remember Full Protection overrides Partial Protection. If Full Protection is off, only your Partial Protection rules apply.

## A page you wanted public is locked (Full Protection)

- Add its URL, slug, or page ID to the whitelist on the Full Protection tab.
- If you used **Clear All**, the whitelist is empty and everything (including the homepage and login) is locked. Use **Reset Defaults** to restore the standard whitelist.

## The login form does not appear

- Confirm the protection method on Protection Rules is set to **Show Login Form**.
- Check the browser console for JavaScript errors from a conflicting plugin or theme.
- The front-end assets load only for logged-out visitors, so verify while logged out.
- If the page loads but looks unstyled, the plugin falls back to its source assets automatically; clearing caches usually resolves a stale asset.

## Redirect loops

- Make sure the redirect page you selected is not itself protected. While **Redirect to Another Page** is the chosen method the plugin keeps that page accessible, but a custom or cached redirect elsewhere can still loop. With any other method the saved redirect page is not exempt.
- Ensure the login and registration pages are whitelisted under Full Protection.
- Clear cookies and cache, then retest.

## Registration or activation is blocked

- Registration requires WordPress "Anyone can register" (Settings > General > Membership) to be enabled. The Create an account link is hidden otherwise.
- BuddyPress activation pages are allowed automatically. If activation still fails, clear caches and confirm BuddyPress is active.

## Too many login attempts

The plugin form allows 5 failed attempts per username and 20 failed attempts in total from one IP address, per 15 minutes. Wait 15 minutes, then try again. This is brute-force protection.

If members on the same office, school or mobile network are all refused at once with the correct password, the shared address has reached the 20-attempt total, because failures from different people add up on one address and a good login does not reset the count. The same happens behind a CDN or proxy that hides visitors' real addresses. Waiting 15 minutes clears it.

## A locked page is missing from search, a feed or the sitemap, or an app gets a 401

Since 2.4.0, a page that is locked for visitors is also removed from site search, feeds, XML sitemaps and REST lists, and reading it through the REST API (or oEmbed) is refused with "This site is private. Please log in to access the REST API." A visitor who opens a feed or sitemap that Full Protection blocks sees a 403 "Private content" page. This is intended. To let a REST route stay open, add it with the `bplock_rest_allowed_routes` filter; to keep a page out of the lock, whitelist it (Full Protection) or remove its rule (Partial Protection).

## A whitelist or locked-URL rule stopped matching after updating to 2.4.0

Rules now match a whole path segment, not any text inside the path. A rule `secret` no longer matches `/secret-area/payroll/`, and `/about` no longer matches `/about-us`. Add a wildcard (`/secret*`) or list the exact paths. See [How URL rules match](../settings/settings.md#how-url-rules-match).

## Changes are not taking effect

- Click **Save Changes** after editing a tab.
- Clear browser, plugin, and CDN caches.
- Retest in a private window as a logged-out visitor.

## Before contacting support

Have this ready: your WordPress version, the plugin version, your active theme, other active plugins, the exact URL and steps to reproduce, and any error messages. Testing with the default theme and other plugins disabled helps isolate conflicts.
