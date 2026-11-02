=== Wbcom Designs - Private Community for BuddyPress ===
Contributors: wbcomdesigns
Tags: BuddyPress, lock, privacy, restrict access, private
Requires at least: 4.0
Tested up to: 7.1
Stable tag: 2.3.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Create a private BuddyPress community by restricting access to non-members. Control who sees what with flexible privacy settings.

== Description ==

**Turn your BuddyPress site into an exclusive private community in minutes!**

Private Community 2.0 helps you create members-only areas on your WordPress site. Whether you're building a company intranet, paid membership site, or exclusive community, this plugin gives you complete control over who can access your content.

**🎯 Perfect For:**
• Company intranets and team portals
• Paid membership communities
• Private family or group websites
• Educational course platforms
• Exclusive member networks

**✨ What's New in Version 2.0:**
We've completely rebuilt the plugin from the ground up with a focus on simplicity and performance. The new tabbed interface makes setup a breeze, while powerful features work behind the scenes to keep your site secure.

**🔒 Two Simple Protection Modes:**

**1. Partial Protection** - Keep some areas public
• Lock specific member directories or group pages
• Protect certain URLs while keeping others open
• Use wildcards to protect entire sections (like /premium/*)

**2. Full Protection** - Lock everything except what you choose
• Make your entire site members-only
• Whitelist specific pages for public access
• Perfect for private company sites

**⚙️ How Your Visitors See It:**
• **Built-in Login** - Beautiful login form that matches your theme
• **Custom Forms** - Use your favorite form plugin
• **Smart Redirect** - Send visitors to a specific welcome page

**💪 Why Choose Private Community?**
• **Set up in 2 minutes** - No complicated configurations
• **Works with any theme** - Tested with popular BuddyPress themes
• **Lightning fast** - Optimized for sites with thousands of pages
• **Secure by default** - Blocks brute force attacks automatically
• **Always compatible** - Regular updates for latest WordPress versions

[vimeo https://vimeo.com/556942362]

== Documentation ==

* [Private Community documentation](https://docs.wbcomdesigns.com/bp-family/wordpress-lock-for-buddypress/) - Setup, protection modes, whitelists and the login form shortcode.

= EXPERT SUPPORT =
We are ready to provide incredible support. Ask your questions at [contact us directly](https://wbcomdesigns.com/support/).

== More from Wbcom Designs ==

Locking the doors is step one. These Wbcom Designs products help with what members find once they log in:

* **[BuddyNext](https://buddynext.com/guides/private-community-platform/)** - Our standalone community engine, with privacy built in: a Private community switch that puts every community page behind a login, plus open, invite-only or admin-approval registration.
* **[Learnomy](https://learnomy.app/for-membership-sites/)** - Courses and membership plans with trials and content drip, for when members-only should also mean paid.
* **[MediaShield](https://wpmediashield.com/features/)** - Gate lesson videos by login, role and domain, add a viewer watermark and limit how many streams one account can run at once.
* **[Reign](https://reigntheme.com/what-is-reign/)** - One community theme for a social network, courses, a directory, a marketplace and a job board, and the Private Community login form follows its dark mode.

== Installation ==

**Quick Setup (2 minutes):**

1. Upload the plugin to your `/wp-content/plugins/` directory
2. Activate 'Private Community for BuddyPress' in your Plugins menu
3. Go to **Settings → Private Community**
4. Choose your protection mode and save

That's it! Your private community is ready.

== Frequently Asked Questions ==

= Do I need BuddyPress to use this plugin? =
Yes, this plugin is designed specifically for BuddyPress communities. It won't work without BuddyPress installed and active. BuddyBoss Platform works too: the Partial Protection tab detects it and lists the BuddyBoss components (Members, Groups, Activity) you can lock.

= Does this work with BuddyNext? =
No. Private Community locks BuddyPress components, and BuddyNext is a standalone engine that does not use BuddyPress. BuddyNext has its own Private community switch that puts every community page behind a login, so you would not need this plugin there. See the [private community guide](https://buddynext.com/guides/private-community-platform/).

= How quickly can I set this up? =
Most users have their private community running in under 2 minutes. Just choose your protection mode and you're done!

= Can I keep some pages public while protecting others? =
Absolutely! Use Partial Protection mode to choose exactly which pages to protect, or use Full Protection with a whitelist for public pages.

= Will this slow down my site? =
No. Version 2.0 is optimized for performance and can handle sites with thousands of pages without any speed issues.

= Can members still register if my site is locked? =
Yes! The registration page can be whitelisted so new members can still sign up while the rest of your site remains private.

= Does it work with my theme? =
Private Community works with any properly coded WordPress theme. The login form also follows the dark mode of BuddyX, BuddyX Pro and Reign, so it never shows a white box on a dark page.

= Can I make course pages members-only? =
Yes. In Partial Protection, add the course URLs with a wildcard, for example `/courses/*`, and logged-out visitors get the login form instead. To charge for access or open courses by plan, use a course plugin with memberships such as [Learnomy](https://learnomy.app/for-membership-sites/).

= Does locking a page also protect the videos and files on it? =
No. Private Community decides which pages a logged-out visitor can open; a file someone already has the direct link to is served by your web server without that check. For lesson videos, [MediaShield](https://wpmediashield.com/features/) gates playback by login and role and adds a viewer watermark.

= What happens when non-members try to access protected content? =
You choose! Show them a login form, redirect to a specific page, or display a custom message using any shortcode.

= Is there a limit to how many pages I can protect? =
No limits! Protect one page or your entire site - the plugin handles both equally well.

== Screenshots ==

1. Welcome tab - Quick setup and overview of the plugin features
2. Partial Protection tab - Select specific BuddyPress components and URLs to protect
3. Full Protection tab - Enable site-wide protection with whitelist configuration
4. Protection Rules tab - Configure how protected content is displayed (forms vs redirect)
5. Frontend view - Login form displayed on protected pages
6. Admin dashboard - Modern tabbed interface with clear navigation

== Changelog ==
= 2.3.0 - July 2026 =

* New      - Joined the shared WB Plugins hub dashboard so all Wbcom plugins share one clean entry point.
* Improve  - Rebuilt the admin settings screen with the modern Wbcom card-panel interface (sidebar navigation, cards, accessible toggles).
* Improve  - Replaced native browser confirm() dialogs with an accessible in-page confirmation modal and toast notifications.
* Improve  - Added theme-aware dark-mode styling so the members-only card and login/register form stay readable in dark themes.
* Fix      - Fixed protected pages rendering unstyled by falling back to the committed source assets when the minified build is absent.
* Fix      - Corrected the Font Awesome font path that returned a 404 on the login and register forms.
* Fix      - Corrected the default-locked-message filter name from bploc_default_locked_message to bplock_default_locked_message.
* Security - Added a capability check to the get-all-pages admin AJAX handler.
* Dev      - Removed the legacy shared admin wrapper, the unused tab-save AJAX handler, and unused admin assets.

= 2.2.0 =
* Code Quality: Fixed all WordPress Coding Standards (WPCS) violations across 28 PHP files
* Code Quality: Applied strict comparisons, Yoda conditions, and proper type casting throughout
* Code Quality: Added ABSPATH direct access protection to all PHP files
* Code Quality: Replaced deprecated functions (parse_url, serialize) with WordPress equivalents
* Code Quality: Fixed all Plugin Check errors (0 errors)
* Compatibility: Updated "Tested up to" to WordPress 6.9

= 2.1.2 =
* Security: Fixed critical registration bypass vulnerability that allowed user registration without proper nonce verification
* Security: Hardened nonce verification with separate checks for presence and validity
* Security: Added WordPress registration setting validation to prevent unauthorized registrations
* Enhancement: Optimized script and style enqueuing to load only for logged-out users, preventing conflicts
* Enhancement: Admin AJAX assets now properly load minified versions in production for better performance
* Enhancement: Added wbcom assets to build process for complete minification and RTL support
* Fix: All CSS/JS files now properly use minified versions when SCRIPT_DEBUG is disabled

= 2.1.1 =
* Fix: Fixed BuddyPress activation pages being locked in both partial and full protection modes
* Fix: Activation URLs now properly bypass protection to allow new user account activation
* Enhancement: Implemented BuddyPress-native detection for URL-structure agnostic handling
* Enhancement: Added activation patterns to default whitelist template

= 2.1.0 =
* Enhancement: Improved login and registration popup display and functionality
* Enhancement: Enhanced UI for login and register forms with better styling
* Enhancement: Improved save settings button design and user experience
* Enhancement: Enhanced locked message content display and formatting
* Enhancement: Better form handling with custom content messages positioned above forms
* Enhancement: Modernized CSS styling throughout the plugin
* Enhancement: Advanced whitelist support with wildcard patterns for flexible URL protection
* Fix: Fixed protection rules form submission and validation issues
* Fix: Fixed line break rendering in restriction messages to display properly
* Fix: Fixed custom content message positioning in login/registration forms
* Fix: Fixed settings persistence to prevent data loss
* Fix: Fixed duplicate entry prevention in protection rules
* Fix: Fixed null post object handling to prevent PHP warnings
* Fix: Fixed AJAX handler to properly preserve newlines and HTML formatting in rich text fields
* Security: Implemented double sanitization for enhanced security across all inputs
* Security: Improved data validation and escaping
* Dev: Enhanced translation system for better internationalization support
* Dev: WordPress Coding Standards (WPCS) compliance improvements
* Dev: Updated default content and messaging
* Dev: Improved code quality and maintainability

= 2.0.0 - Major Update =
* Completely rebuilt from the ground up for better performance
* New modern admin interface that's easier to use
* Added Partial Protection mode for selective content locking
* Added Full Protection mode for complete site privacy
* URL patterns with wildcards now supported (/docs/*)
* Choose how to display login: built-in form, custom shortcode, or redirect
* Automatic brute force protection (5 login attempts per 15 minutes)
* Works smoothly with sites having 1000+ pages
* Fixed compatibility with PHP 8.2
* Your existing settings are automatically migrated

= 1.9.3 =
* Enhancement: Managed register button style for better user experience.
* Fix: Resolved BP lock login page issue and removed tab for register option.
* Enhancement: Improved admin UI for a smoother workflow.
* Update: Ensured consistent and meaningful labels throughout the interface.
* Update: Changed label text to be more descriptive and consistent.
* Enhancement: Used constants, consistent output functions, and correctly escaped attributes.
* Fix: Addressed deprecation notices, including PHP deprecated implicit conversion from float to int.
* Fix: Resolved PHP deprecated issue.

= 1.9.1 =
* Fix - (#55)Fixed notice on the logged-out template
* Fix - (#56)Fixed deprecated notices with PHP 8.0
* Fix - Compatibility fixes with BuddyPress 12.0
* Fix - Compatibility fixes with WordPress 6.5

= 1.9.1 =
* Fix - add bp lock icon
* Fix - (#52)fixed lock pages do not work

= 1.9.0 =
* Fix - Updated admin ui
* Fix - Change enable/disable button style
* Fix - Remove button in wrapper

= 1.8.0 =
* Fix - Added Buddypress Recaptcha support for login/register forms
* Fix - updated welcome title
* Fix - #49 Login UI Issue managed
* Fix - Added hook for login and register form

= 1.7.1 =
* Fix - Backend Options Improve UI
* Fix - removed BP Components tab

= 1.7.0 =
* Fix - Fixed phpcs issues
* Fix - Removed install plugin button from wrapper and phpcs fixes
* Fix - (#39) Update login/register form UI for logged-out mode

= 1.6.0 =
* Enhancement - Added redirect option for log out user
* Enhancement - Update backend switch UI

= 1.5.0 =
* Fix - PHPCS Fixes

= 1.3.0 =
* Fix - Support to override template
* Fix - Remove cpt functionality
* Fix - Updated admin notice

= 1.2.0 =
* Fix - Add condition for display registration form according to the 'Anyone can register' option. (#23)
* Fix - Registration form input email style. (#26)
* Enhancement - Added select/unselect all options in page list admin settings. (#8)

= 1.1.1 =
* Fix - Admin settings saving glitch.

= 1.1.0 =
* Enhancement - Added setting to use custom login registration form using shortcode.
* Enhancement - Changed admin UI.
* Enhancement - Compatibility with BuddyPress 4.3.0
* Fix - Page lock issue.

= 1.0.4 =
* Fix - Lock custom post type.
* Enhancement - The locked page is not displayed in the archive.
* Enhancement - Locked component and page will not be displayed in searched content.
* Enhancement - Lock component single page if the component is blocked.

= 1.0.3 =
* Plugin code structure changed
* Added Multisite support
* Lock Template file update

= 1.0.2 =
* Changed admin settings UI and a login/register form on the locked content template.

= 1.0.1 =
* Updated Labels.

= 1.0.0 =
* first version.

== Upgrade Notice ==

= 2.3.0 =
Rebuilt admin settings screen, accessible confirmation modals, dark-mode support, and a security hardening on the get-all-pages AJAX handler. Your settings carry over automatically.

= 2.0.0 =
Major update with new features and improvements. Your settings will be automatically migrated. Backup recommended before upgrading.
