<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_site_logo extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_site_logo'; }
    public function get_title() { return __( 'Site Logo', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-site-logo'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Site Logo', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'custom_logo_override', [
            'label'   => __( 'Custom Image Override', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
            'description' => __( 'Overrides the default WordPress Customizer Site Logo globally across this widget.', 'elementor-ultra-pro' ),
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
            ],
            'selectors' => [ '{{WRAPPER}} .cep-site-logo-container' => 'text-align: {{VALUE}}; display:block;' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_section', [
            'label' => __( 'Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_responsive_control( 'width', [
            'label' => __( 'Width', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px', '%', 'vw' ],
            'selectors' => [
                '{{WRAPPER}} .cep-site-logo-img' => 'width: {{SIZE}}{{UNIT}}; max-width: 100%;',
                '{{WRAPPER}} .cep-site-logo-placeholder' => 'width: {{SIZE}}{{UNIT}};'
            ],
        ] );

        $this->add_responsive_control( 'height', [
            'label' => __( 'Height', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px', '%', 'vh' ],
            'selectors' => [
                '{{WRAPPER}} .cep-site-logo-img' => 'height: {{SIZE}}{{UNIT}};',
            ],
        ] );

        $this->add_control( 'object_fit', [
            'label'     => __( 'Object Fit', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SELECT,
            'default'   => 'contain',
            'options'   => [
                'fill'    => __( 'Fill', 'elementor-ultra-pro' ),
                'cover'   => __( 'Cover', 'elementor-ultra-pro' ),
                'contain' => __( 'Contain', 'elementor-ultra-pro' ),
            ],
            'selectors' => [ '{{WRAPPER}} .cep-site-logo-img' => 'object-fit: {{VALUE}};' ],
        ] );

        $this->add_responsive_control( 'hover_transition', [
            'label'     => __( 'Hover Transition (s)', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SLIDER,
            'range'     => [ 'px' => [ 'min' => 0, 'max' => 3, 'step' => 0.1 ] ],
            'selectors' => [ '{{WRAPPER}} .cep-site-logo-img' => 'transition: {{SIZE}}s all;' ],
        ] );

        $this->add_responsive_control( 'hover_opacity', [
            'label'     => __( 'Hover Opacity', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SLIDER,
            'range'     => [ 'px' => [ 'min' => 0, 'max' => 1, 'step' => 0.05 ] ],
            'selectors' => [ '{{WRAPPER}} .cep-site-logo-img:hover' => 'opacity: {{SIZE}};' ],
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $custom_logo_id = get_theme_mod( 'custom_logo' );
        $logo_url = '';
        $logo_alt = get_bloginfo( 'name' );

        if ( $custom_logo_id ) {
            $image = wp_get_attachment_image_src( $custom_logo_id , 'full' );
            if ( $image ) {
                $logo_url = $image[0];
            }
        }

        if ( !empty($settings['custom_logo_override']['url']) ) {
            $logo_url = esc_url($settings['custom_logo_override']['url']);
        }

        $href = '';
        if ( $settings['link_to'] === 'home' ) {
            $href = home_url( '/' );
        } elseif ( $settings['link_to'] === 'custom' && !empty($settings['custom_link']['url']) ) {
            $href = esc_url( $settings['custom_link']['url'] );
        }
        
        $target = ($settings['link_to'] === 'custom' && !empty($settings['custom_link']['is_external'])) ? ' target="_blank"' : '';
        $nofollow = ($settings['link_to'] === 'custom' && !empty($settings['custom_link']['nofollow'])) ? ' rel="nofollow"' : '';

        echo '<div class="cep-site-logo-container">';
        
        if ( !empty( $logo_url ) ) {
            $img_html = '<img src="' . esc_url($logo_url) . '" alt="' . esc_attr($logo_alt) . '" class="cep-site-logo-img" style="display:inline-block; border: none; outline: none; transition: 0.3s all;" />';
            if ( $href ) {
                echo '<a href="' . $href . '"' . $target . $nofollow . ' style="display:inline-block; text-decoration:none;">' . $img_html . '</a>';
            } else {
                echo $img_html;
            }
        } else {
            // WordPress core placeholder emulation matching native UX
            echo '<div class="cep-site-logo-placeholder" style="background:#f9f9f9; padding:20px; border:1px dashed #ccc; display:inline-block; border-radius:5px; text-align:center;">';
            echo '<i class="eicon-site-logo" style="font-size:32px; color:#aaa; margin-bottom:10px; display:block;"></i>';
            echo '<span style="font-size:12px; color:#777; font-family:sans-serif;">' . __( 'No Logo Assigned in Appearance > Customize', 'elementor-ultra-pro' ) . '</span>';
            echo '</div>';
        }
        
        echo '</div>';
    }
}
