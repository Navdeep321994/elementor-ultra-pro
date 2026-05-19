<?php
if (!defined('ABSPATH')) {
    exit;
}

class CEP_animated_glow_card extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'cep_animated_glow_card';
    }

    public function get_title()
    {
        return __('Animated Glow Card', 'elementor-ultra-pro');
    }

    public function get_icon()
    {
        return 'eicon-info-box';
    }

    public function get_categories()
    {
        return ['elementor-ultra-pro'];
    }

    protected function _register_controls()
    {
        // ----------------------------------------------------------------------
        // CONTENT TAB
        // ----------------------------------------------------------------------
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Card Content', 'elementor-ultra-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'image',
            [
                'label' => __('Icon / Image', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => '',
                ],
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => __('Title', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('Glow Card Title', 'elementor-ultra-pro'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'description',
            [
                'label' => __('Description', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __('This is an animated glowing card. It features a continuously rotating conic gradient that acts as a border highlight.', 'elementor-ultra-pro'),
                'rows' => 5,
            ]
        );

        $this->add_control(
            'link',
            [
                'label' => __('Link', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => __('https://your-link.com', 'elementor-ultra-pro'),
            ]
        );

        $this->add_control(
            'alignment',
            [
                'label' => __('Alignment', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => __('Left', 'elementor-ultra-pro'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => __('Center', 'elementor-ultra-pro'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => __('Right', 'elementor-ultra-pro'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .cep-glow-card-content' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // ----------------------------------------------------------------------
        // STYLE TAB : GLOW & BORDER
        // ----------------------------------------------------------------------
        $this->start_controls_section(
            'style_glow_section',
            [
                'label' => __('Glow & Border Settings', 'elementor-ultra-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'animation_style',
            [
                'label' => __('Animation Style', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'conic',
                'options' => [
                    'conic' => __('Conic Glow Rotation', 'elementor-ultra-pro'),
                    'dash' => __('Running Border Dash', 'elementor-ultra-pro'),
                ],
            ]
        );

        $this->add_control(
            'card_bg',
            [
                'label' => __('Inner Background Color', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#292a2e',
                'selectors' => [
                    '{{WRAPPER}}' => '--cgc-inner-bg: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'glow_color_1',
            [
                'label' => __('Gradient Color 1', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#6420aa',
                'condition' => ['animation_style' => 'conic'],
                'selectors' => [
                    '{{WRAPPER}}' => '--cgc-clr-1: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'glow_color_2',
            [
                'label' => __('Gradient Color 2', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ff3ea5',
                'condition' => ['animation_style' => 'conic'],
                'selectors' => [
                    '{{WRAPPER}}' => '--cgc-clr-2: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'glow_color_3',
            [
                'label' => __('Gradient Color 3', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ff7ed4',
                'condition' => ['animation_style' => 'conic'],
                'selectors' => [
                    '{{WRAPPER}}' => '--cgc-clr-3: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'glow_blur',
            [
                'label' => __('Glow Blur (px)', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => ['min' => 0, 'max' => 100],
                ],
                'default' => [
                    'size' => 20,
                ],
                'condition' => ['animation_style' => 'conic'],
                'selectors' => [
                    '{{WRAPPER}}' => '--cgc-glow-blur: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'dash_color',
            [
                'label' => __('Dash Beam Color', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#3bff3b',
                'condition' => ['animation_style' => 'dash'],
                'selectors' => [
                    '{{WRAPPER}}' => '--cgc-dash-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'border_width',
            [
                'label' => __('Border Thickness (px)', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => ['min' => 1, 'max' => 20],
                ],
                'default' => [
                    'size' => 5,
                ],
                'selectors' => [
                    '{{WRAPPER}}' => '--cgc-border-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'border_radius',
            [
                'label' => __('Border Radius (px)', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => ['min' => 0, 'max' => 100],
                ],
                'default' => [
                    'size' => 10,
                ],
                'selectors' => [
                    '{{WRAPPER}}' => '--cgc-border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'anim_speed',
            [
                'label' => __('Animation Speed (Seconds)', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    's' => ['min' => 0.5, 'max' => 20, 'step' => 0.1],
                ],
                'default' => [
                    'size' => 4,
                ],
                'selectors' => [
                    '{{WRAPPER}}' => '--cgc-anim-speed: {{SIZE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // ----------------------------------------------------------------------
        // STYLE TAB : CARD LAYOUT & TYPOGRAPHY
        // ----------------------------------------------------------------------
        $this->start_controls_section(
            'style_layout_section',
            [
                'label' => __('Layout & Typography', 'elementor-ultra-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'card_padding',
            [
                'label' => __('Padding', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'default' => [
                    'top' => '40',
                    'bottom' => '40',
                    'left' => '30',
                    'right' => '30',
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .cep-glow-card-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'card_height',
            [
                'label' => __('Min Height', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'vh'],
                'range' => [
                    'px' => ['min' => 50, 'max' => 1000],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 300,
                ],
                'selectors' => [
                    '{{WRAPPER}} .cep-glow-card-wrapper' => 'min-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => __('Title Color', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .cep-glow-card-title' => 'color: {{VALUE}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => __('Title Typography', 'elementor-ultra-pro'),
                'selector' => '{{WRAPPER}} .cep-glow-card-title',
            ]
        );

        $this->add_control(
            'desc_color',
            [
                'label' => __('Description Color', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#a1a1aa',
                'selectors' => [
                    '{{WRAPPER}} .cep-glow-card-desc' => 'color: {{VALUE}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'desc_typography',
                'label' => __('Description Typography', 'elementor-ultra-pro'),
                'selector' => '{{WRAPPER}} .cep-glow-card-desc',
            ]
        );

        $this->add_responsive_control(
            'image_height',
            [
                'label' => __('Image / Icon Max Height', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => ['min' => 20, 'max' => 300],
                ],
                'default' => [
                    'size' => 60,
                ],
                'selectors' => [
                    '{{WRAPPER}} .cep-glow-card-icon img' => 'max-height: {{SIZE}}px;',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'image_spacing',
            [
                'label' => __('Image Bottom Spacing', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => ['min' => 0, 'max' => 100],
                ],
                'default' => [
                    'size' => 20,
                ],
                'selectors' => [
                    '{{WRAPPER}} .cep-glow-card-icon' => 'margin-bottom: {{SIZE}}px;',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();

        $title = $settings['title'];
        $desc = $settings['description'];
        $image = !empty($settings['image']['url']) ? $settings['image']['url'] : '';
        $link_url = !empty($settings['link']['url']) ? $settings['link']['url'] : '';

        $target = !empty($settings['link']['is_external']) ? ' target="_blank"' : '';
        $nofollow = !empty($settings['link']['nofollow']) ? ' rel="nofollow"' : '';

        $wrapper_tag = $link_url ? 'a' : 'div';
        $href = $link_url ? ' href="' . esc_attr($link_url) . '"' . $target . $nofollow : '';

        $uid = 'cgc-' . $this->get_id();
        $anim_style = !empty($settings['animation_style']) ? $settings['animation_style'] : 'conic';

        // Default variables for fallback (though Elementor injects them via style tag inline/external dynamically)
        // We will output CSS cleanly below.
        ?>

        <<?php echo $wrapper_tag; ?>         <?php echo $href; ?> id="<?php echo esc_attr($uid); ?>" class="cep-glow-card-wrapper
    cep-anim-style-<?php echo esc_attr($anim_style); ?>">

            <?php if ($anim_style === 'conic'): ?>
                <!-- Glow background element -->
                <div class="cep-glow-card-glow"></div>
            <?php endif; ?>

            <!-- Main card element -->
            <div class="cep-glow-card-box">
                <?php if ($anim_style === 'dash'): ?>
                    <span class="cep-dash-line cep-dash-top"></span>
                    <span class="cep-dash-line cep-dash-right"></span>
                    <span class="cep-dash-line cep-dash-bottom"></span>
                    <span class="cep-dash-line cep-dash-left"></span>
                <?php endif; ?>

                <!-- Inner content -->
                <div class="cep-glow-card-content">
                    <?php if ($image): ?>
                        <div class="cep-glow-card-icon">
                            <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($title); ?>">
                        </div>
                    <?php endif; ?>

                    <?php if ($title): ?>
                        <h3 class="cep-glow-card-title"><?php echo wp_kses_post($title); ?></h3>
                    <?php endif; ?>

                    <?php if ($desc): ?>
                        <div class="cep-glow-card-desc">
                            <?php echo wp_kses_post($desc); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </<?php echo $wrapper_tag; ?>>

        <style>
            @property --cgc-angle-<?php echo str_replace('-', '_', $uid); ?> {
                syntax: "<angle>";
                initial-value: 90deg;
                inherits: false;
            }

            #<?php echo $uid; ?>.cep-glow-card-wrapper {
                position: relative;
                width: 100%;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: stretch;
                text-decoration: none;
                transition: transform 0.3s ease;
            }

            <?php if ($wrapper_tag === 'a'): ?>
                #<?php echo $uid; ?>.cep-glow-card-wrapper:hover {
                    transform: translateY(-5px);
                }

            <?php endif; ?>

            /* CONIC GLOW ROTATION LOGIC */
            #<?php echo $uid; ?>.cep-anim-style-conic .cep-glow-card-glow,
            #<?php echo $uid; ?>.cep-anim-style-conic .cep-glow-card-box {
                max-height: 10000px;
                height: 100%;
                width: 100%;
                position: absolute;
                top: 0;
                left: 0;
                overflow: hidden;
                z-index: 0;
                border-radius: var(--cgc-border-radius, 10px);
            }

            #<?php echo $uid; ?>.cep-anim-style-conic .cep-glow-card-glow {
                filter: blur(var(--cgc-glow-blur, 20px));
            }

            #<?php echo $uid; ?>.cep-anim-style-conic .cep-glow-card-box::before,
            #<?php echo $uid; ?>.cep-anim-style-conic .cep-glow-card-glow::before {
                content: '';
                position: absolute;
                z-index: -2;
                inset: 0;
                will-change: transform, background-image;
                transform: translateZ(0);
                background: conic-gradient(from var(--cgc-angle-<?php echo str_replace('-', '_', $uid); ?>),
                        var(--cgc-inner-bg, #292a2e),
                        var(--cgc-clr-1, #6420aa),
                        var(--cgc-clr-2, #ff3ea5),
                        var(--cgc-clr-3, #ff7ed4),
                        var(--cgc-clr-2, #ff3ea5),
                        var(--cgc-clr-1, #6420aa),
                        var(--cgc-inner-bg, #292a2e));
                border-radius: inherit;
                animation: cep_glow_rotate_<?php echo str_replace('-', '_', $uid); ?> calc(var(--cgc-anim-speed, 4) * 1s) linear infinite;
            }

            #<?php echo $uid; ?>.cep-anim-style-conic .cep-glow-card-box::after {
                content: '';
                position: absolute;
                z-index: -1;
                /* border width */
                left: var(--cgc-border-width, 5px);
                top: var(--cgc-border-width, 5px);
                /* double the px from the border width */
                width: calc(100% - (var(--cgc-border-width, 5px) * 2));
                height: calc(100% - (var(--cgc-border-width, 5px) * 2));
                /* bg color */
                background: var(--cgc-inner-bg, #292a2e);
                /* inner border radius */
                border-radius: calc(var(--cgc-border-radius, 10px) - (min(var(--cgc-border-radius, 10px), var(--cgc-border-width, 5px)) * 0.5));
            }

            @keyframes cep_glow_rotate_<?php echo str_replace('-', '_', $uid); ?> {
                0% {
                    --cgc-angle-<?php echo str_replace('-', '_', $uid); ?>: 0deg;
                }

                100% {
                    --cgc-angle-<?php echo str_replace('-', '_', $uid); ?>: 360deg;
                }
            }

            /* RUNNING BORDER DASH LOGIC */
            #<?php echo $uid; ?>.cep-anim-style-dash .cep-glow-card-box {
                max-height: 10000px;
                height: 100%;
                width: 100%;
                position: absolute;
                top: 0;
                left: 0;
                overflow: hidden;
                z-index: 0;
                background: var(--cgc-inner-bg, #292a2e);
                border-radius: var(--cgc-border-radius, 10px);
                /* We inject an inner padding pseudo to restrict content if needed, but flex handles our content z-index */
            }

            #<?php echo $uid; ?>.cep-anim-style-dash .cep-dash-line {
                position: absolute;
                display: block;
                z-index: 1;
                will-change: transform;
                transform: translateZ(0);
                /* Hardware isolation */
                /* Sits above the background, under content */
            }

            #<?php echo $uid; ?>.cep-anim-style-dash .cep-dash-top {
                top: 0;
                right: 0;
                width: 100%;
                height: var(--cgc-border-width, 5px);
                background: linear-gradient(to right, transparent, var(--cgc-dash-color, #3bff3b));
                animation: cepAnimLine1 calc(var(--cgc-anim-speed, 4) * 1s) linear infinite;
            }

            #<?php echo $uid; ?>.cep-anim-style-dash .cep-dash-right {
                top: 0;
                right: 0;
                height: 100%;
                width: var(--cgc-border-width, 5px);
                background: linear-gradient(to bottom, transparent, var(--cgc-dash-color, #3bff3b));
                animation: cepAnimLine2 calc(var(--cgc-anim-speed, 4) * 1s) linear infinite;
                animation-delay: calc(var(--cgc-anim-speed, 4) * 0.5s);
            }

            #<?php echo $uid; ?>.cep-anim-style-dash .cep-dash-bottom {
                bottom: 0;
                right: 0;
                width: 100%;
                height: var(--cgc-border-width, 5px);
                background: linear-gradient(to left, transparent, var(--cgc-dash-color, #3bff3b));
                animation: cepAnimLine3 calc(var(--cgc-anim-speed, 4) * 1s) linear infinite;
            }

            #<?php echo $uid; ?>.cep-anim-style-dash .cep-dash-left {
                top: 0;
                left: 0;
                height: 100%;
                width: var(--cgc-border-width, 5px);
                background: linear-gradient(to top, transparent, var(--cgc-dash-color, #3bff3b));
                animation: cepAnimLine4 calc(var(--cgc-anim-speed, 4) * 1s) linear infinite;
                animation-delay: calc(var(--cgc-anim-speed, 4) * 0.5s);
            }

            @keyframes cepAnimLine1 {
                0% {
                    transform: translateX(-100%);
                }

                100% {
                    transform: translateX(100%);
                }
            }

            @keyframes cepAnimLine2 {
                0% {
                    transform: translateY(-100%);
                }

                100% {
                    transform: translateY(100%);
                }
            }

            @keyframes cepAnimLine3 {
                0% {
                    transform: translateX(100%);
                }

                100% {
                    transform: translateX(-100%);
                }
            }

            @keyframes cepAnimLine4 {
                0% {
                    transform: translateY(100%);
                }

                100% {
                    transform: translateY(-100%);
                }
            }

            /* Content Area */
            #<?php echo $uid; ?> .cep-glow-card-content {
                position: relative;
                z-index: 2;
                /* Needs to be above the ::after background layer */
                height: 100%;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }

            #<?php echo $uid; ?> .cep-glow-card-icon {
                display: block;
                text-align: inherit;
            }

            #<?php echo $uid; ?> .cep-glow-card-icon img {
                object-fit: contain;
                width: auto;
                display: inline-block;
            }

            #<?php echo $uid; ?> .cep-glow-card-title {
                margin: 0 0 10px 0;
                padding: 0;
            }

            #<?php echo $uid; ?> .cep-glow-card-desc {
                margin: 0;
                padding: 0;
            }

            #<?php echo $uid; ?> .cep-glow-card-desc p {
                margin-bottom: 0;
            }
        </style>

        <?php
    }
}
