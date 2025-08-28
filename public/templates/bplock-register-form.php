<?php
/**
 * BuddyPress Register form template.
 *
 * @link       http://www.wbcomdesigns.com
 * @since      1.0.0
 *
 * @package    Bp_Lock
 * @subpackage Bp_Lock/public/templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>
<div class="bplock-register-form-container">
	<div class="isa_success  bplock-message" id="bplock-register-success">
		<i class="fa fa-check"></i>
	</div>
	<div class="isa_error  bplock-message" id="bplock-register-error">
		<i class="fa fa-times-circle"></i>
	</div>
	<div class="isa_info bplock-message" id="bplock-register-details-empty">
		<i class="fa fa-info-circle"></i>
	</div>

	<div class="bplock-formgroup">
		<label><?php esc_html_e( 'Email', 'bp-lock' ); ?></label>
		<input type="email" placeholder="<?php esc_attr_e( 'Enter your email', 'bp-lock' ); ?>" id="bplock-register-email">
	</div>
	<div class="bplock-formgroup">
		<label><?php esc_html_e( 'Username', 'bp-lock' ); ?></label>
		<input type="text" placeholder="<?php esc_attr_e( 'Choose a username', 'bp-lock' ); ?>" id="bplock-register-username">
	</div>
	<div class="bplock-formgroup">
		<label><?php esc_html_e( 'Password', 'bp-lock' ); ?></label>
		<input type="password" placeholder="<?php esc_attr_e( 'Choose a password', 'bp-lock' ); ?>" id="bplock-register-password">
	</div>
	<?php do_action( 'bp_lock_after_register_form' ); ?>
	<div class="bplock-btn-section">
		<button id="bplock-register-btn"><?php esc_html_e( 'Register', 'bp-lock' ); ?></button>
	</div>
	<p class="bplock-switch-form"><?php esc_html_e( 'Already a member?', 'bp-lock' ); ?> <a href="javascript:void(0);" id="bplock-user-login"><?php esc_html_e( 'Login here', 'bp-lock' ); ?></a></p>
</div>
