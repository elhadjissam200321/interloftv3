<?php
/**
 * INTERloft — Theme Setup & Default Data Import
 * Runs automatically on theme activation (after_switch_theme).
 * Creates all pages, categories, collections, products, and collaborations
 * with the exact same default content as the Next.js project.
 *
 * Safe to re-run: uses get_page_by_path() and post slug checks
 * so nothing is duplicated.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ═══════════════════════════════════════════════════════════════════════════
   HOOK: Run on theme activation
═══════════════════════════════════════════════════════════════════════════ */

add_action( 'after_switch_theme', 'interloft_run_setup' );

function interloft_run_setup(): void {
    interloft_setup_pages();
    interloft_setup_categories();
    interloft_setup_collections();
    interloft_setup_products();
    interloft_setup_collaborations();
    interloft_setup_showrooms();
    interloft_setup_global_options();
    interloft_setup_menus();
    flush_rewrite_rules();
}

/* ═══════════════════════════════════════════════════════════════════════════
   HELPERS
═══════════════════════════════════════════════════════════════════════════ */

/** Create or update a page, returns post ID */
function interloft_upsert_page( array $args ): int {
    $existing = get_page_by_path( $args['post_name'], OBJECT, 'page' );
    if ( $existing ) return $existing->ID;
    return wp_insert_post( array_merge( [
        'post_status' => 'publish',
        'post_type'   => 'page',
    ], $args ) );
}

/** Create or update a CPT post, returns post ID */
function interloft_upsert_post( string $post_type, string $slug, array $args ): int {
    $existing = get_posts( [
        'post_type'   => $post_type,
        'name'        => $slug,
        'post_status' => [ 'publish', 'draft' ],
        'numberposts' => 1,
    ] );
    if ( ! empty( $existing ) ) return $existing[0]->ID;
    return wp_insert_post( array_merge( [
        'post_status' => 'publish',
        'post_type'   => $post_type,
        'post_name'   => $slug,
    ], $args ) );
}

/** Create taxonomy term if not exists, returns term ID */
function interloft_upsert_term( string $name, string $taxonomy, string $slug ): int {
    $term = get_term_by( 'slug', $slug, $taxonomy );
    if ( $term ) return $term->term_id;
    $result = wp_insert_term( $name, $taxonomy, [ 'slug' => $slug ] );
    return is_wp_error( $result ) ? 0 : $result['term_id'];
}

/* ═══════════════════════════════════════════════════════════════════════════
   1. PAGES
═══════════════════════════════════════════════════════════════════════════ */

function interloft_setup_pages(): void {
    $pages = [
        [
            'post_title'   => 'Accueil',
            'post_name'    => '',
            'post_content' => '',
            'page_template'=> '', // front-page.php handles this
        ],
        [
            'post_title'   => 'Introduction',
            'post_name'    => 'introduction',
            'post_content' => '',
            'page_template'=> 'page-templates/page-introduction.php',
            'meta'         => [
                '_page_subtitle'    => 'FONDÉE 2015',
                '_page_description' => 'DIRECTRICE GÉNÉRALE ET CRÉATIVE : LEILA BOUTALEB',
                '_page_main_content'=> '<p>INTERloft est née d\'une vision claire : créer un espace où le mobilier de luxe marocain contemporain rencontre l\'excellence artisanale. Fondée en 2015 à Casablanca, notre maison s\'est imposée comme une référence incontournable pour tous ceux qui cherchent à habiller leurs intérieurs avec des pièces uniques, alliant savoir-faire traditionnel et design actuel.</p>
<p>Notre philosophie repose sur une conviction profonde : chaque espace mérite d\'être pensé avec soin, chaque meuble devrait raconter une histoire. C\'est pourquoi nous travaillons en étroite collaboration avec les meilleurs artisans marocains, sélectionnant des matériaux nobles et durables — lin, noyer, travertin, laiton — pour créer des pièces qui traversent le temps.</p>
<p>Aujourd\'hui, INTERloft compte deux showrooms — à Casablanca et Marrakech — et collabore régulièrement avec les architectes et décorateurs les plus reconnus du Maroc et d\'ailleurs. Notre collection s\'enrichit chaque saison de nouvelles créations, toujours fidèles à notre signature : l\'élégance dans la simplicité.</p>',
            ],
        ],
        [
            'post_title'   => 'Produits',
            'post_name'    => 'produits',
            'post_content' => '',
        ],
        [
            'post_title'   => 'Collections',
            'post_name'    => 'collections',
            'post_content' => '',
        ],
        [
            'post_title'   => 'Collaborations',
            'post_name'    => 'collaborations',
            'post_content' => '',
        ],
        [
            'post_title'   => 'Contact',
            'post_name'    => 'contact',
            'post_content' => '',
            'page_template'=> 'page-templates/page-contact.php',
            'meta'         => [
                '_page_subtitle'    => 'Nous contacter',
                '_page_description' => 'Pour toute demande d\'information concernant nos collections ou nos produits, contactez notre équipe. Nous vous répondrons dans les meilleurs délais.',
            ],
        ],
        [
            'post_title'   => 'Points de Vente',
            'post_name'    => 'points-de-vente',
            'post_content' => '',
            'page_template'=> 'page-templates/page-points-de-vente.php',
        ],
        [
            'post_title'   => 'Mon Compte',
            'post_name'    => 'mon-compte',
            'post_content' => '',
            'page_template'=> 'page-templates/page-mon-compte.php',
        ],
        [
            'post_title'   => 'Conditions Générales',
            'post_name'    => 'conditions',
            'post_content' => '',
            'page_template'=> 'page-templates/page-legal.php',
            'meta'         => [
                '_page_subtitle'    => 'Conditions Générales',
                '_page_description' => 'Conditions générales d\'utilisation et de vente INTERloft.',
                '_page_main_content'=> '<p>Les présentes conditions générales régissent l\'utilisation du site interloft.ma et les relations commerciales entre INTERloft et ses clients.</p>
<h3>1. Objet</h3>
<p>INTERloft est une maison de mobilier de luxe contemporain fondée à Casablanca en 2015. Le présent site a pour objet de présenter nos collections et de faciliter le contact avec nos équipes.</p>
<h3>2. Propriété intellectuelle</h3>
<p>L\'ensemble du contenu du site (textes, images, illustrations) est la propriété exclusive d\'INTERloft et est protégé par le droit d\'auteur marocain et international.</p>
<h3>3. Contact</h3>
<p>Pour toute question : contact@interloft.ma</p>',
            ],
        ],
        [
            'post_title'   => 'Politique de Confidentialité',
            'post_name'    => 'confidentialite',
            'post_content' => '',
            'page_template'=> 'page-templates/page-legal.php',
            'meta'         => [
                '_page_subtitle'    => 'Confidentialité',
                '_page_description' => 'Politique de confidentialité et protection des données personnelles.',
                '_page_main_content'=> '<p>INTERloft s\'engage à protéger la vie privée de ses visiteurs et clients conformément à la loi marocaine n°09-08 relative à la protection des personnes physiques à l\'égard du traitement des données à caractère personnel.</p>
<h3>Données collectées</h3>
<p>Nous collectons uniquement les données nécessaires au traitement de vos demandes : nom, prénom, adresse e-mail et message via notre formulaire de contact.</p>
<h3>Utilisation des données</h3>
<p>Vos données sont utilisées exclusivement pour répondre à vos demandes et ne sont jamais cédées à des tiers.</p>
<h3>Contact</h3>
<p>Pour exercer vos droits : contact@interloft.ma</p>',
            ],
        ],
        [
            'post_title'   => 'Politique des Cookies',
            'post_name'    => 'cookies',
            'post_content' => '',
            'page_template'=> 'page-templates/page-legal.php',
            'meta'         => [
                '_page_subtitle'    => 'Cookies',
                '_page_description' => 'Informations sur l\'utilisation des cookies sur ce site.',
                '_page_main_content'=> '<p>Le site interloft.ma utilise des cookies essentiels pour assurer son bon fonctionnement. Aucun cookie de suivi publicitaire tiers n\'est utilisé.</p>
<h3>Cookies essentiels</h3>
<p>Ces cookies sont nécessaires au fonctionnement du site et ne peuvent pas être désactivés. Ils incluent la mémorisation de vos préférences d\'ambiance de couleur.</p>
<h3>Gestion des cookies</h3>
<p>Vous pouvez configurer votre navigateur pour refuser les cookies, mais certaines fonctionnalités du site pourraient en être affectées.</p>',
            ],
        ],
    ];

    foreach ( $pages as $page ) {
        $meta = $page['meta'] ?? [];
        $template = $page['page_template'] ?? '';
        unset( $page['meta'], $page['page_template'] );

        if ( empty( $page['post_name'] ) ) {
            // Homepage special case
            $front = get_option( 'page_on_front' );
            if ( ! $front ) {
                $id = wp_insert_post( [ 'post_title' => 'Accueil', 'post_name' => 'accueil', 'post_status' => 'publish', 'post_type' => 'page', 'post_content' => '' ] );
                update_option( 'show_on_front', 'page' );
                update_option( 'page_on_front', $id );
            }
            continue;
        }

        $id = interloft_upsert_page( $page );
        if ( $id && ! is_wp_error( $id ) ) {
            if ( $template ) update_post_meta( $id, '_wp_page_template', $template );
            foreach ( $meta as $k => $v ) update_post_meta( $id, $k, $v );
        }
    }

    // Set front page to show a static page
    $front_page = get_page_by_path( 'accueil' );
    if ( ! $front_page ) {
        // Try any page titled "Accueil"
        $pages_query = get_posts( [ 'post_type' => 'page', 'post_status' => 'publish', 'title' => 'Accueil', 'numberposts' => 1 ] );
        $front_page  = $pages_query[0] ?? null;
    }
    if ( $front_page ) {
        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $front_page->ID );
    }
}

/* ═══════════════════════════════════════════════════════════════════════════
   2. PRODUCT CATEGORIES (Taxonomy: categorie-produit)
═══════════════════════════════════════════════════════════════════════════ */

function interloft_setup_categories(): void {
    $categories = [
        [ 'slug' => 'nouveautes',          'name' => 'Nouveautés',            'image' => 'https://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/nouveautes.jpg' ],
        [ 'slug' => 'canapes',             'name' => 'Canapés',               'image' => 'https://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/canapes.jpg' ],
        [ 'slug' => 'canapes-composables', 'name' => 'Canapés Composables',   'image' => 'https://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/composables.jpg' ],
        [ 'slug' => 'fauteuils',           'name' => 'Fauteuils',             'image' => 'https://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/fauteuils.jpg' ],
        [ 'slug' => 'lits',                'name' => 'Lits',                  'image' => 'https://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/lits.jpg' ],
        [ 'slug' => 'meubles',             'name' => 'Meubles',               'image' => 'https://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/meubles.jpg' ],
    ];

    foreach ( $categories as $cat ) {
        $term_id = interloft_upsert_term( $cat['name'], 'categorie-produit', $cat['slug'] );
        if ( $term_id ) {
            update_term_meta( $term_id, '_category_image_url', $cat['image'] );
        }
    }
}

/* ═══════════════════════════════════════════════════════════════════════════
   3. COLLECTIONS (CPT: collection)
═══════════════════════════════════════════════════════════════════════════ */

function interloft_setup_collections(): array {
    $collections = [
        [
            'slug'        => 'beldi',
            'title'       => 'Collection Beldi',
            'description' => 'L\'essence du patrimoine marocain revisité avec une touche contemporaine. Chaque pièce de la collection Beldi s\'inspire des traditions artisanales marocaines, réinterprétées avec un regard contemporain pour créer des meubles intemporels.',
            'subtitle'    => 'COLLECTION BELDI',
            'image'       => 'https://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/canapes.jpg',
        ],
        [
            'slug'        => 'moderne',
            'title'       => 'Collection Moderne',
            'description' => 'Des lignes épurées et un design minimaliste pour les espaces actuels. La collection Moderne célèbre la pureté des formes et la précision des détails, pour des intérieurs contemporains et élégants.',
            'subtitle'    => 'COLLECTION MODERNE',
            'image'       => 'https://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/composables.jpg',
        ],
        [
            'slug'        => 'contemporaine',
            'title'       => 'Collection Contemporaine',
            'description' => 'L\'équilibre parfait entre tradition et innovation. La collection Contemporaine explore la tension créatrice entre l\'héritage marocain et les influences internationales du design actuel.',
            'subtitle'    => 'COLLECTION CONTEMPORAINE',
            'image'       => 'https://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/fauteuils.jpg',
        ],
        [
            'slug'        => 'nature',
            'title'       => 'Collection Nature',
            'description' => 'Des matériaux naturels pour une harmonie avec l\'environnement. La collection Nature célèbre la beauté brute des matériaux naturels — lin, bois massif, pierre — pour créer des espaces authentiques et apaisants.',
            'subtitle'    => 'COLLECTION NATURE',
            'image'       => 'https://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/lits.jpg',
        ],
        [
            'slug'        => 'luxe',
            'title'       => 'Collection Luxe',
            'description' => 'L\'excellence artisanale pour des intérieurs d\'exception. La collection Luxe représente le summum de notre savoir-faire, avec des matériaux nobles et des finitions impeccables pour les intérieurs les plus exigeants.',
            'subtitle'    => 'COLLECTION LUXE',
            'image'       => 'https://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/meubles.jpg',
        ],
    ];

    $id_map = [];
    foreach ( $collections as $col ) {
        $id = interloft_upsert_post( 'collection', $col['slug'], [
            'post_title'   => $col['title'],
            'post_content' => $col['description'],
            'post_excerpt' => mb_substr( $col['description'], 0, 160 ) . '…',
        ] );
        if ( $id && ! is_wp_error( $id ) ) {
            update_post_meta( $id, '_collection_subtitle', $col['subtitle'] );
            $id_map[ $col['slug'] ] = $id;
            // Set featured image via external URL sideload
            interloft_maybe_set_thumbnail( $id, $col['image'], $col['title'] );
        }
    }
    return $id_map;
}

/* ═══════════════════════════════════════════════════════════════════════════
   4. PRODUCTS (CPT: produit)
═══════════════════════════════════════════════════════════════════════════ */

function interloft_setup_products(): void {
    // Get collection IDs for linking
    $collection_ids = [];
    $cols = get_posts( [ 'post_type' => 'collection', 'posts_per_page' => -1, 'post_status' => 'publish' ] );
    foreach ( $cols as $c ) $collection_ids[ $c->post_name ] = $c->ID;

    $products = [
        [
            'slug'        => 'canape-alba',
            'title'       => 'Canapé Alba',
            'excerpt'     => 'Le canapé Alba incarne l\'élégance minimaliste avec ses lignes épurées et ses proportions soigneusement étudiées.',
            'content'     => '<p>Le canapé Alba est l\'une de nos créations les plus emblématiques. Fabriqué à la main dans nos ateliers de Casablanca, chaque pièce est unique et témoigne d\'un savoir-faire artisanal d\'exception.</p><p>Ses lignes épurées et ses proportions généreuses en font une pièce intemporelle, capable de sublimer n\'importe quel intérieur contemporain. Le revêtement en lin naturel apporte chaleur et texture, tandis que la structure en hêtre massif garantit une durabilité exemplaire.</p>',
            'categories'  => [ 'canapes', 'nouveautes' ],
            'collections' => [ 'beldi', 'luxe' ],
            'materials'   => "Lin naturel\nStructure en hêtre massif\nMousse haute résilience",
            'dimensions'  => 'L 240 × P 96 × H 78 cm — Hauteur d\'assise : 42 cm',
            'image'       => 'https://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/canapes.jpg',
            'gallery'     => "https://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/canapes.jpg\nhttps://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/product-sofa-1.jpg\nhttps://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/product-sofa-2.jpg",
        ],
        [
            'slug'        => 'canape-composable-forma',
            'title'       => 'Canapé Composable Forma',
            'excerpt'     => 'La collection Forma propose un système modulaire d\'une grande liberté de composition.',
            'content'     => '<p>Le système Forma révolutionne l\'approche du canapé modulaire. Chaque module est conçu pour s\'assembler avec une précision parfaite, permettant des configurations infinies adaptées à tous les espaces.</p><p>Son revêtement en tissu bouclé écru et son piètement en chêne huilé en font une pièce aussi élégante que fonctionnelle.</p>',
            'categories'  => [ 'canapes-composables', 'canapes' ],
            'collections' => [ 'moderne', 'contemporaine' ],
            'materials'   => "Tissu bouclé écru\nPiètement en chêne huilé\nRembourrage en duvet",
            'dimensions'  => 'Modules de L 90 × P 96 × H 72 cm — Configurations multiples',
            'image'       => 'https://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/composables.jpg',
            'gallery'     => "https://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/composables.jpg\nhttps://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/canapes.jpg",
        ],
        [
            'slug'        => 'fauteuil-lune',
            'title'       => 'Fauteuil Lune',
            'excerpt'     => 'Le Fauteuil Lune est une pièce sculptée entre confort et beauté formelle.',
            'content'     => '<p>Inspiré des formes organiques de la nature, le Fauteuil Lune incarne une philosophie de design qui place le confort au cœur de l\'esthétique. Sa silhouette organique et sa généreuse assise en font un objet de contemplation autant qu\'un siège.</p><p>Son revêtement en velours côtelé naturel apporte une richesse visuelle et tactile incomparable.</p>',
            'categories'  => [ 'fauteuils' ],
            'collections' => [ 'nature', 'beldi' ],
            'materials'   => "Velours côtelé naturel\nStructure en métal laqué noir mat\nMousse ergonomique",
            'dimensions'  => 'L 82 × P 88 × H 80 cm — Hauteur d\'assise : 44 cm',
            'image'       => 'https://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/fauteuils.jpg',
            'gallery'     => "https://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/fauteuils.jpg",
        ],
        [
            'slug'        => 'canape-nova',
            'title'       => 'Canapé Nova',
            'excerpt'     => 'Nouvelle pièce de la collection, le Canapé Nova se distingue par son architecture audacieuse.',
            'content'     => '<p>Le Canapé Nova représente l\'avant-garde du design interloft. Sa silhouette affirmée et ses proportions généreuses en font une pièce maîtresse pour tout espace de réception contemporain.</p><p>Sa microfibre sable et son piètement en noyer massif créent un équilibre parfait entre raffinement et caractère.</p>',
            'categories'  => [ 'nouveautes', 'canapes' ],
            'collections' => [ 'contemporaine', 'luxe' ],
            'materials'   => "Microfibre sable\nPiètement en noyer massif\nCoussin en plumes d'oie",
            'dimensions'  => 'L 210 × P 90 × H 74 cm — Hauteur d\'assise : 40 cm',
            'image'       => 'https://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/nouveautes.jpg',
            'gallery'     => "https://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/nouveautes.jpg\nhttps://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/product-sofa-1.jpg",
        ],
        [
            'slug'        => 'lit-alba',
            'title'       => 'Lit Alba',
            'excerpt'     => 'Le Lit Alba redéfinit l\'espace nuit avec sa tête de lit capitonnée et son plateau bas.',
            'content'     => '<p>Conçu pour transformer la chambre en sanctuaire, le Lit Alba offre une expérience de sommeil de grand luxe. La tête de lit capitonnée en lin lavé invite à la détente, tandis que la structure en bois massif garantit une solidité à toute épreuve.</p><p>Sa silhouette horizontale et apaisante crée une atmosphère sereine propice au repos.</p>',
            'categories'  => [ 'lits' ],
            'collections' => [ 'beldi', 'luxe' ],
            'materials'   => "Lin lavé beige\nStructure en bois massif teinté\nSommier à lattes",
            'dimensions'  => 'L 180 × P 200 cm — Hauteur totale 90 cm',
            'image'       => 'https://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/lits.jpg',
            'gallery'     => "https://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/lits.jpg",
        ],
        [
            'slug'        => 'console-trace',
            'title'       => 'Console Tracé',
            'excerpt'     => 'La Console Tracé est une pièce d\'une remarquable légèreté visuelle.',
            'content'     => '<p>La Console Tracé est le fruit d\'une réflexion approfondie sur la relation entre structure et matière. Sa structure filiforme en métal laqué et son plateau en marbre travertin composent un équilibre parfait entre rigueur et sensibilité.</p><p>Son design épuré, à la limite de l\'abstraction, en fait une pièce aussi sculpturale que fonctionnelle.</p>',
            'categories'  => [ 'meubles' ],
            'collections' => [ 'moderne', 'contemporaine' ],
            'materials'   => "Plateau en marbre travertin\nStructure en acier laqué noir\nFixations invisibles",
            'dimensions'  => 'L 140 × P 38 × H 80 cm',
            'image'       => 'https://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/meubles.jpg',
            'gallery'     => "https://qqiypjvnfoworyilnlag.supabase.co/storage/v1/object/public/images/meubles.jpg",
        ],
    ];

    foreach ( $products as $prod ) {
        $id = interloft_upsert_post( 'produit', $prod['slug'], [
            'post_title'   => $prod['title'],
            'post_content' => $prod['content'],
            'post_excerpt' => $prod['excerpt'],
        ] );

        if ( ! $id || is_wp_error( $id ) ) continue;

        // Assign taxonomy categories (supports multiple)
        $term_ids = [];
        foreach ( $prod['categories'] as $cat_slug ) {
            $term = get_term_by( 'slug', $cat_slug, 'categorie-produit' );
            if ( $term ) $term_ids[] = $term->term_id;
        }
        if ( ! empty( $term_ids ) ) {
            wp_set_object_terms( $id, $term_ids, 'categorie-produit' );
        }

        // Store collection slugs as comma-separated meta
        $coll_slugs = implode( ',', $prod['collections'] );
        update_post_meta( $id, '_produit_collections', $coll_slugs );
        update_post_meta( $id, '_produit_materiaux',   $prod['materials'] );
        update_post_meta( $id, '_produit_dimensions',  $prod['dimensions'] );
        update_post_meta( $id, '_produit_galerie',     $prod['gallery'] );

        // Link to collection posts by IDs too
        $coll_ids = [];
        foreach ( $prod['collections'] as $cs ) {
            if ( isset( $collection_ids[ $cs ] ) ) $coll_ids[] = $collection_ids[ $cs ];
        }
        if ( ! empty( $coll_ids ) ) {
            update_post_meta( $id, '_produit_collection_ids', implode( ',', $coll_ids ) );
        }

        // Set thumbnail
        interloft_maybe_set_thumbnail( $id, $prod['image'], $prod['title'] );
    }

    // Update collections with their product IDs
    interloft_link_products_to_collections();
}

/** After products are created, set _collection_produits on each collection post */
function interloft_link_products_to_collections(): void {
    $col_posts = get_posts( [ 'post_type' => 'collection', 'posts_per_page' => -1, 'post_status' => 'publish' ] );
    foreach ( $col_posts as $col ) {
        $prods = get_posts( [
            'post_type'      => 'produit',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'meta_query'     => [ [
                'key'     => '_produit_collections',
                'value'   => $col->post_name,
                'compare' => 'LIKE',
            ] ],
        ] );
        if ( ! empty( $prods ) ) {
            $ids = implode( ',', array_column( $prods, 'ID' ) );
            update_post_meta( $col->ID, '_collection_produits', $ids );
        }
    }
}

/* ═══════════════════════════════════════════════════════════════════════════
   5. COLLABORATIONS (CPT: collaborateur)
═══════════════════════════════════════════════════════════════════════════ */

function interloft_setup_collaborations(): void {
    $collabs = [
        [
            'slug'       => 'yasmine-bennani',
            'title'      => 'Yasmine Bennani',
            'excerpt'    => 'Architecte primée basée à Casablanca, reconnue pour son approche alliant architecture contemporaine et influences marocaines.',
            'content'    => '<p>Yasmine Bennani est une architecte primée basée à Casablanca, reconnue pour son approche qui marie harmonieusement l\'architecture contemporaine aux influences traditionnelles marocaines. Son travail se distingue par une attention particulière aux matériaux naturels et à la lumière.</p>',
            'profession' => 'Architecte',
            'city'       => 'Casablanca',
            'story'      => '<p>Notre collaboration avec Yasmine a débuté en 2019 lors de la conception d\'une villa privée à Anfa. Depuis, nous avons travaillé ensemble sur plus de quinze projets résidentiels et commerciaux, développant une compréhension mutuelle profonde de nos philosophies respectives. Chaque projet est une conversation entre l\'architecture et le mobilier, où chaque pièce trouve sa place naturelle dans l\'espace.</p>',
            'hero_image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1600&q=80',
            'image'      => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=800&q=80',
            'feat_name'  => 'Villa Anfa',
            'feat_desc'  => 'Ce projet emblématique représente l\'essence de notre collaboration. Chaque meuble a été conçu en dialogue avec l\'architecture, créant des espaces où le mobilier semble avoir toujours existé. Les lignes épurées du salon s\'harmonisent parfaitement avec les volumes généreux de la villa.',
            'feat_image' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=1600&q=80',
            'projects'   => '[{"proj_name":"Villa Anfa","proj_location":"Casablanca","proj_desc":"Résidence privée de 800m² intégrant mobilier sur mesure et architecture organique.","proj_image":"https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=800&q=80"},{"proj_name":"Riad Contemporain","proj_location":"Marrakech","proj_desc":"Rénovation complète d\'un riad traditionnel avec une vision moderne.","proj_image":"https://images.unsplash.com/photo-1600585154526-990dced4db0d?w=800&q=80"},{"proj_name":"Appartement Gauthier","proj_location":"Casablanca","proj_desc":"Penthouse minimaliste avec vue panoramique sur l\'océan.","proj_image":"https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=800&q=80"}]',
        ],
        [
            'slug'       => 'karim-alami',
            'title'      => 'Karim Alami',
            'excerpt'    => 'Designer d\'intérieur à la sensibilité unique, fusionnant l\'artisanat local avec une esthétique internationale.',
            'content'    => '<p>Karim Alami apporte une sensibilité unique au design d\'intérieur marocain, fusionnant l\'artisanat local avec une esthétique internationale. Son portfolio inclut des résidences privées, des hôtels boutique et des espaces commerciaux à travers le Maroc.</p>',
            'profession' => "Designer d'Intérieur",
            'city'       => 'Marrakech',
            'story'      => '<p>Karim est venu vers nous avec une vision claire : créer des intérieurs qui racontent une histoire. Notre première collaboration remonte à 2020 pour un riad-boutique à la médina de Marrakech. Depuis, nous avons développé ensemble une gamme de mobilier exclusif qui célèbre l\'artisanat marocain tout en répondant aux exigences du confort contemporain.</p>',
            'hero_image' => 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=1600&q=80',
            'image'      => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=800&q=80',
            'feat_name'  => 'Riad Jardin Secret',
            'feat_desc'  => 'Ce projet a été une exploration des possibilités entre tradition et modernité. Nous avons créé des pièces uniques qui s\'intègrent naturellement dans l\'architecture centenaire du riad tout en offrant le confort attendu par une clientèle internationale.',
            'feat_image' => 'https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?w=1600&q=80',
            'projects'   => '[{"proj_name":"Riad Jardin Secret","proj_location":"Marrakech","proj_desc":"Boutique-hôtel de 12 suites dans la médina historique.","proj_image":"https://images.unsplash.com/photo-1600573472592-401b489a3cdc?w=800&q=80"},{"proj_name":"Villa Palmeraie","proj_location":"Marrakech","proj_desc":"Résidence de luxe de 1200m² avec jardins paysagers.","proj_image":"https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?w=800&q=80"}]',
        ],
        [
            'slug'       => 'leila-chraibi',
            'title'      => 'Leila Chraibi',
            'excerpt'    => 'Architecte dont la pratique est sensible au contexte, profondément ancrée dans le patrimoine tangérois.',
            'content'    => '<p>Leila Chraibi pratique une architecture sensible au contexte, profondément ancrée dans le patrimoine tangérois. Ses projets témoignent d\'un respect pour l\'histoire tout en embrassant pleinement la contemporanéité.</p>',
            'profession' => 'Architecte',
            'city'       => 'Tanger',
            'story'      => '<p>Notre relation avec Leila s\'est construite autour d\'un projet de réhabilitation d\'une maison de maître dans la kasbah de Tanger. Ce défi complexe a nécessité une approche sur mesure, développant ensemble des solutions uniques qui respectent l\'authenticité du lieu tout en l\'adaptant à un mode de vie moderne.</p>',
            'hero_image' => 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=1600&q=80',
            'image'      => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=800&q=80',
            'feat_name'  => 'Maison Kasbah',
            'feat_desc'  => 'Ce projet illustre parfaitement notre philosophie : le mobilier doit s\'effacer pour mettre en valeur l\'architecture. Nous avons créé des pièces intemporelles qui dialoguent avec les murs centenaires, les sols en zellige d\'origine et les plafonds en bois sculpté.',
            'feat_image' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=1600&q=80',
            'projects'   => '[{"proj_name":"Maison Kasbah","proj_location":"Tanger","proj_desc":"Réhabilitation d\'une demeure historique du XVIIIe siècle.","proj_image":"https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800&q=80"},{"proj_name":"Villa Cap Spartel","proj_location":"Tanger","proj_desc":"Villa contemporaine face au détroit de Gibraltar.","proj_image":"https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=800&q=80"}]',
        ],
        [
            'slug'       => 'mehdi-tahiri',
            'title'      => 'Mehdi Tahiri',
            'excerpt'    => 'Designer d\'intérieur reconnu pour son approche minimaliste et son sens aigu des proportions.',
            'content'    => '<p>Mehdi Tahiri est reconnu pour son approche minimaliste et son sens aigu des proportions. Formé à Milan, il apporte une perspective internationale à ses projets tout en restant fidèle à l\'essence du design marocain.</p>',
            'profession' => "Designer d'Intérieur",
            'city'       => 'Casablanca',
            'story'      => '<p>Mehdi nous a approchés avec une commande inhabituelle : créer une collection capsule inspirée des lignes de l\'architecture Art Déco casablancaise. Cette collaboration a donné naissance à notre ligne "Boulevard", aujourd\'hui l\'une de nos plus demandées.</p>',
            'hero_image' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=1600&q=80',
            'image'      => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=800&q=80',
            'feat_name'  => 'Appartement Art Déco',
            'feat_desc'  => 'Ce projet a été une plongée dans l\'histoire architecturale de Casablanca. Chaque meuble de la collection Boulevard fait écho aux motifs géométriques et aux courbes élégantes de l\'Art Déco, créant un ensemble cohérent qui honore le patrimoine du bâtiment.',
            'feat_image' => 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=1600&q=80',
            'projects'   => '[{"proj_name":"Appartement Art Déco","proj_location":"Casablanca","proj_desc":"Rénovation d\'un appartement des années 1930.","proj_image":"https://images.unsplash.com/photo-1600573472592-401b489a3cdc?w=800&q=80"},{"proj_name":"Loft Industriel","proj_location":"Casablanca","proj_desc":"Conversion d\'un ancien entrepôt en résidence de luxe.","proj_image":"https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?w=800&q=80"}]',
        ],
    ];

    foreach ( $collabs as $collab ) {
        $id = interloft_upsert_post( 'collaborateur', $collab['slug'], [
            'post_title'   => $collab['title'],
            'post_content' => $collab['content'],
            'post_excerpt' => $collab['excerpt'],
        ] );

        if ( ! $id || is_wp_error( $id ) ) continue;

        update_post_meta( $id, '_collab_profession',             $collab['profession'] );
        update_post_meta( $id, '_collab_city',                   $collab['city'] );
        update_post_meta( $id, '_collab_story',                  $collab['story'] );
        update_post_meta( $id, '_collab_hero_image',             $collab['hero_image'] );
        update_post_meta( $id, '_collab_featured_project_name',  $collab['feat_name'] );
        update_post_meta( $id, '_collab_featured_project_desc',  $collab['feat_desc'] );
        update_post_meta( $id, '_collab_featured_project_image', $collab['feat_image'] );
        update_post_meta( $id, '_collab_projects',               $collab['projects'] );

        interloft_maybe_set_thumbnail( $id, $collab['image'], $collab['title'] );
    }
}

/* ═══════════════════════════════════════════════════════════════════════════
   6. SHOWROOMS
═══════════════════════════════════════════════════════════════════════════ */

function interloft_setup_showrooms(): void {
    $showrooms = [
        [
            'title'   => 'Casablanca',
            'country' => 'Maroc',
            'address' => 'Quartier des Affaires, Casablanca',
            'hours'   => 'Lun – Sam, 10h – 19h',
            'phone'   => '+212 660-252070',
            'email'   => 'contact@interloft.ma',
            'image'   => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1200&q=80',
        ],
        [
            'title'   => 'Marrakech',
            'country' => 'Maroc',
            'address' => 'Guéliz, Marrakech',
            'hours'   => 'Lun – Sam, 10h – 19h',
            'phone'   => '+212 660-252070',
            'email'   => 'contact@interloft.ma',
            'image'   => 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=1200&q=80',
        ],
    ];

    foreach ( $showrooms as $sr ) {
        $slug = sanitize_title( $sr['title'] );
        $id   = interloft_upsert_post( 'showroom', $slug, [ 'post_title' => $sr['title'] ] );
        if ( ! $id || is_wp_error( $id ) ) continue;
        update_post_meta( $id, '_showroom_country', $sr['country'] );
        update_post_meta( $id, '_showroom_address', $sr['address'] );
        update_post_meta( $id, '_showroom_hours',   $sr['hours'] );
        update_post_meta( $id, '_showroom_phone',   $sr['phone'] );
        update_post_meta( $id, '_showroom_email',   $sr['email'] );
        interloft_maybe_set_thumbnail( $id, $sr['image'], $sr['title'] );
    }
}

/* ═══════════════════════════════════════════════════════════════════════════
   7. GLOBAL OPTIONS
═══════════════════════════════════════════════════════════════════════════ */

function interloft_setup_global_options(): void {
    $defaults = [
        'interloft_global_phone'       => '+212 660-252070',
        'interloft_global_email'       => 'contact@interloft.ma',
        'interloft_global_whatsapp'    => '212660252070',
        'interloft_global_instagram'   => 'https://instagram.com/interloft',
        'interloft_global_footer_text' => 'INTERloft',
        'interloft_global_address_1'   => 'Quartier des Affaires, Casablanca',
        'interloft_global_address_2'   => 'Guéliz, Marrakech',
        'interloft_global_ambiance'    => 'ivoire',
    ];
    foreach ( $defaults as $key => $val ) {
        if ( get_option( $key ) === false ) {
            add_option( $key, $val );
        }
    }

    // Permalink structure: /%postname%/
    if ( get_option( 'permalink_structure' ) !== '/%postname%/' ) {
        update_option( 'permalink_structure', '/%postname%/' );
    }
}

/* ═══════════════════════════════════════════════════════════════════════════
   8. NAVIGATION MENUS
═══════════════════════════════════════════════════════════════════════════ */

function interloft_setup_menus(): void {
    $menu_name = 'Menu Principal';
    $menu_id   = wp_get_nav_menu_object( $menu_name );

    if ( ! $menu_id ) {
        $menu_id = wp_create_nav_menu( $menu_name );
    } else {
        $menu_id = $menu_id->term_id;
    }

    // Only populate if empty
    $items = wp_get_nav_menu_items( $menu_id );
    if ( ! empty( $items ) ) return;

    $links = [
        [ 'title' => 'Introduction',   'url' => home_url( '/introduction' ) ],
        [ 'title' => 'Produits',       'url' => home_url( '/produits' ) ],
        [ 'title' => 'Collections',    'url' => home_url( '/collections' ) ],
        [ 'title' => 'Collaborations', 'url' => home_url( '/collaborations' ) ],
        [ 'title' => 'Contact',        'url' => home_url( '/contact' ) ],
    ];

    foreach ( $links as $i => $link ) {
        wp_update_nav_menu_item( $menu_id, 0, [
            'menu-item-title'  => $link['title'],
            'menu-item-url'    => $link['url'],
            'menu-item-status' => 'publish',
            'menu-item-type'   => 'custom',
            'menu-item-position' => $i + 1,
        ] );
    }

    // Assign to theme location
    $locations = get_theme_mod( 'nav_menu_locations', [] );
    $locations['primary'] = $menu_id;
    set_theme_mod( 'nav_menu_locations', $locations );
}

/* ═══════════════════════════════════════════════════════════════════════════
   9. THUMBNAIL SIDELOAD HELPER
   Downloads external URL and sets as post thumbnail (once per post).
═══════════════════════════════════════════════════════════════════════════ */

function interloft_maybe_set_thumbnail( int $post_id, string $url, string $title ): void {
    // Skip if thumbnail already set
    if ( has_post_thumbnail( $post_id ) ) return;
    if ( empty( $url ) ) return;

    // Require media sideload functions
    if ( ! function_exists( 'media_sideload_image' ) ) {
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';
    }

    $attachment_id = media_sideload_image( $url, $post_id, sanitize_text_field( $title ), 'id' );
    if ( $attachment_id && ! is_wp_error( $attachment_id ) ) {
        set_post_thumbnail( $post_id, $attachment_id );
    }
}
