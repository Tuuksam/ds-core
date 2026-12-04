<?php
/**
 * Plugin Name:       Design System Core
 * Description:       Layout, color and text system (CSS tokens + classes) for Elementor V4 sites. Brand settings: Settings > Design System. DO NOT DEACTIVATE: the site's layout, colors and text styles depend on this plugin.
 * Version:           2026.12.26
 * Requires PHP:      7.4
 * Author:            Tuuksam
 * License:           MIT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DS_CORE_VERSION', '2026.12.26' );
define( 'DS_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'DS_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once DS_CORE_DIR . 'includes/fonts.php';
require_once DS_CORE_DIR . 'includes/brand.php';
require_once DS_CORE_DIR . 'includes/output.php';
require_once DS_CORE_DIR . 'includes/classes.php';
require_once DS_CORE_DIR . 'includes/updater.php';
require_once DS_CORE_DIR . 'includes/advanced.php';
require_once DS_CORE_DIR . 'includes/style.php';
require_once DS_CORE_DIR . 'includes/guard.php';
