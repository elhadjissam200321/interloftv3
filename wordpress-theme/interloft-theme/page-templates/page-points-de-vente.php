<?php
/**
 * Template Name: Points de Vente
 * Template Post Type: page
 *
 * INTERloft — Page: Points de Vente / Showrooms
 */
get_header();

$globals   = interloft_get_globals();
$showrooms = interloft_get_showrooms();

// Fallback showrooms if CPT is empty
if ( empty( $showrooms ) ) {
    $showrooms = [
        [ 'city' => 'Casablanca', 'country' => 'Maroc', 'address' => 'Quartier des Affaires, Casablanca', 'hours' => 'Lun – Sam, 10h – 19h', 'phone' => $globals['phone'], 'email' => $globals['email'], 'image' => INTERLOFT_URI . '/assets/images/placeholder.jpg', 'index' => 0 ],
        [ 'city' => 'Marrakech',  'country' => 'Maroc', 'address' => 'Guéliz, Marrakech',                  'hours' => 'Lun – Sam, 10h – 19h', 'phone' => $globals['phone'], 'email' => $globals['email'], 'image' => INTERLOFT_URI . '/assets/images/placeholder.jpg', 'index' => 1 ],
    ];
}
?>

<div class="il-page bg-background">

    <!-- Page Header -->
    <div class="il-page-header">
        <p class="label-text">Nos espaces</p>
        <h1 class="il-page-header__title">Points de Vente</h1>
    </div>

    <!-- Showrooms -->
    <div class="il-showrooms">
        <?php foreach ( $showrooms as $room ) :
            $is_odd = ( $room['index'] % 2 ) === 1;
        ?>
            <div class="il-showroom <?php echo $is_odd ? 'il-showroom--reversed' : ''; ?>">

                <!-- Image -->
                <div class="il-showroom__image-wrap">
                    <img
                        src="<?php echo esc_url( $room['image'] ); ?>"
                        alt="Showroom <?php echo esc_attr( $room['city'] ); ?>"
                        class="il-showroom__image"
                        loading="lazy"
                    >
                </div>

                <!-- Info -->
                <div class="il-showroom__info">
                    <p class="label-text"><?php echo esc_html( str_pad( strval( $room['index'] + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></p>
                    <h2 class="il-showroom__city"><?php echo esc_html( $room['city'] ); ?></h2>
                    <p class="il-showroom__country"><?php echo esc_html( $room['country'] ); ?></p>

                    <div class="il-showroom__meta">
                        <div class="il-showroom__meta-item">
                            <p class="label-text">Adresse</p>
                            <p><?php echo esc_html( $room['address'] ); ?></p>
                        </div>
                        <div class="il-showroom__meta-item">
                            <p class="label-text">Horaires</p>
                            <p><?php echo esc_html( $room['hours'] ); ?></p>
                        </div>
                        <div class="il-showroom__meta-item">
                            <p class="label-text">Contact</p>
                            <p><?php echo esc_html( $room['phone'] ); ?></p>
                            <a href="mailto:<?php echo esc_attr( $room['email'] ); ?>" class="il-showroom__email"><?php echo esc_html( $room['email'] ); ?></a>
                        </div>
                    </div>
                </div>

            </div>
        <?php endforeach; ?>
    </div>

    <!-- CTA -->
    <div class="il-section il-section--center il-section--padded">
        <p style="font-size:0.875rem;color:var(--muted-foreground);margin-bottom:2rem">
            Prenez rendez-vous pour une visite privée de nos showrooms.
        </p>
        <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="il-btn il-btn--primary">
            Prendre rendez-vous
        </a>
    </div>

</div>

<?php get_footer(); ?>
