<?php
/**
 * INTERloft — Single Collaborateur
 */
get_header();

if ( ! have_posts() ) { wp_redirect( home_url() ); exit; }
the_post();

global $post;
$name       = get_the_title();
$profession = get_field( 'collab_profession' ) ?: '';
$city       = get_field( 'collab_city' )       ?: '';
$story      = get_field( 'collab_story' )      ?: get_the_content();
$hero_img   = get_field( 'collab_hero_image' ) ?: get_the_post_thumbnail_url( $post->ID, 'interloft-hero' );
$portrait   = get_the_post_thumbnail_url( $post->ID, 'interloft-card' ) ?: INTERLOFT_URI . '/assets/images/placeholder.jpg';

$feat_name  = get_field( 'collab_featured_project_name' ) ?: '';
$feat_desc  = get_field( 'collab_featured_project_desc' ) ?: '';
$feat_img   = get_field( 'collab_featured_project_image' ) ?: '';

$projects   = get_field( 'collab_projects' ) ?: [];

// Related products
$prod_ids   = get_field( 'collab_produits' ) ?: [];
$prod_posts = [];
if ( ! empty( $prod_ids ) ) {
    $prod_query = new WP_Query( [
        'post_type'      => 'produit',
        'post__in'       => array_slice( $prod_ids, 0, 3 ),
        'posts_per_page' => 3,
        'post_status'    => 'publish',
    ] );
    foreach ( $prod_query->posts as $p ) {
        $prod_posts[] = interloft_format_product( $p );
    }
}

// Other collaborators
$other_collabs = interloft_get_collaborators( 3, $post->post_name );

// Expertise tags
$expertise_terms = get_the_terms( $post->ID, 'expertise' );
$expertise = ! empty( $expertise_terms ) && ! is_wp_error( $expertise_terms )
    ? array_map( fn($t) => $t->name, $expertise_terms )
    : [];
?>

<div class="il-page bg-background">

    <!-- ── Section 1: Hero ── -->
    <?php if ( $hero_img ) : ?>
        <div class="il-collab-hero" style="background-image:url('<?php echo esc_url( $hero_img ); ?>')">
            <div class="il-collab-hero__overlay"></div>
            <div class="il-collab-hero__content">
                <p class="il-collab-hero__profession"><?php echo esc_html( $profession ); ?></p>
                <h1 class="il-collab-hero__name"><?php echo esc_html( $name ); ?></h1>
                <p class="il-collab-hero__city"><?php echo esc_html( $city ); ?></p>
            </div>
        </div>
    <?php else : ?>
        <div class="il-page-header">
            <p class="label-text"><?php echo esc_html( $profession ); ?></p>
            <h1 class="il-page-header__title"><?php echo esc_html( $name ); ?></h1>
            <p class="label-text" style="margin-top:0.5rem"><?php echo esc_html( $city ); ?>, Maroc</p>
        </div>
    <?php endif; ?>

    <!-- ── Section 2: Profile + Bio ── -->
    <section class="il-section il-section--padded">
        <div class="il-container">
            <div class="il-collab-profile">
                <div class="il-collab-profile__portrait">
                    <img src="<?php echo esc_url( $portrait ); ?>" alt="<?php echo esc_attr( $name ); ?>" loading="lazy">
                </div>
                <div class="il-collab-profile__bio">
                    <p class="label-text" style="margin-bottom:1rem">Profil</p>
                    <div class="il-collab-profile__text">
                        <?php echo wp_kses_post( wpautop( $post->post_excerpt ?: get_the_content() ) ); ?>
                    </div>
                    <?php if ( ! empty( $expertise ) ) : ?>
                        <div style="margin-top:2rem">
                            <p class="label-text" style="margin-bottom:0.75rem">Matériaux de prédilection</p>
                            <div class="il-collab-profile__tags">
                                <?php foreach ( $expertise as $exp ) : ?>
                                    <span class="il-tag"><?php echo esc_html( $exp ); ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ── Section 3: Collaboration Story ── -->
    <?php if ( $story ) : ?>
        <section class="il-section il-section--muted">
            <div class="il-container il-container--narrow">
                <p class="label-text" style="margin-bottom:1.5rem">Notre collaboration</p>
                <div class="il-collab-story">
                    <?php echo wp_kses_post( wpautop( $story ) ); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- ── Section 4: Featured Project ── -->
    <?php if ( $feat_name ) : ?>
        <section class="il-section il-section--padded">
            <div class="il-container">
                <div class="il-featured-project">
                    <?php if ( $feat_img ) : ?>
                        <div class="il-featured-project__image">
                            <img src="<?php echo esc_url( $feat_img ); ?>" alt="<?php echo esc_attr( $feat_name ); ?>" loading="lazy">
                        </div>
                    <?php endif; ?>
                    <div class="il-featured-project__info">
                        <p class="label-text" style="margin-bottom:1rem">Projet Phare</p>
                        <h2 class="il-featured-project__title"><?php echo esc_html( $feat_name ); ?></h2>
                        <?php if ( $feat_desc ) : ?>
                            <p class="il-featured-project__desc"><?php echo esc_html( $feat_desc ); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- ── Section 5: Projects Grid ── -->
    <?php if ( ! empty( $projects ) ) : ?>
        <section class="il-section il-section--muted">
            <div class="il-container">
                <p class="label-text" style="margin-bottom:2rem">Projets</p>
                <div class="il-projects-grid">
                    <?php foreach ( $projects as $proj ) : ?>
                        <div class="il-project-card">
                            <?php if ( ! empty( $proj['proj_image'] ) ) : ?>
                                <div class="il-project-card__image">
                                    <img src="<?php echo esc_url( $proj['proj_image'] ); ?>" alt="<?php echo esc_attr( $proj['proj_name'] ); ?>" loading="lazy">
                                </div>
                            <?php endif; ?>
                            <div class="il-project-card__info">
                                <p class="label-text"><?php echo esc_html( $proj['proj_location'] ?? '' ); ?></p>
                                <h3 class="il-project-card__name"><?php echo esc_html( $proj['proj_name'] ?? '' ); ?></h3>
                                <?php if ( ! empty( $proj['proj_desc'] ) ) : ?>
                                    <p class="il-project-card__desc"><?php echo esc_html( $proj['proj_desc'] ); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- ── Section 6: Collaboration Products ── -->
    <?php if ( ! empty( $prod_posts ) ) : ?>
        <section class="il-section il-section--padded">
            <div class="il-container">
                <p class="label-text" style="margin-bottom:2rem">Pièces de la collaboration</p>
                <div class="il-products-grid il-products-grid--3">
                    <?php foreach ( $prod_posts as $product ) : ?>
                        <article class="il-product-card group">
                            <a href="<?php echo esc_url( $product['href'] ); ?>" class="il-product-card__image-link" tabindex="-1" aria-hidden="true">
                                <div class="il-product-card__image-wrap">
                                    <img src="<?php echo esc_url( $product['image'] ); ?>" alt="<?php echo esc_attr( $product['name'] ); ?>" class="il-product-card__image" loading="lazy">
                                </div>
                            </a>
                            <div class="il-product-card__info">
                                <p class="label-text"><?php echo esc_html( str_replace( '-', ' ', $product['category'] ) ); ?></p>
                                <h3 class="il-product-card__title">
                                    <a href="<?php echo esc_url( $product['href'] ); ?>"><?php echo esc_html( $product['name'] ); ?></a>
                                </h3>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- ── Section 7: Other Collaborators ── -->
    <?php if ( ! empty( $other_collabs ) ) : ?>
        <section class="il-section il-section--muted">
            <div class="il-container">
                <p class="label-text" style="margin-bottom:2rem">Autres collaborations</p>
                <div class="il-collab-grid il-collab-grid--3">
                    <?php foreach ( $other_collabs as $oc ) : ?>
                        <article class="il-collab-card group">
                            <a href="<?php echo esc_url( $oc['href'] ); ?>" class="il-collab-card__image-link" tabindex="-1">
                                <div class="il-collab-card__image-wrap">
                                    <img src="<?php echo esc_url( $oc['image'] ); ?>" alt="<?php echo esc_attr( $oc['name'] ); ?>" class="il-collab-card__image" loading="lazy">
                                </div>
                            </a>
                            <div class="il-collab-card__info">
                                <p class="label-text"><?php echo esc_html( $oc['profession'] ); ?></p>
                                <h3 class="il-collab-card__name"><?php echo esc_html( $oc['name'] ); ?></h3>
                                <a href="<?php echo esc_url( $oc['href'] ); ?>" class="il-collab-card__cta">Voir la collaboration<span class="il-collab-card__cta-line"></span></a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Back CTA -->
    <div class="il-section il-section--center il-section--padded">
        <a href="<?php echo esc_url( get_post_type_archive_link( 'collaborateur' ) ); ?>" class="il-btn il-btn--primary">
            ← Toutes les collaborations
        </a>
    </div>

</div>

<?php get_footer(); ?>
