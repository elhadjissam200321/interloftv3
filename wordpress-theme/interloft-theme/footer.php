</main><!-- #il-main -->

<?php
$globals = interloft_get_globals();
$collections = interloft_get_collections();
?>

<!-- ── Footer ── -->
<footer class="il-footer footer-gradient" role="contentinfo">

    <!-- Newsletter Panel (toggled via JS) -->
    <div id="il-newsletter-panel" class="il-footer__newsletter" aria-hidden="true">
        <div class="il-footer__newsletter-inner">
            <div id="newsletterForm">
                <form class="il-newsletter-form" id="newsletterFormEl" novalidate>
                    <label class="il-footer__muted">Email</label>
                    <input type="email" name="email" id="newsletterEmail" required placeholder="votre@email.com" class="il-newsletter-form__input">
                    <button type="submit" class="il-footer__link">Envoyer</button>
                </form>
            </div>
            <p id="newsletterSuccess" class="il-footer__muted" style="display:none">Merci — vous êtes inscrit.</p>
        </div>
    </div>

    <!-- Main Grid -->
    <div class="il-footer__main">
        <div class="il-footer__grid">

            <!-- Col 1: Interloft -->
            <div class="il-footer__col">
                <span class="il-footer__label">Interloft</span>
                <nav class="il-footer__nav">
                    <a href="<?php echo esc_url( home_url( '/produits' ) ); ?>" class="il-footer__link">Produits</a>
                    <a href="<?php echo esc_url( home_url( '/collections' ) ); ?>" class="il-footer__link">Collections</a>
                    <a href="<?php echo esc_url( home_url( '/collaborations' ) ); ?>" class="il-footer__link">Collaborations</a>
                    <a href="<?php echo esc_url( home_url( '/introduction' ) ); ?>" class="il-footer__link">Introduction</a>
                </nav>
            </div>

            <!-- Col 2: Service client -->
            <div class="il-footer__col">
                <span class="il-footer__label">Service client</span>
                <nav class="il-footer__nav">
                    <a href="<?php echo esc_url( home_url( '/points-de-vente' ) ); ?>" class="il-footer__link">Points de vente</a>
                    <a href="<?php echo esc_url( home_url( '/confidentialite' ) ); ?>" class="il-footer__link">Confidentialité</a>
                    <a href="<?php echo esc_url( home_url( '/cookies' ) ); ?>" class="il-footer__link">Cookies</a>
                    <a href="<?php echo esc_url( home_url( '/conditions' ) ); ?>" class="il-footer__link">Conditions</a>
                </nav>
            </div>

            <!-- Col 3: Contact -->
            <div class="il-footer__col">
                <span class="il-footer__label">Contact</span>
                <div class="il-footer__nav">
                    <a href="<?php echo esc_attr( interloft_tel_href( $globals['phone'] ) ); ?>" class="il-footer__link">
                        <?php echo esc_html( $globals['phone'] ); ?>
                    </a>
                    <a href="mailto:<?php echo esc_attr( $globals['email'] ); ?>" class="il-footer__link">
                        <?php echo esc_html( $globals['email'] ); ?>
                    </a>
                </div>
            </div>

            <!-- Col 4: Suivez-nous -->
            <div class="il-footer__col">
                <span class="il-footer__label">Suivez-nous</span>
                <div class="il-footer__nav">
                    <a href="<?php echo esc_url( $globals['instagram'] ); ?>" target="_blank" rel="noopener noreferrer" class="il-footer__link">Instagram</a>
                    <button type="button" class="il-footer__link il-footer__newsletter-toggle" id="newsletterToggle">Newsletter</button>
                </div>
            </div>

        </div>

        <!-- Copyright -->
        <div class="il-footer__copyright">
            <p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php echo esc_html( $globals['footer_text'] ); ?> &mdash; Tous droits réservés</p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
