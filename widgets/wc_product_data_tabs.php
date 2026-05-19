<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_wc_product_data_tabs extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_wc_product_data_tabs'; }
    public function get_title() { return __( 'Product Data Tabs', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-product-tabs'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Content', 'elementor-ultra-pro' ),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'source', [
            'label'   => __( 'Source', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'current',
            'options' => [
                'current' => __( 'Current Product', 'elementor-ultra-pro' ),
                'custom'  => __( 'Custom Product ID', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'product_id', [
            'label'     => __( 'Product ID', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::TEXT,
            'condition' => [ 'source' => 'custom' ],
        ] );

        $this->end_controls_section();

        // STYLE TABS
        $this->start_controls_section( 'style_tabs_section', [
            'label' => __( 'Tabs Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'tabs_typography',
            'selector' => '{{WRAPPER}} .woocommerce-tabs .tabs li a',
        ] );

        $this->start_controls_tabs( 'tabs_style_tabs' );

        $this->start_controls_tab( 'tabs_normal', [ 'label' => __( 'Normal', 'elementor-ultra-pro' ) ] );
        $this->add_control( 'tabs_text_color', [
            'label'     => __( 'Text Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .woocommerce-tabs .tabs li a' => 'color: {{VALUE}}' ],
        ] );
        $this->add_control( 'tabs_bg_color', [
            'label'     => __( 'Background Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .woocommerce-tabs .tabs li' => 'background-color: {{VALUE}}' ],
        ] );
        $this->end_controls_tab();

        $this->start_controls_tab( 'tabs_hover', [ 'label' => __( 'Hover', 'elementor-ultra-pro' ) ] );
        $this->add_control( 'tabs_text_color_hover', [
            'label'     => __( 'Text Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .woocommerce-tabs .tabs li:hover a' => 'color: {{VALUE}}' ],
        ] );
        $this->add_control( 'tabs_bg_color_hover', [
            'label'     => __( 'Background Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .woocommerce-tabs .tabs li:hover' => 'background-color: {{VALUE}}' ],
        ] );
        $this->end_controls_tab();

        $this->start_controls_tab( 'tabs_active', [ 'label' => __( 'Active', 'elementor-ultra-pro' ) ] );
        $this->add_control( 'tabs_text_color_active', [
            'label'     => __( 'Text Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .woocommerce-tabs .tabs li.active a' => 'color: {{VALUE}}' ],
        ] );
        $this->add_control( 'tabs_bg_color_active', [
            'label'     => __( 'Background Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .woocommerce-tabs .tabs li.active' => 'background-color: {{VALUE}}' ],
        ] );
        $this->add_control( 'tabs_border_color_active', [
            'label'     => __( 'Border Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .woocommerce-tabs .tabs li.active' => 'border-top-color: {{VALUE}}' ],
        ] );
        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control( 'tabs_alignment', [
            'label'   => __( 'Alignment', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'left'   => [ 'title' => __( 'Left', 'elementor-ultra-pro' ), 'icon' => 'eicon-text-align-left' ],
                'center' => [ 'title' => __( 'Center', 'elementor-ultra-pro' ), 'icon' => 'eicon-text-align-center' ],
                'right'  => [ 'title' => __( 'Right', 'elementor-ultra-pro' ), 'icon' => 'eicon-text-align-right' ],
            ],
            'selectors' => [ '{{WRAPPER}} .woocommerce-tabs .tabs' => 'text-align: {{VALUE}}' ],
        ] );

        $this->end_controls_section();

        // STYLE CONTENT
        $this->start_controls_section( 'style_content_section', [
            'label' => __( 'Content Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'content_typography',
            'selector' => '{{WRAPPER}} .woocommerce-tabs .woocommerce-Tabs-panel',
        ] );

        $this->add_control( 'content_text_color', [
            'label'     => __( 'Text Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .woocommerce-tabs .woocommerce-Tabs-panel' => 'color: {{VALUE}}' ],
        ] );

        $this->add_control( 'content_bg_color', [
            'label'     => __( 'Background Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .woocommerce-tabs .woocommerce-Tabs-panel' => 'background-color: {{VALUE}}' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Border::get_type(), [
            'name'     => 'content_border',
            'selector' => '{{WRAPPER}} .woocommerce-tabs .woocommerce-Tabs-panel',
        ] );

        $this->add_responsive_control( 'content_padding', [
            'label'      => __( 'Padding', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', 'em', '%' ],
            'selectors'  => [ '{{WRAPPER}} .woocommerce-tabs .woocommerce-Tabs-panel' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        global $product;

        $old_product = $product;
        $product_id = 0;

        if ( 'custom' === $settings['source'] && ! empty( $settings['product_id'] ) ) {
            $product_id = absint( $settings['product_id'] );
        } elseif ( is_singular( 'product' ) ) {
            $product_id = get_the_ID();
        }

        if ( $product_id ) {
            $product = wc_get_product( $product_id );
        }

        echo '<div class="cep-wc_product_data_tabs-wrapper woocommerce">';
        
        if ( is_a( $product, 'WC_Product' ) ) {
            woocommerce_output_product_data_tabs();
        } else {
            // Editor Mockup
            if ( \Elementor\Plugin::instance()->editor->is_edit_mode() ) {
                ?>
                <div class="woocommerce-tabs wc-tabs-wrapper">
                    <ul class="tabs wc-tabs" role="tablist">
                        <li class="description_tab active" role="tab">
                            <a href="#tab-description"><?php esc_html_e( 'Description', 'woocommerce' ); ?></a>
                        </li>
                        <li class="additional_information_tab" role="tab">
                            <a href="#tab-additional_information"><?php esc_html_e( 'Additional information', 'woocommerce' ); ?></a>
                        </li>
                        <li class="reviews_tab" role="tab">
                            <a href="#tab-reviews"><?php esc_html_e( 'Reviews (0)', 'woocommerce' ); ?></a>
                        </li>
                    </ul>
                    <div class="woocommerce-Tabs-panel woocommerce-Tabs-panel--description panel entry-content wc-tab" id="tab-description" role="tabpanel" style="display: block;">
                        <h2><?php esc_html_e( 'Description', 'woocommerce' ); ?></h2>
                        <p><?php esc_html_e( 'This is a mockup of the Product Data Tabs. Real data will be displayed on your product pages.', 'elementor-ultra-pro' ); ?></p>
                    </div>
                </div>
                <?php
            } else {
                echo '<div class="woocommerce-tabs">' . esc_html__( 'Product not found.', 'elementor-ultra-pro' ) . '</div>';
            }
        }

        echo '</div>';

        // Restore global product
        $product = $old_product;
    }
}
