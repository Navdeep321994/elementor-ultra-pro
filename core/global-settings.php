<?php
/**
 * Global Brand Settings – colours, fonts.
 * Saved to cep_brand option. CSS variables injected on frontend.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

// Handle brand settings save
add_action( 'admin_post_cep_save_brand', 'cep_save_brand_handler' );
function cep_save_brand_handler() {
    check_admin_referer( 'cep_brand_action' );
    if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Unauthorized' );

    $brand = [
        'primary'   => sanitize_hex_color( wp_unslash( $_POST['cep_primary']   ?? '' ) ) ?: '#6c63ff',
        'secondary' => sanitize_hex_color( wp_unslash( $_POST['cep_secondary'] ?? '' ) ) ?: '#1a1a2e',
        'accent'    => sanitize_hex_color( wp_unslash( $_POST['cep_accent']    ?? '' ) ) ?: '#f59e0b',
        'text'      => sanitize_hex_color( wp_unslash( $_POST['cep_text']      ?? '' ) ) ?: '#444444',
        'heading'   => sanitize_hex_color( wp_unslash( $_POST['cep_heading']   ?? '' ) ) ?: '#1a1a2e',
        'font_body' => sanitize_text_field( wp_unslash( $_POST['cep_font_body'] ?? '' ) ),
        'font_head' => sanitize_text_field( wp_unslash( $_POST['cep_font_head'] ?? '' ) ),
        // Dark mode overrides
        'dark_primary'  => sanitize_hex_color( wp_unslash( $_POST['cep_dark_primary']  ?? '' ) ) ?: '#a78bfa',
        'dark_bg'       => sanitize_hex_color( wp_unslash( $_POST['cep_dark_bg']       ?? '' ) ) ?: '#0f0f1a',
        'dark_text'     => sanitize_hex_color( wp_unslash( $_POST['cep_dark_text']     ?? '' ) ) ?: '#e0e0e0',
        'dark_heading'  => sanitize_hex_color( wp_unslash( $_POST['cep_dark_heading']  ?? '' ) ) ?: '#ffffff',
    ];

    // Multisite network-wide option
    if ( is_multisite() && ! empty( $_POST['cep_network_brand'] ) && current_user_can( 'manage_network_options' ) ) {
        update_site_option( 'cep_brand', $brand );
    }

    update_option( 'cep_brand', $brand );
    wp_safe_redirect( admin_url( 'admin.php?page=elementor-ultra-pro-brand&notice=saved' ) );
    exit;
}

/**
 * Helper: get brand colour with fallback.
 */
function cep_brand( $key, $fallback = '' ) {
    // Network option takes precedence on multisite
    $net   = is_multisite() ? get_site_option( 'cep_brand', [] ) : [];
    $local = get_option( 'cep_brand', [] );
    $brand = array_merge( $local, $net );
    return $brand[ $key ] ?? $fallback;
}

/**
 * AJAX: search Google Fonts list.
 */
add_action( 'wp_ajax_cep_search_fonts', 'cep_ajax_search_fonts' );
function cep_ajax_search_fonts() {
    check_ajax_referer( 'cep_fonts_nonce', 'nonce' );
    $q = sanitize_text_field( wp_unslash( $_POST['q'] ?? '' ) );

    // Static popular font list (no API key needed)
    $fonts = [ 'Inter','Roboto','Open Sans','Lato','Poppins','Montserrat','Nunito',
               'Raleway','Oswald','Playfair Display','Merriweather','Ubuntu','Rubik',
               'Source Sans Pro','Noto Sans','Fira Sans','Mukta','Titillium Web',
               'Work Sans','Quicksand','Josefin Sans','Exo 2','Comfortaa','Pacifico',
               'Dancing Script','Lobster','Abril Fatface','Bebas Neue','Anton' ];

    if ( $q ) {
        $fonts = array_values( array_filter( $fonts, fn($f) => stripos($f,$q) !== false ) );
    }

    wp_send_json_success( array_slice( $fonts, 0, 20 ) );
}
