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

- Make sure the redirect page you selected is not itself protected. The plugin keeps the selected redirect page accessible, but a custom or cached redirect elsewhere can still loop.
- Ensure the login and registration pages are whitelisted under Full Protection.
- Clear cookies and cache, then retest.

## Registration or activation is blocked

- Registration requires WordPress "Anyone can register" (Settings > General > Membership) to be enabled. The Create an account link is hidden otherwise.
- BuddyPress activation pages are allowed automatically. If activation still fails, clear caches and confirm BuddyPress is active.

## Too many login attempts

The plugin form allows 5 attempts per 15 minutes per username or IP. Wait 15 minutes, then try again. This is brute-force protection, not a bug.

## Changes are not taking effect

- Click **Save Changes** after editing a tab.
- Clear browser, plugin, and CDN caches.
- Retest in a private window as a logged-out visitor.

## Before contacting support

Have this ready: your WordPress version, the plugin version, your active theme, other active plugins, the exact URL and steps to reproduce, and any error messages. Testing with the default theme and other plugins disabled helps isolate conflicts.
