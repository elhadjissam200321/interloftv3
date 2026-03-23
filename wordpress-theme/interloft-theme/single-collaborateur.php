<?php
/**
 * INTERloft — Single Collaborateur
 * Uses native get_post_meta() — no ACF required.
 */
get_header();

if ( ! have_posts() ) { wp_redirect( home_url() ); exit; }
the_post();

global $post;
$collab   = interloft_format_collaborateur( $post );
$globals  = interloft_get_globals();
$others   = interloft_get_collaborators( -1, $post->post_name );

// Products linked to this collaborator
$products = [];
if ( ! empty( $collab['prod_ids'] ) ) {
    $pq = new WP_Query( [
        'post_type'      => 'produit',
        'post__in'       => $collab['prod_ids'],
        'posts_per_page' => 6,
        'post_status'    => 'publish',
        'orderby'        => 'post__in',
    ] );
    foreach ( $pq->posts as $p ) $products[] = interloft_format_product( $p );
}
?>

<div class="il-page bg-background">

    <!-- Hero -->
    <section class="il-collab-hero">
        <?php if ( $collab['hero_image'] ) : ?>
            <div class="il-collab-hero__image-wrap">
                <img src="<?php echo esc_url( $collab['hero_image'] ); ?>" alt="<?php echo esc_attr( $collab['name'] ); ?>" class="il-collab-hero__image" loading="eager">
                <div class="il-collab-hero__overlay"></div>
            </div>
        <?php endif; ?>
        <div class="il-collab-hero__content">
            <div class="il-container">
                <p class="label-text" style="margin-bottom:1rem;color:inherit;opacity:.7">Collaboration</p>
                <h1 class="display-text il-collab-hero__name"><?php echo esc_html( $collab['name'] ); ?></h1>
                <?php if ( $collab['profession'] || $collab['city'] ) : ?>
                    <p class="il-collab-hero__meta">
                        <?php echo esc_html( $collab['profession'] ); ?>
                        <?php if ( $collab['profession'] && $collab['city'] ) echo ' — '; ?>
                        <?php echo esc_html( $collab['city'] ); ?>
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Collaboration Story -->
    <?php if ( $collab['story'] ) : ?>
    <section class="il-section il-section--padded">
        <div class="il-container il-container--narrow">
            <p class="label-text" style="margin-bottom:1.5rem">Notre Collaboration</p>
            <div class="il-prose"><?php echo wp_kses_post( $collab['story'] ); ?></div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Featured Project -->
    <?php if ( $collab['featured_project_name'] ) : ?>
    <section class="il-section il-section--muted">
        <div class="il-container">
            <div class="il-featured-project">
                <?php if ( $collab['featured_project_image'] ) : ?>
                    <div class="il-featured-project__image-wrap">
                        <img src="<?php echo esc_url( $collab['featured_project_image'] ); ?>" alt="<?php echo esc_attr( $collab['featured_project_name'] ); ?>" class="il-featured-project__image" loading="lazy">
                    </div>
                <?php endif; ?>
                <div class="il-featured-project__info">
                    <p class="label-text" style="margin-bottom:1rem">Projet Phare</p>
                    <h2 class="il-featured-project__title"><?php echo esc_html( $collab['featured_project_name'] ); ?></h2>
                    <?php if ( $collab['featured_project_desc'] ) : ?>
                        <p class="il-featured-project__desc"><?php echo esc_html( $collab['featured_project_desc'] ); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Other Projects (JSON repeater) -->
    <?php if ( ! empty( $collab['projects'] ) ) : ?>
    <section class="il-section il-section--padded">
        <div class="il-container">
            <p class="label-text" style="margin-bottom:2rem">Autres Projets</p>
            <div class="il-projects-grid">
                <?php foreach ( $collab['projects'] as $proj ) : ?>
                    <article class="il-project-card">
                        <?php if ( ! empty( $proj['proj_image'] ) ) : ?>
                            <div class="il-project-card__image-wrap">
                                <img src="<?php echo esc_url( $proj['proj_image'] ); ?>" alt="<?php echo esc_attr( $proj['proj_name'] ?? '' ); ?>" class="il-project-card__image" loading="lazy">
                            </div>
                        <?php endif; ?>
                        <div class="il-project-card__info" style="padding:1.25rem 0">
                            <p class="label-text"><?php echo esc_html( $proj['proj_location'] ?? '' ); ?></p>
                            <h3 class="il-project-card__title"><?php echo esc_html( $proj['proj_name'] ?? '' ); ?></h3>
                            <?php if ( ! empty( $proj['proj_desc'] ) ) : ?>
                                <p class="il-project-card__desc"><?php echo esc_html( $proj['proj_desc'] ); ?></p>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Linked Products -->
    <?php if ( ! empty( $products ) ) : ?>
    <section class="il-section il-section--padded">
        <div class="il-container">
            <p class="label-text" style="margin-bottom:2rem">Produits de la Collaboration</p>
            <div class="il-products-grid">
                <?php foreach ( $products as $product ) : ?>
                    <a href="<?php echo esc_url( $product['href'] ); ?>" class="il-product-card group block">
                        <div class="il-product-card__image-wrap">
                            <img src="<?php echo esc_url( $product['image'] ); ?>" alt="<?php echo esc_attr( $product['name'] ); ?>" class="il-product-card__image" loading="lazy">
                        </div>
                        <div class="il-product-card__info">
                            <p class="label-text"><?php echo esc_html( str_replace('-',' ', $product['category']) ); ?></p>
                            <h3 class="il-product-card__title"><?php echo esc_html( $product['name'] ); ?></h3>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Other Collaborators -->
    <?php if ( ! empty( $others ) ) : ?>
    <section class="il-section il-section--muted" style="padding:4rem 0">
        <div class="il-container">
            <h2 style="font-family:var(--font-serif);font-size:1.75rem;font-weight:300;text-align:center;margin-bottom:2.5rem">Autres Collaborations</h2>
            <div class="il-collabs-grid">
                <?php foreach ( array_slice($others,0,3) as $other ) : ?>
                    <a href="<?php echo esc_url( $other['href'] ); ?>" class="il-collab-card group block">
                        <div class="il-collab-card__image-wrap">
                            <img src="<?php echo esc_url( $other['image'] ); ?>" alt="<?php echo esc_attr( $other['name'] ); ?>" class="il-collab-card__image" loading="lazy">
                        </div>
                        <div class="il-collab-card__info" style="padding:1rem 0">
                            <p class="label-text"><?php echo esc_html( $other['profession'] ?? '' ); ?></p>
                            <h3><?php echo esc_html( $other['name'] ); ?></h3>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

</div>

<?php get_footer(); ?>
