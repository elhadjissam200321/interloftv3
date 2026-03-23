<?php
/**
 * INTERloft — Template Helpers
 * Data loads from local JSON files (data/) first, falls back to WP CPTs.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ─────────────────────────────────────────────────────────────────────────────
   JSON DATA HELPERS
───────────────────────────────────────────────────────────────────────────── */

function interloft_load_json( string $filename ): array {
    $path = INTERLOFT_DIR . '/data/' . $filename;
    if ( ! file_exists( $path ) ) return [];
    $raw = file_get_contents( $path );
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
        $image_id = get_term_meta( $term->term_id, 'category_image', true );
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
        if ( $limit > 0 ) $json = array_slice( $json, 0, $limit );
        return $json;
    }
    $args = [ 'post_type' => 'collection', 'posts_per_page' => $limit, 'post_status' => 'publish', 'orderby' => 'menu_order', 'order' => 'ASC' ];
    if ( $exclude_slug ) { $excl = get_page_by_path( $exclude_slug, OBJECT, 'collection' ); if ( $excl ) $args['post__not_in'] = [ $excl->ID ]; }
    $query = new WP_Query( $args );
    $cols = [];
    foreach ( $query->posts as $post ) {
        $cols[] = [ 'id' => $post->post_name, 'slug' => $post->post_name, 'label' => $post->post_title, 'description' => get_the_excerpt( $post ), 'href' => get_permalink( $post ), 'image' => get_the_post_thumbnail_url( $post->ID, 'interloft-wide' ) ?: INTERLOFT_URI . '/assets/images/placeholder.svg' ];
    }
    return $cols;
}

/* ─── COLLABORATORS ──────────────────────────────────────────────────────── */

function interloft_get_collaborators( int $limit = -1, string $exclude_slug = '' ): array {
    $json = interloft_load_json( 'collaborators.json' );
    if ( ! empty( $json ) ) {
        if ( $exclude_slug ) $json = array_values( array_filter( $json, fn( $c ) => ( $c['slug'] ?? '' ) !== $exclude_slug ) );
        if ( $limit > 0 ) $json = array_slice( $json, 0, $limit );
        foreach ( $json as &$c ) { if ( empty( $c['href'] ) ) $c['href'] = home_url( '/collaborations/' . ( $c['slug'] ?? '' ) ); }
        unset( $c );
        return $json;
    }
    $args = [ 'post_type' => 'collaborateur', 'posts_per_page' => $limit, 'post_status' => 'publish', 'orderby' => 'menu_order', 'order' => 'ASC' ];
    if ( $exclude_slug ) { $excl = get_page_by_path( $exclude_slug, OBJECT, 'collaborateur' ); if ( $excl ) $args['post__not_in'] = [ $excl->ID ]; }
    $query = new WP_Query( $args );
    $list = [];
    foreach ( $query->posts as $post ) {
        $list[] = [ 'id' => $post->ID, 'slug' => $post->post_name, 'name' => $post->post_title, 'profession' => function_exists('get_field') ? (get_field('collab_profession',$post->ID)?:'') : '', 'city' => function_exists('get_field') ? (get_field('collab_city',$post->ID)?:'') : '', 'image' => get_the_post_thumbnail_url($post->ID,'interloft-card') ?: INTERLOFT_URI.'/assets/images/placeholder.svg', 'href' => get_permalink($post) ];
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
        if ( $cat_slug && $cat_slug !== 'all' ) $all = array_values( array_filter( $all, fn($p) => ($p['category'] ?? '') === $cat_slug ) );
        $total  = count( $all );
        $products = array_slice( $all, ($page-1)*$per_page, $per_page );
        foreach ( $products as &$p ) { if ( empty($p['href']) ) $p['href'] = home_url('/produits/'.($p['slug']??'')); }
        unset($p);
        return [ 'products' => $products, 'total' => $total, 'max_pages' => $per_page > 0 ? (int)ceil($total/$per_page) : 1 ];
    }
    $args = [ 'post_type' => 'produit', 'posts_per_page' => $per_page, 'paged' => $page, 'post_status' => 'publish', 'tax_query' => [ [ 'taxonomy' => 'categorie-produit', 'field' => 'slug', 'terms' => $cat_slug ] ] ];
    $query = new WP_Query( $args );
    $prods = [];
    foreach ( $query->posts as $post ) $prods[] = interloft_format_product( $post );
    return [ 'products' => $prods, 'total' => $query->found_posts, 'max_pages' => $query->max_num_pages ];
}

function interloft_get_product_by_slug( string $slug ): ?array {
    foreach ( interloft_get_all_products() as $p ) {
        if ( ($p['slug']??'') === $slug ) { if (empty($p['href'])) $p['href']=home_url('/produits/'.$p['slug']); return $p; }
    }
    return null;
}

function interloft_get_collaborator_by_slug( string $slug ): ?array {
    foreach ( interloft_load_json('collaborators.json') as $c ) {
        if ( ($c['slug']??'') === $slug ) { if (empty($c['href'])) $c['href']=home_url('/collaborations/'.$c['slug']); return $c; }
    }
    return null;
}

function interloft_get_collection_by_slug( string $slug ): ?array {
    foreach ( interloft_load_json('collections.json') as $c ) {
        if ( ($c['id']??'') === $slug ) { if (empty($c['href'])) $c['href']=home_url('/collections/'.$c['id']); return $c; }
    }
    return null;
}

function interloft_format_product( WP_Post $post ): array {
    $cats = get_the_terms( $post->ID, 'categorie-produit' );
    $cat_slug  = $cats && !is_wp_error($cats) ? $cats[0]->slug : '';
    $cat_slugs = $cats && !is_wp_error($cats) ? array_map(fn($t)=>$t->slug, $cats) : [];
    $gallery = function_exists('get_field') ? (get_field('produit_galerie',$post->ID)?:[]) : [];
    // Associated collections via relationship field
    $coll_ids  = function_exists('get_field') ? (get_field('produit_collection',$post->ID)?:[]) : [];
    $coll_ids  = is_array($coll_ids) ? $coll_ids : [ $coll_ids ];
    $collections = array_filter(array_map(fn($id)=>get_post_field('post_name',$id), $coll_ids));
    return [
        'id'          => $post->ID,
        'slug'        => $post->post_name,
        'name'        => $post->post_title,
        'description' => get_the_excerpt($post),
        'body'        => $post->post_content,
        'category'    => $cat_slug,
        'categories'  => $cat_slugs,
        'collections' => array_values($collections),
        'materials'   => function_exists('get_field')?(get_field('produit_materiaux',$post->ID)?:[]):[],
        'dimensions'  => function_exists('get_field')?(get_field('produit_dimensions',$post->ID)?:''):'',
        'image'       => get_the_post_thumbnail_url($post->ID,'interloft-card')?:INTERLOFT_URI.'/assets/images/placeholder.svg',
        'gallery'     => array_map(fn($img)=>is_array($img)?$img['url']:wp_get_attachment_url($img),$gallery),
        'href'        => get_permalink($post),
    ];
}

/* ─── SHOWROOMS ──────────────────────────────────────────────────────────── */

function interloft_get_showrooms(): array {
    $query = new WP_Query( [ 'post_type' => 'showroom', 'posts_per_page' => -1, 'post_status' => 'publish', 'orderby' => 'menu_order', 'order' => 'ASC' ] );
    $rooms = [];
    foreach ( $query->posts as $i => $post ) {
        $rooms[] = [ 'id' => $post->ID, 'city' => $post->post_title, 'country' => function_exists('get_field')?(get_field('showroom_country',$post->ID)?:'Maroc'):'Maroc', 'address' => function_exists('get_field')?(get_field('showroom_address',$post->ID)?:''):'', 'hours' => function_exists('get_field')?(get_field('showroom_hours',$post->ID)?:'Lun – Sam, 10h – 19h'):'Lun – Sam, 10h – 19h', 'phone' => function_exists('get_field')?(get_field('showroom_phone',$post->ID)?:interloft_option('global_phone','+212 660-252070')):'+212 660-252070', 'email' => function_exists('get_field')?(get_field('showroom_email',$post->ID)?:interloft_option('global_email','contact@interloft.ma')):'contact@interloft.ma', 'image' => get_the_post_thumbnail_url($post->ID,'interloft-wide')?:INTERLOFT_URI.'/assets/images/placeholder.svg', 'index' => $i ];
    }
    return $rooms;
}

/* ─── HERO SLIDES ────────────────────────────────────────────────────────── */

function interloft_get_hero_slides(): array {
    if ( function_exists('get_field') ) {
        $slides = get_field('hero_slides','option');
        if ( $slides && is_array($slides) ) return array_map(fn($s)=>['url'=>is_array($s)?($s['sizes']['interloft-hero']??$s['url']):wp_get_attachment_image_url($s,'interloft-hero'),'alt'=>is_array($s)?($s['alt']??')':''],$slides);
    }
    $cats = interloft_get_categories();
    return array_map(fn($c)=>['url'=>$c['image'],'alt'=>$c['label']],array_slice($cats,0,5));
}

/* ─── GLOBALS ────────────────────────────────────────────────────────────── */

function interloft_get_globals(): array {
    return [
        'phone'       => interloft_option('global_phone',     '+212 660-252070'),
        'email'       => interloft_option('global_email',     'contact@interloft.ma'),
        'whatsapp'    => interloft_option('global_whatsapp',  '212660252070'),
        'instagram'   => interloft_option('global_instagram', 'https://instagram.com/interloft'),
        'footer_text' => interloft_option('global_footer_text','INTERloft'),
        'address_1'   => interloft_option('global_address_1', 'Casablanca, Maroc'),
        'address_2'   => interloft_option('global_address_2', ''),
    ];
}

/* ─── UTILITIES ──────────────────────────────────────────────────────────── */

function interloft_truncate( string $str, int $length = 100 ): string {
    if ( strlen($str) <= $length ) return $str;
    return rtrim( substr($str,0,$length) ) . '...';
}

function interloft_tel_href( string $phone ): string {
    return 'tel:' . preg_replace('/[^0-9+]/','', $phone);
}
