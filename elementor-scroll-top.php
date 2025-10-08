<?php
/**
 * Plugin Name: Elementor Scroll To Top
 * Description: Adds a scroll-to-top button using elementor/frontend/init hook.
 * Version: 1.2  // Bumped version for clarity
 * Author: Toufiq Islam Swoad
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

// Enqueue styles and scripts on ALL frontend pages (not just Elementor)
add_action( 'wp_enqueue_scripts', function() {
    // Enqueue CSS
    wp_enqueue_style(
        'scroll-top-style',
        plugin_dir_url( __FILE__ ) . 'css/scroll-top.css',
        array(),
        '1.2'  // Version for cache-busting
    );

    // Enqueue JS (with jQuery dependency)
    wp_enqueue_script(
        'scroll-top-script',
        plugin_dir_url( __FILE__ ) . 'js/scroll-top.js',
        array( 'jquery' ),
        '1.2',  // Version for cache-busting
        true    // Load in footer
    );
});

// Always print button in footer
add_action( 'wp_footer', function() {
    echo '<button id="scrollTopBtn" title="Go to top">&#8686;</button>';
});
