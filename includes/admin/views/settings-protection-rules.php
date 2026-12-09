<?php
/**
 * Settings tab: Protection Rules.
 *
 * Decides what a logged-out visitor sees on a protected page: the
 * plugin login form (with a restriction message), custom content, or a
 * redirect to another page. Writes the sub-keys:
 *   - lr-form             (radio)
 *   - custom_form_content (rich text)
 *   - logout_redirect_page (int page ID)
 *   - locked_content      (rich text)
 * into the shared bplock_general_settings option. Posted inside the
 * layout's <form action="options.php">; this partial emits FIELDS ONLY.
 *
 * @package    Bp_Lock
 * @subpackage Bp_Lock/includes/admin/views
 * @since      2.3.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Parent view provides $settings.
 *
 * @var array $settings
 */

$bplock_lr_form             = isset( $settings['lr-form'] ) ? $settings['lr-form'] : 'plugin_form';
$bplock_custom_form_content = isset( $settings['custom_form_content'] ) ? $settings['custom_form_content'] : '';
$bplock_locked_content      = isset( $settings['locked_content'] ) ? $settings['locked_content'] : '';
$bplock_redirect_page_id    = isset( $settings['logout_redirect_page'] ) ? $settings['logout_redirect_page'] : '';

$bplock_custom_style   = ( 'custom_form' === $bplock_lr_form ) ? '' : 'display:none;';
$bplock_redirect_style = ( 'page_redirect' === $bplock_lr_form ) ? '' : 'display:none;';
$bplock_message_style  = ( 'plugin_form' === $bplock_lr_form ) ? '' : 'display:none;';

/*
 * Published pages for the redirect select.
 *
 * Bounded on purpose: this used to be an unbounded
 * `SELECT ID, post_title FROM wp_posts`, which rendered one <option> per
 * published page. On a site with thousands of pages that is both a heavy query
 * and an unusable control. The currently saved page is always appended so a
 * saved value can never silently vanish from the list.
 */
$bplock_wp_pages = array();

/**
 * Filter how many pages appear in the redirect-page picker.
 *
 * @since 2.4.0
 * @param int $limit Maximum number of pages listed.
 */
$bplock_page_limit = max( 1, (int) apply_filters( 'bplock_redirect_page_limit', 200 ) );

$bplock_pages = get_posts(
	array(
		'post_type'              => 'page',
		'post_status'            => 'publish',
		'posts_per_page'         => $bplock_page_limit,
		'orderby'                => 'title',
		'order'                  => 'ASC',
		'no_found_rows'          => true,
		'update_post_term_cache' => false,
		'update_post_meta_cache' => false,
	)
);

foreach ( $bplock_pages as $bplock_page ) {
	$bplock_wp_pages[ $bplock_page->ID ] = $bplock_page->post_title;
}

// Keep the saved selection in the list even when it falls outside the limit.
if ( ! empty( $bplock_redirect_page_id ) && ! isset( $bplock_wp_pages[ (int) $bplock_redirect_page_id ] ) ) {
	$bplock_saved_page = get_post( (int) $bplock_redirect_page_id );
	if ( $bplock_saved_page instanceof WP_Post ) {
		$bplock_wp_pages[ $bplock_saved_page->ID ] = $bplock_saved_page->post_title;
	}
}
?>

<div class="bplock-card">
	<div class="bplock-card__head">
		<p class="bplock-card__title"><?php esc_html_e( 'Protection Method', 'lock-my-bp' ); ?></p>
		<p class="bplock-card__desc"><?php esc_html_e( 'Choose how to handle logged-out visitors on protected pages.', 'lock-my-bp' ); ?></p>
	</div>
	<div class="bplock-card__body">
		<div class="bplock-radio-list">
			<label class="bplock-radio">
				<input type="radio" class="lr-form" name="bplock_general_settings[lr-form]" value="plugin_form" data-id="plugin_form" <?php checked( 'plugin_form', $bplock_lr_form ); ?>>
				<span class="bplock-radio__label"><?php esc_html_e( 'Show Login Form', 'lock-my-bp' ); ?></span>
			</label>
			<label class="bplock-radio">
				<input type="radio" class="lr-form" name="bplock_general_settings[lr-form]" value="custom_form" data-id="custom_form" <?php checked( 'custom_form', $bplock_lr_form ); ?>>
				<span class="bplock-radio__label"><?php esc_html_e( 'Show Custom Content', 'lock-my-bp' ); ?></span>
			</label>
			<label class="bplock-radio">
				<input type="radio" class="lr-form" name="bplock_general_settings[lr-form]" value="page_redirect" data-id="page_redirect" <?php checked( 'page_redirect', $bplock_lr_form ); ?>>
				<span class="bplock-radio__label"><?php esc_html_e( 'Redirect to Another Page', 'lock-my-bp' ); ?></span>
			</label>
		</div>
	</div>
</div>

<div class="bplock-card custom_form" style="<?php echo esc_attr( $bplock_custom_style ); ?>">
	<div class="bplock-card__head">
		<p class="bplock-card__title"><?php esc_html_e( 'Custom Content', 'lock-my-bp' ); ?></p>
		<p class="bplock-card__desc"><?php esc_html_e( 'Add custom HTML or shortcodes to display instead of the login form.', 'lock-my-bp' ); ?></p>
	</div>
	<div class="bplock-card__body">
		<?php
		if ( empty( $bplock_custom_form_content ) ) {
			$bplock_custom_form_content = __( '<strong>Members-Only Content</strong><br>This content is exclusively available to our registered members. Please sign in to your account or create one to unlock full access to our community features, resources, and discussions.', 'lock-my-bp' );
		}
		wp_editor(
			$bplock_custom_form_content,
			'bplock-custom-form-content',
			array(
				'textarea_rows' => 8,
				'textarea_name' => 'bplock_general_settings[custom_form_content]',
			)
		);
		?>
		<p class="description">
			<?php esc_html_e( 'Examples:', 'lock-my-bp' ); ?>
			<code>[bplock_login_form]</code>, <code>[wp_login_form]</code>
		</p>
	</div>
</div>

<div class="bplock-card" id="logout_redirect_page" style="<?php echo esc_attr( $bplock_redirect_style ); ?>">
	<div class="bplock-card__head">
		<p class="bplock-card__title"><?php esc_html_e( 'Redirect Page', 'lock-my-bp' ); ?></p>
		<p class="bplock-card__desc"><?php esc_html_e( 'Select the page visitors are redirected to. The redirect page itself stays accessible.', 'lock-my-bp' ); ?></p>
	</div>
	<div class="bplock-card__body">
		<select class="bplock-select" name="bplock_general_settings[logout_redirect_page]" id="bplock-logout-redirect-page">
			<option value=""><?php esc_html_e( 'Select Page', 'lock-my-bp' ); ?></option>
			<?php foreach ( $bplock_wp_pages as $bplock_page_id => $bplock_page_title ) : ?>
				<option value="<?php echo esc_attr( (string) $bplock_page_id ); ?>" <?php selected( (int) $bplock_page_id, (int) $bplock_redirect_page_id ); ?>>
					<?php echo esc_html( $bplock_page_title ); ?>
				</option>
			<?php endforeach; ?>
		</select>
	</div>
</div>

<div class="bplock-card" id="wp-bplock-locked-content-wrap-view" style="<?php echo esc_attr( $bplock_message_style ); ?>">
	<div class="bplock-card__head">
		<p class="bplock-card__title"><?php esc_html_e( 'Restriction Message', 'lock-my-bp' ); ?></p>
		<p class="bplock-card__desc"><?php esc_html_e( 'This message appears above the login form to explain why login is required.', 'lock-my-bp' ); ?></p>
	</div>
	<div class="bplock-card__body">
		<?php
		if ( empty( $bplock_locked_content ) ) {
			/*
			 * FIXED: legacy filter name typo `bploc_default_locked_message`
			 * (missing the "k") corrected to `bplock_default_locked_message`
			 * to match the canonical filter used elsewhere. The broken name
			 * was never a working extension contract.
			 */
			$bplock_locked_content = apply_filters( 'bplock_default_locked_message', __( '<strong>Members-Only Content</strong><br>This content is exclusively available to our registered members. Please sign in to your account or create one to unlock full access to our community features, resources, and discussions.', 'lock-my-bp' ) );
		}
		wp_editor(
			$bplock_locked_content,
			'bplock-locked-content',
			array(
				'textarea_rows' => 5,
				'textarea_name' => 'bplock_general_settings[locked_content]',
				'media_buttons' => false,
				'teeny'         => true,
				'quicktags'     => true,
			)
		);
		?>
	</div>
</div>
