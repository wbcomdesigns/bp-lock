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
		'q' => __( 'Getting Started', 'lock-my-bp' ),
		'a' => '<p>' . esc_html__( 'Quick start:', 'lock-my-bp' ) . '</p><ol>'
			. '<li>' . esc_html__( 'Choose a protection type: Partial Protection (lock specific areas) or Full Protection (lock the entire site).', 'lock-my-bp' ) . '</li>'
			. '<li>' . esc_html__( 'Configure what to protect: select components/pages or enable the full-site lock.', 'lock-my-bp' ) . '</li>'
			. '<li>' . esc_html__( 'Set protection rules: choose what visitors see (login form, custom content, or redirect).', 'lock-my-bp' ) . '</li>'
			. '<li>' . esc_html__( 'Save changes to protect your site.', 'lock-my-bp' ) . '</li></ol>',
	),
	array(
		'q' => __( 'Partial vs Full Protection', 'lock-my-bp' ),
		'a' => '<p><strong>' . esc_html__( 'Partial Protection', 'lock-my-bp' ) . '</strong></p><ul>'
			. '<li>' . esc_html__( 'Lock specific BuddyPress/BuddyBoss components (Members, Groups, Activity).', 'lock-my-bp' ) . '</li>'
			. '<li>' . esc_html__( 'Protect individual pages using URL patterns.', 'lock-my-bp' ) . '</li>'
			. '<li>' . esc_html__( 'The rest of your site stays public.', 'lock-my-bp' ) . '</li></ul>'
			. '<p><strong>' . esc_html__( 'Full Protection', 'lock-my-bp' ) . '</strong></p><ul>'
			. '<li>' . esc_html__( 'Lock the entire website with one toggle.', 'lock-my-bp' ) . '</li>'
			. '<li>' . esc_html__( 'Whitelist specific pages to remain public.', 'lock-my-bp' ) . '</li>'
			. '<li>' . esc_html__( 'Login and registration pages are auto-whitelisted.', 'lock-my-bp' ) . '</li></ul>',
	),
	array(
		'q' => __( 'Using URL Patterns', 'lock-my-bp' ),
		'a' => '<ul>'
			. '<li><code>/members</code> — ' . esc_html__( 'Exact path match.', 'lock-my-bp' ) . '</li>'
			. '<li><code>/docs/*</code> — ' . esc_html__( 'All pages under /docs/.', 'lock-my-bp' ) . '</li>'
			. '<li><code>#</code> — ' . esc_html__( 'Comment lines (ignored).', 'lock-my-bp' ) . '</li>'
			. '<li>' . esc_html__( 'One URL per line in the textarea.', 'lock-my-bp' ) . '</li></ul>',
	),
	array(
		'q' => __( 'Protection Methods Explained', 'lock-my-bp' ),
		'a' => '<p><strong>' . esc_html__( 'Show Login Form', 'lock-my-bp' ) . '</strong> — ' . esc_html__( 'Displays a login/registration form on the protected page with your restriction message above it.', 'lock-my-bp' ) . '</p>'
			. '<p><strong>' . esc_html__( 'Show Custom Content', 'lock-my-bp' ) . '</strong> — ' . esc_html__( 'Display any HTML or shortcode instead of the default form. Use [bplock_login_form] for a styled form.', 'lock-my-bp' ) . '</p>'
			. '<p><strong>' . esc_html__( 'Redirect to Another Page', 'lock-my-bp' ) . '</strong> — ' . esc_html__( 'Automatically redirect visitors to a page you choose.', 'lock-my-bp' ) . '</p>',
	),
	array(
		'q' => __( 'Available Shortcodes', 'lock-my-bp' ),
		'a' => '<ul>'
			. '<li><code>[bplock_login_form]</code> — ' . esc_html__( 'The plugin\'s styled login/register form.', 'lock-my-bp' ) . '</li>'
			. '<li><code>[wp_login_form]</code> — ' . esc_html__( 'The WordPress default login form.', 'lock-my-bp' ) . '</li>'
			. '<li>' . esc_html__( 'Any third-party form shortcodes (Contact Form 7, WPForms, etc.).', 'lock-my-bp' ) . '</li></ul>',
	),
	array(
		'q' => __( 'Troubleshooting', 'lock-my-bp' ),
		'a' => '<p><strong>' . esc_html__( 'Pages not being protected:', 'lock-my-bp' ) . '</strong></p><ul>'
			. '<li>' . esc_html__( 'Check if Full Protection is overriding your Partial Protection settings.', 'lock-my-bp' ) . '</li>'
			. '<li>' . esc_html__( 'Verify URL patterns match your site structure.', 'lock-my-bp' ) . '</li>'
			. '<li>' . esc_html__( 'Clear your cache after making changes.', 'lock-my-bp' ) . '</li></ul>'
			. '<p><strong>' . esc_html__( 'Redirect loops:', 'lock-my-bp' ) . '</strong></p><ul>'
			. '<li>' . esc_html__( 'Ensure the redirect page is whitelisted in Full Protection.', 'lock-my-bp' ) . '</li>'
			. '<li>' . esc_html__( 'Check that the login page is accessible.', 'lock-my-bp' ) . '</li></ul>',
	),
	array(
		'q' => __( 'Can I override the template files?', 'lock-my-bp' ),
		'a' => '<p>' . esc_html__( 'Yes. Copy the template to: theme-or-child-theme/bp-lock/template.php', 'lock-my-bp' ) . '</p>',
	),
	array(
		'q' => __( 'Will locked content appear in search results?', 'lock-my-bp' ),
		'a' => '<p>' . esc_html__( 'No. Content for locked components or pages will not appear in search results.', 'lock-my-bp' ) . '</p>',
	),
);
?>

<div class="bplock-card">
	<div class="bplock-card__head">
		<p class="bplock-card__title"><?php esc_html_e( 'Frequently Asked Questions', 'lock-my-bp' ); ?></p>
		<p class="bplock-card__desc"><?php esc_html_e( 'Common questions about setting up your private community.', 'lock-my-bp' ); ?></p>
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
		<p class="bplock-card__title"><?php esc_html_e( 'Still Need Help?', 'lock-my-bp' ); ?></p>
	</div>
	<div class="bplock-card__body">
		<div class="bplock-toolbar">
			<a href="https://docs.wbcomdesigns.com/doc_category/buddypress-lock/" class="bplock-btn bplock-btn-secondary" target="_blank" rel="noopener noreferrer">
				<span class="dashicons dashicons-book" aria-hidden="true"></span>
				<?php esc_html_e( 'Documentation', 'lock-my-bp' ); ?>
			</a>
			<a href="https://wbcomdesigns.com/support/" class="bplock-btn bplock-btn-secondary" target="_blank" rel="noopener noreferrer">
				<span class="dashicons dashicons-sos" aria-hidden="true"></span>
				<?php esc_html_e( 'Support Center', 'lock-my-bp' ); ?>
			</a>
			<a href="https://wbcomdesigns.com/contact/" class="bplock-btn bplock-btn-secondary" target="_blank" rel="noopener noreferrer">
				<span class="dashicons dashicons-email" aria-hidden="true"></span>
				<?php esc_html_e( 'Contact Us', 'lock-my-bp' ); ?>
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
			wp_kses_post( __( 'Need more functionality? Get the <a href="%s" target="_blank" rel="noopener noreferrer">Pro version</a>.', 'lock-my-bp' ) ),
			'https://wbcomdesigns.com/downloads/buddypress-private-community-pro/'
		);
		?>
	</div>
</div>
