<?php
if (!defined('ABSPATH'))
    exit;

class CEP_custom_image_carousel extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'cep_custom_image_carousel';
    }

    public function get_title()
    {
        return __('Custom Image Carousel', 'elementor-ultra-pro');
    }

    public function get_icon()
    {
        return 'eicon-image-carousel';
    }

    public function get_categories()
    {
        return ['elementor-ultra-pro'];
    }

    protected function register_controls()
    {
        // --- Widget Header ---
        $this->start_controls_section('header_section', [
            'label' => __('Widget Header & Layout', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('layout', [
            'label' => __('Layout', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'card',
            'options' => [
                'card' => __('Card', 'elementor-ultra-pro'),
                'overlay' => __('Overlay', 'elementor-ultra-pro'),
            ],
        ]);

        $this->add_control('widget_heading', [
            'label' => __('Heading', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => __('Carousel Heading', 'elementor-ultra-pro'),
        ]);

        $this->add_control('widget_description', [
            'label' => __('Description', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => __('This is a description for the image carousel.', 'elementor-ultra-pro'),
        ]);

        $this->end_controls_section();

        // --- Carousel Items ---
        $this->start_controls_section('items_section', [
            'label' => __('Carousel Items', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $repeater = new \Elementor\Repeater();

        $repeater->add_control('item_image', [
            'label' => __('Image', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::MEDIA,
            'default' => [
                'url' => \Elementor\Utils::get_placeholder_image_src(),
            ],
        ]);

        $repeater->add_control('item_title', [
            'label' => __('Title', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => __('Item Title', 'elementor-ultra-pro'),
        ]);

        $repeater->add_control('item_description', [
            'label' => __('Description', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => __('Item description goes here.', 'elementor-ultra-pro'),
        ]);

        $repeater->add_control('item_button_text', [
            'label' => __('Button Text', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => __('Learn More', 'elementor-ultra-pro'),
        ]);

        $repeater->add_control('item_button_link', [
            'label' => __('Button Link', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::URL,
            'placeholder' => __('https://your-link.com', 'elementor-ultra-pro'),
            'default' => [
                'url' => '#',
            ],
        ]);

        $this->add_control('carousel_items', [
            'label' => __('Items', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                [
                    'item_title' => __('Item #1', 'elementor-ultra-pro'),
                    'item_button_text' => __('Learn More', 'elementor-ultra-pro'),
                ],
                [
                    'item_title' => __('Item #2', 'elementor-ultra-pro'),
                    'item_button_text' => __('Learn More', 'elementor-ultra-pro'),
                ],
                [
                    'item_title' => __('Item #3', 'elementor-ultra-pro'),
                    'item_button_text' => __('Learn More', 'elementor-ultra-pro'),
                ],
            ],
            'title_field' => '{{{ item_title }}}',
        ]);

        $this->end_controls_section();

        // --- Settings Section ---
        $this->start_controls_section('settings_section', [
            'label' => __('Carousel Settings', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_responsive_control('slides_to_show', [
            'label' => __('Slides to Show', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => '3',
            'options' => [
                '1' => '1',
                '2' => '2',
                '3' => '3',
                '4' => '4',
                '5' => '5',
            ],
        ]);

        $this->add_control('autoplay', [
            'label' => __('Autoplay', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
            'return_value' => 'yes',
        ]);

        $this->add_responsive_control('autoplay_speed', [
            'label' => __('Autoplay Speed (ms)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 3000,
            'condition' => [
                'autoplay' => 'yes',
            ],
        ]);

        $this->add_control('pause_on_hover', [
            'label' => __('Pause on Hover', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
            'return_value' => 'yes',
            'condition' => [
                'autoplay' => 'yes',
            ],
        ]);

        $this->end_controls_section();

        // --- Content Style Section ---
        $this->start_controls_section('content_style_section', [
            'label' => __('Content Alignment', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_responsive_control('text_align', [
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
            'selectors' => [
                '{{WRAPPER}} .cep-custom-carousel-content' => 'text-align: {{VALUE}};',
            ],
            'default' => 'center',
        ]);

        $this->end_controls_section();

        // --- Button Style Section ---
        $this->start_controls_section('button_style_section', [
            'label' => __('Button Style', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->start_controls_tabs('tabs_button_style');

        // Normal Tab
        $this->start_controls_tab(
            'tab_button_normal',
            [
                'label' => __('Normal', 'elementor-ultra-pro'),
            ]
        );

        $this->add_control('button_text_color', [
            'label' => __('Text Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .cep-custom-carousel-btn' => 'color: {{VALUE}};',
            ],
            'default' => '#ffffff',
        ]);

        $this->add_control('button_bg_color', [
            'label' => __('Background Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .cep-custom-carousel-btn' => 'background-color: {{VALUE}};',
            ],
            'default' => '#0073aa',
        ]);

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'button_border',
                'label' => __('Border', 'elementor-ultra-pro'),
                'selector' => '{{WRAPPER}} .cep-custom-carousel-btn',
            ]
        );

        $this->add_responsive_control('button_border_radius', [
            'label' => __('Border Radius', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%', 'em'],
            'selectors' => [
                '{{WRAPPER}} .cep-custom-carousel-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $this->add_responsive_control('button_padding', [
            'label' => __('Padding', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'selectors' => [
                '{{WRAPPER}} .cep-custom-carousel-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $this->end_controls_tab();

        // Hover Tab
        $this->start_controls_tab(
            'tab_button_hover',
            [
                'label' => __('Hover', 'elementor-ultra-pro'),
            ]
        );

        $this->add_control('button_hover_text_color', [
            'label' => __('Text Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .cep-custom-carousel-btn:hover' => 'color: {{VALUE}};',
            ],
        ]);

        $this->add_control('button_hover_bg_color', [
            'label' => __('Background Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .cep-custom-carousel-btn:hover' => 'background-color: {{VALUE}};',
            ],
        ]);

        $this->add_control('button_hover_border_color', [
            'label' => __('Border Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .cep-custom-carousel-btn:hover' => 'border-color: {{VALUE}};',
            ],
        ]);

        $this->add_control('button_hover_animation', [
            'label' => __('Hover Animation', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::HOVER_ANIMATION,
        ]);

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        // --- Navigation Style Section ---
        $this->start_controls_section('nav_style_section', [
            'label' => __('Navigation Style', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->start_controls_tabs('tabs_nav_style');

        // Normal Tab
        $this->start_controls_tab(
            'tab_nav_normal',
            [
                'label' => __('Normal', 'elementor-ultra-pro'),
            ]
        );

        $this->add_control('nav_color', [
            'label' => __('Icon Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .cep-nav-btn i' => 'color: {{VALUE}};',
            ],
            'default' => '#333333',
        ]);

        $this->add_control('nav_bg_color', [
            'label' => __('Background Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .cep-nav-btn' => 'background-color: {{VALUE}};',
            ],
            'default' => '#eeeeee',
        ]);

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'nav_border',
                'label' => __('Border', 'elementor-ultra-pro'),
                'selector' => '{{WRAPPER}} .cep-nav-btn',
            ]
        );

        $this->add_responsive_control('nav_border_radius', [
            'label' => __('Border Radius', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%', 'em'],
            'selectors' => [
                '{{WRAPPER}} .cep-nav-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
            'default' => [
                'top' => '50',
                'right' => '50',
                'bottom' => '50',
                'left' => '50',
                'unit' => '%',
                'isLinked' => true,
            ],
        ]);

        $this->end_controls_tab();

        // Hover Tab
        $this->start_controls_tab(
            'tab_nav_hover',
            [
                'label' => __('Hover', 'elementor-ultra-pro'),
            ]
        );

        $this->add_control('nav_hover_color', [
            'label' => __('Icon Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .cep-nav-btn:hover i' => 'color: {{VALUE}};',
            ],
        ]);

        $this->add_control('nav_hover_bg_color', [
            'label' => __('Background Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .cep-nav-btn:hover' => 'background-color: {{VALUE}};',
            ],
        ]);

        $this->add_control('nav_hover_border_color', [
            'label' => __('Border Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .cep-nav-btn:hover' => 'border-color: {{VALUE}};',
            ],
        ]);

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();

        if (empty($settings['carousel_items'])) {
            return;
        }

        $uid = 'cep-cc-' . $this->get_id();
        $layout = $settings['layout'];
        $has_overlay = ($layout === 'overlay');

        // Helper classes
        $wrapper_class = 'cep-custom-carousel-wrapper layout-' . esc_attr($layout);
        ?>
        <div id="<?php echo esc_attr($uid); ?>-wrapper" class="<?php echo esc_attr($wrapper_class); ?>"
            style="position: relative;">

            <div class="cep-custom-carousel-header"
                style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 20px;">
                <div class="cep-custom-carousel-headings" style="max-width: 80%;">
                    <?php if (!empty($settings['widget_heading'])): ?>
                        <h2 class="cep-custom-carousel-title" style="margin-top: 0; margin-bottom: 5px;">
                            <?php echo esc_html($settings['widget_heading']); ?>
                        </h2>
                        <?php
                    endif; ?>

                    <?php if (!empty($settings['widget_description'])): ?>
                        <p class="cep-custom-carousel-desc" style="margin: 0;">
                            <?php echo esc_html($settings['widget_description']); ?>
                        </p>
                        <?php
                    endif; ?>
                </div>

                <div class="cep-custom-carousel-nav" style="display: flex; gap: 10px; z-index: 10;">
                    <button id="<?php echo esc_attr($uid); ?>-prev" class="cep-nav-btn cep-prev" aria-label="Previous slide"
                        style="cursor: pointer; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; outline: none; transition: 0.3s;"><i
                            class="eicon-long-arrow-left" aria-hidden="true"></i></button>
                    <button id="<?php echo esc_attr($uid); ?>-next" class="cep-nav-btn cep-next" aria-label="Next slide"
                        style="cursor: pointer; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; outline: none; transition: 0.3s;"><i
                            class="eicon-long-arrow-right" aria-hidden="true"></i></button>
                </div>
            </div>

            <div class="swiper-container" style="overflow: hidden;">
                <div class="swiper-wrapper">
                    <?php foreach ($settings['carousel_items'] as $item):
                        $image_url = !empty($item['item_image']['url']) ? esc_url($item['item_image']['url']) : '';

                        // Button Animation Class
                        $btn_anim = !empty($settings['button_hover_animation']) ? ' elementor-animation-' . esc_attr($settings['button_hover_animation']) : '';
                        ?>
                        <div class="swiper-slide" style="display: flex; flex-direction: column; <?php if (!$has_overlay) {
                            echo 'background: #fff; border: 1px solid #ddd; border-radius: 8px; overflow: hidden;';
                        } else {
                            echo 'position: relative; border-radius: 8px; overflow: hidden; height: 350px;';
                        } ?>">

                            <?php if (!$has_overlay): ?>
                                <!-- CARD LAYOUT -->
                                <?php if ($image_url): ?>
                                    <img src="<?php echo $image_url; ?>" alt="<?php echo esc_attr($item['item_title']); ?>"
                                        style="width: 100%; height: 200px; object-fit: cover; display: block; padding: 10px; border-radius: 17px;">
                                    <?php
                                endif; ?>

                                <div class="cep-custom-carousel-content"
                                    style="padding: 20px; display: flex; flex-direction: column; flex-grow: 1;">
                                    <?php if (!empty($item['item_title'])): ?>
                                        <h3 style="margin-top: 0; margin-bottom: 10px;"><?php echo esc_html($item['item_title']); ?></h3>
                                        <?php
                                    endif; ?>

                                    <?php if (!empty($item['item_description'])): ?>
                                        <p style="margin-top: 0; margin-bottom: 20px; color: #666; flex-grow: 1;">
                                            <?php echo wp_kses_post($item['item_description']); ?>
                                        </p>
                                        <?php
                                    endif; ?>

                                    <div style="margin-top: auto;">
                                        <?php
                                        if (!empty($item['item_button_text'])):
                                            $link_url = !empty($item['item_button_link']['url']) ? $item['item_button_link']['url'] : '#';
                                            $target = !empty($item['item_button_link']['is_external']) ? ' target="_blank"' : '';
                                            $nofollow = !empty($item['item_button_link']['nofollow']) ? ' rel="nofollow"' : '';
                                            ?>
                                            <a href="<?php echo esc_url($link_url); ?>"
                                                class="cep-custom-carousel-btn<?php echo $btn_anim; ?>" <?php echo $target . $nofollow; ?>
                                                style="display: inline-block; text-decoration: none; font-weight: bold; transition: all 0.3s ease; border-style: solid;"><?php echo esc_html($item['item_button_text']); ?></a>
                                            <?php
                                        endif; ?>
                                    </div>
                                </div>

                                <?php
                            else: ?>
                                <!-- OVERLAY LAYOUT -->
                                <?php if ($image_url): ?>
                                    <div class="cep-carousel-bg"
                                        style="position: absolute; top:0; left:0; width:100%; height:100%; background-image: url('<?php echo $image_url; ?>'); background-size: cover; background-position: center; z-index: 1;">
                                    </div>
                                    <?php
                                endif; ?>
                                <div class="cep-carousel-overlay-shadow"
                                    style="position: absolute; top:0; left:0; width:100%; height:100%; background: linear-gradient(to top, rgba(0,0,0,0.8), rgba(0,0,0,0.1)); z-index: 2;">
                                </div>

                                <div class="cep-custom-carousel-content"
                                    style="padding: 30px; display: flex; flex-direction: column; flex-grow: 1; justify-content: flex-end; position: relative; z-index: 3; color: #fff; height: 100%; box-sizing: border-box;">
                                    <?php if (!empty($item['item_title'])): ?>
                                        <h3 style="margin-top: 0; margin-bottom: 10px; color: #fff;">
                                            <?php echo esc_html($item['item_title']); ?>
                                        </h3>
                                        <?php
                                    endif; ?>

                                    <?php if (!empty($item['item_description'])): ?>
                                        <p style="margin-top: 0; margin-bottom: 20px; color: #ddd;">
                                            <?php echo wp_kses_post($item['item_description']); ?>
                                        </p>
                                        <?php
                                    endif; ?>

                                    <div>
                                        <?php
                                        if (!empty($item['item_button_text'])):
                                            $link_url = !empty($item['item_button_link']['url']) ? $item['item_button_link']['url'] : '#';
                                            $target = !empty($item['item_button_link']['is_external']) ? ' target="_blank"' : '';
                                            $nofollow = !empty($item['item_button_link']['nofollow']) ? ' rel="nofollow"' : '';
                                            ?>
                                            <a href="<?php echo esc_url($link_url); ?>"
                                                class="cep-custom-carousel-btn<?php echo $btn_anim; ?>" <?php echo $target . $nofollow; ?>
                                                style="display: inline-block; text-decoration: none; font-weight: bold; transition: all 0.3s ease; border-style: solid;"><?php echo esc_html($item['item_button_text']); ?></a>
                                            <?php
                                        endif; ?>
                                    </div>
                                </div>
                                <?php
                            endif; ?>
                        </div>
                        <?php
                    endforeach; ?>
                </div>
            </div>
        </div>

        <?php
        $s_m = !empty($settings['slides_to_show_mobile']) ? (int) $settings['slides_to_show_mobile'] : 1;
        $s_t = !empty($settings['slides_to_show_tablet']) ? (int) $settings['slides_to_show_tablet'] : 2;
        $s_d = !empty($settings['slides_to_show']) ? (int) $settings['slides_to_show'] : 3;
        $speed = !empty($settings['autoplay_speed']) ? (int) $settings['autoplay_speed'] : 3000;
        $pause = ($settings['pause_on_hover'] === 'yes') ? 'true' : 'false';
        ?>
        <script>
            function init_custom_carousel_<?php echo esc_js(str_replace('-', '_', $uid)); ?>() {
                var wrapper = document.getElementById('<?php echo esc_js($uid); ?>-wrapper');
                if (!wrapper) return;
                var swiperContainer = wrapper.querySelector('.swiper-container');
                if (!swiperContainer || swiperContainer.swiper) return;

                var btnNext = document.getElementById('<?php echo esc_js($uid); ?>-next');
                var btnPrev = document.getElementById('<?php echo esc_js($uid); ?>-prev');

                var swiperOptions = {
                    slidesPerView: <?php echo $s_m; ?>,
                    spaceBetween: 20,
                    loop: true,
                    autoplay: <?php echo $settings['autoplay'] === 'yes' ? '{ delay: ' . $speed . ', disableOnInteraction: false, pauseOnMouseEnter: ' . $pause . ' }' : 'false'; ?>,
                    breakpoints: {
                        320: { slidesPerView: <?php echo $s_m; ?> },
                        768: { slidesPerView: <?php echo $s_t; ?> },
                        1024: { slidesPerView: <?php echo $s_d; ?> }
                    }
                };

                var swiper;
                if ('undefined' === typeof Swiper) {
                    if (window.elementorFrontend && window.elementorFrontend.utils && window.elementorFrontend.utils.swiper) {
                        new window.elementorFrontend.utils.swiper(swiperContainer, swiperOptions).then(function (newSwiper) {
                            swiper = newSwiper;
                            swiperContainer.swiper = newSwiper;
                            if (btnNext) btnNext.addEventListener('click', function () { swiper.slideNext(); });
                            if (btnPrev) btnPrev.addEventListener('click', function () { swiper.slidePrev(); });
                        });
                    } else {
                        setTimeout(init_custom_carousel_<?php echo esc_js(str_replace('-', '_', $uid)); ?>, 500);
                    }
                } else {
                    swiper = new Swiper(swiperContainer, swiperOptions);
                    swiperContainer.swiper = swiper;
                    if (btnNext) btnNext.addEventListener('click', function () { swiper.slideNext(); });
                    if (btnPrev) btnPrev.addEventListener('click', function () { swiper.slidePrev(); });
                }
            }

            if (window.elementorFrontend && window.elementorFrontend.isEditMode()) {
                setTimeout(init_custom_carousel_<?php echo esc_js(str_replace('-', '_', $uid)); ?>, 300);
            } else {
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', init_custom_carousel_<?php echo esc_js(str_replace('-', '_', $uid)); ?>);
                } else {
                    init_custom_carousel_<?php echo esc_js(str_replace('-', '_', $uid)); ?>();
                }
            }
        </script>
        <?php
    }
}

