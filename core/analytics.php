<?php
/**
 * Elementor Ultra Pro – Analytics Module  v5.0.0
 *
 * Security hardening:
 *  - Nonce verified on every AJAX call
 *  - widget_slug validated against known slugs (whitelist)
 *  - post_id verified as published post
 *  - Rate limit on impression tracking to prevent flood attacks
 *  - DB queries use $wpdb->prepare() exclusively
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ── Allowed widget slugs whitelist ──────────────────────────────────────────── */
function cep_get_known_widget_slugs(): array {
    static $slugs = null;
    if ( $slugs !== null ) return $slugs;
    $slugs = [];
    foreach ( glob( CEP_PATH . 'widgets/*.php' ) ?: [] as $f ) {
        $slugs[] = basename( $f, '.php' );
    }
    return $slugs;
}

/* ── AJAX: record impression ─────────────────────────────────────────────────── */
add_action( 'wp_ajax_cep_track_impression',        'cep_ajax_track_impression' );
add_action( 'wp_ajax_nopriv_cep_track_impression', 'cep_ajax_track_impression' );
function cep_ajax_track_impression(): void {
    check_ajax_referer( 'cep_nonce', 'nonce' );

    // Rate limit: max 60 impression pings per minute per IP (DDoS protection)
    if ( ! cep_rate_limit_check( 'cep_impression', 60, 60 ) ) {
        wp_send_json_success(); // silent pass – don't expose rate limit
        return;
    }

    $slug    = sanitize_key( wp_unslash( $_POST['widget'] ?? '' ) );
    $post_id = absint( $_POST['post_id'] ?? 0 );

    // Whitelist check
    if ( ! in_array( $slug, cep_get_known_widget_slugs(), true ) ) {
        wp_send_json_success();
        return;
    }

    // Validate post exists
    if ( $post_id && get_post_status( $post_id ) !== 'publish' ) {
        wp_send_json_success();
        return;
    }

    cep_upsert_analytics( $slug, $post_id, 'impressions' );
    wp_send_json_success();
}

/* ── AJAX: record click ──────────────────────────────────────────────────────── */
add_action( 'wp_ajax_cep_track_click',        'cep_ajax_track_click' );
add_action( 'wp_ajax_nopriv_cep_track_click', 'cep_ajax_track_click' );
function cep_ajax_track_click(): void {
    check_ajax_referer( 'cep_nonce', 'nonce' );

    if ( ! cep_rate_limit_check( 'cep_click', 60, 60 ) ) {
        wp_send_json_success();
        return;
    }

    $slug    = sanitize_key( wp_unslash( $_POST['widget'] ?? '' ) );
    $post_id = absint( $_POST['post_id'] ?? 0 );

    if ( ! in_array( $slug, cep_get_known_widget_slugs(), true ) ) {
        wp_send_json_success();
        return;
    }

    cep_upsert_analytics( $slug, $post_id, 'clicks' );
    wp_send_json_success();
}

/* ── Shared upsert helper ────────────────────────────────────────────────────── */
function cep_upsert_analytics( string $slug, int $post_id, string $column ): void {
    global $wpdb;
    $column = ( $column === 'clicks' ) ? 'clicks' : 'impressions'; // whitelist column
    $table  = $wpdb->prefix . 'cep_widget_analytics';
    $date   = current_time( 'Y-m-d' );

    $existing = $wpdb->get_var( $wpdb->prepare(
        "SELECT id FROM {$table} WHERE widget_slug = %s AND post_id = %d AND recorded_date = %s",
        $slug, $post_id, $date
    ) );

    if ( $existing ) {
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $wpdb->query( $wpdb->prepare(
            "UPDATE {$table} SET {$column} = {$column} + 1 WHERE id = %d",
            (int) $existing
        ) );
    } else {
        $wpdb->insert(
            $table,
            [
                'widget_slug'   => $slug,
                'post_id'       => $post_id,
                'impressions'   => $column === 'impressions' ? 1 : 0,
                'clicks'        => $column === 'clicks' ? 1 : 0,
                'recorded_date' => $date,
            ],
            [ '%s', '%d', '%d', '%d', '%s' ]
        );
    }
}

/* REST endpoint removed per user request */

/* ── Helper for dashboard ────────────────────────────────────────────────────── */
function cep_get_top_widgets( int $limit = 5 ): array {
    $cache_key = 'cep_top_widgets_' . $limit;
    $cached    = cep_cache_get( $cache_key, true );
    if ( $cached !== false ) return $cached;

    global $wpdb;
    $table = $wpdb->prefix . 'cep_widget_analytics';
    $from  = gmdate( 'Y-m-d', strtotime( '-30 days' ) );
    $limit = absint( $limit );

    $results = $wpdb->get_results(
        $wpdb->prepare(
            "SELECT widget_slug, SUM(impressions) AS total
             FROM   {$table}
             WHERE  recorded_date >= %s
             GROUP  BY widget_slug
             ORDER  BY total DESC
             LIMIT  %d",
            $from,
            $limit
        ),
        ARRAY_A
    ) ?: [];

    cep_cache_set( $cache_key, $results, true, 15 * MINUTE_IN_SECONDS );
    return $results;
}
