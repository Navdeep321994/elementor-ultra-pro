<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_wc_notices extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_wc_notices'; }
    public function get_title() { return __( 'WooCommerce Notices', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-form-horizontal'; }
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
        echo '<div class="cep-wc_notices-wrapper woocommerce">';
        if(function_exists('wc_print_notices')) { wc_print_notices(); } else { echo '<div class="woocommerce-message" role="alert">Notices Placeholder</div>'; }
        echo '</div>';
    }
}
