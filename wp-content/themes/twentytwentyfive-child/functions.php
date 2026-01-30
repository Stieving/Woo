<?php
/**
 * Twenty Twenty-Five Child Theme Functions
 */

add_action( 'wp_enqueue_scripts', 'tt5_child_enqueue_styles' );
function tt5_child_enqueue_styles() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
    wp_enqueue_style( 'child-style', get_stylesheet_uri(), array('parent-style') );
}

// Removes Default WC Layout Actions
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 15 );
remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );

// Re-hook in Custom Layout Actions
add_action( 'woocommerce_before_single_product', 'custom_pixel_perfect_gallery', 5 );
add_action( 'woocommerce_single_product_summary', 'open_info_column_wrapper', 1 );
function open_info_column_wrapper() {
    echo '<div class="info-column">';
}

add_action( 'woocommerce_single_product_summary', 'custom_brand_label', 2 );
add_action( 'woocommerce_single_product_summary', 'custom_pixel_perfect_title', 3 ); 
add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 5 );
add_action( 'woocommerce_single_product_summary', 'custom_single_price_with_percentage', 10 ); 
add_action( 'woocommerce_single_product_summary', 'custom_pixel_perfect_short_description', 20 );

add_action( 'woocommerce_single_product_summary', 'close_info_column_wrapper', 100 );
function close_info_column_wrapper() {
    echo '</div>';
}

add_filter( 'woocommerce_dropdown_variation_attribute_options_html', 'lumina_variation_pills_html', 10, 2 );

add_action( 'woocommerce_before_single_product_summary', 'custom_best_seller_tag', 15 );
function custom_best_seller_tag() {
    echo '<span class="best-seller-tag">BEST SELLER</span>';
}

// Custom Elements
function custom_pixel_perfect_gallery() {
    global $product;
    if ( ! is_a( $product, 'WC_Product' ) ) {
        return;
    }
    
    $post_thumbnail_id = $product->get_image_id();
    
    ?>
    <div class="custom-product-gallery-wrapper">
        <div class="product-gallery-thumbnails">
            <?php
            $attachment_ids = $product->get_gallery_image_ids();
            if ($attachment_ids && has_post_thumbnail()) {
                foreach ($attachment_ids as $attachment_id) {
                    $image_url_full = wp_get_attachment_url($attachment_id);
                    $image_url_thumbnail = wp_get_attachment_image_src($attachment_id, 'woocommerce_gallery_thumbnail')[0];
                    echo '<img src="' . esc_url($image_url_thumbnail) . '" data-full-src="' . esc_url($image_url_full) . '" alt="Thumbnail" class="gallery-thumbnail">';
                }
            }
            ?>
        </div>

        <div class="product-gallery-main-image">
            <?php echo wc_get_gallery_image_html($post_thumbnail_id, 'shop_single'); ?>
        </div>
    </div>
    <?php
}

function custom_brand_label() {
    echo '<span class="brand-label">EVERYDAY HUMANS</span>';
}

function custom_pixel_perfect_title() {
    global $product;
    if ( ! $product ) return;
    echo '<h1 class="product_title entry-title">' . $product->get_name() . '</h1>';
}

function custom_single_price_with_percentage() {
    global $product;
    if ( ! $product ) return;
    echo '<div class="custom-price-wrapper">' . $product->get_price_html() . '</div>';
}

function custom_pixel_perfect_short_description() {
    global $post;
    
    $short_description = apply_filters( 'woocommerce_short_description', $post->post_excerpt );

    if ( ! $short_description ) {
        return;
    }

    ?>
    <div class="custom-short-description">
        <?php echo $short_description; ?>
    </div>
    <?php
}

function lumina_variation_pills_html( $html, $args ) {
    return '<div class="lumina-size-pills-wrapper">' . $html . '</div>';
}

add_action( 'woocommerce_before_add_to_cart_quantity', 'lumina_start_cart_row_wrapper', 10 );
function lumina_start_cart_row_wrapper() {
    echo '<div class="lumina-cart-row">';
}

add_action( 'woocommerce_after_add_to_cart_button', 'lumina_end_cart_row_wrapper', 10 );
function lumina_end_cart_row_wrapper() {
    echo '<button type="button" class="lumina-favorite-btn">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l8.72-8.72 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
            </svg>
          </button>';
    echo '</div>'; 
}

add_action( 'woocommerce_after_add_to_cart_form', 'custom_product_footer_elements' );
function custom_product_footer_elements() {
    ?>
    <p class="shipping-notice">Ships for free the week of February 14th. ⓘ</p>
    <div class="product-feature-icons">
        <div class="icon-box"><img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48Y2lyY2xlIGN4PSIxMiIgY3k9IjEyIiByPSIxMCIgc3Ryb2tlPSIjMzIyMTNBIi8+PHBhdGggZD0iTTggMTJsMyAzIDUgLTUiIHN0cm9rZT0iIzMyMjEzQSIvPjwvc3ZnPg=="><span>Safe & Non-toxic</span></div>
        <div class="icon-box"><img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cGF0aCBkPSJNOSAxMmwyIDIgNCAtNCIgc3Ryb2tlPSIjMzIyMTNBIi8+PGNpcmNsZSBjeD0iMTIiIGN5PSIxMiIgcj0iMTAiIHN0cm9rZT0iIzMyMjEzQSIvPjwvc3ZnPg=="><span>Dermatologist Created</span></div>
        <div class="icon-box"><img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48Y2lyY2xlIGN4PSIxMiIgY3k9IjEyIiByPSIxMCIgc3Ryb2tlPSIjMzIyMTNBIi8+PHBhdGggZD0iTTcgMTJsNSAtNSA1IDUiIHN0cm9rZT0iIzMyMjEzQSIvPjwvc3ZnPg=="><span>Biodegradable Ingredients</span></div>
        <div class="icon-box"><img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cGF0aCBkPSJNMTIgMkwyIDdtMTAgMGwxMCA1bS0xMCAwdjE4IiBzdHJva2U9IiMzMjIxM0EiLz48L3N2Zz4="><span>Vegan & Cruelty-free</span></div>
    </div>
    <div class="product-details-accordion">
        <details open>
            <summary>Detail</summary>
            <div class="content"><?php the_content(); ?></div>
        </details>
    </div>
    <?php
}

add_action( 'wp_footer', 'lumina_custom_scripts' );
function lumina_custom_scripts() {
    ?>
    <script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        const sizeWrapper = document.querySelector('.variations td.value');
        if (sizeWrapper) {
            const select = sizeWrapper.querySelector('select');
            sizeWrapper.classList.add('select-1'); 
            sizeWrapper.addEventListener('click', function(e) {
                const rect = sizeWrapper.getBoundingClientRect();
                const x = e.clientX - rect.left;
                sizeWrapper.classList.remove('select-1', 'select-2');
                if (x < rect.width / 2) {
                    select.selectedIndex = 1;
                    sizeWrapper.classList.add('select-1');
                } else {
                    select.selectedIndex = 2;
                    sizeWrapper.classList.add('select-2');
                }
                select.dispatchEvent(new Event('change', { bubbles: true }));
            });
        }
        document.addEventListener('click', function(e) {
            const qtyContainer = e.target.closest('.quantity');
            if (qtyContainer) {
                const qtyInput = qtyContainer.querySelector('input.qty');
                const rect = qtyContainer.getBoundingClientRect();
                const x = e.clientX - rect.left;
                let val = parseInt(qtyInput.value) || 1;
                if (x < rect.width / 3) {
                    if (val > 1) qtyInput.value = val - 1;
                } else if (x > (rect.width / 3) * 2) {
                    qtyInput.value = val + 1;
                }
                qtyInput.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    });
    </script>
    <?php
}

add_action('wp_footer', 'custom_product_gallery_scripts');
function custom_product_gallery_scripts() {
    if (is_product()) {
        ?>
        <script type="text/javascript">
        jQuery(document).ready(function($) {
            $('.gallery-thumbnail').on('click', function() {
                $('.gallery-thumbnail').removeClass('active');
                $(this).addClass('active');
                var newImgSrc = $(this).data('full-src');
                $('.product-gallery-main-image img').attr('src', newImgSrc);
            });
        });
        </script>
        <?php
    }
}