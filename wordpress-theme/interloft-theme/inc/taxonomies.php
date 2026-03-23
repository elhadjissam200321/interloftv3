<?php
/**
 * INTERloft — Custom Taxonomies
 * Taxonomy: categorie-produit (for Produit CPT)
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', 'interloft_register_taxonomies' );

function interloft_register_taxonomies() {

    // ── Catégorie Produit ─────────────────────────────────────────────────────
    register_taxonomy( 'categorie-produit', 'produit', [
        'labels' => [
            'name'              => __( 'Catégories', 'interloft' ),
            'singular_name'     => __( 'Catégorie', 'interloft' ),
            'search_items'      => __( 'Chercher une catégorie', 'interloft' ),
            'all_items'         => __( 'Toutes les catégories', 'interloft' ),
            'edit_item'         => __( 'Modifier la catégorie', 'interloft' ),
            'update_item'       => __( 'Mettre à jour la catégorie', 'interloft' ),
            'add_new_item'      => __( 'Ajouter une catégorie', 'interloft' ),
            'new_item_name'     => __( 'Nouvelle catégorie', 'interloft' ),
            'menu_name'         => __( 'Catégories', 'interloft' ),
        ],
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => [ 'slug' => 'produits', 'with_front' => false, 'hierarchical' => false ],
    ] );

    // ── Expertise Collaborateur ───────────────────────────────────────────────
    register_taxonomy( 'expertise', 'collaborateur', [
        'labels' => [
            'name'              => __( 'Expertises', 'interloft' ),
            'singular_name'     => __( 'Expertise', 'interloft' ),
            'all_items'         => __( 'Toutes les expertises', 'interloft' ),
            'edit_item'         => __( 'Modifier l\'expertise', 'interloft' ),
            'add_new_item'      => __( 'Ajouter une expertise', 'interloft' ),
            'menu_name'         => __( 'Expertises', 'interloft' ),
        ],
        'hierarchical'      => false,
        'public'            => true,
        'show_ui'           => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => [ 'slug' => 'expertise', 'with_front' => false ],
    ] );
}
