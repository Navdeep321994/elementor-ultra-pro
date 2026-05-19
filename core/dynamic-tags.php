<?php
/**
 * Elementor Dynamic Tags integration.
 * Provides custom dynamic tags usable in any CEP widget text field.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'elementor/dynamic_tags/register', 'cep_register_dynamic_tags' );
function cep_register_dynamic_tags( $manager ) {
    $manager->register_group( 'elementor-ultra-pro', [ 'title' => esc_html__( 'Elementor Ultra Pro', 'elementor-ultra-pro' ) ] );
    $manager->register( new CEP_Dynamic_Tag_Site_Name() );
    $manager->register( new CEP_Dynamic_Tag_User_Name() );
    $manager->register( new CEP_Dynamic_Tag_Current_Year() );
    $manager->register( new CEP_Dynamic_Tag_Post_View_Count() );
    $manager->register( new CEP_Dynamic_Tag_WC_Cart_Count() );
}

// ── Site Name ──────────────────────────────────────────────────────────────────
class CEP_Dynamic_Tag_Site_Name extends \Elementor\Core\DynamicTags\Tag {
    public function get_name()        { return 'cep-site-name'; }
    public function get_title()       { return esc_html__( 'Site Name', 'elementor-ultra-pro' ); }
    public function get_group()       { return 'elementor-ultra-pro'; }
    public function get_categories()  { return [ \Elementor\Modules\DynamicTags\Module::TEXT_CATEGORY ]; }
    protected function register_controls() {}
    public function render() { echo esc_html( get_bloginfo('name') ); }
}

// ── Current Logged-in User Name ────────────────────────────────────────────────
class CEP_Dynamic_Tag_User_Name extends \Elementor\Core\DynamicTags\Tag {
    public function get_name()        { return 'cep-user-name'; }
    public function get_title()       { return esc_html__( 'Current User Name', 'elementor-ultra-pro' ); }
    public function get_group()       { return 'elementor-ultra-pro'; }
    public function get_categories()  { return [ \Elementor\Modules\DynamicTags\Module::TEXT_CATEGORY ]; }
    protected function register_controls() {
        $this->add_control( 'fallback', [
            'label'   => esc_html__('Fallback (not logged in)', 'elementor-ultra-pro'),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => 'Guest',
        ]);
    }
    public function render() {
        $user = wp_get_current_user();
        echo esc_html( $user->ID ? $user->display_name : $this->get_settings('fallback') );
    }
}

// ── Current Year ───────────────────────────────────────────────────────────────
class CEP_Dynamic_Tag_Current_Year extends \Elementor\Core\DynamicTags\Tag {
    public function get_name()        { return 'cep-current-year'; }
    public function get_title()       { return esc_html__( 'Current Year', 'elementor-ultra-pro' ); }
    public function get_group()       { return 'elementor-ultra-pro'; }
    public function get_categories()  { return [ \Elementor\Modules\DynamicTags\Module::TEXT_CATEGORY ]; }
    protected function register_controls() {
        $this->add_control( 'format', [
            'label'   => esc_html__('Format', 'elementor-ultra-pro'),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'Y',
            'options' => [ 'Y'=>'Full (2025)', 'y'=>'Short (25)' ],
        ]);
    }
    public function render() { echo esc_html( date( $this->get_settings('format') ) ); }
}

// ── Post View Count ────────────────────────────────────────────────────────────
class CEP_Dynamic_Tag_Post_View_Count extends \Elementor\Core\DynamicTags\Tag {
    public function get_name()        { return 'cep-post-views'; }
    public function get_title()       { return esc_html__( 'Post View Count', 'elementor-ultra-pro' ); }
    public function get_group()       { return 'elementor-ultra-pro'; }
    public function get_categories()  { return [ \Elementor\Modules\DynamicTags\Module::TEXT_CATEGORY ]; }
    protected function register_controls() {}
    public function render() {
        $views = (int) get_post_meta( get_the_ID(), '_cep_view_count', true );
        echo esc_html( number_format_i18n( $views ) );
    }
}

// ── WooCommerce Cart Item Count ────────────────────────────────────────────────
class CEP_Dynamic_Tag_WC_Cart_Count extends \Elementor\Core\DynamicTags\Tag {
    public function get_name()        { return 'cep-wc-cart-count'; }
    public function get_title()       { return esc_html__( 'WC Cart Item Count', 'elementor-ultra-pro' ); }
    public function get_group()       { return 'elementor-ultra-pro'; }
    public function get_categories()  { return [ \Elementor\Modules\DynamicTags\Module::TEXT_CATEGORY ]; }
    protected function register_controls() {}
    public function render() {
        if ( cep_wc_active() && WC()->cart ) {
            echo esc_html( WC()->cart->get_cart_contents_count() );
        } else {
            echo '0';
        }
    }
}

// ── Track post views ──────────────────────────────────────────────────────────
add_action( 'wp_head', function() {
    if ( ! is_singular() ) return;
    $post_id = get_queried_object_id();
    $views = (int) get_post_meta( $post_id, '_cep_view_count', true );
    update_post_meta( $post_id, '_cep_view_count', $views + 1 );
});
