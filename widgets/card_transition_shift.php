<?php
if (!defined('ABSPATH')) {
    exit;
}

class CEP_card_transition_shift extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'cep_card_transition_shift';
    }

    public function get_title()
    {
        return __('Card Transition Shift', 'elementor-ultra-pro');
    }

    public function get_icon()
    {
        return 'eicon-gallery-grid';
    }

    public function get_categories()
    {
        return ['elementor-ultra-pro'];
    }

    protected function _register_controls()
    {
        // ----------------------------------------------------------------------
        // CONTENT TAB : CARD 1
        // ----------------------------------------------------------------------
        $this->start_controls_section(
            'card1_section',
            [
                'label' => __('Top Card', 'elementor-ultra-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'c1_image',
            [
                'label' => __('Background Image', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_control(
            'c1_title',
            [
                'label' => __('Title', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('Mountain View', 'elementor-ultra-pro'),
            ]
        );

        $this->add_control(
            'c1_desc',
            [
                'label' => __('Description', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __('Explore the breathtaking heights of natural wonders. These majestic mountains offer spectacular views.', 'elementor-ultra-pro'),
            ]
        );

        $this->end_controls_section();

        // ----------------------------------------------------------------------
        // CONTENT TAB : CARD 2
        // ----------------------------------------------------------------------
        $this->start_controls_section(
            'card2_section',
            [
                'label' => __('Bottom Left Card', 'elementor-ultra-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'c2_image',
            [
                'label' => __('Background Image', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_control(
            'c2_title',
            [
                'label' => __('Title', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('Calm Waters', 'elementor-ultra-pro'),
            ]
        );

        $this->add_control(
            'c2_desc',
            [
                'label' => __('Description', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __('Experience the serene beauty of this peaceful lake destination. Perfect for relaxation.', 'elementor-ultra-pro'),
            ]
        );

        $this->end_controls_section();

        // ----------------------------------------------------------------------
        // CONTENT TAB : CARD 3
        // ----------------------------------------------------------------------
        $this->start_controls_section(
            'card3_section',
            [
                'label' => __('Bottom Right Card', 'elementor-ultra-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'c3_image',
            [
                'label' => __('Background Image', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_control(
            'c3_title',
            [
                'label' => __('Title', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('Forest Journey', 'elementor-ultra-pro'),
            ]
        );

        $this->add_control(
            'c3_desc',
            [
                'label' => __('Description', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __('Discover the mysteries hidden within ancient forests among the towering trees.', 'elementor-ultra-pro'),
            ]
        );

        $this->end_controls_section();

        // ----------------------------------------------------------------------
        // STYLE TAB
        // ----------------------------------------------------------------------
        $this->start_controls_section(
            'style_layout',
            [
                'label' => __('Layout & Styles', 'elementor-ultra-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'container_max_width',
            [
                'label' => __('Container Size (px)', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => ['min' => 250, 'max' => 1000, 'step' => 10],
                ],
                'default' => ['size' => 512],
                'selectors' => [
                    '{{WRAPPER}} .cts-container' => 'width: {{SIZE}}{{UNIT}}; height: calc({{SIZE}}{{UNIT}} - 7px);',
                ],
            ]
        );

        $this->add_responsive_control(
            'container_radius',
            [
                'label' => __('Container Border Radius', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => ['min' => 0, 'max' => 50],
                ],
                'default' => ['size' => 16],
                'selectors' => [
                    '{{WRAPPER}} .cts-container' => '--cts-container-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'card_radius',
            [
                'label' => __('Inner Cards Border Radius', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => ['min' => 0, 'max' => 50],
                ],
                'default' => ['size' => 16],
                'selectors' => [
                    '{{WRAPPER}} .cts-container' => '--cts-card-radius: {{SIZE}}{{UNIT}};',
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
                    '{{WRAPPER}} .cts-title' => 'color: {{VALUE}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => __('Title Typography', 'elementor-ultra-pro'),
                'selector' => '{{WRAPPER}} .cts-title',
            ]
        );

        $this->add_control(
            'desc_color',
            [
                'label' => __('Description Color', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#e2e8f0',
                'selectors' => [
                    '{{WRAPPER}} .cts-desc' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'desc_typography',
                'label' => __('Description Typography', 'elementor-ultra-pro'),
                'selector' => '{{WRAPPER}} .cts-desc',
            ]
        );

        $this->add_control(
            'overlay_gradient_color',
            [
                'label' => __('Overlay Gradient Color', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => 'rgba(0, 0, 0, 0.8)',
                'selectors' => [
                    '{{WRAPPER}} .cts-container' => '--cts-overlay: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $uid = 'cts-' . $this->get_id();

        $render_card_content = function($title, $desc) {
            ob_start();
            ?>
            <div class="cts-content-wrapper">
                <div class="cts-title"><?php echo wp_kses_post($title); ?></div>
                <div class="cts-desc"><?php echo wp_kses_post($desc); ?></div>
            </div>
            <?php
            return ob_get_clean();
        };

        $bg1 = !empty($settings['c1_image']['url']) ? $settings['c1_image']['url'] : '';
        $bg2 = !empty($settings['c2_image']['url']) ? $settings['c2_image']['url'] : '';
        $bg3 = !empty($settings['c3_image']['url']) ? $settings['c3_image']['url'] : '';
        ?>

        <div id="<?php echo esc_attr($uid); ?>" class="cts-container">
            <!-- Card 1 (Top) -->
            <div class="cts-card cts-card-1" style="background-image: url('<?php echo esc_url($bg1); ?>');">
                <?php echo $render_card_content($settings['c1_title'], $settings['c1_desc']); ?>
            </div>

            <!-- Card 2 (Bottom Left) -->
            <div class="cts-card cts-card-2" style="background-image: url('<?php echo esc_url($bg2); ?>');">
                <?php echo $render_card_content($settings['c2_title'], $settings['c2_desc']); ?>
            </div>

            <!-- Card 3 (Bottom Right) -->
            <div class="cts-card cts-card-3" style="background-image: url('<?php echo esc_url($bg3); ?>');">
                <?php echo $render_card_content($settings['c3_title'], $settings['c3_desc']); ?>
            </div>
        </div>

        <style>
            #<?php echo $uid; ?>.cts-container {
                --cts-container-radius: 16px;
                --cts-card-radius: 16px;
                --cts-overlay: rgba(0, 0, 0, 0.8);

                position: relative;
                overflow: hidden;
                border-radius: var(--cts-container-radius);
                background-color: transparent;
                margin: 0 auto;

                /* Fallback width/height mapped to exact aspect ratio if selectors fail to load immediately */
                width: 100%;
                max-width: 512px;
                aspect-ratio: 512 / 505;
            }

            #<?php echo $uid; ?> .cts-card {
                position: absolute;
                transition: all 0.5s ease;
                display: flex;
                justify-content: center;
                align-items: center;
                z-index: 1;
                overflow: hidden;
                background-size: cover;
                background-position: center;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                border-radius: var(--cts-card-radius);
            }

            /* Proportional grid sizing mimicking the 512px fixed layout precisely */
            /* Height: 300 / 512 = ~58.59% */
            #<?php echo $uid; ?> .cts-card-1 {
                top: 0;
                left: 0;
                width: 100%;
                height: 59%;
            }

            /* Anchor from Top so transitions don't snap from bottom tracking! */
            /* Top: 305 / 512 = ~59.57% */
            #<?php echo $uid; ?> .cts-card-2 {
                top: 59.57%;
                left: 0;
                width: 39%;
                /* 100% - 59.57% */
                height: 40.43%;
            }

            /* Height: 280 / 512 = ~54.68%, Width: 305 / 512 = 59.57% */
            #<?php echo $uid; ?> .cts-card-3 {
                border: 4px solid #fff;
                bottom: 0;
                right: 0;
                width: 59.57%;
                height: 55%;
                transition: all 0.5s ease, border-color 0.5s ease;
            }

            /* Hover Expansions */
            #<?php echo $uid; ?> .cts-card-1:hover,
            #<?php echo $uid; ?> .cts-card-2:hover {
                height: 100% !important;
                width: 100% !important;
                top: 0 !important;
                left: 0 !important;
                z-index: 10;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            }

            /* Card 3 Expands upwards and leftwards from the bottom right */
            #<?php echo $uid; ?> .cts-card-3:hover {
                border-color: transparent;
                height: 100% !important;
                width: 100% !important;
                bottom: 0 !important;
                right: 0 !important;
                z-index: 10;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            }

            /* Content Styling Overlay */
            #<?php echo $uid; ?> .cts-content-wrapper {
                position: absolute;
                bottom: 0;
                left: 0;
                right: 0;
                padding: 1.5rem;
                background: linear-gradient(to top, var(--cts-overlay), transparent);
                transition: all 0.3s ease;
                z-index: 5;
            }

            #<?php echo $uid; ?> .cts-card:hover .cts-content-wrapper {
                padding-bottom: 2.5rem;
            }

            #<?php echo $uid; ?> .cts-title {
                font-size: 1.25rem;
                font-weight: bold;
                margin-bottom: 0.5rem;
            }

            #<?php echo $uid; ?> .cts-desc {
                font-size: 0.875rem;
                opacity: 0;
                max-height: 0;
                transition: all 0.3s ease;
                margin: 0;
            }

            #<?php echo $uid; ?> .cts-card:hover .cts-desc {
                opacity: 1;
                max-height: 150px;
                margin-top: 0.5rem;
            }

            /* Responsive adjust for mobile */
            @media (max-width: 480px) {
                #<?php echo $uid; ?>.cts-container {
                    aspect-ratio: 1 / 1.5;
                    /* more vertical layout for mobile */
                }
            }
        </style>
        <?php
    }
}
