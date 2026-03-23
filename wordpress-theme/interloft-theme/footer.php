</main><!-- #il-main -->

<?php
$globals = interloft_get_globals();
?>

<!-- ─── Footer ──────────────────────────────────────────────────────────── -->
<footer class="il-footer" role="contentinfo"
        style="width:100%;border-top:1px solid rgba(226,218,208,.6);background:linear-gradient(160deg,var(--grad-footer-from) 0%,var(--grad-footer-to) 100%);">

    <!-- Newsletter accordion panel -->
    <div id="il-newsletter-panel"
         style="overflow:hidden;max-height:0;transition:max-height .5s ease,opacity .5s ease;opacity:0;border-bottom:1px solid rgba(226,218,208,.6);">
        <div style="padding:1.75rem 2rem 1.75rem 4rem;">
            <div id="il-newsletter-content">
                <form class="il-newsletter-form" id="newsletterFormEl" novalidate
                      style="display:flex;align-items:baseline;gap:1rem;max-width:320px;">
                    <label style="font-family:var(--font-sans);font-size:10px;font-weight:300;letter-spacing:.05em;color:rgba(26,22,20,.4);flex-shrink:0;">Email</label>
                    <input type="email" name="email" id="newsletterEmail" required
                           placeholder="votre@email.com"
                           style="flex:1;font-family:var(--font-sans);font-size:10px;font-weight:300;letter-spacing:.05em;border:none;border-bottom:1px solid rgba(226,218,208,.5);background:transparent;color:var(--foreground);outline:none;padding-bottom:2px;transition:border-color .2s;">
                    <button type="submit"
                            style="font-family:var(--font-sans);font-size:10px;font-weight:300;letter-spacing:.05em;color:rgba(26,22,20,.6);background:none;border:none;cursor:pointer;flex-shrink:0;transition:color .2s;">Envoyer</button>
                </form>
                <div class="il-newsletter-msg" style="display:none;"></div>
            </div>
            <p id="newsletterSuccess" style="display:none;font-family:var(--font-sans);font-size:10px;font-weight:300;letter-spacing:.05em;color:rgba(26,22,20,.4);">Merci — vous êtes inscrit.</p>
        </div>
    </div>

    <!-- Main grid -->
    <div style="padding:3rem 4rem 2rem;max-width:100%;">
        <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:2.5rem 2rem;margin-bottom:2.5rem;" class="il-footer-grid">

            <!-- Col 1: Interloft -->
            <div>
                <span style="display:block;font-size:9px;letter-spacing:.3em;text-transform:uppercase;font-family:var(--font-sans);font-weight:500;color:rgba(26,22,20,.35);margin-bottom:.75rem;">Interloft</span>
                <nav style="display:flex;flex-direction:column;gap:.625rem;">
                    <a href="<?php echo esc_url(home_url('/produits')); ?>"
                       style="font-family:var(--font-sans);font-size:10px;font-weight:300;letter-spacing:.05em;color:rgba(26,22,20,.6);text-decoration:none;transition:color .2s;">Produits</a>
                    <a href="<?php echo esc_url(home_url('/collections')); ?>"
                       style="font-family:var(--font-sans);font-size:10px;font-weight:300;letter-spacing:.05em;color:rgba(26,22,20,.6);text-decoration:none;transition:color .2s;">Collections</a>
                    <a href="<?php echo esc_url(home_url('/collaborations')); ?>"
                       style="font-family:var(--font-sans);font-size:10px;font-weight:300;letter-spacing:.05em;color:rgba(26,22,20,.6);text-decoration:none;transition:color .2s;">Collaborations</a>
                    <a href="<?php echo esc_url(home_url('/introduction')); ?>"
                       style="font-family:var(--font-sans);font-size:10px;font-weight:300;letter-spacing:.05em;color:rgba(26,22,20,.6);text-decoration:none;transition:color .2s;">Introduction</a>
                </nav>
            </div>

            <!-- Col 2: Service client -->
            <div>
                <span style="display:block;font-size:9px;letter-spacing:.3em;text-transform:uppercase;font-family:var(--font-sans);font-weight:500;color:rgba(26,22,20,.35);margin-bottom:.75rem;">Service client</span>
                <nav style="display:flex;flex-direction:column;gap:.625rem;">
                    <a href="<?php echo esc_url(home_url('/confidentialite')); ?>"
                       style="font-family:var(--font-sans);font-size:10px;font-weight:300;letter-spacing:.05em;color:rgba(26,22,20,.6);text-decoration:none;transition:color .2s;">Confidentialité</a>
                    <a href="<?php echo esc_url(home_url('/cookies')); ?>"
                       style="font-family:var(--font-sans);font-size:10px;font-weight:300;letter-spacing:.05em;color:rgba(26,22,20,.6);text-decoration:none;transition:color .2s;">Cookies</a>
                    <a href="<?php echo esc_url(home_url('/conditions')); ?>"
                       style="font-family:var(--font-sans);font-size:10px;font-weight:300;letter-spacing:.05em;color:rgba(26,22,20,.6);text-decoration:none;transition:color .2s;">Conditions</a>
                </nav>
            </div>

            <!-- Col 3: Contact -->
            <div>
                <span style="display:block;font-size:9px;letter-spacing:.3em;text-transform:uppercase;font-family:var(--font-sans);font-weight:500;color:rgba(26,22,20,.35);margin-bottom:.75rem;">Contact</span>
                <div style="display:flex;flex-direction:column;gap:.625rem;">
                    <a href="<?php echo esc_attr(interloft_tel_href($globals['phone'])); ?>"
                       style="font-family:var(--font-sans);font-size:10px;font-weight:300;letter-spacing:.05em;color:rgba(26,22,20,.6);text-decoration:none;transition:color .2s;">
                        <?php echo esc_html($globals['phone']); ?>
                    </a>
                    <a href="mailto:<?php echo esc_attr($globals['email']); ?>"
                       style="font-family:var(--font-sans);font-size:10px;font-weight:300;letter-spacing:.05em;color:rgba(26,22,20,.6);text-decoration:none;transition:color .2s;">
                        <?php echo esc_html($globals['email']); ?>
                    </a>
                </div>
            </div>

            <!-- Col 4: Suivez-nous -->
            <div>
                <span style="display:block;font-size:9px;letter-spacing:.3em;text-transform:uppercase;font-family:var(--font-sans);font-weight:500;color:rgba(26,22,20,.35);margin-bottom:.75rem;">Suivez-nous</span>
                <div style="display:flex;flex-direction:column;gap:.625rem;">
                    <a href="<?php echo esc_url($globals['instagram']); ?>"
                       target="_blank" rel="noopener noreferrer"
                       style="font-family:var(--font-sans);font-size:10px;font-weight:300;letter-spacing:.05em;color:rgba(26,22,20,.6);text-decoration:none;transition:color .2s;">Instagram</a>
                    <button type="button"
                            id="newsletterToggle"
                            class="il-footer__newsletter-toggle"
                            style="font-family:var(--font-sans);font-size:10px;font-weight:300;letter-spacing:.05em;color:rgba(26,22,20,.6);background:none;border:none;cursor:pointer;text-align:left;padding:0;transition:color .2s;">Newsletter</button>
                </div>
            </div>

        </div>

        <!-- Copyright -->
        <div style="border-top:1px solid rgba(226,218,208,.6);padding-top:1.5rem;text-align:center;">
            <p style="font-family:var(--font-sans);font-size:9px;font-weight:300;letter-spacing:.25em;text-transform:uppercase;color:rgba(26,22,20,.3);">
                &copy; <?php echo esc_html(date('Y')); ?> <?php echo esc_html($globals['footer_text']); ?> &mdash; Tous droits réservés
            </p>
        </div>
    </div>

</footer>

<?php wp_footer(); ?>
</body>
</html>
