<?php
/**
 * CEP Slider Widget
 *
 * A full-featured content slider / carousel for Elementor.
 *
 * Features:
 *  – Repeater slides: background image OR video, heading, sub-heading,
 *    description, primary + secondary buttons per slide
 *  – Transition effects: slide, fade, zoom-in, flip
 *  – Autoplay with configurable delay
 *  – Navigation arrows (show/hide, custom icons, custom colours)
 *  – Dot pagination (show/hide, style: dot / dash / square / number)
 *  – Keyboard navigation
 *  – Touch / swipe support
 *  – Pause on hover
 *  – Thumbnail strip navigation (optional)
 *  – Overlay type: none / solid / gradient
 *  – Per-slide vertical alignment: top / middle / bottom
 *  – Lazy-loaded background images
 *  – Min-height slider / responsive height units
 *  – Full typography, colour, spacing controls via Elementor style panel
 *  – ARIA-labelled for accessibility
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_slider extends \Elementor\Widget_Base {

    public function get_name()       { return 'cep_slider'; }
    public function get_title()      { return esc_html__( 'Slider', 'elementor-ultra-pro' ); }
    public function get_icon()       { return 'eicon-slider-push'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    public function get_keywords()   { return [ 'slider', 'carousel', 'banner', 'slideshow', 'cep' ]; }

    /* ═══════════════════════════════════════════════════════════
       CONTROLS
    ═══════════════════════════════════════════════════════════ */
    protected function register_controls() {

        /* ── Slides Repeater ─────────────────────────────────── */
        $this->start_controls_section( 'sec_slides', [
            'label' => esc_html__( '🖼️ Slides', 'elementor-ultra-pro' ),
        ] );

        $repeater = new \Elementor\Repeater();

        // Background
        $repeater->add_control( 'slide_bg_type', [
            'label'   => esc_html__( 'Background Type', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'image',
            'options' => [
                'image' => esc_html__( 'Image', 'elementor-ultra-pro' ),
                'color' => esc_html__( 'Colour', 'elementor-ultra-pro' ),
                'video' => esc_html__( 'Video (MP4)', 'elementor-ultra-pro' ),
            ],
        ] );

        $repeater->add_control( 'slide_bg_image', [
            'label'     => esc_html__( 'Background Image', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::MEDIA, 'dynamic' => [ 'active' => true ], 
            'condition' => [ 'slide_bg_type' => 'image' ],
            'dynamic'   => [ 'active' => true ],
        ] );

        $repeater->add_control( 'slide_bg_color', [
            'label'     => esc_html__( 'Background Colour', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => '#1a1a2e',
            'condition' => [ 'slide_bg_type' => 'color' ],
        ] );

        $repeater->add_control( 'slide_bg_video', [
            'label'     => esc_html__( 'Video URL (MP4)', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'condition' => [ 'slide_bg_type' => 'video' ],
            'dynamic'   => [ 'active' => true ],
        ] );

        // Content
        $repeater->add_control( 'slide_pre_heading', [
            'label'       => esc_html__( 'Pre-Heading', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'placeholder' => esc_html__( 'e.g. Welcome to', 'elementor-ultra-pro' ),
            'dynamic'     => [ 'active' => true ],
        ] );

        $repeater->add_control( 'slide_heading', [
            'label'       => esc_html__( 'Heading', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'default'     => esc_html__( 'Slide Title', 'elementor-ultra-pro' ),
            'label_block' => true,
            'dynamic'     => [ 'active' => true ],
        ] );

        $repeater->add_control( 'slide_sub_heading', [
            'label'   => esc_html__( 'Sub-Heading', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'dynamic' => [ 'active' => true ],
        ] );

        $repeater->add_control( 'slide_description', [
            'label'   => esc_html__( 'Description', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXTAREA, 'dynamic' => [ 'active' => true ],
            'dynamic' => [ 'active' => true ],
        ] );

        // Buttons
        $repeater->add_control( 'btn_primary_text', [
            'label'   => esc_html__( 'Primary Button', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'default' => esc_html__( 'Get Started', 'elementor-ultra-pro' ),
        ] );

        $repeater->add_control( 'btn_primary_url', [
            'label'   => esc_html__( 'Primary Button URL', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::URL, 'dynamic' => [ 'active' => true ], 
            'default' => [ 'url' => '#' ],
            'dynamic' => [ 'active' => true ],
        ] );

        $repeater->add_control( 'btn_secondary_text', [
            'label' => esc_html__( 'Secondary Button', 'elementor-ultra-pro' ),
            'type'  => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
        ] );

        $repeater->add_control( 'btn_secondary_url', [
            'label'   => esc_html__( 'Secondary Button URL', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::URL, 'dynamic' => [ 'active' => true ], 
            'default' => [ 'url' => '#' ],
        ] );

        // Per-slide alignment
        $repeater->add_control( 'slide_content_align', [
            'label'   => esc_html__( 'Content Alignment', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'center',
            'options' => [
                'left'   => esc_html__( 'Left', 'elementor-ultra-pro' ),
                'center' => esc_html__( 'Centre', 'elementor-ultra-pro' ),
                'right'  => esc_html__( 'Right', 'elementor-ultra-pro' ),
            ],
        ] );

        $repeater->add_control( 'slide_vertical_align', [
            'label'   => esc_html__( 'Vertical Alignment', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'center',
            'options' => [
                'flex-start' => esc_html__( 'Top', 'elementor-ultra-pro' ),
                'center'     => esc_html__( 'Middle', 'elementor-ultra-pro' ),
                'flex-end'   => esc_html__( 'Bottom', 'elementor-ultra-pro' ),
            ],
        ] );

        $repeater->add_control( 'slide_custom_overlay', [
            'label'     => esc_html__( 'Custom Overlay Colour', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'selectors' => [ '{{WRAPPER}} {{CURRENT_ITEM}} .cep-slider__overlay' => 'background: {{VALUE}}' ],
        ] );

        $this->add_control( 'slides', [
            'label'       => esc_html__( 'Slides', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $repeater->get_controls(),
            'default'     => [
                [
                    'slide_bg_type'   => 'color',
                    'slide_bg_color'  => '#1a1a2e',
                    'slide_heading'   => esc_html__( 'Slide One Heading', 'elementor-ultra-pro' ),
                    'slide_sub_heading'=> esc_html__( 'Your subtitle goes here', 'elementor-ultra-pro' ),
                    'slide_description'=> esc_html__( 'Add a compelling description for your first slide.', 'elementor-ultra-pro' ),
                    'btn_primary_text' => esc_html__( 'Get Started', 'elementor-ultra-pro' ),
                ],
                [
                    'slide_bg_type'   => 'color',
                    'slide_bg_color'  => '#6c63ff',
                    'slide_heading'   => esc_html__( 'Slide Two Heading', 'elementor-ultra-pro' ),
                    'slide_sub_heading'=> esc_html__( 'Another great slide subtitle', 'elementor-ultra-pro' ),
                    'slide_description'=> esc_html__( 'Add a compelling description for your second slide.', 'elementor-ultra-pro' ),
                    'btn_primary_text' => esc_html__( 'Learn More', 'elementor-ultra-pro' ),
                ],
                [
                    'slide_bg_type'   => 'color',
                    'slide_bg_color'  => '#0f0f1a',
                    'slide_heading'   => esc_html__( 'Slide Three Heading', 'elementor-ultra-pro' ),
                    'slide_sub_heading'=> esc_html__( 'A third compelling subtitle', 'elementor-ultra-pro' ),
                    'slide_description'=> esc_html__( 'Add a compelling description for your third slide.', 'elementor-ultra-pro' ),
                    'btn_primary_text' => esc_html__( 'Discover More', 'elementor-ultra-pro' ),
                ],
            ],
            'title_field' => '{{{ slide_heading }}}',
        ] );

        $this->end_controls_section();

        /* ── Slider Settings ─────────────────────────────────── */
        $this->start_controls_section( 'sec_settings', [
            'label' => esc_html__( '⚙️ Slider Settings', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'effect', [
            'label'   => esc_html__( 'Transition Effect', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'slide',
            'options' => [
                'slide'   => esc_html__( 'Slide', 'elementor-ultra-pro' ),
                'fade'    => esc_html__( 'Fade', 'elementor-ultra-pro' ),
                'zoom'    => esc_html__( 'Zoom In', 'elementor-ultra-pro' ),
                'flip'    => esc_html__( 'Flip', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'autoplay', [
            'label'        => esc_html__( 'Autoplay', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_responsive_control( 'autoplay_speed', [
            'label'     => esc_html__( 'Autoplay Delay (ms)', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::NUMBER, 'dynamic' => [ 'active' => true ], 
            'default'   => 5000,
            'min'       => 1000,
            'max'       => 15000,
            'condition' => [ 'autoplay' => 'yes' ],
        ] );

        $this->add_responsive_control( 'transition_speed', [
            'label'   => esc_html__( 'Transition Speed (ms)', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::NUMBER, 'dynamic' => [ 'active' => true ], 
            'default' => 600,
            'min'     => 100,
            'max'     => 2000,
        ] );

        $this->add_control( 'pause_on_hover', [
            'label'        => esc_html__( 'Pause on Hover', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'loop', [
            'label'        => esc_html__( 'Loop / Infinite', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'keyboard_nav', [
            'label'        => esc_html__( 'Keyboard Navigation', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'touch_swipe', [
            'label'        => esc_html__( 'Touch / Swipe', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->end_controls_section();

        /* ── Navigation Arrows ───────────────────────────────── */
        $this->start_controls_section( 'sec_arrows', [
            'label' => esc_html__( '◀▶ Navigation Arrows', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'show_arrows', [
            'label'        => esc_html__( 'Show Arrows', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'arrow_prev_icon', [
            'label'     => esc_html__( 'Previous Icon', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::ICONS,
            'default'   => [ 'value' => 'fas fa-chevron-left', 'library' => 'fa-solid' ],
            'condition' => [ 'show_arrows' => 'yes' ],
        ] );

        $this->add_control( 'arrow_next_icon', [
            'label'     => esc_html__( 'Next Icon', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::ICONS,
            'default'   => [ 'value' => 'fas fa-chevron-right', 'library' => 'fa-solid' ],
            'condition' => [ 'show_arrows' => 'yes' ],
        ] );

        $this->add_control( 'arrows_position', [
            'label'     => esc_html__( 'Arrow Position', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SELECT,
            'default'   => 'middle',
            'options'   => [
                'middle'  => esc_html__( 'Middle (outside slide)', 'elementor-ultra-pro' ),
                'inside'  => esc_html__( 'Inside slide', 'elementor-ultra-pro' ),
                'bottom'  => esc_html__( 'Bottom bar', 'elementor-ultra-pro' ),
            ],
            'condition' => [ 'show_arrows' => 'yes' ],
        ] );

        $this->end_controls_section();

        /* ── Dot Pagination ──────────────────────────────────── */
        $this->start_controls_section( 'sec_dots', [
            'label' => esc_html__( '● Dot Pagination', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'show_dots', [
            'label'        => esc_html__( 'Show Dots', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'dots_style', [
            'label'     => esc_html__( 'Dot Style', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SELECT,
            'default'   => 'dot',
            'options'   => [
                'dot'    => esc_html__( 'Circle', 'elementor-ultra-pro' ),
                'dash'   => esc_html__( 'Dash / Line', 'elementor-ultra-pro' ),
                'square' => esc_html__( 'Square', 'elementor-ultra-pro' ),
                'number' => esc_html__( 'Number', 'elementor-ultra-pro' ),
            ],
            'condition' => [ 'show_dots' => 'yes' ],
        ] );

        $this->add_control( 'dots_position', [
            'label'     => esc_html__( 'Dots Position', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SELECT,
            'default'   => 'inside-bottom',
            'options'   => [
                'inside-bottom'  => esc_html__( 'Inside – Bottom', 'elementor-ultra-pro' ),
                'inside-top'     => esc_html__( 'Inside – Top', 'elementor-ultra-pro' ),
                'outside-bottom' => esc_html__( 'Outside – Below slider', 'elementor-ultra-pro' ),
            ],
            'condition' => [ 'show_dots' => 'yes' ],
        ] );

        $this->end_controls_section();

        /* ── Thumbnail Strip ─────────────────────────────────── */
        $this->start_controls_section( 'sec_thumbs', [
            'label' => esc_html__( '🖼 Thumbnail Strip', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'show_thumbs', [
            'label'        => esc_html__( 'Show Thumbnail Navigation', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => '',
        ] );

        $this->add_responsive_control( 'thumb_height', [
            'label'      => esc_html__( 'Thumbnail Height (px)', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'range'      => [ 'px' => [ 'min' => 40, 'max' => 200 ] ],
            'default'    => [ 'size' => 80 ],
            'condition'  => [ 'show_thumbs' => 'yes' ],
            'selectors'  => [ '{{WRAPPER}} .cep-slider__thumb-item' => 'height: {{SIZE}}px' ],
        ] );

        $this->end_controls_section();

        /* ── Style: Layout ───────────────────────────────────── */
        $this->start_controls_section( 'style_layout', [
            'label' => esc_html__( 'Layout', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_responsive_control( 'slider_min_height', [
            'label'      => esc_html__( 'Min Height', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px', 'vh' ],
            'range'      => [ 'px' => [ 'min' => 200, 'max' => 1200 ], 'vh' => [ 'min' => 20, 'max' => 100 ] ],
            'default'    => [ 'size' => 75, 'unit' => 'vh' ],
            'selectors'  => [ '{{WRAPPER}} .cep-slider__slide' => 'min-height: {{SIZE}}{{UNIT}}' ],
        ] );

        $this->add_responsive_control( 'content_max_width', [
            'label'      => esc_html__( 'Content Max Width (px)', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'range'      => [ 'px' => [ 'min' => 300, 'max' => 1400 ] ],
            'default'    => [ 'size' => 760 ],
            'selectors'  => [ '{{WRAPPER}} .cep-slider__content' => 'max-width: {{SIZE}}px' ],
        ] );

        $this->add_responsive_control( 'slide_padding', [
            'label'      => esc_html__( 'Slide Padding', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', 'em', '%' ],
            'default'    => [ 'top' => '80', 'right' => '20', 'bottom' => '80', 'left' => '20', 'unit' => 'px', 'isLinked' => false ],
            'selectors'  => [ '{{WRAPPER}} .cep-slider__slide' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}' ],
        ] );

        $this->add_responsive_control( 'border_radius', [
            'label'      => esc_html__( 'Slider Border Radius', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
            'default'    => [ 'size' => 0 ],
            'selectors'  => [ '{{WRAPPER}} .cep-slider__wrap' => 'border-radius: {{SIZE}}px; overflow:hidden;' ],
        ] );

        $this->end_controls_section();

        /* ── Style: Overlay ──────────────────────────────────── */
        $this->start_controls_section( 'style_overlay', [
            'label' => esc_html__( 'Overlay', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'overlay_type', [
            'label'   => esc_html__( 'Default Overlay', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'gradient',
            'options' => [
                'none'     => esc_html__( 'None', 'elementor-ultra-pro' ),
                'solid'    => esc_html__( 'Solid', 'elementor-ultra-pro' ),
                'gradient' => esc_html__( 'Gradient', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'overlay_color', [
            'label'     => esc_html__( 'Overlay Colour', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'rgba(0,0,0,0.50)',
            'condition' => [ 'overlay_type' => 'solid' ],
            'selectors' => [ '{{WRAPPER}} .cep-slider__overlay' => 'background: {{VALUE}}' ],
        ] );

        $this->add_control( 'overlay_grad_start', [
            'label'     => esc_html__( 'Gradient Start', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'rgba(26,26,46,0.80)',
            'condition' => [ 'overlay_type' => 'gradient' ],
        ] );

        $this->add_control( 'overlay_grad_end', [
            'label'     => esc_html__( 'Gradient End', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'rgba(108,99,255,0.40)',
            'condition' => [ 'overlay_type' => 'gradient' ],
        ] );

        $this->add_responsive_control( 'overlay_angle', [
            'label'     => esc_html__( 'Gradient Angle (deg)', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::NUMBER, 'dynamic' => [ 'active' => true ], 
            'default'   => 135,
            'min'       => 0,
            'max'       => 360,
            'condition' => [ 'overlay_type' => 'gradient' ],
        ] );

        $this->end_controls_section();

        /* ── Style: Typography ───────────────────────────────── */
        $this->start_controls_section( 'style_typography', [
            'label' => esc_html__( 'Typography', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'pre_heading_color', [
            'label'     => esc_html__( 'Pre-Heading Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => '#c7c5ff',
            'selectors' => [ '{{WRAPPER}} .cep-slider__pre' => 'color: {{VALUE}}' ],
        ] );

        $this->add_control( 'heading_color', [
            'label'     => esc_html__( 'Heading Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .cep-slider__heading' => 'color: {{VALUE}}' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'heading_typo',
            'label'    => esc_html__( 'Heading Typography', 'elementor-ultra-pro' ),
            'selector' => '{{WRAPPER}} .cep-slider__heading',
        ] );

        $this->add_control( 'sub_heading_color', [
            'label'     => esc_html__( 'Sub-Heading Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'rgba(255,255,255,0.75)',
            'selectors' => [ '{{WRAPPER}} .cep-slider__sub' => 'color: {{VALUE}}' ],
        ] );

        $this->add_control( 'desc_color', [
            'label'     => esc_html__( 'Description Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'rgba(255,255,255,0.70)',
            'selectors' => [ '{{WRAPPER}} .cep-slider__desc' => 'color: {{VALUE}}' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'desc_typo',
            'label'    => esc_html__( 'Description Typography', 'elementor-ultra-pro' ),
            'selector' => '{{WRAPPER}} .cep-slider__desc',
        ] );

        $this->end_controls_section();

        /* ── Style: Buttons ──────────────────────────────────── */
        $this->start_controls_section( 'style_buttons', [
            'label' => esc_html__( 'Buttons', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'btn_primary_bg', [
            'label'     => esc_html__( 'Primary BG', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'var(--cep-primary,#6c63ff)',
            'selectors' => [ '{{WRAPPER}} .cep-slider__btn--primary' => 'background: {{VALUE}}; border-color: {{VALUE}}' ],
        ] );

        $this->add_control( 'btn_primary_color', [
            'label'     => esc_html__( 'Primary Text', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .cep-slider__btn--primary' => 'color: {{VALUE}}' ],
        ] );

        $this->add_control( 'btn_secondary_border', [
            'label'     => esc_html__( 'Secondary Border / Text', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'rgba(255,255,255,0.80)',
            'selectors' => [ '{{WRAPPER}} .cep-slider__btn--secondary' => 'border-color: {{VALUE}}; color: {{VALUE}}' ],
        ] );

        $this->add_responsive_control( 'btn_border_radius', [
            'label'      => esc_html__( 'Button Border Radius (px)', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 50 ] ],
            'default'    => [ 'size' => 8 ],
            'selectors'  => [ '{{WRAPPER}} .cep-slider__btn' => 'border-radius: {{SIZE}}px' ],
        ] );

        $this->end_controls_section();

        /* ── Style: Arrows ───────────────────────────────────── */
        $this->start_controls_section( 'style_arrows', [
            'label'     => esc_html__( 'Arrows', 'elementor-ultra-pro' ),
            'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
            'condition' => [ 'show_arrows' => 'yes' ],
        ] );

        $this->add_responsive_control( 'arrow_size', [
            'label'      => esc_html__( 'Arrow Size (px)', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'range'      => [ 'px' => [ 'min' => 24, 'max' => 80 ] ],
            'default'    => [ 'size' => 48 ],
            'selectors'  => [
                '{{WRAPPER}} .cep-slider__arrow' => 'width: {{SIZE}}px; height: {{SIZE}}px; font-size: calc({{SIZE}}px * 0.42)',
            ],
        ] );

        $this->add_control( 'arrow_bg', [
            'label'     => esc_html__( 'Arrow Background', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'rgba(255,255,255,0.18)',
            'selectors' => [ '{{WRAPPER}} .cep-slider__arrow' => 'background: {{VALUE}}' ],
        ] );

        $this->add_control( 'arrow_color', [
            'label'     => esc_html__( 'Arrow Icon Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .cep-slider__arrow' => 'color: {{VALUE}}' ],
        ] );

        $this->add_control( 'arrow_hover_bg', [
            'label'     => esc_html__( 'Arrow Hover Background', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'var(--cep-primary,#6c63ff)',
            'selectors' => [ '{{WRAPPER}} .cep-slider__arrow:hover' => 'background: {{VALUE}}' ],
        ] );

        $this->end_controls_section();

        /* ── Style: Dots ─────────────────────────────────────── */
        $this->start_controls_section( 'style_dots', [
            'label'     => esc_html__( 'Dots', 'elementor-ultra-pro' ),
            'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
            'condition' => [ 'show_dots' => 'yes' ],
        ] );

        $this->add_control( 'dot_color', [
            'label'     => esc_html__( 'Inactive Dot', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'rgba(255,255,255,0.45)',
            'selectors' => [ '{{WRAPPER}} .cep-slider__dot' => 'background: {{VALUE}}; border-color: {{VALUE}}' ],
        ] );

        $this->add_control( 'dot_active_color', [
            'label'     => esc_html__( 'Active Dot', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .cep-slider__dot.active' => 'background: {{VALUE}}; border-color: {{VALUE}}' ],
        ] );

        $this->end_controls_section();
    }

    /* ═══════════════════════════════════════════════════════════
       RENDER
    ═══════════════════════════════════════════════════════════ */
    protected function render() {
        $s      = $this->get_settings_for_display();
        $slides = $s['slides'] ?? [];
        if ( empty( $slides ) ) return;

        $uid            = 'cep-slider-' . $this->get_id();
        $effect         = $s['effect'] ?? 'slide';
        $autoplay       = $s['autoplay'] === 'yes' ? '1' : '0';
        $autoplay_speed = intval( $s['autoplay_speed'] ?? 5000 );
        $trans_speed    = intval( $s['transition_speed'] ?? 600 );
        $pause_hover    = $s['pause_on_hover'] === 'yes' ? '1' : '0';
        $loop           = $s['loop'] === 'yes' ? '1' : '0';
        $keyboard       = $s['keyboard_nav'] === 'yes' ? '1' : '0';
        $touch          = $s['touch_swipe'] === 'yes' ? '1' : '0';
        $show_arrows    = $s['show_arrows'] === 'yes';
        $show_dots      = $s['show_dots'] === 'yes';
        $dots_style     = $s['dots_style'] ?? 'dot';
        $dots_pos       = $s['dots_position'] ?? 'inside-bottom';
        $arrows_pos     = $s['arrows_position'] ?? 'middle';
        $show_thumbs    = $s['show_thumbs'] === 'yes';

        // Build overlay CSS
        $overlay_css = '';
        $otype = $s['overlay_type'] ?? 'gradient';
        if ( $otype === 'gradient' ) {
            $c1    = $s['overlay_grad_start'] ?: 'rgba(26,26,46,0.80)';
            $c2    = $s['overlay_grad_end']   ?: 'rgba(108,99,255,0.40)';
            $angle = intval( $s['overlay_angle'] ?? 135 );
            $overlay_css = "background:linear-gradient({$angle}deg,{$c1},{$c2});";
        } elseif ( $otype === 'none' ) {
            $overlay_css = 'display:none;';
        }

        $prev_icon = $s['arrow_prev_icon']['value'] ?? 'fas fa-chevron-left';
        $next_icon = $s['arrow_next_icon']['value'] ?? 'fas fa-chevron-right';

        $dots_outside = strpos( $dots_pos, 'outside' ) !== false;
        ?>
        <div class="cep-slider-wrapper cep-slider-arrows-<?php echo esc_attr( $arrows_pos ); ?>"
             id="<?php echo esc_attr( $uid ); ?>">

            <div class="cep-slider__wrap"
                 data-effect="<?php echo esc_attr( $effect ); ?>"
                 data-autoplay="<?php echo esc_attr( $autoplay ); ?>"
                 data-autoplay-speed="<?php echo esc_attr( $autoplay_speed ); ?>"
                 data-transition-speed="<?php echo esc_attr( $trans_speed ); ?>"
                 data-pause-hover="<?php echo esc_attr( $pause_hover ); ?>"
                 data-loop="<?php echo esc_attr( $loop ); ?>"
                 data-keyboard="<?php echo esc_attr( $keyboard ); ?>"
                 data-touch="<?php echo esc_attr( $touch ); ?>"
                 role="region"
                 aria-label="<?php esc_attr_e( 'Image Slider', 'elementor-ultra-pro' ); ?>"
                 aria-roledescription="carousel">

                <!-- Slides track -->
                <div class="cep-slider__track">
                <?php foreach ( $slides as $index => $slide ) :
                    $bg_type    = $slide['slide_bg_type'] ?? 'color';
                    $bg_color   = $slide['slide_bg_color'] ?? '#1a1a2e';
                    $bg_img     = $slide['slide_bg_image']['url'] ?? '';
                    $bg_video   = $slide['slide_bg_video'] ?? '';
                    $h_align    = $slide['slide_content_align'] ?? 'center';
                    $v_align    = $slide['slide_vertical_align'] ?? 'center';

                    // Build inline bg style
                    $slide_style = "justify-content:{$v_align};";
                    if ( $bg_type === 'image' && $bg_img ) {
                        $slide_style .= "background-image:url(" . esc_url( $bg_img ) . ");";
                    } elseif ( $bg_type === 'color' ) {
                        $slide_style .= "background-color:{$bg_color};";
                    }

                    $is_active = $index === 0 ? ' active' : '';
                    $item_class = 'elementor-repeater-item-' . $slide['_id'];
                    ?>
                    <div class="cep-slider__slide <?php echo esc_attr( $item_class . $is_active ); ?>"
                         style="<?php echo esc_attr( $slide_style ); ?>"
                         role="group"
                         aria-roledescription="slide"
                         aria-label="<?php echo esc_attr( sprintf( __( 'Slide %1$d of %2$d', 'elementor-ultra-pro' ), $index + 1, count( $slides ) ) ); ?>"
                         aria-hidden="<?php echo $index === 0 ? 'false' : 'true'; ?>">

                        <?php /* Video background */ if ( $bg_type === 'video' && $bg_video ) : ?>
                            <video class="cep-slider__slide-video" autoplay muted loop playsinline>
                                <source src="<?php echo esc_url( $bg_video ); ?>" type="video/mp4" />
                            </video>
                        <?php endif; ?>

                        <!-- Overlay -->
                        <div class="cep-slider__overlay" style="<?php echo esc_attr( $overlay_css ); ?>"></div>

                        <!-- Dots inside top -->
                        <?php if ( $show_dots && $dots_pos === 'inside-top' && $index === 0 ) : ?>
                            <div class="cep-slider__dots cep-slider__dots--inside-top" data-style="<?php echo esc_attr( $dots_style ); ?>"></div>
                        <?php endif; ?>

                        <!-- Content -->
                        <div class="cep-slider__content" style="text-align:<?php echo esc_attr( $h_align ); ?>;">

                            <?php if ( ! empty( $slide['slide_pre_heading'] ) ) : ?>
                                <span class="cep-slider__pre"><?php echo esc_html( $slide['slide_pre_heading'] ); ?></span>
                            <?php endif; ?>

                            <?php if ( ! empty( $slide['slide_heading'] ) ) : ?>
                                <h2 class="cep-slider__heading"><?php echo esc_html( $slide['slide_heading'] ); ?></h2>
                            <?php endif; ?>

                            <?php if ( ! empty( $slide['slide_sub_heading'] ) ) : ?>
                                <h3 class="cep-slider__sub"><?php echo esc_html( $slide['slide_sub_heading'] ); ?></h3>
                            <?php endif; ?>

                            <?php if ( ! empty( $slide['slide_description'] ) ) : ?>
                                <p class="cep-slider__desc"><?php echo esc_html( $slide['slide_description'] ); ?></p>
                            <?php endif; ?>

                            <?php if ( ! empty( $slide['btn_primary_text'] ) || ! empty( $slide['btn_secondary_text'] ) ) : ?>
                                <div class="cep-slider__btns">
                                    <?php if ( ! empty( $slide['btn_primary_text'] ) ) :
                                        $p_href   = esc_url( $slide['btn_primary_url']['url'] ?? '#' );
                                        $p_target = ! empty( $slide['btn_primary_url']['is_external'] ) ? '_blank' : '_self';
                                        ?>
                                        <a href="<?php echo $p_href; ?>" target="<?php echo esc_attr( $p_target ); ?>"
                                           class="cep-slider__btn cep-slider__btn--primary">
                                            <?php echo esc_html( $slide['btn_primary_text'] ); ?>
                                        </a>
                                    <?php endif; ?>

                                    <?php if ( ! empty( $slide['btn_secondary_text'] ) ) :
                                        $s_href   = esc_url( $slide['btn_secondary_url']['url'] ?? '#' );
                                        $s_target = ! empty( $slide['btn_secondary_url']['is_external'] ) ? '_blank' : '_self';
                                        ?>
                                        <a href="<?php echo $s_href; ?>" target="<?php echo esc_attr( $s_target ); ?>"
                                           class="cep-slider__btn cep-slider__btn--secondary">
                                            <?php echo esc_html( $slide['btn_secondary_text'] ); ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                        </div><!-- .cep-slider__content -->

                        <!-- Dots inside bottom -->
                        <?php if ( $show_dots && $dots_pos === 'inside-bottom' && $index === 0 ) : ?>
                            <div class="cep-slider__dots cep-slider__dots--inside-bottom" data-style="<?php echo esc_attr( $dots_style ); ?>"></div>
                        <?php endif; ?>

                    </div><!-- .cep-slider__slide -->
                <?php endforeach; ?>
                </div><!-- .cep-slider__track -->

                <?php /* Arrows – inside position */ if ( $show_arrows && $arrows_pos === 'inside' ) : ?>
                    <button class="cep-slider__arrow cep-slider__arrow--prev" aria-label="<?php esc_attr_e( 'Previous slide', 'elementor-ultra-pro' ); ?>">
                        <i class="<?php echo esc_attr( $prev_icon ); ?>" aria-hidden="true"></i>
                    </button>
                    <button class="cep-slider__arrow cep-slider__arrow--next" aria-label="<?php esc_attr_e( 'Next slide', 'elementor-ultra-pro' ); ?>">
                        <i class="<?php echo esc_attr( $next_icon ); ?>" aria-hidden="true"></i>
                    </button>
                <?php endif; ?>

            </div><!-- .cep-slider__wrap -->

            <?php /* Arrows – middle (outside) */ if ( $show_arrows && $arrows_pos === 'middle' ) : ?>
                <button class="cep-slider__arrow cep-slider__arrow--prev cep-slider__arrow--outside" aria-label="<?php esc_attr_e( 'Previous slide', 'elementor-ultra-pro' ); ?>">
                    <i class="<?php echo esc_attr( $prev_icon ); ?>" aria-hidden="true"></i>
                </button>
                <button class="cep-slider__arrow cep-slider__arrow--next cep-slider__arrow--outside" aria-label="<?php esc_attr_e( 'Next slide', 'elementor-ultra-pro' ); ?>">
                    <i class="<?php echo esc_attr( $next_icon ); ?>" aria-hidden="true"></i>
                </button>
            <?php endif; ?>

            <?php /* Dots – outside bottom */ if ( $show_dots && $dots_outside ) : ?>
                <div class="cep-slider__dots cep-slider__dots--outside" data-style="<?php echo esc_attr( $dots_style ); ?>"></div>
            <?php endif; ?>

            <?php /* Arrows – bottom bar */ if ( $show_arrows && $arrows_pos === 'bottom' ) : ?>
                <div class="cep-slider__bottom-bar">
                    <button class="cep-slider__arrow cep-slider__arrow--prev" aria-label="<?php esc_attr_e( 'Previous slide', 'elementor-ultra-pro' ); ?>">
                        <i class="<?php echo esc_attr( $prev_icon ); ?>" aria-hidden="true"></i>
                    </button>
                    <span class="cep-slider__counter" aria-live="polite">1 / <?php echo count( $slides ); ?></span>
                    <button class="cep-slider__arrow cep-slider__arrow--next" aria-label="<?php esc_attr_e( 'Next slide', 'elementor-ultra-pro' ); ?>">
                        <i class="<?php echo esc_attr( $next_icon ); ?>" aria-hidden="true"></i>
                    </button>
                </div>
            <?php endif; ?>

            <?php /* Thumbnail strip */ if ( $show_thumbs ) : ?>
                <div class="cep-slider__thumbs">
                    <?php foreach ( $slides as $ti => $tslide ) :
                        $timg  = $tslide['slide_bg_image']['url'] ?? '';
                        $tcol  = $tslide['slide_bg_color'] ?? '#1a1a2e';
                        $tstyle = $timg ? "background-image:url(" . esc_url( $timg ) . ")" : "background-color:{$tcol}";
                        ?>
                        <div class="cep-slider__thumb-item <?php echo $ti === 0 ? 'active' : ''; ?>"
                             data-slide="<?php echo $ti; ?>"
                             style="<?php echo esc_attr( $tstyle ); ?>">
                            <span class="cep-slider__thumb-title"><?php echo esc_html( $tslide['slide_heading'] ?? '' ); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div><!-- .cep-slider-wrapper -->
        <?php
    }
}
