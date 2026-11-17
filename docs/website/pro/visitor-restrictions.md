# Visitor Restrictions

> **PRO** - This page requires BuddyPress Private Community Pro.

**WB Plugins > Community Pro > Visitor Restrictions.** These settings only affect people who are not logged in. Logged-in members are never stopped by them.

## What you can lock

| Setting | What it locks |
|---|---|
| Lock BuddyPress components | The components you pick: Community Members, Activity Streams, Profile, User Groups. |
| Lock custom post types | Archives and single entries of the public post types you pick. |
| Lock WordPress pages | The individual pages you pick. |

Turn a setting on, then pick what it covers in the list below it.

## What visitors see instead

| Option | Result |
|---|---|
| Use built-in form | A login card with your **Restriction message**, a Login form, a Register button that opens BuddyPress's own registration page, and a Forgot password link. |
| 3rd party plugin shortcode | Your message plus the shortcode you paste, for example another plugin's login form. |
| Redirect to a page | The visitor is sent straight to the page you pick. |

The built-in login form signs visitors in through WordPress's normal login checks, so a CAPTCHA or login limiter from a security plugin also protects it.

## Beyond the page itself

Locked content stays locked everywhere a visitor could reach it:

- Locked pages answer with a 403 status, are never cached, and tell search engines not to index them.
- Locked pages and components are left out of the site's search results for visitors.
- Locked members, groups, activity and profiles are closed to visitors in the BuddyPress REST API and the activity RSS feeds.

## Changing the locked page template

Copy `public/templates/bplock-locked-content-template.php` from the plugin into `your-theme/buddypress-private-community-pro/bplock-locked-content-template.php` and edit the copy. Pro uses your theme's copy when it exists.
