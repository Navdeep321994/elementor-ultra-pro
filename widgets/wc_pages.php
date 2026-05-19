<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_wc_pages extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_wc_pages'; }
    public function get_title() { return __( 'WooCommerce Pages', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-document'; }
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
        echo '<div class="cep-wc_pages-wrapper woocommerce">';
        if (is_cart()) { echo do_shortcode('[woocommerce_cart]'); } elseif (is_checkout()) { echo do_shortcode('[woocommerce_checkout]'); } elseif (is_account_page()) { echo do_shortcode('[woocommerce_my_account]'); } else { echo 'Please assign WooCommerce pages.'; }
        echo '</div>';
    }
}
