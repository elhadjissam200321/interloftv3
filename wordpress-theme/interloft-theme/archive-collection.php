<?php
/**
 * INTERloft — Archive: Collections
 */
get_header();
$collections = interloft_get_collections();
?>

<div class="il-page bg-background">

    <div class="il-page-header">
        <p class="label-text">Notre univers</p>
        <h1 class="il-page-header__title">Collections</h1>
    </div>

    <section class="il-section il-section--padded">
        <div class="il-container">
            <div class="il-collections-grid">
                <?php foreach ( $collections as $col ) : ?>
                    <a href="<?php echo esc_url( $col['href'] ); ?>" class="il-collection-card group">
                        <div class="il-collection-card__image-wrap">
                            <?php if ( $col['image'] ) : ?>
                                <img src="<?php echo esc_url( $col['image'] ); ?>" alt="<?php echo esc_attr( $col['label'] ); ?>" class="il-collection-card__image" loading="lazy">
                            <?php else : ?>
                                <div class="il-collection-card__placeholder"></div>
                            <?php endif; ?>
                        </div>
                        <div class="il-collection-card__info">
                            <h2 class="il-collection-card__title"><?php echo esc_html( $col['label'] ); ?></h2>
                            <p class="il-collection-card__desc"><?php echo esc_html( $col['description'] ); ?></p>
                            <span class="il-collection-card__cta">Découvrir <span class="il-collection-card__cta-line"></span></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

</div>

<?php get_footer(); ?>
