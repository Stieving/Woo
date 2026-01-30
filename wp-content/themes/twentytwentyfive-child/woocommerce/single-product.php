<?php
if ( ! defined( 'ABSPATH' ) ) exit;
get_header( 'shop' ); ?>

<div class="lumina-notification-bar">Free domestic shipping on orders over $100</div>

<div class="assessment-container">
    <?php while ( have_posts() ) : the_post(); ?>
        <div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'pixel-perfect-layout', $product ); ?>>
            
            <div class="gallery-column">
                <span class="best-seller-badge">BEST SELLER</span>
                <?php do_action( 'woocommerce_before_single_product_summary' ); ?>
            </div>

            <div class="info-column">
                <?php do_action( 'woocommerce_single_product_summary' ); ?>
            </div>
			

        </div>
    <?php endwhile; ?>
</div>

<?php get_footer( 'shop' ); ?>