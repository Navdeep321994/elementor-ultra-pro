<?php
/**
 * White Label – rename plugin name, author, category, admin menu.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'admin_post_cep_save_white_label', 'cep_save_white_label' );
function cep_save_white_label() {
    check_admin_referer( 'cep_wl_action' );
    if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Unauthorized' );

    $wl = [
        'plugin_name'   => sanitize_text_field( wp_unslash( $_POST['wl_plugin_name']   ?? '' ) ),
        'plugin_author' => sanitize_text_field( wp_unslash( $_POST['wl_plugin_author'] ?? '' ) ),
        'menu_name'     => sanitize_text_field( wp_unslash( $_POST['wl_menu_name']     ?? '' ) ),
        'category_name' => sanitize_text_field( wp_unslash( $_POST['wl_category_name'] ?? '' ) ),
        'hide_from_plugins_list' => ! empty( $_POST['wl_hide'] ) ? '1' : '0',
    ];

    update_option( 'cep_white_label', $wl );
    wp_safe_redirect( admin_url( 'admin.php?page=elementor-ultra-pro-white-label&notice=saved' ) );
    exit;
}

// Hide plugin from plugins list
add_filter( 'all_plugins', 'cep_maybe_hide_plugin' );
function cep_maybe_hide_plugin( $plugins ) {
    $wl = get_option( 'cep_white_label', [] );
    if ( ! empty( $wl['hide_from_plugins_list'] ) && ! current_user_can( 'manage_network' ) ) {
        unset( $plugins[ CEP_BASENAME ] );
    }
    return $plugins;
}

// Rename plugin in list (when not hidden)
add_filter( 'all_plugins', 'cep_rename_plugin_in_list', 20 );
function cep_rename_plugin_in_list( $plugins ) {
    $wl = get_option( 'cep_white_label', [] );
    if ( isset( $plugins[ CEP_BASENAME ] ) ) {
        if ( ! empty( $wl['plugin_name'] ) )   $plugins[ CEP_BASENAME ]['Name']   = $wl['plugin_name'];
        if ( ! empty( $wl['plugin_author'] ) )  $plugins[ CEP_BASENAME ]['Author'] = $wl['plugin_author'];
    }
    return $plugins;
}

// Rename admin menu
add_action( 'admin_menu', 'cep_rename_admin_menu', 999 );
function cep_rename_admin_menu() {
    global $menu, $submenu;
    $wl = get_option( 'cep_white_label', [] );
    if ( empty( $wl['menu_name'] ) ) return;
    foreach ( $menu as $k => $item ) {
        if ( isset( $item[2] ) && $item[2] === 'elementor-ultra-pro' ) {
            $menu[$k][0] = esc_html( $wl['menu_name'] );
        }
    }
}
