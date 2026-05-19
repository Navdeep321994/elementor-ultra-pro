<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_author_box extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_author_box'; }
    public function get_title() { return __( 'Author Box', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-author-box'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        // CONTENT TAB
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Author Info', 'elementor-ultra-pro' ),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );
        
        $this->add_control( 'source', [
            'label' => __( 'Source', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'current',
            'options' => [
                'current' => __( 'Current Author', 'elementor-ultra-pro' ),
                'custom' => __( 'Custom', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'author_name', [
            'label' => __( 'Author Name', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'John Doe', 'elementor-ultra-pro' ),
            'dynamic' => [ 'active' => true ],
            'condition' => [ 'source' => 'custom' ],
        ] );

        $this->add_control( 'author_avatar', [
            'label' => __( 'Profile Picture', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
            'default' => [
                'url' => \Elementor\Utils::get_placeholder_image_src(),
            ],
            'condition' => [ 'source' => 'custom' ],
        ] );

        $this->add_control( 'author_bio', [
            'label' => __( 'Biography', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => __( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 'elementor-ultra-pro' ),
            'dynamic' => [ 'active' => true ],
            'condition' => [ 'source' => 'custom' ],
        ] );
        
        $this->add_control( 'show_avatar', [
            'label' => __( 'Show Profile Picture', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ] );

        $this->add_control( 'show_name', [
            'label' => __( 'Show Display Name', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ] );

        $this->add_control( 'name_html_tag', [
            'label' => __( 'HTML Tag', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => [
                'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'h5' => 'H5', 'h6' => 'H6', 'div' => 'div', 'span' => 'span',
            ],
            'default' => 'h4',
            'condition' => [ 'show_name' => 'yes' ],
        ] );

        $this->add_control( 'show_bio', [
            'label' => __( 'Show Biography', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ] );
        
        $this->add_control( 'link_to', [
            'label' => __( 'Link', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'default',
            'options' => [
                'none' => __( 'None', 'elementor-ultra-pro' ),
                'default' => __( 'Author Archive', 'elementor-ultra-pro' ),
                'custom' => __( 'Custom URL', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'link', [
            'label' => __( 'Custom URL', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::URL,
            'dynamic' => [ 'active' => true ],
            'placeholder' => __( 'https://your-link.com', 'elementor-ultra-pro' ),
            'condition' => [ 'link_to' => 'custom' ],
        ] );
        
        $this->add_control( 'show_archive_button', [
            'label' => __( 'Archive Button', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => '',
            'condition' => [ 'link_to!' => 'none' ],
            'separator' => 'before',
        ] );
        
        $this->add_control( 'archive_button_text', [
            'label' => __( 'Archive Button Text', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'All Posts', 'elementor-ultra-pro' ),
            'dynamic' => [ 'active' => true ],
            'condition' => [ 
                'link_to!' => 'none',
                'show_archive_button' => 'yes',
            ],
        ] );

        $this->end_controls_section();

        // STYLE OVERALL & LAYOUT
        $this->start_controls_section( 'section_style_layout', [
            'label' => __( 'Layout', 'elementor-ultra-pro' ),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'layout', [
            'label' => __( 'Layout', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'left' => [
                    'title' => __( 'Left', 'elementor-ultra-pro' ),
                    'icon' => 'eicon-h-align-left',
                ],
                'top' => [
                    'title' => __( 'Above', 'elementor-ultra-pro' ),
                    'icon' => 'eicon-v-align-top',
                ],
                'right' => [
                    'title' => __( 'Right', 'elementor-ultra-pro' ),
                    'icon' => 'eicon-h-align-right',
                ],
            ],
            'default' => 'left',
            'prefix_class' => 'cep-author-layout-',
        ] );
        
        $this->add_control( 'alignment', [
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
            'prefix_class' => 'cep-author-align-',
        ] );

        $this->end_controls_section();

        // STYLE IMAGE
        $this->start_controls_section( 'section_style_image', [
            'label' => __( 'Image', 'elementor-ultra-pro' ),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            'condition' => [ 'show_avatar' => 'yes' ],
        ] );

        $this->add_responsive_control( 'image_size', [
            'label' => __( 'Image Size', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'range' => [
                'px' => [ 'min' => 10, 'max' => 200 ],
            ],
            'selectors' => [
                '{{WRAPPER}} .cep-author-avatar img' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
            ],
        ] );

        $this->add_responsive_control( 'image_gap', [
            'label' => __( 'Gap', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'range' => [
                'px' => [ 'min' => 0, 'max' => 100 ],
            ],
            'selectors' => [
                '{{WRAPPER}}.cep-author-layout-left .cep-author-avatar' => 'margin-right: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}}.cep-author-layout-right .cep-author-avatar' => 'margin-left: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}}.cep-author-layout-top .cep-author-avatar' => 'margin-bottom: {{SIZE}}{{UNIT}};',
            ],
        ] );

        $this->add_responsive_control( 'image_border_radius', [
            'label' => __( 'Border Radius', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%', 'em', 'rem' ],
            'selectors' => [
                '{{WRAPPER}} .cep-author-avatar img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ] );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'image_box_shadow',
                'selector' => '{{WRAPPER}} .cep-author-avatar img',
            ]
        );

        $this->end_controls_section();

        // STYLE TEXT
        $this->start_controls_section( 'section_style_text', [
            'label' => __( 'Text', 'elementor-ultra-pro' ),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ] );
        
        $this->add_control( 'heading_name_style', [
            'label' => __( 'Name', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::HEADING,
            'separator' => 'before',
            'condition' => [ 'show_name' => 'yes' ],
        ] );

        $this->add_control( 'name_color', [
            'label' => __( 'Color', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .cep-author-name' => 'color: {{VALUE}};',
                '{{WRAPPER}} .cep-author-name a' => 'color: {{VALUE}};',
            ],
            'condition' => [ 'show_name' => 'yes' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name' => 'name_typography',
            'selector' => '{{WRAPPER}} .cep-author-name',
            'condition' => [ 'show_name' => 'yes' ],
        ] );

        $this->add_control( 'heading_bio_style', [
            'label' => __( 'Biography', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::HEADING,
            'separator' => 'before',
            'condition' => [ 'show_bio' => 'yes' ],
        ] );

        $this->add_control( 'bio_color', [
            'label' => __( 'Color', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .cep-author-bio' => 'color: {{VALUE}};' ],
            'condition' => [ 'show_bio' => 'yes' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name' => 'bio_typography',
            'selector' => '{{WRAPPER}} .cep-author-bio',
            'condition' => [ 'show_bio' => 'yes' ],
        ] );

        $this->end_controls_section();

        // STYLE BUTTON
        $this->start_controls_section( 'section_style_button', [
            'label' => __( 'Button', 'elementor-ultra-pro' ),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            'condition' => [ 
                'link_to!' => 'none',
                'show_archive_button' => 'yes',
            ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name' => 'button_typography',
            'selector' => '{{WRAPPER}} .cep-author-button',
        ] );

        $this->start_controls_tabs( 'tabs_button_style' );

        $this->start_controls_tab(
            'tab_button_normal',
            [
                'label' => __( 'Normal', 'elementor-ultra-pro' ),
            ]
        );

        $this->add_control( 'button_text_color', [
            'label' => __( 'Text Color', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .cep-author-button' => 'color: {{VALUE}};' ],
        ] );

        $this->add_control( 'button_bg_color', [
            'label' => __( 'Background Color', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .cep-author-button' => 'background-color: {{VALUE}};' ],
        ] );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_button_hover',
            [
                'label' => __( 'Hover', 'elementor-ultra-pro' ),
            ]
        );

        $this->add_control( 'button_hover_color', [
            'label' => __( 'Text Color', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .cep-author-button:hover' => 'color: {{VALUE}};' ],
        ] );

        $this->add_control( 'button_hover_bg_color', [
            'label' => __( 'Background Color', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .cep-author-button:hover' => 'background-color: {{VALUE}};' ],
        ] );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control( 'button_border_radius', [
            'label' => __( 'Border Radius', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%', 'em', 'rem' ],
            'selectors' => [ '{{WRAPPER}} .cep-author-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
            'separator' => 'before',
        ] );

        $this->add_responsive_control( 'button_padding', [
            'label' => __( 'Padding', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', 'em', '%' ],
            'selectors' => [ '{{WRAPPER}} .cep-author-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();

        $author = wp_get_current_user();
        
        // Setup data based on source
        $avatar     = '';
        $name       = '';
        $bio        = '';
        $author_url = '';
        
        if ( 'custom' === $settings['source'] ) {
            $avatar = ! empty( $settings['author_avatar']['url'] ) ? $settings['author_avatar']['url'] : '';
            $name   = ! empty( $settings['author_name'] ) ? $settings['author_name'] : '';
            $bio    = ! empty( $settings['author_bio'] ) ? $settings['author_bio'] : '';
        } else {
            if ( $author->exists() ) {
                $avatar_url = get_avatar_url( $author->ID, ['size' => 200] );
                $avatar     = $avatar_url ? $avatar_url : '';
                $name       = $author->display_name;
                $bio        = get_the_author_meta( 'description', $author->ID );
                $author_url = get_author_posts_url( $author->ID );
            }
        }

        // Setup Link
        $link_html_open  = '';
        $link_html_close = '';
        $actual_url      = '';
        
        if ( 'none' !== $settings['link_to'] ) {
            if ( 'custom' === $settings['link_to'] && ! empty( $settings['link']['url'] ) ) {
                $actual_url   = $settings['link']['url'];
                $is_external  = $settings['link']['is_external'] ? ' target="_blank"' : '';
                $is_nofollow  = $settings['link']['nofollow'] ? ' rel="nofollow"' : '';
                $link_html_open = '<a href="' . esc_url( $actual_url ) . '"' . $is_external . $is_nofollow . '>';
            } elseif ( 'default' === $settings['link_to'] && ! empty( $author_url ) ) {
                $actual_url = $author_url;
                $link_html_open = '<a href="' . esc_url( $actual_url ) . '">';
            }
            if ( ! empty( $link_html_open ) ) {
                $link_html_close = '</a>';
            }
        }

        $tag = \Elementor\Utils::validate_html_tag( $settings['name_html_tag'] );
        
        echo '<div class="cep-author-box">';
        
        // Avatar
        if ( 'yes' === $settings['show_avatar'] && ! empty( $avatar ) ) {
            echo '<div class="cep-author-avatar">';
            echo $link_html_open;
            echo '<img src="' . esc_url( $avatar ) . '" alt="' . esc_attr( wp_strip_all_tags($name) ) . '">';
            echo $link_html_close;
            echo '</div>';
        }
        
        // Content
        echo '<div class="cep-author-content">';
        
        if ( 'yes' === $settings['show_name'] && ! empty( $name ) ) {
            echo '<' . $tag . ' class="cep-author-name">';
            echo $link_html_open . wp_kses_post( $name ) . $link_html_close;
            echo '</' . $tag . '>';
        }

        if ( 'yes' === $settings['show_bio'] && ! empty( $bio ) ) {
            echo '<div class="cep-author-bio">' . wp_kses_post( $bio ) . '</div>';
        }

        if ( 'yes' === $settings['show_archive_button'] && ! empty( $actual_url ) ) {
            $btn_text = ! empty( $settings['archive_button_text'] ) ? $settings['archive_button_text'] : __( 'All Posts', 'elementor-ultra-pro' );
            echo '<div class="cep-author-button-wrapper" style="margin-top:15px;">';
            echo $link_html_open . '<span class="cep-author-button" style="display:inline-block; padding:10px 20px; transition:all 0.3s; background:#333; color:#fff; text-decoration:none;">' . esc_html( $btn_text ) . '</span>' . $link_html_close;
            echo '</div>';
        }

        echo '</div>'; // end content
        echo '</div>'; // end box
        
    }
}
