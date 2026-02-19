<?php
/**
 * Private Community Support Tab Content.
 *
 * @link       http://www.wbcomdesigns.com
 * @since      1.0.0
 *
 * @package    Bp_Lock
 * @subpackage Bp_Lock/admin/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>
<div class="wbcom-tab-content">
	<div class="wbcom-faq-admin-setting">
		<div class="wbcom-admin-title-section">
			<h3><?php esc_html_e( 'Frequently Asked Questions', 'bp-lock' ); ?></h3>
		</div>
		<div class="wbcom-faq-support wbcom-faq-admin-settings-block">
			<div id="wbcom-faq-settings-section">
				<div class="wbcom-faq-admin-row">
					<div class="wbcom-faq-section-row">
						<button class="wbcom-faq-accordion">
							<?php esc_html_e( 'Getting Started', 'bp-lock' ); ?>
						</button>
						<div class="wbcom-faq-panel">
							<p><?php esc_html_e( 'Quick Start Guide:', 'bp-lock' ); ?></p>
							<ol>
								<li><?php esc_html_e( 'Choose Protection Type: Go to either Partial Protection (lock specific areas) or Full Protection (lock entire site).', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Configure What to Protect: Select components/pages or enable full site lock.', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Set Protection Rules: Choose what visitors see (login form, custom content, or redirect).', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Save Changes: Your site is now protected!', 'bp-lock' ); ?></li>
							</ol>
						</div>
					</div>
				</div>

				<div class="wbcom-faq-admin-row">
					<div class="wbcom-faq-section-row">
						<button class="wbcom-faq-accordion"><?php esc_html_e( 'Partial Protection vs Full Protection', 'bp-lock' ); ?></button>
						<div class="wbcom-faq-panel">
							<p><strong><?php esc_html_e( 'Partial Protection:', 'bp-lock' ); ?></strong></p>
							<ul>
								<li><?php esc_html_e( 'Lock specific BuddyPress/BuddyBoss components (Members, Groups, Activity)', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Protect individual pages using URL patterns', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Rest of your site remains public', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Best for: Sites with mixed public/private content', 'bp-lock' ); ?></li>
							</ul>
							<p><strong><?php esc_html_e( 'Full Protection:', 'bp-lock' ); ?></strong></p>
							<ul>
								<li><?php esc_html_e( 'Lock your entire website with one toggle', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Whitelist specific pages to remain public', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Login and registration pages auto-whitelisted', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Best for: Membership sites, private communities', 'bp-lock' ); ?></li>
							</ul>
						</div>
					</div>
				</div>

				<div class="wbcom-faq-admin-row">
					<div class="wbcom-faq-section-row">
						<button class="wbcom-faq-accordion"><?php esc_html_e( 'Using URL Patterns', 'bp-lock' ); ?></button>
						<div class="wbcom-faq-panel">
							<p><?php esc_html_e( 'Both protection types support URL patterns:', 'bp-lock' ); ?></p>
							<ul>
								<li><code>/members</code> - <?php esc_html_e( 'Exact path match', 'bp-lock' ); ?></li>
								<li><code>/docs/*</code> - <?php esc_html_e( 'All pages under /docs/', 'bp-lock' ); ?></li>
								<li><code>#</code> - <?php esc_html_e( 'Comment lines (ignored)', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'One URL per line in the textarea', 'bp-lock' ); ?></li>
							</ul>
							<p><strong><?php esc_html_e( 'Examples:', 'bp-lock' ); ?></strong></p>
							<pre style="background: #f0f0f1; padding: 10px;">
# <?php esc_html_e( 'Protect all forum pages', 'bp-lock' ); ?>
/forums/*

# <?php esc_html_e( 'Protect specific pages', 'bp-lock' ); ?>
/premium-content
/members-only
/downloads
</pre>
						</div>
					</div>
				</div>

				<div class="wbcom-faq-admin-row">
					<div class="wbcom-faq-section-row">
						<button class="wbcom-faq-accordion"><?php esc_html_e( 'Protection Methods Explained', 'bp-lock' ); ?></button>
						<div class="wbcom-faq-panel">
							<p><strong><?php esc_html_e( 'Show Login Form:', 'bp-lock' ); ?></strong></p>
							<ul>
								<li><?php esc_html_e( 'Displays a login/registration form on the protected page', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Users can login without leaving the page', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Shows your custom restriction message above the form', 'bp-lock' ); ?></li>
							</ul>
							<p><strong><?php esc_html_e( 'Show Custom Content:', 'bp-lock' ); ?></strong></p>
							<ul>
								<li><?php esc_html_e( 'Display any HTML or shortcode instead of default form', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Use [bplock_login_form] for styled login form', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Perfect for custom messages or third-party forms', 'bp-lock' ); ?></li>
							</ul>
							<p><strong><?php esc_html_e( 'Redirect to Another Page:', 'bp-lock' ); ?></strong></p>
							<ul>
								<li><?php esc_html_e( 'Automatically redirect visitors to your chosen page', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Good for dedicated login/membership pages', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'No content shown on protected page', 'bp-lock' ); ?></li>
							</ul>
						</div>
					</div>
				</div>

				<div class="wbcom-faq-admin-row">
					<div class="wbcom-faq-section-row">
						<button class="wbcom-faq-accordion"><?php esc_html_e( 'Common Use Cases', 'bp-lock' ); ?></button>
						<div class="wbcom-faq-panel">
							<p><strong><?php esc_html_e( 'Membership Site:', 'bp-lock' ); ?></strong></p>
							<ol>
								<li><?php esc_html_e( 'Enable Full Protection', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Keep homepage, pricing, and contact pages in whitelist', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Set custom message explaining membership benefits', 'bp-lock' ); ?></li>
							</ol>
							<p><strong><?php esc_html_e( 'Private Community:', 'bp-lock' ); ?></strong></p>
							<ol>
								<li><?php esc_html_e( 'Enable Full Protection', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Remove homepage from whitelist to force login', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Use redirect method to custom login page', 'bp-lock' ); ?></li>
							</ol>
							<p><strong><?php esc_html_e( 'Mixed Public/Private Site:', 'bp-lock' ); ?></strong></p>
							<ol>
								<li><?php esc_html_e( 'Use Partial Protection', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Protect Members and Groups components', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Add specific premium content URLs', 'bp-lock' ); ?></li>
							</ol>
						</div>
					</div>
				</div>

				<div class="wbcom-faq-admin-row">
					<div class="wbcom-faq-section-row">
						<button class="wbcom-faq-accordion"><?php esc_html_e( 'Troubleshooting', 'bp-lock' ); ?></button>
						<div class="wbcom-faq-panel">
							<p><strong><?php esc_html_e( 'Pages not being protected:', 'bp-lock' ); ?></strong></p>
							<ul>
								<li><?php esc_html_e( 'Check if Full Protection overrides your Partial Protection settings', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Verify URL patterns match your site structure', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Clear cache after making changes', 'bp-lock' ); ?></li>
							</ul>
							<p><strong><?php esc_html_e( 'Login form not showing:', 'bp-lock' ); ?></strong></p>
							<ul>
								<li><?php esc_html_e( 'Ensure "Show Login Form" is selected in Protection Rules', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Check theme compatibility', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Try using custom content with [bplock_login_form] shortcode', 'bp-lock' ); ?></li>
							</ul>
							<p><strong><?php esc_html_e( 'Redirect loops:', 'bp-lock' ); ?></strong></p>
							<ul>
								<li><?php esc_html_e( 'Ensure redirect page is whitelisted in Full Protection', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Check that login page is accessible', 'bp-lock' ); ?></li>
							</ul>
						</div>
					</div>
				</div>

				<div class="wbcom-faq-admin-row">
					<div class="wbcom-faq-section-row">
						<button class="wbcom-faq-accordion"><?php esc_html_e( 'Available Shortcodes', 'bp-lock' ); ?></button>
						<div class="wbcom-faq-panel">
							<p><?php esc_html_e( 'Use these shortcodes in custom content:', 'bp-lock' ); ?></p>
							<ul>
								<li><code>[bplock_login_form]</code> - <?php esc_html_e( 'Plugin\'s styled login/register form', 'bp-lock' ); ?></li>
								<li><code>[wp_login_form]</code> - <?php esc_html_e( 'WordPress default login form', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Any third-party form shortcodes (Contact Form 7, WPForms, etc.)', 'bp-lock' ); ?></li>
							</ul>
							<p><strong><?php esc_html_e( 'Example Custom Content:', 'bp-lock' ); ?></strong></p>
							<pre style="background: #f0f0f1; padding: 10px;">
&lt;div style="text-align: center;"&gt;
	&lt;h2&gt;Members Only Area&lt;/h2&gt;
	&lt;p&gt;Please login to continue&lt;/p&gt;
	[bplock_login_form]
	&lt;p&gt;&lt;a href="/membership"&gt;Learn about membership&lt;/a&gt;&lt;/p&gt;
&lt;/div&gt;
</pre>
						</div>
					</div>
				</div>

				<div class="wbcom-faq-admin-row">
					<div class="wbcom-faq-section-row">
						<button class="wbcom-faq-accordion"><?php esc_html_e( 'Plugin Compatibility', 'bp-lock' ); ?></button>
						<div class="wbcom-faq-panel">
							<p><strong><?php esc_html_e( 'Works With:', 'bp-lock' ); ?></strong></p>
							<ul>
								<li><?php esc_html_e( 'BuddyPress (all versions)', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'BuddyBoss Platform & Theme', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'WooCommerce (protect shop pages)', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'LearnDash (protect courses)', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'bbPress (protect forums)', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Most membership plugins', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Cache plugins (may need exclude rules)', 'bp-lock' ); ?></li>
							</ul>
							<p><strong><?php esc_html_e( 'Requirements:', 'bp-lock' ); ?></strong></p>
							<ul>
								<li><?php esc_html_e( 'WordPress 5.0 or higher', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'PHP 7.0 or higher', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'BuddyPress/BuddyBoss (optional, for component protection)', 'bp-lock' ); ?></li>
							</ul>
						</div>
					</div>
				</div>

				<div class="wbcom-faq-admin-row">
					<div class="wbcom-faq-section-row">
						<button class="wbcom-faq-accordion"><?php esc_html_e( 'Tips & Best Practices', 'bp-lock' ); ?></button>
						<div class="wbcom-faq-panel">
							<p><strong><?php esc_html_e( 'Security:', 'bp-lock' ); ?></strong></p>
							<ul>
								<li><?php esc_html_e( 'Always test protection settings on a staging site first', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Keep login/register pages in whitelist to avoid lockouts', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Use strong restriction messages that explain the value of membership', 'bp-lock' ); ?></li>
							</ul>
							<p><strong><?php esc_html_e( 'User Experience:', 'bp-lock' ); ?></strong></p>
							<ul>
								<li><?php esc_html_e( 'Provide clear messaging about why content is restricted', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Include registration links in your restriction message', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Consider using custom content to match your site design', 'bp-lock' ); ?></li>
							</ul>
							<p><strong><?php esc_html_e( 'Performance:', 'bp-lock' ); ?></strong></p>
							<ul>
								<li><?php esc_html_e( 'Use URL patterns efficiently (avoid too many individual URLs)', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Configure cache plugin to exclude protected pages', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Test with cache enabled to ensure protection works', 'bp-lock' ); ?></li>
							</ul>
						</div>
					</div>
				</div>

				<div class="wbcom-faq-admin-row">
					<div class="wbcom-faq-section-row">
						<button class="wbcom-faq-accordion"><?php esc_html_e( 'Need More Help?', 'bp-lock' ); ?></button>
						<div class="wbcom-faq-panel">
							<p><?php esc_html_e( 'If you need additional assistance:', 'bp-lock' ); ?></p>
							<ul>
								<li><strong><?php esc_html_e( 'Documentation:', 'bp-lock' ); ?></strong> <a href="https://docs.wbcomdesigns.com/doc_category/buddypress-lock/" target="_blank"><?php esc_html_e( 'View complete documentation', 'bp-lock' ); ?></a></li>
								<li><strong><?php esc_html_e( 'Support Forum:', 'bp-lock' ); ?></strong> <a href="https://wbcomdesigns.com/support/" target="_blank"><?php esc_html_e( 'Get help from our support team', 'bp-lock' ); ?></a></li>
								<li><strong><?php esc_html_e( 'Feature Requests:', 'bp-lock' ); ?></strong> <a href="https://wbcomdesigns.com/submit-review/" target="_blank"><?php esc_html_e( 'Suggest new features', 'bp-lock' ); ?></a></li>
							</ul>
							<p><strong><?php esc_html_e( 'Quick Checklist:', 'bp-lock' ); ?></strong></p>
							<ol>
								<li><?php esc_html_e( 'Have you saved your settings after making changes?', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Did you clear cache after updating protection rules?', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Are you testing as a logged-out user?', 'bp-lock' ); ?></li>
								<li><?php esc_html_e( 'Is your theme compatible with the plugin?', 'bp-lock' ); ?></li>
							</ol>
						</div>
					</div>
				</div>

				<div class="wbcom-faq-admin-row">
					<div class="wbcom-faq-section-row">
						<button class="wbcom-faq-accordion"><?php esc_html_e( 'Will locked page content be displayed on any archive page?', 'bp-lock' ); ?></button>
						<div class="wbcom-faq-panel">
							<p><?php esc_html_e( 'No, the archive page will not display any content of the locked page.', 'bp-lock' ); ?></p>
						</div>
					</div>
				</div>

				<div class="wbcom-faq-admin-row">
					<div class="wbcom-faq-section-row">
						<button class="wbcom-faq-accordion"><?php esc_html_e( 'Can we override the template files?', 'bp-lock' ); ?></button>
						<div class="wbcom-faq-panel">
							<p><?php esc_html_e( 'Yes, the path to override is: theme or child-theme/bp-lock/template.php', 'bp-lock' ); ?></p>
						</div>
					</div>
				</div>

				<div class="wbcom-faq-admin-row">
					<div class="wbcom-faq-section-row">
						<button class="wbcom-faq-accordion"><?php esc_html_e( 'Will content related to locked components and pages be displayed in search results?', 'bp-lock' ); ?></button>
						<div class="wbcom-faq-panel">
							<p><?php esc_html_e( 'No, content related to locked components or pages will not be displayed in search results.', 'bp-lock' ); ?></p>
						</div>
					</div>
				</div>

				<div class="wbcom-faq-admin-row">
					<div class="wbcom-faq-section-row">
						<button class="wbcom-faq-accordion"><?php esc_html_e( 'How can I contact support?', 'bp-lock' ); ?></button>
						<div class="wbcom-faq-panel">
							<p><?php esc_html_e( 'Please submit your details at ', 'bp-lock' ); ?><a href="http://wbcomdesigns.com/contact" rel="nofollow" target="_blank"><?php esc_html_e( 'Wbcom Designs', 'bp-lock' ); ?></a><?php esc_html_e( ' for any plugin or BuddyPress-related queries.', 'bp-lock' ); ?></p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="wbcom-faq-promotion-row">
		<p><?php esc_html_e( 'To access additional functionality, purchase the pro version from:', 'bp-lock' ); ?> <a href="https://wbcomdesigns.com/downloads/buddypress-private-community-pro/" target="_blank"><?php esc_html_e( 'here', 'bp-lock' ); ?></a>.</p>
	</div>