<?php
/**
 * Elementor Ultra Pro – Public Action & Filter Hooks
 *
 * Provides a documented extension API so third-party plugins/themes
 * can safely extend CEP without touching core files.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * ─── ACTIONS ───────────────────────────────────────────────────────────────────
 *
 * cep/before_widget_render    ( string $widget_name, array $settings )
 *   Fires just before a CEP widget outputs HTML.
 *
 * cep/after_widget_render     ( string $widget_name, array $settings )
 *   Fires just after a CEP widget outputs HTML.
 *
 * cep/form_submitted          ( array $data )
 *   Fires after a valid contact form submission (before email is sent).
 *
 * cep/brand_saved             ( array $brand )
 *   Fires after brand settings are saved.
 *
 * cep/settings_saved          ( array $settings )
 *   Fires after general settings are saved.
 *
 * cep/widget_registered       ( string $slug )
 *   Fires after each widget is successfully registered with Elementor.
 *
 * ─── FILTERS ───────────────────────────────────────────────────────────────────
 *
 * cep/brand_defaults          ( array $defaults )
 *   Modify the default brand colours/fonts before they are first saved.
 *
 * cep/widget_list             ( array $widgets )
 *   Modify the list of widget file paths before they are loaded.
 *
 * cep/contact_form_recipient  ( string $email, array $data )
 *   Override the email address that receives contact form submissions.
 *
 * cep/contact_form_subject    ( string $subject, array $data )
 *   Override the contact form email subject.
 *
 * cep/rest_brand_response     ( array $brand )
 *   Modify brand data returned by the REST API before sending.
 *
 * cep/allowed_html_tags       ( array $allowed_tags )
 *   Extend allowed HTML tags used in wp_kses_post passes inside widgets.
 *
 * cep/import_data             ( array $data )
 *   Modify imported data before it is applied to the database.
 *
 * cep/export_data             ( array $data )
 *   Add extra data to the export JSON payload.
 *
 * cep/trust_proxy_headers     ( bool $trust )
 *   Return true to trust X-Forwarded-For / CF-Connecting-IP for rate limiting.
 */

// ── Helper: fire cep action (namespaced wrapper) ──────────────────────────────
function cep_do_action( string $tag, ...$args ): void {
    do_action( 'cep/' . $tag, ...$args );
}

// ── Helper: apply cep filter (namespaced wrapper) ─────────────────────────────
function cep_apply_filters( string $tag, $value, ...$args ) {
    return apply_filters( 'cep/' . $tag, $value, ...$args );
}

// ── Register shortcodes for all active widgets ────────────────────────────────
add_action( 'init', 'cep_register_shortcodes' );
function cep_register_shortcodes(): void {
    /**
     * [cep_widget type="cep_counter" id="123"]
     * Renders the Elementor widget output inline via shortcode.
     * 'id' = Elementor template/post ID, 'type' = widget type (informational).
     */
    add_shortcode( 'cep_widget', 'cep_shortcode_widget' );

    /**
     * [cep_contact_form success="Thank you!" btn_text="Send"]
     * Renders a standalone contact form without needing Elementor.
     */
    add_shortcode( 'cep_contact_form', 'cep_shortcode_contact_form' );
}

function cep_shortcode_widget( array $atts ): string {
    $atts = shortcode_atts( [
        'id'   => 0,
        'type' => '',
    ], $atts, 'cep_widget' );

    $id = absint( $atts['id'] );
    if ( ! $id ) {
        return '';
    }

    // Use Elementor template rendering if available
    if ( class_exists( '\Elementor\Plugin' ) ) {
        return \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $id );
    }

    return '';
}

function cep_shortcode_contact_form( array $atts ): string {
    $atts = shortcode_atts( [
        'success'  => __( 'Message sent successfully!', 'elementor-ultra-pro' ),
        'btn_text' => __( 'Send Message', 'elementor-ultra-pro' ),
        'title'    => '',
    ], $atts, 'cep_contact_form' );

    ob_start();
    ?>
    <div class="cep-contact-form"
         data-success="<?php echo esc_attr( $atts['success'] ); ?>">
        <?php if ( ! empty( $atts['title'] ) ) : ?>
            <h3 class="cep-form__title"><?php echo esc_html( $atts['title'] ); ?></h3>
        <?php endif; ?>
        <div class="cep-form__message" style="display:none;"></div>
        <div class="cep-form__group">
            <label><?php esc_html_e( 'Your Name', 'elementor-ultra-pro' ); ?> <span>*</span></label>
            <input type="text" name="cep_name" placeholder="<?php esc_attr_e( 'John Smith', 'elementor-ultra-pro' ); ?>" required />
        </div>
        <div class="cep-form__group">
            <label><?php esc_html_e( 'Email Address', 'elementor-ultra-pro' ); ?> <span>*</span></label>
            <input type="email" name="cep_email" placeholder="<?php esc_attr_e( 'john@example.com', 'elementor-ultra-pro' ); ?>" required />
        </div>
        <div class="cep-form__group">
            <label><?php esc_html_e( 'Message', 'elementor-ultra-pro' ); ?> <span>*</span></label>
            <textarea name="cep_message" rows="5" placeholder="<?php esc_attr_e( 'Your message…', 'elementor-ultra-pro' ); ?>" required></textarea>
        </div>
        <button type="button" class="cep-form__btn"><?php echo esc_html( $atts['btn_text'] ); ?></button>
    </div>
    <?php
    return ob_get_clean();
}
