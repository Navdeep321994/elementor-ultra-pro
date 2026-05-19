<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_wc_custom_add_to_cart extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_wc_custom_add_to_cart'; }
    public function get_title() { return __( 'Custom Add To Cart', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-product-add-to-cart'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Content', 'elementor-ultra-pro' ),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );
        
        
        $this->add_responsive_control('product_id', ['label'=>__('Product ID', 'elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::NUMBER, 'dynamic' => [ 'active' => true ], 'default'=>'']);
        
        
        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        echo '<div class="cep-wc_custom_add_to_cart-wrapper woocommerce">';
        $id = $settings['product_id'] ?? 0; if($id) echo do_shortcode('[add_to_cart id="'.intval($id).'"]');
        echo '</div>';
    }
}
