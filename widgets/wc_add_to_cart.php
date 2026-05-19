<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_wc_add_to_cart extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_wc_add_to_cart'; }
    public function get_title() { return __( 'Add To Cart', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-product-add-to-cart'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        // CONTENT SECTION
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Content', 'elementor-ultra-pro' ),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'source', [
            'label' => __( 'Source', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'current',
            'options' => [
                'current' => __( 'Current Product', 'elementor-ultra-pro' ),
                'custom' => __( 'Custom Product', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'product_id', [
            'label' => __( 'Product ID', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'placeholder' => __( 'e.g. 123', 'elementor-ultra-pro' ),
            'condition' => [ 'source' => 'custom' ],
            'dynamic'   => [ 'active' => true ],
        ] );

        $this->add_responsive_control( 'alignment', [
            'label' => __( 'Alignment', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'left' => [
                    'title' => __( 'Left', 'elementor-ultra-pro' ),
                    'icon' => 'eicon-text-align-left',
                ],
                'center' => [
                    'title' => __( 'Center', 'elementor-ultra-pro' ),
                    'icon' => 'eicon-text-align-center',
                ],
                'right' => [
                    'title' => __( 'Right', 'elementor-ultra-pro' ),
                    'icon' => 'eicon-text-align-right',
                ],
                'justify' => [
                    'title' => __( 'Justified', 'elementor-ultra-pro' ),
                    'icon' => 'eicon-text-align-justify',
                ],
            ],
            'selectors' => [ '{{WRAPPER}} .cep-wc_add_to_cart-wrapper' => 'text-align: {{VALUE}};' ],
        ] );

        $this->end_controls_section();

        // STYLE SECTION
        $this->start_controls_section( 'section_style_button', [
            'label' => __( 'Button Style', 'elementor-ultra-pro' ),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name' => 'button_typography',
            'selector' => '{{WRAPPER}} .button',
        ] );

        $this->start_controls_tabs( 'tabs_button_style' );

        $this->start_controls_tab( 'tab_button_normal', [ 'label' => __( 'Normal', 'elementor-ultra-pro' ) ] );

        $this->add_control( 'button_text_color', [
            'label' => __( 'Text Color', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .button' => 'color: {{VALUE}};' ],
        ] );

        $this->add_control( 'button_bg_color', [
            'label' => __( 'Background Color', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .button' => 'background-color: {{VALUE}};' ],
        ] );

        $this->end_controls_tab();

        $this->start_controls_tab( 'tab_button_hover', [ 'label' => __( 'Hover', 'elementor-ultra-pro' ) ] );

        $this->add_control( 'button_hover_color', [
            'label' => __( 'Hover Text Color', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .button:hover' => 'color: {{VALUE}};' ],
        ] );

        $this->add_control( 'button_hover_bg_color', [
            'label' => __( 'Hover Background Color', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .button:hover' => 'background-color: {{VALUE}};' ],
        ] );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control( 'button_border_radius', [
            'label' => __( 'Border Radius', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%', 'em', 'rem' ],
            'selectors' => [ '{{WRAPPER}} .button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
            'separator' => 'before',
        ] );

        $this->add_responsive_control( 'button_padding', [
            'label' => __( 'Padding', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', 'em', '%' ],
            'selectors' => [ '{{WRAPPER}} .button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $product_id = 'custom' === $settings['source'] ? absint( $settings['product_id'] ) : get_the_ID();
        
        echo '<div class="cep-wc_add_to_cart-wrapper woocommerce">';
        
        if ( $product_id && function_exists( 'wc_get_product' ) ) {
            global $product;
            $restore_product = $product;
            $product = wc_get_product( $product_id );

            if ( $product ) {
                if ( 'custom' === $settings['source'] || is_singular('product') ) {
                    if ( function_exists( 'woocommerce_template_single_add_to_cart' ) ) {
                        woocommerce_template_single_add_to_cart();
                    } else {
                        echo '<button class="single_add_to_cart_button button alt">Add to cart</button>';
                    }
                } else {
                    echo '<button class="single_add_to_cart_button button alt">Add to cart</button>';
                }
            } else {
                echo '<button class="single_add_to_cart_button button alt">Add to cart</button>';
            }
            
            $product = $restore_product;
        } else {
            if ( ! function_exists( 'wc_get_product' ) ) {
                echo '<p>' . __( 'WooCommerce is required for this widget.', 'elementor-ultra-pro' ) . '</p>';
            } else {
                echo '<button class="single_add_to_cart_button button alt">Add to cart</button>';
            }
        }
        
        echo '</div>';
    }
}
