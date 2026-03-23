<?php
/**
 * INTERloft — Template Helpers
 * Zero plugin dependencies — uses native WordPress get_post_meta() / get_option().
 * Data loads from local JSON files (data/) first, falls back to WP CPTs.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ─────────────────────────────────────────────────────────────────────────────
   JSON DATA HELPERS
───────────────────────────────────────────────────────────────────────────── */

function interloft_load_json( string $filename ): array {
    $path = INTERLOFT_DIR . '/data/' . $filename;
    if ( ! file_exists( $path ) ) return [];
    $raw  = file_get_contents( $path );
    if ( $raw === false ) return [];
    $data = json_decode( $raw, true );
    return is_array( $data ) ? $data : [];
}

/* ─── CATEGORIES ─────────────────────────────────────────────────────────── */

function interloft_get_categories( int $limit = 0 ): array {
    $json = interloft_load_json( 'categories.json' );
    if ( ! empty( $json ) ) {
        if ( $limit > 0 ) $json = array_slice( $json, 0, $limit );
        return $json;
    }
    $terms = get_terms( [ 'taxonomy' => 'categorie-produit', 'hide_empty' => false, 'number' => $limit > 0 ? $limit : 0 ] );
    if ( is_wp_error( $terms ) ) return [];
    $cats = [];
    foreach ( $terms as $term ) {
        $image_id = get_term_meta( $term->term_id, '_category_image_id', true );
        $cats[] = [
            'id'    => (string) $term->term_id,
            'slug'  => $term->slug,
            'label' => $term->name,
            'image' => $image_id ? wp_get_attachment_image_url( $image_id, 'interloft-card' ) : INTERLOFT_URI . '/assets/images/placeholder.svg',
            'href'  => get_term_link( $term ),
            'count' => $term->count,
        ];
    }
    return $cats;
}

/* ─── COLLECTIONS ────────────────────────────────────────────────────────── */

function interloft_get_collections( int $limit = -1, string $exclude_slug = '' ): array {
    $json = interloft_load_json( 'collections.json' );
    if ( ! empty( $json ) ) {
        if ( $exclude_slug ) $json = array_values( array_filter( $json, fn( $c ) => ( $c['id'] ?? '' ) !== $exclude_slug ) );
        if ( $limit > 0 )   $json = array_slice( $json, 0, $limit );
        return $json;
    }
    $args = [ 'post_type' => 'collection', 'posts_per_page' => $limit, 'post_status' => 'publish', 'orderby' => 'menu_order', 'order' => 'ASC' ];
    if ( $exclude_slug ) {
        $excl = get_page_by_path( $exclude_slug, OBJECT, 'collection' );
        if ( $excl ) $args['post__not_in'] = [ $excl->ID ];
    }
    $query = new WP_Query( $args );
    $cols  = [];
    foreach ( $query->posts as $post ) {
        $cols[] = [
            'id'          => $post->post_name,
            'slug'        => $post->post_name,
            'label'       => $post->post_title,
            'description' => get_the_excerpt( $post ),
            'href'        => get_permalink( $post ),
            'image'       => get_the_post_thumbnail_url( $post->ID, 'interloft-wide' ) ?: INTERLOFT_URI . '/assets/images/placeholder.svg',
        ];
    }
    return $cols;
}

/* ─── COLLABORATORS ──────────────────────────────────────────────────────── */

function interloft_get_collaborators( int $limit = -1, string $exclude_slug = '' ): array {
    $json = interloft_load_json( 'collaborators.json' );
    if ( ! empty( $json ) ) {
        if ( $exclude_slug ) $json = array_values( array_filter( $json, fn( $c ) => ( $c['slug'] ?? '' ) !== $exclude_slug ) );
        if ( $limit > 0 )   $json = array_slice( $json, 0, $limit );
        foreach ( $json as &$c ) {
            if ( empty( $c['href'] ) ) $c['href'] = home_url( '/collaborations/' . ( $c['slug'] ?? '' ) );
        }
        unset( $c );
        return $json;
    }
    $args = [ 'post_type' => 'collaborateur', 'posts_per_page' => $limit, 'post_status' => 'publish', 'orderby' => 'menu_order', 'order' => 'ASC' ];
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
            'profession' => get_post_meta( $post->ID, '_collab_profession', true ) ?: '',
            'city'       => get_post_meta( $post->ID, '_collab_city',       true ) ?: '',
            'image'      => get_the_post_thumbnail_url( $post->ID, 'interloft-card' ) ?: INTERLOFT_URI . '/assets/images/placeholder.svg',
            'href'       => get_permalink( $post ),
        ];
    }
    return $list;
}

/* ─── PRODUCTS ───────────────────────────────────────────────────────────── */

function interloft_get_all_products(): array {
    return interloft_load_json( 'products.json' );
}

function interloft_get_products_by_category( string $cat_slug, int $page = 1, int $per_page = 12 ): array {
    $all = interloft_get_all_products();
    if ( ! empty( $all ) ) {
        if ( $cat_slug && $cat_slug !== 'all' ) {
            $all = array_values( array_filter( $all, function( $p ) use ( $cat_slug ) {
                // Match primary category OR any in categories array
                if ( ( $p['category'] ?? '' ) === $cat_slug ) return true;
                if ( in_array( $cat_slug, $p['categories'] ?? [], true ) ) return true;
                return false;
            } ) );
        }
        $total    = count( $all );
        $products = array_slice( $all, ( $page - 1 ) * $per_page, $per_page );
        foreach ( $products as &$p ) {
            if ( empty( $p['href'] ) ) $p['href'] = home_url( '/produits/' . ( $p['slug'] ?? '' ) );
        }
        unset( $p );
        return [ 'products' => $products, 'total' => $total, 'max_pages' => $per_page > 0 ? (int) ceil( $total / $per_page ) : 1 ];
    }
    $args  = [ 'post_type' => 'produit', 'posts_per_page' => $per_page, 'paged' => $page, 'post_status' => 'publish',
               'tax_query' => [ [ 'taxonomy' => 'categorie-produit', 'field' => 'slug', 'terms' => $cat_slug ] ] ];
    $query = new WP_Query( $args );
    $prods = [];
    foreach ( $query->posts as $post ) $prods[] = interloft_format_product( $post );
    return [ 'products' => $prods, 'total' => $query->found_posts, 'max_pages' => $query->max_num_pages ];
}

function interloft_get_product_by_slug( string $slug ): ?array {
    foreach ( interloft_get_all_products() as $p ) {
        if ( ( $p['slug'] ?? '' ) === $slug ) {
            if ( empty( $p['href'] ) ) $p['href'] = home_url( '/produits/' . $p['slug'] );
            return $p;
        }
    }
    return null;
}

function interloft_get_collaborator_by_slug( string $slug ): ?array {
    foreach ( interloft_load_json( 'collaborators.json' ) as $c ) {
        if ( ( $c['slug'] ?? '' ) === $slug ) {
            if ( empty( $c['href'] ) ) $c['href'] = home_url( '/collaborations/' . $c['slug'] );
            return $c;
        }
    }
    return null;
}

function interloft_get_collection_by_slug( string $slug ): ?array {
    foreach ( interloft_load_json( 'collections.json' ) as $c ) {
        if ( ( $c['id'] ?? '' ) === $slug ) {
            if ( empty( $c['href'] ) ) $c['href'] = home_url( '/collections/' . $c['id'] );
            return $c;
        }
    }
    return null;
}

/**
 * Format a WP produit post into a normalized array.
 * Uses get_post_meta() exclusively — no ACF required.
 * Gallery stored as newline-separated URLs in _produit_galerie.
 * Collections stored as comma-separated post slugs in _produit_collections.
 */
function interloft_format_product( WP_Post $post ): array {
    // Categories (taxonomy terms)
    $cats      = get_the_terms( $post->ID, 'categorie-produit' );
    $cat_slug  = $cats && ! is_wp_error( $cats ) ? $cats[0]->slug : '';
    $cat_slugs = $cats && ! is_wp_error( $cats ) ? array_map( fn( $t ) => $t->slug, $cats ) : [];

    // Gallery — stored as newline-separated URLs
    $gallery_raw = get_post_meta( $post->ID, '_produit_galerie', true ) ?: '';
    $gallery     = array_filter( array_map( 'trim', explode( "\n", $gallery_raw ) ) );

    // Materials — stored as newline-separated strings
    $materials_raw = get_post_meta( $post->ID, '_produit_materiaux', true ) ?: '';
    $materials     = array_filter( array_map( 'trim', explode( "\n", $materials_raw ) ) );

    // Collections — stored as comma-separated slugs
    $collections_raw = get_post_meta( $post->ID, '_produit_collections', true ) ?: '';
    $collections     = $collections_raw ? array_filter( array_map( 'trim', explode( ',', $collections_raw ) ) ) : [];

    return [
        'id'          => $post->ID,
        'slug'        => $post->post_name,
        'name'        => $post->post_title,
        'description' => get_the_excerpt( $post ),
        'body'        => $post->post_content,
        'category'    => $cat_slug,
        'categories'  => array_values( $cat_slugs ),
        'collections' => array_values( $collections ),
        'materials'   => array_values( $materials ),
        'dimensions'  => get_post_meta( $post->ID, '_produit_dimensions', true ) ?: '',
        'image'       => get_the_post_thumbnail_url( $post->ID, 'interloft-card' ) ?: INTERLOFT_URI . '/assets/images/placeholder.svg',
        'gallery'     => array_values( $gallery ),
        'href'        => get_permalink( $post ),
    ];
}

/**
 * Format a collaborateur post — no ACF.
 */
function interloft_format_collaborateur( WP_Post $post ): array {
    $projects_raw = get_post_meta( $post->ID, '_collab_projects', true );
    $projects     = $projects_raw ? json_decode( $projects_raw, true ) : [];

    $prod_ids_raw = get_post_meta( $post->ID, '_collab_produits', true ) ?: '';
    $prod_ids     = $prod_ids_raw ? array_filter( array_map( 'intval', explode( ',', $prod_ids_raw ) ) ) : [];

    return [
        'id'                     => $post->ID,
        'slug'                   => $post->post_name,
        'name'                   => $post->post_title,
        'profession'             => get_post_meta( $post->ID, '_collab_profession', true ) ?: '',
        'city'                   => get_post_meta( $post->ID, '_collab_city',       true ) ?: '',
        'story'                  => get_post_meta( $post->ID, '_collab_story',      true ) ?: $post->post_content,
        'hero_image'             => get_post_meta( $post->ID, '_collab_hero_image', true ) ?: get_the_post_thumbnail_url( $post->ID, 'interloft-hero' ),
        'featured_project_name'  => get_post_meta( $post->ID, '_collab_featured_project_name',  true ) ?: '',
        'featured_project_desc'  => get_post_meta( $post->ID, '_collab_featured_project_desc',  true ) ?: '',
        'featured_project_image' => get_post_meta( $post->ID, '_collab_featured_project_image', true ) ?: '',
        'projects'               => is_array( $projects ) ? $projects : [],
        'prod_ids'               => array_values( $prod_ids ),
        'image'                  => get_the_post_thumbnail_url( $post->ID, 'interloft-card' ) ?: INTERLOFT_URI . '/assets/images/placeholder.svg',
        'href'                   => get_permalink( $post ),
    ];
}

/* ─── SHOWROOMS ──────────────────────────────────────────────────────────── */

function interloft_get_showrooms(): array {
    $query = new WP_Query( [ 'post_type' => 'showroom', 'posts_per_page' => -1, 'post_status' => 'publish', 'orderby' => 'menu_order', 'order' => 'ASC' ] );
    $rooms = [];
    foreach ( $query->posts as $i => $post ) {
        $rooms[] = [
            'id'      => $post->ID,
            'city'    => $post->post_title,
            'country' => get_post_meta( $post->ID, '_showroom_country', true ) ?: 'Maroc',
            'address' => get_post_meta( $post->ID, '_showroom_address', true ) ?: '',
            'hours'   => get_post_meta( $post->ID, '_showroom_hours',   true ) ?: 'Lun – Sam, 10h – 19h',
            'phone'   => get_post_meta( $post->ID, '_showroom_phone',   true ) ?: interloft_option( 'global_phone', '+212 660-252070' ),
            'email'   => get_post_meta( $post->ID, '_showroom_email',   true ) ?: interloft_option( 'global_email', 'contact@interloft.ma' ),
            'image'   => get_the_post_thumbnail_url( $post->ID, 'interloft-wide' ) ?: INTERLOFT_URI . '/assets/images/placeholder.svg',
            'index'   => $i,
        ];
    }
    return $rooms;
}

/* ─── HERO SLIDES ────────────────────────────────────────────────────────── */

function interloft_get_hero_slides(): array {
    // Hero slide IDs stored as comma-separated attachment IDs in option
    $ids_raw = get_option( 'interloft_hero_slides', '' );
    if ( $ids_raw ) {
        $ids    = array_filter( array_map( 'intval', explode( ',', $ids_raw ) ) );
        $slides = [];
        foreach ( $ids as $id ) {
            $url = wp_get_attachment_image_url( $id, 'interloft-hero' );
            if ( $url ) $slides[] = [ 'url' => $url, 'alt' => get_post_meta( $id, '_wp_attachment_image_alt', true ) ?: '' ];
        }
        if ( $slides ) return $slides;
    }
    // Fallback: category images
    $cats = interloft_get_categories();
    return array_map( fn( $c ) => [ 'url' => $c['image'], 'alt' => $c['label'] ], array_slice( $cats, 0, 5 ) );
}

/* ─── UTILITIES ──────────────────────────────────────────────────────────── */

function interloft_truncate( string $str, int $length = 100 ): string {
    if ( strlen( $str ) <= $length ) return $str;
    return rtrim( substr( $str, 0, $length ) ) . '...';
}

function interloft_tel_href( string $phone ): string {
    return 'tel:' . preg_replace( '/[^0-9+]/', '', $phone );
}
