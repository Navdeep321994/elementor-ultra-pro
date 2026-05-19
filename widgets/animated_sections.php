<?php
if (!defined('ABSPATH'))
    exit;

class CEP_animated_sections extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'cep_animated_sections';
    }

    public function get_title()
    {
        return __('Animated Sections', 'elementor-ultra-pro');
    }

    public function get_icon()
    {
        return 'eicon-scroll';
    }

    public function get_categories()
    {
        return ['elementor-ultra-pro'];
    }

    protected function register_controls()
    {
        $this->start_controls_section('content_section', [
            'label' => __('Sections', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $repeater = new \Elementor\Repeater();

        $repeater->add_control('title', [
            'label' => __('Title', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => __('Section Title', 'elementor-ultra-pro'),
            'label_block' => true,
        ]);

        $repeater->add_control('bg_image', [
            'label' => __('Background Image', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::MEDIA,
            'default' => [
                'url' => \Elementor\Utils::get_placeholder_image_src(),
            ],
        ]);

        $this->add_control('sections_list', [
            'label' => __('Animated Sections', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                [
                    'title' => __('Scroll down', 'elementor-ultra-pro'),
                    'bg_image' => ['url' => 'https://assets.codepen.io/16327/site-landscape-1.jpg']
                ],
                [
                    'title' => __('Animated with GSAP', 'elementor-ultra-pro'),
                    'bg_image' => ['url' => 'https://assets.codepen.io/16327/site-landscape-2.jpg']
                ],
                [
                    'title' => __('Keep scrolling', 'elementor-ultra-pro'),
                    'bg_image' => ['url' => 'https://assets.codepen.io/16327/site-landscape-3.jpg']
                ],
            ],
            'title_field' => '{{{ title }}}',
        ]);

        $this->add_responsive_control('height', [
            'label' => __('Container Height', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => ['px', 'vh'],
            'range' => [
                'px' => ['min' => 200, 'max' => 1500],
                'vh' => ['min' => 10, 'max' => 100],
            ],
            'default' => ['unit' => 'vh', 'size' => 100],
            'selectors' => [
                '{{WRAPPER}} .cep-animated-sections-container' => 'height: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_control('autoplay', [
            'label' => __('Auto Scroll', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => __('Yes', 'elementor-ultra-pro'),
            'label_off' => __('No', 'elementor-ultra-pro'),
            'return_value' => 'yes',
            'default' => 'yes',
        ]);

        $this->add_responsive_control('autoplay_speed', [
            'label' => __('Auto Scroll Speed (ms)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 3000,
            'condition' => [
                'autoplay' => 'yes',
            ],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('style_section', [
            'label' => __('Style', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('title_color', [
            'label' => __('Title Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#ffffff',
            'selectors' => [
                '{{WRAPPER}} .cep-animated-sections-container h2.section-heading' => 'color: {{VALUE}};',
            ],
        ]);

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => __('Title Typography', 'elementor-ultra-pro'),
                'selector' => '{{WRAPPER}} .cep-animated-sections-container h2.section-heading',
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $sections = !empty($settings['sections_list']) ? $settings['sections_list'] : [];
        $widget_id = $this->get_id();
        $is_autoplay = isset($settings['autoplay']) && $settings['autoplay'] === 'yes' ? 'true' : 'false';
        $autoplay_speed = !empty($settings['autoplay_speed']) ? intval($settings['autoplay_speed']) : 3000;

        ?>
        <div class="cep-animated-sections-container" id="cep-animated-sections-<?php echo esc_attr($widget_id); ?>"
            data-autoplay="<?php echo esc_attr($is_autoplay); ?>" data-speed="<?php echo esc_attr($autoplay_speed); ?>">
            <?php if (empty($sections)): ?>
                <div style="padding:50px; background:#ffeb3b; color:#000; text-align:center; z-index:9999; position:relative;">
                    <h3>Animated Sections Widget</h3>
                    <p>No sections added yet! Please add a section in the Elementor panel.</p>
                </div>
            <?php else: ?>
                <?php foreach ($sections as $index => $section):
                    $bg_url = !empty($section['bg_image']['url']) ? esc_url($section['bg_image']['url']) : '';
                    $title = wp_kses_post($section['title']);
                    // Ensure a nice gradient is laid over the image identical to original CSS
                    $bg_style = "background-image: linear-gradient(180deg, rgba(0, 0, 0, 0.6) 50%, rgba(0, 0, 0, 0.1) 100%)";
                    if ($bg_url) {
                        $bg_style .= ", url('" . $bg_url . "')";
                    }
                    ?>
                    <section class="section section-<?php echo esc_attr($index); ?>">
                        <div class="outer">
                            <div class="inner">
                                <div class="bg" style="<?php echo esc_attr($bg_style); ?>;">
                                    <h2 class="section-heading"><?php echo $title; ?></h2>
                                </div>
                            </div>
                        </div>
                    </section>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <style>
            #cep-animated-sections-<?php echo esc_attr($widget_id); ?> {
                position: relative;
                width: 100%;
                margin: 0;
                padding: 0;
                overflow: hidden;
            }

            #cep-animated-sections-<?php echo esc_attr($widget_id); ?> .section {
                height: 100%;
                width: 100%;
                top: 0;
                left: 0;
                position: absolute;
                visibility: hidden;
            }

            #cep-animated-sections-<?php echo esc_attr($widget_id); ?> .section:first-child {
                visibility: visible;
            }

            #cep-animated-sections-<?php echo esc_attr($widget_id); ?> .outer,
            #cep-animated-sections-<?php echo esc_attr($widget_id); ?> .inner {
                width: 100%;
                height: 100%;
                overflow-y: hidden;
            }

            #cep-animated-sections-<?php echo esc_attr($widget_id); ?> .bg {
                display: flex;
                align-items: center;
                justify-content: center;
                position: absolute;
                height: 100%;
                width: 100%;
                top: 0;
                background-size: cover;
                background-position: center;
            }

            #cep-animated-sections-<?php echo esc_attr($widget_id); ?> h2.section-heading {
                z-index: 999;
                font-weight: 600;
                line-height: 1.2;
                text-align: center;
                margin-right: -0.5em;
                width: 90vw;
                max-width: 1200px;
                text-transform: none;
            }

            #cep-animated-sections-<?php echo esc_attr($widget_id); ?> .bg line {
                overflow: hidden;
            }

            #cep-animated-sections-<?php echo esc_attr($widget_id); ?> h2.section-heading * {
                will-change: transform;
            }
        </style>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/Observer.min.js"></script>
        <script src="https://unpkg.com/split-type"></script>
        <script>
            (function () {
                function initAnimatedSections() {
                    try {
                        if (typeof gsap === 'undefined' || typeof SplitType === 'undefined' || typeof Observer === 'undefined') {
                            setTimeout(initAnimatedSections, 100);
                            return;
                        }

                        const container = document.getElementById("cep-animated-sections-<?php echo esc_attr($widget_id); ?>");
                        if (!container) return;
                        if (container.dataset.initialized) return;
                        container.dataset.initialized = "true";

                        // Set a visible style immediately so it doesn't stay hidden if JS fails downstream
                        container.style.opacity = '1';

                        gsap.registerPlugin(Observer);

                        let sections = container.querySelectorAll("section.section"),
                            images = container.querySelectorAll(".bg"),
                            headings = gsap.utils.toArray(container.querySelectorAll(".section-heading")),
                            outerWrappers = gsap.utils.toArray(container.querySelectorAll(".outer")),
                            innerWrappers = gsap.utils.toArray(container.querySelectorAll(".inner")),
                            splitHeadings = headings.map(heading => new SplitType(heading, { types: "chars,words,lines", lineClass: "clip-text" })),
                            currentIndex = -1,
                            wrap = gsap.utils.wrap(0, sections.length),
                            animating;

                        const isAutoplay = container.dataset.autoplay === 'true';
                        const autoplaySpeed = parseInt(container.dataset.speed, 10) || 3000;
                        let autoPlayTimer;

                        gsap.set(outerWrappers, { yPercent: 100 });
                        gsap.set(innerWrappers, { yPercent: -100 });

                        function startAutoplay() {
                            if (isAutoplay) {
                                clearInterval(autoPlayTimer);
                                autoPlayTimer = setInterval(function () {
                                    if (!animating) {
                                        gotoSection(currentIndex + 1, 1);
                                    }
                                }, autoplaySpeed);
                            }
                        }

                        function resetAutoplay() {
                            if (isAutoplay) {
                                clearInterval(autoPlayTimer);
                                startAutoplay();
                            }
                        }

                        function gotoSection(index, direction) {
                            index = wrap(index);
                            animating = true;
                            let fromTop = direction === -1,
                                dFactor = fromTop ? -1 : 1,
                                tl = gsap.timeline({
                                    defaults: { duration: 1.25, ease: "power1.inOut" },
                                    onComplete: () => animating = false
                                });

                            if (currentIndex >= 0) {
                                gsap.set(sections[currentIndex], { zIndex: 0 });
                                tl.to(images[currentIndex], { yPercent: -15 * dFactor })
                                    .set(sections[currentIndex], { autoAlpha: 0 });
                            }

                            gsap.set(sections[index], { autoAlpha: 1, zIndex: 1 });

                            tl.fromTo([outerWrappers[index], innerWrappers[index]], {
                                yPercent: i => i ? -100 * dFactor : 100 * dFactor
                            }, {
                                yPercent: 0
                            }, 0)
                                .fromTo(images[index], { yPercent: 15 * dFactor }, { yPercent: 0 }, 0);

                            if (splitHeadings[index] && splitHeadings[index].chars) {
                                tl.fromTo(splitHeadings[index].chars, {
                                    autoAlpha: 0,
                                    yPercent: 150 * dFactor
                                }, {
                                    autoAlpha: 1,
                                    yPercent: 0,
                                    duration: 1,
                                    ease: "power2",
                                    stagger: {
                                        each: 0.02,
                                        from: "random"
                                    }
                                }, 0.2);
                            }

                            currentIndex = index;
                        }

                        Observer.create({
                            target: container,
                            type: "wheel,touch,pointer",
                            wheelSpeed: -1,
                            onDown: function (e) {
                                resetAutoplay();
                                if (!animating && currentIndex > 0) {
                                    e.event.preventDefault();
                                    gotoSection(currentIndex - 1, -1);
                                }
                            },
                            onUp: function (e) {
                                resetAutoplay();
                                if (!animating && currentIndex < sections.length - 1) {
                                    e.event.preventDefault();
                                    gotoSection(currentIndex + 1, 1);
                                }
                            },
                            tolerance: 10,
                            preventDefault: false
                        });

                        container.addEventListener("mouseenter", function () {
                            clearInterval(autoPlayTimer);
                        });
                        container.addEventListener("mouseleave", function () {
                            startAutoplay();
                        });

                        gotoSection(0, 1);
                        startAutoplay();
                    } catch (e) {
                        console.error('CEP Animated Sections Error:', e);
                    }
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initAnimatedSections);
                } else {
                    initAnimatedSections();
                }

                if (typeof jQuery !== 'undefined') {
                    jQuery(window).on('elementor/frontend/init', function () {
                        elementorFrontend.hooks.addAction('frontend/element_ready/cep_animated_sections.default', function () {
                            initAnimatedSections();
                        });
                    });
                }
                setTimeout(initAnimatedSections, 1500);
            })();
        </script>
        <?php
    }
}
