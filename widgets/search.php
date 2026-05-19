<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_search extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_search'; }
    public function get_title() { return __( 'Search Form', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-search'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Search Form', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );
        
        $this->add_control( 'skin', [
            'label'   => __( 'Skin', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'classic',
            'options' => [
                'classic' => __( 'Classic', 'elementor-ultra-pro' ),
                'minimal' => __( 'Minimal', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'placeholder', [
            'label'   => __( 'Placeholder', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ],
            'default' => __( 'Search...', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'button_type', [
            'label'     => __( 'Button', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SELECT,
            'default'   => 'icon',
            'options'   => [
                'icon' => __( 'Icon', 'elementor-ultra-pro' ),
                'text' => __( 'Text', 'elementor-ultra-pro' ),
            ],
            'condition' => [ 'skin' => 'classic' ],
        ] );

        $this->add_control( 'button_text', [
            'label'     => __( 'Text', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ],
            'default'   => __( 'Search', 'elementor-ultra-pro' ),
            'condition' => [ 'button_type' => 'text', 'skin' => 'classic' ],
        ] );

        $this->add_control( 'icon', [
            'label'     => __( 'Icon', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::ICONS,
            'default'   => [
                'value'   => 'fas fa-search',
                'library' => 'fa-solid',
            ],
            'condition' => [ 'button_type' => 'icon' ],
        ] );
        
        $this->add_responsive_control( 'size', [
            'label'     => __( 'Size', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SLIDER,
            'range'     => [ 'px' => [ 'min' => 10, 'max' => 100 ] ],
            'default'   => [ 'size' => 16 ],
            'selectors' => [ '{{WRAPPER}} .cep-search-input, {{WRAPPER}} .cep-search-submit' => 'font-size: {{SIZE}}px;' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_input', [
            'label' => __( 'Input', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'input_text_color', [
            'label'     => __( 'Text Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .cep-search-input' => 'color: {{VALUE}};' ],
        ] );

        $this->add_control( 'input_bg_color', [
            'label'     => __( 'Background Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .cep-search-input' => 'background-color: {{VALUE}};' ],
        ] );
        
        $this->add_control( 'input_border_color', [
            'label'     => __( 'Border Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .cep-search-input' => 'border-color: {{VALUE}};' ],
        ] );

        $this->add_responsive_control( 'input_radius', [
            'label'      => __( 'Border Radius', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%', 'em' ],
            'selectors'  => [ '{{WRAPPER}} .cep-search-input' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_button', [
            'label'     => __( 'Button', 'elementor-ultra-pro' ),
            'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
            'condition' => [ 'skin' => 'classic' ],
        ] );

        $this->add_control( 'btn_text_color', [
            'label'     => __( 'Text/Icon Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .cep-search-submit' => 'color: {{VALUE}}; fill: {{VALUE}};' ],
        ] );

        $this->add_control( 'btn_bg_color', [
            'label'     => __( 'Background Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .cep-search-submit' => 'background-color: {{VALUE}};' ],
        ] );
        
        $this->add_control( 'btn_hover_bg', [
            'label'     => __( 'Hover Background', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .cep-search-submit:hover' => 'background-color: {{VALUE}}; transition: 0.2s all;' ],
        ] );

        $this->end_controls_section();
        
        $this->start_controls_section( 'style_button_minimal', [
            'label'     => __( 'Search Icon', 'elementor-ultra-pro' ),
            'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
            'condition' => [ 'skin' => 'minimal' ],
        ] );

        $this->add_control( 'icon_color_minimal', [
            'label'     => __( 'Icon Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .cep-search-minimal-icon' => 'color: {{VALUE}}; fill: {{VALUE}};' ],
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        $skin = $settings['skin'];
        $placeholder = !empty($settings['placeholder']) ? esc_attr($settings['placeholder']) : 'Search...';
        
        echo '<div class="cep-search-wrapper cep-skin-' . esc_attr($skin) . '">';
        
        echo '<form role="search" method="get" class="cep-search-form" action="' . esc_url( home_url( '/' ) ) . '" style="display:flex; width:100%; position:relative;">';
        
        if ( $skin === 'classic' ) {
            
            echo '<input type="search" class="cep-search-input" placeholder="' . $placeholder . '" value="' . get_search_query() . '" name="s" title="Search" style="flex-grow:1; padding:15px 20px; border:1px solid #ddd; outline:none; border-radius:4px 0 0 4px; border-right:none;" />';
            
            echo '<button type="submit" class="cep-search-submit" style="background:#6c63ff; color:#fff; border:none; padding:15px 25px; border-radius:0 4px 4px 0; cursor:pointer; outline:none; display:flex; align-items:center; justify-content:center; min-width:60px;">';
            if ( $settings['button_type'] === 'text' && !empty($settings['button_text']) ) {
                echo esc_html($settings['button_text']);
            } else {
                \Elementor\Icons_Manager::render_icon( $settings['icon'], [ 'aria-hidden' => 'true', 'style' => 'width:1em; height:1em;' ] );
            }
            echo '</button>';
            
        } elseif ( $skin === 'minimal' ) {
            
            echo '<input type="search" class="cep-search-input" placeholder="' . $placeholder . '" value="' . get_search_query() . '" name="s" title="Search" style="flex-grow:1; padding:15px 50px 15px 0; border:none; border-bottom:2px solid #333; outline:none; background:transparent; border-radius:0;" />';
            
            echo '<button type="submit" class="cep-search-minimal-icon" style="background:transparent; color:#333; border:none; padding:15px 0; cursor:pointer; outline:none; position:absolute; right:0; top:0; height:100%; display:flex; align-items:center;">';
            \Elementor\Icons_Manager::render_icon( $settings['icon'], [ 'aria-hidden' => 'true', 'style' => 'width:1em; height:1em;' ] );
            echo '</button>';
            
        }
        
        echo '</form>';
        echo '</div>';
        
        ?>
        <style>
            .cep-search-input::placeholder { color: #aaa; }
            .cep-search-input:focus { border-color: #6c63ff; }
            .cep-skin-minimal .cep-search-input:focus { border-bottom-color: #6c63ff; }
        </style>
        <?php
    }
}
