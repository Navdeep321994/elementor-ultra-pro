<?php
/**
 * Elementor Ultra Pro – Custom Post Type: Widget Presets
 *
 * Lets users save reusable widget configurations ("presets") as CPT posts,
 * then apply them to new widget instances via a dropdown in the Elementor panel.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ── Register CPT ───────────────────────────────────────────────────────────────
add_action( 'init', 'cep_register_preset_cpt' );
function cep_register_preset_cpt(): void {
    register_post_type( 'cep_preset', [
        'labels' => [
            'name'               => _x( 'Widget Presets', 'post type general name', 'elementor-ultra-pro' ),
            'singular_name'      => _x( 'Widget Preset', 'post type singular name', 'elementor-ultra-pro' ),
            'add_new'            => __( 'Add Preset', 'elementor-ultra-pro' ),
            'add_new_item'       => __( 'Add New Preset', 'elementor-ultra-pro' ),
            'edit_item'          => __( 'Edit Preset', 'elementor-ultra-pro' ),
            'new_item'           => __( 'New Preset', 'elementor-ultra-pro' ),
            'view_item'          => __( 'View Preset', 'elementor-ultra-pro' ),
            'search_items'       => __( 'Search Presets', 'elementor-ultra-pro' ),
            'not_found'          => __( 'No presets found.', 'elementor-ultra-pro' ),
            'not_found_in_trash' => __( 'No presets found in Trash.', 'elementor-ultra-pro' ),
            'menu_name'          => __( 'Widget Presets', 'elementor-ultra-pro' ),
        ],
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => 'elementor-ultra-pro',
        'show_in_rest'        => true,
        'rest_base'           => 'cep-presets',
        'capability_type'     => 'post',
        'supports'            => [ 'title', 'editor', 'custom-fields', 'revisions' ],
        'rewrite'             => false,
        'query_var'           => false,
        'has_archive'         => false,
    ] );
}

// ── Register meta fields for presets ──────────────────────────────────────────
add_action( 'init', 'cep_register_preset_meta' );
function cep_register_preset_meta(): void {
    register_post_meta( 'cep_preset', 'cep_preset_widget_type', [
        'type'              => 'string',
        'description'       => __( 'Elementor widget type slug this preset applies to.', 'elementor-ultra-pro' ),
        'single'            => true,
        'sanitize_callback' => 'sanitize_key',
        'auth_callback'     => function() { return current_user_can( 'edit_posts' ); },
        'show_in_rest'      => true,
    ] );

    register_post_meta( 'cep_preset', 'cep_preset_settings', [
        'type'              => 'string', // JSON encoded
        'description'       => __( 'JSON blob of Elementor widget settings.', 'elementor-ultra-pro' ),
        'single'            => true,
        'sanitize_callback' => function( $val ) {
            // Validate JSON
            $decoded = json_decode( $val, true );
            if ( json_last_error() !== JSON_ERROR_NONE ) return '';
            return wp_json_encode( $decoded ); // re-encode to normalise
        },
        'auth_callback'     => function() { return current_user_can( 'edit_posts' ); },
        'show_in_rest'      => true,
    ] );
}

// ── Meta box ──────────────────────────────────────────────────────────────────
add_action( 'add_meta_boxes', 'cep_add_preset_meta_box' );
function cep_add_preset_meta_box(): void {
    add_meta_box(
        'cep_preset_meta',
        __( 'Preset Settings', 'elementor-ultra-pro' ),
        'cep_render_preset_meta_box',
        'cep_preset',
        'normal',
        'high'
    );
}

function cep_render_preset_meta_box( WP_Post $post ): void {
    wp_nonce_field( 'cep_preset_save_' . $post->ID, 'cep_preset_nonce' );
    $widget_type = get_post_meta( $post->ID, 'cep_preset_widget_type', true );
    $settings    = get_post_meta( $post->ID, 'cep_preset_settings', true );

    $widget_options = cep_get_registered_widget_slugs();
    ?>
    <table class="form-table">
        <tr>
            <th><label for="cep_preset_widget_type"><?php esc_html_e( 'Widget Type', 'elementor-ultra-pro' ); ?></label></th>
            <td>
                <select name="cep_preset_widget_type" id="cep_preset_widget_type">
                    <option value=""><?php esc_html_e( '— Select Widget —', 'elementor-ultra-pro' ); ?></option>
                    <?php foreach ( $widget_options as $slug => $label ) : ?>
                        <option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $widget_type, $slug ); ?>>
                            <?php echo esc_html( $label ); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="cep_preset_settings"><?php esc_html_e( 'Settings JSON', 'elementor-ultra-pro' ); ?></label></th>
            <td>
                <textarea name="cep_preset_settings" id="cep_preset_settings"
                          rows="10" style="width:100%;font-family:monospace;font-size:12px;"
                          placeholder='{"title":"My Title","bg_color":"#ffffff"}'><?php echo esc_textarea( $settings ); ?></textarea>
                <p class="description"><?php esc_html_e( 'Paste the Elementor widget settings as a JSON object. Export from an existing widget via the Elementor panel → right-click → Copy Settings.', 'elementor-ultra-pro' ); ?></p>
            </td>
        </tr>
    </table>
    <?php
}

add_action( 'save_post_cep_preset', 'cep_save_preset_meta', 10, 2 );
function cep_save_preset_meta( int $post_id, WP_Post $post ): void {
    // Autosave
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    // Nonce
    if ( ! isset( $_POST['cep_preset_nonce'] ) ||
         ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['cep_preset_nonce'] ) ), 'cep_preset_save_' . $post_id ) ) {
        return;
    }
    // Capability
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    // Widget type
    if ( isset( $_POST['cep_preset_widget_type'] ) ) {
        update_post_meta( $post_id, 'cep_preset_widget_type',
            sanitize_key( wp_unslash( $_POST['cep_preset_widget_type'] ) ) );
    }

    // Settings JSON
    if ( isset( $_POST['cep_preset_settings'] ) ) {
        $raw     = wp_unslash( $_POST['cep_preset_settings'] );
        $decoded = json_decode( $raw, true );
        if ( json_last_error() === JSON_ERROR_NONE && is_array( $decoded ) ) {
            update_post_meta( $post_id, 'cep_preset_settings', wp_json_encode( $decoded ) );
        }
    }

    cep_audit_log( 'preset_saved', [ 'post_id' => (string) $post_id ] );
}

// ── Helper: get slugs of all registered CEP widgets ──────────────────────────
function cep_get_registered_widget_slugs(): array {
    $widgets = [];
    foreach ( glob( CEP_PATH . 'widgets/*.php' ) ?: [] as $file ) {
        $slug   = basename( $file, '.php' );
        $label  = ucwords( str_replace( [ '_', '-' ], ' ', $slug ) );
        $widgets[ 'cep_' . $slug ] = $label;
    }
    return $widgets;
}

// REST endpoint removed per user request
