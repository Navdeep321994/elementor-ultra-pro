<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_wc_products extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_wc_products'; }
    public function get_title() { return __( 'Products', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-products'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Content', 'elementor-ultra-pro' ),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );
        
        
        $this->add_responsive_control('limit', ['label'=>__('Limit', 'elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::NUMBER, 'dynamic' => [ 'active' => true ], 'default'=>4]);
        $this->add_responsive_control('columns', ['label'=>__('Columns', 'elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::NUMBER, 'dynamic' => [ 'active' => true ], 'default'=>4]);
        
        
        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        echo '<div class="cep-wc_products-wrapper woocommerce">';
        $limit = $settings['limit'] ?? 4; $columns = $settings['columns'] ?? 4; echo do_shortcode('[products limit="'.intval($limit).'" columns="'.intval($columns).'"]');
        echo '</div>';
    }
}
