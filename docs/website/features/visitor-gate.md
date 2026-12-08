# What Logged-Out Visitors See

When a visitor without a login hits protected content, the plugin decides what to show based on the protection method you pick in **Protection Rules**.

## Show Login Form

The default. The locked-content template renders your restriction message followed by the built-in login form: username or email plus password. Pressing Enter logs in, password managers can fill it, and after login the visitor lands back on the page they asked for.

When WordPress registration is enabled (Settings > General > Membership: "Anyone can register"), a **Create an account** link sends the visitor to the BuddyPress registration page, so activation emails, required profile fields and anti-spam checks all apply.

## Show Custom Content

Renders your own HTML or shortcodes instead of the default message. If your custom content includes the `[bplock_login_form]` shortcode, the plugin extracts it and renders the built-in form below your message so you keep the working login form while customising everything around it.

## Redirect to Another Page

Sends the visitor to a page you choose (for example a sales or login landing page) using a server-side redirect. While this method is selected, the redirect page itself is kept accessible so you do not create a redirect loop.

## What a shared link shows

The login form and custom content screens name nothing they hide. The browser tab reads "Members Only", search engines are told not to index the screen, and link previews (Facebook, X, LinkedIn, Slack) carry no member, group or page name: the social tags from Activity Share, Yoast SEO and Rank Math are switched off there. Members who are logged in see the normal title and previews.

## Brute-force protection

Login attempts through the plugin form are rate limited over 15 minutes: 5 failed attempts for one username from one IP address, and 50 failed attempts in total from one IP address, whatever usernames were tried. A visitor on another address cannot lock a member out. After the limit is reached the form reports that the visitor must wait before trying again. Failed attempts also return how many tries remain.

The 50-per-address count adds up failures from everyone who shares that address. When a member logs in successfully, their own failed attempts are taken off the address count, so members who mistype and then log in do not use it up. On a network where many people share one public address (an office, a school, a mobile carrier, or a CDN or proxy that hides the real address), 50 failed attempts by people who never log in still lock the login for everyone on that address until the 15 minutes pass. Members on other networks are not affected.

Developers can change the address limit with the `bplock_login_ip_limit` filter. Sites behind a CDN or proxy can return the visitor's real address with the `bplock_client_ip` filter, using the header their proxy sets.

## reCAPTCHA

If the "reCAPTCHA for BuddyPress" plugin is active, its challenge renders inside the login form and is checked on login. Registration uses the BuddyPress page, where the plugin's own checks apply.

## Theming

The login form and the members-only card follow your theme's colours in light and dark mode on BuddyX, BuddyX Pro and Reign. Login messages use the standard BuddyPress notice style.
