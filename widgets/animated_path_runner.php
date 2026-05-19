<?php
if (!defined('ABSPATH')) {
    exit;
}

class CEP_animated_path_runner extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'cep_animated_path_runner';
    }

    public function get_title()
    {
        return __('Animated Path Runner', 'elementor-ultra-pro');
    }

    public function get_icon()
    {
        return 'eicon-animation';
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
                'label' => __('Motion Item', 'elementor-ultra-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'motion_image',
            [
                'label' => __('Character / Vehicle Image', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'description' => __('Upload any PNG, SVG, or GIF (like a cycle, bus, car, or animal) to animate across the path.', 'elementor-ultra-pro'),
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_control(
            'motion_direction',
            [
                'label' => __('Running Direction', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'right',
                'options' => [
                    'right' => __('Left to Right', 'elementor-ultra-pro'),
                    'left' => __('Right to Left', 'elementor-ultra-pro'),
                ],
            ]
        );

        $this->end_controls_section();

        // ----------------------------------------------------------------------
        // STYLE TAB : ANIMATION SETTINGS
        // ----------------------------------------------------------------------
        $this->start_controls_section(
            'style_animation_section',
            [
                'label' => __('Animation & Sizing Settings', 'elementor-ultra-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'anim_speed',
            [
                'label' => __('Animation Speed (Seconds)', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    's' => ['min' => 1, 'max' => 60, 'step' => 0.5],
                ],
                'default' => [
                    'size' => 10,
                ],
                'selectors' => [
                    '{{WRAPPER}}' => '--cmr-anim-speed: {{SIZE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'item_width',
            [
                'label' => __('Item Maximum Width', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => ['min' => 20, 'max' => 1000],
                    '%' => ['min' => 1, 'max' => 100],
                ],
                'default' => [
                    'size' => 150,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .cep-motion-runner-item img' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'track_height',
            [
                'label' => __('Overall Scene Height', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'vh'],
                'range' => [
                    'px' => ['min' => 50, 'max' => 800],
                ],
                'default' => [
                    'size' => 200,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .cep-motion-runner-track' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // ----------------------------------------------------------------------
        // STYLE TAB : ROAD FORMATTING
        // ----------------------------------------------------------------------
        $this->start_controls_section(
            'style_road_section',
            [
                'label' => __('Road / Path Styling', 'elementor-ultra-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'road_color',
            [
                'label' => __('Road Line Color', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#4b5563',
                'selectors' => [
                    '{{WRAPPER}}' => '--cmr-road-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'road_thickness',
            [
                'label' => __('Road Thickness (px)', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => ['min' => 1, 'max' => 50],
                ],
                'default' => [
                    'size' => 4,
                ],
                'selectors' => [
                    '{{WRAPPER}}' => '--cmr-road-thickness: {{SIZE}}px;',
                ],
            ]
        );

        $this->add_control(
            'road_style',
            [
                'label' => __('Road Style', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'solid',
                'options' => [
                    'solid' => __('Solid', 'elementor-ultra-pro'),
                    'dashed' => __('Dashed', 'elementor-ultra-pro'),
                    'dotted' => __('Dotted', 'elementor-ultra-pro'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .cep-motion-runner-road' => 'border-bottom-style: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'item_bounce',
            [
                'label' => __('Add Bouncing Detail Effect?', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'elementor-ultra-pro'),
                'label_off' => __('No', 'elementor-ultra-pro'),
                'return_value' => 'yes',
                'default' => '',
                'description' => __('Simulates character movement vibration on the road.', 'elementor-ultra-pro'),
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $uid = 'cmr-' . $this->get_id();
        $image_url = !empty($settings['motion_image']['url']) ? $settings['motion_image']['url'] : '';
        $direction = !empty($settings['motion_direction']) ? $settings['motion_direction'] : 'right';
        $bounce_class = ($settings['item_bounce'] === 'yes') ? 'cep-bounce-active' : '';

        // Safely map direction physics
        $dir_class = 'cep-dir-' . esc_attr($direction);
        ?>

        <div id="<?php echo esc_attr($uid); ?>" class="cep-motion-runner-wrapper <?php echo esc_attr($dir_class); ?>">
            <div class="cep-motion-runner-track">

                <?php if ($image_url): ?>
                    <div class="cep-motion-runner-item <?php echo esc_attr($bounce_class); ?>">
                        <img src="<?php echo esc_url($image_url); ?>" alt="Animated moving character">
                    </div>
                <?php endif; ?>

                <div class="cep-motion-runner-road"></div>
            </div>
        </div>

        <style>
            #<?php echo $uid; ?>.cep-motion-runner-wrapper {
                position: relative;
                width: 100%;
                overflow: hidden;
                /* Hide item when it passes container bounds */
                display: block;
            }

            #<?php echo $uid; ?> .cep-motion-runner-track {
                position: relative;
                width: 100%;
                display: flex;
                align-items: flex-end;
                /* Pin internals to the bottom road bounds */
            }

            #<?php echo $uid; ?> .cep-motion-runner-road {
                position: absolute;
                bottom: 0;
                left: 0;
                width: 100%;
                border-bottom-width: var(--cmr-road-thickness, 4px);
                border-bottom-color: var(--cmr-road-color, #4b5563);
                z-index: 1;
            }

            #<?php echo $uid; ?> .cep-motion-runner-item {
                position: absolute;
                bottom: var(--cmr-road-thickness, 4px);
                z-index: 2;
                display: flex;
                align-items: flex-end;
                justify-content: center;
                /* Hardware accelerate for smooth sliding */
                will-change: left, transform;
            }

            #<?php echo $uid; ?> .cep-motion-runner-item img {
                height: auto;
                object-fit: contain;
                display: block;
            }

            /* DIRECTION: LEFT TO RIGHT */
            #<?php echo $uid; ?>.cep-dir-right .cep-motion-runner-item {
                animation: cepMotionSweepRight_<?php echo str_replace('-', '_', $uid); ?> calc(var(--cmr-anim-speed, 10) * 1s) linear infinite;
            }

            /* DIRECTION: RIGHT TO LEFT */
            #<?php echo $uid; ?>.cep-dir-left .cep-motion-runner-item {
                animation: cepMotionSweepLeft_<?php echo str_replace('-', '_', $uid); ?> calc(var(--cmr-anim-speed, 10) * 1s) linear infinite;
            }

            /* Flip image if traveling right-to-left. Works perfectly for cars/cycles assuming they face right by default. */
            #<?php echo $uid; ?>.cep-dir-left .cep-motion-runner-item img {
                transform: scaleX(-1);
            }

            /* -------------------------------------------------------------
                                               SWEEP ANIMATION LOGIC 
                                               Relative coordinates guarantee flawless responsive fluid movement
                                               off the exact bounds of the user's box without Javascript math!
                                            ------------------------------------------------------------- */

            @keyframes cepMotionSweepRight_<?php echo str_replace('-', '_', $uid); ?> {
                0% {
                    left: 0%;
                    transform: translateX(-100%);
                }

                100% {
                    left: 100%;
                    transform: translateX(0%);
                }
            }

            @keyframes cepMotionSweepLeft_<?php echo str_replace('-', '_', $uid); ?> {
                0% {
                    left: 100%;
                    transform: translateX(0%);
                }

                100% {
                    left: 0%;
                    transform: translateX(-100%);
                }
            }

            /* -------------------------------------------------------------
                                               BOUNCE FX
                                               Adds subtle character suspension vibration for realism 
                                            ------------------------------------------------------------- */
            #<?php echo $uid; ?> .cep-motion-runner-item.cep-bounce-active img {
                animation: cepBouncyTravel 0.4s ease-in-out infinite alternate;
            }

            /* Add to global space since keyframe doesn't need scaling values */
            @keyframes cepBouncyTravel {
                0% {
                    transform: translateY(0);
                }

                100% {
                    transform: translateY(-3px);
                }
            }

            /* Combine scale invert for right-to-left WITH the bounce FX safely */
            #<?php echo $uid; ?>.cep-dir-left .cep-motion-runner-item.cep-bounce-active img {
                animation: cepBouncyTravelInvert 0.4s ease-in-out infinite alternate;
            }

            @keyframes cepBouncyTravelInvert {
                0% {
                    transform: scaleX(-1) translateY(0);
                }

                100% {
                    transform: scaleX(-1) translateY(-3px);
                }
            }
        </style>
        <?php
    }
}
