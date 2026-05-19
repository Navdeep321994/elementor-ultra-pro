<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_wc_additional_information extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_wc_additional_information'; }
    public function get_title() { return __( 'Additional Information', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-product-info'; }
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
            'default' => 'product',
            'options' => [
                'product' => __( 'Product Attributes', 'elementor-ultra-pro' ),
                'custom' => __( 'Custom', 'elementor-ultra-pro' ),
            ],
        ] );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control( 'label', [
            'label'   => __( 'Label', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Label', 'elementor-ultra-pro' ),
            'dynamic' => [ 'active' => true ],
        ] );

        $repeater->add_control( 'value', [
            'label'   => __( 'Value', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Value', 'elementor-ultra-pro' ),
            'dynamic' => [ 'active' => true ],
        ] );

        $this->add_control( 'custom_attributes', [
            'label'       => __( 'Custom Attributes', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $repeater->get_controls(),
            'default'     => [
                [ 'label' => __( 'Weight', 'elementor-ultra-pro' ), 'value' => '0.5 kg' ],
                [ 'label' => __( 'Dimensions', 'elementor-ultra-pro' ), 'value' => '10 x 10 x 10 cm' ],
            ],
            'title_field' => '{{{ label }}}',
            'condition'   => [ 'source' => 'custom' ],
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
            'selectors' => [ '{{WRAPPER}} .cep-wc_additional_information-wrapper' => 'text-align: {{VALUE}};' ],
        ] );

        $this->end_controls_section();

        // STYLE SECTION
        $this->start_controls_section( 'section_style_content', [
            'label' => __( 'Style', 'elementor-ultra-pro' ),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'heading_color', [
            'label' => __( 'Heading Color', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .woocommerce-product-attributes-item__label' => 'color: {{VALUE}};' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name' => 'heading_typography',
            'selector' => '{{WRAPPER}} .woocommerce-product-attributes-item__label',
        ] );

        $this->add_control( 'value_color', [
            'label' => __( 'Value Color', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .woocommerce-product-attributes-item__value' => 'color: {{VALUE}};' ],
            'separator' => 'before',
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name' => 'value_typography',
            'selector' => '{{WRAPPER}} .woocommerce-product-attributes-item__value',
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        echo '<div class="cep-wc_additional_information-wrapper woocommerce">';
        
        if ( 'custom' === $settings['source'] ) {
            if ( ! empty( $settings['custom_attributes'] ) ) {
                echo '<table class="woocommerce-product-attributes shop_attributes">';
                foreach ( $settings['custom_attributes'] as $item ) {
                    echo '<tr class="woocommerce-product-attributes-item">';
                    echo '<th class="woocommerce-product-attributes-item__label">' . wp_kses_post( $item['label'] ) . '</th>';
                    echo '<td class="woocommerce-product-attributes-item__value">' . wp_kses_post( $item['value'] ) . '</td>';
                    echo '</tr>';
                }
                echo '</table>';
            }
        } else {
            global $product;
            if ( $product && is_a( $product, 'WC_Product' ) ) {
                if ( function_exists( 'wc_get_template' ) ) {
                    do_action( 'woocommerce_product_additional_information', $product );
                } else {
                    echo __( 'WooCommerce not ready.', 'elementor-ultra-pro' );
                }
            } else {
                echo '<table class="woocommerce-product-attributes shop_attributes">';
                echo '<tr class="woocommerce-product-attributes-item"><th class="woocommerce-product-attributes-item__label">Weight</th>';
                echo '<td class="woocommerce-product-attributes-item__value">0.5 kg</td></tr>';
                echo '<tr class="woocommerce-product-attributes-item"><th class="woocommerce-product-attributes-item__label">Dimensions</th>';
                echo '<td class="woocommerce-product-attributes-item__value">10 &times; 10 &times; 10 cm</td></tr>';
                echo '</table>';
            }
        }
        echo '</div>';
    }
}
