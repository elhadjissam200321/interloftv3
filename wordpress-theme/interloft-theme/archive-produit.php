<?php
/**
 * INTERloft — Archive: All Products (Category Listing)
 */
get_header();
$categories = interloft_get_categories();
?>

<div class="il-page bg-background">

    <!-- Page Header -->
    <div class="il-page-header">
        <p class="label-text">Notre catalogue</p>
        <h1 class="il-page-header__title">Produits</h1>
    </div>

    <!-- Categories Grid -->
    <section class="il-section il-section--padded">
        <div class="il-container">
            <div class="il-products-cats-grid">
                <?php foreach ( $categories as $cat ) : ?>
                    <a href="<?php echo esc_url( $cat['href'] ); ?>" class="il-cat-card group" aria-label="<?php echo esc_attr( $cat['label'] ); ?>">
                        <div class="il-cat-card__image-wrap">
                            <img
                                src="<?php echo esc_url( $cat['image'] ); ?>"
                                alt="<?php echo esc_attr( $cat['label'] ); ?>"
                                class="il-cat-card__image"
                                loading="lazy"
                            >
                        </div>
                        <div class="il-cat-card__info">
                            <h2 class="il-cat-card__title"><?php echo esc_html( $cat['label'] ); ?></h2>
                            <?php if ( $cat['count'] > 0 ) : ?>
                                <p class="il-cat-card__count"><?php echo esc_html( $cat['count'] ); ?> pièces</p>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

</div>

<?php get_footer(); ?>
