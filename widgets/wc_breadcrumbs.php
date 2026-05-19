<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_wc_breadcrumbs extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_wc_breadcrumbs'; }
    public function get_title() { return __( 'WooCommerce Breadcrumbs', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-product-breadcrumbs'; }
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
            'default' => 'woocommerce',
            'options' => [
                'woocommerce' => __( 'WooCommerce', 'elementor-ultra-pro' ),
                'custom'      => __( 'Custom', 'elementor-ultra-pro' ),
            ],
        ] );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control( 'text', [
            'label'   => __( 'Text', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Item', 'elementor-ultra-pro' ),
            'dynamic' => [ 'active' => true ],
        ] );

        $repeater->add_control( 'link', [
            'label'   => __( 'Link', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::URL,
            'dynamic' => [ 'active' => true ],
        ] );

        $this->add_control( 'custom_breadcrumbs', [
            'label'       => __( 'Custom Breadcrumbs', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $repeater->get_controls(),
            'default'     => [
                [ 'text' => __( 'Home', 'elementor-ultra-pro' ), 'link' => [ 'url' => '#' ] ],
                [ 'text' => __( 'Shop', 'elementor-ultra-pro' ), 'link' => [ 'url' => '#' ] ],
                [ 'text' => __( 'Category', 'elementor-ultra-pro' ), 'link' => [ 'url' => '#' ] ],
            ],
            'title_field' => '{{{ text }}}',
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
            'selectors' => [ '{{WRAPPER}} .cep-wc_breadcrumbs-wrapper' => 'text-align: {{VALUE}};' ],
        ] );

        $this->add_control( 'separator', [
            'label'   => __( 'Separator', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => '/',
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
            'selectors' => [ '{{WRAPPER}} .woocommerce-breadcrumb' => 'color: {{VALUE}};' ],
        ] );

        $this->add_control( 'link_color', [
            'label'     => __( 'Link Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .woocommerce-breadcrumb a' => 'color: {{VALUE}};' ],
        ] );

        $this->add_control( 'link_hover_color', [
            'label'     => __( 'Link Hover Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .woocommerce-breadcrumb a:hover' => 'color: {{VALUE}};' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'typography',
            'selector' => '{{WRAPPER}} .woocommerce-breadcrumb',
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        echo '<div class="cep-wc_breadcrumbs-wrapper woocommerce">';
        
        $separator_html = ' <span class="cep-breadcrumb-separator">' . esc_html( $settings['separator'] ) . '</span> ';

        if ( 'custom' === $settings['source'] ) {
            if ( ! empty( $settings['custom_breadcrumbs'] ) ) {
                echo '<nav class="woocommerce-breadcrumb">';
                $count = count( $settings['custom_breadcrumbs'] );
                foreach ( $settings['custom_breadcrumbs'] as $index => $item ) {
                    $is_last = ( $index + 1 === $count );
                    
                    if ( ! empty( $item['link']['url'] ) && ! $is_last ) {
                        echo '<a href="' . esc_url( $item['link']['url'] ) . '">' . esc_html( $item['text'] ) . '</a>';
                    } else {
                        echo esc_html( $item['text'] );
                    }

                    if ( ! $is_last ) {
                        echo $separator_html;
                    }
                }
                echo '</nav>';
            }
        } else {
            if ( function_exists( 'woocommerce_breadcrumb' ) ) {
                woocommerce_breadcrumb( [
                    'delimiter' => $separator_html,
                ] );
            } else {
                // Preview Mockup
                echo '<nav class="woocommerce-breadcrumb">';
                echo '<a href="#">' . __( 'Home', 'elementor-ultra-pro' ) . '</a>';
                echo $separator_html;
                echo '<a href="#">' . __( 'Products', 'elementor-ultra-pro' ) . '</a>';
                echo $separator_html;
                echo __( 'Current Product', 'elementor-ultra-pro' );
                echo '</nav>';
            }
        }
        
        echo '</div>';
    }
}
