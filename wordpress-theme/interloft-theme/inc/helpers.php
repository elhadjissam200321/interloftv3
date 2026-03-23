<?php
/**
 * INTERloft — Template Helpers
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Get categories with thumbnail
 */
function interloft_get_categories( int $limit = 0 ): array {
    $args = [
        'taxonomy'   => 'categorie-produit',
        'hide_empty' => false,
        'number'     => $limit > 0 ? $limit : 0,
    ];
    $terms = get_terms( $args );
    if ( is_wp_error( $terms ) ) return [];

    $cats = [];
    foreach ( $terms as $term ) {
        $image_id  = get_term_meta( $term->term_id, 'category_image', true );
        $image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'interloft-card' ) : INTERLOFT_URI . '/assets/images/placeholder.jpg';
        $cats[] = [
            'id'    => $term->term_id,
            'slug'  => $term->slug,
            'label' => $term->name,
            'image' => $image_url,
            'href'  => get_term_link( $term ),
            'count' => $term->count,
        ];
    }
    return $cats;
}

/**
 * Get all collections CPT
 */
function interloft_get_collections( int $limit = -1, string $exclude_slug = '' ): array {
    $args = [
        'post_type'      => 'collection',
        'posts_per_page' => $limit,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ];
    if ( $exclude_slug ) {
        $excl = get_page_by_path( $exclude_slug, OBJECT, 'collection' );
        if ( $excl ) $args['post__not_in'] = [ $excl->ID ];
    }
    $query = new WP_Query( $args );
    $cols  = [];
    foreach ( $query->posts as $post ) {
        $cols[] = [
            'id'          => $post->ID,
            'slug'        => $post->post_name,
            'label'       => $post->post_title,
            'description' => get_the_excerpt( $post ),
            'href'        => get_permalink( $post ),
            'image'       => get_the_post_thumbnail_url( $post->ID, 'interloft-wide' ) ?: INTERLOFT_URI . '/assets/images/placeholder.jpg',
        ];
    }
    return $cols;
}

/**
 * Get all collaborators CPT
 */
function interloft_get_collaborators( int $limit = -1, string $exclude_slug = '' ): array {
    $args = [
        'post_type'      => 'collaborateur',
        'posts_per_page' => $limit,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ];
    if ( $exclude_slug ) {
        $excl = get_page_by_path( $exclude_slug, OBJECT, 'collaborateur' );
        if ( $excl ) $args['post__not_in'] = [ $excl->ID ];
    }
    $query = new WP_Query( $args );
    $list  = [];
    foreach ( $query->posts as $post ) {
        $list[] = [
            'id'         => $post->ID,
            'slug'       => $post->post_name,
            'name'       => $post->post_title,
            'profession' => get_field( 'collab_profession', $post->ID ) ?: '',
            'city'       => get_field( 'collab_city',       $post->ID ) ?: '',
            'image'      => get_the_post_thumbnail_url( $post->ID, 'interloft-card' ) ?: INTERLOFT_URI . '/assets/images/placeholder.jpg',
            'href'       => get_permalink( $post ),
        ];
    }
    return $list;
}

/**
 * Get products by category (paginated)
 */
function interloft_get_products_by_category( string $cat_slug, int $page = 1, int $per_page = 12 ): array {
    $args = [
        'post_type'      => 'produit',
        'posts_per_page' => $per_page,
        'paged'          => $page,
        'post_status'    => 'publish',
        'tax_query'      => [ [
            'taxonomy' => 'categorie-produit',
            'field'    => 'slug',
            'terms'    => $cat_slug,
        ] ],
    ];
    $query = new WP_Query( $args );
    $prods = [];
    foreach ( $query->posts as $post ) {
        $prods[] = interloft_format_product( $post );
    }
    return [
        'products'   => $prods,
        'total'      => $query->found_posts,
        'max_pages'  => $query->max_num_pages,
    ];
}

/**
 * Format a single product post
 */
function interloft_format_product( WP_Post $post ): array {
    $cats    = get_the_terms( $post->ID, 'categorie-produit' );
    $cat_slug = $cats && ! is_wp_error( $cats ) ? $cats[0]->slug : '';

    $materials  = get_field( 'produit_materiaux',    $post->ID ) ?: [];
    $dimensions = get_field( 'produit_dimensions',   $post->ID ) ?: '';
    $gallery    = get_field( 'produit_galerie',      $post->ID ) ?: [];

    return [
        'id'          => $post->ID,
        'slug'        => $post->post_name,
        'name'        => $post->post_title,
        'description' => get_the_excerpt( $post ),
        'content'     => $post->post_content,
        'category'    => $cat_slug,
        'materials'   => is_array( $materials ) ? $materials : explode( ',', $materials ),
        'dimensions'  => $dimensions,
        'image'       => get_the_post_thumbnail_url( $post->ID, 'interloft-card' ) ?: INTERLOFT_URI . '/assets/images/placeholder.jpg',
        'gallery'     => array_map( fn($img) => is_array($img) ? $img['url'] : wp_get_attachment_url($img), $gallery ),
        'href'        => get_permalink( $post ),
    ];
}

/**
 * Get showrooms
 */
function interloft_get_showrooms(): array {
    $query = new WP_Query( [
        'post_type'      => 'showroom',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ] );
    $rooms = [];
    foreach ( $query->posts as $i => $post ) {
        $rooms[] = [
            'id'      => $post->ID,
            'city'    => $post->post_title,
            'country' => get_field( 'showroom_country', $post->ID ) ?: 'Maroc',
            'address' => get_field( 'showroom_address', $post->ID ) ?: '',
            'hours'   => get_field( 'showroom_hours',   $post->ID ) ?: 'Lun – Sam, 10h – 19h',
            'phone'   => get_field( 'showroom_phone',   $post->ID ) ?: interloft_option( 'global_phone', '+212 660-252070' ),
            'email'   => get_field( 'showroom_email',   $post->ID ) ?: interloft_option( 'global_email', 'contact@interloft.ma' ),
            'image'   => get_the_post_thumbnail_url( $post->ID, 'interloft-wide' ) ?: INTERLOFT_URI . '/assets/images/placeholder.jpg',
            'index'   => $i,
        ];
    }
    return $rooms;
}

/**
 * Get slider images for hero (from Options or fallback)
 */
function interloft_get_hero_slides(): array {
    if ( function_exists( 'get_field' ) ) {
        $slides = get_field( 'hero_slides', 'option' );
        if ( $slides && is_array( $slides ) ) {
            return array_map( fn($s) => [
                'url' => is_array($s) ? ($s['sizes']['interloft-hero'] ?? $s['url']) : wp_get_attachment_image_url($s, 'interloft-hero'),
                'alt' => is_array($s) ? ($s['alt'] ?? '') : '',
            ], $slides );
        }
    }
    // Fallback to default category images from categories
    $cats = interloft_get_categories();
    return array_map( fn($c) => [ 'url' => $c['image'], 'alt' => $c['label'] ], array_slice( $cats, 0, 5 ) );
}

/**
 * Truncate string
 */
function interloft_truncate( string $str, int $length = 100 ): string {
    if ( strlen( $str ) <= $length ) return $str;
    return rtrim( substr( $str, 0, $length ) ) . '...';
}

/**
 * Phone to tel: href
 */
function interloft_tel_href( string $phone ): string {
    return 'tel:' . preg_replace( '/[^0-9+]/', '', $phone );
}
