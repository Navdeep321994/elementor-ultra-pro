<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_price_list extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_price_list'; }
    public function get_title() { return __( 'Price List', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-price-list'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'List Items', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control( 'price', [
            'label'   => __( 'Price', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => '$19',
            'dynamic' => [ 'active' => true ],
        ] );

        $repeater->add_control( 'title', [
            'label'   => __( 'Title', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'First Item', 'elementor-ultra-pro' ),
            'dynamic' => [ 'active' => true ],
            'label_block' => true,
        ] );

        $repeater->add_control( 'item_description', [
            'label'   => __( 'Description', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXTAREA,
            'default' => __( 'Description for this item.', 'elementor-ultra-pro' ),
            'dynamic' => [ 'active' => true ],
        ] );

        $repeater->add_control( 'image', [
            'label'   => __( 'Image', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::MEDIA,
            'default' => [],
        ] );

        $repeater->add_control( 'link', [
            'label'   => __( 'Link', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::URL,
            'dynamic' => [ 'active' => true ],
            'placeholder' => __( 'https://your-link.com', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'price_list', [
            'label'   => __( 'Price List Items', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::REPEATER,
            'fields'  => $repeater->get_controls(),
            'default' => [
                [
                    'title' => __( 'First Item', 'elementor-ultra-pro' ),
                    'price' => '$20',
                    'item_description' => __( 'Description for this item.', 'elementor-ultra-pro' ),
                ],
                [
                    'title' => __( 'Second Item', 'elementor-ultra-pro' ),
                    'price' => '$30',
                    'item_description' => __( 'Description for this item.', 'elementor-ultra-pro' ),
                ],
                [
                    'title' => __( 'Third Item', 'elementor-ultra-pro' ),
                    'price' => '$40',
                    'item_description' => __( 'Description for this item.', 'elementor-ultra-pro' ),
                ],
            ],
            'title_field' => '{{{ title }}}',
        ] );

        $this->end_controls_section();

        // Style Section
        $this->start_controls_section( 'style_list_section', [
            'label' => __( 'List Styles', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'heading_item_style', [
            'label' => __( 'Item Style', 'elementor-ultra-pro' ),
            'type'  => \Elementor\Controls_Manager::HEADING,
        ] );

        $this->add_responsive_control( 'row_gap', [
            'label' => __( 'Row Gap', 'elementor-ultra-pro' ),
            'type'  => \Elementor\Controls_Manager::SLIDER,
            'range' => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
            'selectors' => [ '{{WRAPPER}} .cep-price-list-item' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
        ] );

        $this->add_control( 'separator_style', [
            'label'   => __( 'Separator Style', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'dotted',
            'options' => [
                'solid'  => __( 'Solid', 'elementor-ultra-pro' ),
                'dotted' => __( 'Dotted', 'elementor-ultra-pro' ),
                'dashed' => __( 'Dashed', 'elementor-ultra-pro' ),
                'double' => __( 'Double', 'elementor-ultra-pro' ),
                'none'   => __( 'None', 'elementor-ultra-pro' ),
            ],
            'selectors' => [ '{{WRAPPER}} .cep-price-list-separator' => 'border-bottom-style: {{VALUE}};' ],
        ] );

        $this->add_responsive_control( 'separator_weight', [
            'label'     => __( 'Separator Weight', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SLIDER,
            'range'     => [ 'px' => [ 'min' => 1, 'max' => 10 ] ],
            'selectors' => [ '{{WRAPPER}} .cep-price-list-separator' => 'border-bottom-width: {{SIZE}}{{UNIT}};' ],
            'condition' => [ 'separator_style!' => 'none' ],
        ] );

        $this->add_control( 'separator_color', [
            'label'     => __( 'Separator Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .cep-price-list-separator' => 'border-bottom-color: {{VALUE}};' ],
            'condition' => [ 'separator_style!' => 'none' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_image_section', [
            'label' => __( 'Image Styles', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_responsive_control( 'image_size', [
            'label'      => __( 'Image Size', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px', '%', 'em' ],
            'range'      => [ 'px' => [ 'min' => 20, 'max' => 200 ] ],
            'selectors'  => [ '{{WRAPPER}} .cep-price-list-image' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};' ],
        ] );

        $this->add_responsive_control( 'image_radius', [
            'label'      => __( 'Border Radius', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%', 'em' ],
            'selectors'  => [ '{{WRAPPER}} .cep-price-list-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ] );

        $this->add_responsive_control( 'image_spacing', [
            'label'     => __( 'Spacing', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SLIDER,
            'selectors' => [ '{{WRAPPER}} .cep-price-list-image' => 'margin-right: {{SIZE}}{{UNIT}};' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_content_section', [
            'label' => __( 'Content Styles', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'title_color', [
            'label'     => __( 'Title Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .cep-price-list-title' => 'color: {{VALUE}};' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'title_typography',
            'selector' => '{{WRAPPER}} .cep-price-list-title',
        ] );

        $this->add_control( 'price_color', [
            'label'     => __( 'Price Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .cep-price-list-price' => 'color: {{VALUE}};' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'price_typography',
            'selector' => '{{WRAPPER}} .cep-price-list-price',
        ] );

        $this->add_control( 'desc_color', [
            'label'     => __( 'Description Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .cep-price-list-description' => 'color: {{VALUE}};' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'desc_typography',
            'selector' => '{{WRAPPER}} .cep-price-list-description',
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        $list = $settings['price_list'];

        if ( empty( $list ) ) return;

        echo '<div class="cep-price-list-wrapper">';

        foreach ( $list as $item ) {
            $has_image = ! empty( $item['image']['url'] );
            $has_link = ! empty( $item['link']['url'] );
            $tag = $has_link ? 'a' : 'div';
            
            $link_attrs = '';
            if ( $has_link ) {
                $link_attrs = ' href="' . esc_url( $item['link']['url'] ) . '"';
                if ( ! empty( $item['link']['is_external'] ) ) $link_attrs .= ' target="_blank"';
                if ( ! empty( $item['link']['nofollow'] ) ) $link_attrs .= ' rel="nofollow"';
            }

            echo '<div class="cep-price-list-item" style="display: flex; align-items: flex-start; margin-bottom: 20px;">';

            if ( $has_image ) {
                echo '<div class="cep-price-list-image" style="flex-shrink: 0; margin-right: 15px; width: 60px; height: 60px;">';
                echo '<img src="' . esc_url( $item['image']['url'] ) . '" style="width: 100%; height: 100%; object-fit: cover;">';
                echo '</div>';
            }

            echo '<div class="cep-price-list-text" style="flex-grow: 1;">';
            
            echo '<' . $tag . $link_attrs . ' class="cep-price-list-header" style="display: flex; align-items: baseline; text-decoration: none; color: inherit;">';
            echo '<span class="cep-price-list-title" style="flex-shrink: 0; font-weight: bold;">' . esc_html( $item['title'] ) . '</span>';
            echo '<span class="cep-price-list-separator" style="flex-grow: 1; margin: 0 10px; border-bottom: 2px dotted #ccc; height: 1px;"></span>';
            echo '<span class="cep-price-list-price" style="flex-shrink: 0; font-weight: bold;">' . esc_html( $item['price'] ) . '</span>';
            echo '</' . $tag . '>';

            if ( ! empty( $item['item_description'] ) ) {
                echo '<div class="cep-price-list-description" style="font-size: 0.9em; margin-top: 5px; color: #666;">' . wp_kses_post( $item['item_description'] ) . '</div>';
            }

            echo '</div>'; // End text
            echo '</div>'; // End item
        }

        echo '</div>';
        ?>
        <style>
            .cep-price-list-header:hover .cep-price-list-title { text-decoration: underline; }
            .cep-price-list-item:last-child { margin-bottom: 0 !important; }
        </style>
        <?php
    }
}
