=== Wbcom Designs - Private Community for BuddyPress ===
Contributors: wbcomdesigns
Donate link: https://wbcomdesigns.com/contact/
Tags: BuddyPress, lock, privacy, restrict access, private BuddyPress,BuddyPress Intranet, BuddyPress Members only
Requires at least: 4.0
Tested up to: 5.6.2
Stable tag: trunk
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

BuddyPress Lock allows the site owner to lock the different BuddyPress components on the site for non-logged in users and it also gives options to lockdown custom post-type, pages also.

== Description ==

BuddyPress Lock basically allows the administrator to lock the certain parts of their site. It help to create private BuddyPress community by locking certain BuddyPress Components, WordPress Pages, Custom Post Types for public view without using any membership plugin. You can set the locked content which will be displayed on the locked page.
The user will need to login / register to view the locked content.

If you need additional help you can contact [Wbcom Designs](https://wbcomdesigns.com/contact/).

== Installation ==

1. Upload `bp-lock` to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress

== Frequently Asked Questions ==

= Is this plugin requires another plugin? =
This plugin does not require any specific plugin. Although this plugin supports BuddyPress, if active.

= What does this plugin work? =
This plugin allows the site administrator to secure components of BuddyPress (if active), WordPress pages, custom post types from non-logged-in users. You can lockdown WordPress Pages, any Custom Post Type and any BuddyPress Component and can have some content displayed like if you want to show any shortcode content or any simple message.

= Why BuddyPress components setting tab, Custom Post Type setting tab and Page setting tab not displayed in plugin settings after plugin activate? =
These setting tabs will be displayed after enable Lock option in general tab in plugin setting page.

= If user locked BuddyPress 'groups' component, what will be happen? =
If the user will lock BuddyPress 'groups' component, then groups page will not display groups list and restrict access on the single group page too and show content which will be set by admin in Locked Content.

= If user locked BuddyPress 'members' component, what will be happen? =
If the user will lock BuddyPress 'members' component, then groups page will not display members list and restrict access on the single member page too and show content which will be set by admin in 'Locked Content'.

= In any archive page locked page content will display or not? =
No, archive page will not be displayed any content of the locked page.

= When we search anything related to locked component and page, it's content will be displayed or not? =
No, it's content will not be displayed in search content if related page or component already blocked.

= Can we access single page of locked custom post type? =
We can't access single page of locked custom post type.

== Screenshots ==

1. This screenshot shows the plugin general settings to screenshot-1.(png|jpg|jpeg|gif).
2. This screenshot shows the BuddyPress Component options setting to screenshot-2.(png|jpg|jpeg|gif).
3. This screenshot shows the Custom Post Type options setting to screenshot-3.(png|jpg|jpeg|gif).
4. This screenshot shows the pages List options setting to screenshot-4.(png|jpg|jpeg|gif).
5. This screenshot shows the locked pages setting layout to screenshot-5.(png|jpg|jpeg|gif).

== Changelog ==

= 1.5.0 =
* Fix - PHPCS Fixes

= 1.3.0 =
* Fix - Support to override template
* Fix - Remove cpt functionality
* Fix - Updated admin notice

= 1.2.0 =
* Fix - Add condition for display registration form according to 'Anyone can register' option. (#23)
* Fix - Registration form input email style. (#26)
* Enhancement - Added select/unselect all option in page list admin settings. (#8)

= 1.1.1 =
* Fix - Admin settings saving glitch.

= 1.1.0 =
* Enhancement - Added setting to use custom login registration form using shortcode.
* Enhancement - Changed admin UI.
* Enhancement - Compatibility with BuddyPress 4.3.0
* Fix - Page lock issue.

= 1.0.4 =
* Fix - Lock custom post type.
* Enhancement - Locked page not be display in archive.
* Enhancement - Locked component and page will not be display in searched content.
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
