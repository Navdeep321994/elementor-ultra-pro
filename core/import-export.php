<?php
/**
 * Elementor Ultra Pro – Import / Export
 *
 * Security hardening v5:
 *  - File validated by MIME, extension, size, JSON structure AND plugin signature
 *  - Imported values individually sanitised before writing to DB
 *  - Uses cep_validate_import_file() from security.php
 *  - Audit log entry on every import/export
 *  - Nonce + capability checked on every handler
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ── EXPORT ──────────────────────────────────────────────────────────────────── */
add_action( 'admin_post_cep_export_settings', 'cep_export_settings' );
function cep_export_settings(): void {
    check_admin_referer( 'cep_export_action' );
    cep_require_capability( 'manage_options' );

    $data = [
        'plugin'      => 'elementor-ultra-pro',
        'version'     => CEP_VERSION,
        'exported_at' => current_time( 'c' ),
        'exported_by' => wp_get_current_user()->user_login,
        'settings'    => get_option( 'cep_settings', [] ),
        'brand'       => get_option( 'cep_brand', [] ),
        'white_label' => get_option( 'cep_white_label', [] ),
        // Do NOT export license key – security risk
    ];

    // Allow third-parties to add extra export data
    $data = cep_apply_filters( 'export_data', $data );

    cep_audit_log( 'settings_exported', [ 'version' => CEP_VERSION ] );

    $filename = 'elementor-ultra-pro-' . sanitize_file_name( home_url( '', 'host' ) ) . '-' . date( 'Y-m-d' ) . '.json';

    // Disable caching
    nocache_headers();
    header( 'Content-Type: application/json; charset=utf-8' );
    header( 'Content-Disposition: attachment; filename="' . $filename . '"' );

    // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    echo wp_json_encode( $data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES );
    exit;
}

/* ── IMPORT ──────────────────────────────────────────────────────────────────── */
add_action( 'admin_post_cep_import_settings', 'cep_import_settings' );
function cep_import_settings(): void {
    check_admin_referer( 'cep_import_action' );
    cep_require_capability( 'manage_options' );

    // Validate upload
    $file = $_FILES['cep_import_file'] ?? [];
    $raw  = cep_validate_import_file( $file );

    if ( is_wp_error( $raw ) ) {
        wp_safe_redirect( add_query_arg( [
            'page'   => 'elementor-ultra-pro-tools',
            'notice' => 'import_error',
            'msg'    => urlencode( $raw->get_error_message() ),
        ], admin_url( 'admin.php' ) ) );
        exit;
    }

    $data = json_decode( $raw, true );

    // Allow third-parties to modify import data before it's applied
    $data = cep_apply_filters( 'import_data', $data );

    // Sanitise and write each section individually
    if ( ! empty( $data['settings'] ) && is_array( $data['settings'] ) ) {
        $settings = cep_sanitize_settings_array( $data['settings'] );
        update_option( 'cep_settings', $settings );
    }

    if ( ! empty( $data['brand'] ) && is_array( $data['brand'] ) ) {
        $brand = cep_sanitize_brand_array( $data['brand'] );
        update_option( 'cep_brand', $brand );
    }

    if ( ! empty( $data['white_label'] ) && is_array( $data['white_label'] ) ) {
        $wl = cep_sanitize_white_label_array( $data['white_label'] );
        update_option( 'cep_white_label', $wl );
    }

    cep_cache_flush();
    cep_audit_log( 'settings_imported', [ 'from_version' => $data['version'] ?? 'unknown' ] );

    wp_safe_redirect( admin_url( 'admin.php?page=elementor-ultra-pro-tools&notice=imported' ) );
    exit;
}

/* ── Per-field sanitisers for imported data ──────────────────────────────────── */

function cep_sanitize_settings_array( array $raw ): array {
    $old = get_option( 'cep_settings', [] );
    return array_merge( $old, [
        'disable_widgets'     => array_map( 'sanitize_key', (array) ( $raw['disable_widgets'] ?? [] ) ),
        'load_fa'             => ! empty( $raw['load_fa'] ) ? '1' : '0',
        'custom_css'          => wp_strip_all_tags( $raw['custom_css'] ?? '' ),
        'dark_mode'           => ! empty( $raw['dark_mode'] ) ? '1' : '0',
        'lazy_assets'         => ! empty( $raw['lazy_assets'] ) ? '1' : '0',
        'rest_require_auth'   => ! empty( $raw['rest_require_auth'] ) ? '1' : '0',
        'remove_on_uninstall' => ! empty( $raw['remove_on_uninstall'] ) ? '1' : '0',
    ] );
}

function cep_sanitize_brand_array( array $raw ): array {
    $color_keys = [ 'primary','secondary','accent','text','heading','dark_primary','dark_bg','dark_text','dark_heading' ];
    $result     = [];
    foreach ( $color_keys as $key ) {
        $result[ $key ] = sanitize_hex_color( $raw[ $key ] ?? '' ) ?: '';
    }
    $result['font_body'] = sanitize_text_field( $raw['font_body'] ?? '' );
    $result['font_head'] = sanitize_text_field( $raw['font_head'] ?? '' );
    return $result;
}

function cep_sanitize_white_label_array( array $raw ): array {
    return [
        'plugin_name'           => sanitize_text_field( $raw['plugin_name']   ?? '' ),
        'plugin_author'         => sanitize_text_field( $raw['plugin_author'] ?? '' ),
        'menu_name'             => sanitize_text_field( $raw['menu_name']     ?? '' ),
        'category_name'         => sanitize_text_field( $raw['category_name'] ?? '' ),
        'hide_from_plugins_list'=> ! empty( $raw['hide_from_plugins_list'] ) ? '1' : '0',
    ];
}
