<?php
/**
 * Discover partial: ecosystem cross-promotion (read-only display view).
 *
 * Rendered inside layout.php. Pure presentation - product cards linking out
 * to other free Wbcom Designs tools. No forms, settings, options, or AJAX.
 *
 * @package    Bp_Lock
 * @subpackage Bp_Lock/includes/admin/views
 * @since      2.3.1
 */

defined( 'ABSPATH' ) || exit;

$bplock_ecosystem_img = BPLOCK_PLUGIN_URL . 'assets/images/ecosystem/';
$bplock_ecosystem_dir = defined( 'BPLOCK_PLUGIN_PATH' ) ? BPLOCK_PLUGIN_PATH . 'assets/images/ecosystem/' : '';

/*
 * Each product: brand mark (shipped in assets/images/ecosystem/), name, a
 * short admin-specific blurb (worded differently from readme.txt), and the
 * wbcomdesigns.com download URL.
 */
$bplock_ecosystem = array(
	array(
		'name' => __( 'BuddyX', 'bp-lock' ),
		'logo' => 'buddyx.png',
		'icon' => 'admin-appearance',
		'desc' => __( 'A free, fast community theme for BuddyPress, BuddyBoss and PeepSo with a modern layout and dark mode.', 'bp-lock' ),
		'url'  => 'https://wbcomdesigns.com/downloads/buddyx-theme/',
	),
	array(
		'name' => __( 'BuddyNext', 'bp-lock' ),
		'logo' => 'buddynext.svg',
		'icon' => 'groups',
		'desc' => __( 'The full community stack: activity feeds, member spaces, profiles, and private messaging on WordPress.', 'bp-lock' ),
		'url'  => 'https://wbcomdesigns.com/downloads/buddynext/',
	),
	array(
		'name' => __( 'Jetonomy', 'bp-lock' ),
		'logo' => 'jetonomy.svg',
		'icon' => 'format-chat',
		'desc' => __( 'Self-moderating forums and Q&A boards that stay fast well beyond 100,000 topics.', 'bp-lock' ),
		'url'  => 'https://wbcomdesigns.com/downloads/jetonomy/',
	),
	array(
		'name' => __( 'Mediaverse', 'bp-lock' ),
		'logo' => 'mediaverse.svg',
		'icon' => 'format-gallery',
		'desc' => __( 'A photo and video hub with albums, reactions, following, and private chat.', 'bp-lock' ),
		'url'  => 'https://wbcomdesigns.com/downloads/mediaverse/',
	),
	array(
		'name' => __( 'Eventonomy', 'bp-lock' ),
		'logo' => 'eventonomy.svg',
		'icon' => 'calendar-alt',
		'desc' => __( 'Run community events with RSVPs, calendars, and front-end submissions.', 'bp-lock' ),
		'url'  => 'https://wbcomdesigns.com/downloads/eventonomy/',
	),
	array(
		'name' => __( 'WB Gamification', 'bp-lock' ),
		'logo' => 'wb-gamification.svg',
		'icon' => 'awards',
		'desc' => __( 'Reward members with points, badges, and leaderboards to keep engagement high.', 'bp-lock' ),
		'url'  => 'https://wbcomdesigns.com/downloads/wordpress-gamification-plugin/',
	),
	array(
		'name' => __( 'Listora', 'bp-lock' ),
		'logo' => 'listora.svg',
		'icon' => 'list-view',
		'desc' => __( 'Searchable directories with ten listing types, ratings, maps, and front-end submissions.', 'bp-lock' ),
		'url'  => 'https://wbcomdesigns.com/downloads/listora/',
	),
	array(
		'name' => __( 'WP Career Board', 'bp-lock' ),
		'logo' => 'wp-career-board.svg',
		'icon' => 'businessman',
		'desc' => __( 'Add a job board with front-end listings, applications, and employer profiles.', 'bp-lock' ),
		'url'  => 'https://wbcomdesigns.com/downloads/wp-career-board/',
	),
	array(
		'name' => __( 'Learnomy', 'bp-lock' ),
		'logo' => 'learnomy.svg',
		'icon' => 'welcome-learn-more',
		'desc' => __( 'Create, sell, and auto-grade online courses, then hand out certificates automatically.', 'bp-lock' ),
		'url'  => 'https://wbcomdesigns.com/downloads/learnomy/',
	),
);
?>

<div class="bplock-card">
	<div class="bplock-card__head">
		<p class="bplock-card__title"><?php esc_html_e( 'More Free Tools from Wbcom Designs', 'bp-lock' ); ?></p>
		<p class="bplock-card__desc"><?php esc_html_e( 'Private Community keeps your members-only areas locked down. These free tools from Wbcom Designs build out the community behind that lock: the theme and network itself, forums, media, events, gamification, directories, jobs, and courses.', 'bp-lock' ); ?></p>
	</div>
	<div class="bplock-card__body">
		<div class="bplock-discover-grid">
			<?php foreach ( $bplock_ecosystem as $bplock_product ) : ?>
				<div class="bplock-discover-card">
					<span class="bplock-discover-card__logo" aria-hidden="true">
						<?php if ( $bplock_ecosystem_dir && file_exists( $bplock_ecosystem_dir . $bplock_product['logo'] ) ) : ?>
							<img src="<?php echo esc_url( $bplock_ecosystem_img . $bplock_product['logo'] ); ?>" alt="<?php echo esc_attr( $bplock_product['name'] ); ?>" width="52" height="52" loading="lazy" />
						<?php else : ?>
							<span class="dashicons dashicons-<?php echo esc_attr( isset( $bplock_product['icon'] ) ? $bplock_product['icon'] : 'admin-plugins' ); ?>"></span>
						<?php endif; ?>
					</span>
					<h3 class="bplock-discover-card__title"><?php echo esc_html( $bplock_product['name'] ); ?></h3>
					<p class="bplock-discover-card__desc"><?php echo esc_html( $bplock_product['desc'] ); ?></p>
					<a class="bplock-btn bplock-btn-secondary bplock-discover-card__cta" href="<?php echo esc_url( $bplock_product['url'] ); ?>" target="_blank" rel="noopener">
						<?php esc_html_e( 'Get it free', 'bp-lock' ); ?>
						<span class="dashicons dashicons-external" aria-hidden="true"></span>
						<span class="screen-reader-text">
							<?php
							/* translators: %s: product name. */
							echo esc_html( sprintf( __( '%s (opens in a new tab)', 'bp-lock' ), $bplock_product['name'] ) );
							?>
						</span>
					</a>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>
