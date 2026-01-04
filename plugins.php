<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
// Register widget
function register_simple_image_carousel_widget( $widgets_manager ) {
    if ( ! simple_carousel_check_elementor() ) {
        return;
    }

    require_once( __DIR__ . '/simple-image-carousel.php' );
    require_once( __DIR__ . '/simple-photo-gallery.php' );
    $widgets_manager->register( new \Simple_Image_Carousel_Widget() );
    $widgets_manager->register( new \Simple_Photo_Gallery_Widget() );
}
add_action( 'elementor/widgets/register', 'register_simple_image_carousel_widget' );

//Register category
function simple_carousel_add_elementor_widget_categories( $elements_manager ) {
    if ( ! simple_carousel_check_elementor() ) {
        return;
    }
    $elements_manager->add_category(
        'simple-widgets',
        [
            'title' => __( 'Widget Bundle', 'widget-bundle' ),
            'icon' => 'fa fa-plug',
        ]
    );
}
add_action( 'elementor/elements/categories_registered', 'simple_carousel_add_elementor_widget_categories' );

// Enqueue frontend assets
function simple_carousel_enqueue_frontend_assets() {
    // CSS
    wp_enqueue_style(
        'simple-carousel-css',
        plugins_url( 'assets/css/styles.css', __FILE__ ),
        array(),
        WIDGET_BUNDLE_VERSION
    );

    // JS - with unique handle and version
    // wp_enqueue_script(
    //     'simple-carousel-js',
    //     plugins_url( 'assets/js/carousel.js', __FILE__ ),
    //     array(), // no dependencies needed
    //     '1.1',
    //     true // load in footer
    // );
    wp_register_script(
        'simple-carousel-js',
        plugins_url( 'assets/js/carousel.js', __FILE__ ),
        [ 'jquery', 'elementor-frontend' ],
        WIDGET_BUNDLE_VERSION,
        true
    );

    wp_register_style(
        'simple-gallery-css',
        plugins_url( 'assets/css/gallery.css', __FILE__ ),
        [],
        WIDGET_BUNDLE_VERSION
    );

    wp_register_script(
        'simple-gallery-js',
        plugins_url( 'assets/js/gallery.js', __FILE__ ),
        [ 'jquery', 'elementor-frontend' ],
        WIDGET_BUNDLE_VERSION,
        true
    );

}
add_action( 'elementor/frontend/after_enqueue_scripts', 'simple_carousel_enqueue_frontend_assets' );