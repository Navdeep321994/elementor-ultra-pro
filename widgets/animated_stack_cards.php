<?php
if (!defined('ABSPATH')) {
    exit;
}

class CEP_animated_stack_cards extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'cep_animated_stack_cards';
    }

    public function get_title()
    {
        return __('Animated Stack Cards', 'elementor-ultra-pro');
    }

    public function get_icon()
    {
        return 'eicon-clone';
    }

    public function get_categories()
    {
        return ['elementor-ultra-pro'];
    }

    protected function _register_controls()
    {
        // CONTENT TAB
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Cards', 'elementor-ultra-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'name',
            [
                'label' => __('Card Name', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Wesley B. Richards',
            ]
        );

        $repeater->add_control(
            'number',
            [
                'label' => __('Card Number', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '2345 5667 8890 4321',
            ]
        );

        $repeater->add_control(
            'bg_color',
            [
                'label' => __('Background Color', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#20463b',
            ]
        );

        $repeater->add_control(
            'text_color',
            [
                'label' => __('Text Color', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
            ]
        );

        $repeater->add_control(
            'icon_color',
            [
                'label' => __('Mastercard Icon Color', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
            ]
        );

        $repeater->add_control(
            'style_type',
            [
                'label' => __('Card Style', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'normal',
                'options' => [
                    'normal' => __('Normal', 'elementor-ultra-pro'),
                    'glass' => __('Glassmorphism', 'elementor-ultra-pro'),
                ],
            ]
        );

        $repeater->add_control(
            'decoration',
            [
                'label' => __('Decoration', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'none',
                'options' => [
                    'none' => __('None', 'elementor-ultra-pro'),
                    'circles' => __('Circles Pattern', 'elementor-ultra-pro'),
                    'stripes' => __('Stripes Pattern', 'elementor-ultra-pro'),
                ],
            ]
        );

        $repeater->add_control(
            'decor_color',
            [
                'label' => __('Decoration Color', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#20463b',
                'condition' => [
                    'decoration!' => 'none',
                ],
            ]
        );

        $this->add_control(
            'cards',
            [
                'label' => __('Cards List', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'name' => 'Wesley B. Richards',
                        'number' => '2345 5667 8890 4321',
                        'bg_color' => '#20463b',
                        'text_color' => '#ffffff',
                        'icon_color' => '#ffffff',
                        'style_type' => 'normal',
                        'decoration' => 'stripes',
                        'decor_color' => '#d2f86f',
                    ],
                    [
                        'name' => 'Wesley B. Richards',
                        'number' => '2345 5667 8890 4321',
                        'bg_color' => '#d2f86f',
                        'text_color' => '#20463b',
                        'icon_color' => '#20463b',
                        'style_type' => 'normal',
                        'decoration' => 'circles',
                        'decor_color' => '#20463b',
                    ],
                    [
                        'name' => 'Wesley B. Richards',
                        'number' => '2345 5667 8890 4321',
                        'bg_color' => 'rgba(255, 255, 255, 0.55)',
                        'text_color' => '#3b4164',
                        'icon_color' => '#3b4164',
                        'style_type' => 'glass',
                        'decoration' => 'none',
                    ],
                ],
                'title_field' => '{{{ name }}} - {{{ number }}}',
            ]
        );

        $this->end_controls_section();

        // STYLE TAB
        $this->start_controls_section(
            'style_section',
            [
                'label' => __('Container', 'elementor-ultra-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'container_height',
            [
                'label' => __('Container Height (px)', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 200,
                        'max' => 800,
                    ],
                ],
                'default' => [
                    'size' => 400,
                ],
                'selectors' => [
                    '{{WRAPPER}} .cep-stack-container' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'container_width',
            [
                'label' => __('Container Width (px)', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 300,
                        'max' => 1000,
                    ],
                ],
                'default' => [
                    'size' => 600,
                ],
                'selectors' => [
                    '{{WRAPPER}} .cep-stack-container' => 'width: {{SIZE}}{{UNIT}}; max-width: 100%;',
                ],
            ]
        );

        $this->add_control(
            'enable_fonts',
            [
                'label' => __('Use Custom Fonts', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
                'description' => __('Enables Caveat and Plus Jakarta Sans fonts.', 'elementor-ultra-pro'),
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $cards = $settings['cards'];

        if (empty($cards)) {
            return;
        }

        $uid = 'cep-stack-' . $this->get_id();

        $enable_fonts = $settings['enable_fonts'] === 'yes';

        echo '<div id="' . esc_attr($uid) . '" class="cep-stack-wrapper">';
        echo '<div class="cep-stack-container">';

        $total_cards = count($cards);
        // The bottom-most element (index 0) gets highest --card value. The top-most gets least.
        $mid = floor(($total_cards - 1) / 2);

        foreach ($cards as $index => $card) {
            $card_val = $mid - $index; // If 3 cards: 1, 0, -1

            $bg_color = $card['bg_color'];
            $text_color = $card['text_color'];
            $icon_color = $card['icon_color'];
            $style_type = $card['style_type'];
            $decoration = $card['decoration'];
            $decor_color = $card['decor_color'];

            $classes = ['cep-stack-card'];
            if ($style_type === 'glass') {
                $classes[] = 'is-glass';
            }
            if ($decoration !== 'none') {
                $classes[] = 'decor-' . $decoration;
            }

            $inline_styles = [
                '--card: ' . $card_val,
                '--color-card-bg: ' . $bg_color,
                '--color-card-name: ' . $text_color,
                '--color-card-number: ' . $text_color,
                '--color-card-icon-mastercard: ' . $icon_color,
                '--decor-color: ' . $decor_color,
            ];

            echo '<div class="' . esc_attr(implode(' ', $classes)) . '" style="' . esc_attr(implode(';', $inline_styles)) . '">';

            if ($decoration === 'circles') {
                echo '<div class="card__ornament"></div>';
            }

            echo '<div class="card__content">';

            // Header with icons
            echo '<div class="card__header">';
            echo '<svg height="32" viewBox="0 0 32 32" width="32" xmlns="http://www.w3.org/2000/svg">
                    <path fill="' . esc_attr($text_color) . '" d="m16.79 23c-.42-.17-.72-.55-.79-1-.05-.26 0-.44.4-1.16 1.5-2.7 2.27-5.75 2.23-8.84.04-3-.69-5.93-2.13-8.56-.21-.44-.4-.86-.56-1.31.06-.38.25-.73.56-.94.45-.24 1-.19 1.41.09.28.36.52.72.72 1.14 1.08 2.08 1.81 4.28 2.17 6.58.23 1.81.26 3.65.09 5.47-.31 2.34-1 4.6-2.06 6.71-.64 1.28-1 1.82-1.38 1.82-.08 0-.17 0-.25 0-.14 0-.27 0-.41 0zm-4.36-2.21c-.57-.16-.93-.74-.81-1.32 0-.12.31-.67.59-1.23 1.18-2.27 1.69-4.83 1.46-7.38-.14-1.83-.67-3.61-1.54-5.22-.63-1.26-.67-1.46-.3-2 .44-.49 1.17-.56 1.71-.14.72 1.06 1.29 2.22 1.71 3.44 1.28 3.79 1.08 7.92-.56 11.56-.84 1.89-1.43 2.5-2.26 2.24zm-4.5-2.23c-.36-.16-.63-.48-.73-.86 0-.2 0-.46.45-1.26 1.49-2.7 1.49-5.98 0-8.68-.65-1.26-.65-1.52-.12-2 .19-.22.47-.33.77-.29.64 0 1 .31 1.54 1.44.85 1.56 1.29 3.31 1.28 5.09.04 1.81-.4 3.61-1.27 5.2-.54 1.05-.81 1.3-1.35 1.39-.19.02-.39 0-.57-.09zm-4.21-2.13c-.33-.16-.59-.43-.72-.78-.1-.35 0-.65.4-1.29.5-.68.74-1.52.69-2.36.07-.85-.16-1.69-.65-2.39-.17-.25-.31-.52-.44-.79-.11-.63.31-1.23 1-1.35.54-.1.92.13 1.42.89 1.45 2.21 1.45 5.06 0 7.27-.51.77-1.09 1-1.69.8z" />
                  </svg>';
            echo '<i class="card__icon--mastercard"></i>';
            echo '</div>'; // end card__header

            echo '<div class="card__footer">';
            echo '<p class="card-name">' . esc_html($card['name']) . '</p>';
            echo '<h2 class="card-number">' . esc_html($card['number']) . '</h2>';
            echo '</div>'; // end card__footer

            echo '</div>'; // end card__content
            echo '</div>'; // end cep-stack-card
        }

        echo '</div>'; // end cep-stack-container
        echo '</div>'; // end cep-stack-wrapper

        // Print Styles
        ?>
        <style>
            <?php if ($enable_fonts): ?>
                @import url("https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200..800&display=swap");
                @import url("https://fonts.googleapis.com/css2?family=Caveat:wght@400..700&display=swap");
            <?php endif; ?>

            #<?php echo $uid; ?> {
                display: flex;
                justify-content: center;
                align-items: center;
                width: 100%;
                overflow: visible;
                /* allows hover state to pop out */
                padding: 50px 0;
                <?php if ($enable_fonts): ?>
                    font-family: "Plus Jakarta Sans", sans-serif;
                <?php endif; ?>
            }

            #<?php echo $uid; ?> .cep-stack-container {
                position: relative;
                margin: 0 auto;
                z-index: 100;
            }

            #<?php echo $uid; ?> * {
                box-sizing: border-box;
            }

            #<?php echo $uid; ?> .cep-stack-card {
                width: 300px;
                height: 100%;
                background-color: var(--color-card-bg);
                position: absolute;
                top: 0;
                left: 50%;
                border-radius: 1rem;
                transform: translateX(-50%) translateY(calc(50px * var(--card))) rotate(45deg) skew(-15deg, -10deg) scale(0.8);
                box-shadow: 25px 20px 100px rgba(0, 0, 0, 0.2);
                z-index: calc(-1 * var(--card));
                transition: 0.5s cubic-bezier(0.25, 1, 0.5, 1);
                overflow: hidden;
            }

            #<?php echo $uid; ?> .cep-stack-card.is-glass {
                background: var(--color-card-bg);
                border-radius: 16px;
                box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                border: 1px solid rgba(255, 255, 255, 0.14);
            }

            #<?php echo $uid; ?> .cep-stack-container:hover .cep-stack-card {
                position: absolute;
                z-index: 1;
                transform: translateX(calc(-50% + calc(115% * var(--card))));
            }

            #<?php echo $uid; ?> .card__content {
                position: relative;
                display: flex;
                flex-direction: column;
                padding: 32px;
                justify-content: space-between;
                height: 100%;
                z-index: 2;
            }

            #<?php echo $uid; ?> .card__header {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            #<?php echo $uid; ?> .card__icon--mastercard {
                position: relative;
                height: 32px;
                width: 44px;
            }

            #<?php echo $uid; ?> .card__icon--mastercard::before,
            #<?php echo $uid; ?> .card__icon--mastercard::after {
                content: "";
                display: inline-block;
                height: 32px;
                width: 32px;
                position: absolute;
                border-radius: 50%;
                background-color: var(--color-card-icon-mastercard);
            }

            #<?php echo $uid; ?> .card__icon--mastercard::before {
                opacity: 0.9;
                left: 0;
                top: 0;
            }

            #<?php echo $uid; ?> .card__icon--mastercard::after {
                opacity: 0.75;
                mix-blend-mode: hard-light;
                right: -2px;
                top: 0;
            }

            #<?php echo $uid; ?> .card__footer {
                display: flex;
                flex-direction: column;
                line-height: 150%;
                gap: 0.2em;
            }

            #<?php echo $uid; ?> .card-name {
                font-size: 1.2em;
                <?php if ($enable_fonts): ?>
                    font-family: "Caveat", cursive;
                <?php endif; ?>
                color: var(--color-card-name);
                margin: 0;
                font-weight: 700;
            }

            #<?php echo $uid; ?> .card-number {
                font-size: 2.5em;
                font-weight: 800;
                line-height: 120%;
                color: var(--color-card-number);
                margin: 0;
                letter-spacing: 1px;
            }

            /* Decor circles */
            #<?php echo $uid; ?> .cep-stack-card.decor-circles::before {
                content: "";
                position: absolute;
                top: 50%;
                left: -25%;
                width: 350px;
                height: 350px;
                background-color: var(--decor-color);
                opacity: 0.1;
                border-radius: 50%;
                z-index: 1;
            }

            #<?php echo $uid; ?> .cep-stack-card.decor-circles::after {
                content: "";
                position: absolute;
                top: 30%;
                left: 30%;
                transform: translate(-50%, -50%);
                width: 100px;
                height: 100px;
                background-color: var(--decor-color);
                opacity: 0.1;
                border-radius: 50%;
                z-index: 1;
            }

            #<?php echo $uid; ?> .cep-stack-card.decor-circles .card__ornament {
                position: absolute;
                top: 40%;
                left: 70%;
                transform: translate(-50%, -50%);
                width: 50px;
                height: 50px;
                background-color: var(--decor-color);
                opacity: 0.1;
                border-radius: 50%;
                z-index: 1;
            }

            /* Decor stripes */
            #<?php echo $uid; ?> .cep-stack-card.decor-stripes::before {
                content: "";
                position: absolute;
                top: -18%;
                left: 50%;
                transform: translateX(-50%) rotate(75deg);
                width: 12%;
                height: 100%;
                background: var(--decor-color);
                z-index: 1;
            }

            #<?php echo $uid; ?> .cep-stack-card.decor-stripes::after {
                content: "";
                position: absolute;
                top: -5%;
                left: 50%;
                transform: translateX(-50%) rotate(75deg);
                width: 12%;
                height: 100%;
                background: var(--decor-color);
                z-index: 1;
            }

            /* Responsiveness adjustments */
            @media (max-width: 768px) {
                #<?php echo $uid; ?> .cep-stack-container {
                    transform: scale(0.7);
                }

                #<?php echo $uid; ?> .cep-stack-container:hover .cep-stack-card {
                    transform: translateX(calc(-50% + calc(115% * var(--card)))) scale(0.9);
                }
            }

            @media (max-width: 480px) {
                #<?php echo $uid; ?> .cep-stack-container {
                    transform: scale(0.5);
                }

                #<?php echo $uid; ?> .cep-stack-container:hover .cep-stack-card {
                    /* Stacking vertically for small screens on hover */
                    transform: translateX(-50%) translateY(calc(-100% * var(--card))) scale(0.9) rotate(0deg) skew(0deg, 0deg);
                }
            }
        </style>
        <?php
    }
}
