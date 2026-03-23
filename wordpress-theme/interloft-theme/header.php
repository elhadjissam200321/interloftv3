<!DOCTYPE html>
<?php $il_ambiance = interloft_option("global_ambiance", "ivoire"); ?>
<html <?php language_attributes(); ?> data-ambiance="<?php echo esc_attr($il_ambiance); ?>">
<head>
<meta charset="<?php bloginfo('charset'); ?>">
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
$globals     = interloft_get_globals();
$categories  = interloft_get_categories();
$collections = interloft_get_collections();
$is_home     = is_front_page();

/* Logo path */
$logo_id  = get_theme_mod('custom_logo');
$logo_src = $logo_id
    ? wp_get_attachment_image_url($logo_id, 'full')
    : INTERLOFT_URI . '/assets/images/logo.svg';
$logo_src_w = INTERLOFT_URI . '/assets/images/logo-white.svg';
?>

<?php if ( ! $is_home ) : ?>
<!-- ─── Navbar ──────────────────────────────────────────────────────── -->
<header id="il-navbar"
        class="il-navbar fixed top-0 left-0 right-0 z-50"
        role="banner"
        style="background-color:var(--color-navbar);border-bottom:1px solid rgba(226,218,208,.6);backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);">

    <div style="display:flex;align-items:center;justify-content:space-between;padding:0 3rem;height:64px;max-width:100%;">

        <!-- Logo -->
        <a href="<?php echo esc_url(home_url('/')); ?>"
           aria-label="INTERloft — Accueil"
           style="position:relative;display:inline-flex;align-items:center;width:134px;height:48px;flex-shrink:0;">
            <img src="<?php echo esc_url($logo_src); ?>"
                 alt="INTERloft"
                 style="height:48px;width:134px;object-fit:contain;">
        </a>

        <!-- Desktop Nav -->
        <nav class="il-navbar__nav" aria-label="Navigation principale"
             style="display:none;align-items:center;gap:2.5rem;">

            <a href="<?php echo esc_url(home_url('/introduction')); ?>"
               class="nav-link"
               style="font-family:var(--font-sans);font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:rgba(26,22,20,.7);text-decoration:none;transition:color .2s;">Introduction</a>

            <!-- Produits Dropdown -->
            <div class="il-dropdown" data-dropdown="products" style="position:relative;">
                <button class="nav-link il-dropdown__trigger"
                        aria-expanded="false" aria-haspopup="true"
                        style="font-family:var(--font-sans);font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:rgba(26,22,20,.7);background:none;border:none;cursor:pointer;display:flex;align-items:center;gap:4px;padding:0;transition:color .2s;">
                    Produits
                    <svg width="10" height="10" viewBox="0 0 10 10" class="il-dropdown__chevron" fill="none">
                        <path d="M2 3.5L5 6.5L8 3.5" stroke="currentColor" stroke-width="1.5"/>
                    </svg>
                </button>
                <div class="il-dropdown__panel" role="menu"
                     style="position:absolute;top:calc(100% + 16px);left:-16px;min-width:180px;background:var(--color-navbar);border:1px solid var(--border);padding:8px 0;z-index:100;">
                    <?php foreach ($categories as $cat) : ?>
                        <a href="<?php echo esc_url($cat['href']); ?>"
                           class="il-dropdown__item" role="menuitem"
                           style="display:block;padding:8px 20px;font-family:var(--font-sans);font-size:10px;letter-spacing:.08em;text-transform:uppercase;color:var(--foreground);text-decoration:none;transition:background .15s;">
                            <?php echo esc_html($cat['label']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Collections Dropdown -->
            <div class="il-dropdown" data-dropdown="collections" style="position:relative;">
                <button class="nav-link il-dropdown__trigger"
                        aria-expanded="false" aria-haspopup="true"
                        style="font-family:var(--font-sans);font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:rgba(26,22,20,.7);background:none;border:none;cursor:pointer;display:flex;align-items:center;gap:4px;padding:0;transition:color .2s;">
                    Collections
                    <svg width="10" height="10" viewBox="0 0 10 10" class="il-dropdown__chevron" fill="none">
                        <path d="M2 3.5L5 6.5L8 3.5" stroke="currentColor" stroke-width="1.5"/>
                    </svg>
                </button>
                <div class="il-dropdown__panel" role="menu"
                     style="position:absolute;top:calc(100% + 16px);left:-16px;min-width:200px;background:var(--color-navbar);border:1px solid var(--border);padding:8px 0;z-index:100;">
                    <?php foreach ($collections as $col) : ?>
                        <a href="<?php echo esc_url($col['href']); ?>"
                           class="il-dropdown__item" role="menuitem"
                           style="display:block;padding:8px 20px;font-family:var(--font-sans);font-size:10px;letter-spacing:.08em;text-transform:uppercase;color:var(--foreground);text-decoration:none;transition:background .15s;">
                            <?php echo esc_html($col['label']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <a href="<?php echo esc_url(home_url('/collaborations')); ?>"
               class="nav-link"
               style="font-family:var(--font-sans);font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:rgba(26,22,20,.7);text-decoration:none;transition:color .2s;">Collaborations</a>

            <a href="<?php echo esc_url(home_url('/contact')); ?>"
               class="nav-link"
               style="font-family:var(--font-sans);font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:rgba(26,22,20,.7);text-decoration:none;transition:color .2s;">Contact</a>

            <!-- Icons -->
            <div style="display:flex;align-items:center;gap:1rem;margin-left:1rem;">
                <button class="il-search-trigger"
                        id="searchTrigger"
                        aria-label="Rechercher"
                        style="background:none;border:none;cursor:pointer;color:rgba(26,22,20,.7);padding:0;display:flex;align-items:center;transition:color .2s;">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="6.5" cy="6.5" r="5"/><path d="M11 11L14.5 14.5"/>
                    </svg>
                </button>
                <a href="<?php echo esc_url(home_url('/mon-compte')); ?>"
                   aria-label="Mon compte"
                   style="color:rgba(26,22,20,.7);text-decoration:none;display:flex;align-items:center;transition:color .2s;">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="8" cy="5" r="3"/><path d="M2 14c0-3.314 2.686-6 6-6s6 2.686 6 6"/>
                    </svg>
                </a>
            </div>
        </nav>

        <!-- Mobile Controls -->
        <div class="il-navbar__mobile-controls"
             style="display:flex;align-items:center;gap:.75rem;">
            <button class="il-search-trigger"
                    id="searchTriggerMobile"
                    aria-label="Rechercher"
                    style="background:none;border:none;cursor:pointer;color:rgba(26,22,20,.7);padding:0;display:flex;align-items:center;">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                    <circle cx="6.5" cy="6.5" r="5"/><path d="M11 11L14.5 14.5"/>
                </svg>
            </button>
            <button class="il-hamburger" id="menuToggle"
                    aria-label="Ouvrir le menu" aria-expanded="false"
                    style="background:none;border:none;cursor:pointer;padding:4px;display:flex;flex-direction:column;gap:6px;">
                <span style="display:block;width:24px;height:1px;background:currentColor;transition:all .3s;"></span>
                <span style="display:block;width:24px;height:1px;background:currentColor;transition:all .3s;"></span>
                <span style="display:block;width:24px;height:1px;background:currentColor;transition:all .3s;"></span>
            </button>
        </div>
    </div>
</header>
<?php endif; ?>

<!-- ─── Mobile Menu Overlay ──────────────────────────────────────────── -->
<div id="il-mobile-menu" class="il-mobile-menu"
     aria-hidden="true" role="dialog" aria-label="Menu de navigation"
     style="position:fixed;inset:0;z-index:40;display:flex;flex-direction:column;background-color:var(--color-mobile-menu);">

    <!-- Top bar: logo left, close right -->
    <div style="display:flex;align-items:center;justify-content:space-between;padding:0 1.5rem;height:64px;flex-shrink:0;">
        <a href="<?php echo esc_url(home_url('/')); ?>" style="display:inline-flex;align-items:center;width:134px;height:48px;">
            <img src="<?php echo esc_url($logo_src); ?>" alt="INTERloft" style="height:48px;width:134px;object-fit:contain;">
        </a>
        <button id="menuClose" aria-label="Fermer le menu"
                style="background:none;border:none;cursor:pointer;color:var(--foreground);padding:4px;opacity:.7;transition:opacity .2s;">
            <svg width="22" height="22" viewBox="0 0 22 22" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M2 2L20 20M20 2L2 20"/>
            </svg>
        </button>
    </div>

    <!-- Nav links centered -->
    <div style="flex:1;display:flex;flex-direction:column;justify-content:center;align-items:center;overflow-y:auto;padding:2rem 0;">
        <nav style="display:flex;flex-direction:column;align-items:center;gap:2rem;">

            <a href="<?php echo esc_url(home_url('/introduction')); ?>"
               class="il-mobile-menu__link"
               style="font-family:var(--font-serif);font-size:1.875rem;font-weight:300;letter-spacing:.15em;text-transform:uppercase;color:var(--foreground);text-decoration:none;transition:opacity .2s;">Introduction</a>

            <!-- Produits accordion -->
            <div class="il-mobile-menu__group" style="width:100%;text-align:center;">
                <button class="il-mobile-menu__toggle"
                        aria-expanded="false"
                        style="font-family:var(--font-serif);font-size:1.875rem;font-weight:300;letter-spacing:.15em;text-transform:uppercase;color:var(--foreground);background:none;border:none;cursor:pointer;transition:opacity .2s;width:100%;">
                    Produits
                </button>
                <div class="il-mobile-menu__sub"
                     style="max-height:0;overflow:hidden;transition:max-height .35s ease;display:flex;flex-direction:column;align-items:center;gap:.75rem;padding-top:.5rem;">
                    <?php foreach ($categories as $cat) : ?>
                        <a href="<?php echo esc_url($cat['href']); ?>"
                           style="font-family:var(--font-sans);font-size:11px;letter-spacing:.15em;text-transform:uppercase;color:rgba(26,22,20,.6);text-decoration:none;transition:color .2s;">
                            <?php echo esc_html($cat['label']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Collections accordion -->
            <div class="il-mobile-menu__group" style="width:100%;text-align:center;">
                <button class="il-mobile-menu__toggle"
                        aria-expanded="false"
                        style="font-family:var(--font-serif);font-size:1.875rem;font-weight:300;letter-spacing:.15em;text-transform:uppercase;color:var(--foreground);background:none;border:none;cursor:pointer;transition:opacity .2s;width:100%;">
                    Collections
                </button>
                <div class="il-mobile-menu__sub"
                     style="max-height:0;overflow:hidden;transition:max-height .35s ease;display:flex;flex-direction:column;align-items:center;gap:.75rem;padding-top:.5rem;">
                    <?php foreach ($collections as $col) : ?>
                        <a href="<?php echo esc_url($col['href']); ?>"
                           style="font-family:var(--font-sans);font-size:11px;letter-spacing:.15em;text-transform:uppercase;color:rgba(26,22,20,.6);text-decoration:none;transition:color .2s;">
                            <?php echo esc_html($col['label']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <a href="<?php echo esc_url(home_url('/collaborations')); ?>"
               class="il-mobile-menu__link"
               style="font-family:var(--font-serif);font-size:1.875rem;font-weight:300;letter-spacing:.15em;text-transform:uppercase;color:var(--foreground);text-decoration:none;transition:opacity .2s;">Collaborations</a>

            <a href="<?php echo esc_url(home_url('/contact')); ?>"
               class="il-mobile-menu__link"
               style="font-family:var(--font-serif);font-size:1.875rem;font-weight:300;letter-spacing:.15em;text-transform:uppercase;color:var(--foreground);text-decoration:none;transition:opacity .2s;">Contact</a>
        </nav>
    </div>

    <!-- Bottom icons -->
    <div style="flex-shrink:0;display:flex;align-items:center;justify-content:center;gap:2rem;padding-bottom:2.5rem;">
        <a href="https://wa.me/<?php echo esc_attr($globals['whatsapp']); ?>"
           target="_blank" rel="noopener noreferrer"
           aria-label="WhatsApp"
           style="color:var(--foreground);transition:opacity .2s;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
        </a>
        <a href="<?php echo esc_url(home_url('/mon-compte')); ?>"
           aria-label="Mon compte"
           style="color:var(--foreground);transition:opacity .2s;">
            <svg width="20" height="20" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                <circle cx="8" cy="5" r="3"/><path d="M2 14c0-3.314 2.686-6 6-6s6 2.686 6 6"/>
            </svg>
        </a>
    </div>
</div>

<!-- ─── Search Modal ─────────────────────────────────────────────────── -->
<div id="il-search-modal" class="il-search-modal"
     aria-hidden="true" role="dialog" aria-label="Recherche"
     style="position:fixed;inset:0;z-index:60;background:var(--background);display:flex;align-items:flex-start;justify-content:center;">
    <div style="width:100%;max-width:680px;padding:4rem 2rem 2rem;position:relative;">
        <!-- Close -->
        <button id="il-search-close" aria-label="Fermer la recherche"
                style="position:absolute;top:1.5rem;right:2rem;background:none;border:none;cursor:pointer;color:var(--foreground);opacity:.6;transition:opacity .2s;">
            <svg width="22" height="22" viewBox="0 0 22 22" fill="none" stroke="currentColor" stroke-width="1">
                <path d="M2 2L20 20M20 2L2 20"/>
            </svg>
        </button>
        <!-- Input -->
        <div style="margin-bottom:2rem;">
            <p style="font-family:var(--font-sans);font-size:9px;letter-spacing:.3em;text-transform:uppercase;color:rgba(26,22,20,.35);margin-bottom:.75rem;">Recherche</p>
            <div style="position:relative;">
                <input type="search"
                       id="il-search-input"
                       placeholder="Canapé, fauteuil, collection..."
                       autocomplete="off" spellcheck="false"
                       style="width:100%;font-family:var(--font-serif);font-size:clamp(1.25rem,3vw,1.75rem);font-weight:300;background:none;border:none;border-bottom:1px solid var(--border);padding:.5rem 2.5rem .5rem 0;color:var(--foreground);outline:none;letter-spacing:.02em;">
                <svg style="position:absolute;right:0;top:50%;transform:translateY(-50%);opacity:.4;"
                     width="18" height="18" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                    <circle cx="6.5" cy="6.5" r="5"/><path d="M11 11L14.5 14.5"/>
                </svg>
            </div>
        </div>
        <!-- Results -->
        <div id="il-search-results" aria-live="polite" style="min-height:60px;"></div>
        <!-- Popular cats -->
        <div id="il-search-cats">
            <p style="font-family:var(--font-sans);font-size:9px;letter-spacing:.3em;text-transform:uppercase;color:rgba(26,22,20,.35);margin-bottom:1rem;">Catégories populaires</p>
            <div style="display:flex;flex-wrap:wrap;gap:.5rem;">
                <?php foreach ($categories as $cat) : ?>
                    <a href="<?php echo esc_url($cat['href']); ?>"
                       class="il-search-modal__cat-pill">
                        <?php echo esc_html($cat['label']); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- ─── WhatsApp Floating Button ─────────────────────────────────────── -->
<a href="https://wa.me/<?php echo esc_attr($globals['whatsapp']); ?>"
   target="_blank" rel="noopener noreferrer"
   class="il-whatsapp-btn"
   aria-label="Contacter sur WhatsApp">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
    </svg>
</a>



<main id="il-main" class="il-main">
