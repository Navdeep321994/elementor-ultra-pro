<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_stripe_button extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_stripe_button'; }
    public function get_title() { return __( 'Stripe Button', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-stripe'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Stripe Setup', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'stripe_notice', [
            'type'            => \Elementor\Controls_Manager::RAW_HTML,
            'raw'             => __( '<p style="font-size:12px; line-height:1.4; color:#666;">Instead of pasting raw API Keys onto your pages, use a secure <b>Stripe Payment Link</b>. You can generate one instantly from your Stripe Dashboard under "Payment Links".</p>', 'elementor-ultra-pro' ),
            'content_classes' => 'elementor-descriptor',
        ] );
        
        $this->add_control( 'button_text', [
            'label'   => __( 'Button Text', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ],
            'default' => __( 'Pay with Stripe', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'stripe_url', [
            'label'       => __( 'Stripe Payment Link (URL)', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::URL, 'dynamic' => [ 'active' => true ],
            'placeholder' => __( 'https://buy.stripe.com/...', 'elementor-ultra-pro' ),
            'default'     => [
                'url'         => '',
                'is_external' => true,
                'nofollow'    => true,
            ],
        ] );

        $this->add_control( 'show_icon', [
            'label'        => __( 'Show Stripe Icon', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_section', [
            'label' => __( 'Button Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );
        
        $this->add_control( 'align', [
            'label'   => __( 'Alignment', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'left'   => [ 'title' => __('Left','elementor-ultra-pro'), 'icon' => 'eicon-text-align-left' ],
                'center' => [ 'title' => __('Center','elementor-ultra-pro'), 'icon' => 'eicon-text-align-center' ],
                'right'  => [ 'title' => __('Right','elementor-ultra-pro'), 'icon' => 'eicon-text-align-right' ],
                'justify'=> [ 'title' => __('Justified','elementor-ultra-pro'), 'icon' => 'eicon-text-align-justify' ],
            ],
            'default' => 'center',
            'selectors' => [
                '{{WRAPPER}} .cep-stripe-wrapper' => 'text-align: {{VALUE}};',
                '{{WRAPPER}} .cep-stripe-wrapper.justify .cep-stripe-btn' => 'width: 100%;',
            ],
        ] );

        $this->add_control( 'button_color', [
            'label'     => __( 'Background Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ],
            'default'   => '#635BFF', // Official Stripe Purple/Blue
            'selectors' => [ '{{WRAPPER}} .cep-stripe-btn' => 'background-color: {{VALUE}};' ],
        ] );

        $this->add_control( 'text_color', [
            'label'     => __( 'Text Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ],
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .cep-stripe-btn' => 'color: {{VALUE}}; fill: {{VALUE}};' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'typography',
            'selector' => '{{WRAPPER}} .cep-stripe-btn',
        ] );

        $this->add_responsive_control( 'border_radius', [
            'label'      => __( 'Border Radius', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%', 'em' ],
            'selectors'  => [ '{{WRAPPER}} .cep-stripe-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Box_Shadow::get_type(), [
            'name'     => 'button_shadow',
            'selector' => '{{WRAPPER}} .cep-stripe-btn',
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        $text = $settings['button_text'];
        $url = !empty($settings['stripe_url']['url']) ? esc_url($settings['stripe_url']['url']) : '#';
        $target = $settings['stripe_url']['is_external'] ? ' target="_blank"' : '';
        $nofollow = $settings['stripe_url']['nofollow'] ? ' rel="nofollow"' : '';
        $align_class = $settings['align'] === 'justify' ? ' justify' : '';

        // Stripe SVG Icon natively embedded for extreme performance without loading FontAwesome libraries
        $stripe_svg = '<svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" style="width:20px; height:20px; vertical-align:middle; margin-right:8px; display:inline-block;"><path d="M32 12.316C32 5.122 26.68.106 18.067.106 9.4 0 0 5.488 0 13.921 0 20.218 5.6 25.12 13.9 25.12c2.51 0 5.11-.632 7.55-1.92l-.93-5.28c-1.95 1-4.22 1.4-6.02 1.4-4.85 0-6.14-2.812-6.52-4.902h24.03l.03-.683c.03-1 .06-2.196.06-3.483zm-23.73-.204c.64-2.4 2.87-4.277 5.75-4.277 3 0 5.09 1.768 5.56 4.277H8.27zM24 23.48v16.142c0 .245.19.467.43.467h6.6v-25.04l-7.03 8.448z" fill-rule="nonzero"/></svg>';

        echo '<div class="cep-stripe_button-wrapper cep-stripe-wrapper' . esc_attr($align_class) . '">';
        
        echo '<a href="' . $url . '"' . $target . $nofollow . ' class="cep-stripe-btn" style="display:inline-block; font-family:-apple-system,BlinkMacSystemFont,\'Segoe UI\',Roboto,Helvetica,Arial,sans-serif; text-decoration:none; padding:12px 24px; font-weight:600; font-size:16px; transition:0.3s all; box-sizing:border-box;">';
        
        if ( $settings['show_icon'] === 'yes' ) {
            echo $stripe_svg;
        }
        
        echo '<span style="vertical-align:middle;">' . esc_html( $text ) . '</span>';
        echo '</a>';
        
        echo '</div>';
        
        ?>
        <style>
        .cep-stripe-btn:hover {
            opacity: 0.9;
            transform: translateY(-1px);
            filter: brightness(1.05);
        }
        .cep-stripe-btn:active {
            transform: translateY(1px);
        }
        </style>
        <?php
    }
}
