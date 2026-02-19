<?php
/**
 * Private Community Partial Protection Settings.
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

$general_settings = get_option( 'bplock_general_settings', true );

// Get BuddyPress components.
$bp_components = array();
if ( ( defined( 'BPLOCK_IS_BP_ACTIVE' ) && BPLOCK_IS_BP_ACTIVE ) || ( class_exists( 'BuddyPress' ) && isset( buddypress()->buddyboss ) ) ) {
	$bp_components = array(
		'members'  => esc_html__( 'Members', 'bp-lock' ),
		'groups'   => esc_html__( 'Groups', 'bp-lock' ),
		'activity' => esc_html__( 'Site Wide Activity', 'bp-lock' ),
	);

	if ( defined( 'BPLOCK_IS_MULTISITE' ) && BPLOCK_IS_MULTISITE && defined( 'BPLOCK_IS_BP_NETWORK_ACTIVE' ) && BPLOCK_IS_BP_NETWORK_ACTIVE ) {
		$bp_components['blogs'] = esc_html__( 'Blogs (Sites)', 'bp-lock' );
	}
}

// Get saved selections - check both new and old locations for backward compatibility.
$locked_bp_components = array();
if ( isset( $general_settings['bp-components'] ) ) {
	// New location in general settings.
	$locked_bp_components = $general_settings['bp-components'];
}

// Handle URLs - migrate from old page IDs if needed.
$locked_urls = isset( $general_settings['locked-urls'] ) ? $general_settings['locked-urls'] : '';
if ( empty( $locked_urls ) ) {
	// Check if old page IDs exist.
	$old_locked_pages = get_option( 'bplock-pages', array() );
	if ( ! empty( $old_locked_pages ) && is_array( $old_locked_pages ) ) {
		$migration_urls = array( '# Migrated from old page settings' );
		foreach ( $old_locked_pages as $page_id ) {
			$page_url = str_replace( home_url(), '', get_permalink( $page_id ) );
			if ( $page_url ) {
				$migration_urls[] = $page_url;
			}
		}
		$locked_urls = implode( "\n", $migration_urls );
		// Save migration.
		$general_settings['locked-urls'] = $locked_urls;
		update_option( 'bplock_general_settings', $general_settings );
	}
}

// Default locked URLs if empty.
if ( empty( $locked_urls ) ) {
	$locked_urls = "# Add URLs to protect (one per line)\n# Examples:\n# /members-only\n# /private-page\n# /documents/*\n# https://example.com/specific-page";
}
?>
<div class="wbcom-tab-content">
	<form action="options.php" method="POST">
		<?php
		settings_fields( 'bplock_general_settings' );
		do_settings_sections( 'bplock_general_settings' );

		// Preserve settings from other tabs.
		$preserved_fields = array(
			'bplock-complete-site',
			'bplock-whitelist-urls',
			'locked_content',
			'lr-form',
			'custom_form_content',
			'logout_redirect_page',
		);

		foreach ( $preserved_fields as $field ) {
			if ( isset( $general_settings[ $field ] ) ) {
				if ( is_array( $general_settings[ $field ] ) ) {
					// Handle array fields.
					foreach ( $general_settings[ $field ] as $value ) {
						echo '<input type="hidden" name="bplock_general_settings[' . esc_attr( $field ) . '][]" value="' . esc_attr( $value ) . '">';
					}
				} else {
					// For multiline text fields, use esc_attr to preserve line breaks.
					echo '<input type="hidden" name="bplock_general_settings[' . esc_attr( $field ) . ']" value="' . esc_attr( $general_settings[ $field ] ) . '">';
				}
			}
		}
		?>
		<div class="wrap">
			<div class="wbcom-welcome-main-wrapper">
				<div class="wbcom-admin-title-section">
					<h3><?php esc_html_e( 'Partial Protection', 'bp-lock' ); ?></h3>
					<p class="description"><?php esc_html_e( 'Protect specific components and pages while keeping the rest of your site public.', 'bp-lock' ); ?></p>
				</div>
				<div class="wbcom-admin-option-wrap wbcom-admin-option-wrap-view">
					<div class='bplock-general-settings-container'>
						<div class="form-table">
							
							<!-- BuddyPress Components Selection -->
							<?php
							if ( ! empty( $bp_components ) ) {
								$plugin_name = isset( buddypress()->buddyboss ) ? 'BuddyBoss' : 'BuddyPress';
								?>
								<div class="wbcom-settings-section-wrap">
									<div class="wbcom-settings-section-options-heading">
										<label>
											<i class="dashicons dashicons-buddicons-buddypress-logo" style="font-size: 20px; vertical-align: middle; margin-right: 5px;"></i>
											<?php /* translators: %s: Plugin name (BuddyPress or BuddyBoss) */ ?>
											<?php printf( esc_html__( '%s Components', 'bp-lock' ), esc_html( $plugin_name ) ); ?>
										</label>
										<p class="description"><?php esc_html_e( 'Check the components that should require login to access.', 'bp-lock' ); ?></p>
									</div>
									<div class="wbcom-settings-section-options">
										<div style="display: flex; flex-direction: column; gap: 15px;">
											<?php
											foreach ( $bp_components as $slug => $bp_component ) {
												$checked = ( is_array( $locked_bp_components ) && in_array( $slug, $locked_bp_components, true ) ) ? 'checked' : '';
												?>
												<label style="display: flex; align-items: center; cursor: pointer;">
													<input type="checkbox" 
															name="bplock_general_settings[bp-components][]" 
															value="<?php echo esc_attr( $slug ); ?>" 
															<?php echo esc_attr( $checked ); ?>
															style="margin-right: 10px;">
													<span style="font-size: 14px;"><?php echo esc_html( $bp_component ); ?></span>
												</label>
											<?php } ?>
										</div>
									</div>
								</div>
							<?php } ?>

							<!-- URLs to Protect -->
							<div class="wbcom-settings-section-wrap">
								<div class="wbcom-settings-section-options-heading">
									<label for="bplock-locked-urls">
										<i class="dashicons dashicons-admin-links" style="font-size: 20px; vertical-align: middle; margin-right: 5px;"></i>
										<?php esc_html_e( 'Protected URLs', 'bp-lock' ); ?>
									</label>
									<p class="description"><?php esc_html_e( 'Enter URLs that should be protected. One URL per line, use * for wildcards.', 'bp-lock' ); ?></p>
								</div>
								<div class="wbcom-settings-section-options">
									<textarea 
										id="bplock-locked-urls" 
										name="bplock_general_settings[locked-urls]" 
										rows="10" 
										cols="50" 
										style="width: 100%; max-width: 600px; font-family: 'Courier New', monospace; font-size: 13px;"><?php echo esc_textarea( $locked_urls ); ?></textarea>
								</div>
							</div>

							<div class="wbcom-settings-section-wrap" style="background: #f0f0f1; padding: 15px; border-radius: 5px; margin-top: 20px;">
								<p style="margin: 0;">
									<i class="dashicons dashicons-info" style="color: #2271b1;"></i>
									<strong><?php esc_html_e( 'Quick Tips:', 'bp-lock' ); ?></strong>
								</p>
								<ul style="margin: 10px 0 0 25px;">
									<li><?php esc_html_e( 'Use # for comments', 'bp-lock' ); ?></li>
									<li><?php esc_html_e( 'Use * for wildcards (/docs/*)', 'bp-lock' ); ?></li>
									<li><?php esc_html_e( 'Full Protection overrides these settings', 'bp-lock' ); ?></li>
								</ul>
							</div>

						</div>
						<div class="bplock-submit">
							<?php submit_button(); ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</form>
</div>