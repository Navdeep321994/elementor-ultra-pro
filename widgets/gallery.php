<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_gallery extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_gallery'; }
    public function get_title() { return __( 'Gallery', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-gallery-justified'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Content', 'elementor-ultra-pro' ),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );
        
        
        $this->add_control('dummy', ['label'=>__('Settings', 'elementor-ultra-pro'), 'type'=>\Elementor\Controls_Manager::HEADING]);
        
        
        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        echo '<div class="cep-gallery-wrapper">';
        echo '<div class="cep-gallery">Gallery Images</div>';
        echo '</div>';
    }
}
