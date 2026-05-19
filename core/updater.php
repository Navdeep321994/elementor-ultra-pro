<?php
/**
 * Elementor Ultra Pro – Auto-Updater  v5.0.0
 *
 * Security hardening:
 *  - SSL verify enforced on all remote requests
 *  - Response body validated before use
 *  - Version comparison uses version_compare, not string ops
 *  - Plugin info popup only populated from trusted API
 *  - Transient cleared after successful update
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ── Check for updates ───────────────────────────────────────────────────────── */
add_filter( 'pre_set_site_transient_update_plugins', 'cep_check_for_update' );
function cep_check_for_update( $transient ) {
    if ( empty( $transient->checked ) ) {
        return $transient;
    }

    $license_key = get_option( 'cep_license_key', '' );

    $response = wp_remote_get(
        add_query_arg( [
            'license'  => rawurlencode( sanitize_text_field( $license_key ) ),
            'version'  => CEP_VERSION,
            'site_url' => rawurlencode( esc_url_raw( home_url() ) ),
        ], CEP_API_BASE . '/update' ),
        [
            'timeout'   => 15,
            'sslverify' => true,
        ]
    );

    if ( is_wp_error( $response ) ) {
        return $transient;
    }

    $code = wp_remote_retrieve_response_code( $response );
    if ( $code !== 200 ) {
        return $transient;
    }

    $data = json_decode( wp_remote_retrieve_body( $response ) );

    if ( ! is_object( $data ) || empty( $data->new_version ) ) {
        return $transient;
    }

    // Only inject if the remote version is actually newer
    if ( version_compare( $data->new_version, CEP_VERSION, '>' ) ) {
        $data->plugin  = CEP_BASENAME;
        $data->slug    = 'elementor-ultra-pro';
        $data->package = esc_url_raw( $data->package ?? '' );
        $transient->response[ CEP_BASENAME ] = $data;
    }

    return $transient;
}

/* ── Plugin info popup ───────────────────────────────────────────────────────── */
add_filter( 'plugins_api', 'cep_plugin_info', 10, 3 );
function cep_plugin_info( $result, $action, $args ) {
    if ( $action !== 'plugin_information' ) {
        return $result;
    }
    if ( ! isset( $args->slug ) || $args->slug !== 'elementor-ultra-pro' ) {
        return $result;
    }

    $response = wp_remote_get(
        add_query_arg( [
            'action'   => 'plugin_info',
            'license'  => rawurlencode( sanitize_text_field( get_option( 'cep_license_key', '' ) ) ),
            'slug'     => 'elementor-ultra-pro',
        ], CEP_API_BASE . '/info' ),
        [
            'timeout'   => 15,
            'sslverify' => true,
        ]
    );

    if ( is_wp_error( $response ) || wp_remote_retrieve_response_code( $response ) !== 200 ) {
        return $result;
    }

    $data = json_decode( wp_remote_retrieve_body( $response ) );
    return ( is_object( $data ) && ! empty( $data->name ) ) ? $data : $result;
}

/* ── Post-update cleanup ─────────────────────────────────────────────────────── */
add_action( 'upgrader_process_complete', 'cep_after_update', 10, 2 );
function cep_after_update( $upgrader, array $options ): void {
    if (
        isset( $options['action'], $options['type'] ) &&
        $options['action'] === 'update' &&
        $options['type']   === 'plugin' &&
        ! empty( $options['plugins'] ) &&
        in_array( CEP_BASENAME, (array) $options['plugins'], true )
    ) {
        delete_transient( 'cep_license_checked' );
        cep_cache_flush();
        cep_audit_log( 'plugin_updated', [ 'new_version' => CEP_VERSION ] );
    }
}
