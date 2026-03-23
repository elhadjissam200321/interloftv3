<?php
/**
 * INTERloft — Single Collection
 */
get_header();

if ( ! have_posts() ) { wp_redirect( home_url() ); exit; }
the_post();

global $post;
$title       = get_the_title();
$description = get_post_meta( $post->ID, '_page_description', true ) ?: get_the_excerpt();
$subtitle    = get_post_meta( $post->ID, '_collection_subtitle', true ) ?: 'COLLECTION';
$prod_ids_raw = get_post_meta( $post->ID, '_collection_produits', true ) ?: '';
$prod_ids    = $prod_ids_raw ? array_filter(array_map('intval', explode(',', $prod_ids_raw))) : [];

// Products in this collection
$products = [];
if ( ! empty( $prod_ids ) ) {
    $pq = new WP_Query( [
        'post_type'      => 'produit',
        'post__in'       => $prod_ids,
        'posts_per_page' => 20,
        'post_status'    => 'publish',
        'orderby'        => 'post__in',
    ] );
    foreach ( $pq->posts as $p ) {
        $products[] = interloft_format_product( $p );
    }
} else {
    // Fallback: latest products
    $pq = new WP_Query( [ 'post_type' => 'produit', 'posts_per_page' => 4, 'post_status' => 'publish' ] );
    foreach ( $pq->posts as $p ) {
        $products[] = interloft_format_product( $p );
    }
}

// Other collections
$other_collections = interloft_get_collections( -1, $post->post_name );
?>

<div class="il-page bg-background">

    <!-- Hero -->
    <section class="il-section il-section--padded">
        <div class="il-container">
            <div class="il-collection-hero">
                <p class="label-text" style="margin-bottom:1.5rem"><?php echo esc_html( $subtitle ); ?></p>
                <h1 class="display-text il-collection-hero__title"><?php echo esc_html( $title ); ?></h1>
                <?php if ( $description ) : ?>
                    <p class="il-collection-hero__desc"><?php echo esc_html( $description ); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Products Grid -->
    <section class="il-section il-section--padded" style="padding-top:0">
        <div class="il-container">
            <?php if ( ! empty( $products ) ) : ?>
                <div class="il-products-grid il-products-grid--2">
                    <?php foreach ( $products as $product ) : ?>
                        <a href="<?php echo esc_url( $product['href'] ); ?>" class="il-product-card il-product-card--large group block">
                            <div class="il-product-card__image-wrap">
                                <img src="<?php echo esc_url( $product['image'] ); ?>" alt="<?php echo esc_attr( $product['name'] ); ?>" class="il-product-card__image" loading="lazy">
                            </div>
                            <div class="il-product-card__info" style="margin-top:1.5rem">
                                <p class="label-text"><?php echo esc_html( str_replace( '-', ' ', $product['category'] ) ); ?></p>
                                <h3 class="il-product-card__title"><?php echo esc_html( $product['name'] ); ?></h3>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <div class="il-empty">
                    <p class="il-empty__text">Aucun produit dans cette collection pour le moment.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Other Collections -->
    <?php if ( ! empty( $other_collections ) ) : ?>
        <section class="il-section il-section--muted" style="padding:4rem 0">
            <div class="il-container">
                <h2 style="font-family:var(--font-serif);font-size:1.75rem;font-weight:300;text-align:center;margin-bottom:2.5rem">Autres Collections</h2>
                <div class="il-other-collections">
                    <?php foreach ( $other_collections as $oc ) : ?>
                        <a href="<?php echo esc_url( $oc['href'] ); ?>" class="il-other-collections__link nav-link">
                            <?php echo esc_html( $oc['label'] ); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

</div>

<?php get_footer(); ?>
