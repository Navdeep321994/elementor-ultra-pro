<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_wc_cart extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_wc_cart'; }
    public function get_title() { return __( 'Cart', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-cart'; }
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
            'default' => 'current',
            'options' => [
                'current' => __( 'Current Cart', 'elementor-ultra-pro' ),
                'custom'  => __( 'Custom (Manual)', 'elementor-ultra-pro' ),
            ],
        ] );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control( 'product_title', [
            'label'   => __( 'Product Title', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Sample Product', 'elementor-ultra-pro' ),
            'dynamic' => [ 'active' => true ],
        ] );

        $repeater->add_control( 'product_price', [
            'label'   => __( 'Price', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => '$19.99',
            'dynamic' => [ 'active' => true ],
        ] );

        $repeater->add_responsive_control( 'product_quantity', [
            'label'   => __( 'Quantity', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 1,
        ] );

        $this->add_control( 'custom_items', [
            'label'       => __( 'Custom Cart Items', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $repeater->get_controls(),
            'default'     => [
                [ 'product_title' => __( 'Cool T-Shirt', 'elementor-ultra-pro' ), 'product_price' => '$25.00', 'product_quantity' => 1 ],
                [ 'product_title' => __( 'Awesome Cap', 'elementor-ultra-pro' ), 'product_price' => '$15.00', 'product_quantity' => 2 ],
            ],
            'title_field' => '{{{ product_title }}}',
            'condition'   => [ 'source' => 'custom' ],
        ] );

        $this->add_responsive_control( 'alignment', [
            'label'     => __( 'Alignment', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::CHOOSE,
            'options'   => [
                'left'   => [ 'title' => __( 'Left', 'elementor-ultra-pro' ), 'icon' => 'eicon-text-align-left' ],
                'center' => [ 'title' => __( 'Center', 'elementor-ultra-pro' ), 'icon' => 'eicon-text-align-center' ],
                'right'  => [ 'title' => __( 'Right', 'elementor-ultra-pro' ), 'icon' => 'eicon-text-align-right' ],
            ],
            'selectors' => [ '{{WRAPPER}} .cep-wc_cart-wrapper' => 'text-align: {{VALUE}};' ],
        ] );

        $this->end_controls_section();

        // STYLE SECTION
        $this->start_controls_section( 'section_style', [
            'label' => __( 'Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'main_typography',
            'selector' => '{{WRAPPER}} .woocommerce-cart-form, {{WRAPPER}} .cart-collaterals',
        ] );

        $this->add_control( 'text_color', [
            'label'     => __( 'Text Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .woocommerce' => 'color: {{VALUE}};' ],
        ] );

        $this->add_control( 'button_heading', [
            'label'     => __( 'Buttons', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::HEADING,
            'separator' => 'before',
        ] );

        $this->start_controls_tabs( 'tabs_button_style' );

        $this->start_controls_tab( 'tab_button_normal', [ 'label' => __( 'Normal', 'elementor-ultra-pro' ) ] );

        $this->add_control( 'button_color', [
            'label'     => __( 'Button Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .button' => 'background-color: {{VALUE}};' ],
        ] );

        $this->add_control( 'button_text_color', [
            'label'     => __( 'Button Text Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .button' => 'color: {{VALUE}};' ],
        ] );

        $this->end_controls_tab();

        $this->start_controls_tab( 'tab_button_hover', [ 'label' => __( 'Hover', 'elementor-ultra-pro' ) ] );

        $this->add_control( 'button_hover_color', [
            'label'     => __( 'Button Hover Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .button:hover' => 'background-color: {{VALUE}};' ],
        ] );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        echo '<div class="cep-wc_cart-wrapper woocommerce">';
        
        if ( 'custom' === $settings['source'] ) {
            if ( ! empty( $settings['custom_items'] ) ) {
                echo '<table class="shop_table shop_table_responsive cart">';
                echo '<thead><tr><th class="product-name">' . __( 'Product', 'elementor-ultra-pro' ) . '</th><th class="product-price">' . __( 'Price', 'elementor-ultra-pro' ) . '</th><th class="product-quantity">' . __( 'Quantity', 'elementor-ultra-pro' ) . '</th><th class="product-subtotal">' . __( 'Subtotal', 'elementor-ultra-pro' ) . '</th></tr></thead>';
                echo '<tbody>';
                foreach ( $settings['custom_items'] as $item ) {
                    echo '<tr class="cart_item">';
                    echo '<td class="product-name">' . esc_html( $item['product_title'] ) . '</td>';
                    echo '<td class="product-price">' . esc_html( $item['product_price'] ) . '</td>';
                    echo '<td class="product-quantity">' . esc_html( $item['product_quantity'] ) . '</td>';
                    echo '<td class="product-subtotal">' . esc_html( $item['product_price'] ) . '</td>';
                    echo '</tr>';
                }
                echo '</tbody>';
                echo '</table>';
            }
        } else {
            if ( function_exists( 'WC' ) ) {
                if ( ! is_null( WC()->cart ) && ! WC()->cart->is_empty() ) {
                    echo do_shortcode( '[woocommerce_cart]' );
                } else {
                    if ( \Elementor\Plugin::instance()->editor->is_edit_mode() ) {
                        echo '<div class="elementor-alert elementor-alert-info">' . __( 'Your cart is currently empty. Add products to see the cart summary.', 'elementor-ultra-pro' ) . '</div>';
                        echo do_shortcode( '[woocommerce_cart]' );
                    } else {
                        echo do_shortcode( '[woocommerce_cart]' );
                    }
                }
            } else {
                echo '<div class="elementor-alert elementor-alert-warning">' . __( 'WooCommerce not active.', 'elementor-ultra-pro' ) . '</div>';
                // Show a mockup in editor if WC is off
                if ( \Elementor\Plugin::instance()->editor->is_edit_mode() ) {
                    echo '<table class="shop_table cart"><thead><tr><th>Product</th><th>Price</th><th>Qty</th></tr></thead><tbody><tr><td>Sample Item</td><td>$10.00</td><td>1</td></tr></tbody></table>';
                }
            }
        }
        
        echo '</div>';
    }
}
