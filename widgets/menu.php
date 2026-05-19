<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_menu extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_menu'; }
    public function get_title() { return __( 'Simple Menu', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-nav-menu'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Simple Menu', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control( 'text', [
            'label'   => __( 'Text', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Menu Item', 'elementor-ultra-pro' ),
        ] );

        $repeater->add_control( 'link', [
            'label'   => __( 'Link', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::URL,
            'default' => [ 'url' => '#' ],
        ] );

        $this->add_control( 'menu_items', [
            'label'   => __( 'Menu Items', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::REPEATER,
            'fields'  => $repeater->get_controls(),
            'default' => [
                [ 'text' => __( 'Home', 'elementor-ultra-pro' ) ],
                [ 'text' => __( 'About', 'elementor-ultra-pro' ) ],
                [ 'text' => __( 'Contact', 'elementor-ultra-pro' ) ],
            ],
            'title_field' => '{{{ text }}}',
        ] );

        $this->add_responsive_control( 'align', [
            'label'   => __( 'Alignment', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'flex-start' => [ 'title' => __('Left','elementor-ultra-pro'), 'icon' => 'eicon-text-align-left' ],
                'center'     => [ 'title' => __('Center','elementor-ultra-pro'), 'icon' => 'eicon-text-align-center' ],
                'flex-end'   => [ 'title' => __('Right','elementor-ultra-pro'), 'icon' => 'eicon-text-align-right' ],
            ],
            'selectors' => [ '{{WRAPPER}} .cep-simple-menu' => 'justify-content: {{VALUE}};' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_section', [
            'label' => __( 'Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'link_color', [
            'label'     => __( 'Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#555',
            'selectors' => [ '{{WRAPPER}} .cep-simple-menu a' => 'color: {{VALUE}};' ],
        ] );

        $this->add_control( 'hover_color', [
            'label'     => __( 'Hover Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#6c63ff',
            'selectors' => [ '{{WRAPPER}} .cep-simple-menu a:hover' => 'color: {{VALUE}};' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'typography',
            'selector' => '{{WRAPPER}} .cep-simple-menu a',
        ] );

        $this->add_responsive_control( 'gap', [
            'label' => __( 'Gap', 'elementor-ultra-pro' ),
            'type'  => \Elementor\Controls_Manager::SLIDER,
            'range' => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
            'selectors' => [ '{{WRAPPER}} .cep-simple-menu' => 'gap: {{SIZE}}{{UNIT}};' ],
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        $items = $settings['menu_items'];
        if ( empty( $items ) ) return;

        echo '<div class="cep-simple-menu-wrapper" style="width:100%;">';
        echo '<nav class="cep-simple-menu" style="display:flex; list-style:none; padding:0; margin:0; flex-wrap:wrap; transition:0.3s all;">';

        foreach ( $items as $item ) {
            $link_attrs = '';
            if ( ! empty( $item['link']['url'] ) ) {
                $link_attrs = ' href="' . esc_url( $item['link']['url'] ) . '"';
                if ( ! empty( $item['link']['is_external'] ) ) $link_attrs .= ' target="_blank"';
                if ( ! empty( $item['link']['nofollow'] ) ) $link_attrs .= ' rel="nofollow"';
            }
            
            echo '<a' . $link_attrs . ' style="text-decoration:none; display:inline-block; transition:0.3s all;">' . esc_html( $item['text'] ) . '</a>';
        }

        echo '</nav>';
        echo '</div>';
    }
}
