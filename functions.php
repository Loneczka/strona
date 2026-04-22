<?php
/**
 * Theme functions and definitions
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Theme setup
 */
function autodealer_setup() {
    // Add default posts and comments RSS feed links to head.
    add_theme_support( 'automatic-feed-links' );

    // Let WordPress manage the document title.
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails on posts and pages.
    add_theme_support( 'post-thumbnails' );

    // Register Menus
    register_nav_menus( array(
        'primary' => __( 'Menu Główne', 'autodealer' ),
        'footer'  => __( 'Menu Stopka', 'autodealer' ),
    ) );

    // Add support for core custom logo.
    add_theme_support( 'custom-logo', array(
        'height'      => 80,
        'width'       => 250,
        'flex-width'  => true,
        'flex-height' => true,
    ) );

    // Elementor specific support - useful for full width templates
    add_theme_support( 'elementor' );
}
add_action( 'after_setup_theme', 'autodealer_setup' );

/**
 * Enqueue scripts and styles.
 */
function autodealer_scripts() {
    // Main stylesheet
    wp_enqueue_style( 'autodealer-style', get_stylesheet_uri(), array(), '1.0.0' );

    // Demo Content CSS
    wp_enqueue_style( 'autodealer-demo', get_template_directory_uri() . '/assets/css/demo.css', array('autodealer-style'), '1.0.0' );

    // Custom JS
    wp_enqueue_script( 'autodealer-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0.0', true );

    // Enqueue dashicons for frontend
    wp_enqueue_style( 'dashicons' );

    // Pass AJAX URL to JS
    wp_localize_script( 'autodealer-main', 'autodealer_ajax', array(
        'ajax_url' => admin_url( 'admin-ajax.php' )
    ) );
}
add_action( 'wp_enqueue_scripts', 'autodealer_scripts' );

// Include Custom Post Types and Meta Boxes
require_once get_template_directory() . '/inc/cpt-cars.php';

// Include Leasing Calculator
require_once get_template_directory() . '/inc/leasing-calculator.php';

// Include Car Comparison
require_once get_template_directory() . '/inc/car-comparison.php';

// Include Demo Importer
require_once get_template_directory() . '/inc/demo-importer.php';
