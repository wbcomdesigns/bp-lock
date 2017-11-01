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

	<p><input type="email" placeholder="<?php _e( 'Email', BPLOCK_TEXT_DOMAIN );?>" id="bplock-register-email"></p>
	<p><input type="text" placeholder="<?php _e( 'Username', BPLOCK_TEXT_DOMAIN );?>" id="bplock-register-username"></p>
	<p><input type="password" placeholder="<?php _e( 'Password', BPLOCK_TEXT_DOMAIN );?>" id="bplock-register-password"></p>
	<p><button id="bplock-register-btn"><?php _e( 'Register', BPLOCK_TEXT_DOMAIN );?></button>
	<p><?php _e( 'Already a member?', BPLOCK_TEXT_DOMAIN );?><a href="javascript:void(0);" id="bplock-user-login"><?php _e( 'Login', BPLOCK_TEXT_DOMAIN );?></a> <?php _e( 'here!', BPLOCK_TEXT_DOMAIN );?></p>
</div>
