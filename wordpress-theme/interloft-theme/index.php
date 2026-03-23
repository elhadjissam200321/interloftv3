<?php
/**
 * INTERloft — Fallback Index Template
 */
get_header();
?>

<div class="il-page bg-background il-section il-section--padded">
    <div class="il-container il-container--narrow">
        <?php if ( have_posts() ) : ?>
            <?php while ( have_posts() ) : the_post(); ?>
                <article class="il-post">
                    <h1><?php the_title(); ?></h1>
                    <div class="il-post__content"><?php the_content(); ?></div>
                </article>
            <?php endwhile; ?>
        <?php else : ?>
            <div class="il-empty">
                <h1>Page introuvable</h1>
                <p><a href="<?php echo esc_url( home_url() ); ?>">Retour à l'accueil</a></p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>
