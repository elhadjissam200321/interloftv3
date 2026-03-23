<?php
/**
 * INTERloft — Custom Post Types
 * CPTs: Produit, Collaborateur, Collection, Showroom
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', 'interloft_register_post_types' );

function interloft_register_post_types() {

    // ── Produit ──────────────────────────────────────────────────────────────
    register_post_type( 'produit', [
        'labels' => [
            'name'               => __( 'Produits', 'interloft' ),
            'singular_name'      => __( 'Produit', 'interloft' ),
            'add_new'            => __( 'Ajouter un produit', 'interloft' ),
            'add_new_item'       => __( 'Ajouter un produit', 'interloft' ),
            'edit_item'          => __( 'Modifier le produit', 'interloft' ),
            'new_item'           => __( 'Nouveau produit', 'interloft' ),
            'view_item'          => __( 'Voir le produit', 'interloft' ),
            'search_items'       => __( 'Chercher des produits', 'interloft' ),
            'not_found'          => __( 'Aucun produit trouvé', 'interloft' ),
            'not_found_in_trash' => __( 'Aucun produit dans la corbeille', 'interloft' ),
            'menu_name'          => __( 'Produits', 'interloft' ),
        ],
        'public'              => true,
        'publicly_queryable'  => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_rest'        => true,
        'query_var'           => true,
        'rewrite'             => [ 'slug' => 'produits', 'with_front' => false ],
        'capability_type'     => 'post',
        'has_archive'         => 'produits',
        'hierarchical'        => false,
        'menu_position'       => 5,
        'menu_icon'           => 'dashicons-archive',
        'supports'            => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
    ] );

    // ── Collaborateur ─────────────────────────────────────────────────────────
    register_post_type( 'collaborateur', [
        'labels' => [
            'name'               => __( 'Collaborateurs', 'interloft' ),
            'singular_name'      => __( 'Collaborateur', 'interloft' ),
            'add_new'            => __( 'Ajouter un collaborateur', 'interloft' ),
            'add_new_item'       => __( 'Ajouter un collaborateur', 'interloft' ),
            'edit_item'          => __( 'Modifier le collaborateur', 'interloft' ),
            'new_item'           => __( 'Nouveau collaborateur', 'interloft' ),
            'view_item'          => __( 'Voir le collaborateur', 'interloft' ),
            'search_items'       => __( 'Chercher des collaborateurs', 'interloft' ),
            'not_found'          => __( 'Aucun collaborateur trouvé', 'interloft' ),
            'menu_name'          => __( 'Collaborateurs', 'interloft' ),
        ],
        'public'              => true,
        'publicly_queryable'  => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_rest'        => true,
        'query_var'           => true,
        'rewrite'             => [ 'slug' => 'collaborations', 'with_front' => false ],
        'capability_type'     => 'post',
        'has_archive'         => 'collaborations',
        'hierarchical'        => false,
        'menu_position'       => 6,
        'menu_icon'           => 'dashicons-groups',
        'supports'            => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
    ] );

    // ── Collection ────────────────────────────────────────────────────────────
    register_post_type( 'collection', [
        'labels' => [
            'name'               => __( 'Collections', 'interloft' ),
            'singular_name'      => __( 'Collection', 'interloft' ),
            'add_new'            => __( 'Ajouter une collection', 'interloft' ),
            'add_new_item'       => __( 'Ajouter une collection', 'interloft' ),
            'edit_item'          => __( 'Modifier la collection', 'interloft' ),
            'new_item'           => __( 'Nouvelle collection', 'interloft' ),
            'view_item'          => __( 'Voir la collection', 'interloft' ),
            'search_items'       => __( 'Chercher des collections', 'interloft' ),
            'not_found'          => __( 'Aucune collection trouvée', 'interloft' ),
            'menu_name'          => __( 'Collections', 'interloft' ),
        ],
        'public'              => true,
        'publicly_queryable'  => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_rest'        => true,
        'query_var'           => true,
        'rewrite'             => [ 'slug' => 'collections', 'with_front' => false ],
        'capability_type'     => 'post',
        'has_archive'         => 'collections',
        'hierarchical'        => false,
        'menu_position'       => 7,
        'menu_icon'           => 'dashicons-layout',
        'supports'            => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
    ] );

    // ── Showroom ──────────────────────────────────────────────────────────────
    register_post_type( 'showroom', [
        'labels' => [
            'name'               => __( 'Showrooms', 'interloft' ),
            'singular_name'      => __( 'Showroom', 'interloft' ),
            'add_new'            => __( 'Ajouter un showroom', 'interloft' ),
            'add_new_item'       => __( 'Ajouter un showroom', 'interloft' ),
            'edit_item'          => __( 'Modifier le showroom', 'interloft' ),
            'new_item'           => __( 'Nouveau showroom', 'interloft' ),
            'view_item'          => __( 'Voir le showroom', 'interloft' ),
            'search_items'       => __( 'Chercher des showrooms', 'interloft' ),
            'not_found'          => __( 'Aucun showroom trouvé', 'interloft' ),
            'menu_name'          => __( 'Showrooms', 'interloft' ),
        ],
        'public'              => false,
        'publicly_queryable'  => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_rest'        => true,
        'query_var'           => false,
        'rewrite'             => false,
        'capability_type'     => 'post',
        'has_archive'         => false,
        'hierarchical'        => false,
        'menu_position'       => 8,
        'menu_icon'           => 'dashicons-store',
        'supports'            => [ 'title', 'thumbnail', 'custom-fields' ],
    ] );
}

// ─── Flush rewrite rules on activation ───────────────────────────────────────
add_action( 'after_switch_theme', function() {
    interloft_register_post_types();
    flush_rewrite_rules();
} );
