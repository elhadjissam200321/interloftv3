<?php
/**
 * INTERloft — AJAX Handlers
 * Search, Contact Form, Newsletter
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ── Search ────────────────────────────────────────────────────────────────────
add_action( 'wp_ajax_nopriv_interloft_search', 'interloft_ajax_search' );
add_action( 'wp_ajax_interloft_search',        'interloft_ajax_search' );

function interloft_ajax_search() {
    check_ajax_referer( 'interloft_nonce', 'nonce' );

    $q = sanitize_text_field( $_POST['query'] ?? '' );
    if ( strlen( $q ) < 2 ) {
        wp_send_json_success( [ 'products' => [], 'categories' => [] ] );
    }

    // Products
    $products_query = new WP_Query( [
        'post_type'      => 'produit',
        'posts_per_page' => 6,
        's'              => $q,
        'post_status'    => 'publish',
    ] );
    $products = [];
    foreach ( $products_query->posts as $post ) {
        $cats     = get_the_terms( $post->ID, 'categorie-produit' );
        $cat_slug = $cats && ! is_wp_error( $cats ) ? $cats[0]->slug : '';
        $products[] = [
            'id'       => $post->ID,
            'name'     => $post->post_title,
            'slug'     => $post->post_name,
            'category' => $cat_slug,
            'image'    => get_the_post_thumbnail_url( $post->ID, 'interloft-thumb' ) ?: '',
            'href'     => get_permalink( $post ),
        ];
    }

    // Categories
    $terms = get_terms( [
        'taxonomy'   => 'categorie-produit',
        'search'     => $q,
        'hide_empty' => false,
        'number'     => 4,
    ] );
    $categories = [];
    if ( ! is_wp_error( $terms ) ) {
        foreach ( $terms as $term ) {
            $categories[] = [
                'id'    => $term->term_id,
                'label' => $term->name,
                'slug'  => $term->slug,
                'href'  => get_term_link( $term ),
            ];
        }
    }

    wp_send_json_success( compact( 'products', 'categories' ) );
}

// ── Contact Form ──────────────────────────────────────────────────────────────
add_action( 'wp_ajax_nopriv_interloft_contact', 'interloft_ajax_contact' );
add_action( 'wp_ajax_interloft_contact',        'interloft_ajax_contact' );

function interloft_ajax_contact() {
    check_ajax_referer( 'interloft_nonce', 'nonce' );

    // Honeypot
    if ( ! empty( $_POST['website'] ) ) {
        wp_send_json_success( [ 'message' => 'Votre message a été envoyé.' ] );
    }

    $nom     = sanitize_text_field( $_POST['nom']     ?? '' );
    $email   = sanitize_email(      $_POST['email']   ?? '' );
    $sujet   = sanitize_text_field( $_POST['sujet']   ?? '' );
    $message = sanitize_textarea_field( $_POST['message'] ?? '' );

    if ( ! $nom || ! is_email( $email ) || ! $message ) {
        wp_send_json_error( [ 'message' => 'Veuillez remplir tous les champs obligatoires.' ] );
    }

    $to      = interloft_option( 'global_email', get_option( 'admin_email' ) );
    $subject = $sujet ?: "Nouveau message de $nom";
    $body    = "Nom: $nom\nEmail: $email\nSujet: $sujet\n\nMessage:\n$message";
    $headers = [ "Reply-To: $nom <$email>", 'Content-Type: text/plain; charset=UTF-8' ];

    $sent = wp_mail( $to, $subject, $body, $headers );

    if ( $sent ) {
        wp_send_json_success( [ 'message' => 'Votre message a été envoyé avec succès.' ] );
    } else {
        wp_send_json_error( [ 'message' => 'Une erreur est survenue. Veuillez réessayer.' ] );
    }
}

// ── Newsletter ─────────────────────────────────────────────────────────────────
add_action( 'wp_ajax_nopriv_interloft_newsletter', 'interloft_ajax_newsletter' );
add_action( 'wp_ajax_interloft_newsletter',        'interloft_ajax_newsletter' );

function interloft_ajax_newsletter() {
    check_ajax_referer( 'interloft_nonce', 'nonce' );
    $email = sanitize_email( $_POST['email'] ?? '' );
    if ( ! is_email( $email ) ) {
        wp_send_json_error( [ 'message' => 'Email invalide.' ] );
    }
    // Store in options as simple list (extend with Mailchimp/etc)
    $subscribers = get_option( 'interloft_newsletter_subscribers', [] );
    if ( ! in_array( $email, $subscribers ) ) {
        $subscribers[] = $email;
        update_option( 'interloft_newsletter_subscribers', $subscribers );
    }
    wp_send_json_success( [ 'message' => 'Merci — vous êtes inscrit.' ] );
}
