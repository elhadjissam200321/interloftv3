<?php
/**
 * Template Name: Page Légale
 * Template Post Type: page
 *
 * INTERloft — Legal pages: Conditions, Confidentialité, Cookies
 */
get_header();

$subtitle    = get_post_meta( get_the_ID(), '_page_subtitle', true )    ?: '';
$description = get_post_meta( get_the_ID(), '_page_description', true ) ?: '';
?>

<div class="il-page bg-background">

    <!-- Page Header -->
    <div class="il-page-header">
        <?php if ( $subtitle ) : ?>
            <p class="label-text"><?php echo esc_html( $subtitle ); ?></p>
        <?php endif; ?>
        <h1 class="il-page-header__title"><?php the_title(); ?></h1>
    </div>

    <!-- Content -->
    <section class="il-section il-section--padded">
        <div class="il-container il-container--narrow">
            <?php if ( $description ) : ?>
                <p class="il-legal__intro"><?php echo esc_html( $description ); ?></p>
            <?php endif; ?>
            <div class="il-legal__content">
                <?php
                if ( have_posts() ) {
                    while ( have_posts() ) {
                        the_post();
                        the_content();
                    }
                }
                ?>
            </div>
        </div>
    </section>

</div>

<?php get_footer(); ?>
