<?php
/**
 * Template Name: Introduction
 * Template Post Type: page
 *
 * INTERloft — Page: Introduction / About
 */
get_header();

$subtitle    = get_post_meta( get_the_ID(), '_page_subtitle', true )    ?: 'FONDÉE 2015';
$description = get_post_meta( get_the_ID(), '_page_description', true ) ?: 'DIRECTRICE GÉNÉRALE ET CRÉATIVE : LEILA BOUTALEB';
$content     = get_post_meta( get_the_ID(), '_page_main_content', true );

// Default content paragraphs
$default_paras = [
    "INTERLOFT EST UNE MAISON DE DESIGN CONTEMPORAIN FONDÉE À CASABLANCA EN 2015. LEILA BOUTALEB, DIRECTRICE GÉNÉRALE ET CRÉATIVE, SÉLECTIONNE AVEC SOIN CHAQUE PIÈCE DE MOBILIER ET D'OBJETS PRÉSENTÉS PAR INTERLOFT. SA PERSPECTIVE CURATORIALE EN MATIÈRE DE DESIGN, DE MEUBLES, D'ÉCLAIRAGE ET D'OBJETS PEUT ÊTRE DÉCRITE COMME INTEMPORELLE, LUXUEUSE ET MINIMALISTE, BIEN QU'ELLE ÉCHAPPE À TOUTE CATÉGORISATION FACILE. LES CLIENTS DU MONDE ENTIER VIENNENT À INTERLOFT POUR TROUVER DES PIÈCES EXCLUSIVES ET UNIQUES, TOUTES PRODUITES SELON LEURS SPÉCIFICATIONS.",
    "INTERLOFT REPRÉSENTE UNE SÉLECTION DE DESIGNERS ET D'ARTISANS CONTEMPORAINS, DONT LES PIÈCES REFLÈTENT LA RICHESSE DU PATRIMOINE MAROCAIN COMBINÉE À UN LANGAGE DESIGN RÉSOLUMENT MODERNE. CHAQUE OBJET EST PENSÉ COMME UNE DÉCLARATION D'INTENTION, OÙ LA FORME ET LA FONCTION S'ENTRELACENT POUR CRÉER DES ESPACES QUI INSPIRENT LA CONTEMPLATION ET LE BIEN-ÊTRE.",
    "LA MARQUE SUIT UNE PHILOSOPHIE DE CRÉATION ARTISANALE OÙ CHAQUE DÉTAIL EST MÉTICULEUSEMENT CONSIDÉRÉ. LES MATÉRIAUX SÉLECTIONNÉS — LIN NATUREL, BOIS MASSIFS, MÉTAUX NOBLES — SONT TRAVAILLÉS AVEC UNE RIGUEUR SANS COMPROMIS. LE RÉSULTAT EST UNE COLLECTION DE MEUBLES ET D'OBJETS QUI INCARNENT LA TIMELESSNESS, CONJUGUANT TRADITION ARTISANALE ET MINIMALISME CONTEMPORAIN.",
    "INTERLOFT OFFRE UNE EXPÉRIENCE CURATORIALE PERSONNALISÉE À SES CLIENTS. PAR UN PROTOCOLE PRIVÉ ET SUR RENDEZ-VOUS, CHAQUE VISITEUR EST IMMERGÉ DANS L'UNIVERS ESTHÉTIQUE DE LA MAISON, DÉCOUVRANT DES PIÈCES QUI RÉSONNENT AVEC LEUR VISION PERSONNELLE DE L'HABITAT MODERNE.",
];
?>

<div class="il-page bg-background">

    <section class="il-section il-section--padded il-section--large">
        <div class="il-container il-container--narrow">

            <!-- Header -->
            <div class="il-intro-header">
                <p class="label-text"><?php echo esc_html( $subtitle ); ?></p>
                <p class="label-text" style="margin-top:0.5rem"><?php echo esc_html( $description ); ?></p>
            </div>

            <!-- Body text -->
            <div class="il-intro-content">
                <?php if ( $content ) : ?>
                    <?php echo wp_kses_post( $content ); ?>
                <?php else : ?>
                    <?php foreach ( $default_paras as $para ) : ?>
                        <p><?php echo esc_html( $para ); ?></p>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

        </div>
    </section>

</div>

<?php get_footer(); ?>
