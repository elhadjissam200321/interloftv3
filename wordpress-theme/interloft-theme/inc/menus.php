<?php
/**
 * INTERloft — Navigation Menus
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'after_setup_theme', function() {
    register_nav_menus( [
        'primary'  => __( 'Navigation Principale', 'interloft' ),
        'footer'   => __( 'Navigation Footer', 'interloft' ),
        'legal'    => __( 'Navigation Légale', 'interloft' ),
    ] );
} );
