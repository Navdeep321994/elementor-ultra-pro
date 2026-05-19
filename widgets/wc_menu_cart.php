<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_wc_menu_cart extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_wc_menu_cart'; }
    public function get_title() { return __( 'Menu Cart', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-cart-medium'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Content', 'elementor-ultra-pro' ),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );
        
        
        $this->add_control('dummy', ['label'=>__('This is a dynamic WooCommerce widget. To see realistic results, preview this on the appropriate WooCommerce page.', 'elementor-ultra-pro'), 'type'=>\Elementor\Controls_Manager::HEADING]);
        
        
        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        echo '<div class="cep-wc_menu_cart-wrapper woocommerce">';
        if (class_exists('WooCommerce')) { echo '<a class="cart-contents" href="'.esc_url(wc_get_cart_url()).'" title="'.__('View your shopping cart', 'woocommerce').'">Cart - '.WC()->cart->get_cart_contents_count().'</a>'; }
        echo '</div>';
    }
}
