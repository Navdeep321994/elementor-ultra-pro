<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_wc_my_account extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_wc_my_account'; }
    public function get_title() { return __( 'My Account', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-my-account'; }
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
        echo '<div class="cep-wc_my_account-wrapper woocommerce">';
        echo do_shortcode('[woocommerce_my_account]');
        echo '</div>';
    }
}
