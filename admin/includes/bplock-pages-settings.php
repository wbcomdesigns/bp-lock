<?php
/**
 * BuddyPress Lock Pages tab Setting  Content.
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
global $bplock;
$pages    = get_pages(); //phpcs:ignore
$bp_pages = '';
$wp_pages = array();
if ( BPLOCK_IS_BP_ACTIVE ) {
	$bp_pages = get_option( 'bp-pages' );
}
foreach ( $pages as $page ) { //phpcs:ignore
	$wp_pages[ $page->ID ] = $page->post_title;
}
foreach ( $wp_pages as $pgid => $pg_title ) {
	if ( $bp_pages && in_array( $pgid, $bp_pages ) ) { //phpcs:ignore
		// unset( $wp_pages[$pgid] );
	}
}

$locked_pages = get_option( 'bplock-pages', true );
?>
<div class="wbcom-tab-content">
<form action="options.php" method="POST">
	<?php
		settings_fields( 'bplock-pages' );
		do_settings_sections( 'bplock-pages' );
	?>
	<div class="wrap">
		<div class="wbcom-welcome-main-wrapper">
		<div class="wbcom-admin-title-section">
			<h3><?php esc_html_e( 'Pages Lock Settings', 'bp-lock' ); ?></h3>			
		</div><!-- .wbcom-welcome-head -->
		<div class='bplock-pages-settings-container'>
			<div class="wbcom-admin-option-wrap wbcom-admin-option-wrap-view">
			<div class="bplock-general-settings-container">
			<div class="form-table">
				<div class="wbcom-settings-section-wrap" style="overflow: unset;">
					<!-- PAGES LIST -->
						<div class="wbcom-settings-section-options-heading">
							<label for="bplock-pages-list"><?php esc_html_e( 'WordPress Pages', 'bp-lock' ); ?></label>					
							<p class="description wcpq-selection-tags">
								<a href="javascript:void(0);" id="bplock-select-all"><?php esc_html_e( 'Select All', 'bp-lock' ); ?></a> /
								<a href="javascript:void(0);" id="bplock-unselect-all"><?php esc_html_e( 'Unselect All', 'bp-lock' ); ?></a>
							</p>
						</div>
						<div class="wbcom-settings-section-options bplock-pages-slected">
							<select id="bplock-pages-list" name="bplock-pages[]" multiple>
								<?php if ( ! empty( $wp_pages ) ) { ?>
									<?php foreach ( $wp_pages as $pgid => $wp_page ) { ?>
										<?php $selected = ( is_array( $locked_pages ) && in_array( $pgid, $locked_pages ) ) ? 'selected' : ''; ?>
										<option value="<?php echo esc_attr( $pgid ); ?>" <?php echo esc_html( $selected ); ?>><?php echo esc_html( $wp_page ); ?></option>
									<?php } ?>
								<?php } ?>
							</select>
							<p class="description"><?php esc_html_e( 'Select the WordPress pages that you wish to get locked for loggedout users.', 'bp-lock' ); ?></p>
						</div>
				</div>
			</div>
			<div class="bplock-submit">
				<?php submit_button(); ?>
			</div>
			</div>
			</div>
		</div>
	</div>
	</div>
</form>
</div>
