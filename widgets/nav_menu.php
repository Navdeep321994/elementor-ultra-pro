<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_nav_menu extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_nav_menu'; }
    public function get_title() { return __( 'Nav Menu', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-nav-menu'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    private function get_available_menus() {
        $menus = wp_get_nav_menus();
        $options = [];
        foreach ( $menus as $menu ) {
            $options[ $menu->slug ] = $menu->name;
        }
        return $options;
    }

    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Menu', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );
        
        $menus = $this->get_available_menus();
        
        if ( ! empty( $menus ) ) {
            $this->add_control( 'menu', [
                'label'   => __( 'Menu', 'elementor-ultra-pro' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => $menus,
                'default' => array_keys( $menus )[0],
            ] );
        } else {
            $this->add_control( 'menu_notice', [
                'type' => \Elementor\Controls_Manager::RAW_HTML,
                'raw'  => '<strong>' . __( 'There are no menus in your site.', 'elementor-ultra-pro' ) . '</strong><br>' . sprintf( __( 'Go to the <a href="%s" target="_blank">Menus screen</a> to create one.', 'elementor-ultra-pro' ), admin_url( 'nav-menus.php' ) ),
            ] );
        }
        
        $this->add_control( 'layout', [
            'label'   => __( 'Layout', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'horizontal',
            'options' => [
                'horizontal' => __( 'Horizontal', 'elementor-ultra-pro' ),
                'vertical'   => __( 'Vertical', 'elementor-ultra-pro' ),
                'dropdown'   => __( 'Dropdown', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_responsive_control( 'align', [
            'label'   => __( 'Alignment', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'flex-start' => [ 'title' => __('Left','elementor-ultra-pro'), 'icon' => 'eicon-text-align-left' ],
                'center'     => [ 'title' => __('Center','elementor-ultra-pro'), 'icon' => 'eicon-text-align-center' ],
                'flex-end'   => [ 'title' => __('Right','elementor-ultra-pro'), 'icon' => 'eicon-text-align-right' ],
                'stretch'    => [ 'title' => __('Justified','elementor-ultra-pro'), 'icon' => 'eicon-text-align-justify' ],
            ],
            'selectors' => [ '{{WRAPPER}} .cep-nav-menu-container > ul' => 'justify-content: {{VALUE}};' ],
            'condition' => [ 'layout!' => 'dropdown' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_section', [
            'label' => __( 'Main Menu Options', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );
        
        $this->add_control( 'text_color', [
            'label'     => __( 'Text Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#555555',
            'selectors' => [ '{{WRAPPER}} .cep-nav-menu-container ul li a' => 'color: {{VALUE}};' ],
        ] );

        $this->add_control( 'hover_color', [
            'label'     => __( 'Hover Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#6c63ff',
            'selectors' => [ '{{WRAPPER}} .cep-nav-menu-container ul li a:hover, {{WRAPPER}} .cep-nav-menu-container ul li.current-menu-item > a' => 'color: {{VALUE}};' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'typography',
            'selector' => '{{WRAPPER}} .cep-nav-menu-container ul li a',
        ] );

        $this->add_responsive_control( 'menu_gap', [
            'label' => __( 'Space Between Links', 'elementor-ultra-pro' ),
            'type'  => \Elementor\Controls_Manager::SLIDER,
            'range' => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
            'default' => [ 'size' => 25 ],
            'selectors' => [
                '{{WRAPPER}} .cep-nav-menu-container > ul' => 'gap: {{SIZE}}{{UNIT}};',
            ],
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $menus = $this->get_available_menus();
        if ( empty( $menus ) ) { return; }

        $args = [
            'menu'            => $settings['menu'],
            'menu_class'      => 'cep-nav-menu cep-layout-' . esc_attr($settings['layout']),
            'container_class' => 'cep-nav-menu-container',
            'fallback_cb'     => '',
            'echo'            => false,
        ];

        $html = wp_nav_menu( $args );
        
        if ( empty($html) ) {
            echo '<div style="background:#f9f9f9; padding:20px; text-align:center; color:#999;">' . __( 'Selected menu is empty. Add items in WordPress Appearance > Menus.', 'elementor-ultra-pro' ) . '</div>';
            return;
        }

        echo $html;
        
        ?>
        <style>
            .cep-nav-menu-container { width: 100%; display: block; }
            .cep-nav-menu { list-style: none; margin: 0; padding: 0; display: flex; flex-wrap: wrap; }
            .cep-layout-horizontal { flex-direction: row; }
            .cep-layout-vertical { flex-direction: column; }
            .cep-layout-dropdown { flex-direction: column; background: #fff; border: 1px solid #eee; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
            .cep-layout-dropdown li { border-bottom: 1px solid #f4f4f4; }
            .cep-layout-dropdown li a { padding: 15px 20px; display: block; }
            .cep-nav-menu li a { text-decoration: none; transition: 0.3s all; display: flex; align-items: center; }
            /* Secure Submenu Dropdown Native Rendering */
            .cep-nav-menu li { position: relative; }
            .cep-nav-menu li ul.sub-menu { display: none; position: absolute; top: 100%; left: 0; background: #fff; min-width: 220px; list-style: none; padding: 0; margin: 0; box-shadow: 0 10px 30px rgba(0,0,0,0.1); z-index: 99; border-radius: 4px; overflow: hidden; }
            .cep-nav-menu li:hover > ul.sub-menu { display: block; }
            .cep-nav-menu li ul.sub-menu li a { padding: 12px 20px; font-size: 0.95em; border-bottom: 1px solid #f9f9f9; color: #555; }
            .cep-nav-menu li ul.sub-menu li:hover > a { background: #fdfdfd; padding-left: 25px; }
            .cep-nav-menu li ul.sub-menu li:last-child a { border-bottom: none; }
            .cep-layout-vertical li ul.sub-menu { position: static; box-shadow: none; border-left: 2px solid #eee; margin-left: 15px; }
        </style>
        <?php
    }
}
