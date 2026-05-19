<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_page_title extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_page_title'; }
    public function get_title() { return __( 'Page Title', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-page-title'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Page Title', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'header_tag', [
            'label'   => __( 'HTML Tag', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'h1',
            'options' => [
                'h1'   => 'H1',
                'h2'   => 'H2',
                'h3'   => 'H3',
                'h4'   => 'H4',
                'h5'   => 'H5',
                'h6'   => 'H6',
                'div'  => 'div',
                'span' => 'span',
            ],
        ] );

        $this->add_responsive_control( 'align', [
            'label'   => __( 'Alignment', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'left'    => [ 'title' => __('Left','elementor-ultra-pro'), 'icon' => 'eicon-text-align-left' ],
                'center'  => [ 'title' => __('Center','elementor-ultra-pro'), 'icon' => 'eicon-text-align-center' ],
                'right'   => [ 'title' => __('Right','elementor-ultra-pro'), 'icon' => 'eicon-text-align-right' ],
                'justify' => [ 'title' => __('Justified','elementor-ultra-pro'), 'icon' => 'eicon-text-align-justify' ],
            ],
            'selectors' => [ '{{WRAPPER}} .cep-page-title-wrapper' => 'text-align: {{VALUE}};' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_section', [
            'label' => __( 'Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'title_color', [
            'label'     => __( 'Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .cep-page-title' => 'color: {{VALUE}};' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'typography',
            'selector' => '{{WRAPPER}} .cep-page-title',
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        if ( ! is_page() ) return;
        
        $settings = $this->get_settings_for_display();
        $title = get_the_title();
        
        if ( ! $title ) return;

        $tag = esc_attr( $settings['header_tag'] );

        echo '<div class="cep-page-title-wrapper" style="width:100%;">';
        echo '<' . $tag . ' class="cep-page-title" style="margin:0; padding:0;">' . esc_html($title) . '</' . $tag . '>';
        echo '</div>';
    }
}
