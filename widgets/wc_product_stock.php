<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_wc_product_stock extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_wc_product_stock'; }
    public function get_title() { return __( 'Product Stock', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-product-stock'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        // CONTENT SECTION
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Content', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'source', [
            'label'   => __( 'Source', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'default',
            'options' => [
                'default' => __( 'Product Stock', 'elementor-ultra-pro' ),
                'custom'  => __( 'Custom', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'custom_text', [
            'label'       => __( 'Custom Stock Text', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'placeholder' => __( 'e.g. 10 in stock', 'elementor-ultra-pro' ),
            'condition'   => [ 'source' => 'custom' ],
            'dynamic'     => [ 'active' => true ],
        ] );

        $this->add_responsive_control( 'alignment', [
            'label'     => __( 'Alignment', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::CHOOSE,
            'options'   => [
                'left'   => [ 'title' => __( 'Left', 'elementor-ultra-pro' ), 'icon' => 'eicon-text-align-left' ],
                'center' => [ 'title' => __( 'Center', 'elementor-ultra-pro' ), 'icon' => 'eicon-text-align-center' ],
                'right'  => [ 'title' => __( 'Right', 'elementor-ultra-pro' ), 'icon' => 'eicon-text-align-right' ],
            ],
            'selectors' => [ '{{WRAPPER}} .cep-wc_product_stock-wrapper' => 'text-align: {{VALUE}};' ],
        ] );

        $this->end_controls_section();

        // STYLE SECTION
        $this->start_controls_section( 'section_style', [
            'label' => __( 'Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'in_stock_color', [
            'label'     => __( 'In Stock Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .in-stock' => 'color: {{VALUE}};' ],
        ] );

        $this->add_control( 'out_of_stock_color', [
            'label'     => __( 'Out of Stock Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .out-of-stock' => 'color: {{VALUE}};' ],
        ] );

        $this->add_control( 'low_stock_color', [
            'label'     => __( 'Low Stock Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .low-stock' => 'color: {{VALUE}};' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'typography',
            'selector' => '{{WRAPPER}} .cep-wc_product_stock-wrapper',
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        echo '<div class="cep-wc_product_stock-wrapper woocommerce">';
        
        if ( 'custom' === $settings['source'] ) {
            echo '<p class="stock in-stock">' . wp_kses_post( $settings['custom_text'] ) . '</p>';
        } else {
            global $product;
            if ( $product && is_a( $product, 'WC_Product' ) ) {
                if ( function_exists( 'wc_get_stock_html' ) ) {
                    echo wc_get_stock_html( $product );
                } else {
                    echo __( 'WooCommerce not active.', 'elementor-ultra-pro' );
                }
            } else {
                echo '<p class="stock in-stock">' . __( 'In stock', 'elementor-ultra-pro' ) . '</p>';
            }
        }
        
        echo '</div>';
    }
}
