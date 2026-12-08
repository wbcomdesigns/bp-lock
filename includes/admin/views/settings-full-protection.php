<?php
/**
 * Settings tab: Full Protection.
 *
 * Lock the entire site for logged-out visitors and whitelist the pages
 * that stay public. Writes the sub-keys:
 *   - bplock-complete-site (checkbox 'on')
 *   - bplock-whitelist-urls (textarea)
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

$bplock_complete_on = ( isset( $settings['bplock-complete-site'] ) && 'on' === $settings['bplock-complete-site'] );

$bplock_default_whitelist = "# Homepage (remove this line to force login on homepage)\n/\n\n# WordPress Login Page\nwp-login.php\n\n# BuddyPress/BuddyBoss Register Page\nregister\n\n# BuddyPress Account Activation\nactivate\n/activate/*\n\n# Password Reset Pages\nwp-login.php?action=lostpassword\nwp-login.php?action=rp\nwp-login.php?action=resetpass\n\n# Add your custom URLs below (one per line)\n# Examples:\n# /contact\n# /about-us\n# /docs/*";

$bplock_whitelist_urls = isset( $settings['bplock-whitelist-urls'] ) ? $settings['bplock-whitelist-urls'] : $bplock_default_whitelist;
?>

<?php
// Sentinel: this tab owns the bplock-complete-site checkbox. When the
// box is unchecked it drops out of $_POST; the sentinel lets the
// sanitizer treat that as "off" instead of "not rendered" — so saving
// Full Protection with the toggle off cannot be masked by a stale value
// owned by another tab. See Bp_Lock_Admin_Panel::sanitize_settings().
?>
<input type="hidden" name="bplock_general_settings[bplock_tab_rendered_keys][]" value="bplock-complete-site">

<div class="bplock-card">
	<div class="bplock-card__head">
		<p class="bplock-card__title"><?php esc_html_e( 'Full Site Protection', 'lock-my-bp' ); ?></p>
		<p class="bplock-card__desc"><?php esc_html_e( 'Lock your entire website and specify which pages remain public. Perfect for membership sites.', 'lock-my-bp' ); ?></p>
	</div>
	<div class="bplock-card__body">
		<div class="bplock-field-row">
			<div class="bplock-field-row__text">
				<label for="bplock-complete-site" class="bplock-field-row__label"><?php esc_html_e( 'Enable Full Site Lock', 'lock-my-bp' ); ?></label>
				<p class="description"><?php esc_html_e( 'When enabled, visitors must log in to access any page except those whitelisted below.', 'lock-my-bp' ); ?></p>
			</div>
			<div class="bplock-field-row__control">
				<label class="bplock-switch">
					<input type="checkbox" id="bplock-complete-site" name="bplock_general_settings[bplock-complete-site]" value="on" <?php checked( $bplock_complete_on ); ?>>
					<span class="bplock-switch__slider"></span>
				</label>
			</div>
		</div>
	</div>
</div>

<div class="bplock-card" id="bplock-whitelist-section" style="<?php echo $bplock_complete_on ? '' : 'display:none;'; ?>">
	<div class="bplock-card__head">
		<p class="bplock-card__title"><?php esc_html_e( 'Public Pages (Whitelist)', 'lock-my-bp' ); ?></p>
		<p class="bplock-card__desc"><?php esc_html_e( 'These pages remain accessible without login. One URL per line.', 'lock-my-bp' ); ?></p>
	</div>
	<div class="bplock-card__body">
		<textarea
			id="bplock-whitelist-urls"
			class="bplock-textarea bplock-textarea--code"
			name="bplock_general_settings[bplock-whitelist-urls]"
			rows="18"><?php echo esc_textarea( $bplock_whitelist_urls ); ?></textarea>

		<div class="bplock-toolbar">
			<button type="button" class="bplock-btn bplock-btn-secondary bplock-btn-sm" id="bplock-reset-whitelist" data-bplock-confirm="reset-whitelist">
				<?php esc_html_e( 'Reset Defaults', 'lock-my-bp' ); ?>
			</button>
			<button type="button" class="bplock-btn bplock-btn-secondary bplock-btn-sm" id="bplock-clear-whitelist" data-bplock-confirm="clear-whitelist">
				<?php esc_html_e( 'Clear All', 'lock-my-bp' ); ?>
			</button>
			<button type="button" class="bplock-btn bplock-btn-secondary bplock-btn-sm" id="bplock-add-current-pages">
				<span class="dashicons dashicons-plus" aria-hidden="true"></span>
				<?php esc_html_e( 'Add All Pages', 'lock-my-bp' ); ?>
			</button>
			<button type="button" class="bplock-btn bplock-btn-secondary bplock-btn-sm" id="bplock-remove-duplicates">
				<span class="dashicons dashicons-filter" aria-hidden="true"></span>
				<?php esc_html_e( 'Remove Duplicates', 'lock-my-bp' ); ?>
			</button>
		</div>
		<p class="description">
			<span class="dashicons dashicons-info-outline" aria-hidden="true"></span>
			<?php esc_html_e( '"Add All Pages" skips pages that are already in your whitelist.', 'lock-my-bp' ); ?>
		</p>
	</div>
</div>

<div class="bplock-notice <?php echo $bplock_complete_on ? 'bplock-notice--success' : 'bplock-notice--info'; ?>">
	<span class="dashicons <?php echo $bplock_complete_on ? 'dashicons-shield-alt' : 'dashicons-shield'; ?>" aria-hidden="true"></span>
	<div>
		<?php if ( $bplock_complete_on ) : ?>
			<strong><?php esc_html_e( 'Protection Active', 'lock-my-bp' ); ?></strong>
			<?php esc_html_e( 'Your site is locked for logged-out visitors.', 'lock-my-bp' ); ?>
		<?php else : ?>
			<strong><?php esc_html_e( 'Protection Inactive', 'lock-my-bp' ); ?></strong>
			<?php esc_html_e( 'Enable the toggle above to lock your whole site.', 'lock-my-bp' ); ?>
		<?php endif; ?>
	</div>
</div>
