<?php
/**
 * INTERloft — Theme Options (Native WordPress Settings API)
 * Zero plugin dependencies — no ACF required.
 * Accessible at: WordPress Admin → Paramètres → INTERloft
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ═══════════════════════════════════════════════════════════════════════════
   SETTINGS PAGE REGISTRATION
═══════════════════════════════════════════════════════════════════════════ */

add_action( 'admin_menu', function() {
    add_options_page(
        __( 'Paramètres INTERloft', 'interloft' ),
        __( 'INTERloft', 'interloft' ),
        'manage_options',
        'interloft-settings',
        'interloft_settings_page'
    );
} );

add_action( 'admin_init', function() {
    // ── Contact ──────────────────────────────────────────────────────────────
    register_setting( 'interloft_settings', 'interloft_global_phone',       [ 'sanitize_callback' => 'sanitize_text_field', 'default' => '+212 660-252070' ] );
    register_setting( 'interloft_settings', 'interloft_global_email',       [ 'sanitize_callback' => 'sanitize_email',       'default' => 'contact@interloft.ma' ] );
    register_setting( 'interloft_settings', 'interloft_global_whatsapp',    [ 'sanitize_callback' => 'sanitize_text_field', 'default' => '212660252070' ] );
    register_setting( 'interloft_settings', 'interloft_global_instagram',   [ 'sanitize_callback' => 'esc_url_raw',          'default' => 'https://instagram.com/interloft' ] );
    register_setting( 'interloft_settings', 'interloft_global_footer_text', [ 'sanitize_callback' => 'sanitize_text_field', 'default' => 'Interloft' ] );
    register_setting( 'interloft_settings', 'interloft_global_address_1',   [ 'sanitize_callback' => 'sanitize_text_field', 'default' => 'Quartier des Affaires, Casablanca' ] );
    register_setting( 'interloft_settings', 'interloft_global_address_2',   [ 'sanitize_callback' => 'sanitize_text_field', 'default' => 'Guéliz, Marrakech' ] );

    // ── Ambiance ─────────────────────────────────────────────────────────────
    register_setting( 'interloft_settings', 'interloft_global_ambiance', [
        'sanitize_callback' => function( $v ) {
            return in_array( $v, [ 'ivoire', 'creme', 'lin', 'greige' ], true ) ? $v : 'ivoire';
        },
        'default' => 'ivoire',
    ] );

    // ── Hero Slides ───────────────────────────────────────────────────────────
    register_setting( 'interloft_settings', 'interloft_hero_slides', [ 'sanitize_callback' => 'sanitize_text_field', 'default' => '' ] );

    // ── Sections ─────────────────────────────────────────────────────────────
    add_settings_section( 'il_ambiance_section', '🎨 Ambiance — Thème de couleur', function() {
        echo '<p>Choisissez le thème de couleur affiché sur tout le site. Ce réglage remplace l\'ancien sélecteur côté front-end.</p>';
    }, 'interloft-settings' );

    add_settings_section( 'il_contact_section', '📞 Contact & Réseaux', '__return_false', 'interloft-settings' );
    add_settings_section( 'il_site_section',    '🏠 Site & Footer',     '__return_false', 'interloft-settings' );
    add_settings_section( 'il_hero_section',    '🖼️ Héro — Diapositives', function() {
        echo '<p>IDs des images médias, séparés par des virgules. Trouvez l\'ID d\'une image dans <a href="' . esc_url(admin_url('upload.php')) . '" target="_blank">Médiathèque</a> (URL: ?item=<strong>ID</strong>).</p>';
    }, 'interloft-settings' );

    // ── Ambiance field ────────────────────────────────────────────────────────
    add_settings_field( 'il_ambiance', 'Ambiance active', function() {
        $current = get_option( 'interloft_global_ambiance', 'ivoire' );
        $options = [
            'ivoire' => [ 'label' => 'Ivoire', 'desc' => 'Blanc chaud',       'from' => '#F8F5F0', 'to' => '#EDE7DC' ],
            'creme'  => [ 'label' => 'Crème',  'desc' => 'Douceur sablée',    'from' => '#F2EDE4', 'to' => '#DDD3C5' ],
            'lin'    => [ 'label' => 'Lin',     'desc' => 'Naturel tendre',    'from' => '#E8E0D5', 'to' => '#D4C8B8' ],
            'greige' => [ 'label' => 'Greige',  'desc' => 'Chaleur profonde',  'from' => '#D9CFBF', 'to' => '#C5B9A5' ],
        ];
        echo '<div style="display:flex;gap:12px;flex-wrap:wrap">';
        foreach ( $options as $id => $opt ) {
            $checked = $current === $id ? 'checked' : '';
            echo '<label style="display:flex;align-items:center;gap:10px;padding:10px 14px;border:2px solid ' . ( $current === $id ? '#1A1614' : '#e0dbd3' ) . ';border-radius:8px;cursor:pointer;background:#fff">';
            echo '<input type="radio" name="interloft_global_ambiance" value="' . esc_attr($id) . '" ' . $checked . ' style="margin:0" />';
            echo '<span style="width:32px;height:24px;border-radius:4px;border:1px solid rgba(0,0,0,.1);background:linear-gradient(135deg,' . esc_attr($opt['from']) . ',' . esc_attr($opt['to']) . ');display:inline-block;flex-shrink:0"></span>';
            echo '<span><strong>' . esc_html($opt['label']) . '</strong><br><small style="color:#888">' . esc_html($opt['desc']) . '</small></span>';
            echo '</label>';
        }
        echo '</div>';
    }, 'interloft-settings', 'il_ambiance_section', [ 'label_for' => '' ] );

    // ── Contact fields ────────────────────────────────────────────────────────
    add_settings_field( 'il_phone',     'Téléphone',               fn() => interloft_settings_text_field( 'interloft_global_phone',       '+212 660-252070' ),  'interloft-settings', 'il_contact_section' );
    add_settings_field( 'il_email',     'Email',                   fn() => interloft_settings_text_field( 'interloft_global_email',       'contact@interloft.ma' ), 'interloft-settings', 'il_contact_section' );
    add_settings_field( 'il_whatsapp',  'WhatsApp (sans +)',        fn() => interloft_settings_text_field( 'interloft_global_whatsapp',    '212660252070' ),     'interloft-settings', 'il_contact_section' );
    add_settings_field( 'il_instagram', 'Instagram URL',            fn() => interloft_settings_text_field( 'interloft_global_instagram',   'https://instagram.com/interloft' ), 'interloft-settings', 'il_contact_section' );

    // ── Site fields ────────────────────────────────────────────────────────────
    add_settings_field( 'il_footer_text', 'Texte Footer / Copyright', fn() => interloft_settings_text_field( 'interloft_global_footer_text', 'INTERloft' ), 'interloft-settings', 'il_site_section' );
    add_settings_field( 'il_address_1',   'Adresse Showroom 1',       fn() => interloft_settings_text_field( 'interloft_global_address_1',   'Casablanca' ), 'interloft-settings', 'il_site_section' );
    add_settings_field( 'il_address_2',   'Adresse Showroom 2',       fn() => interloft_settings_text_field( 'interloft_global_address_2',   'Marrakech'  ), 'interloft-settings', 'il_site_section' );

    // ── Hero field ────────────────────────────────────────────────────────────
    add_settings_field( 'il_hero_slides', 'IDs des images héro', fn() => interloft_settings_text_field( 'interloft_hero_slides', '1,2,3,4,5' ), 'interloft-settings', 'il_hero_section' );
} );

function interloft_settings_text_field( string $option, string $placeholder = '' ): void {
    $val = esc_attr( get_option( $option, '' ) );
    echo '<input type="text" name="' . esc_attr($option) . '" value="' . $val . '" placeholder="' . esc_attr($placeholder) . '" style="min-width:320px" class="regular-text" />';
}

/* ── Settings Page HTML ────────────────────────────────────────────────────── */
function interloft_settings_page(): void {
    if ( ! current_user_can( 'manage_options' ) ) return;
    ?>
    <div class="wrap">
        <h1 style="font-family:Georgia,serif;font-weight:300;font-size:2rem;letter-spacing:.05em">
            INTERloft — Paramètres
        </h1>
        <p style="color:#666">Configurez les informations globales du site, l'ambiance de couleur et les diapositives héro.</p>
        <?php settings_errors(); ?>
        <form method="post" action="options.php" style="margin-top:1.5rem">
            <?php
            settings_fields( 'interloft_settings' );
            do_settings_sections( 'interloft-settings' );
            submit_button( 'Enregistrer les paramètres', 'primary', 'submit', true, [ 'style' => 'margin-top:1.5rem' ] );
            ?>
        </form>
        <hr style="margin-top:2rem">
        <p style="color:#888;font-size:12px">
            INTERloft Theme v<?php echo esc_html( INTERLOFT_VERSION ); ?> — 
            <a href="<?php echo esc_url( home_url('/') ); ?>" target="_blank">Voir le site</a>
        </p>
    </div>
    <?php
}

/* ═══════════════════════════════════════════════════════════════════════════
   HELPER: Get option with fallback
═══════════════════════════════════════════════════════════════════════════ */

function interloft_option( string $key, $fallback = '' ) {
    // Map old ACF key names → new WP option names
    $map = [
        'global_phone'       => 'interloft_global_phone',
        'global_email'       => 'interloft_global_email',
        'global_whatsapp'    => 'interloft_global_whatsapp',
        'global_instagram'   => 'interloft_global_instagram',
        'global_footer_text' => 'interloft_global_footer_text',
        'global_address_1'   => 'interloft_global_address_1',
        'global_address_2'   => 'interloft_global_address_2',
        'global_ambiance'    => 'interloft_global_ambiance',
    ];
    $option_name = $map[ $key ] ?? 'interloft_' . $key;
    $val = get_option( $option_name, '' );
    return $val !== '' ? $val : $fallback;
}

/* ═══════════════════════════════════════════════════════════════════════════
   HELPER: Get all global settings as array
═══════════════════════════════════════════════════════════════════════════ */

function interloft_get_globals(): array {
    return [
        'phone'       => interloft_option( 'global_phone',       '+212 660-252070' ),
        'email'       => interloft_option( 'global_email',       'contact@interloft.ma' ),
        'whatsapp'    => interloft_option( 'global_whatsapp',    '212660252070' ),
        'instagram'   => interloft_option( 'global_instagram',   'https://instagram.com/interloft' ),
        'footer_text' => interloft_option( 'global_footer_text', 'INTERloft' ),
        'address_1'   => interloft_option( 'global_address_1',   'Quartier des Affaires, Casablanca' ),
        'address_2'   => interloft_option( 'global_address_2',   'Guéliz, Marrakech' ),
        'ambiance'    => interloft_option( 'global_ambiance',    'ivoire' ),
    ];
}
