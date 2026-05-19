<?php
/**
 * CEP Expanding Video Cards Widget
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_expanding_video_cards extends \Elementor\Widget_Base {

    public function get_name()       { return 'cep_expanding_video_cards'; }
    public function get_title()      { return esc_html__( 'Expanding Video Cards', 'elementor-ultra-pro' ); }
    public function get_icon()       { return 'eicon-accordion'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    public function get_keywords()   { return [ 'expanding', 'cards', 'video', 'accordion', 'hover', 'cep' ]; }

    protected function register_controls() {

        // ── Content ──────────────────────────────────────────────────────────
        $this->start_controls_section( 'section_content', [
            'label' => esc_html__( 'Cards', 'elementor-ultra-pro' ),
        ] );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control( 'number', [
            'label'   => esc_html__( 'Number', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => '01.',
        ] );

        $repeater->add_control( 'title', [
            'label'   => esc_html__( 'Title', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => 'Wealth Management',
        ] );

        $repeater->add_control( 'description', [
            'label'   => esc_html__( 'Description', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXTAREA,
            'default' => 'Aimed at long-term value creation, our asset management services can help you reduce portfolio volatility.',
        ] );

        $repeater->add_control( 'button_text', [
            'label'   => esc_html__( 'Button Text', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => 'Explore more',
        ] );

        $repeater->add_control( 'button_link', [
            'label'   => esc_html__( 'Button Link', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::URL,
            'default' => [ 'url' => '#' ],
        ] );



        $this->add_control( 'cards', [
            'label'   => esc_html__( 'Cards', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::REPEATER,
            'fields'  => $repeater->get_controls(),
            'default' => [
                [ 'number' => '01.', 'title' => 'Wealth Management' ],
                [ 'number' => '02.', 'title' => 'Asset Management' ],
                [ 'number' => '03.', 'title' => 'Capital Markets' ],
            ],
            'title_field' => '{{{ number }}} {{{ title }}}',
        ] );

        $this->add_control( 'global_bg_video', [
            'label'   => esc_html__( 'Global Background Video URL (MP4)', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'description' => esc_html__( 'This single video will play continuously behind all cards.', 'elementor-ultra-pro' ),
            'separator' => 'before',
        ] );

        $this->end_controls_section();

        // ── Layout Settings ──────────────────────────────────────────────────
        $this->start_controls_section( 'section_layout', [
            'label' => esc_html__( 'Layout', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_responsive_control( 'widget_height', [
            'label'      => esc_html__( 'Height', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px', 'vh' ],
            'range'      => [
                'px' => [ 'min' => 200, 'max' => 1000 ],
                'vh' => [ 'min' => 10, 'max' => 100 ],
            ],
            'default'    => [ 'unit' => 'px', 'size' => 600 ],
            'selectors'  => [
                '{{WRAPPER}} .cep-evc-container' => 'height: {{SIZE}}{{UNIT}};',
            ],
        ] );

        $this->add_control( 'mask_color', [
            'label'     => esc_html__( 'Mask/Page Background Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'description' => esc_html__( 'Set this to match your page background color to seamlessly mask the video in the gaps and staggered areas.', 'elementor-ultra-pro' ),
            'selectors' => [
                '{{WRAPPER}} .cep-evc-card' => 'border-color: {{VALUE}};',
            ],
        ] );

        $this->add_responsive_control( 'gap_width', [
            'label'      => esc_html__( 'Gap Width', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 20 ] ],
            'default'    => [ 'size' => 1 ],
            'selectors'  => [
                '{{WRAPPER}} .cep-evc-card' => 'border-right-width: {{SIZE}}{{UNIT}};',
            ],
        ] );

        $this->add_responsive_control( 'stagger_amount', [
            'label'      => esc_html__( 'Stagger Amount', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px', '%' ],
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 200 ] ],
            'default'    => [ 'size' => 60 ],
            'selectors'  => [
                '{{WRAPPER}} .cep-evc-card:nth-child(odd)' => 'border-bottom-width: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} .cep-evc-card:nth-child(even)' => 'border-top-width: {{SIZE}}{{UNIT}};',
            ],
        ] );

        $this->add_control( 'flex_normal', [
            'label'   => esc_html__( 'Flex Grow (Normal)', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 1,
            'selectors' => [
                '{{WRAPPER}} .cep-evc-card' => 'flex: {{VALUE}};',
            ],
        ] );

        $this->add_control( 'flex_hover', [
            'label'   => esc_html__( 'Flex Grow (Hover)', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 3,
            'selectors' => [
                '{{WRAPPER}} .cep-evc-card:hover' => 'flex: {{VALUE}};',
            ],
        ] );

        $this->end_controls_section();

        // ── Overlays & Dimmer ────────────────────────────────────────────────
        $this->start_controls_section( 'section_style_overlays', [
            'label' => esc_html__( 'Overlays & Dimmer', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'dimmer_base', [
            'label'     => esc_html__( 'Base Dimmer Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => 'rgba(0,0,0,0.4)',
            'selectors' => [
                '{{WRAPPER}} .cep-evc-dimmer' => 'background-color: {{VALUE}};',
            ],
        ] );

        $this->add_control( 'dimmer_inactive', [
            'label'     => esc_html__( 'Inactive Card Dimmer', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => 'rgba(0,0,0,0.7)',
            'description' => esc_html__( 'Color applied to unhovered cards when one card is currently being hovered.', 'elementor-ultra-pro' ),
            'selectors' => [
                '{{WRAPPER}} .cep-evc-container:hover .cep-evc-card:not(:hover) .cep-evc-dimmer' => 'background-color: {{VALUE}}; opacity: 1;',
            ],
        ] );

        $this->add_control( 'bottom_gradient', [
            'label'     => esc_html__( 'Bottom Text Gradient', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => 'rgba(0,0,0,0.9)',
            'description' => esc_html__( 'The dark gradient at the bottom so text remains readable.', 'elementor-ultra-pro' ),
            'selectors' => [
                '{{WRAPPER}} .cep-evc-gradient' => 'background: linear-gradient(to top, {{VALUE}}, transparent);',
            ],
        ] );

        $this->add_control( 'global_hover_overlay', [
            'label'     => esc_html__( 'Hover Card Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => 'rgba(10, 15, 60, 0.95)',
            'description' => esc_html__( 'The color that covers the card when you hover it. Set opacity to 0 (transparent) if you only want to see the bright video.', 'elementor-ultra-pro' ),
            'selectors' => [
                '{{WRAPPER}} .cep-evc-overlay' => 'background: {{VALUE}};',
            ],
        ] );

        $this->end_controls_section();

        // ── Typography & Colors ──────────────────────────────────────────────
        $this->start_controls_section( 'section_style_typography', [
            'label' => esc_html__( 'Typography & Colors', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'number_color', [
            'label'     => esc_html__( 'Number Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .cep-evc-number' => 'color: {{VALUE}}' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'number_typography',
            'selector' => '{{WRAPPER}} .cep-evc-number',
        ] );

        $this->add_control( 'title_color', [
            'label'     => esc_html__( 'Title Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .cep-evc-title' => 'color: {{VALUE}}' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'title_typography',
            'selector' => '{{WRAPPER}} .cep-evc-title',
        ] );

        $this->add_control( 'desc_color', [
            'label'     => esc_html__( 'Description Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#cccccc',
            'selectors' => [ '{{WRAPPER}} .cep-evc-desc' => 'color: {{VALUE}}' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'desc_typography',
            'selector' => '{{WRAPPER}} .cep-evc-desc',
        ] );

        $this->add_control( 'btn_color', [
            'label'     => esc_html__( 'Button Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#e74c3c', // Red like in the screenshot
            'selectors' => [ '{{WRAPPER}} .cep-evc-btn' => 'color: {{VALUE}}' ],
        ] );
        
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'btn_typography',
            'selector' => '{{WRAPPER}} .cep-evc-btn',
        ] );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        // CSS specific to this widget instance
        ?>
        <style>
            .cep-evc-container {
                display: flex;
                flex-direction: row;
                width: 100%;
                position: relative;
                overflow: hidden;
            }
            .cep-evc-media {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
                z-index: 0;
            }
            .cep-evc-card {
                position: relative;
                overflow: hidden;
                cursor: pointer;
                transition: flex 0.6s cubic-bezier(0.25, 0.8, 0.25, 1);
                display: flex;
                align-items: flex-end;
                z-index: 1;
                /* Border Masking Properties */
                border-style: solid;
                border-width: 0;
                box-sizing: border-box;
            }
            .cep-evc-card:last-child {
                border-right-width: 0 !important;
            }
            /* Dimmer layer to darken unhovered cards */
            .cep-evc-dimmer {
                position: absolute;
                top: 0; left: 0; width: 100%; height: 100%;
                background: rgba(0,0,0,0.4);
                z-index: 2;
                transition: opacity 0.6s cubic-bezier(0.25, 0.8, 0.25, 1);
            }
            /* Default dark gradient so text is readable */
            .cep-evc-gradient {
                position: absolute;
                bottom: 0; left: 0; width: 100%; height: 60%;
                background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
                z-index: 3;
                transition: opacity 0.6s ease;
            }
            /* Hover Overlay - dark blue solid/gradient */
            .cep-evc-overlay {
                position: absolute;
                top: 0; left: 0; width: 100%; height: 100%;
                z-index: 4;
                opacity: 0;
                transition: opacity 0.6s cubic-bezier(0.25, 0.8, 0.25, 1);
                /* Default color if none selected */
                background: rgba(10, 15, 60, 0.95);
            }
            .cep-evc-content {
                position: relative;
                z-index: 5;
                padding: 40px;
                width: 100%;
                display: flex;
                flex-direction: column;
                justify-content: flex-end;
                height: 100%;
                box-sizing: border-box;
            }
            
            @media (max-width: 767px) {
                .cep-evc-container {
                    flex-direction: column;
                }
                .cep-evc-card {
                    border-right-width: 0 !important;
                    border-top-width: 0 !important;
                    min-height: 200px;
                }
                .cep-evc-card:nth-child(odd) {
                    border-bottom-width: 1px !important; /* Reset stagger on mobile */
                }
                .cep-evc-card:last-child {
                    border-bottom-width: 0 !important;
                }
            }
            .cep-evc-header {
                display: flex;
                flex-direction: column;
                margin-bottom: 0;
                transition: transform 0.6s cubic-bezier(0.25, 0.8, 0.25, 1), margin-bottom 0.6s;
                transform: translateY(0);
            }
            .cep-evc-number {
                font-size: 14px;
                margin-bottom: 10px;
                display: inline-block;
                position: relative;
            }
            /* Small red line under number as in screenshot */
            .cep-evc-number::after {
                content: '';
                display: block;
                width: 20px;
                height: 2px;
                background-color: #e74c3c;
                margin-top: 5px;
            }
            .cep-evc-title {
                margin: 0;
                font-size: 24px;
                font-weight: 600;
                line-height: 1.2;
                white-space: normal;
                padding-right: 15px;
            }
            .cep-evc-body {
                opacity: 0;
                max-height: 0;
                overflow: hidden;
                transition: opacity 0.4s ease, max-height 0.6s cubic-bezier(0.25, 0.8, 0.25, 1);
            }
            .cep-evc-desc {
                margin-top: 15px;
                font-size: 14px;
                line-height: 1.6;
                white-space: normal;
                min-width: 250px; /* Prevent text squishing too much */
            }
            .cep-evc-btn {
                margin-top: 20px;
                font-size: 14px;
                text-decoration: none;
                display: inline-block;
                font-weight: 500;
            }
            .cep-evc-btn:hover {
                text-decoration: underline;
            }

            /* Hover State */
            .cep-evc-container:hover .cep-evc-card:not(:hover) .cep-evc-dimmer {
                /* Defaults to opacity 0.7 if no dynamic color is set */
                opacity: 0.7; 
            }
            .cep-evc-card:hover .cep-evc-dimmer {
                opacity: 0 !important; /* Brighten hovered card */
            }
            .cep-evc-card:hover .cep-evc-overlay {
                opacity: 1;
            }
            .cep-evc-card:hover .cep-evc-gradient {
                opacity: 0;
            }
            .cep-evc-card:hover .cep-evc-header {
                transform: translateY(0);
                margin-bottom: 20px;
            }
            .cep-evc-card:hover .cep-evc-body {
                opacity: 1;
                max-height: 300px;
            }
            .cep-evc-card:hover .cep-evc-title {
                white-space: normal;
            }
            
            /* Add visual cue line before title if needed */
        </style>

        <div class="cep-evc-container">
            <?php if ( ! empty( $settings['global_bg_video'] ) ) : ?>
                <video class="cep-evc-media" src="<?php echo esc_url( $settings['global_bg_video'] ); ?>" autoplay muted loop playsinline></video>
            <?php endif; ?>

            <?php foreach ( $settings['cards'] as $index => $item ) : 
                $repeater_setting_key = $this->get_repeater_setting_key( 'title', 'cards', $index );
                $this->add_render_attribute( $repeater_setting_key, 'class', 'cep-evc-card elementor-repeater-item-' . $item['_id'] );
            ?>
                <div <?php $this->print_render_attribute_string( $repeater_setting_key ); ?>>

                    <div class="cep-evc-dimmer"></div>
                    <div class="cep-evc-gradient"></div>
                    <div class="cep-evc-overlay"></div>

                    <div class="cep-evc-content">
                        <div class="cep-evc-header">
                            <?php if ( ! empty( $item['number'] ) ) : ?>
                                <span class="cep-evc-number"><?php echo wp_kses_post( $item['number'] ); ?></span>
                            <?php endif; ?>
                            <?php if ( ! empty( $item['title'] ) ) : ?>
                                <h3 class="cep-evc-title"><?php echo wp_kses_post( $item['title'] ); ?></h3>
                            <?php endif; ?>
                        </div>
                        <div class="cep-evc-body">
                            <?php if ( ! empty( $item['description'] ) ) : ?>
                                <div class="cep-evc-desc"><?php echo wp_kses_post( $item['description'] ); ?></div>
                            <?php endif; ?>
                            <?php if ( ! empty( $item['button_text'] ) ) : 
                                $link = ! empty( $item['button_link']['url'] ) ? esc_url( $item['button_link']['url'] ) : '#';
                                $target = ! empty( $item['button_link']['is_external'] ) ? ' target="_blank"' : '';
                                $nofollow = ! empty( $item['button_link']['nofollow'] ) ? ' rel="nofollow"' : '';
                            ?>
                                <a href="<?php echo $link; ?>" class="cep-evc-btn"<?php echo $target . $nofollow; ?>>
                                    <?php echo wp_kses_post( $item['button_text'] ); ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
    }
}
