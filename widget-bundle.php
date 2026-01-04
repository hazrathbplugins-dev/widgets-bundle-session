<?php
/**
 * Plugin Name: Widgets Bundle
 * Description: A custom Elementor widget for a simple image carousel with external JS.
 * Version: 1.1
 * Author: Your Name
 * Text Domain: widget-bundle
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

define( 'WIDGET_BUNDLE_VERSION', '1.1' );

// Check if Elementor is active
function simple_carousel_check_elementor() {
    if ( ! did_action( 'elementor/loaded' ) ) {
        add_action( 'admin_notices', 'simple_carousel_missing_elementor_notice' );
        return false;
    }
    return true;
}

function simple_carousel_missing_elementor_notice() {
    echo '<div class="notice notice-warning"><p>' . esc_html__( 'Simple Image Carousel requires Elementor to be installed and activated.', 'simple-image-carousel' ) . '</p></div>';
}

require_once( __DIR__ . '/plugins.php' );

