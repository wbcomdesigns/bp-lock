<?php
/**
 * Support tab: FAQ accordion + help links.
 *
 * @package    Bp_Lock
 * @subpackage Bp_Lock/includes/admin/views
 * @since      2.3.0
 */

defined( 'ABSPATH' ) || exit;

$bplock_faqs = array(
	array(
		'q' => __( 'Getting Started', 'bp-lock' ),
		'a' => '<p>' . esc_html__( 'Quick start:', 'bp-lock' ) . '</p><ol>'
			. '<li>' . esc_html__( 'Choose a protection type: Partial Protection (lock specific areas) or Full Protection (lock the entire site).', 'bp-lock' ) . '</li>'
			. '<li>' . esc_html__( 'Configure what to protect: select components/pages or enable the full-site lock.', 'bp-lock' ) . '</li>'
			. '<li>' . esc_html__( 'Set protection rules: choose what visitors see (login form, custom content, or redirect).', 'bp-lock' ) . '</li>'
			. '<li>' . esc_html__( 'Save changes — your site is now protected.', 'bp-lock' ) . '</li></ol>',
	),
	array(
		'q' => __( 'Partial vs Full Protection', 'bp-lock' ),
		'a' => '<p><strong>' . esc_html__( 'Partial Protection', 'bp-lock' ) . '</strong></p><ul>'
			. '<li>' . esc_html__( 'Lock specific BuddyPress/BuddyBoss components (Members, Groups, Activity).', 'bp-lock' ) . '</li>'
			. '<li>' . esc_html__( 'Protect individual pages using URL patterns.', 'bp-lock' ) . '</li>'
			. '<li>' . esc_html__( 'The rest of your site stays public.', 'bp-lock' ) . '</li></ul>'
			. '<p><strong>' . esc_html__( 'Full Protection', 'bp-lock' ) . '</strong></p><ul>'
			. '<li>' . esc_html__( 'Lock the entire website with one toggle.', 'bp-lock' ) . '</li>'
			. '<li>' . esc_html__( 'Whitelist specific pages to remain public.', 'bp-lock' ) . '</li>'
			. '<li>' . esc_html__( 'Login and registration pages are auto-whitelisted.', 'bp-lock' ) . '</li></ul>',
	),
	array(
		'q' => __( 'Using URL Patterns', 'bp-lock' ),
		'a' => '<ul>'
			. '<li><code>/members</code> — ' . esc_html__( 'Exact path match.', 'bp-lock' ) . '</li>'
			. '<li><code>/docs/*</code> — ' . esc_html__( 'All pages under /docs/.', 'bp-lock' ) . '</li>'
			. '<li><code>#</code> — ' . esc_html__( 'Comment lines (ignored).', 'bp-lock' ) . '</li>'
			. '<li>' . esc_html__( 'One URL per line in the textarea.', 'bp-lock' ) . '</li></ul>',
	),
	array(
		'q' => __( 'Protection Methods Explained', 'bp-lock' ),
		'a' => '<p><strong>' . esc_html__( 'Show Login Form', 'bp-lock' ) . '</strong> — ' . esc_html__( 'Displays a login/registration form on the protected page with your restriction message above it.', 'bp-lock' ) . '</p>'
			. '<p><strong>' . esc_html__( 'Show Custom Content', 'bp-lock' ) . '</strong> — ' . esc_html__( 'Display any HTML or shortcode instead of the default form. Use [bplock_login_form] for a styled form.', 'bp-lock' ) . '</p>'
			. '<p><strong>' . esc_html__( 'Redirect to Another Page', 'bp-lock' ) . '</strong> — ' . esc_html__( 'Automatically redirect visitors to a page you choose.', 'bp-lock' ) . '</p>',
	),
	array(
		'q' => __( 'Available Shortcodes', 'bp-lock' ),
		'a' => '<ul>'
			. '<li><code>[bplock_login_form]</code> — ' . esc_html__( 'The plugin\'s styled login/register form.', 'bp-lock' ) . '</li>'
			. '<li><code>[wp_login_form]</code> — ' . esc_html__( 'The WordPress default login form.', 'bp-lock' ) . '</li>'
			. '<li>' . esc_html__( 'Any third-party form shortcodes (Contact Form 7, WPForms, etc.).', 'bp-lock' ) . '</li></ul>',
	),
	array(
		'q' => __( 'Troubleshooting', 'bp-lock' ),
		'a' => '<p><strong>' . esc_html__( 'Pages not being protected:', 'bp-lock' ) . '</strong></p><ul>'
			. '<li>' . esc_html__( 'Check if Full Protection is overriding your Partial Protection settings.', 'bp-lock' ) . '</li>'
			. '<li>' . esc_html__( 'Verify URL patterns match your site structure.', 'bp-lock' ) . '</li>'
			. '<li>' . esc_html__( 'Clear your cache after making changes.', 'bp-lock' ) . '</li></ul>'
			. '<p><strong>' . esc_html__( 'Redirect loops:', 'bp-lock' ) . '</strong></p><ul>'
			. '<li>' . esc_html__( 'Ensure the redirect page is whitelisted in Full Protection.', 'bp-lock' ) . '</li>'
			. '<li>' . esc_html__( 'Check that the login page is accessible.', 'bp-lock' ) . '</li></ul>',
	),
	array(
		'q' => __( 'Can I override the template files?', 'bp-lock' ),
		'a' => '<p>' . esc_html__( 'Yes. Copy the template to: theme-or-child-theme/bp-lock/template.php', 'bp-lock' ) . '</p>',
	),
	array(
		'q' => __( 'Will locked content appear in search results?', 'bp-lock' ),
		'a' => '<p>' . esc_html__( 'No. Content for locked components or pages will not appear in search results.', 'bp-lock' ) . '</p>',
	),
);
?>

<div class="bplock-card">
	<div class="bplock-card__head">
		<p class="bplock-card__title"><?php esc_html_e( 'Frequently Asked Questions', 'bp-lock' ); ?></p>
		<p class="bplock-card__desc"><?php esc_html_e( 'Common questions about setting up your private community.', 'bp-lock' ); ?></p>
	</div>
	<div class="bplock-card__body">
		<div class="bplock-faq">
			<?php foreach ( $bplock_faqs as $bplock_index => $bplock_faq ) : ?>
				<div class="bplock-faq__item">
					<button type="button" class="bplock-faq__q" aria-expanded="false" aria-controls="bplock-faq-panel-<?php echo esc_attr( (string) $bplock_index ); ?>">
						<span><?php echo esc_html( $bplock_faq['q'] ); ?></span>
						<span class="dashicons dashicons-arrow-down-alt2 bplock-faq__chevron" aria-hidden="true"></span>
					</button>
					<div class="bplock-faq__a" id="bplock-faq-panel-<?php echo esc_attr( (string) $bplock_index ); ?>" hidden>
						<?php echo wp_kses_post( $bplock_faq['a'] ); ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>

<div class="bplock-card">
	<div class="bplock-card__head">
		<p class="bplock-card__title"><?php esc_html_e( 'Still Need Help?', 'bp-lock' ); ?></p>
	</div>
	<div class="bplock-card__body">
		<div class="bplock-toolbar">
			<a href="https://docs.wbcomdesigns.com/doc_category/buddypress-lock/" class="bplock-btn bplock-btn-secondary" target="_blank" rel="noopener noreferrer">
				<span class="dashicons dashicons-book" aria-hidden="true"></span>
				<?php esc_html_e( 'Documentation', 'bp-lock' ); ?>
			</a>
			<a href="https://wbcomdesigns.com/support/" class="bplock-btn bplock-btn-secondary" target="_blank" rel="noopener noreferrer">
				<span class="dashicons dashicons-sos" aria-hidden="true"></span>
				<?php esc_html_e( 'Support Center', 'bp-lock' ); ?>
			</a>
			<a href="https://wbcomdesigns.com/contact/" class="bplock-btn bplock-btn-secondary" target="_blank" rel="noopener noreferrer">
				<span class="dashicons dashicons-email" aria-hidden="true"></span>
				<?php esc_html_e( 'Contact Us', 'bp-lock' ); ?>
			</a>
		</div>
	</div>
</div>

<div class="bplock-notice bplock-notice--info">
	<span class="dashicons dashicons-star-filled" aria-hidden="true"></span>
	<div>
		<?php
		printf(
			/* translators: %s: link to the Pro version. */
			wp_kses_post( __( 'Need more functionality? Get the <a href="%s" target="_blank" rel="noopener noreferrer">Pro version</a>.', 'bp-lock' ) ),
			'https://wbcomdesigns.com/downloads/buddypress-private-community-pro/'
		);
		?>
	</div>
</div>
