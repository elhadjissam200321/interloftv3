<?php
/**
 * INTERloft — Native WordPress Meta Boxes
 * Zero plugin dependencies — no ACF required.
 * Registers all custom fields using the built-in add_meta_box() API.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ═══════════════════════════════════════════════════════════════════════════
   REGISTER META BOXES
═══════════════════════════════════════════════════════════════════════════ */

add_action( 'add_meta_boxes', function() {

    // Produit
    add_meta_box( 'il_produit_details', 'Détails du Produit',
        'interloft_mb_produit', 'produit', 'normal', 'high' );

    // Collaborateur
    add_meta_box( 'il_collab_details', 'Détails du Collaborateur',
        'interloft_mb_collaborateur', 'collaborateur', 'normal', 'high' );
    add_meta_box( 'il_collab_projects', 'Projets (JSON)',
        'interloft_mb_collab_projects', 'collaborateur', 'normal', 'default' );

    // Collection
    add_meta_box( 'il_collection_details', 'Détails de la Collection',
        'interloft_mb_collection', 'collection', 'normal', 'high' );

    // Showroom
    add_meta_box( 'il_showroom_details', 'Détails du Showroom',
        'interloft_mb_showroom', 'showroom', 'normal', 'high' );

    // Pages
    add_meta_box( 'il_page_content', 'Contenu Supplémentaire',
        'interloft_mb_page', 'page', 'normal', 'default' );
} );

/* ═══════════════════════════════════════════════════════════════════════════
   SAVE META BOXES
═══════════════════════════════════════════════════════════════════════════ */

add_action( 'save_post', function( int $post_id ) {
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! isset( $_POST['il_meta_nonce'] ) ) return;
    if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['il_meta_nonce'] ) ), 'il_save_meta' ) ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    $fields = [
        // Produit
        '_produit_materiaux'   => 'textarea',
        '_produit_dimensions'  => 'text',
        '_produit_galerie'     => 'textarea',
        '_produit_collections' => 'text',
        // Collaborateur
        '_collab_profession'             => 'text',
        '_collab_city'                   => 'text',
        '_collab_hero_image'             => 'url',
        '_collab_story'                  => 'wp_kses_post',
        '_collab_featured_project_name'  => 'text',
        '_collab_featured_project_desc'  => 'textarea',
        '_collab_featured_project_image' => 'url',
        '_collab_produits'               => 'text',
        '_collab_projects'               => 'json',
        // Collection
        '_collection_subtitle' => 'text',
        '_collection_produits' => 'text',
        // Showroom
        '_showroom_country' => 'text',
        '_showroom_address' => 'text',
        '_showroom_hours'   => 'text',
        '_showroom_phone'   => 'text',
        '_showroom_email'   => 'email',
        // Page
        '_page_subtitle'     => 'text',
        '_page_description'  => 'textarea',
        '_page_main_content' => 'wp_kses_post',
    ];

    foreach ( $fields as $key => $type ) {
        if ( ! isset( $_POST[ $key ] ) ) continue;
        $raw = wp_unslash( $_POST[ $key ] );
        switch ( $type ) {
            case 'wp_kses_post':
                $val = wp_kses_post( $raw );
                break;
            case 'url':
                $val = esc_url_raw( $raw );
                break;
            case 'email':
                $val = sanitize_email( $raw );
                break;
            case 'textarea':
                $val = sanitize_textarea_field( $raw );
                break;
            case 'json':
                // Store as-is after basic sanitization (trusted admin input)
                $decoded = json_decode( $raw, true );
                $val = $decoded !== null ? wp_json_encode( $decoded ) : '';
                break;
            default:
                $val = sanitize_text_field( $raw );
        }
        update_post_meta( $post_id, $key, $val );
    }
} );

/* ═══════════════════════════════════════════════════════════════════════════
   RENDER CALLBACKS
═══════════════════════════════════════════════════════════════════════════ */

function interloft_mb_nonce(): void {
    wp_nonce_field( 'il_save_meta', 'il_meta_nonce' );
}

/** Shared field renderers */
function interloft_mb_text( string $key, string $label, string $placeholder = '', string $desc = '' ): void {
    global $post;
    $val = esc_attr( get_post_meta( $post->ID, $key, true ) ?: '' );
    echo "<p><label style='font-weight:600;display:block;margin-bottom:4px'>{$label}</label>";
    echo "<input type='text' name='{$key}' value='{$val}' placeholder='" . esc_attr( $placeholder ) . "' style='width:100%' />";
    if ( $desc ) echo "<span style='color:#888;font-size:12px'>{$desc}</span>";
    echo '</p>';
}

function interloft_mb_url( string $key, string $label, string $placeholder = '' ): void {
    global $post;
    $val = esc_attr( get_post_meta( $post->ID, $key, true ) ?: '' );
    echo "<p><label style='font-weight:600;display:block;margin-bottom:4px'>{$label}</label>";
    echo "<input type='url' name='{$key}' value='{$val}' placeholder='" . esc_attr( $placeholder ) . "' style='width:100%' />";
    echo '</p>';
}

function interloft_mb_textarea( string $key, string $label, string $placeholder = '', int $rows = 4 ): void {
    global $post;
    $val = esc_textarea( get_post_meta( $post->ID, $key, true ) ?: '' );
    echo "<p><label style='font-weight:600;display:block;margin-bottom:4px'>{$label}</label>";
    echo "<textarea name='{$key}' rows='{$rows}' placeholder='" . esc_attr( $placeholder ) . "' style='width:100%'>{$val}</textarea>";
    echo '</p>';
}

function interloft_mb_wysiwyg( string $key, string $label ): void {
    global $post;
    $val = get_post_meta( $post->ID, $key, true ) ?: '';
    echo "<p><label style='font-weight:600;display:block;margin-bottom:6px'>{$label}</label></p>";
    wp_editor( $val, str_replace( '_', '', $key ) . '_editor', [
        'textarea_name' => $key,
        'media_buttons' => false,
        'teeny'         => true,
        'textarea_rows' => 8,
    ] );
}

/* ── Produit ─────────────────────────────────────────────────────────────── */
function interloft_mb_produit( WP_Post $post ): void {
    interloft_mb_nonce();
    global $post;
    interloft_mb_textarea( '_produit_materiaux',   'Matériaux',           'Lin naturel' . "\n" . 'Structure en hêtre massif', 4 );
    interloft_mb_text(     '_produit_dimensions',  'Dimensions',          'L 220 × P 90 × H 75 cm' );
    interloft_mb_textarea( '_produit_galerie',     'Galerie — URLs',      "https://example.com/img1.jpg\nhttps://example.com/img2.jpg", 4 );
    echo '<p><label style="font-weight:600;display:block;margin-bottom:4px">Collections associées <small>(slugs séparés par virgule)</small></label>';
    $val = esc_attr( get_post_meta( $post->ID, '_produit_collections', true ) ?: '' );
    echo "<input type='text' name='_produit_collections' value='{$val}' placeholder='beldi,luxe' style='width:100%' /></p>";
    // Media uploader helper
    echo '<p style="color:#888;font-size:12px">Pour la galerie : copiez les URL des médias depuis la <a href="' . esc_url( admin_url('upload.php') ) . '" target="_blank">Médiathèque</a>.</p>';
}

/* ── Collaborateur ───────────────────────────────────────────────────────── */
function interloft_mb_collaborateur( WP_Post $post ): void {
    interloft_mb_nonce();
    interloft_mb_text( '_collab_profession', 'Profession',  'Architecte d\'intérieur' );
    interloft_mb_text( '_collab_city',       'Ville',       'Casablanca' );
    interloft_mb_url(  '_collab_hero_image', 'Image Héro (URL)', 'https://...' );
    interloft_mb_wysiwyg( '_collab_story',   'Histoire de la Collaboration' );
    echo '<hr style="margin:16px 0">';
    echo '<strong style="display:block;margin-bottom:8px">Projet Phare</strong>';
    interloft_mb_text(     '_collab_featured_project_name',  'Nom du projet phare' );
    interloft_mb_textarea( '_collab_featured_project_desc',  'Description',         '', 3 );
    interloft_mb_url(      '_collab_featured_project_image', 'Image (URL)',          'https://...' );
    echo '<hr style="margin:16px 0">';
    interloft_mb_text( '_collab_produits', 'IDs des Produits liés <small>(IDs WordPress séparés par virgule)</small>', '12,34,56' );
}

/* ── Collaborateur Projects (JSON) ───────────────────────────────────────── */
function interloft_mb_collab_projects( WP_Post $post ): void {
    global $post;
    $val = esc_textarea( get_post_meta( $post->ID, '_collab_projects', true ) ?: '[]' );
    echo '<p>Format JSON : <code>[{"proj_name":"Nom","proj_location":"Lieu","proj_desc":"Desc","proj_image":"URL"},...]</code></p>';
    echo "<textarea name='_collab_projects' rows='6' style='width:100%;font-family:monospace;font-size:12px'>{$val}</textarea>";
    echo '<p style="color:#888;font-size:12px">Entrez un tableau JSON valide. Laissez <code>[]</code> si aucun projet.</p>';
}

/* ── Collection ──────────────────────────────────────────────────────────── */
function interloft_mb_collection( WP_Post $post ): void {
    interloft_mb_nonce();
    interloft_mb_text( '_collection_subtitle', 'Sous-titre', 'COLLECTION' );
    interloft_mb_text( '_collection_produits', 'IDs des Produits <small>(IDs WordPress séparés par virgule)</small>', '12,34,56' );
}

/* ── Showroom ────────────────────────────────────────────────────────────── */
function interloft_mb_showroom( WP_Post $post ): void {
    interloft_mb_nonce();
    interloft_mb_text( '_showroom_country', 'Pays',      'Maroc' );
    interloft_mb_text( '_showroom_address', 'Adresse',   'Quartier des Affaires, Casablanca' );
    interloft_mb_text( '_showroom_hours',   'Horaires',  'Lun – Sam, 10h – 19h' );
    interloft_mb_text( '_showroom_phone',   'Téléphone', '+212 660-252070' );
    global $post;
    $email = esc_attr( sanitize_email( get_post_meta( $post->ID, '_showroom_email', true ) ?: '' ) );
    echo "<p><label style='font-weight:600;display:block;margin-bottom:4px'>Email</label>";
    echo "<input type='email' name='_showroom_email' value='{$email}' style='width:100%' /></p>";
}

/* ── Page ────────────────────────────────────────────────────────────────── */
function interloft_mb_page( WP_Post $post ): void {
    interloft_mb_nonce();
    interloft_mb_text(     '_page_subtitle',    'Sous-titre',     'FONDÉE 2015' );
    interloft_mb_textarea( '_page_description', 'Description',    'Courte description de la page...', 3 );
    interloft_mb_wysiwyg(  '_page_main_content','Contenu Principal' );
}

/* ═══════════════════════════════════════════════════════════════════════════
   CATEGORY IMAGE — Term meta (taxonomy)
═══════════════════════════════════════════════════════════════════════════ */

// Show image field on add/edit category term
add_action( 'categorie-produit_add_form_fields',  'interloft_cat_image_field_add',  10 );
add_action( 'categorie-produit_edit_form_fields', 'interloft_cat_image_field_edit', 10 );

function interloft_cat_image_field_add(): void {
    echo '<div class="form-field">
        <label for="il_cat_image_url">Image (URL)</label>
        <input type="url" name="il_cat_image_url" id="il_cat_image_url" value="" style="width:100%" />
        <p class="description">URL directe de l\'image de la catégorie.</p>
    </div>';
}

function interloft_cat_image_field_edit( WP_Term $term ): void {
    $val = esc_attr( get_term_meta( $term->term_id, '_category_image_url', true ) ?: '' );
    echo '<tr class="form-field">
        <th><label for="il_cat_image_url">Image (URL)</label></th>
        <td>
            <input type="url" name="il_cat_image_url" id="il_cat_image_url" value="' . $val . '" style="width:100%" />
            <p class="description">URL directe de l\'image de la catégorie.</p>
        </td>
    </tr>';
}

// Save category image
add_action( 'created_categorie-produit', 'interloft_save_cat_image', 10, 2 );
add_action( 'edited_categorie-produit',  'interloft_save_cat_image', 10, 2 );

function interloft_save_cat_image( int $term_id ): void {
    if ( ! isset( $_POST['il_cat_image_url'] ) ) return;
    update_term_meta( $term_id, '_category_image_url', esc_url_raw( wp_unslash( $_POST['il_cat_image_url'] ) ) );
}
