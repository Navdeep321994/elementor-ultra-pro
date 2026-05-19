<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_site_title extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_site_title'; }
    public function get_title() { return __( 'Site Title', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-site-title'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Site Title', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'custom_title_override', [
            'label'   => __( 'Custom Title Override', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'dynamic' => [ 'active' => true ],
            'description' => __( 'Overrides the default WordPress site name text strictly inside this widget.', 'elementor-ultra-pro' ),
        ] );
        
        $this->add_control( 'html_tag', [
            'label'   => __( 'HTML Tag', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'h2',
            'options' => [
                'h1' => 'H1',
                'h2' => 'H2',
                'h3' => 'H3',
                'h4' => 'H4',
                'h5' => 'H5',
                'h6' => 'H6',
                'p'  => 'p',
                'div'=> 'div',
                'span' => 'span',
            ],
        ] );
        
        $this->add_control( 'link_to', [
            'label'   => __( 'Link', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'home',
            'options' => [
                'none'   => __( 'None', 'elementor-ultra-pro' ),
                'home'   => __( 'Site URL', 'elementor-ultra-pro' ),
                'custom' => __( 'Custom URL', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'custom_link', [
            'label'     => __( 'Link URL', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::URL, 'dynamic' => [ 'active' => true ],
            'condition' => [ 'link_to' => 'custom' ],
        ] );

        $this->add_responsive_control( 'align', [
            'label'   => __( 'Alignment', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'left'   => [ 'title' => __('Left','elementor-ultra-pro'), 'icon' => 'eicon-text-align-left' ],
                'center' => [ 'title' => __('Center','elementor-ultra-pro'), 'icon' => 'eicon-text-align-center' ],
                'right'  => [ 'title' => __('Right','elementor-ultra-pro'), 'icon' => 'eicon-text-align-right' ],
                'justify'=> [ 'title' => __('Justified','elementor-ultra-pro'), 'icon' => 'eicon-text-align-justify' ],
            ],
            'selectors' => [ '{{WRAPPER}} .cep-site-title-container' => 'text-align: {{VALUE}};' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_section', [
            'label' => __( 'Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'title_color', [
            'label'     => __( 'Text Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ],
            'selectors' => [
                '{{WRAPPER}} .cep-site-title' => 'color: {{VALUE}};',
                '{{WRAPPER}} .cep-site-title a' => 'color: {{VALUE}};',
            ],
        ] );

        $this->add_control( 'hover_color', [
            'label'     => __( 'Hover Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ],
            'selectors' => [ '{{WRAPPER}} .cep-site-title a:hover' => 'color: {{VALUE}}; transition: 0.3s all;' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'typography',
            'selector' => '{{WRAPPER}} .cep-site-title, {{WRAPPER}} .cep-site-title a',
        ] );
        
        $this->add_group_control( \Elementor\Group_Control_Text_Shadow::get_type(), [
            'name'     => 'text_shadow',
            'selector' => '{{WRAPPER}} .cep-site-title',
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        $title = get_bloginfo( 'name' );

        if ( !empty($settings['custom_title_override']) ) {
            $title = $settings['custom_title_override'];
        }

        // Ensures tag is strictly valid to avoid malicious inputs
        $valid_tags = [ 'h1','h2','h3','h4','h5','h6','p','div','span' ];
        $tag = in_array( strtolower($settings['html_tag']), $valid_tags ) ? strtolower($settings['html_tag']) : 'h2';
        
        $href = '';
        if ( $settings['link_to'] === 'home' ) {
            $href = home_url( '/' );
        } elseif ( $settings['link_to'] === 'custom' && !empty($settings['custom_link']['url']) ) {
            $href = esc_url( $settings['custom_link']['url'] );
        }
        
        $target = ($settings['link_to'] === 'custom' && !empty($settings['custom_link']['is_external'])) ? ' target="_blank"' : '';
        $nofollow = ($settings['link_to'] === 'custom' && !empty($settings['custom_link']['nofollow'])) ? ' rel="nofollow"' : '';

        echo '<div class="cep-site-title-container">';
        echo '<' . $tag . ' class="cep-site-title" style="margin:0; padding:0; display:inline-block;">';
        
        if ( $href ) {
            echo '<a href="' . $href . '"' . $target . $nofollow . ' style="text-decoration:none; display:inline-block; transition: 0.3s all;">' . esc_html( $title ) . '</a>';
        } else {
            echo esc_html( $title );
        }
        
        echo '</' . $tag . '>';
        echo '</div>';
    }
}
