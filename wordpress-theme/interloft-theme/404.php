<?php
/**
 * INTERloft — 404 Page
 */
get_header();
?>

<div class="il-page bg-background il-section il-section--padded" style="min-height:70vh;display:flex;align-items:center;justify-content:center;text-align:center">
    <div>
        <p class="label-text" style="margin-bottom:1rem">Erreur 404</p>
        <h1 style="font-family:var(--font-serif);font-size:clamp(3rem,8vw,7rem);font-weight:300;line-height:0.9;margin-bottom:2rem">Page<br>introuvable</h1>
        <p style="color:var(--muted-foreground);margin-bottom:3rem;font-size:0.875rem">La page que vous recherchez n'existe pas ou a été déplacée.</p>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="il-btn il-btn--primary">Retour à l'accueil</a>
    </div>
</div>

<?php get_footer(); ?>
