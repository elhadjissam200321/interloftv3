<?php
/**
 * INTERloft — Single Product Page
 * URL: /produits/{category}/{slug}/
 */
get_header();

if ( ! have_posts() ) { wp_redirect( home_url() ); exit; }
the_post();

global $post;
$product    = interloft_format_product( $post );
$cats       = get_the_terms( $post->ID, 'categorie-produit' );
$cat        = $cats && ! is_wp_error( $cats ) ? $cats[0] : null;
$materials  = is_array( $product['materials'] ) ? array_filter( array_map( 'trim', $product['materials'] ) ) : [];
$dimensions = $product['dimensions'];
$gallery    = $product['gallery'];
$globals    = interloft_get_globals();

// SEO JSON-LD
$json_ld = json_encode( [
    '@context'    => 'https://schema.org',
    '@type'       => 'Product',
    'name'        => get_the_title(),
    'description' => $product['description'],
    'image'       => $product['image'],
    'brand'       => [ '@type' => 'Brand', 'name' => 'INTERloft' ],
    'offers'      => [
        '@type'        => 'Offer',
        'availability' => 'https://schema.org/InStoreOnly',
        'url'          => get_permalink(),
    ],
] );
?>
<script type="application/ld+json"><?php echo $json_ld; ?></script>

<div class="il-page bg-background">

    <div class="il-product-detail">

        <!-- Left: Image + Gallery -->
        <div class="il-product-detail__media">
            <div class="il-product-detail__image-main" id="productMainImage">
                <img
                    src="<?php echo esc_url( $product['image'] ); ?>"
                    alt="<?php echo esc_attr( get_the_title() ); ?>"
                    class="il-product-detail__img"
                    id="mainProductImg"
                    loading="eager"
                >
            </div>

            <?php if ( ! empty( $gallery ) ) : ?>
                <div class="il-product-detail__gallery">
                    <!-- Main thumb (featured image) -->
                    <button class="il-product-detail__thumb is-active" onclick="ilSwitchImage('<?php echo esc_js( $product['image'] ); ?>', this)" aria-label="Image principale">
                        <img src="<?php echo esc_url( $product['image'] ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy">
                    </button>
                    <?php foreach ( $gallery as $i => $img_url ) : ?>
                        <button class="il-product-detail__thumb" onclick="ilSwitchImage('<?php echo esc_js( $img_url ); ?>', this)" aria-label="Image <?php echo $i + 2; ?>">
                            <img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( get_the_title() . ' ' . ( $i + 2 ) ); ?>" loading="lazy">
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Right: Info Panel -->
        <div class="il-product-detail__info">

            <!-- Back link -->
            <?php if ( $cat ) : ?>
                <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>" class="il-product-detail__back label-text">
                    ← <?php echo esc_html( $cat->name ); ?>
                </a>
            <?php endif; ?>

            <!-- Category label -->
            <?php if ( $cat ) : ?>
                <p class="label-text" style="margin-top:1.5rem"><?php echo esc_html( $cat->name ); ?></p>
            <?php endif; ?>

            <!-- Title -->
            <h1 class="il-product-detail__title"><?php the_title(); ?></h1>

            <!-- Divider -->
            <div class="divider" style="margin:1.5rem 0"></div>

            <!-- Description -->
            <?php if ( $product['description'] ) : ?>
                <p class="il-product-detail__desc"><?php echo esc_html( $product['description'] ); ?></p>
            <?php elseif ( has_excerpt() ) : ?>
                <p class="il-product-detail__desc"><?php the_excerpt(); ?></p>
            <?php endif; ?>

            <!-- Full content -->
            <?php if ( get_the_content() ) : ?>
                <div class="il-product-detail__content" style="margin-top:1rem">
                    <?php the_content(); ?>
                </div>
            <?php endif; ?>

            <!-- Materials -->
            <?php if ( ! empty( $materials ) ) : ?>
                <div class="il-product-detail__meta" style="margin-top:2rem">
                    <div class="divider" style="margin-bottom:1rem"></div>
                    <p class="label-text" style="margin-bottom:0.75rem">Matériaux</p>
                    <ul class="il-product-detail__materials">
                        <?php foreach ( $materials as $mat ) : ?>
                            <li><?php echo esc_html( $mat ); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Dimensions -->
            <?php if ( $dimensions ) : ?>
                <div class="il-product-detail__meta" style="margin-top:1.5rem">
                    <div class="divider" style="margin-bottom:1rem"></div>
                    <p class="label-text" style="margin-bottom:0.5rem">Dimensions</p>
                    <p class="il-product-detail__dimensions"><?php echo esc_html( $dimensions ); ?></p>
                </div>
            <?php endif; ?>

            <!-- CTA -->
            <div class="il-product-detail__cta" style="margin-top:3rem">
                <a
                    href="<?php echo esc_url( home_url( '/contact' ) . '?sujet=' . urlencode( 'Information — ' . get_the_title() ) ); ?>"
                    class="il-btn il-btn--primary"
                >
                    Demander des informations
                </a>
                <a
                    href="https://wa.me/<?php echo esc_attr( $globals['whatsapp'] ); ?>?text=<?php echo urlencode( 'Bonjour, je souhaite des informations sur : ' . get_the_title() . ' — ' . get_permalink() ); ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="il-btn il-btn--secondary"
                >
                    WhatsApp
                </a>
            </div>

        </div>
    </div>
</div>

<script>
function ilSwitchImage(url, btn) {
    document.getElementById('mainProductImg').src = url;
    document.querySelectorAll('.il-product-detail__thumb').forEach(function(t) { t.classList.remove('is-active'); });
    btn.classList.add('is-active');
}
</script>

<?php get_footer(); ?>
