<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_post_title extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_post_title'; }
    public function get_title() { return __( 'Post Title', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-post-title'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Post Title', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'custom_title', [
            'label'       => __( 'Custom Title Override', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'dynamic'     => [ 'active' => true ],
            'placeholder' => __( 'Leave empty to use Post Title', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'link_to', [
            'label'   => __( 'Link', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'none',
            'options' => [
                'none'   => __( 'None', 'elementor-ultra-pro' ),
                'custom' => __( 'Custom URL', 'elementor-ultra-pro' ),
                'post'   => __( 'Post URL', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'custom_link', [
            'label'     => __( 'Link URL', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::URL,
            'dynamic'   => [ 'active' => true ],
            'condition' => [ 'link_to' => 'custom' ],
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
                'p'    => 'p',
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
            'selectors' => [ '{{WRAPPER}} .cep-post-title-container' => 'text-align: {{VALUE}};' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_section', [
            'label' => __( 'Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'title_color', [
            'label'     => __( 'Text Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ 
                '{{WRAPPER}} .cep-post-title' => 'color: {{VALUE}};',
                '{{WRAPPER}} .cep-post-title a' => 'color: {{VALUE}};' 
            ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'typography',
            'selector' => '{{WRAPPER}} .cep-post-title, {{WRAPPER}} .cep-post-title a',
        ] );

        $this->add_group_control( \Elementor\Group_Control_Text_Shadow::get_type(), [
            'name'     => 'text_shadow',
            'selector' => '{{WRAPPER}} .cep-post-title',
        ] );

        $this->add_control( 'blend_mode', [
            'label'     => __( 'Blend Mode', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SELECT,
            'default'   => '',
            'options'   => [
                ''            => __( 'Normal', 'elementor-ultra-pro' ),
                'multiply'    => __( 'Multiply', 'elementor-ultra-pro' ),
                'screen'      => __( 'Screen', 'elementor-ultra-pro' ),
                'overlay'     => __( 'Overlay', 'elementor-ultra-pro' ),
                'darken'      => __( 'Darken', 'elementor-ultra-pro' ),
                'lighten'     => __( 'Lighten', 'elementor-ultra-pro' ),
                'color-dodge' => __( 'Color Dodge', 'elementor-ultra-pro' ),
                'saturation'  => __( 'Saturation', 'elementor-ultra-pro' ),
                'color'       => __( 'Color', 'elementor-ultra-pro' ),
                'difference'  => __( 'Difference', 'elementor-ultra-pro' ),
                'exclusion'   => __( 'Exclusion', 'elementor-ultra-pro' ),
                'hue'         => __( 'Hue', 'elementor-ultra-pro' ),
                'luminosity'  => __( 'Luminosity', 'elementor-ultra-pro' ),
            ],
            'selectors' => [ '{{WRAPPER}} .cep-post-title' => 'mix-blend-mode: {{VALUE}}' ],
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $title = !empty( $settings['custom_title'] ) ? $settings['custom_title'] : get_the_title();
        
        if ( empty( $title ) ) return;

        $tag = esc_attr( $settings['header_tag'] );
        
        $href = '';
        if ( $settings['link_to'] === 'post' ) {
            $href = get_permalink();
        } elseif ( $settings['link_to'] === 'custom' && !empty( $settings['custom_link']['url'] ) ) {
            $href = esc_url( $settings['custom_link']['url'] );
        }

        echo '<div class="cep-post-title-container">';
        echo '<' . $tag . ' class="cep-post-title" style="margin:0; padding:0; transition: 0.3s all;">';
        
        if ( !empty( $href ) ) {
            $target = !empty( $settings['custom_link']['is_external'] ) ? ' target="_blank"' : '';
            $nofollow = !empty( $settings['custom_link']['nofollow'] ) ? ' rel="nofollow"' : '';
            echo '<a href="' . $href . '"' . $target . $nofollow . ' style="text-decoration:none; color:inherit;">' . wp_kses_post( $title ) . '</a>';
        } else {
            echo wp_kses_post( $title );
        }
        
        echo '</' . $tag . '>';
        echo '</div>';
    }
}
