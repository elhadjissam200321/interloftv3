<?php
/**
 * INTERloft — 404 Page
 * Pixel-perfect match to Next.js not-found page.
 */
get_header();
$globals = interloft_get_globals();
?>

<div class="il-page bg-background">

    <!-- 404 Content — full viewport centered -->
    <div style="min-height:calc(100vh - var(--nav-height));display:flex;flex-direction:column;align-items:center;justify-content:center;padding:2rem;text-align:center">

        <!-- Label -->
        <p class="label-text" style="margin-bottom:1.5rem;letter-spacing:.3em">Erreur 404</p>

        <!-- Large heading -->
        <h1 style="font-family:var(--font-serif);font-size:clamp(5rem,15vw,12rem);font-weight:300;line-height:0.85;letter-spacing:-.01em;margin-bottom:2.5rem;color:var(--foreground)">
            Page<br>introuvable
        </h1>

        <!-- Description -->
        <p style="font-family:var(--font-sans);font-size:.875rem;font-weight:300;color:var(--muted-foreground);max-width:28rem;line-height:1.75;margin-bottom:3rem">
            La page que vous recherchez n'existe pas ou a été déplacée.<br>
            Découvrez notre collection de mobilier contemporain.
        </p>

        <!-- CTA buttons -->
        <div style="display:flex;flex-wrap:wrap;gap:1rem;justify-content:center">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"
               class="il-btn il-btn--primary"
               style="display:inline-flex;align-items:center;gap:.5rem">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M9 2L4 7L9 12"/>
                </svg>
                Retour à l'accueil
            </a>
            <a href="<?php echo esc_url( home_url( '/produits' ) ); ?>"
               class="il-btn il-btn--secondary">
                Voir les produits
            </a>
        </div>

        <!-- Bottom nav hints -->
        <nav style="margin-top:5rem;display:flex;flex-wrap:wrap;gap:2rem;justify-content:center">
            <a href="<?php echo esc_url( home_url( '/introduction' ) ); ?>"
               class="nav-link" style="color:var(--muted-foreground);text-decoration:none;transition:color .2s">
                Introduction
            </a>
            <a href="<?php echo esc_url( home_url( '/collections' ) ); ?>"
               class="nav-link" style="color:var(--muted-foreground);text-decoration:none;transition:color .2s">
                Collections
            </a>
            <a href="<?php echo esc_url( home_url( '/collaborations' ) ); ?>"
               class="nav-link" style="color:var(--muted-foreground);text-decoration:none;transition:color .2s">
                Collaborations
            </a>
            <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>"
               class="nav-link" style="color:var(--muted-foreground);text-decoration:none;transition:color .2s">
                Contact
            </a>
        </nav>
    </div>

</div>

<?php get_footer(); ?>
