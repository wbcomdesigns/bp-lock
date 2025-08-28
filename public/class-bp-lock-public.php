<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       http://www.wbcomdesigns.com
 * @since      1.0.0
 *
 * @package    Bp_Lock
 * @subpackage Bp_Lock/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Bp_Lock
 * @subpackage Bp_Lock/public
 * @author     Wbcom Designs <admin@wbcomdesigns.com>
 */
class Bp_Lock_Public
{

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string $plugin_name The name of the plugin.
	 * @param      string $version The version of this plugin.
	 */
	public function __construct($plugin_name, $version)
	{
		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function bplock_enqueue_styles()
	{
		if( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) {
			$extension = is_rtl() ? '.rtl.css' : '.css';
			$path      = is_rtl() ? '/rtl' : '';
		} else {
			$extension = is_rtl() ? '.rtl.css' : '.min.css';
			$path      = is_rtl() ? '/rtl' : '/min';
		}

		wp_enqueue_style($this->plugin_name . '-font-awesome', BPLOCK_PLUGIN_URL . 'admin/css/vendor/font-awesome.min.css', array(), $this->version, 'all');
		wp_enqueue_style($this->plugin_name, plugin_dir_url(__FILE__) . 'css' . $path . '/bp-lock-public' . $extension, array(), $this->version, 'all');
	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function bplock_enqueue_scripts()
	{

		if( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) {
			$extension = '.js';
			$path      = '';
		} else {
			$extension = '.min.js';
			$path      = '/min'; 
		}
		wp_register_script($this->plugin_name, plugin_dir_url(__FILE__) . 'js' . $path . '/bp-lock-public' . $extension, array('jquery'), $this->version, false);
		wp_enqueue_script( $this->plugin_name );
		wp_localize_script(
			$this->plugin_name,
			'bplock_public_js_object',
			array(
				'ajaxurl'             => admin_url('admin-ajax.php'),
				'nonce'               => wp_create_nonce('bp_lock_nonce'),
				'is_recaptcha_active' => class_exists('Recaptcha_For_BuddyPress'),
			)
		);

		wp_set_script_translations( $this->plugin_name, 'bp-lock' );
	}

	/**
	 * Modify the template of the locked pages.
	 *
	 * @since    1.0.0
	 *
	 * @param string $template BuddyPress Templates.
	 * @return string The modified template.
	 */
	public function bplock_lock_pages($template)
	{
		global $post, $bplock, $wp;

		$general_settings = get_option('bplock_general_settings', true);
		$lr_form          = isset($general_settings['lr-form']) ? $general_settings['lr-form'] : 'plugin_form';

		if (!isset($general_settings['bplock-pages'])) {
			return $template;
		}
		$locked_pages = get_option('bplock-pages', true);

		$current_url = home_url($wp->request);
		$match       = false;
		if (is_array($locked_pages)) {
			foreach ($locked_pages as $pid) {
				$slug = get_post_field('post_name', $pid);
				if ($slug) {
					if (strpos($current_url, $slug) !== false) {
						$match = true;
					}
				}
			}
		}
		if ((!is_user_logged_in() && is_array($locked_pages) && !empty($post) && in_array($post->ID, $locked_pages)) || (!is_user_logged_in() && is_array($locked_pages) && $match)) {
			if ('page_redirect' === $lr_form) {
				$redirepage     = isset($general_settings['logout_redirect_page']) ? $general_settings['logout_redirect_page'] : '';
				$redirepage_url = get_permalink($redirepage);
				if (!empty($redirepage_url)) {
					// Use PHP redirect instead of JavaScript
					wp_safe_redirect($redirepage_url);
					exit();
				}
			} else {
				if (file_exists($bplock->locked_content_template)) {
					$template = $bplock->locked_content_template;
				}
			}
		}
		return $template;
	}

	/**
	 * Exclude locked content from search results.
	 *
	 * @since 1.0.0
	 * @param WP_Query $query The WP_Query instance (passed by reference).
	 * @return WP_Query The modified query.
	 */
	public function bplock_exclude_search($query)
	{
		global $wp;

		$general_settings = get_option('bplock_general_settings', true);

		$locked_bp_components = get_option('bp-components', true);
		$locked_pages         = get_option('bplock-pages', true);
		$locked_cpts          = get_option('custom-post-types', true);

		$match = array();
		if (!is_user_logged_in() && isset($general_settings['bplock-bp-components']) && is_array($locked_bp_components)) {
			foreach ($locked_bp_components as $bpc) {
				$pid = get_page_by_path($bpc);
				if ($pid) {
					$match[] = $pid->ID;
				}
			}
		}

		if (!is_user_logged_in() && isset($general_settings['bplock-pages']) && is_array($locked_pages)) {
			foreach ($locked_pages as $pid) {
				if ($pid && !in_array($pid, $match)) {
					$match[] = $pid;
				}
			}
		}
		$match_cpt = array();
		$cpts      = array();
		if (!is_user_logged_in() && isset($general_settings['bplock-custom-post-types']) && is_array($locked_cpts)) {
			$args = array(
				'public'              => true,
				'_builtin'            => false,
				'exclude_from_search' => false,
			);
			$cpts = get_post_types($args, 'name');
			if (!empty($cpts)) {
				$cpts = array_keys($cpts);
			}
			foreach ($locked_cpts as $cpt) {
				if ($cpt) {
					$match_cpt[] = $cpt;
				}
			}
		}
		$new_cpts = array();
		if (!empty($match_cpt) && !empty($cpts)) {
			foreach ($cpts as $key => $cpt) {
				if (!in_array($cpt, $match_cpt)) {
					$new_cpts[] = $cpt;
				}
			}
		}
		if ($query->is_search) {
			if (!empty($match)) {
				$query->set('post__not_in', $match);
			}
			if (!empty($new_cpts)) {
				$query->set('post_type', $new_cpts);
			}
		}

		return $query;
	}

	/**
	 * Modify the archive template of the locked custom post types.
	 *
	 * @since    1.0.0
	 *
	 * @param string $template The current template.
	 * @return string The modified template.
	 */
	public function bplock_lock_cpts($template)
	{
		global $post, $bplock;

		$general_settings = get_option('bplock_general_settings', true);
		$locked_cpts      = get_option('custom-post-types', true);
		$lr_form          = isset($general_settings['lr-form']) ? $general_settings['lr-form'] : 'plugin_form';

		if (!is_user_logged_in() && isset($general_settings['bplock-custom-post-types']) && is_array($locked_cpts) && !empty($post) && in_array($post->post_type, $locked_cpts)) {
			if ('page_redirect' === $lr_form) {
				$redirepage     = isset($general_settings['logout_redirect_page']) ? $general_settings['logout_redirect_page'] : '';
				$redirepage_url = get_permalink($redirepage);
				if (!empty($redirepage_url)) {
					// Use PHP redirect instead of JavaScript
					wp_safe_redirect($redirepage_url);
					exit();
				}
			} else {
				if (file_exists($bplock->locked_content_template)) {
					$template = $bplock->locked_content_template;
				}
			}
		}
		return $template;
	}

	/**
	 * Modify the single template of the locked custom post types.
	 *
	 * @since    1.0.0
	 *
	 * @param string $template The current template.
	 * @return string The modified template.
	 */
	public function bplock_lock_cpt_single($template)
	{
		global $post, $bplock;

		$general_settings = get_option('bplock_general_settings', true);
		$locked_cpts      = get_option('custom-post-types', true);
		$lr_form          = isset($general_settings['lr-form']) ? $general_settings['lr-form'] : 'plugin_form';

		if (!is_user_logged_in() && isset($general_settings['bplock-custom-post-types']) && is_array($locked_cpts) && !empty($post) && in_array($post->post_type, $locked_cpts)) {
			if ('page_redirect' === $lr_form) {
				$redirepage     = isset($general_settings['logout_redirect_page']) ? $general_settings['logout_redirect_page'] : '';
				$redirepage_url = get_permalink($redirepage);
				if (!empty($redirepage_url)) {
					// Use PHP redirect instead of JavaScript
					wp_safe_redirect($redirepage_url);
					exit();
				}
			} else {
				if (file_exists($bplock->locked_content_template)) {
					$template = $bplock->locked_content_template;
				}
			}
		}
		return $template;
	}

	/**
	 * Modify the BuddyPress components template.
	 *
	 * @since    1.0.0
	 *
	 * @param array  $found_template Array of templates to attempt to load.
	 * @param string $templates Located template path.
	 * @return string The modified template.
	 */
	public function bplock_lock_bp_components($found_template, $templates)
	{
		global $bplock, $bp, $wp;

		$general_settings     = get_option('bplock_general_settings', true);
		$locked_bp_components = get_option('bp-components', true);
		$lr_form              = isset($general_settings['lr-form']) ? $general_settings['lr-form'] : 'plugin_form';

		$current_url = home_url($wp->request);
		$match       = false;
		if (is_array($locked_bp_components) && isset($general_settings['bplock-bp-components'])) {
			foreach ($locked_bp_components as $url) {
				if (strpos($current_url, $url) !== false) {
					$match = true;
				}
			}
		}
		if ((!is_user_logged_in() && isset($general_settings['bplock-bp-components']) && is_array($locked_bp_components) && in_array($bp->current_component, $locked_bp_components)) || (!is_user_logged_in() && isset($general_settings['bplock-bp-components']) && is_array($locked_bp_components) && $match)) {
			if ('page_redirect' === $lr_form) {
				$redirepage     = isset($general_settings['logout_redirect_page']) ? $general_settings['logout_redirect_page'] : '';
				$redirepage_url = get_permalink($redirepage);
				if (!empty($redirepage_url)) {
					// Use PHP redirect instead of JavaScript
					wp_safe_redirect($redirepage_url);
					exit();
				}
			} else {
				if (file_exists($bplock->locked_content_template)) {
					$found_template = $bplock->locked_content_template;
				}
			}
		}
		return $found_template;
	}

	/**
	 * The shortcode template for user login.
	 *
	 * @since    1.0.0
	 */
	public function bplock_login_form_template()
	{
		global $bplock;
		?>
		<div class="bplock-login-form-container">
			<ul class="bplock-login-shortcode-tabs">
				<li class="tab-link current" id="bplock-login-tab" data-tab="tab-login"><i class="fa fa-sign-in" aria-hidden="true"></i> <?php esc_html_e('Login', 'bp-lock'); ?></li>
				<?php $users_can_register = get_option('users_can_register'); ?>
				<?php if ($users_can_register) { ?>
					<li class="tab-link" id="bplock-register-tab" data-tab="tab-register"><i class="fa fa-user-plus" aria-hidden="true"></i> <?php esc_html_e('Register', 'bp-lock'); ?></li>
				<?php } ?>
			</ul>
			<div id="tab-login" class="tab-content current">
				<?php
				$file = $this->bplock_get_template('bplock-login-form.php');
				if (!empty($file) && is_string($file) && file_exists($file)) {
					include_once $file;
				}
				?>
			</div>
			<div id="tab-register" class="tab-content">
				<?php
				// $file = BPLOCK_PLUGIN_PATH . 'public/templates/bplock-register-form.php';
				$file = $this->bplock_get_template( 'bplock-register-form.php' );
				if ( $file !== null && $file !== '' && file_exists( $file ) ) {
					include_once $file;
				}
				?>
			</div>
		</div>
		</div>
<?php
	}

	/**
	 * Check if rate limit has been exceeded for login attempts.
	 *
	 * @since 1.0.0
	 * @param string $identifier User identifier (username or IP).
	 * @return bool True if rate limit exceeded, false otherwise.
	 */
	private function bplock_is_rate_limited($identifier) {
		$transient_key = 'bplock_login_attempts_' . md5($identifier);
		$attempts = get_transient($transient_key);
		
		if ($attempts === false) {
			$attempts = 0;
		}
		
		// Allow 5 attempts per 15 minutes
		if ($attempts >= 5) {
			return true;
		}
		
		return false;
	}
	
	/**
	 * Increment login attempts counter.
	 *
	 * @since 1.0.0
	 * @param string $identifier User identifier (username or IP).
	 */
	private function bplock_increment_login_attempts($identifier) {
		$transient_key = 'bplock_login_attempts_' . md5($identifier);
		$attempts = get_transient($transient_key);
		
		if ($attempts === false) {
			$attempts = 0;
		}
		
		$attempts++;
		// Set transient for 15 minutes
		set_transient($transient_key, $attempts, 15 * MINUTE_IN_SECONDS);
	}
	
	/**
	 * Clear login attempts counter.
	 *
	 * @since 1.0.0
	 * @param string $identifier User identifier (username or IP).
	 */
	private function bplock_clear_login_attempts($identifier) {
		$transient_key = 'bplock_login_attempts_' . md5($identifier);
		delete_transient($transient_key);
	}

	/**
	 * AJAX server, to login the user.
	 *
	 * @since 1.0.0
	 */
	public function bplock_login()
	{
		if (isset($_POST['nonce']) && !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bp_lock_nonce')) {
			exit();
		}
		if (isset($_POST['action']) && 'bplock_login' === $_POST['action']) {
			$username = isset($_POST['username']) ? sanitize_text_field(wp_unslash($_POST['username'])) : '';
			// Don't sanitize password to preserve special characters
			$password = isset($_POST['password']) ? wp_unslash($_POST['password']) : '';
			
			// Validate input fields
			if (empty($username)) {
				$response = array(
					'message'       => esc_html__('Please enter your username or email address.', 'bp-lock'),
					'login_success' => 'no',
				);
				wp_send_json_success($response);
				die;
			}
			
			if (empty($password)) {
				$response = array(
					'message'       => esc_html__('Please enter your password.', 'bp-lock'),
					'login_success' => 'no',
				);
				wp_send_json_success($response);
				die;
			}
			
			// Get user IP for rate limiting
			$user_ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '';
			$rate_limit_identifier = $username ? $username : $user_ip;
			
			// Check rate limiting
			if ($this->bplock_is_rate_limited($rate_limit_identifier)) {
				$response = array(
					'message'       => esc_html__('Too many login attempts. Please try again after 15 minutes.', 'bp-lock'),
					'login_success' => 'no',
				);
				wp_send_json_success($response);
				die;
			}

			$credentials   = array(
				'user_login'    => $username,
				'user_password' => $password,
				'remember'      => true,
			);
			$secure_cookie = true;
			$user          = wp_signon($credentials, $secure_cookie);
			if (is_wp_error($user)) {
				// Increment failed login attempts
				$this->bplock_increment_login_attempts($rate_limit_identifier);
				$login_success = 'no';
				
				// Provide more specific error messages
				$error_code = $user->get_error_code();
				switch ($error_code) {
					case 'invalid_username':
						$msg = esc_html__('Invalid username. Please check your username and try again.', 'bp-lock');
						break;
					case 'invalid_email':
						$msg = esc_html__('Invalid email address. Please check your email and try again.', 'bp-lock');
						break;
					case 'incorrect_password':
						$attempts_left = 5 - (int)get_transient('bplock_login_attempts_' . md5($rate_limit_identifier));
						$msg = sprintf(
							esc_html__('Incorrect password. You have %d attempt(s) remaining.', 'bp-lock'),
							max(0, $attempts_left)
						);
						break;
					case 'authentication_failed':
						$msg = esc_html__('Authentication failed. Please contact the site administrator.', 'bp-lock');
						break;
					default:
						// Fall back to original error message
						$msg = $user->get_error_message();
						if (empty($msg)) {
							$msg = esc_html__('Login failed. Please check your credentials and try again.', 'bp-lock');
						}
						break;
				}
			} else {
				// Clear login attempts on successful login
				$this->bplock_clear_login_attempts($rate_limit_identifier);
				$login_success = 'yes';
				$msg           = esc_html__('Login successful! Redirecting you now...', 'bp-lock');
			}
			$response = array(
				'message'       => apply_filters('bplock_login_success_message', $msg),
				'login_success' => $login_success,
			);
			wp_send_json_success($response);
			die;
		}
	}

	/**
	 * AJAX server, to register the user.
	 *
	 * @since 1.0.0
	 */
	public function bplock_register()
	{
		if (isset($_POST['nonce']) && !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bp_lock_nonce')) {
			exit();
		}
		if (isset($_POST['action']) && 'bplock_register' === $_POST['action']) {
			$email    = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
			$username = isset($_POST['username']) ? sanitize_text_field(wp_unslash($_POST['username'])) : '';
			// Don't sanitize password to preserve special characters
			$password = isset($_POST['password']) ? wp_unslash($_POST['password']) : '';
			
			// Validate required fields
			if (empty($username)) {
				$response = array(
					'message'          => esc_html__('Please enter a username.', 'bp-lock'),
					'register_success' => 'no',
				);
				wp_send_json_success($response);
				die;
			}
			
			if (empty($email)) {
				$response = array(
					'message'          => esc_html__('Please enter your email address.', 'bp-lock'),
					'register_success' => 'no',
				);
				wp_send_json_success($response);
				die;
			}
			
			if (!is_email($email)) {
				$response = array(
					'message'          => esc_html__('Please enter a valid email address.', 'bp-lock'),
					'register_success' => 'no',
				);
				wp_send_json_success($response);
				die;
			}
			
			if (empty($password)) {
				$response = array(
					'message'          => esc_html__('Please enter a password.', 'bp-lock'),
					'register_success' => 'no',
				);
				wp_send_json_success($response);
				die;
			}
			
			// Check password strength
			if (strlen($password) < 6) {
				$response = array(
					'message'          => esc_html__('Password must be at least 6 characters long.', 'bp-lock'),
					'register_success' => 'no',
				);
				wp_send_json_success($response);
				die;
			}
			
			// Check if username already exists
			if (username_exists($username)) {
				$register_success = 'no';
				$msg = esc_html__('This username is already taken. Please choose another one.', 'bp-lock');
			} elseif (email_exists($email)) {
				$register_success = 'no';
				$msg = esc_html__('An account with this email address already exists. Please use a different email or login.', 'bp-lock');
			} else {
				$user_id = wp_create_user($username, $password, $email);
				
				if (is_wp_error($user_id)) {
					$register_success = 'no';
					$error_code = $user_id->get_error_code();
					
					switch ($error_code) {
						case 'existing_user_login':
							$msg = esc_html__('This username already exists. Please choose a different username.', 'bp-lock');
							break;
						case 'existing_user_email':
							$msg = esc_html__('This email is already registered. Please use a different email or login.', 'bp-lock');
							break;
						case 'empty_user_login':
							$msg = esc_html__('Username cannot be empty.', 'bp-lock');
							break;
						case 'invalid_username':
							$msg = esc_html__('Invalid username. Please use only letters, numbers, spaces, underscores, hyphens, and dots.', 'bp-lock');
							break;
						default:
							$msg = $user_id->get_error_message();
							if (empty($msg)) {
								$msg = esc_html__('Registration failed. Please try again or contact support.', 'bp-lock');
							}
							break;
					}
				} else {
					// Automatically log in the user after successful registration
					$credentials   = array(
						'user_login'    => $username,
						'user_password' => $password,
						'remember'      => true,
					);
					$secure_cookie = true;
					$loggedin_user = wp_signon($credentials, $secure_cookie);
					
					if (is_wp_error($loggedin_user)) {
						$register_success = 'yes'; // Registration was successful
						$msg = esc_html__('Registration successful! Please login with your credentials.', 'bp-lock');
					} else {
						$register_success = 'yes';
						$msg = apply_filters('bplock_register_success_message', esc_html__('Registration successful! Logging you in...', 'bp-lock'));
					}
				}
			}
			$response = array(
				'message'          => $msg,
				'register_success' => $register_success,
			);
			wp_send_json_success($response);
			die;
		}
	}

	/**
	 * Locate template.
	 *
	 * Locate the called template.
	 * Search Order:
	 * 1. /themes/child-theme/bp-lock/$template_name
	 * 2. /themes/theme/bp-lock/$template_name
	 * 3. /plugins/bp-lock/public/templates/$template_name.
	 *
	 * @since 1.0.0
	 *
	 * @param   string $template_name Template to load.
	 * @param   string $template_path Path to templates.
	 * @param   string $default_path Default path to template files.
	 * @return  string Path to the template file.
	 */
	public function bplock_locate_template($template_name, $template_path = '', $default_path = '')
	{
		if (!$template_path) {
			$template_path = 'bp-lock/';
		}

		if (!$default_path) {
			$default_path = plugin_dir_path(__FILE__) . 'templates/';
		}

		$template = locate_template(
			array(
				$template_path . $template_name,
				$template_name,
			)
		);

		if (!$template) {
			$template = $default_path . $template_name;
		}

		return apply_filters('bplock_locate_template', $template, $template_name, $template_path, $default_path);
	}

	/**
	 * Get template.
	 *
	 * Search for the template and include the file.
	 *
	 * @since 1.0.0
	 *
	 * @see bplock_get_template()
	 *
	 * @param string $template_name Template to load.
	 * @param array  $args Args passed for the template file.
	 * @param string $template_path Path to templates.
	 * @param string $default_path Default path to template files.
	 */
	public function bplock_get_template($template_name, $args = array(), $template_path = '', $default_path = '')
	{
		if (is_array($args) && isset($args)) {
			extract($args);
		}

		$template_file = $this->bplock_locate_template($template_name, $template_path, $default_path);

		if (!file_exists($template_file)) {
			_doing_it_wrong(__FUNCTION__, sprintf('<code>%s</code> does not exist.', esc_html( $template_file ) ), '1.0.0');
			return;
		}

		include $template_file;
	}
}
