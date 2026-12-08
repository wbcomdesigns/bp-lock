<?php
/**
 * Lock screen shown to logged-out visitors on a protected page.
 *
 * @link       https://wbcomdesigns.com
 * @since      1.0.0
 *
 * @package    Bp_Lock
 * @subpackage Bp_Lock/public/templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header();

$bplock_settings       = get_option( 'bplock_general_settings', array() );
$bplock_settings       = is_array( $bplock_settings ) ? $bplock_settings : array();
$bplock_lr_form        = isset( $bplock_settings['lr-form'] ) ? $bplock_settings['lr-form'] : 'plugin_form';
$bplock_custom_content = isset( $bplock_settings['custom_form_content'] ) ? $bplock_settings['custom_form_content'] : '';
$bplock_message        = isset( $bplock_settings['locked_content'] ) ? $bplock_settings['locked_content'] : '';

if ( empty( $bplock_message ) ) {
	$bplock_message = sprintf(
		/* translators: 1: site name, 2: login URL. */
		__( '<strong>Members-Only Content</strong><br>This content on %1$s is exclusively available to our registered members. Please <a href="%2$s">sign in</a> to your account to unlock full access to our community features, resources, and discussions.', 'lock-my-bp' ),
		esc_html( get_bloginfo( 'name' ) ),
		esc_url( wp_login_url( Bp_Lock_Public::bplock_current_url() ) )
	);

	/**
	 * Filter the default lock-screen message.
	 *
	 * @since 1.0.0
	 * @param string $message Message HTML.
	 */
	$bplock_message = apply_filters( 'bplock_default_locked_message', $bplock_message );
}

/**
 * Filter the lock-screen heading.
 *
 * @since 1.0.0
 * @param string $title Heading.
 */
$bplock_title = apply_filters( 'bplock_locked_template_pg_title', __( 'Members Only', 'lock-my-bp' ) );
?>

<div class="wrap">
	<div id="primary" class="content-area bplock-locked-page">
		<article class="bplock-locked">
			<header class="entry-header">
				<h1 class="entry-title blpro-locked-title"><?php echo wp_kses_post( $bplock_title ); ?></h1>
			</header>
			<div class="entry-content">
				<div class="bplock-login-form-container-wrapper">
					<?php do_action( 'bplock_before_login_form' ); ?>

					<?php if ( 'plugin_form' === $bplock_lr_form ) : ?>
						<div class="bplock-content">
							<div class="bplock-locked-message"><?php echo wp_kses_post( $bplock_message ); ?></div>
							<?php echo do_shortcode( '[bplock_login_form]' ); ?>
						</div>
					<?php elseif ( 'custom_form' === $bplock_lr_form ) : ?>
						<?php
						$bplock_has_form = has_shortcode( $bplock_custom_content, 'bplock_login_form' );
						$bplock_custom   = $bplock_has_form ? preg_replace( '/\[bplock_login_form\]/i', '', $bplock_custom_content ) : $bplock_custom_content;
						?>
						<div class="bplock-content">
							<div class="bplock-locked-message"><?php echo do_shortcode( wp_kses_post( (string) $bplock_custom ) ); ?></div>
							<?php if ( $bplock_has_form ) : ?>
								<div class="bplock-login-form"><?php echo do_shortcode( '[bplock_login_form]' ); ?></div>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php do_action( 'bplock_after_login_form' ); ?>
				</div>
			</div>
		</article>
	</div>
</div>
<?php
get_footer();
