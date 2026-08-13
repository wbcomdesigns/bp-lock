<?php
/**
 * PHPStan bootstrap.
 *
 * Declares the constants and third-party symbols PHPStan cannot discover on its
 * own, so the analysis reports real problems instead of "constant not found".
 *
 * @package Bp_Lock
 */

define( 'BPLOCK_PLUGIN_VERSION', '2.4.0' );
define( 'BPLOCK_PLUGIN_PATH', __DIR__ . '/../' );
define( 'BPLOCK_PLUGIN_URL', 'https://example.com/wp-content/plugins/bp-lock/' );
define( 'BPLOCK_TEXT_DOMAIN', 'bp-lock' );
define( 'BPLOCK_IS_BP_ACTIVE', true );
define( 'BPLOCK_IS_MULTISITE', false );
define( 'BPLOCK_IS_BP_NETWORK_ACTIVE', false );
