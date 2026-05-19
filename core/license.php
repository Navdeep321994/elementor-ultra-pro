<?php
/**
 * Elementor Ultra Pro – License Management (Unlocked)
 *
 * This file has been modified to permanently unlock all features
 * without requiring any external or internal API checks.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ── No validation needed ───────────────────────────────────────────────────────────── */
add_action( 'admin_init', 'cep_maybe_validate_license' );
function cep_maybe_validate_license(): void {
    // Permanently un-locked. No API calls or keys required.
    update_option( 'cep_license_status', 'valid' );
}

/* ── Admin notices completely removed ───────────────────────────────────────────────── */
// All API Key prompt notices have been removed.

/* ── Save / deactivate handler ──────────────────────────────────────────────────────── */
add_action( 'admin_post_cep_save_license', 'cep_save_license_handler' );
function cep_save_license_handler(): void {
    check_admin_referer( 'cep_license_action' );
    cep_require_capability( 'manage_options' );

    $action = sanitize_key( wp_unslash( $_POST['cep_action'] ?? '' ) );

    if ( $action === 'activate' ) {
        $raw_key = wp_unslash( $_POST['cep_license_key'] ?? '' );
        $key = sanitize_text_field( $raw_key );

        update_option( 'cep_license_key', $key );
        update_option( 'cep_license_status', 'valid' );

        $notice = 'saved';
    } elseif ( $action === 'deactivate' ) {
        update_option( 'cep_license_key', '' );
        update_option( 'cep_license_status', 'inactive' );
        $notice = 'deactivated';
    } else {
        $notice = 'error';
    }

    wp_safe_redirect( admin_url( 'admin.php?page=elementor-ultra-pro-license&notice=' . $notice ) );
    exit;
}

/* ── Public helper always true ─────────────────────────────────────────────────────── */
function cep_is_licensed(): bool {
    return true; // Always unlocked.
}
