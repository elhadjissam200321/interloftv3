<?php
/**
 * INTERloft — Default Page Template
 */
get_header();

$subtitle    = get_post_meta( get_the_ID(), '_page_subtitle', true )    ?: '';
$description = get_post_meta( get_the_ID(), '_page_description', true ) ?: '';
?>

<div class="il-page bg-background">

    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

        <div class="il-page-header">
            <?php if ( $subtitle ) : ?>
                <p class="label-text"><?php echo esc_html( $subtitle ); ?></p>
            <?php endif; ?>
            <h1 class="il-page-header__title"><?php the_title(); ?></h1>
        </div>

        <section class="il-section il-section--padded">
            <div class="il-container il-container--narrow">
                <?php if ( $description ) : ?>
                    <p style="margin-bottom:2rem;color:var(--muted-foreground)"><?php echo esc_html( $description ); ?></p>
                <?php endif; ?>
                <div class="il-page-content">
                    <?php the_content(); ?>
                </div>
            </div>
        </section>

    <?php endwhile; endif; ?>

</div>

<?php get_footer(); ?>
