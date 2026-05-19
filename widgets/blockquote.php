<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_blockquote extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_blockquote'; }
    public function get_title() { return __( 'Blockquote', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-blockquote'; }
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
        echo '<div class="cep-blockquote-wrapper">';
        echo '<blockquote>'.esc_html($settings['text_content'] ?? 'A wise quote').'</blockquote>';
        echo '</div>';
    }
}
