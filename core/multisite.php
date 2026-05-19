<?php
/**
 * Multisite – network admin settings page.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! is_multisite() ) return;

add_action( 'network_admin_menu', 'cep_network_admin_menu' );
function cep_network_admin_menu() {
    add_menu_page(
        esc_html__( 'Elementor Ultra Pro Network', 'elementor-ultra-pro' ),
        esc_html__( 'Elementor Ultra Pro', 'elementor-ultra-pro' ),
        'manage_network_options',
        'elementor-ultra-pro-network',
        'cep_network_settings_page',
        'dashicons-superhero',
        58
    );
}

add_action( 'network_admin_edit_cep_network_settings', 'cep_save_network_settings' );
function cep_save_network_settings() {
    check_admin_referer( 'cep_network_action' );
    if ( ! current_user_can( 'manage_network_options' ) ) wp_die( 'Unauthorized' );

    $net_settings = [
        'force_brand'         => ! empty( $_POST['cep_force_brand'] ) ? '1' : '0',
        'disable_white_label' => ! empty( $_POST['cep_disable_wl'] ) ? '1' : '0',
        'network_license'     => sanitize_text_field( wp_unslash( $_POST['cep_network_license'] ?? '' ) ),
    ];

    update_site_option( 'cep_network_settings', $net_settings );
    wp_safe_redirect( network_admin_url( 'admin.php?page=elementor-ultra-pro-network&updated=1' ) );
    exit;
}

function cep_network_settings_page() {
    $ns = get_site_option( 'cep_network_settings', [] );
    if ( isset( $_GET['updated'] ) ) echo '<div class="notice notice-success"><p>' . esc_html__( 'Network settings saved.', 'elementor-ultra-pro' ) . '</p></div>';
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Elementor Ultra Pro – Network Settings', 'elementor-ultra-pro' ); ?></h1>
        <form method="post" action="<?php echo esc_url( network_admin_url( 'edit.php?action=cep_network_settings' ) ); ?>">
            <?php wp_nonce_field( 'cep_network_action' ); ?>
            <table class="form-table">
                <tr>
                    <th><?php esc_html_e( 'Force Network Brand Colours', 'elementor-ultra-pro' ); ?></th>
                    <td>
                        <input type="checkbox" name="cep_force_brand" value="1" <?php checked( ! empty( $ns['force_brand'] ) ); ?> />
                        <label><?php esc_html_e( 'Override per-site brand colours with network-level brand', 'elementor-ultra-pro' ); ?></label>
                    </td>
                </tr>
                <tr>
                    <th><?php esc_html_e( 'Disable White-Label on Sub-sites', 'elementor-ultra-pro' ); ?></th>
                    <td>
                        <input type="checkbox" name="cep_disable_wl" value="1" <?php checked( ! empty( $ns['disable_white_label'] ) ); ?> />
                    </td>
                </tr>
                <tr>
                    <th><?php esc_html_e( 'Network License Key', 'elementor-ultra-pro' ); ?></th>
                    <td>
                        <input type="text" name="cep_network_license" style="width:320px;"
                               value="<?php echo esc_attr( $ns['network_license'] ?? '' ); ?>" placeholder="XXXX-XXXX-XXXX-XXXX" />
                        <p class="description"><?php esc_html_e( 'Applied to all sites on this network.', 'elementor-ultra-pro' ); ?></p>
                    </td>
                </tr>
            </table>
            <?php submit_button( __( 'Save Network Settings', 'elementor-ultra-pro' ) ); ?>
        </form>
    </div>
    <?php
}
