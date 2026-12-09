<?php
/**
 * Lock-screen login form.
 *
 * Override in a theme with bp-lock/bplock-login-form.php. Field names match
 * wp-login.php, so the form still logs in when JavaScript is off.
 *
 * @link       https://wbcomdesigns.com
 * @since      1.0.0
 *
 * Receives $bplock_redirect_to (URL to return to after login) from
 * Bp_Lock_Public::bplock_login_form_template().
 *
 * @package    Bp_Lock
 * @subpackage Bp_Lock/public/templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/** @var string $bplock_redirect_to */
?>
<form class="bplock-form" method="post" action="<?php echo esc_url( site_url( 'wp-login.php', 'login_post' ) ); ?>">
	<h2 class="bplock-form__title"><?php esc_html_e( 'Log In', 'lock-my-bp' ); ?></h2>
	<div class="bplock-notice buddypress-wrap" role="alert" aria-live="assertive" hidden></div>

	<p class="bplock-formgroup">
		<label for="bplock-login-username"><?php esc_html_e( 'Username or Email Address', 'lock-my-bp' ); ?></label>
		<input type="text" name="log" id="bplock-login-username" autocomplete="username" autocapitalize="off" spellcheck="false" required>
	</p>
	<p class="bplock-formgroup">
		<label for="bplock-login-password"><?php esc_html_e( 'Password', 'lock-my-bp' ); ?></label>
		<input type="password" name="pwd" id="bplock-login-password" autocomplete="current-password" required>
	</p>

	<?php do_action( 'bp_lock_after_login_form' ); ?>

	<input type="hidden" name="redirect_to" value="<?php echo esc_url( $bplock_redirect_to ); ?>">
	<input type="hidden" name="rememberme" value="forever">

	<div class="bplock-btn-section">
		<button type="submit" class="bplock-login-button"><?php esc_html_e( 'Log In', 'lock-my-bp' ); ?></button>
	</div>

	<?php if ( bp_get_signup_allowed() ) : ?>
		<p class="bplock-switch-form">
			<?php esc_html_e( 'Not a member yet?', 'lock-my-bp' ); ?>
			<a href="<?php echo esc_url( bp_get_signup_page() ); ?>"><?php esc_html_e( 'Create an account', 'lock-my-bp' ); ?></a>
		</p>
	<?php endif; ?>
</form>
