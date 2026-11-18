<?php
/**
 * Signatures of the BuddyPress functions the plugin calls, for PHPStan only.
 *
 * @package Bp_Lock
 */

/** @return bool */
function bp_is_user() {}
/** @return bool */
function bp_is_members_component() {}
/** @param string $component Component. @return bool */
function bp_is_current_component( $component = '' ) {}
/** @return bool */
function bp_is_activation_page() {}
/** @return bool */
function bp_is_register_page() {}
/** @return array<string, int> */
function bp_core_get_directory_page_ids( $status = 'active' ) {}
/** @return bool */
function bp_get_signup_allowed() {}
/** @return string */
function bp_get_signup_page() {}
/** @param string $component Component. @return bool */
function bp_is_active( $component = '', $feature = '' ) {}
