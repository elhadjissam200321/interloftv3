<!DOCTYPE html>
<html <?php language_attributes(); ?> data-ambiance="ivoire">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="profile" href="https://gmpg.org/xfn/11">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Preloader -->
<div id="il-preloader" aria-hidden="true">
    <div class="il-preloader__inner"></div>
</div>

<?php
$globals = interloft_get_globals();
$categories = interloft_get_categories();
$collections = interloft_get_collections();
$is_home = is_front_page();
?>

<?php if ( ! $is_home ) : ?>
<!-- ── Standard Navbar ── -->
<header id="il-navbar" class="il-navbar" role="banner">
    <div class="il-navbar__inner">
        <!-- Logo -->
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="il-navbar__logo" aria-label="INTERloft — Accueil">
            <?php
            $logo_id = get_theme_mod( 'custom_logo' );
            if ( $logo_id ) {
                echo wp_get_attachment_image( $logo_id, 'full', false, [ 'class' => 'il-navbar__logo-img' ] );
            } else {
                echo '<img src="' . esc_url( INTERLOFT_URI ) . '/assets/images/logo.png" alt="INTERloft" class="il-navbar__logo-img">';
            }
            ?>
        </a>

        <!-- Desktop Nav -->
        <nav class="il-navbar__nav" aria-label="Navigation principale">
            <a href="<?php echo esc_url( home_url( '/introduction' ) ); ?>" class="nav-link">Introduction</a>

            <!-- Produits Dropdown -->
            <div class="il-dropdown" data-dropdown="products">
                <button class="nav-link il-dropdown__trigger" aria-expanded="false" aria-haspopup="true">
                    Produits <svg width="10" height="10" viewBox="0 0 10 10" class="il-dropdown__chevron"><path d="M2 3.5L5 6.5L8 3.5" stroke="currentColor" stroke-width="1.5" fill="none"/></svg>
                </button>
                <div class="il-dropdown__panel" role="menu">
                    <?php foreach ( $categories as $cat ) : ?>
                        <a href="<?php echo esc_url( $cat['href'] ); ?>" class="il-dropdown__item" role="menuitem">
                            <?php echo esc_html( $cat['label'] ); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Collections Dropdown -->
            <div class="il-dropdown" data-dropdown="collections">
                <button class="nav-link il-dropdown__trigger" aria-expanded="false" aria-haspopup="true">
                    Collections <svg width="10" height="10" viewBox="0 0 10 10" class="il-dropdown__chevron"><path d="M2 3.5L5 6.5L8 3.5" stroke="currentColor" stroke-width="1.5" fill="none"/></svg>
                </button>
                <div class="il-dropdown__panel" role="menu">
                    <?php foreach ( $collections as $col ) : ?>
                        <a href="<?php echo esc_url( $col['href'] ); ?>" class="il-dropdown__item" role="menuitem">
                            <?php echo esc_html( $col['label'] ); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <a href="<?php echo esc_url( home_url( '/collaborations' ) ); ?>" class="nav-link">Collaborations</a>
            <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="nav-link">Contact</a>

            <div class="il-navbar__icons">
                <button class="il-search-trigger" aria-label="Rechercher" id="searchTrigger">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="6.5" cy="6.5" r="5"/><path d="M11 11L14.5 14.5"/></svg>
                </button>
                <a href="<?php echo esc_url( home_url( '/mon-compte' ) ); ?>" class="il-account-link" aria-label="Mon compte">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="8" cy="5" r="3"/><path d="M2 14c0-3.314 2.686-6 6-6s6 2.686 6 6"/></svg>
                </a>
            </div>
        </nav>

        <!-- Mobile Controls -->
        <div class="il-navbar__mobile-controls">
            <button class="il-search-trigger" aria-label="Rechercher" id="searchTriggerMobile">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="6.5" cy="6.5" r="5"/><path d="M11 11L14.5 14.5"/></svg>
            </button>
            <button class="il-hamburger" id="menuToggle" aria-label="Ouvrir le menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>
<?php endif; ?>

<!-- Mobile Menu Overlay -->
<div id="il-mobile-menu" class="il-mobile-menu" aria-hidden="true" role="dialog" aria-label="Menu de navigation">
    <button class="il-mobile-menu__close" id="menuClose" aria-label="Fermer le menu">
        <svg width="28" height="28" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="1"><path d="M4 4L24 24M24 4L4 24"/></svg>
    </button>
    <nav class="il-mobile-menu__nav" aria-label="Navigation mobile">
        <a href="<?php echo esc_url( home_url( '/introduction' ) ); ?>" class="il-mobile-menu__link">Introduction</a>

        <div class="il-mobile-menu__group">
            <button class="il-mobile-menu__link il-mobile-menu__toggle" aria-expanded="false">Produits</button>
            <div class="il-mobile-menu__sub">
                <?php foreach ( $categories as $cat ) : ?>
                    <a href="<?php echo esc_url( $cat['href'] ); ?>" class="il-mobile-menu__sub-link">
                        <?php echo esc_html( $cat['label'] ); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="il-mobile-menu__group">
            <button class="il-mobile-menu__link il-mobile-menu__toggle" aria-expanded="false">Collections</button>
            <div class="il-mobile-menu__sub">
                <?php foreach ( $collections as $col ) : ?>
                    <a href="<?php echo esc_url( $col['href'] ); ?>" class="il-mobile-menu__sub-link">
                        <?php echo esc_html( $col['label'] ); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <a href="<?php echo esc_url( home_url( '/collaborations' ) ); ?>" class="il-mobile-menu__link">Collaborations</a>
        <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="il-mobile-menu__link">Contact</a>
    </nav>
    <div class="il-mobile-menu__footer">
        <a href="https://wa.me/<?php echo esc_attr( $globals['whatsapp'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
        </a>
        <a href="<?php echo esc_url( home_url( '/mon-compte' ) ); ?>" aria-label="Mon compte">
            <svg width="20" height="20" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="8" cy="5" r="3"/><path d="M2 14c0-3.314 2.686-6 6-6s6 2.686 6 6"/></svg>
        </a>
    </div>
</div>

<!-- Search Modal -->
<div id="il-search-modal" class="il-search-modal" aria-hidden="true" role="dialog" aria-label="Recherche">
    <div class="il-search-modal__backdrop" id="searchBackdrop"></div>
    <div class="il-search-modal__inner">
        <button class="il-search-modal__close" id="searchClose" aria-label="Fermer la recherche">
            <svg width="22" height="22" viewBox="0 0 22 22" fill="none" stroke="currentColor" stroke-width="1"><path d="M2 2L20 20M20 2L2 20"/></svg>
        </button>
        <div class="il-search-modal__header">
            <label for="searchInput" class="label-text">Recherche</label>
            <div class="il-search-modal__input-wrap">
                <input type="search" id="searchInput" class="il-search-modal__input" placeholder="Canapé, fauteuil, collection..." autocomplete="off" spellcheck="false">
                <svg class="il-search-modal__icon" width="18" height="18" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="6.5" cy="6.5" r="5"/><path d="M11 11L14.5 14.5"/></svg>
            </div>
        </div>
        <div id="searchResults" class="il-search-modal__results" aria-live="polite"></div>
        <div id="searchPopular" class="il-search-modal__popular">
            <p class="label-text" style="margin-bottom:1rem">Catégories populaires</p>
            <div class="il-search-modal__cats">
                <?php foreach ( $categories as $cat ) : ?>
                    <a href="<?php echo esc_url( $cat['href'] ); ?>" class="il-search-modal__cat-pill">
                        <?php echo esc_html( $cat['label'] ); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- WhatsApp Button -->
<a href="https://wa.me/<?php echo esc_attr( $globals['whatsapp'] ); ?>" target="_blank" rel="noopener noreferrer" class="il-whatsapp-btn" aria-label="Contacter sur WhatsApp">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
</a>

<main id="il-main" class="il-main">
