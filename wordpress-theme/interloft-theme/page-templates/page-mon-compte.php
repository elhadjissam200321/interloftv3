<?php
/**
 * Template Name: Mon Compte
 * INTERloft — Mon Compte (Account Page)
 * Matches the Next.js /compte page design.
 * In WordPress, authentication is handled by WP itself.
 * This shows the user profile when logged in, or a login form when logged out.
 */
get_header();

$current_user  = wp_get_current_user();
$is_logged_in  = is_user_logged_in();
$is_admin_user = current_user_can('manage_options');

if ( $is_logged_in ) {
    $display_name = $current_user->display_name ?: $current_user->user_login;
    $first_name   = $current_user->first_name ?: '';
    $last_name    = $current_user->last_name  ?: '';
    $email        = $current_user->user_email ?: '';
}

// Handle profile update
$profile_saved   = false;
$profile_error   = '';
if ( $is_logged_in && isset( $_POST['il_update_profile'] ) ) {
    if ( ! wp_verify_nonce( $_POST['il_profile_nonce'] ?? '', 'il_update_profile' ) ) {
        $profile_error = 'Erreur de sécurité. Veuillez réessayer.';
    } else {
        $new_first = sanitize_text_field( $_POST['first_name'] ?? '' );
        $new_last  = sanitize_text_field( $_POST['last_name'] ?? '' );
        $result    = wp_update_user( [
            'ID'         => $current_user->ID,
            'first_name' => $new_first,
            'last_name'  => $new_last,
            'display_name' => trim( "$new_first $new_last" ) ?: $current_user->user_login,
        ] );
        if ( is_wp_error( $result ) ) {
            $profile_error = $result->get_error_message();
        } else {
            $profile_saved = true;
            $first_name    = $new_first;
            $last_name     = $new_last;
            $display_name  = trim( "$new_first $new_last" ) ?: $current_user->user_login;
        }
    }
}
?>

<div class="il-page bg-background" style="padding-top:var(--nav-height);">
    <main style="padding:clamp(4rem,8vw,7rem) clamp(1.5rem,5vw,3rem) 5rem;">
        <div style="max-width:900px;margin:0 auto;">

        <?php if ( $is_logged_in ) : ?>

            <!-- Welcome -->
            <div style="margin-bottom:3rem;">
                <p class="label-text" style="margin-bottom:.5rem">Bienvenue</p>
                <h1 style="font-family:var(--font-serif);font-size:clamp(2rem,5vw,3rem);font-weight:300;color:var(--foreground);">
                    <?php echo esc_html( $display_name ); ?>
                </h1>
            </div>

            <!-- Cards Grid -->
            <div style="display:grid;grid-template-columns:1fr;gap:1.5rem;" class="il-account-grid">

                <!-- Profile Card -->
                <div style="border:1px solid var(--border);padding:2rem;">
                    <div style="display:flex;align-items:flex-start;gap:1rem;margin-bottom:2rem;">
                        <div style="width:48px;height:48px;background:var(--secondary);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                                <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4.418 3.582-8 8-8s8 3.582 8 8"/>
                            </svg>
                        </div>
                        <div>
                            <h2 style="font-family:var(--font-serif);font-size:1.25rem;font-weight:300;margin-bottom:.25rem;">Mon Profil</h2>
                            <p style="font-size:.875rem;color:var(--muted-foreground);">Gérez vos informations personnelles</p>
                        </div>
                    </div>

                    <?php if ( $profile_saved ) : ?>
                        <p style="font-size:.8125rem;color:#2d7a2d;margin-bottom:1.25rem;">Profil mis à jour avec succès.</p>
                    <?php endif; ?>
                    <?php if ( $profile_error ) : ?>
                        <p style="font-size:.8125rem;color:#b00020;margin-bottom:1.25rem;"><?php echo esc_html( $profile_error ); ?></p>
                    <?php endif; ?>

                    <form method="post" style="display:flex;flex-direction:column;gap:1.25rem;max-width:480px;">
                        <?php wp_nonce_field( 'il_update_profile', 'il_profile_nonce' ); ?>
                        <input type="hidden" name="il_update_profile" value="1">

                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                            <div>
                                <label style="display:block;font-family:var(--font-sans);font-size:9px;letter-spacing:.2em;text-transform:uppercase;color:var(--muted-foreground);margin-bottom:.5rem;">Prénom</label>
                                <input type="text" name="first_name" value="<?php echo esc_attr($first_name); ?>"
                                       style="width:100%;background:none;border:none;border-bottom:1px solid var(--border);padding:.5rem 0;font-family:var(--font-sans);font-size:.875rem;color:var(--foreground);outline:none;">
                            </div>
                            <div>
                                <label style="display:block;font-family:var(--font-sans);font-size:9px;letter-spacing:.2em;text-transform:uppercase;color:var(--muted-foreground);margin-bottom:.5rem;">Nom</label>
                                <input type="text" name="last_name" value="<?php echo esc_attr($last_name); ?>"
                                       style="width:100%;background:none;border:none;border-bottom:1px solid var(--border);padding:.5rem 0;font-family:var(--font-sans);font-size:.875rem;color:var(--foreground);outline:none;">
                            </div>
                        </div>

                        <div>
                            <label style="display:block;font-family:var(--font-sans);font-size:9px;letter-spacing:.2em;text-transform:uppercase;color:var(--muted-foreground);margin-bottom:.5rem;">Email</label>
                            <input type="email" value="<?php echo esc_attr($email); ?>" disabled
                                   style="width:100%;background:none;border:none;border-bottom:1px solid var(--border);padding:.5rem 0;font-family:var(--font-sans);font-size:.875rem;color:var(--muted-foreground);outline:none;cursor:default;">
                        </div>

                        <div>
                            <button type="submit"
                                    style="display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1.5rem;background:var(--foreground);color:var(--primary-foreground);font-family:var(--font-sans);font-size:10px;letter-spacing:.15em;text-transform:uppercase;border:none;cursor:pointer;transition:opacity .2s;">
                                Enregistrer les modifications
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Bottom row: Favorites + Settings (2 cols on md+) -->
                <div style="display:grid;grid-template-columns:1fr;gap:1.5rem;" class="il-account-bottom-grid">

                    <!-- Favorites Card -->
                    <div style="border:1px solid var(--border);padding:2rem;">
                        <div style="display:flex;align-items:flex-start;gap:1rem;margin-bottom:2rem;">
                            <div style="width:48px;height:48px;background:var(--secondary);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 style="font-family:var(--font-serif);font-size:1.25rem;font-weight:300;margin-bottom:.25rem;">Mes Favoris</h2>
                                <p style="font-size:.875rem;color:var(--muted-foreground);">Vos pièces favorites</p>
                            </div>
                        </div>
                        <div id="il-account-favorites">
                            <p style="font-size:.875rem;color:var(--muted-foreground);">Vos favoris s'affichent ici. Cliquez sur le cœur d'un produit pour l'ajouter.</p>
                            <a href="<?php echo esc_url(home_url('/produits')); ?>"
                               style="display:inline-flex;margin-top:1.25rem;font-family:var(--font-sans);font-size:10px;letter-spacing:.15em;text-transform:uppercase;color:var(--foreground);text-decoration:underline;text-underline-offset:4px;">
                                Voir tous les produits
                            </a>
                        </div>
                    </div>

                    <!-- Settings Card -->
                    <div style="border:1px solid var(--border);padding:2rem;">
                        <div style="display:flex;align-items:flex-start;gap:1rem;margin-bottom:1.5rem;">
                            <div style="width:48px;height:48px;background:var(--secondary);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                                    <circle cx="12" cy="12" r="3"/>
                                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 style="font-family:var(--font-serif);font-size:1.25rem;font-weight:300;margin-bottom:.25rem;">Paramètres</h2>
                                <p style="font-size:.875rem;color:var(--muted-foreground);">Gérez votre compte</p>
                            </div>
                        </div>
                        <a href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>"
                           style="display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1.5rem;border:1px solid var(--border);font-family:var(--font-sans);font-size:10px;letter-spacing:.15em;text-transform:uppercase;color:var(--foreground);text-decoration:none;transition:background .2s;">
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M5 2H2a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h3"/>
                                <path d="M9.5 9.5L13 7l-3.5-2.5M4 7h9"/>
                            </svg>
                            Se déconnecter
                        </a>
                    </div>
                </div>

                <?php if ( $is_admin_user ) : ?>
                <!-- Admin Card -->
                <div style="border:1px solid var(--border);padding:2rem;background:rgba(26,22,20,.02);">
                    <div style="display:flex;align-items:flex-start;gap:1rem;margin-bottom:1.5rem;">
                        <div style="width:48px;height:48px;background:rgba(26,22,20,.08);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                                <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                                <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
                            </svg>
                        </div>
                        <div>
                            <h2 style="font-family:var(--font-serif);font-size:1.25rem;font-weight:300;margin-bottom:.25rem;">Administration</h2>
                            <p style="font-size:.875rem;color:var(--muted-foreground);">Gérer les produits, collections, contenu et paramètres du site</p>
                        </div>
                    </div>
                    <a href="<?php echo esc_url(admin_url()); ?>"
                       style="display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1.5rem;background:var(--foreground);color:var(--primary-foreground);font-family:var(--font-sans);font-size:10px;letter-spacing:.15em;text-transform:uppercase;text-decoration:none;transition:opacity .2s;">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                            <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
                        </svg>
                        Accéder au panneau d'administration
                    </a>
                </div>
                <?php endif; ?>

            </div><!-- /.il-account-grid -->

            <!-- Back link -->
            <div style="margin-top:3rem;text-align:center;">
                <a href="<?php echo esc_url(home_url('/')); ?>"
                   style="font-family:var(--font-sans);font-size:10px;letter-spacing:.15em;text-transform:uppercase;color:var(--muted-foreground);text-decoration:none;transition:color .2s;">
                    Retour à l'accueil
                </a>
            </div>

        <?php else : ?>

            <!-- Logged out: Login form -->
            <div style="max-width:420px;margin:0 auto;text-align:center;">
                <p class="label-text" style="margin-bottom:1rem">Connexion</p>
                <h1 style="font-family:var(--font-serif);font-size:clamp(2rem,5vw,2.75rem);font-weight:300;margin-bottom:2.5rem;">Mon Compte</h1>

                <?php
                // Display login form
                $login_url  = home_url( '/wp-login.php' );
                $redirect   = get_permalink();
                ?>
                <form method="post" action="<?php echo esc_url(wp_login_url($redirect)); ?>"
                      style="display:flex;flex-direction:column;gap:1.5rem;text-align:left;">

                    <div>
                        <label style="display:block;font-family:var(--font-sans);font-size:9px;letter-spacing:.2em;text-transform:uppercase;color:var(--muted-foreground);margin-bottom:.5rem;">Email</label>
                        <input type="text" name="log" required
                               style="width:100%;background:none;border:none;border-bottom:1px solid var(--border);padding:.625rem 0;font-family:var(--font-sans);font-size:.875rem;color:var(--foreground);outline:none;">
                    </div>

                    <div>
                        <label style="display:block;font-family:var(--font-sans);font-size:9px;letter-spacing:.2em;text-transform:uppercase;color:var(--muted-foreground);margin-bottom:.5rem;">Mot de passe</label>
                        <input type="password" name="pwd" required
                               style="width:100%;background:none;border:none;border-bottom:1px solid var(--border);padding:.625rem 0;font-family:var(--font-sans);font-size:.875rem;color:var(--foreground);outline:none;">
                    </div>

                    <div style="display:flex;align-items:center;gap:.625rem;">
                        <input type="checkbox" name="rememberme" id="rememberme" value="forever" style="width:14px;height:14px;accent-color:var(--foreground);">
                        <label for="rememberme" style="font-family:var(--font-sans);font-size:.8125rem;color:var(--muted-foreground);">Se souvenir de moi</label>
                    </div>

                    <?php wp_nonce_field('il_login_nonce'); ?>
                    <input type="hidden" name="redirect_to" value="<?php echo esc_url($redirect); ?>">

                    <button type="submit" name="wp-submit"
                            style="padding:.75rem 2rem;background:var(--foreground);color:var(--primary-foreground);font-family:var(--font-sans);font-size:10px;letter-spacing:.15em;text-transform:uppercase;border:none;cursor:pointer;">
                        Se connecter
                    </button>

                    <div style="text-align:center;">
                        <a href="<?php echo esc_url(wp_lostpassword_url()); ?>"
                           style="font-family:var(--font-sans);font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted-foreground);text-decoration:underline;text-underline-offset:4px;">
                            Mot de passe oublié ?
                        </a>
                    </div>
                </form>
            </div>

        <?php endif; ?>

        </div>
    </main>
</div>

<style>
@media (min-width: 768px) {
    .il-account-bottom-grid { grid-template-columns: 1fr 1fr !important; }
}
</style>

<?php get_footer(); ?>
