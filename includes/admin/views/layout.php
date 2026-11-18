<?php
/**
 * Admin page layout: page header, sidebar nav, body slot.
 *
 * Receives from Bp_Lock_Admin_Panel::render_page():
 *
 * @var array  $bplock_tabs         Tab registry keyed by slug.
 * @var string $active              Active tab slug.
 * @var string $page_url            Base URL (admin.php?page=bp-lock).
 * @var array  $settings            bplock_general_settings option.
 * @var string $view                View slug (e.g. 'welcome', 'settings-partial-protection').
 * @var string $view_path           Absolute path to the partial.
 * @var bool   $in_settings_group   True when the active tab is a Settings tab.
 * @var string $settings_form_group register_setting() group for settings_fields().
 *
 * @package    Bp_Lock
 * @subpackage Bp_Lock/includes/admin/views
 * @since      2.3.0
 */

defined( 'ABSPATH' ) || exit;

$bplock_version = defined( 'BPLOCK_PLUGIN_VERSION' ) ? BPLOCK_PLUGIN_VERSION : '';
?>
<div class="wrap bplock-admin">

	<header class="bplock-page-header">
		<div class="bplock-page-header__title">
			<span class="dashicons dashicons-lock" aria-hidden="true"></span>
			<div>
				<h1><?php esc_html_e( 'Private Community', 'bp-lock' ); ?></h1>
				<p class="bplock-page-header__subtitle"><?php esc_html_e( 'Lock your BuddyPress community for logged-out visitors — protect specific pages and components, or the entire site.', 'bp-lock' ); ?></p>
			</div>
		</div>
		<div class="bplock-page-header__actions">
			<?php if ( $bplock_version ) : ?>
				<span class="bplock-version-pill">v<?php echo esc_html( $bplock_version ); ?></span>
			<?php endif; ?>
		</div>
	</header>

	<?php
	/*
	 * Without this marker, core's common.js re-parents every .notice to
	 * sit right after the first <h1> it finds, which slots the "Settings
	 * saved" banner between our title and its subtitle instead of below
	 * the whole header.
	 */
	?>
	<hr class="wp-header-end">

	<div class="bplock-settings-layout">

		<aside class="bplock-settings-sidebar">
			<div class="bplock-settings-sidebar-brand">
				<span class="bplock-settings-brand-icon" aria-hidden="true">
					<span class="dashicons dashicons-lock"></span>
				</span>
				<div class="bplock-settings-brand-text">
					<p class="bplock-settings-brand-name"><?php esc_html_e( 'Private Community', 'bp-lock' ); ?></p>
					<p class="bplock-settings-brand-sub"><?php esc_html_e( 'Plugin', 'bp-lock' ); ?></p>
				</div>
			</div>
			<nav class="bplock-settings-sidebar-nav" aria-label="<?php esc_attr_e( 'Private Community navigation', 'bp-lock' ); ?>">
				<?php
				$bplock_printed_groups = array();
				$bplock_group_labels   = array(
					'settings' => esc_html__( 'Settings', 'bp-lock' ),
					'account'  => esc_html__( 'Help', 'bp-lock' ),
				);
				foreach ( $bplock_tabs as $bplock_slug => $bplock_tab ) {
					$bplock_group = isset( $bplock_tab['group'] ) ? $bplock_tab['group'] : 'main';
					if ( 'main' !== $bplock_group && ! in_array( $bplock_group, $bplock_printed_groups, true ) ) {
						echo '<div class="bplock-snav-divider" role="separator"></div>';
						if ( isset( $bplock_group_labels[ $bplock_group ] ) ) {
							echo '<p class="bplock-snav-section-label">' . esc_html( $bplock_group_labels[ $bplock_group ] ) . '</p>';
						}
						$bplock_printed_groups[] = $bplock_group;
					}
					$bplock_classes  = 'bplock-snav-link';
					$bplock_classes .= $active === $bplock_slug ? ' bplock-snav-link--active' : '';
					echo '<a href="' . esc_url( $page_url . '&tab=' . $bplock_slug ) . '" class="' . esc_attr( $bplock_classes ) . '">';
					echo '<span class="dashicons ' . esc_attr( $bplock_tab['icon'] ) . '" aria-hidden="true"></span>';
					echo esc_html( $bplock_tab['label'] );
					echo '</a>';
				}
				?>

				<div class="bplock-snav-divider" role="separator"></div>
				<p class="bplock-snav-section-label"><?php esc_html_e( 'Resources', 'bp-lock' ); ?></p>
				<a href="https://docs.wbcomdesigns.com/doc_category/buddypress-lock/" class="bplock-snav-link" target="_blank" rel="noopener noreferrer">
					<span class="dashicons dashicons-book" aria-hidden="true"></span>
					<?php esc_html_e( 'Documentation', 'bp-lock' ); ?>
					<span class="dashicons dashicons-external bplock-snav-link__ext" aria-hidden="true"></span>
					<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'bp-lock' ); ?></span>
				</a>
			</nav>
		</aside>

		<div class="bplock-settings-main">
			<?php settings_errors(); ?>
			<?php if ( $in_settings_group ) : ?>
				<form method="post" action="options.php" id="bplock-settings-form">
					<?php settings_fields( $settings_form_group ); ?>
					<?php
					if ( file_exists( $view_path ) ) {
						include $view_path;
					}
					?>
					<div class="bplock-card bplock-save-bar-card">
						<div class="bplock-save-bar">
							<?php submit_button( __( 'Save Settings', 'bp-lock' ), 'primary bplock-btn bplock-btn-primary', 'submit', false ); ?>
						</div>
					</div>
				</form>
			<?php else : ?>
				<?php
				if ( file_exists( $view_path ) ) {
					include $view_path;
				}
				?>
			<?php endif; ?>
		</div>

	</div>
</div>
