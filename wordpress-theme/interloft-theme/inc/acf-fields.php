<?php
/**
 * INTERloft — ACF Field Groups (programmatic registration)
 * Fallback if ACF JSON files are not loaded
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'acf/init', 'interloft_register_acf_fields' );

function interloft_register_acf_fields() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) return;

    // ── Produit Fields ────────────────────────────────────────────────────────
    acf_add_local_field_group( [
        'key'      => 'group_produit',
        'title'    => 'Détails du Produit',
        'fields'   => [
            [
                'key'   => 'field_produit_materiaux',
                'label' => 'Matériaux',
                'name'  => 'produit_materiaux',
                'type'  => 'textarea',
                'instructions' => 'Un matériau par ligne',
                'rows'  => 4,
            ],
            [
                'key'   => 'field_produit_dimensions',
                'label' => 'Dimensions',
                'name'  => 'produit_dimensions',
                'type'  => 'text',
                'instructions' => 'Ex: L 220 × P 90 × H 75 cm',
            ],
            [
                'key'          => 'field_produit_galerie',
                'label'        => 'Galerie d\'images',
                'name'         => 'produit_galerie',
                'type'         => 'gallery',
                'return_format' => 'array',
                'preview_size' => 'medium',
            ],
            [
                'key'           => 'field_produit_collection',
                'label'         => 'Collection associée',
                'name'          => 'produit_collection',
                'type'          => 'post_object',
                'post_type'     => [ 'collection' ],
                'return_format' => 'id',
                'allow_null'    => 1,
            ],
            [
                'key'   => 'field_produit_nouveaute',
                'label' => 'Nouveauté',
                'name'  => 'produit_nouveaute',
                'type'  => 'true_false',
                'ui'    => 1,
            ],
        ],
        'location' => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'produit' ] ] ],
        'menu_order' => 0,
    ] );

    // ── Collaborateur Fields ──────────────────────────────────────────────────
    acf_add_local_field_group( [
        'key'    => 'group_collaborateur',
        'title'  => 'Détails du Collaborateur',
        'fields' => [
            [
                'key'   => 'field_collab_profession',
                'label' => 'Profession',
                'name'  => 'collab_profession',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_collab_city',
                'label' => 'Ville',
                'name'  => 'collab_city',
                'type'  => 'text',
            ],
            [
                'key'          => 'field_collab_hero_image',
                'label'        => 'Image Héro',
                'name'         => 'collab_hero_image',
                'type'         => 'image',
                'return_format' => 'url',
                'preview_size' => 'large',
            ],
            [
                'key'   => 'field_collab_story',
                'label' => 'Histoire de la Collaboration',
                'name'  => 'collab_story',
                'type'  => 'wysiwyg',
                'tabs'  => 'visual',
                'toolbar' => 'basic',
            ],
            [
                'key'     => 'field_collab_featured_project_name',
                'label'   => 'Projet Phare — Nom',
                'name'    => 'collab_featured_project_name',
                'type'    => 'text',
            ],
            [
                'key'   => 'field_collab_featured_project_desc',
                'label' => 'Projet Phare — Description',
                'name'  => 'collab_featured_project_desc',
                'type'  => 'textarea',
                'rows'  => 4,
            ],
            [
                'key'          => 'field_collab_featured_project_image',
                'label'        => 'Projet Phare — Image',
                'name'         => 'collab_featured_project_image',
                'type'         => 'image',
                'return_format' => 'url',
                'preview_size' => 'large',
            ],
            [
                'key'        => 'field_collab_projects',
                'label'      => 'Projets',
                'name'       => 'collab_projects',
                'type'       => 'repeater',
                'layout'     => 'table',
                'min'        => 0,
                'sub_fields' => [
                    [ 'key' => 'field_proj_name',     'label' => 'Nom',         'name' => 'proj_name',     'type' => 'text' ],
                    [ 'key' => 'field_proj_location',  'label' => 'Lieu',        'name' => 'proj_location', 'type' => 'text' ],
                    [ 'key' => 'field_proj_desc',      'label' => 'Description', 'name' => 'proj_desc',     'type' => 'textarea', 'rows' => 2 ],
                    [ 'key' => 'field_proj_image',     'label' => 'Image',       'name' => 'proj_image',    'type' => 'image', 'return_format' => 'url' ],
                ],
            ],
            [
                'key'       => 'field_collab_produits',
                'label'     => 'Produits de la Collaboration',
                'name'      => 'collab_produits',
                'type'      => 'relationship',
                'post_type' => [ 'produit' ],
                'return_format' => 'id',
                'max'       => 6,
            ],
        ],
        'location' => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'collaborateur' ] ] ],
        'menu_order' => 0,
    ] );

    // ── Collection Fields ─────────────────────────────────────────────────────
    acf_add_local_field_group( [
        'key'    => 'group_collection',
        'title'  => 'Détails de la Collection',
        'fields' => [
            [
                'key'   => 'field_collection_subtitle',
                'label' => 'Sous-titre',
                'name'  => 'collection_subtitle',
                'type'  => 'text',
            ],
            [
                'key'       => 'field_collection_produits',
                'label'     => 'Produits de la Collection',
                'name'      => 'collection_produits',
                'type'      => 'relationship',
                'post_type' => [ 'produit' ],
                'return_format' => 'id',
                'max'       => 20,
            ],
        ],
        'location' => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'collection' ] ] ],
        'menu_order' => 0,
    ] );

    // ── Showroom Fields ───────────────────────────────────────────────────────
    acf_add_local_field_group( [
        'key'    => 'group_showroom',
        'title'  => 'Détails du Showroom',
        'fields' => [
            [ 'key' => 'field_showroom_country', 'label' => 'Pays',      'name' => 'showroom_country', 'type' => 'text', 'default_value' => 'Maroc' ],
            [ 'key' => 'field_showroom_address', 'label' => 'Adresse',   'name' => 'showroom_address', 'type' => 'text' ],
            [ 'key' => 'field_showroom_hours',   'label' => 'Horaires',  'name' => 'showroom_hours',   'type' => 'text', 'default_value' => 'Lun – Sam, 10h – 19h' ],
            [ 'key' => 'field_showroom_phone',   'label' => 'Téléphone', 'name' => 'showroom_phone',   'type' => 'text' ],
            [ 'key' => 'field_showroom_email',   'label' => 'Email',     'name' => 'showroom_email',   'type' => 'email' ],
        ],
        'location' => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'showroom' ] ] ],
        'menu_order' => 0,
    ] );

    // ── Category Image (Term) ─────────────────────────────────────────────────
    acf_add_local_field_group( [
        'key'    => 'group_cat_image',
        'title'  => 'Image de Catégorie',
        'fields' => [
            [
                'key'          => 'field_category_image',
                'label'        => 'Image',
                'name'         => 'category_image',
                'type'         => 'image',
                'return_format' => 'id',
                'preview_size' => 'medium',
            ],
        ],
        'location' => [ [ [ 'param' => 'taxonomy', 'operator' => '==', 'value' => 'categorie-produit' ] ] ],
    ] );

    // ── Global Options Fields ─────────────────────────────────────────────────
    acf_add_local_field_group( [
        'key'    => 'group_global_options',
        'title'  => 'Paramètres Globaux',
        'fields' => [
            [ 'key' => 'field_global_phone',       'label' => 'Téléphone',      'name' => 'global_phone',       'type' => 'text',  'default_value' => '+212 660-252070' ],
            [ 'key' => 'field_global_email',       'label' => 'Email',          'name' => 'global_email',       'type' => 'email', 'default_value' => 'contact@interloft.ma' ],
            [ 'key' => 'field_global_whatsapp',    'label' => 'WhatsApp (numéro international)', 'name' => 'global_whatsapp', 'type' => 'text', 'default_value' => '212660252070' ],
            [ 'key' => 'field_global_instagram',   'label' => 'Instagram URL',  'name' => 'global_instagram',   'type' => 'url',   'default_value' => 'https://instagram.com/interloft' ],
            [ 'key' => 'field_global_footer_text', 'label' => 'Texte Footer',   'name' => 'global_footer_text', 'type' => 'text',  'default_value' => 'Interloft' ],
            [
                'key'        => 'field_hero_slides',
                'label'      => 'Diapositives Héro',
                'name'       => 'hero_slides',
                'type'       => 'gallery',
                'return_format' => 'array',
                'preview_size' => 'medium',
            ],
        ],
        'location' => [ [ [ 'param' => 'options_page', 'operator' => '==', 'value' => 'interloft-settings' ] ] ],
        'menu_order' => 0,
    ] );

    // ── Page Content Fields ───────────────────────────────────────────────────
    acf_add_local_field_group( [
        'key'    => 'group_page_content',
        'title'  => 'Contenu de la Page',
        'fields' => [
            [ 'key' => 'field_page_subtitle',     'label' => 'Sous-titre',    'name' => 'page_subtitle',     'type' => 'text' ],
            [ 'key' => 'field_page_description',  'label' => 'Description',   'name' => 'page_description',  'type' => 'textarea', 'rows' => 3 ],
            [ 'key' => 'field_page_main_content',  'label' => 'Contenu principal', 'name' => 'page_main_content', 'type' => 'wysiwyg' ],
        ],
        'location' => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ] ] ],
        'menu_order' => 0,
    ] );
}


// ── Ambiance (Color Theme) Field — appended to Global Options ──────────────
add_action( 'acf/init', function() {
    if ( ! function_exists( 'acf_add_local_field' ) ) return;
    acf_add_local_field( [
        'parent'        => 'group_global_options',
        'key'           => 'field_global_ambiance',
        'label'         => 'Ambiance — Thème de couleur',
        'name'          => 'global_ambiance',
        'type'          => 'select',
        'instructions'  => 'Choisissez l\'ambiance de couleur du site. Remplace le sélecteur côté front-end.',
        'choices'       => [
            'ivoire' => 'Ivoire — Blanc chaud (#F8F5F0)',
            'creme'  => 'Crème — Douceur sablée (#F2EDE4)',
            'lin'    => 'Lin — Naturel tendre (#E8E0D5)',
            'greige' => 'Greige — Chaleur profonde (#D9CFBF)',
        ],
        'default_value' => 'ivoire',
        'allow_null'    => 0,
        'ui'            => 1,
        'return_format' => 'value',
    ] );
}, 20 );
