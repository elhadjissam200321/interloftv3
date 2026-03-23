<?php
/**
 * INTERloft — Theme Options (ACF Options Page)
 * Global settings: phone, email, instagram, showrooms, footer text
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// Register ACF Options page
add_action( 'acf/init', function() {
    if ( function_exists( 'acf_add_options_page' ) ) {
        acf_add_options_page( [
            'page_title'  => __( 'Paramètres INTERloft', 'interloft' ),
            'menu_title'  => __( 'Paramètres', 'interloft' ),
            'menu_slug'   => 'interloft-settings',
            'capability'  => 'edit_posts',
            'redirect'    => false,
            'icon_url'    => 'dashicons-admin-generic',
            'position'    => 2,
        ] );

        acf_add_options_sub_page( [
            'page_title'  => __( 'Réseaux Sociaux', 'interloft' ),
            'menu_title'  => __( 'Réseaux Sociaux', 'interloft' ),
            'parent_slug' => 'interloft-settings',
        ] );
    }
} );

/**
 * Helper: Get global option with fallback
 */
function interloft_option( string $key, $fallback = '' ) {
    if ( function_exists( 'get_field' ) ) {
        $val = get_field( $key, 'option' );
        return $val ?: $fallback;
    }
    return $fallback;
}

/**
 * Get all global settings
 */
function interloft_get_globals(): array {
    return [
        'phone'       => interloft_option( 'global_phone',       '+212 660-252070' ),
        'email'       => interloft_option( 'global_email',       'contact@interloft.ma' ),
        'whatsapp'    => interloft_option( 'global_whatsapp',    '212660252070' ),
        'instagram'   => interloft_option( 'global_instagram',   'https://instagram.com/interloft' ),
        'footer_text' => interloft_option( 'global_footer_text', 'Interloft' ),
        'address_1'   => interloft_option( 'global_address_1',   'Quartier des Affaires, Casablanca' ),
        'address_2'   => interloft_option( 'global_address_2',   'Guéliz, Marrakech' ),
    ];
}
