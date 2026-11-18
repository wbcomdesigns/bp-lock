# What Logged-Out Visitors See

When a visitor without a login hits protected content, the plugin decides what to show based on the protection method you pick in **Protection Rules**.

## Show Login Form

The default. The locked-content template renders your restriction message followed by the built-in login form: username or email plus password. Pressing Enter logs in, password managers can fill it, and after login the visitor lands back on the page they asked for.

When WordPress registration is enabled (Settings > General > Membership: "Anyone can register"), a **Create an account** link sends the visitor to the BuddyPress registration page, so activation emails, required profile fields and anti-spam checks all apply.

## Show Custom Content

Renders your own HTML or shortcodes instead of the default message. If your custom content includes the `[bplock_login_form]` shortcode, the plugin extracts it and renders the built-in form below your message so you keep the working login form while customising everything around it.

## Redirect to Another Page

Sends the visitor to a page you choose (for example a sales or login landing page) using a server-side redirect. The redirect page itself is always kept accessible so you do not create a redirect loop.

## What a shared link shows

The login form and custom content screens name nothing they hide. The browser tab reads "Members Only", search engines are told not to index the screen, and link previews (Facebook, X, LinkedIn, Slack) carry no member, group or page name: the social tags from Activity Share, Yoast SEO and Rank Math are switched off there. Members who are logged in see the normal title and previews.

## Brute-force protection

Login attempts through the plugin form are rate limited to 5 failed attempts per username from one IP address, and 20 per IP address, over 15 minutes. A visitor elsewhere cannot lock a member out. After the limit is reached the form reports that the visitor must wait before trying again. Failed attempts also return how many tries remain.

## reCAPTCHA

If the "reCAPTCHA for BuddyPress" plugin is active, its challenge renders inside the login form and is checked on login. Registration uses the BuddyPress page, where the plugin's own checks apply.

## Theming

The login form and the members-only card follow your theme's colours in light and dark mode on BuddyX, BuddyX Pro and Reign. Login messages use the standard BuddyPress notice style.
