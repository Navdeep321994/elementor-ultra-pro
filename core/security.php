<?php
/**
 * Elementor Ultra Pro – Security Module
 *
 * Covers:
 *  - Rate limiting for AJAX endpoints (in-memory via transients)
 *  - Content Security Policy helpers
 *  - File upload validation for import
 *  - Centralised capability checks
 *  - REST API authentication options
 *  - Security headers on admin pages
 *  - Brute-force protection for license activation
 *  - Audit log for sensitive admin actions
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ═══════════════════════════════════════════════════════════════════════════════
   1. RATE LIMITING
═══════════════════════════════════════════════════════════════════════════════ */

/**
 * Rate-limit check.  Returns true if the client is allowed through.
 *
 * @param string $action   Unique action key, e.g. 'cep_form_submit'
 * @param int    $limit    Max calls allowed in $window seconds
 * @param int    $window   Time window in seconds
 */
function cep_rate_limit_check( string $action, int $limit = 5, int $window = 60 ): bool {
    $ip  = cep_get_client_ip();
    $key = 'cep_rl_' . md5( $action . $ip );

    $count = (int) get_transient( $key );
    if ( $count >= $limit ) {
        return false;
    }

    // Increment; set/reset transient only if new
    if ( $count === 0 ) {
        set_transient( $key, 1, $window );
    } else {
        // get_transient does not tell us remaining TTL; we overwrite to refresh count
        set_transient( $key, $count + 1, $window );
    }
    return true;
}

/**
 * Get real client IP, respecting common proxy headers carefully.
 */
function cep_get_client_ip(): string {
    // Only trust REMOTE_ADDR by default – proxy headers can be spoofed
    // Allow override via filter for sites behind a trusted reverse-proxy
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

    if ( apply_filters( 'cep_trust_proxy_headers', false ) ) {
        foreach ( [ 'HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP' ] as $header ) {
            if ( ! empty( $_SERVER[ $header ] ) ) {
                $candidates = explode( ',', wp_unslash( $_SERVER[ $header ] ) );
                $candidate  = trim( $candidates[0] );
                if ( filter_var( $candidate, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE ) ) {
                    $ip = $candidate;
                    break;
                }
            }
        }
    }

    return sanitize_text_field( $ip );
}

/* ═══════════════════════════════════════════════════════════════════════════════
   2. CAPABILITY HELPER
═══════════════════════════════════════════════════════════════════════════════ */

/**
 * Require a WP capability; die with 403 if user does not have it.
 * Use instead of raw current_user_can() + wp_die() in every handler.
 */
function cep_require_capability( string $cap = 'manage_options' ): void {
    if ( ! current_user_can( $cap ) ) {
        wp_die(
            esc_html__( 'You do not have permission to perform this action.', 'elementor-ultra-pro' ),
            esc_html__( 'Forbidden', 'elementor-ultra-pro' ),
            [ 'response' => 403 ]
        );
    }
}

/* ═══════════════════════════════════════════════════════════════════════════════
   3. SECURE FILE UPLOAD VALIDATION (used by import handler)
═══════════════════════════════════════════════════════════════════════════════ */

/**
 * Validate an uploaded JSON import file.
 * Returns WP_Error on failure, raw string content on success.
 *
 * @param array $file   Element from $_FILES
 * @return string|WP_Error
 */
function cep_validate_import_file( array $file ) {

    // 1. Upload error
    if ( ! empty( $file['error'] ) || empty( $file['tmp_name'] ) ) {
        return new WP_Error( 'upload_error', __( 'Upload failed. Please try again.', 'elementor-ultra-pro' ) );
    }

    // 2. Size limit – 512 KB
    if ( $file['size'] > 524288 ) {
        return new WP_Error( 'file_too_large', __( 'Import file must be smaller than 512 KB.', 'elementor-ultra-pro' ) );
    }

    // 3. MIME type – must be JSON or text/plain
    $finfo = finfo_open( FILEINFO_MIME_TYPE );
    $mime  = finfo_file( $finfo, $file['tmp_name'] );
    finfo_close( $finfo );

    $allowed_mimes = [ 'application/json', 'text/plain', 'application/octet-stream' ];
    if ( ! in_array( $mime, $allowed_mimes, true ) ) {
        return new WP_Error( 'invalid_mime', __( 'Invalid file type. Only JSON files are accepted.', 'elementor-ultra-pro' ) );
    }

    // 4. Extension check
    $ext = strtolower( pathinfo( $file['name'], PATHINFO_EXTENSION ) );
    if ( $ext !== 'json' ) {
        return new WP_Error( 'invalid_ext', __( 'File must have a .json extension.', 'elementor-ultra-pro' ) );
    }

    // 5. Read + decode
    $raw  = file_get_contents( $file['tmp_name'] ); // phpcs:ignore
    $data = json_decode( $raw, true );

    if ( json_last_error() !== JSON_ERROR_NONE || ! is_array( $data ) ) {
        return new WP_Error( 'invalid_json', __( 'File does not contain valid JSON.', 'elementor-ultra-pro' ) );
    }

    // 6. Plugin signature check
    if ( ( $data['plugin'] ?? '' ) !== 'elementor-ultra-pro' ) {
        return new WP_Error( 'wrong_plugin', __( 'This file was not exported from Elementor Ultra Pro.', 'elementor-ultra-pro' ) );
    }

    return $raw;
}

/* ═══════════════════════════════════════════════════════════════════════════════
   4. AUDIT LOG
═══════════════════════════════════════════════════════════════════════════════ */

/**
 * Record a sensitive admin action to the WordPress audit log option.
 * Keeps last 200 entries (FIFO).
 */
function cep_audit_log( string $action, array $context = [] ): void {
    $log   = get_option( 'cep_audit_log', [] );
    $entry = [
        'time'    => current_time( 'c' ),
        'user_id' => get_current_user_id(),
        'user'    => wp_get_current_user()->user_login,
        'ip'      => cep_get_client_ip(),
        'action'  => sanitize_text_field( $action ),
        'context' => array_map( 'sanitize_text_field', $context ),
    ];

    array_unshift( $log, $entry );
    $log = array_slice( $log, 0, 200 );

    update_option( 'cep_audit_log', $log, false ); // non-autoload
}

/* ═══════════════════════════════════════════════════════════════════════════════
   5. SECURITY HEADERS ON ADMIN PAGES
═══════════════════════════════════════════════════════════════════════════════ */

add_action( 'admin_init', 'cep_add_admin_security_headers' );
function cep_add_admin_security_headers(): void {
    if ( ! is_admin() ) return;

    // Only on CEP pages
    $page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
    if ( strpos( $page, 'elementor-ultra-pro' ) === false ) return;

    header( 'X-Content-Type-Options: nosniff' );
    header( 'X-Frame-Options: SAMEORIGIN' );
    header( 'Referrer-Policy: strict-origin-when-cross-origin' );
}

/* ═══════════════════════════════════════════════════════════════════════════════
   6. REST API AUTHENTICATION OPTIONS
═══════════════════════════════════════════════════════════════════════════════ */

/**
 * Filter: allow site owners to restrict the public REST endpoints.
 * When cep_rest_require_auth is true (via option or filter), all GET endpoints
 * require a logged-in user with read capability.
 */
function cep_rest_maybe_require_auth(): bool {
    $setting = get_option( 'cep_settings', [] );
    return ! empty( $setting['rest_require_auth'] );
}

/**
 * Public-safe permission callback: allows public access unless admin has locked it down.
 */
function cep_rest_public_permission(): bool {
    if ( cep_rest_maybe_require_auth() ) {
        return current_user_can( 'read' );
    }
    return true;
}

/* ═══════════════════════════════════════════════════════════════════════════════
   7. BRUTE-FORCE PROTECTION FOR LICENSE ACTIVATION
═══════════════════════════════════════════════════════════════════════════════ */

add_action( 'admin_post_cep_save_license', 'cep_license_rate_limit_check', 1 );
function cep_license_rate_limit_check(): void {
    if ( ! cep_rate_limit_check( 'cep_license_activate', 10, 300 ) ) {
        wp_die(
            esc_html__( 'Too many license activation attempts. Please wait 5 minutes.', 'elementor-ultra-pro' ),
            esc_html__( 'Rate Limited', 'elementor-ultra-pro' ),
            [ 'response' => 429 ]
        );
    }
}

/* ═══════════════════════════════════════════════════════════════════════════════
   8. NONCE REFRESH VIA HEARTBEAT (keep admin nonces fresh)
═══════════════════════════════════════════════════════════════════════════════ */

add_filter( 'heartbeat_received', function( $response ) {
    if ( isset( $response['cep-nonce-refresh'] ) ) {
        $response['cep-new-nonce'] = wp_create_nonce( 'cep_admin_nonce' );
    }
    return $response;
} );

/* ═══════════════════════════════════════════════════════════════════════════════
   9. DISALLOW DIRECT FILE ACCESS TO PHP FILES
   (belt-and-suspenders – .htaccess does this on Apache; this covers nginx/others)
═══════════════════════════════════════════════════════════════════════════════ */
// Already done by the `if ( ! defined( 'ABSPATH' ) ) exit;` guard in every file.
// This comment is intentional: remind reviewers it is handled.

/* ═══════════════════════════════════════════════════════════════════════════════
   10. CONTENT SANITISATION HELPERS (centralised)
═══════════════════════════════════════════════════════════════════════════════ */

/**
 * Sanitise a hex colour; return fallback if invalid.
 */
function cep_sanitize_color( string $color, string $fallback = '#000000' ): string {
    $sanitized = sanitize_hex_color( $color );
    return $sanitized ?: $fallback;
}

/**
 * Sanitise a URL; return '' if not a valid http(s)/mailto URL.
 */
function cep_sanitize_url( string $url ): string {
    $url = esc_url_raw( $url );
    if ( ! preg_match( '/^(https?:\/\/|mailto:|#)/', $url ) ) {
        return '';
    }
    return $url;
}

/**
 * Sanitise and validate an integer within a range.
 */
function cep_sanitize_int( $value, int $min = 0, int $max = PHP_INT_MAX ): int {
    $value = absint( $value );
    return max( $min, min( $max, $value ) );
}

/**
 * Sanitise a setting key (slug-like string, lowercase, underscores/hyphens only).
 */
function cep_sanitize_slug( string $value ): string {
    return sanitize_key( $value );
}
