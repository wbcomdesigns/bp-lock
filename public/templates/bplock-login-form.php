<div class="bplock-login-form-container">
	<div class="isa_success  bplock-message" id="bplock-login-success">
		<i class="fa fa-check"></i>
	</div>
	<div class="isa_error  bplock-message" id="bplock-login-error">
		<i class="fa fa-times-circle"></i>
	</div>
	<div class="isa_info bplock-message" id="bplock-login-details-empty">
		<i class="fa fa-info-circle"></i><?php _e( 'Either of the detail is empty!', BPLOCK_TEXT_DOMAIN );?>
	</div>

	<p><input type="text" placeholder="<?php _e( 'Username', BPLOCK_TEXT_DOMAIN );?>" id="bplock-login-username"></p>
	<p><input type="password" placeholder="<?php _e( 'Password', BPLOCK_TEXT_DOMAIN );?>" id="bplock-login-password"></p>
	<p><button id="bplock-login-btn"><?php _e( 'Login', BPLOCK_TEXT_DOMAIN );?></button>
	<p>New to this site? <a href="javascript:void(0);" id="bplock-user-register">Register</a> here!</p>
</div>