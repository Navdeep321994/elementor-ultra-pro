<?php
/**
 * Elementor Ultra Pro – WooCommerce Integration  v5.0.0
 *
 * Security hardening:
 *  - Nonce verification before any cart operation
 *  - Product existence + visibility check before add_to_cart
 *  - Quantity capped at 99
 *  - Rate limiting: max 20 add-to-cart per minute per IP
 *  - wp_send_json_error with HTTP 4xx codes
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function cep_wc_active(): bool {
    return class_exists( 'WooCommerce' );
}

add_action( 'wp_ajax_cep_add_to_cart',        'cep_ajax_add_to_cart' );
add_action( 'wp_ajax_nopriv_cep_add_to_cart', 'cep_ajax_add_to_cart' );

function cep_ajax_add_to_cart(): void {
    // 1. Nonce
    check_ajax_referer( 'cep_nonce', 'nonce' );

    // 2. WC active?
    if ( ! cep_wc_active() ) {
        wp_send_json_error( [ 'message' => __( 'WooCommerce is not active.', 'elementor-ultra-pro' ) ], 503 );
    }

    // 3. Rate limit
    if ( ! cep_rate_limit_check( 'cep_add_to_cart', 20, 60 ) ) {
        wp_send_json_error( [ 'message' => __( 'Too many requests. Please slow down.', 'elementor-ultra-pro' ) ], 429 );
    }

    // 4. Sanitise
    $product_id = absint( $_POST['product_id'] ?? 0 );
    $qty        = cep_sanitize_int( (int) ( $_POST['qty'] ?? 1 ), 1, 99 );

    if ( ! $product_id ) {
        wp_send_json_error( [ 'message' => __( 'Invalid product.', 'elementor-ultra-pro' ) ], 400 );
    }

    // 5. Validate product exists and is purchasable
    $product = wc_get_product( $product_id );
    if ( ! $product || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
        wp_send_json_error( [ 'message' => __( 'This product is not available.', 'elementor-ultra-pro' ) ], 400 );
    }

    // 6. Add to cart
    $key = WC()->cart->add_to_cart( $product_id, $qty );

    if ( $key ) {
        wp_send_json_success( [
            'message'      => __( 'Added to cart!', 'elementor-ultra-pro' ),
            'cart_url'     => esc_url( wc_get_cart_url() ),
            'checkout_url' => esc_url( wc_get_checkout_url() ),
            'count'        => absint( WC()->cart->get_cart_contents_count() ),
            'total'        => wp_strip_all_tags( WC()->cart->get_cart_total() ),
        ] );
    } else {
        // WC sets wc_add_to_cart notices on failure
        $notice = wc_get_notices( 'error' );
        $msg    = ! empty( $notice[0]['notice'] ) ? wp_strip_all_tags( $notice[0]['notice'] ) : __( 'Could not add to cart.', 'elementor-ultra-pro' );
        wc_clear_notices();
        wp_send_json_error( [ 'message' => $msg ], 400 );
    }
}
