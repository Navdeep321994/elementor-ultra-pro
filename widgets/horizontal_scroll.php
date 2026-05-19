<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

class CEP_horizontal_scroll extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'cep_horizontal_scroll';
    }

    public function get_title()
    {
        return __('Multi-Axis Scroll Timeline', 'elementor-ultra-pro');
    }

    public function get_icon()
    {
        return 'eicon-h-scroll';
    }

    public function get_categories()
    {
        return ['elementor-ultra-pro'];
    }

    protected function register_controls()
    {
        $this->start_controls_section('timeline_settings', [
            'label' => __('Timeline Engine Settings', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_responsive_control('panel_scroll_distance', [
            'label' => __('Scroll Step Length (px)', 'elementor-ultra-pro'),
            'description' => __('How many pixels the user must scroll to complete a single panel animation.', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 800,
        ]);

        $this->end_controls_section();

        $this->start_controls_section('content_section', [
            'label' => __('Timeline Panels', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $repeater = new \Elementor\Repeater();

        $repeater->add_control('panel_entrance', [
            'label' => __('Panel Entrance Engine', 'elementor-ultra-pro'),
            'description' => __('Direction this specific panel slides in from! (Ignored on Panel #1)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'right',
            'options' => [
                'right' => __('Slide in from Right', 'elementor-ultra-pro'),
                'left' => __('Slide in from Left', 'elementor-ultra-pro'),
                'bottom' => __('Slide in from Bottom', 'elementor-ultra-pro'),
                'top' => __('Slide in from Top', 'elementor-ultra-pro'),
                'fade' => __('Fade In', 'elementor-ultra-pro'),
            ]
        ]);

        $repeater->add_control('panel_bg_color', [
            'label' => __('Panel Background Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#111111',
            'separator' => 'before',
        ]);

        $repeater->add_control('panel_bg_image', [
            'label' => __('Panel Background Image', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::MEDIA,
        ]);

        $repeater->add_control('panel_title', [
            'label' => __('Panel Headline', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Panel Title',
            'label_block' => true,
        ]);

        $repeater->add_control('panel_content', [
            'label' => __('Panel Content (Custom HTML supported)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::WYSIWYG,
            'default' => '<p>Fire an animation at a particular spot...</p>',
        ]);

        $repeater->add_control('box_heading', [
            'label' => __('Foreground Animated Object', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::HEADING,
            'separator' => 'before',
        ]);

        $repeater->add_control('box_type', [
            'label' => __('Object Type', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'text',
            'options' => [
                'text' => __('Text label', 'elementor-ultra-pro'),
                'image' => __('Image Upload', 'elementor-ultra-pro'),
                'html' => __('Custom HTML / WYSIWYG', 'elementor-ultra-pro'),
            ]
        ]);

        $repeater->add_control('box_text', [
            'label' => __('Text', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Animated Box',
            'condition' => ['box_type' => 'text'],
        ]);

        $repeater->add_control('box_image', [
            'label' => __('Upload Image', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::MEDIA,
            'condition' => ['box_type' => 'image'],
        ]);

        $repeater->add_control('box_html', [
            'label' => __('Custom HTML', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::WYSIWYG,
            'default' => '<div class="custom-card">Insert custom elements</div>',
            'condition' => ['box_type' => 'html'],
        ]);

        $repeater->add_control('anim_type', [
            'label' => __('Trigger Animation Engine', 'elementor-ultra-pro'),
            'description' => __('How should this object scrub relative to the panel entering?', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'none',
            'options' => [
                'none' => __('No Trigger (Static)', 'elementor-ultra-pro'),
                'concurrent' => __('Animates WITH the panel entering', 'elementor-ultra-pro'),
                'sequential' => __('Animates AFTER the panel finishes entering', 'elementor-ultra-pro'),
            ],
            'separator' => 'before',
        ]);

        $repeater->add_control('anim_axis', [
            'label' => __('Transform Axis', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'y',
            'options' => [
                'x' => __('Horizontal (X)', 'elementor-ultra-pro'),
                'y' => __('Vertical (Y)', 'elementor-ultra-pro'),
                'scale' => __('Scale', 'elementor-ultra-pro'),
                'rotation' => __('Rotation', 'elementor-ultra-pro'),
            ],
            'condition' => [
                'anim_type!' => 'none',
            ],
        ]);

        $repeater->add_responsive_control('anim_value', [
            'label' => __('Transform Value', 'elementor-ultra-pro'),
            'description' => __('Px offset, or degrees, or scale multiplier (e.g. 1.5).', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => -130,
            'condition' => [
                'anim_type!' => 'none',
            ],
        ]);

        $this->add_control('panels', [
            'label' => __('Panels', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                [
                    'panel_entrance' => 'right',
                    'panel_bg_color' => '#1a1a1a',
                    'panel_title' => 'Start Sequence',
                    'box_text' => 'Box 1',
                    'anim_type' => 'none',
                ],
                [
                    'panel_entrance' => 'bottom',
                    'panel_bg_color' => '#2a2a2a',
                    'panel_title' => 'Slides in from Bottom',
                    'box_text' => 'Box 2',
                    'anim_type' => 'sequential',
                    'anim_axis' => 'y',
                    'anim_value' => 200,
                ],
            ],
            'title_field' => '{{{ panel_title }}}',
        ]);

        $this->end_controls_section();

        $this->start_controls_section('style_section', [
            'label' => __('Styles', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('text_color', [
            'label' => __('Text Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#ffffff',
            'selectors' => [
                '{{WRAPPER}} .cep-timeline-panel' => 'color: {{VALUE}};',
            ],
        ]);

        $this->add_control('box_bg_color', [
            'label' => __('Default Box Background', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#555555',
            'selectors' => [
                '{{WRAPPER}} .anim-box' => 'background: {{VALUE}};',
            ],
        ]);

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $panels = !empty($settings['panels']) ? $settings['panels'] : [];
        $widget_id = $this->get_id();
        $step_distance = !empty($settings['panel_scroll_distance']) ? intval($settings['panel_scroll_distance']) : 800;

        if (empty($panels))
            return;

        ?>
        <style>
            #hs-wrapper-<?php echo esc_attr($widget_id); ?> {
                overflow: hidden;
                width: 100%;
                height: 100vh;
                position: relative;
            }

            #hs-wrapper-<?php echo esc_attr($widget_id); ?> .cep-timeline-panel {
                position: absolute;
                width: 100vw;
                height: 100vh;
                top: 0;
                left: 0;
                display: flex;
                justify-content: space-evenly;
                align-items: center;
                padding: 5%;
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                opacity: 0;
                /* Hidden by default until GSAP sets them */
            }

            #hs-wrapper-<?php echo esc_attr($widget_id); ?> .anim-box {
                transition: background 0.3s;
                position: relative;
            }
        </style>

        <div class="cep-scroll-wrapper" id="hs-wrapper-<?php echo esc_attr($widget_id); ?>"
            data-step="<?php echo esc_attr($step_distance); ?>">

            <?php foreach ($panels as $index => $panel):
                $bg_color = !empty($panel['panel_bg_color']) ? $panel['panel_bg_color'] : '#111';
                $bg_img = !empty($panel['panel_bg_image']['url']) ? esc_url($panel['panel_bg_image']['url']) : '';
                $bg_style = "background-color: " . esc_attr($bg_color) . ";";
                if ($bg_img) {
                    $bg_style .= " background-image: url('" . $bg_img . "');";
                }
                ?>
                <section class="cep-timeline-panel" style="<?php echo $bg_style; ?>"
                    data-entrance="<?php echo esc_attr($panel['panel_entrance']); ?>"
                    data-anim-type="<?php echo esc_attr($panel['anim_type']); ?>"
                    data-anim-axis="<?php echo esc_attr(isset($panel['anim_axis']) ? $panel['anim_axis'] : 'y'); ?>"
                    data-anim-value="<?php echo esc_attr(isset($panel['anim_value']) ? $panel['anim_value'] : 0); ?>">

                    <div class="panel-content" style="max-width: 500px; flex: 1; padding: 20px;">
                        <?php if (!empty($panel['panel_title'])): ?>
                            <h3
                                style="font-size: 24px; font-weight: 700; margin-bottom: 20px; font-family: monospace; line-height: 1.4; color: inherit;">
                                <?php echo wp_kses_post($panel['panel_title']); ?>
                            </h3>
                        <?php endif; ?>
                        <div class="panel-html" style="font-size: 18px; color: inherit; opacity: 0.9;">
                            <?php echo do_shortcode(wp_kses_post($panel['panel_content'])); ?>
                        </div>
                    </div>

                    <div class="panel-graphic" style="flex: 1; display:flex; justify-content:center;">
                        <?php
                        $b_type = $panel['box_type'];
                        $box_inline_style = "";
                        if ($b_type === 'text') {
                            $box_inline_style = "width: 150px; height: 150px; display: flex; align-items: center; justify-content: center; font-weight: bold; border-radius: 12px;";
                        }
                        ?>
                        <div class="anim-box" style="<?php echo esc_attr($box_inline_style); ?>">
                            <?php if ($b_type === 'image' && !empty($panel['box_image']['url'])): ?>
                                <img src="<?php echo esc_url($panel['box_image']['url']); ?>" alt="anim-image"
                                    style="max-width: 100%; border-radius: 12px;" />
                            <?php elseif ($b_type === 'html'): ?>
                                <?php echo do_shortcode(wp_kses_post($panel['box_html'])); ?>
                            <?php else: ?>
                                <?php echo esc_html(isset($panel['box_text']) ? $panel['box_text'] : ''); ?>
                            <?php endif; ?>
                        </div>
                    </div>

                </section>
            <?php endforeach; ?>

        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

        <script>
            (function () {
                function initMultiAxisTimeline() {
                    try {
                        if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') {
                            setTimeout(initMultiAxisTimeline, 100);
                            return;
                        }

                        const wrapper = document.getElementById("hs-wrapper-<?php echo esc_attr($widget_id); ?>");
                        if (!wrapper) return;
                        if (wrapper.dataset.initialized) return;
                        wrapper.dataset.initialized = "true";

                        gsap.registerPlugin(ScrollTrigger);

                        let panels = gsap.utils.toArray(wrapper.querySelectorAll(".cep-timeline-panel"));
                        let stepPx = parseInt(wrapper.dataset.step) || 800;

                        // We calculate total scroll padding strictly via how many timeline transitions exist
                        // 1. Each panel transition takes 1 step
                        // 2. Each sequential box animation takes 1 step
                        // 3. We insert brief pauses after actions.
                        let totalSteps = 0;

                        // Calculate total scrubbing distance and build the GSAP Timeline sequence seamlessly
                        let mainTl = gsap.timeline({
                            scrollTrigger: {
                                trigger: wrapper,
                                pin: true,
                                scrub: 1,
                                // We dynamically update the 'end' later once we count total steps!
                            }
                        });

                        panels.forEach((panel, i) => {
                            let dir = panel.dataset.entrance;
                            let type = panel.dataset.animType;
                            let axis = panel.dataset.animAxis;
                            let boxRaw = parseFloat(panel.dataset.animValue) || 0;
                            let box = panel.querySelector(".anim-box");

                            // Configure Object entrance rules identically to standard GSAP scrub mappings 
                            let boxFrom = { autoAlpha: 1 };
                            if (axis) { boxFrom[axis] = boxRaw; }

                            let boxTo = { ease: "none", duration: 1 };
                            if (axis) { boxTo[axis] = 0; }

                            if (i === 0) {
                                gsap.set(panel, { zIndex: 1, autoAlpha: 1, xPercent: 0, yPercent: 0 });

                                // Sequence animations for first panel
                                if (box && type !== 'none') {
                                    gsap.set(box, boxFrom);
                                    mainTl.to(box, boxTo);
                                    totalSteps += 1;
                                }
                            } else {
                                gsap.set(panel, { zIndex: i + 1, autoAlpha: 1 });

                                let pVars = { ease: "none", duration: 1 };
                                if (dir === 'right') { gsap.set(panel, { xPercent: 100, yPercent: 0 }); pVars.xPercent = 0; }
                                else if (dir === 'left') { gsap.set(panel, { xPercent: -100, yPercent: 0 }); pVars.xPercent = 0; }
                                else if (dir === 'bottom') { gsap.set(panel, { xPercent: 0, yPercent: 100 }); pVars.yPercent = 0; }
                                else if (dir === 'top') { gsap.set(panel, { xPercent: 0, yPercent: -100 }); pVars.yPercent = 0; }
                                else if (dir === 'fade') { gsap.set(panel, { autoAlpha: 0 }); pVars.autoAlpha = 1; }

                                // Apply Panel Entrance
                                mainTl.to(panel, pVars);
                                totalSteps += 1;

                                // Coordinate Object Animation concurrently or sequentially 
                                if (box && type !== 'none') {
                                    gsap.set(box, boxFrom);
                                    if (type === 'concurrent') {
                                        mainTl.to(box, boxTo, "<"); // Animates DURING the panel slide
                                    } else {
                                        mainTl.to(box, boxTo);      // Animates AFTER the panel slide
                                        totalSteps += 1;
                                    }
                                }
                            }

                            // Insert a short pause for reading/viewing the panel properly before next action
                            mainTl.to({}, { duration: 0.25 });
                            totalSteps += 0.25;
                        });

                        // Finally, update the scrollTrigger end mathematics accurately so scroll speed is uniform
                        let trigger = mainTl.scrollTrigger;
                        trigger.vars.end = "+=" + (totalSteps * stepPx);
                        trigger.refresh();

                    } catch (e) {
                        console.error("CEP Scroll Timeline Error:", e);
                    }
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initMultiAxisTimeline);
                } else {
                    initMultiAxisTimeline();
                }

                if (typeof jQuery !== 'undefined') {
                    jQuery(window).on('elementor/frontend/init', function () {
                        elementorFrontend.hooks.addAction('frontend/element_ready/cep_horizontal_scroll.default', function () {
                            initMultiAxisTimeline();
                        });
                    });
                }
                setTimeout(initMultiAxisTimeline, 1500);
            })();
        </script>
        <?php
    }
}
