<?php
/*
Plugin Name: Product Availability Checker
Plugin URI:  https://trimimg.com
Description: Simple WooCommerce plugin. Adds an Availability tab in WooCommerce settings
Version:     1.0
Author:      Mujahid Hussain
Author URI:  https://trimimg.com
License:     TRIM
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// include classes
define( 'PAC_VERSION', '1.0' );
define( 'PAC_PLUGIN_FILE', __FILE__ );
define( 'PAC_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'PAC_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Create option if it doesn't exist
function pac_activate() {
    if ( ! get_option( 'pac_zip_rules' ) ) {
        add_option( 'pac_zip_rules', [] );
    }
}
register_activation_hook( __FILE__, 'pac_activate' );

// plugin deactivation
function pac_deactivate() {
}
register_deactivation_hook( __FILE__, 'pac_deactivate' );

// Check if WooCommerce plugin
add_action( 'plugins_loaded', function() {
    if ( ! class_exists( 'WooCommerce' ) ) {
        add_action( 'admin_notices', function() {
            printf(
                '<div class="notice notice-error"><p>%s</p></div>',
                esc_html__( 'Product Availability Checker requires WooCommerce to be installed and active.', 'product-availability-checker' )
            );
        } );
        return;
    }

    require_once PAC_PLUGIN_DIR . 'includes/class-pac-helpers.php';
    require_once PAC_PLUGIN_DIR . 'includes/class-pac-plugin.php';
    require_once PAC_PLUGIN_DIR . 'includes/class-pac-admin.php';
    require_once PAC_PLUGIN_DIR . 'includes/class-pac-frontend.php';

    // Initialize.
    \PAC\Plugin::init();
} );
