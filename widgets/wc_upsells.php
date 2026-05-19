<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_wc_upsells extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_wc_upsells'; }
    public function get_title() { return __( 'Upsells', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-product-upsell'; }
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
                'current' => __( 'Current Product', 'elementor-ultra-pro' ),
                'custom'  => __( 'Custom Product ID', 'elementor-ultra-pro' ),
                'manual'  => __( 'Manual Selection', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_responsive_control( 'product_id', [
            'label'     => __( 'Product ID', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::NUMBER,
            'dynamic'   => [ 'active' => true ],
            'condition' => [ 'source' => 'custom' ],
        ] );

        $this->add_control( 'manual_ids', [
            'label'       => __( 'Select Products', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'description' => __( 'Enter product IDs separated by commas.', 'elementor-ultra-pro' ),
            'placeholder' => '12, 13, 14',
            'condition'   => [ 'source' => 'manual' ],
        ] );

        $this->add_control( 'fallback', [
            'label'        => __( 'Fallback to Latest', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'description'  => __( 'Show latest products if no upsells are found.', 'elementor-ultra-pro' ),
            'label_on'     => __( 'Yes', 'elementor-ultra-pro' ),
            'label_off'    => __( 'No', 'elementor-ultra-pro' ),
            'return_value' => 'yes',
            'default'      => 'yes',
            'condition'    => [ 'source!' => 'manual' ],
        ] );

        $this->add_control( 'upsells_title', [
            'label'     => __( 'Title', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::TEXT,
            'default'   => __( 'You may also like', 'elementor-ultra-pro' ),
            'dynamic'   => [ 'active' => true ],
            'separator' => 'before',
        ] );

        $this->add_responsive_control( 'columns', [
            'label'   => __( 'Columns', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 4,
            'min'     => 1,
            'max'     => 12,
        ] );

        $this->add_responsive_control( 'limit', [
            'label'   => __( 'Limit', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 4,
        ] );

        $this->add_control( 'orderby', [
            'label'   => __( 'Order By', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'rand',
            'options' => [
                'date'       => __( 'Date', 'elementor-ultra-pro' ),
                'title'      => __( 'Title', 'elementor-ultra-pro' ),
                'price'      => __( 'Price', 'elementor-ultra-pro' ),
                'popularity' => __( 'Popularity', 'elementor-ultra-pro' ),
                'rating'     => __( 'Rating', 'elementor-ultra-pro' ),
                'rand'       => __( 'Random', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'order', [
            'label'   => __( 'Order', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'DESC',
            'options' => [
                'ASC'  => __( 'ASC', 'elementor-ultra-pro' ),
                'DESC' => __( 'DESC', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->end_controls_section();

        // STYLE SECTION
        $this->start_controls_section( 'section_style_title', [
            'label' => __( 'Title', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'title_color', [
            'label'     => __( 'Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .up-sells h2' => 'color: {{VALUE}};' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'title_typography',
            'selector' => '{{WRAPPER}} .up-sells h2',
        ] );

        $this->add_responsive_control( 'title_alignment', [
            'label'     => __( 'Alignment', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::CHOOSE,
            'options'   => [
                'left'   => [ 'title' => __( 'Left', 'elementor-ultra-pro' ), 'icon' => 'eicon-text-align-left' ],
                'center' => [ 'title' => __( 'Center', 'elementor-ultra-pro' ), 'icon' => 'eicon-text-align-center' ],
                'right'  => [ 'title' => __( 'Right', 'elementor-ultra-pro' ), 'icon' => 'eicon-text-align-right' ],
            ],
            'selectors' => [ '{{WRAPPER}} .up-sells h2' => 'text-align: {{VALUE}};' ],
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        global $product;
        $original_product = $product;

        // Use filter to override the default WC title
        add_filter( 'woocommerce_product_upsells_products_heading', function() use ( $settings ) {
            return esc_html( $settings['upsells_title'] );
        } );

        echo '<div class="cep-wc_upsells-wrapper woocommerce">';

        $has_content = false;

        // 1. MANUAL SELECTION
        if ( 'manual' === $settings['source'] && ! empty( $settings['manual_ids'] ) ) {
            $ids = str_replace( ' ', '', $settings['manual_ids'] );
            echo '<h2>' . esc_html( $settings['upsells_title'] ) . '</h2>';
            echo do_shortcode( '[products ids="' . esc_attr( $ids ) . '" columns="' . esc_attr( $settings['columns'] ) . '" limit="' . esc_attr( $settings['limit'] ) . '" orderby="' . esc_attr( $settings['orderby'] ) . '" order="' . esc_attr( $settings['order'] ) . '"]' );
            $has_content = true;
        } 
        
        // 2. DYNAMIC SOURCES (Current/Custom)
        else {
            if ( 'custom' === $settings['source'] && ! empty( $settings['product_id'] ) ) {
                $product = wc_get_product( $settings['product_id'] );
            }

            if ( function_exists( 'woocommerce_upsell_display' ) ) {
                ob_start();
                woocommerce_upsell_display( 
                    $settings['limit'], 
                    $settings['columns'], 
                    $settings['orderby'], 
                    $settings['order'] 
                );
                $output = ob_get_clean();
                if ( ! empty( $output ) ) {
                    echo $output;
                    $has_content = true;
                }
            }
        }

        // 3. FALLBACK TO LATEST
        if ( ! $has_content && 'yes' === $settings['fallback'] ) {
            echo '<section class="up-sells upsells products"><h2>' . esc_html( $settings['upsells_title'] ) . '</h2>';
            echo do_shortcode( '[products columns="' . esc_attr( $settings['columns'] ) . '" limit="' . esc_attr( $settings['limit'] ) . '" orderby="date" order="DESC"]' );
            $has_content = true;
        }

        // SHOW MOCKUP IF STILL NO CONTENT (Editor ONLY)
        if ( ! $has_content && \Elementor\Plugin::instance()->editor->is_edit_mode() ) {
            echo '<section class="up-sells upsells products"><h2>' . esc_html( $settings['upsells_title'] ) . '</h2>';
            echo '<div class="elementor-alert elementor-alert-info">' . __( 'Showing mockup placeholders.', 'elementor-ultra-pro' ) . '</div>';
            echo '<ul class="products columns-' . esc_attr( $settings['columns'] ) . '">';
            for ( $i = 1; $i <= $settings['limit']; $i++ ) {
                echo '<li class="product type-product status-publish has-post-thumbnail product_cat-clothing">';
                echo '<a href="#"><img src="' . wc_placeholder_img_src() . '" style="width:100%;"><h2 class="woocommerce-loop-product__title">' . __( 'Sample Product ', 'elementor-ultra-pro' ) . $i . '</h2>';
                echo '<span class="price"><span class="woocommerce-Price-amount amount">$9.99</span></span></a>';
                echo '</li>';
            }
            echo '</ul></section>';
        }
        
        echo '</div>';

        // Restore global product
        $product = $original_product;
    }
}
