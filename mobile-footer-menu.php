<?php
/**
 * Plugin Name: Mobile Footer Menu
 * Plugin URI:  https://example.com/mobile-footer-menu
 * Description: A stunning glassmorphism mobile bottom navigation bar with FAB, animations, smart scroll hide/show, and click analytics.
 * Version:     1.0.0
 * Author:      Mobile Footer Menu
 * Text Domain: mobile-footer-menu
 * License:     GPL-2.0+
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'MFM_VERSION',     '1.0.0' );
define( 'MFM_PLUGIN_DIR',  plugin_dir_path( __FILE__ ) );
define( 'MFM_PLUGIN_URL',  plugin_dir_url( __FILE__ ) );
define( 'MFM_PLUGIN_FILE', __FILE__ );

require_once MFM_PLUGIN_DIR . 'includes/class-mfm-database.php';
require_once MFM_PLUGIN_DIR . 'includes/class-mfm-settings.php';
require_once MFM_PLUGIN_DIR . 'includes/class-mfm-frontend.php';
require_once MFM_PLUGIN_DIR . 'includes/class-mfm-ajax.php';
require_once MFM_PLUGIN_DIR . 'admin/class-mfm-admin.php';

register_activation_hook( __FILE__,  [ 'MFM_Database', 'install' ] );
register_deactivation_hook( __FILE__, [ 'MFM_Database', 'deactivate' ] );

add_action( 'plugins_loaded', function() {
    MFM_Settings::init();
    MFM_Frontend::init();
    MFM_Ajax::init();
    if ( is_admin() ) {
        MFM_Admin::init();
    }
});
