<?php
/**
 * WB Plugins hub — landing dashboard at ?page=wbcomplugins.
 *
 * Lists every Wbcom plugin that has registered a submenu under the
 * shared wbcomplugins parent. Peer plugins appear automatically once
 * their admin page is in the WordPress menu table.
 *
 * Legacy wbcom-wrapper plugins register four boilerplate helper pages
 * (Our Plugins, Our Themes, Support, License) under this hub. Those are
 * not real plugins and must not appear as cards — we filter them out via
 * wbcom_hub_wrapper_helper_slugs. See references/wbcom-wrapper-migration.md
 * Part 15.
 *
 * @package    Bp_Lock
 * @subpackage Bp_Lock/includes/admin/views
 * @since      2.3.0
 */

defined( 'ABSPATH' ) || exit;

$bplock_submenu_entries = isset( $GLOBALS['submenu']['wbcomplugins'] ) && is_array( $GLOBALS['submenu']['wbcomplugins'] )
	? $GLOBALS['submenu']['wbcomplugins']
	: array();

// Slugs of the legacy wbcom-wrapper boilerplate helper pages. They are
// not plugins, so they must not appear as cards. Filterable so Pro
// modules or future wrapper slugs can be added.
$bplock_wrapper_helper_slugs = apply_filters(
	'wbcom_hub_wrapper_helper_slugs',
	array(
		'wbcom-plugins-page',
		'wbcom-themes-page',
		'wbcom-support-page',
		'wbcom-license-page',
	)
);

$bplock_plugins = array();
foreach ( $bplock_submenu_entries as $bplock_entry ) {
	$bplock_slug = isset( $bplock_entry[2] ) ? (string) $bplock_entry[2] : '';
	if ( '' === $bplock_slug || 'wbcomplugins' === $bplock_slug ) {
		continue;
	}
	if ( in_array( $bplock_slug, $bplock_wrapper_helper_slugs, true ) ) {
		continue;
	}
	$bplock_plugins[] = array(
		'slug'       => $bplock_slug,
		'menu_title' => isset( $bplock_entry[0] ) ? wp_strip_all_tags( (string) $bplock_entry[0] ) : $bplock_slug,
		'page_title' => isset( $bplock_entry[3] ) ? wp_strip_all_tags( (string) $bplock_entry[3] ) : '',
		'url'        => admin_url( 'admin.php?page=' . rawurlencode( $bplock_slug ) ),
	);
}

$bplock_plugin_count = count( $bplock_plugins );
?>
<div class="wrap bplock-admin">
	<header class="bplock-page-header">
		<div class="bplock-page-header__title">
			<span class="dashicons dashicons-lightbulb" aria-hidden="true"></span>
			<div>
				<h1><?php esc_html_e( 'WB Plugins', 'lock-my-bp' ); ?></h1>
				<p class="bplock-page-header__subtitle">
					<?php
					echo esc_html(
						sprintf(
							/* translators: %d: active Wbcom plugin count */
							_n(
								'%d Wbcom plugin active on this site.',
								'%d Wbcom plugins active on this site.',
								$bplock_plugin_count,
								'lock-my-bp'
							),
							$bplock_plugin_count
						)
					);
					?>
				</p>
			</div>
		</div>
	</header>

	<?php if ( 0 === $bplock_plugin_count ) : ?>
		<div class="bplock-empty-state">
			<span class="bplock-empty-state__icon" aria-hidden="true">
				<span class="dashicons dashicons-lightbulb"></span>
			</span>
			<p class="bplock-empty-state__title"><?php esc_html_e( 'No Wbcom plugins attached to this hub yet', 'lock-my-bp' ); ?></p>
			<p class="bplock-empty-state__desc">
				<?php esc_html_e( 'Activate one or more Wbcom plugins and they will appear here automatically.', 'lock-my-bp' ); ?>
			</p>
		</div>
	<?php else : ?>
		<div class="bplock-hub-grid">
			<?php foreach ( $bplock_plugins as $bplock_plugin ) : ?>
				<a href="<?php echo esc_url( $bplock_plugin['url'] ); ?>" class="bplock-hub-card">
					<span class="bplock-hub-card__icon" aria-hidden="true">
						<span class="dashicons dashicons-admin-plugins"></span>
					</span>
					<span class="bplock-hub-card__title"><?php echo esc_html( $bplock_plugin['menu_title'] ); ?></span>
					<?php if ( ! empty( $bplock_plugin['page_title'] ) && $bplock_plugin['page_title'] !== $bplock_plugin['menu_title'] ) : ?>
						<span class="bplock-hub-card__subtitle"><?php echo esc_html( $bplock_plugin['page_title'] ); ?></span>
					<?php endif; ?>
					<span class="bplock-hub-card__cta">
						<?php esc_html_e( 'Open settings', 'lock-my-bp' ); ?>
						<span class="dashicons dashicons-arrow-right-alt" aria-hidden="true"></span>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<div class="bplock-card bplock-hub-about">
		<div class="bplock-card__head">
			<p class="bplock-card__title"><?php esc_html_e( 'About WB Plugins', 'lock-my-bp' ); ?></p>
		</div>
		<div class="bplock-card__body">
			<p class="bplock-hub-about__lead">
				<?php esc_html_e( 'This hub is the single entry point for every Wbcom Designs plugin installed on your site. Each plugin lives on its own page under this menu and keeps its own settings and data.', 'lock-my-bp' ); ?>
			</p>
			<p>
				<a href="https://wbcomdesigns.com/" target="_blank" rel="noopener noreferrer">
					<?php esc_html_e( 'Visit wbcomdesigns.com for more plugins and themes →', 'lock-my-bp' ); ?>
				</a>
			</p>
		</div>
	</div>
</div>
