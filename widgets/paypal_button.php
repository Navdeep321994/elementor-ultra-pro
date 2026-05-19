<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_paypal_button extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_paypal_button'; }
    public function get_title() { return __( 'PayPal Button', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-paypal'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Content', 'elementor-ultra-pro' ),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );
        
        
        $this->add_control('text_content', ['label'=>__('Content', 'elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 'default'=>'Demo Text']);
        $this->add_control('menu_name', ['label'=>__('Menu Slug', 'elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 'default'=>'primary']);
        $this->add_control('item_id', ['label'=>__('Template/Post ID', 'elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 'default'=>'']);
        
        
        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        echo '<div class="cep-paypal_button-wrapper">';
        echo '<a href="https://paypal.me/'.esc_attr($settings['text_content'] ?? '').'" class="button">Pay with PayPal</a>';
        echo '</div>';
    }
}
