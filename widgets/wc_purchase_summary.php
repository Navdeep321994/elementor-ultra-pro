<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_wc_purchase_summary extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_wc_purchase_summary'; }
    public function get_title() { return __( 'Purchase Summary', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-purchase-summary'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        // CONTENT SECTION
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Content', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_responsive_control( 'alignment', [
            'label'     => __( 'Alignment', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::CHOOSE,
            'options'   => [
                'left'   => [ 'title' => __( 'Left', 'elementor-ultra-pro' ), 'icon' => 'eicon-text-align-left' ],
                'center' => [ 'title' => __( 'Center', 'elementor-ultra-pro' ), 'icon' => 'eicon-text-align-center' ],
                'right'  => [ 'title' => __( 'Right', 'elementor-ultra-pro' ), 'icon' => 'eicon-text-align-right' ],
            ],
            'selectors' => [ '{{WRAPPER}} .cep-wc_purchase_summary-wrapper' => 'text-align: {{VALUE}};' ],
        ] );

        $this->end_controls_section();

        // STYLE SECTION
        $this->start_controls_section( 'section_style', [
            'label' => __( 'Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'text_color', [
            'label'     => __( 'Text Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .woocommerce' => 'color: {{VALUE}};' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'typography',
            'selector' => '{{WRAPPER}} .woocommerce',
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        echo '<div class="cep-wc_purchase_summary-wrapper woocommerce">';
        
        global $wp;
        if ( isset( $wp->query_vars['order-received'] ) ) {
            $order_id = absint( $wp->query_vars['order-received'] );
            $order    = wc_get_order( $order_id );

            if ( $order ) {
                do_action( 'woocommerce_thankyou', $order_id );
            }
        } elseif ( \Elementor\Plugin::instance()->editor->is_edit_mode() ) {
            // High-quality mockup for editor
            echo '<h2>' . __( 'Thank you. Your order has been received.', 'elementor-ultra-pro' ) . '</h2>';
            echo '<ul class="woocommerce-order-overview order_details">';
            echo '<li class="woocommerce-order-overview__order order">Order number: <strong>12345</strong></li>';
            echo '<li class="woocommerce-order-overview__date date">Date: <strong>' . date_i18n( get_option( 'date_format' ) ) . '</strong></li>';
            echo '<li class="woocommerce-order-overview__total total">Total: <strong><span class="woocommerce-Price-amount amount">$99.00</span></strong></li>';
            echo '<li class="woocommerce-order-overview__payment-method method">Payment method: <strong>Cash on delivery</strong></li>';
            echo '</ul>';
            echo '<section class="woocommerce-order-details"><h2 class="woocommerce-order-details__title">Order details</h2>';
            echo '<table class="woocommerce-table woocommerce-table--order-details shop_table order_details"><thead><tr><th>Product</th><th>Total</th></tr></thead>';
            echo '<tbody><tr><td>Sample Product &times; 1</td><td>$99.00</td></tr></tbody>';
            echo '<tfoot><tr><th>Subtotal:</th><td>$99.00</td></tr><tr><th>Payment method:</th><td>Cash on delivery</td></tr><tr><th>Total:</th><td>$99.00</td></tr></tfoot></table></section>';
        } else {
            echo '<div class="elementor-alert elementor-alert-info">' . __( 'This widget only displays content on the Order Received (Thank You) page.', 'elementor-ultra-pro' ) . '</div>';
        }
        
        echo '</div>';
    }
}
