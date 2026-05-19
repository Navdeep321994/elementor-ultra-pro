<?php
/**
 * Elementor Ultra Pro – Uninstall Handler
 *
 * Runs when the plugin is deleted (not just deactivated).
 * Only removes data if "Remove data on uninstall" is enabled in settings.
 *
 * Security:
 *  - Only runs via WordPress uninstall mechanism (WP_UNINSTALL_PLUGIN defined)
 *  - Checks delete_plugins capability via WordPress internals
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit; // Prevent direct access
}

// Option keys owned by Elementor Ultra Pro
$options = [
    'cep_settings',
    'cep_brand',
    'cep_white_label',
    'cep_license_key',
    'cep_license_status',
    'cep_license_expires',
    'cep_audit_log',
    'cep_network_settings',
];

// Transients
$transients = [
    'cep_license_checked',
];

// Check if user opted in to full data removal
$settings = get_option( 'cep_settings', [] );
if ( empty( $settings['remove_on_uninstall'] ) ) {
    // Soft uninstall – only remove transients, keep settings
    foreach ( $transients as $t ) {
        delete_transient( $t );
    }
    return;
}

// ── Full removal ───────────────────────────────────────────────────────────────
foreach ( $options as $option ) {
    delete_option( $option );
}

foreach ( $transients as $t ) {
    delete_transient( $t );
}

// Remove analytics DB table
global $wpdb;
$wpdb->query( "DROP TABLE IF EXISTS `{$wpdb->prefix}cep_widget_analytics`" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery

// Multisite: remove from all blogs
if ( is_multisite() ) {
    $sites = get_sites( [ 'fields' => 'ids', 'number' => 0 ] );
    foreach ( $sites as $blog_id ) {
        switch_to_blog( $blog_id );
        foreach ( $options as $option ) {
            delete_option( $option );
        }
        foreach ( $transients as $t ) {
            delete_transient( $t );
        }
        restore_current_blog();
    }
    // Network options
    delete_site_option( 'cep_brand' );
    delete_site_option( 'cep_network_settings' );
}

// Remove widget preset CPT posts
$posts = get_posts( [ 'post_type' => 'cep_preset', 'posts_per_page' => -1, 'post_status' => 'any' ] );
foreach ( $posts as $post ) {
    wp_delete_post( $post->ID, true );
}
