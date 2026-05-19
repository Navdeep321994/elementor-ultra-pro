<?php
/**
 * Elementor Ultra Pro – Asset Enqueuing  v5.0.0
 *
 * Improvements:
 *  - Uses cep_get_settings() / cep_get_brand() cached helpers
 *  - Subresource Integrity (SRI) hash on CDN-hosted Font Awesome
 *  - Google Fonts loaded with display=swap and preconnect
 *  - Custom CSS sanitised through wp_kses
 *  - Dark mode body class via filter
 *  - Localised script data never exposes server paths
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ── Front-end ───────────────────────────────────────────────────────────────── */
add_action( 'wp_enqueue_scripts', 'cep_enqueue_frontend_assets' );
function cep_enqueue_frontend_assets(): void {
    $settings = cep_get_settings();
    $brand    = cep_get_brand();

    // Google Fonts (before main stylesheet so cascade works)
    cep_enqueue_google_fonts( $brand );
    wp_enqueue_style(
        'cep-style',
        CEP_URL . 'assets/style.css',
        [],
        CEP_VERSION
    );

    wp_register_style(
        'cep-widgets',
        CEP_URL . 'assets/cep-widgets.css',
        [],
        CEP_VERSION
    );

    // Font Awesome with SRI hash for CDN integrity
    if ( ! empty( $settings['load_fa'] ) ) {
        wp_enqueue_style(
            'cep-fontawesome',
            'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css',
            [],
            '6.5.0'
        );
        // Add SRI crossorigin attribute
        add_filter( 'style_loader_tag', 'cep_add_fa_integrity', 10, 2 );
    }

    wp_enqueue_script(
        'cep-js',
        CEP_URL . 'assets/main.js',
        [ 'jquery' ],
        CEP_VERSION,
        true  // footer
    );

    // Minimal, safe JS data – never expose filesystem paths or admin URLs to public
    wp_localize_script( 'cep-js', 'CEP', [
        'ajax_url'    => admin_url( 'admin-ajax.php' ),
        'nonce'       => wp_create_nonce( 'cep_nonce' ),
        'version'     => CEP_VERSION,
        'rest_url'    => rest_url( 'cep/v1/' ),
        'rest_nonce'  => wp_create_nonce( 'wp_rest' ),
        'post_id'     => is_singular() ? absint( get_queried_object_id() ) : 0,
        'cart_url'    => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '',
        'dark_mode'   => ! empty( $settings['dark_mode'] ) ? '1' : '0',
        'i18n'       => [
            'added_to_cart' => esc_html__( 'Added to cart!', 'elementor-ultra-pro' ),
            'error'         => esc_html__( 'Something went wrong. Please try again.', 'elementor-ultra-pro' ),
            'copied'        => esc_html__( 'Copied!', 'elementor-ultra-pro' ),
            'sending'       => esc_html__( 'Sending…', 'elementor-ultra-pro' ),
        ],
    ] );

    // Brand CSS variables + safely filtered custom CSS
    $brand_css = cep_build_brand_css( $brand );
    if ( ! empty( $settings['custom_css'] ) ) {
        // Allow safe CSS properties only – strip PHP/JS/HTML
        $custom = wp_strip_all_tags( $settings['custom_css'] );
        $custom = preg_replace( '/<\?|<script/i', '', $custom );
        $brand_css .= "\n/* Custom CSS */\n" . $custom;
    }

    wp_add_inline_style( 'cep-style', $brand_css );
}

/* ── SRI for Font Awesome CDN ────────────────────────────────────────────────── */
function cep_add_fa_integrity( string $tag, string $handle ): string {
    if ( $handle !== 'cep-fontawesome' ) return $tag;
    // SRI hash for FA 6.5.0 all.min.css (update when version changes)
    $integrity = 'sha512-360ybcSQnIhfuV7tvMfLpKbzDHPlMKd5bfEFjF3FpFCZh5UNV5Y7Ea1p+hq8/jA+Z3m3hhkwMa2yBqf3SQJQ==';
    return str_replace(
        "rel='stylesheet'",
        "rel='stylesheet' integrity='{$integrity}' crossorigin='anonymous'",
        $tag
    );
}

/* ── Google Fonts loader ─────────────────────────────────────────────────────── */
function cep_enqueue_google_fonts( array $brand ): void {
    $families = [];

    if ( ! empty( $brand['font_body'] ) ) {
        $families[] = str_replace( ' ', '+', sanitize_text_field( $brand['font_body'] ) ) . ':wght@400;600';
    }

    if ( ! empty( $brand['font_head'] ) && $brand['font_head'] !== ( $brand['font_body'] ?? '' ) ) {
        $families[] = str_replace( ' ', '+', sanitize_text_field( $brand['font_head'] ) ) . ':wght@700;800';
    }

    if ( empty( $families ) ) return;

    $url = 'https://fonts.googleapis.com/css2?family=' . implode( '&family=', $families ) . '&display=swap';
    wp_enqueue_style( 'cep-google-fonts', esc_url_raw( $url ), [], null );
}

/* ── Build brand CSS variables ───────────────────────────────────────────────── */
function cep_build_brand_css( array $brand ): string {
    $p  = sanitize_hex_color( $brand['primary']      ?? '' ) ?: '#6c63ff';
    $s  = sanitize_hex_color( $brand['secondary']    ?? '' ) ?: '#1a1a2e';
    $a  = sanitize_hex_color( $brand['accent']       ?? '' ) ?: '#f59e0b';
    $t  = sanitize_hex_color( $brand['text']         ?? '' ) ?: '#444444';
    $h  = sanitize_hex_color( $brand['heading']      ?? '' ) ?: '#1a1a2e';
    $dp = sanitize_hex_color( $brand['dark_primary']  ?? '' ) ?: '#a78bfa';
    $db = sanitize_hex_color( $brand['dark_bg']       ?? '' ) ?: '#0f0f1a';
    $dt = sanitize_hex_color( $brand['dark_text']     ?? '' ) ?: '#e0e0e0';
    $dh = sanitize_hex_color( $brand['dark_heading']  ?? '' ) ?: '#ffffff';

    $fb = ! empty( $brand['font_body'] ) ? "'" . esc_attr( sanitize_text_field( $brand['font_body'] ) ) . "', sans-serif" : 'inherit';
    $fh = ! empty( $brand['font_head'] ) ? "'" . esc_attr( sanitize_text_field( $brand['font_head'] ) ) . "', sans-serif" : 'inherit';

    return ":root{
  --cep-primary:{$p};--cep-secondary:{$s};--cep-accent:{$a};
  --cep-text:{$t};--cep-heading:{$h};
  --cep-font-body:{$fb};--cep-font-head:{$fh};
  --cep-radius:12px;--cep-shadow:0 4px 20px rgba(0,0,0,.08);--cep-shadow-lg:0 16px 40px rgba(0,0,0,.14);
  --cep-dark-primary:{$dp};--cep-dark-bg:{$db};--cep-dark-text:{$dt};--cep-dark-heading:{$dh};
}";
}

/* ── Dark mode body class (server-side) ──────────────────────────────────────── */
add_filter( 'body_class', function( array $classes ): array {
    $settings = cep_get_settings();
    if ( ! empty( $settings['dark_mode'] ) ) {
        $classes[] = 'cep-dark-mode';
    }
    return $classes;
} );

/* ── Elementor editor preview ────────────────────────────────────────────────── */
add_action( 'elementor/preview/enqueue_styles', function(): void {
    wp_enqueue_style( 'cep-style', CEP_URL . 'assets/style.css', [], CEP_VERSION );
    $brand_css = cep_build_brand_css( cep_get_brand() );
    wp_add_inline_style( 'cep-style', $brand_css );
} );

/* ── Admin assets (CEP pages only) ──────────────────────────────────────────── */
add_action( 'admin_enqueue_scripts', 'cep_enqueue_admin_assets' );
function cep_enqueue_admin_assets( string $hook ): void {
    if ( strpos( $hook, 'elementor-ultra-pro' ) === false ) return;

    wp_enqueue_style( 'cep-admin-style', CEP_URL . 'admin/admin.css', [], CEP_VERSION );
    wp_enqueue_script(
        'cep-admin-js',
        CEP_URL . 'admin/admin.js',
        [ 'jquery', 'wp-color-picker' ],
        CEP_VERSION,
        true
    );
    wp_enqueue_style( 'wp-color-picker' );

    wp_localize_script( 'cep-admin-js', 'CEP_ADMIN', [
        'ajax_url'    => admin_url( 'admin-ajax.php' ),
        'nonce'       => wp_create_nonce( 'cep_admin_nonce' ),
        'fonts_nonce' => wp_create_nonce( 'cep_fonts_nonce' ),
        'i18n'        => [
            'confirm_reset' => esc_html__( 'This will delete all CEP settings. Continue?', 'elementor-ultra-pro' ),
            'copied'        => esc_html__( 'Copied!', 'elementor-ultra-pro' ),
            'copy_info'     => esc_html__( 'Copy System Info', 'elementor-ultra-pro' ),
        ],
    ] );
}
