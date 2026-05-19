<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_template extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_template'; }
    public function get_title() { return __( 'Template', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-document-file'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Template', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'template_id', [
            'label'       => __( 'Select Template ID', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'placeholder' => __( 'Enter Template ID here...', 'elementor-ultra-pro' ),
            'dynamic'     => [ 'active' => true ],
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        if ( empty( $settings['template_id'] ) ) {
            if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
                echo '<div style="padding:20px; border:2px dashed #ccc; text-align:center; color:#aaa;">Please enter an Elementor Template ID to display its content here.</div>';
            }
            return;
        }

        $content = \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( (int)$settings['template_id'] );

        if ( ! empty( $content ) ) {
            echo $content;
        } else {
            echo '<div style="padding:20px; border:1px solid #eee; text-align:center; color:red;">Template with ID ' . esc_html($settings['template_id']) . ' not found or is empty.</div>';
        }
    }
}
