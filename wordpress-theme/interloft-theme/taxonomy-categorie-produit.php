<?php
/**
 * INTERloft — Taxonomy: Catégorie Produit (Product Category Listing)
 * URL: /produits/{category-slug}/
 */
get_header();

$term      = get_queried_object();
$cat_slug  = $term->slug;
$cat_name  = $term->name;
$paged     = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
$per_page  = 12;

$result    = interloft_get_products_by_category( $cat_slug, $paged, $per_page );
$products  = $result['products'];
$total     = $result['total'];
$max_pages = $result['max_pages'];
?>

<div class="il-page bg-background">

    <!-- Page Header -->
    <div class="il-page-header">
        <a href="<?php echo esc_url( get_post_type_archive_link( 'produit' ) ); ?>" class="il-page-header__back label-text">
            ← Tous les produits
        </a>
        <p class="label-text" style="margin-top:1rem">Catégorie</p>
        <h1 class="il-page-header__title"><?php echo esc_html( $cat_name ); ?></h1>
        <?php if ( $total > 0 ) : ?>
            <p class="label-text" style="margin-top:0.5rem"><?php echo esc_html( $total ); ?> pièce<?php echo $total > 1 ? 's' : ''; ?></p>
        <?php endif; ?>
    </div>

    <!-- Products Grid -->
    <section class="il-section il-section--padded">
        <div class="il-container">
            <?php if ( ! empty( $products ) ) : ?>
                <div class="il-products-grid">
                    <?php foreach ( $products as $product ) : ?>
                        <article class="il-product-card group">
                            <a href="<?php echo esc_url( $product['href'] ); ?>" class="il-product-card__image-link" tabindex="-1" aria-hidden="true">
                                <div class="il-product-card__image-wrap">
                                    <img
                                        src="<?php echo esc_url( $product['image'] ); ?>"
                                        alt="<?php echo esc_attr( $product['name'] ); ?>"
                                        class="il-product-card__image"
                                        loading="lazy"
                                    >
                                    <!-- Favorite Button -->
                                    <button
                                        class="il-favorite-btn"
                                        data-product-id="<?php echo esc_attr( $product['id'] ); ?>"
                                        aria-label="Ajouter aux favoris"
                                        title="Favoris"
                                    >
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                        </svg>
                                    </button>
                                </div>
                            </a>
                            <div class="il-product-card__info">
                                <p class="label-text"><?php echo esc_html( str_replace( '-', ' ', $product['category'] ) ); ?></p>
                                <h2 class="il-product-card__title">
                                    <a href="<?php echo esc_url( $product['href'] ); ?>"><?php echo esc_html( $product['name'] ); ?></a>
                                </h2>
                                <?php if ( $product['description'] ) : ?>
                                    <p class="il-product-card__desc"><?php echo esc_html( interloft_truncate( $product['description'], 80 ) ); ?></p>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ( $max_pages > 1 ) : ?>
                    <div class="il-pagination">
                        <?php if ( $paged > 1 ) : ?>
                            <a href="<?php echo esc_url( get_term_link( $term ) . 'page/' . ( $paged - 1 ) . '/' ); ?>" class="il-pagination__btn" aria-label="Page précédente">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M10 3L5 8L10 13"/></svg>
                            </a>
                        <?php endif; ?>

                        <?php for ( $i = 1; $i <= $max_pages; $i++ ) : ?>
                            <a
                                href="<?php echo esc_url( $i > 1 ? get_term_link( $term ) . 'page/' . $i . '/' : get_term_link( $term ) ); ?>"
                                class="il-pagination__num <?php echo $i === $paged ? 'is-active' : ''; ?>"
                            >
                                <?php echo esc_html( $i ); ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ( $paged < $max_pages ) : ?>
                            <a href="<?php echo esc_url( get_term_link( $term ) . 'page/' . ( $paged + 1 ) . '/' ); ?>" class="il-pagination__btn" aria-label="Page suivante">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 3L11 8L6 13"/></svg>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            <?php else : ?>
                <div class="il-empty">
                    <p class="il-empty__text">Aucun produit dans cette catégorie pour le moment.</p>
                    <a href="<?php echo esc_url( get_post_type_archive_link( 'produit' ) ); ?>" class="il-btn il-btn--primary" style="margin-top:2rem">
                        Voir tous les produits
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>

</div>

<?php get_footer(); ?>
