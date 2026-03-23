<?php
/**
 * INTERloft — Archive: Collaborateurs (Collaborations Page)
 */
get_header();
$collaborators = interloft_get_collaborators();
?>

<div class="il-page bg-background">

    <!-- Header -->
    <div class="il-page-header">
        <h1 class="il-page-header__title">Collaborations</h1>
    </div>

    <!-- Grid -->
    <section class="il-section il-section--padded">
        <div class="il-container">
            <?php if ( ! empty( $collaborators ) ) : ?>
                <div class="il-collab-grid">
                    <?php foreach ( $collaborators as $collab ) : ?>
                        <article class="il-collab-card group">
                            <!-- Portrait -->
                            <a href="<?php echo esc_url( $collab['href'] ); ?>" class="il-collab-card__image-link" tabindex="-1" aria-hidden="true">
                                <div class="il-collab-card__image-wrap">
                                    <img
                                        src="<?php echo esc_url( $collab['image'] ); ?>"
                                        alt="<?php echo esc_attr( $collab['name'] ); ?>"
                                        class="il-collab-card__image"
                                        loading="lazy"
                                    >
                                </div>
                            </a>
                            <!-- Info -->
                            <div class="il-collab-card__info">
                                <p class="label-text"><?php echo esc_html( $collab['profession'] ); ?></p>
                                <h2 class="il-collab-card__name">
                                    <?php echo esc_html( $collab['name'] ); ?>
                                </h2>
                                <?php if ( $collab['city'] ) : ?>
                                    <p class="il-collab-card__city"><?php echo esc_html( $collab['city'] ); ?>, Maroc</p>
                                <?php endif; ?>
                                <a href="<?php echo esc_url( $collab['href'] ); ?>" class="il-collab-card__cta">
                                    Voir la collaboration
                                    <span class="il-collab-card__cta-line"></span>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <div class="il-empty">
                    <p class="il-empty__text">Aucune collaboration pour le moment.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

</div>

<?php get_footer(); ?>
