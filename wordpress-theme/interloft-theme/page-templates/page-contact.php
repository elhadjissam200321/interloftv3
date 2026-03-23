<?php
/**
 * Template Name: Contact
 * Template Post Type: page
 *
 * INTERloft — Page: Contact
 */
get_header();

$globals     = interloft_get_globals();
$subtitle    = get_post_meta( get_the_ID(), '_page_subtitle', true )    ?: 'Nous contacter';
$description = get_post_meta( get_the_ID(), '_page_description', true ) ?: "Pour toute demande d'information concernant nos collections ou nos produits, contactez notre équipe. Nous vous répondrons dans les meilleurs délais.";
$showrooms   = interloft_get_showrooms();

// Prefill from URL param
$sujet_param = isset( $_GET['sujet'] ) ? sanitize_text_field( $_GET['sujet'] ) : '';
?>

<div class="il-page bg-background">

    <!-- Page Header -->
    <div class="il-page-header">
        <p class="label-text"><?php echo esc_html( $subtitle ); ?></p>
        <h1 class="il-page-header__title">Contact</h1>
    </div>

    <!-- Layout: 2 columns -->
    <div class="il-contact-layout">

        <!-- Left: Info -->
        <div class="il-contact-info">
            <p class="il-contact-info__intro"><?php echo esc_html( $description ); ?></p>

            <div class="il-contact-blocks">
                <div class="il-contact-block">
                    <p class="label-text">Téléphone / WhatsApp</p>
                    <div class="il-contact-block__links">
                        <a href="<?php echo esc_attr( interloft_tel_href( $globals['phone'] ) ); ?>" class="il-contact-block__link">
                            <?php echo esc_html( $globals['phone'] ); ?>
                        </a>
                        <a href="https://wa.me/<?php echo esc_attr( $globals['whatsapp'] ); ?>" target="_blank" rel="noopener noreferrer" class="il-contact-block__link">
                            WhatsApp: <?php echo esc_html( $globals['phone'] ); ?>
                        </a>
                    </div>
                </div>

                <div class="il-contact-block">
                    <p class="label-text">Email</p>
                    <a href="mailto:<?php echo esc_attr( $globals['email'] ); ?>" class="il-contact-block__link">
                        <?php echo esc_html( $globals['email'] ); ?>
                    </a>
                </div>

                <?php if ( ! empty( $showrooms ) ) : ?>
                    <div class="il-contact-block">
                        <p class="label-text">Showrooms</p>
                        <div class="il-contact-block__showrooms">
                            <?php foreach ( $showrooms as $room ) : ?>
                                <div>
                                    <strong><?php echo esc_html( $room['city'] ); ?></strong>
                                    <p><?php echo esc_html( $room['address'] ); ?></p>
                                    <p><?php echo esc_html( $room['hours'] ); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php elseif ( $globals['address_1'] || $globals['address_2'] ) : ?>
                    <div class="il-contact-block">
                        <p class="label-text">Showrooms</p>
                        <div>
                            <?php if ( $globals['address_1'] ) : ?><p><?php echo esc_html( $globals['address_1'] ); ?></p><?php endif; ?>
                            <?php if ( $globals['address_2'] ) : ?><p><?php echo esc_html( $globals['address_2'] ); ?></p><?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Right: Contact Form -->
        <div class="il-contact-form-wrap">
            <form id="il-contact-form" class="il-contact-form" novalidate>
                <?php wp_nonce_field( 'interloft_nonce', 'contact_nonce' ); ?>

                <!-- Honeypot (hidden) -->
                <div style="display:none" aria-hidden="true">
                    <input type="text" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="il-form-field">
                    <label for="contactNom" class="label-text">Nom *</label>
                    <input type="text" id="contactNom" name="nom" required autocomplete="name" class="il-form-input">
                </div>

                <div class="il-form-field">
                    <label for="contactEmail" class="label-text">Email *</label>
                    <input type="email" id="contactEmail" name="email" required autocomplete="email" class="il-form-input">
                </div>

                <div class="il-form-field">
                    <label for="contactSujet" class="label-text">Sujet</label>
                    <input type="text" id="contactSujet" name="sujet" class="il-form-input" value="<?php echo esc_attr( $sujet_param ); ?>">
                </div>

                <div class="il-form-field">
                    <label for="contactMessage" class="label-text">Message *</label>
                    <textarea id="contactMessage" name="message" required rows="5" class="il-form-textarea"></textarea>
                </div>

                <div id="contactError" class="il-form-error" aria-live="polite" style="display:none"></div>
                <div id="contactSuccess" class="il-form-success" aria-live="polite" style="display:none">Votre message a été envoyé avec succès.</div>

                <button type="submit" class="il-btn il-btn--primary" id="contactSubmit">
                    Envoyer
                </button>
            </form>
        </div>

    </div>

</div>

<?php get_footer(); ?>
