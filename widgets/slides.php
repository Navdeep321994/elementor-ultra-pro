<?php
if (!defined('ABSPATH'))
    exit;

class CEP_slides extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'cep_slides';
    }
    public function get_title()
    {
        return __('Slides', 'elementor-ultra-pro');
    }
    public function get_icon()
    {
        return 'eicon-slides';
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

        // ── SLIDES REPEATER ─────────────────────────────────────────────────────
        $this->start_controls_section('content_section', [
            'label' => __('Slides', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        // ---- Nested button repeater (defined first so it can be embedded) ------
        $btn_repeater = new \Elementor\Repeater();

        $btn_repeater->add_control('btn_text', [
            'label' => __('Button Text', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'dynamic' => ['active' => true],
            'default' => __('Click Here', 'elementor-ultra-pro'),
            'label_block' => true,
        ]);

        $btn_repeater->add_control('btn_link', [
            'label' => __('Button Link', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::URL,
            'dynamic' => ['active' => true],
            'placeholder' => __('https://...', 'elementor-ultra-pro'),
        ]);

        $btn_repeater->add_control('btn_style', [
            'label' => __('Button Style', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'primary',
            'options' => [
                'primary' => __('Primary', 'elementor-ultra-pro'),
                'secondary' => __('Secondary', 'elementor-ultra-pro'),
                'outline' => __('Outline', 'elementor-ultra-pro'),
                'ghost' => __('Ghost / Text', 'elementor-ultra-pro'),
            ],
        ]);

        $btn_repeater->add_control('btn_custom_color', [
            'label' => __('Override BG Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'description' => __('Overrides global style for this button only.', 'elementor-ultra-pro'),
        ]);

        $btn_repeater->add_control('btn_custom_text_color', [
            'label' => __('Override Text Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
        ]);

        // ---- Slide repeater ---------------------------------------------------
        $repeater = new \Elementor\Repeater();

        $repeater->start_controls_tabs('slide_tabs');

        // Background tab
        $repeater->start_controls_tab('tab_background', ['label' => __('Background', 'elementor-ultra-pro')]);

        $repeater->add_control('bg_color', [
            'label' => __('Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#333333',
        ]);

        $repeater->add_control('bg_image', [
            'label' => __('Image', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::MEDIA,
            'dynamic' => ['active' => true],
        ]);

        $repeater->add_control('bg_overlay', [
            'label' => __('Overlay Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => 'rgba(0,0,0,0.5)',
        ]);

        $repeater->end_controls_tab();

        // Content tab
        $repeater->start_controls_tab('tab_content', ['label' => __('Content', 'elementor-ultra-pro')]);

        $repeater->add_control('heading', [
            'label' => __('Title', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'dynamic' => ['active' => true],
            'default' => __('Slide Heading', 'elementor-ultra-pro'),
            'label_block' => true,
        ]);

        $repeater->add_control('description', [
            'label' => __('Description', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'dynamic' => ['active' => true],
            'default' => __('Click edit button to change this text. Lorem ipsum dolor sit amet consectetur adipiscing elit.', 'elementor-ultra-pro'),
        ]);

        $repeater->end_controls_tab();

        // Buttons tab (nested repeater)
        $repeater->start_controls_tab('tab_buttons', ['label' => __('Buttons', 'elementor-ultra-pro')]);

        $repeater->add_control('slide_buttons', [
            'label' => __('Buttons', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $btn_repeater->get_controls(),
            'default' => [
                [
                    'btn_text' => __('Get Started', 'elementor-ultra-pro'),
                    'btn_style' => 'primary',
                ],
            ],
            'title_field' => '{{{ btn_text }}}',
        ]);

        $repeater->end_controls_tab();

        $repeater->end_controls_tabs();

        $this->add_control('slides', [
            'label' => __('Slides', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                [
                    'heading' => __('Welcome to the Future', 'elementor-ultra-pro'),
                    'bg_color' => '#6c63ff',
                ],
                [
                    'heading' => __('Empower Your Design', 'elementor-ultra-pro'),
                    'bg_color' => '#1877f2',
                ],
            ],
            'title_field' => '{{{ heading || "Slide" }}}',
        ]);

        $this->add_responsive_control('slider_height', [
            'label' => __('Height', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'range' => [
                'px' => ['min' => 100, 'max' => 1000],
                'vh' => ['min' => 10, 'max' => 100],
            ],
            'default' => ['size' => 450, 'unit' => 'px'],
            'size_units' => ['px', 'vh', 'em'],
            'selectors' => [
                '{{WRAPPER}} .cep-slides-wrapper' => 'height: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->end_controls_section();

        // ── SLIDER OPTIONS ─────────────────────────────────────────────────────
        $this->start_controls_section('slider_options', [
            'label' => __('Slider Options', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('transition', [
            'label' => __('Transition', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'slide',
            'options' => [
                'slide' => __('Slide', 'elementor-ultra-pro'),
                'fade' => __('Fade', 'elementor-ultra-pro'),
            ],
        ]);

        $this->add_control('autoplay', [
            'label' => __('Autoplay', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ]);

        $this->add_responsive_control('autoplay_speed', [
            'label' => __('Autoplay Speed (ms)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 5000,
            'condition' => ['autoplay' => 'yes'],
        ]);

        $this->end_controls_section();

        // ── CONTENT STYLE ──────────────────────────────────────────────────────
        $this->start_controls_section('slider_style', [
            'label' => __('Content Style', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('text_align', [
            'label' => __('Content Alignment', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'left' => ['title' => __('Left', 'elementor-ultra-pro'), 'icon' => 'eicon-text-align-left'],
                'center' => ['title' => __('Center', 'elementor-ultra-pro'), 'icon' => 'eicon-text-align-center'],
                'right' => ['title' => __('Right', 'elementor-ultra-pro'), 'icon' => 'eicon-text-align-right'],
            ],
            'default' => 'center',
            'selectors' => ['{{WRAPPER}} .cep-slide-content' => 'text-align: {{VALUE}};'],
        ]);

        $this->add_control('overlay_bg', [
            'label' => __('Overlay Tint', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-slide-overlay' => 'background-color: {{VALUE}};'],
        ]);

        $this->add_responsive_control('buttons_gap', [
            'label' => __('Gap Between Buttons (px)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'range' => ['px' => ['min' => 0, 'max' => 60]],
            'default' => ['size' => 15],
            'selectors' => ['{{WRAPPER}} .cep-slide-buttons' => 'gap: {{SIZE}}px;'],
        ]);

        $this->add_responsive_control('buttons_alignment', [
            'label' => __('Button Alignment', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'flex-start' => ['title' => __('Left', 'elementor-ultra-pro'), 'icon' => 'eicon-text-align-left'],
                'center' => ['title' => __('Center', 'elementor-ultra-pro'), 'icon' => 'eicon-text-align-center'],
                'flex-end' => ['title' => __('Right', 'elementor-ultra-pro'), 'icon' => 'eicon-text-align-right'],
            ],
            'default' => 'flex-start',
            'selectors' => ['{{WRAPPER}} .cep-slide-buttons' => 'justify-content: {{VALUE}};'],
        ]);

        $this->end_controls_section();

        // ── PRIMARY BUTTON STYLE ───────────────────────────────────────────────
        $this->start_controls_section('btn_primary_style', [
            'label' => __('Primary Button Style', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->start_controls_tabs('btn_primary_tabs');

        $this->start_controls_tab('btn_primary_normal', ['label' => __('Normal', 'elementor-ultra-pro')]);

        $this->add_control('btn_primary_text_color', [
            'label' => __('Text Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#ffffff',
            'selectors' => ['{{WRAPPER}} .cep-btn-primary' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('btn_primary_bg_color', [
            'label' => __('Background Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#6c63ff',
            'selectors' => ['{{WRAPPER}} .cep-btn-primary' => 'background-color: {{VALUE}};'],
        ]);

        $this->add_group_control(\Elementor\Group_Control_Border::get_type(), [
            'name' => 'btn_primary_border',
            'selector' => '{{WRAPPER}} .cep-btn-primary',
        ]);

        $this->add_responsive_control('btn_primary_radius', [
            'label' => __('Border Radius', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%', 'em'],
            'default' => ['top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px', 'isLinked' => true],
            'selectors' => ['{{WRAPPER}} .cep-btn-primary' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->add_responsive_control('btn_primary_padding', [
            'label' => __('Padding', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'default' => ['top' => 12, 'right' => 30, 'bottom' => 12, 'left' => 30, 'unit' => 'px', 'isLinked' => false],
            'selectors' => ['{{WRAPPER}} .cep-btn-primary' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
            'name' => 'btn_primary_typography',
            'selector' => '{{WRAPPER}} .cep-btn-primary',
        ]);

        $this->end_controls_tab();

        $this->start_controls_tab('btn_primary_hover', ['label' => __('Hover', 'elementor-ultra-pro')]);

        $this->add_control('btn_primary_hover_text', [
            'label' => __('Text Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-btn-primary:hover' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('btn_primary_hover_bg', [
            'label' => __('Background Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-btn-primary:hover' => 'background-color: {{VALUE}};'],
        ]);

        $this->add_control('btn_primary_hover_border', [
            'label' => __('Border Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-btn-primary:hover' => 'border-color: {{VALUE}};'],
        ]);

        $this->add_control('btn_primary_hover_animation', [
            'label' => __('Hover Animation', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::HOVER_ANIMATION,
        ]);

        $this->end_controls_tab();
        $this->end_controls_tabs();
        $this->end_controls_section();

        // ── SECONDARY BUTTON STYLE ─────────────────────────────────────────────
        $this->start_controls_section('btn_secondary_style', [
            'label' => __('Secondary Button Style', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->start_controls_tabs('btn_secondary_tabs');

        $this->start_controls_tab('btn_secondary_normal', ['label' => __('Normal', 'elementor-ultra-pro')]);

        $this->add_control('btn_secondary_text_color', [
            'label' => __('Text Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#ffffff',
            'selectors' => ['{{WRAPPER}} .cep-btn-secondary' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('btn_secondary_bg_color', [
            'label' => __('Background Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => 'rgba(255,255,255,0.2)',
            'selectors' => ['{{WRAPPER}} .cep-btn-secondary' => 'background-color: {{VALUE}};'],
        ]);

        $this->add_group_control(\Elementor\Group_Control_Border::get_type(), [
            'name' => 'btn_secondary_border',
            'selector' => '{{WRAPPER}} .cep-btn-secondary',
        ]);

        $this->add_responsive_control('btn_secondary_radius', [
            'label' => __('Border Radius', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%', 'em'],
            'default' => ['top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px', 'isLinked' => true],
            'selectors' => ['{{WRAPPER}} .cep-btn-secondary' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->add_responsive_control('btn_secondary_padding', [
            'label' => __('Padding', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'default' => ['top' => 12, 'right' => 30, 'bottom' => 12, 'left' => 30, 'unit' => 'px', 'isLinked' => false],
            'selectors' => ['{{WRAPPER}} .cep-btn-secondary' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
            'name' => 'btn_secondary_typography',
            'selector' => '{{WRAPPER}} .cep-btn-secondary',
        ]);

        $this->end_controls_tab();

        $this->start_controls_tab('btn_secondary_hover', ['label' => __('Hover', 'elementor-ultra-pro')]);

        $this->add_control('btn_secondary_hover_text', [
            'label' => __('Text Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-btn-secondary:hover' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('btn_secondary_hover_bg', [
            'label' => __('Background Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-btn-secondary:hover' => 'background-color: {{VALUE}};'],
        ]);

        $this->add_control('btn_secondary_hover_border', [
            'label' => __('Border Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-btn-secondary:hover' => 'border-color: {{VALUE}};'],
        ]);

        $this->add_control('btn_secondary_hover_animation', [
            'label' => __('Hover Animation', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::HOVER_ANIMATION,
        ]);

        $this->end_controls_tab();
        $this->end_controls_tabs();
        $this->end_controls_section();

        // ── OUTLINE BUTTON STYLE ───────────────────────────────────────────────
        $this->start_controls_section('btn_outline_style', [
            'label' => __('Outline Button Style', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->start_controls_tabs('btn_outline_tabs');
        $this->start_controls_tab('btn_outline_normal', ['label' => __('Normal', 'elementor-ultra-pro')]);

        $this->add_control('btn_outline_text_color', [
            'label' => __('Text Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#ffffff',
            'selectors' => ['{{WRAPPER}} .cep-btn-outline' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('btn_outline_border_color', [
            'label' => __('Border Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#ffffff',
            'selectors' => ['{{WRAPPER}} .cep-btn-outline' => 'border-color: {{VALUE}};'],
        ]);

        $this->add_responsive_control('btn_outline_radius', [
            'label' => __('Border Radius', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%', 'em'],
            'default' => ['top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px', 'isLinked' => true],
            'selectors' => ['{{WRAPPER}} .cep-btn-outline' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->add_responsive_control('btn_outline_padding', [
            'label' => __('Padding', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'default' => ['top' => 12, 'right' => 30, 'bottom' => 12, 'left' => 30, 'unit' => 'px', 'isLinked' => false],
            'selectors' => ['{{WRAPPER}} .cep-btn-outline' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->end_controls_tab();

        $this->start_controls_tab('btn_outline_hover', ['label' => __('Hover', 'elementor-ultra-pro')]);

        $this->add_control('btn_outline_hover_text', [
            'label' => __('Text Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-btn-outline:hover' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('btn_outline_hover_bg', [
            'label' => __('Background Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-btn-outline:hover' => 'background-color: {{VALUE}};'],
        ]);

        $this->add_control('btn_outline_hover_animation', [
            'label' => __('Hover Animation', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::HOVER_ANIMATION,
        ]);

        $this->end_controls_tab();
        $this->end_controls_tabs();
        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $slides = $settings['slides'];
        if (empty($slides))
            return;

        $uid = 'cep-slides-' . $this->get_id();
        $transition = $settings['transition'];
        $autoplay = $settings['autoplay'] === 'yes' ? intval($settings['autoplay_speed']) : 0;

        // Hover animation classes from global settings
        $anim_primary = !empty($settings['btn_primary_hover_animation']) ? ' elementor-animation-' . esc_attr($settings['btn_primary_hover_animation']) : '';
        $anim_secondary = !empty($settings['btn_secondary_hover_animation']) ? ' elementor-animation-' . esc_attr($settings['btn_secondary_hover_animation']) : '';
        $anim_outline = !empty($settings['btn_outline_hover_animation']) ? ' elementor-animation-' . esc_attr($settings['btn_outline_hover_animation']) : '';

        echo '<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />';

        echo '<div class="cep-slides-wrapper" style="width: 100%; position: relative; overflow: hidden;">';
        echo '<div id="' . esc_attr($uid) . '" class="swiper cep-hero-swiper swiper-container" style="width: 100%; height: 100%;">';
        echo '<div class="swiper-wrapper">';

        foreach ($slides as $item) {
            $bg_color = !empty($item['bg_color']) ? esc_attr($item['bg_color']) : '#333';
            $bg_image = !empty($item['bg_image']['url']) ? esc_url($item['bg_image']['url']) : '';
            $bg_overlay = !empty($item['bg_overlay']) ? esc_attr($item['bg_overlay']) : '';

            $style = "background-color: {$bg_color};";
            if ($bg_image) {
                $style .= " background-image: url('{$bg_image}'); background-size: cover; background-position: center;";
            }

            echo '<div class="swiper-slide elementor-repeater-item-' . esc_attr($item['_id']) . '" style="height: 100%; display: flex; align-items: center; justify-content: center; position: relative; ' . $style . '">';

            if ($bg_overlay) {
                echo '<div class="cep-slide-overlay" style="position: absolute; top:0; left:0; width:100%; height:100%; background-color: ' . $bg_overlay . '; z-index: 1;"></div>';
            }

            echo '<div class="cep-slide-content" style="position: relative; z-index: 2; color: #fff; padding: 10% 10%; max-width: 900px; width: 100%;">';

            if (!empty($item['heading'])) {
                echo '<h2 class="cep-slide-heading" style="color: #fff; font-size: 42px; font-weight: 700; margin-bottom: 15px; text-shadow: 0 2px 4px rgba(0,0,0,0.3);">' . wp_kses_post($item['heading']) . '</h2>';
            }

            if (!empty($item['description'])) {
                echo '<p class="cep-slide-description" style="font-size: 18px; line-height: 1.6; margin-bottom: 25px; text-shadow: 0 1px 3px rgba(0,0,0,0.3);">' . wp_kses_post($item['description']) . '</p>';
            }

            // ---- Dynamic Buttons -----------------------------------------------
            $slide_buttons = !empty($item['slide_buttons']) ? $item['slide_buttons'] : [];

            if (!empty($slide_buttons)) {
                echo '<div class="cep-slide-buttons" style="display: flex; flex-wrap: wrap; align-items: center; gap: 15px;">';

                foreach ($slide_buttons as $btn) {
                    if (empty($btn['btn_text']))
                        continue;

                    $btn_url = !empty($btn['btn_link']['url']) ? esc_url($btn['btn_link']['url']) : '#';
                    $btn_target = !empty($btn['btn_link']['is_external']) ? ' target="_blank"' : '';
                    $btn_rel = !empty($btn['btn_link']['nofollow']) ? ' rel="nofollow"' : '';
                    $btn_style = !empty($btn['btn_style']) ? $btn['btn_style'] : 'primary';

                    // Map style to CSS class
                    $css_class_map = [
                        'primary' => 'cep-btn-primary',
                        'secondary' => 'cep-btn-secondary',
                        'outline' => 'cep-btn-outline',
                        'ghost' => 'cep-btn-ghost',
                    ];
                    $btn_css_class = isset($css_class_map[$btn_style]) ? $css_class_map[$btn_style] : 'cep-btn-primary';

                    // Hover animation from global
                    $anim_class = '';
                    if ($btn_style === 'primary')
                        $anim_class = $anim_primary;
                    if ($btn_style === 'secondary')
                        $anim_class = $anim_secondary;
                    if ($btn_style === 'outline')
                        $anim_class = $anim_outline;

                    // Per-button color overrides
                    $inline_style = 'display: inline-block; text-decoration: none; cursor: pointer; transition: all 0.3s ease; text-shadow: none; border-style: solid;';
                    if (!empty($btn['btn_custom_color'])) {
                        $inline_style .= ' background-color: ' . esc_attr($btn['btn_custom_color']) . ';';
                    }
                    if (!empty($btn['btn_custom_text_color'])) {
                        $inline_style .= ' color: ' . esc_attr($btn['btn_custom_text_color']) . ';';
                    }

                    echo '<a href="' . $btn_url . '"' . $btn_target . $btn_rel . ' class="cep-slide-btn ' . esc_attr($btn_css_class . $anim_class) . '" style="' . esc_attr($inline_style) . '">' . esc_html($btn['btn_text']) . '</a>';
                }

                echo '</div>'; // End .cep-slide-buttons
            }

            echo '</div>'; // End .cep-slide-content
            echo '</div>'; // End .swiper-slide
        }

        echo '</div>'; // End .swiper-wrapper

        echo '</div>'; // End Swiper Container
        echo '</div>'; // End Master Wrapper
?>
        <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
        <script>
        (function() {
            function initSwiper() {
                if ( typeof Swiper !== 'undefined' ) {
                    new Swiper( '#<?php echo esc_js($uid); ?>', {
                        effect: '<?php echo esc_js($transition); ?>',
                        loop: true,
                        speed: 600,
                        <?php if ($autoplay > 0): ?>
                        autoplay: { delay: <?php echo esc_js($autoplay); ?>, disableOnInteraction: false },
                        <?php
        endif; ?>
                        pagination: { el: '#<?php echo esc_js($uid); ?> .swiper-pagination', clickable: true },
                        navigation: {
                            nextEl: '#<?php echo esc_js($uid); ?> .swiper-button-next',
                            prevEl: '#<?php echo esc_js($uid); ?> .swiper-button-prev',
                        },
                    });
                }
            }
            if ( document.readyState === 'loading' ) {
                document.addEventListener( 'DOMContentLoaded', initSwiper );
            } else {
                initSwiper();
            }
            if ( typeof jQuery !== 'undefined' ) {
                jQuery( window ).on( 'elementor/frontend/init', function() {
                    elementorFrontend.hooks.addAction( 'frontend/element_ready/cep_slides.default', function() { initSwiper(); });
                });
            }
            setTimeout( initSwiper, 1500 );
        })();
        </script>
        <style>
            #<?php echo esc_attr($uid); ?> .swiper-button-next,
            #<?php echo esc_attr($uid); ?> .swiper-button-prev { color: rgba(255,255,255,0.8); }
            #<?php echo esc_attr($uid); ?> .swiper-button-next:hover,
            #<?php echo esc_attr($uid); ?> .swiper-button-prev:hover { color: #fff; }
            #<?php echo esc_attr($uid); ?> .swiper-pagination-bullet { background: rgba(255,255,255,0.5); opacity: 1; margin: 0 5px; }
            #<?php echo esc_attr($uid); ?> .swiper-pagination-bullet-active { background: #fff; transform: scale(1.2); }
            /* Default outline button base style */
            .cep-btn-outline { background-color: transparent !important; border-width: 2px; }
            /* Default ghost button base style */
            .cep-btn-ghost { background-color: transparent !important; border-width: 0 !important; text-decoration: underline; }
            .cep-slide-btn { cursor: pointer; }
        </style>
        <?php
    }
}
