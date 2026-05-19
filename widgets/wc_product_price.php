<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_wc_product_price extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_wc_product_price'; }
    public function get_title() { return __( 'Product Price', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-product-price'; }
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
            'default' => 'default',
            'options' => [
                'default' => __( 'Product Price', 'elementor-ultra-pro' ),
                'custom' => __( 'Custom', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'custom_price', [
            'label' => __( 'Custom Price', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => '$99.99',
            'dynamic' => [ 'active' => true ],
            'condition' => [ 'source' => 'custom' ],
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
            ],
            'default' => 'left',
            'prefix_class' => 'elementor-align-',
            'selectors' => [ '{{WRAPPER}} .cep-wc_product_price-wrapper' => 'text-align: {{VALUE}};' ],
        ] );

        $this->end_controls_section();

        // STYLE SECTION
        $this->start_controls_section( 'section_style_price', [
            'label' => __( 'Price Style', 'elementor-ultra-pro' ),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'price_color', [
            'label' => __( 'Color', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .price, {{WRAPPER}} .amount' => 'color: {{VALUE}};' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name' => 'price_typography',
            'selector' => '{{WRAPPER}} .price, {{WRAPPER}} .amount',
        ] );

        $this->add_control( 'sale_price_heading', [
            'label' => __( 'Sale Price', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::HEADING,
            'separator' => 'before',
        ] );

        $this->add_control( 'sale_price_color', [
            'label' => __( 'Sale Price Color', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} ins .amount' => 'color: {{VALUE}};' ],
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        echo '<div class="cep-wc_product_price-wrapper woocommerce">';
        
        if ( 'custom' === $settings['source'] ) {
            $price = ! empty( $settings['custom_price'] ) ? $settings['custom_price'] : '$99.99';
            echo '<p class="price"><span class="woocommerce-Price-amount amount">' . wp_kses_post( $price ) . '</span></p>';
        } else {
            if( function_exists('woocommerce_template_single_price') && is_singular('product') ) { 
                woocommerce_template_single_price(); 
            } else { 
                echo '<p class="price"><span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol">$</span>99.99</bdi></span></p>'; 
            }
        }
        echo '</div>';
    }
}
