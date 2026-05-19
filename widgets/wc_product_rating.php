<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_wc_product_rating extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_wc_product_rating'; }
    public function get_title() { return __( 'Product Rating', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-product-rating'; }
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
        echo '<div class="cep-wc_product_rating-wrapper woocommerce">';
        if(function_exists('woocommerce_template_single_rating') && is_singular('product')) { woocommerce_template_single_rating(); } else { echo '<div class="woocommerce-product-rating">Star Rating Placeholder</div>'; }
        echo '</div>';
    }
}
