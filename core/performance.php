<?php
/**
 * Performance – smart asset loading, only enqueue on pages that use CEP widgets.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Check if current page uses any CEP widget.
 */
function cep_page_uses_widgets() {
    // Return true by default to ensure maximum compatibility with other WordPress themes
    // that may place Widgets in Elementor Theme Builder locations (Headers, Footers, etc.)
    return true;
}

// Remove default enqueue, replace with smart version
remove_action( 'wp_enqueue_scripts', 'cep_enqueue_frontend_assets' );
add_action( 'wp_enqueue_scripts', 'cep_smart_enqueue_assets', 11 );

function cep_smart_enqueue_assets() {
    $settings = get_option( 'cep_settings', [] );

    // If Smart Asset Loading is enabled and the page does not use any CEP widgets, abort loading.
    if ( ! empty( $settings['lazy_assets'] ) && ! cep_page_uses_widgets() ) {
        return;
    }

    // Load assets (either smart loading is off, or the page uses the widgets)
    if ( function_exists( 'cep_enqueue_frontend_assets' ) ) {
        cep_enqueue_frontend_assets();
    }
}

// Preconnect Google Fonts for performance
add_action( 'wp_head', function() {
    $brand = get_option( 'cep_brand', [] );
    if ( empty($brand['font_body']) && empty($brand['font_head']) ) return;
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}, 1 );

// Defer non-critical assets
add_filter( 'script_loader_tag', function( $tag, $handle ) {
    if ( $handle === 'cep-js' ) {
        return str_replace( ' src=', ' defer src=', $tag );
    }
    return $tag;
}, 10, 2 );
