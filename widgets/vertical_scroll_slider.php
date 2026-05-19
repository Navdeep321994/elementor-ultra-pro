<?php
if (!defined('ABSPATH')) {
    exit;
}

class CEP_vertical_scroll_slider extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'cep_vertical_scroll_slider';
    }

    public function get_title()
    {
        return __('Vertical Scroll Slider', 'elementor-ultra-pro');
    }

    public function get_icon()
    {
        return 'eicon-v-scroll';
    }

    public function get_categories()
    {
        return ['elementor-ultra-pro'];
    }

    public function get_script_depends()
    {
        return ['swiper'];
    }

    public function get_style_depends()
    {
        return ['swiper'];
    }

    protected function register_controls()
    {

        $this->start_controls_section('content_section', [
            'label' => __('Slides', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $repeater = new \Elementor\Repeater();

        $repeater->add_control('bg_image', [
            'label' => __('Background Image', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::MEDIA,
            'dynamic' => ['active' => true],
        ]);

        $repeater->add_control('bg_color', [
            'label' => __('Background Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#333333',
        ]);

        $repeater->add_control('bg_overlay', [
            'label' => __('Overlay Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => 'rgba(0,0,0,0.5)',
        ]);

        $repeater->add_control('custom_html', [
            'label' => __('Custom HTML Content', 'elementor-ultra-pro'),
            'description' => __('Add dynamic custom HTML elements to appear on top of the background.', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::WYSIWYG,
            'default' => '<h2>Slide Content</h2><p>Place your custom HTML here</p>',
        ]);

        $this->add_control('slides', [
            'label' => __('Slides', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                [
                    'custom_html' => '<h2>Slide 1</h2><p>Vertical slide going from bottom to top.</p>',
                    'bg_color' => '#6c63ff',
                ],
                [
                    'custom_html' => '<h2>Slide 2</h2><p>Scroll down to see this appear from below.</p>',
                    'bg_color' => '#1877f2',
                ],
            ],
            'title_field' => '{{{ custom_html ? custom_html.replace(/(<([^>]+)>)/gi, "").substring(0, 20) : "Slide" }}}',
        ]);

        $this->add_responsive_control('slider_height', [
            'label' => __('Height', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'range' => [
                'px' => ['min' => 100, 'max' => 1200],
                'vh' => ['min' => 10, 'max' => 100],
            ],
            'default' => ['size' => 100, 'unit' => 'vh'],
            'size_units' => ['px', 'vh', 'em'],
            'selectors' => [
                '{{WRAPPER}} .cep-vertical-slider-wrapper' => 'height: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('slider_options', [
            'label' => __('Slider Settings', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_responsive_control('scroll_speed', [
            'label' => __('Scroll Speed (ms)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 800,
        ]);

        $this->end_controls_section();

        // Style Tab
        $this->start_controls_section('content_style', [
            'label' => __('Content Appearance', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('content_align_x', [
            'label' => __('Horizontal Alignment', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'flex-start' => ['title' => __('Left', 'elementor-ultra-pro'), 'icon' => 'eicon-h-align-left'],
                'center' => ['title' => __('Center', 'elementor-ultra-pro'), 'icon' => 'eicon-h-align-center'],
                'flex-end' => ['title' => __('Right', 'elementor-ultra-pro'), 'icon' => 'eicon-h-align-right'],
            ],
            'default' => 'center',
            'selectors' => ['{{WRAPPER}} .cep-vertical-slide-inner' => 'align-items: {{VALUE}}; text-align: {{VALUE}};'],
        ]);

        $this->add_control('content_align_y', [
            'label' => __('Vertical Alignment', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'flex-start' => ['title' => __('Top', 'elementor-ultra-pro'), 'icon' => 'eicon-v-align-top'],
                'center' => ['title' => __('Middle', 'elementor-ultra-pro'), 'icon' => 'eicon-v-align-middle'],
                'flex-end' => ['title' => __('Bottom', 'elementor-ultra-pro'), 'icon' => 'eicon-v-align-bottom'],
            ],
            'default' => 'center',
            'selectors' => ['{{WRAPPER}} .cep-vertical-slide-inner' => 'justify-content: {{VALUE}};'],
        ]);

        $this->add_responsive_control('content_padding', [
            'label' => __('Content Padding', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%', 'em'],
            'selectors' => [
                '{{WRAPPER}} .cep-vertical-slide-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $slides = $settings['slides'];
        if (empty($slides)) {
            return;
        }

        $uid = 'cep-v-slider-' . $this->get_id();
        $speed = !empty($settings['scroll_speed']) ? intval($settings['scroll_speed']) : 800;

        echo '<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />';

        echo '<div class="cep-vertical-slider-wrapper" style="width: 100%; position: relative; overflow: hidden; border-radius: 25px;">';
        echo '<div id="' . esc_attr($uid) . '" class="swiper swiper-container cep-vertical-swiper" style="width: 100%; height: 100%;">';
        echo '<div class="swiper-wrapper">';

        foreach ($slides as $item) {
            $bg_color = !empty($item['bg_color']) ? esc_attr($item['bg_color']) : 'transparent';
            $bg_image = !empty($item['bg_image']['url']) ? esc_url($item['bg_image']['url']) : '';
            $bg_overlay = !empty($item['bg_overlay']) ? esc_attr($item['bg_overlay']) : '';

            $style = "background-color: {$bg_color};";
            if ($bg_image) {
                $style .= " background-image: url('{$bg_image}'); background-size: cover; background-position: center; background-repeat: no-repeat;";
            }

            echo '<div class="swiper-slide elementor-repeater-item-' . esc_attr($item['_id']) . '" style="height: 100%; position: relative; ' . $style . '">';

            if ($bg_overlay) {
                echo '<div class="cep-slide-overlay" style="position: absolute; top:0; left:0; width:100%; height:100%; background-color: ' . $bg_overlay . '; z-index: 1;"></div>';
            }

            echo '<div class="cep-vertical-slide-inner" style="position: relative; z-index: 2; height: 100%; width: 100%; display: flex; flex-direction: column;">';

            if (!empty($item['custom_html'])) {
                echo '<div class="cep-custom-html-content" style="z-index: 3; color: #fff;">';
                echo wp_kses_post($item['custom_html']); // or do_shortcode if they use shortcodes
                echo '</div>';
            }

            echo '</div>'; // End inner
            echo '</div>'; // End swiper-slide
        }

        echo '</div>'; // End swiper-wrapper
        echo '</div>'; // End swiper-container
        echo '</div>'; // End wrapper
        ?>
        <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
        <script>
            (function () {
                function initSwiper() {
                    if (typeof Swiper !== 'undefined') {
                        new Swiper('#<?php echo esc_js($uid); ?>', {
                            direction: 'vertical',
                            slidesPerView: 1,
                            freeMode: true,
                            effect: 'creative',
                            creativeEffect: {
                                prev: {
                                    shadow: true,
                                    translate: [0, 0, -1],
                                },
                                next: {
                                    translate: [0, '100%', 0],
                                },
                            },
                            mousewheel: {
                                forceToAxis: true,
                                releaseOnEdges: true,
                            },
                            speed: 1000, // smoothed momentum speed
                            grabCursor: true,
                        });
                    }
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initSwiper);
                } else {
                    initSwiper();
                }

                if (typeof jQuery !== 'undefined') {
                    jQuery(window).on('elementor/frontend/init', function () {
                        elementorFrontend.hooks.addAction('frontend/element_ready/cep_vertical_scroll_slider.default', function () {
                            initSwiper();
                        });
                    });
                }
                setTimeout(initSwiper, 1500);
            })();
        </script>
        <style>
            /* Global text style context inside slide */
            #<?php echo esc_attr($uid); ?> .cep-custom-html-content h1,
            #<?php echo esc_attr($uid); ?> .cep-custom-html-content h2,
            #<?php echo esc_attr($uid); ?> .cep-custom-html-content h3,
            #<?php echo esc_attr($uid); ?> .cep-custom-html-content h4,
            #<?php echo esc_attr($uid); ?> .cep-custom-html-content h5,
            #<?php echo esc_attr($uid); ?> .cep-custom-html-content h6,
            #<?php echo esc_attr($uid); ?> .cep-custom-html-content p,
            #<?php echo esc_attr($uid); ?> .cep-custom-html-content span {
                color: inherit;
            }

            /* When the elementor UI is open it might break height if wrapper is vh based, just safe styling */
            .elementor-editor-active .cep-vertical-slider-wrapper,
            .elementor-editor-active .cep-vertical-swiper {
                min-height: 400px;
            }
        </style>
        <?php
    }
}
