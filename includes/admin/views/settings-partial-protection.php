<?php
/**
 * Settings tab: Partial Protection.
 *
 * Lock specific BuddyPress components and individual page URLs while
 * keeping the rest of the site public. Writes the sub-keys:
 *   - bp-components (array)
 *   - locked-urls   (textarea)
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

// BuddyPress components the lock can switch off for visitors.
$bplock_bp_components = array(
	'members'  => esc_html__( 'Members', 'lock-my-bp' ),
	'groups'   => esc_html__( 'Groups', 'lock-my-bp' ),
	'activity' => esc_html__( 'Site Wide Activity', 'lock-my-bp' ),
);
if ( is_multisite() && bp_is_active( 'blogs' ) ) {
	$bplock_bp_components['blogs'] = esc_html__( 'Blogs (Sites)', 'lock-my-bp' );
}

$bplock_locked_components = ( isset( $settings['bp-components'] ) && is_array( $settings['bp-components'] ) ) ? $settings['bp-components'] : array();

// Legacy page-ID lists are converted to these rules once, by bplock_upgrade().
$bplock_locked_urls = isset( $settings['locked-urls'] ) ? $settings['locked-urls'] : '';
if ( empty( $bplock_locked_urls ) ) {
	$bplock_locked_urls = "# Add URLs to protect (one per line)\n# Examples:\n# /members-only\n# /private-page\n# /documents/*\n# https://example.com/specific-page";
}

$bplock_plugin_label = 'BuddyPress';
?>

<?php
// Sentinel: this tab owns the bp-components array key. When every box is
// unchecked the key drops out of $_POST; the sentinel lets the sanitizer
// treat that as "cleared" instead of "not rendered". See
// Bp_Lock_Admin_Panel::sanitize_settings() and Playbook 7.1.
?>
<input type="hidden" name="bplock_general_settings[bplock_tab_rendered_keys][]" value="bp-components">

<?php
/*
 * Full Protection short-circuits bplock_lock_pages() before any Partial rule
 * is evaluated, so everything on this tab is inert while it is on. Until 2.4.0
 * the only hint was a tip line, and this tab happily showed saved components
 * and URLs as though they were active.
 */
if ( isset( $settings['bplock-complete-site'] ) && 'on' === $settings['bplock-complete-site'] ) :
	?>
	<div class="bplock-card">
		<div class="bplock-card__body">
			<div class="bplock-notice bplock-notice--warn">
				<span class="dashicons dashicons-lock" aria-hidden="true"></span>
				<div>
					<strong><?php esc_html_e( 'Full Protection is on, so nothing on this tab is being applied.', 'lock-my-bp' ); ?></strong>
					<p>
						<?php
						printf(
							/* translators: %s: link to the Full Protection tab. */
							esc_html__( 'Your whole site is locked and these rules are ignored until you turn it off on the %s tab. Your settings here are saved and will apply again.', 'lock-my-bp' ),
							'<a href="' . esc_url( admin_url( 'admin.php?page=bp-lock&tab=full-protection' ) ) . '">' . esc_html__( 'Full Protection', 'lock-my-bp' ) . '</a>'
						);
						?>
					</p>
				</div>
			</div>
		</div>
	</div>
	<?php
endif;
?>

<div class="bplock-card">
	<div class="bplock-card__head">
		<p class="bplock-card__title"><?php esc_html_e( 'Partial Protection', 'lock-my-bp' ); ?></p>
		<p class="bplock-card__desc"><?php esc_html_e( 'Protect specific components and pages while keeping the rest of your site public.', 'lock-my-bp' ); ?></p>
	</div>
</div>

<div class="bplock-card">
	<div class="bplock-card__head">
		<p class="bplock-card__title">
			<?php
			/* translators: %s: Plugin name (BuddyPress or BuddyBoss). */
			printf( esc_html__( '%s Components', 'lock-my-bp' ), esc_html( $bplock_plugin_label ) );
			?>
		</p>
		<p class="bplock-card__desc"><?php esc_html_e( 'Check the components that should require login to access.', 'lock-my-bp' ); ?></p>
	</div>
	<div class="bplock-card__body">
		<div class="bplock-check-list">
			<?php foreach ( $bplock_bp_components as $bplock_slug => $bplock_component ) : ?>
				<label class="bplock-check">
					<input type="checkbox"
						name="bplock_general_settings[bp-components][]"
						value="<?php echo esc_attr( $bplock_slug ); ?>"
						<?php checked( is_array( $bplock_locked_components ) && in_array( $bplock_slug, $bplock_locked_components, true ) ); ?>>
					<span class="bplock-check__label"><?php echo esc_html( $bplock_component ); ?></span>
				</label>
			<?php endforeach; ?>
		</div>
	</div>
</div>

<div class="bplock-card">
	<div class="bplock-card__head">
		<p class="bplock-card__title"><?php esc_html_e( 'Protected URLs', 'lock-my-bp' ); ?></p>
		<p class="bplock-card__desc"><?php esc_html_e( 'Enter URLs that should be protected. One URL per line, use * for wildcards.', 'lock-my-bp' ); ?></p>
	</div>
	<div class="bplock-card__body">
		<textarea
			id="bplock-locked-urls"
			class="bplock-textarea bplock-textarea--code"
			name="bplock_general_settings[locked-urls]"
			rows="10"><?php echo esc_textarea( $bplock_locked_urls ); ?></textarea>
		<div class="bplock-notice bplock-notice--info">
			<span class="dashicons dashicons-info" aria-hidden="true"></span>
			<div>
				<strong><?php esc_html_e( 'Quick tips', 'lock-my-bp' ); ?></strong>
				<ul class="bplock-tip-list">
					<li><?php esc_html_e( 'Use # for comment lines', 'lock-my-bp' ); ?></li>
					<li><?php esc_html_e( 'Use * for wildcards, e.g. /docs/*', 'lock-my-bp' ); ?></li>
					<li><?php esc_html_e( 'Full Protection overrides these settings', 'lock-my-bp' ); ?></li>
				</ul>
			</div>
		</div>
	</div>
</div>
