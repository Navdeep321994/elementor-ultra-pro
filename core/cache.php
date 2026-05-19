<?php
/**
 * Elementor Ultra Pro – Caching Layer
 *
 * Wraps expensive DB/API calls in WP Object Cache (in-memory per request)
 * and optional persistent transient cache.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'CEP_CACHE_GROUP',  'cep_ultimate' );
define( 'CEP_CACHE_TTL',    HOUR_IN_SECONDS );

// ── Generic get/set ───────────────────────────────────────────────────────────

/**
 * Get a cached value.
 *
 * @param string $key
 * @param bool   $persistent  Use transients (survives page loads), else object cache only.
 * @return mixed|false
 */
function cep_cache_get( string $key, bool $persistent = false ) {
    $found  = false;
    $cached = wp_cache_get( $key, CEP_CACHE_GROUP, false, $found );
    if ( $found ) return $cached;

    if ( $persistent ) {
        $transient = get_transient( 'cep_cache_' . md5( $key ) );
        if ( $transient !== false ) {
            // Warm the object cache
            wp_cache_set( $key, $transient, CEP_CACHE_GROUP, CEP_CACHE_TTL );
            return $transient;
        }
    }

    return false;
}

/**
 * Set a cached value.
 *
 * @param string $key
 * @param mixed  $value
 * @param bool   $persistent
 * @param int    $ttl         TTL in seconds (default: 1 hour)
 */
function cep_cache_set( string $key, $value, bool $persistent = false, int $ttl = CEP_CACHE_TTL ): void {
    wp_cache_set( $key, $value, CEP_CACHE_GROUP, $ttl );
    if ( $persistent ) {
        set_transient( 'cep_cache_' . md5( $key ), $value, $ttl );
    }
}

/**
 * Delete a cached value.
 */
function cep_cache_delete( string $key, bool $persistent = false ): void {
    wp_cache_delete( $key, CEP_CACHE_GROUP );
    if ( $persistent ) {
        delete_transient( 'cep_cache_' . md5( $key ) );
    }
}

/**
 * Flush all CEP transient caches (called on settings save).
 */
function cep_cache_flush(): void {
    if ( function_exists( 'wp_cache_flush_group' ) ) {
        wp_cache_flush_group( CEP_CACHE_GROUP );
    }
    // Remove known transients
    foreach ( [
        'cep_license_checked',
        'cep_cache_' . md5( 'cep_brand' ),
        'cep_cache_' . md5( 'cep_settings' ),
        'cep_cache_' . md5( 'cep_top_widgets' ),
    ] as $transient ) {
        delete_transient( $transient );
    }
}

// ── Cached wrappers for hot options ──────────────────────────────────────────

function cep_get_settings(): array {
    $cached = cep_cache_get( 'cep_settings' );
    if ( $cached !== false ) return (array) $cached;
    $val = get_option( 'cep_settings', [] );
    cep_cache_set( 'cep_settings', $val );
    return $val;
}

function cep_get_brand(): array {
    $cached = cep_cache_get( 'cep_brand' );
    if ( $cached !== false ) return (array) $cached;
    $val = get_option( 'cep_brand', [] );
    cep_cache_set( 'cep_brand', $val );
    return $val;
}

// Flush cache when relevant options change
add_action( 'updated_option', function( $option ) {
    if ( in_array( $option, [ 'cep_settings', 'cep_brand', 'cep_white_label' ], true ) ) {
        cep_cache_flush();
    }
} );
