<?php
/**
 * INTERloft Theme — functions.php
 * Handles: theme setup, CPTs, menus, enqueue, Settings API
 * Zero plugin dependencies — no ACF/plugin required.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'INTERLOFT_VERSION', '1.0.0' );
define( 'INTERLOFT_DIR', get_template_directory() );
define( 'INTERLOFT_URI', get_template_directory_uri() );

// ─── Load includes ────────────────────────────────────────────────────────────
require_once INTERLOFT_DIR . '/inc/post-types.php';
require_once INTERLOFT_DIR . '/inc/taxonomies.php';
require_once INTERLOFT_DIR . '/inc/meta-boxes.php';
require_once INTERLOFT_DIR . '/inc/menus.php';
require_once INTERLOFT_DIR . '/inc/theme-options.php';
require_once INTERLOFT_DIR . '/inc/helpers.php';
require_once INTERLOFT_DIR . '/inc/ajax.php';
require_once INTERLOFT_DIR . '/inc/shortcodes.php';
require_once INTERLOFT_DIR . '/inc/setup-data.php';

// ─── Theme Setup ──────────────────────────────────────────────────────────────
add_action( 'after_setup_theme', function() {
    load_theme_textdomain( 'interloft', INTERLOFT_DIR . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'responsive-embeds' );

    // Image sizes
    add_image_size( 'interloft-hero',    1920, 1080, true );
    add_image_size( 'interloft-card',    800,  1000, true );
    add_image_size( 'interloft-square',  800,  800,  true );
    add_image_size( 'interloft-wide',    1200, 800,  true );
    add_image_size( 'interloft-thumb',   400,  500,  true );
} );

// ─── Enqueue Scripts & Styles ─────────────────────────────────────────────────
add_action( 'wp_enqueue_scripts', function() {
    // Google Fonts
    wp_enqueue_style(
        'interloft-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600&family=Inter:wght@300;400;500&display=swap',
        [],
        null
    );

    // Main stylesheet
    wp_enqueue_style(
        'interloft-main',
        INTERLOFT_URI . '/assets/css/main.css',
        [ 'interloft-fonts' ],
        INTERLOFT_VERSION
    );

    // Main JS
    wp_enqueue_script(
        'interloft-main',
        INTERLOFT_URI . '/assets/js/main.js',
        [],
        INTERLOFT_VERSION,
        true
    );

    // Pass data to JS
    wp_localize_script( 'interloft-main', 'interloftData', [
        'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
        'nonce'     => wp_create_nonce( 'interloft_nonce' ),
        'homeUrl'   => home_url(),
        'themeUri'  => INTERLOFT_URI,
    ] );
} );

// ─── Admin Styles ─────────────────────────────────────────────────────────────
add_action( 'admin_enqueue_scripts', function() {
    wp_enqueue_style(
        'interloft-admin',
        INTERLOFT_URI . '/assets/css/admin.css',
        [],
        INTERLOFT_VERSION
    );
} );

// ─── Excerpt Length ───────────────────────────────────────────────────────────
add_filter( 'excerpt_length', fn() => 25 );
add_filter( 'excerpt_more', fn() => '...' );

// ─── Body Classes ─────────────────────────────────────────────────────────────
add_filter( 'body_class', function( $classes ) {
    if ( is_singular( 'produit' ) ) $classes[] = 'single-produit';
    if ( is_singular( 'collaborateur' ) ) $classes[] = 'single-collaborateur';
    if ( is_singular( 'collection' ) ) $classes[] = 'single-collection';
    return $classes;
} );

// ─── Clean wp_head ────────────────────────────────────────────────────────────
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
