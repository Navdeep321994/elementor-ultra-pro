<?php
/**
 * CEP Hero Banner Widget – Enhanced v2.1
 *
 * New features (all existing controls preserved):
 *  - Multiple headings via Repeater (tag, style type, color, size, weight per heading)
 *  - Unlimited buttons via Repeater (text, link, style, icon, size, radius, custom colors)
 *  - Foreground / hero image (right, left, below content, or floating absolute)
 *  - Video background (self-hosted MP4)
 *  - Scroll-down indicator with mouse animation + label + smooth scroll
 *  - Pre-title badge with optional icon
 *  - Overlay: none / solid / gradient (colors + angle)
 *  - Background position, size, parallax/fixed attachment
 *  - Content max-width slider
 *  - Responsive padding (top/right/bottom/left)
 *  - Vertical & horizontal alignment controls
 *  - Full typography groups for title & subtitle
 *  - Highlight heading gradient (customisable colors)
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_hero extends \Elementor\Widget_Base {

    public function get_name()       { return 'cep_hero'; }
    public function get_title()      { return esc_html__( 'Hero Banner', 'elementor-ultra-pro' ); }
    public function get_icon()       { return 'eicon-banner'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    public function get_keywords()   { return [ 'hero', 'banner', 'cep', 'header', 'fullscreen' ]; }

    /* ═══════════════════════════════════════════════════════════
       CONTROLS
    ═══════════════════════════════════════════════════════════ */
    protected function register_controls() {

        /* ────────────────────────────────────────────────────────
           CONTENT TAB
        ──────────────────────────────────────────────────────── */

        /* ── Section: Badge / Pre-Title ─────────────────────── */
        $this->start_controls_section( 'sec_badge', [
            'label' => esc_html__( '🏷️ Badge / Pre-Title', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'show_badge', [
            'label'        => esc_html__( 'Show Badge', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'pre_title', [
            'label'     => esc_html__( 'Badge Text', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'default'   => esc_html__( 'Welcome to', 'elementor-ultra-pro' ),
            'dynamic'   => [ 'active' => true ],
            'condition' => [ 'show_badge' => 'yes' ],
        ] );

        $this->add_control( 'pre_title_icon', [
            'label'     => esc_html__( 'Badge Icon', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::ICONS,
            'default'   => [],
            'condition' => [ 'show_badge' => 'yes' ],
        ] );

        $this->end_controls_section();

        /* ── Section: Headings (Repeater) ───────────────────── */
        $this->start_controls_section( 'sec_headings', [
            'label' => esc_html__( '✏️ Headings', 'elementor-ultra-pro' ),
        ] );

        $heading_repeater = new \Elementor\Repeater();

        $heading_repeater->add_control( 'heading_text', [
            'label'       => esc_html__( 'Heading Text', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'default'     => esc_html__( 'Your Heading', 'elementor-ultra-pro' ),
            'label_block' => true,
            'dynamic'     => [ 'active' => true ],
        ] );

        $heading_repeater->add_control( 'heading_tag', [
            'label'   => esc_html__( 'HTML Tag', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'h1',
            'options' => [
                'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3',
                'h4' => 'H4', 'p'  => 'P',  'span' => 'Span',
            ],
        ] );

        $heading_repeater->add_control( 'heading_type', [
            'label'   => esc_html__( 'Style Type', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'main',
            'options' => [
                'main'      => esc_html__( 'Main (white)', 'elementor-ultra-pro' ),
                'highlight' => esc_html__( 'Highlight (gradient)', 'elementor-ultra-pro' ),
                'sub'       => esc_html__( 'Sub-heading (muted)', 'elementor-ultra-pro' ),
                'custom'    => esc_html__( 'Custom Color', 'elementor-ultra-pro' ),
            ],
        ] );

        $heading_repeater->add_control( 'heading_color', [
            'label'     => esc_html__( 'Custom Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'condition' => [ 'heading_type' => 'custom' ],
        ] );

        $heading_repeater->add_responsive_control( 'heading_font_size', [
            'label'      => esc_html__( 'Font Size', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px', 'em', 'vw' ],
            'range'      => [ 'px' => [ 'min' => 10, 'max' => 140 ] ],
            'default'    => [ 'size' => 0, 'unit' => 'px' ],
        ] );

        $heading_repeater->add_control( 'heading_weight', [
            'label'   => esc_html__( 'Font Weight', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => '800',
            'options' => [
                '400' => 'Normal (400)', '600' => 'Semi-Bold (600)',
                '700' => 'Bold (700)',   '800' => 'Extra-Bold (800)',
                '900' => 'Black (900)',
            ],
        ] );

        $heading_repeater->add_responsive_control( 'heading_line_height', [
            'label'   => esc_html__( 'Line Height', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::NUMBER, 'dynamic' => [ 'active' => true ], 
            'default' => 1.15,
            'min'     => 0.8,
            'max'     => 3,
            'step'    => 0.05,
        ] );

        $heading_repeater->add_responsive_control( 'heading_margin_bottom', [
            'label'   => esc_html__( 'Margin Bottom (px)', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::NUMBER, 'dynamic' => [ 'active' => true ], 
            'default' => 12,
            'min'     => 0,
            'max'     => 100,
        ] );

        $this->add_control( 'headings', [
            'label'       => esc_html__( 'Headings', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $heading_repeater->get_controls(),
            'default'     => [
                [
                    'heading_text'   => esc_html__( 'Build Something', 'elementor-ultra-pro' ),
                    'heading_tag'    => 'h1',
                    'heading_type'   => 'main',
                    'heading_weight' => '800',
                ],
                [
                    'heading_text'   => esc_html__( 'Amazing', 'elementor-ultra-pro' ),
                    'heading_tag'    => 'h1',
                    'heading_type'   => 'highlight',
                    'heading_weight' => '800',
                ],
            ],
            'title_field' => '{{{ heading_text }}}',
        ] );

        $this->end_controls_section();

        /* ── Section: Subtitle ──────────────────────────────── */
        $this->start_controls_section( 'sec_subtitle', [
            'label' => esc_html__( '📝 Subtitle / Description', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'show_subtitle', [
            'label'        => esc_html__( 'Show Subtitle', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'subtitle', [
            'label'     => esc_html__( 'Subtitle', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::TEXTAREA, 'dynamic' => [ 'active' => true ],
            'default'   => esc_html__( 'Build something incredible with Elementor Ultra Pro widgets.', 'elementor-ultra-pro' ),
            'dynamic'   => [ 'active' => true ],
            'condition' => [ 'show_subtitle' => 'yes' ],
        ] );

        $this->end_controls_section();

        /* ── Section: Buttons (Repeater) ────────────────────── */
        $this->start_controls_section( 'sec_buttons', [
            'label' => esc_html__( '🔘 Buttons', 'elementor-ultra-pro' ),
        ] );

        $btn_repeater = new \Elementor\Repeater();

        $btn_repeater->add_control( 'btn_text', [
            'label'   => esc_html__( 'Button Text', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'default' => esc_html__( 'Get Started', 'elementor-ultra-pro' ),
        ] );

        $btn_repeater->add_control( 'btn_link', [
            'label'   => esc_html__( 'Link', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::URL, 'dynamic' => [ 'active' => true ], 
            'default' => [ 'url' => '#' ],
            'dynamic' => [ 'active' => true ],
        ] );

        $btn_repeater->add_control( 'btn_style', [
            'label'   => esc_html__( 'Style', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'primary',
            'options' => [
                'primary'  => esc_html__( 'Primary (Solid)', 'elementor-ultra-pro' ),
                'outline'  => esc_html__( 'Outline', 'elementor-ultra-pro' ),
                'ghost'    => esc_html__( 'Ghost / Text', 'elementor-ultra-pro' ),
                'gradient' => esc_html__( 'Gradient', 'elementor-ultra-pro' ),
                'dark'     => esc_html__( 'Dark', 'elementor-ultra-pro' ),
                'light'    => esc_html__( 'Light', 'elementor-ultra-pro' ),
            ],
        ] );

        $btn_repeater->add_control( 'btn_size', [
            'label'   => esc_html__( 'Size', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'md',
            'options' => [
                'sm' => 'Small',
                'md' => 'Medium',
                'lg' => 'Large',
                'xl' => 'Extra Large',
            ],
        ] );

        $btn_repeater->add_responsive_control( 'btn_border_radius', [
            'label'   => esc_html__( 'Border Radius (px)', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::NUMBER, 'dynamic' => [ 'active' => true ], 
            'default' => 8,
            'min'     => 0,
            'max'     => 60,
        ] );

        $btn_repeater->add_control( 'btn_icon', [
            'label' => esc_html__( 'Icon', 'elementor-ultra-pro' ),
            'type'  => \Elementor\Controls_Manager::ICONS,
        ] );

        $btn_repeater->add_control( 'btn_icon_position', [
            'label'   => esc_html__( 'Icon Position', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'before',
            'options' => [
                'before' => esc_html__( 'Before Text', 'elementor-ultra-pro' ),
                'after'  => esc_html__( 'After Text', 'elementor-ultra-pro' ),
            ],
        ] );

        $btn_repeater->add_control( 'btn_custom_bg', [
            'label' => esc_html__( 'Custom BG Color', 'elementor-ultra-pro' ),
            'type'  => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
        ] );

        $btn_repeater->add_control( 'btn_custom_color', [
            'label' => esc_html__( 'Custom Text Color', 'elementor-ultra-pro' ),
            'type'  => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
        ] );

        $btn_repeater->add_control( 'btn_new_tab', [
            'label'        => esc_html__( 'Open in New Tab', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
        ] );

        $btn_repeater->add_control( 'btn_nofollow', [
            'label'        => esc_html__( 'Add Nofollow', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
        ] );

        $this->add_control( 'buttons', [
            'label'       => esc_html__( 'Buttons', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $btn_repeater->get_controls(),
            'default'     => [
                [ 'btn_text' => esc_html__( 'Get Started', 'elementor-ultra-pro' ), 'btn_style' => 'primary',  'btn_size' => 'lg' ],
                [ 'btn_text' => esc_html__( 'Learn More',  'elementor-ultra-pro' ), 'btn_style' => 'outline',  'btn_size' => 'lg' ],
            ],
            'title_field' => '{{{ btn_text }}}',
        ] );

        $this->add_responsive_control( 'buttons_gap', [
            'label'      => esc_html__( 'Buttons Gap (px)', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'range'      => [ 'px' => [ 'min' => 4, 'max' => 60 ] ],
            'default'    => [ 'size' => 14 ],
            'selectors'  => [ '{{WRAPPER}} .cep-hero__btns' => 'gap: {{SIZE}}px' ],
        ] );

        $this->end_controls_section();

        /* ── Section: Foreground Image ──────────────────────── */
        $this->start_controls_section( 'sec_fg_image', [
            'label' => esc_html__( '🖼️ Foreground Image', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'fg_image', [
            'label' => esc_html__( 'Hero Image', 'elementor-ultra-pro' ),
            'type'  => \Elementor\Controls_Manager::MEDIA, 'dynamic' => [ 'active' => true ], 
        ] );

        $this->add_control( 'fg_image_position', [
            'label'   => esc_html__( 'Image Position', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'right',
            'options' => [
                'right' => esc_html__( 'Right of Content (Split)', 'elementor-ultra-pro' ),
                'left'  => esc_html__( 'Left of Content (Split)', 'elementor-ultra-pro' ),
                'below' => esc_html__( 'Below Content (Centered)', 'elementor-ultra-pro' ),
                'float' => esc_html__( 'Floating (Bottom-right)', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_responsive_control( 'fg_image_max_width', [
            'label'      => esc_html__( 'Max Width', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px', '%' ],
            'range'      => [ 'px' => [ 'min' => 60, 'max' => 800 ], '%' => [ 'min' => 10, 'max' => 100 ] ],
            'default'    => [ 'size' => 460, 'unit' => 'px' ],
            'selectors'  => [ '{{WRAPPER}} .cep-hero__fg-img img' => 'max-width: {{SIZE}}{{UNIT}}; width:100%;' ],
        ] );

        $this->add_control( 'fg_image_shadow', [
            'label'        => esc_html__( 'Drop Shadow', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'fg_image_rounded', [
            'label'        => esc_html__( 'Rounded Corners', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'fg_image_float_anim', [
            'label'        => esc_html__( 'Floating Animation', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => '',
        ] );

        $this->end_controls_section();

        /* ── Section: Background ────────────────────────────── */
        $this->start_controls_section( 'sec_background', [
            'label' => esc_html__( '🌄 Background', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'background_image', [
            'label' => esc_html__( 'Background Image', 'elementor-ultra-pro' ),
            'type'  => \Elementor\Controls_Manager::MEDIA, 'dynamic' => [ 'active' => true ], 
        ] );

        $this->add_control( 'bg_position', [
            'label'     => esc_html__( 'BG Position', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SELECT,
            'default'   => 'center center',
            'options'   => [
                'center center' => 'Center Center',
                'center top'    => 'Center Top',
                'center bottom' => 'Center Bottom',
                'left top'      => 'Left Top',
                'right top'     => 'Right Top',
                'left center'   => 'Left Center',
                'right center'  => 'Right Center',
            ],
            'selectors' => [ '{{WRAPPER}} .cep-hero' => 'background-position: {{VALUE}}' ],
        ] );

        $this->add_control( 'bg_size', [
            'label'     => esc_html__( 'BG Size', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SELECT,
            'default'   => 'cover',
            'options'   => [
                'cover'   => 'Cover',
                'contain' => 'Contain',
                'auto'    => 'Auto',
            ],
            'selectors' => [ '{{WRAPPER}} .cep-hero' => 'background-size: {{VALUE}}' ],
        ] );

        $this->add_control( 'bg_attachment', [
            'label'     => esc_html__( 'BG Attachment', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SELECT,
            'default'   => 'scroll',
            'options'   => [
                'scroll' => esc_html__( 'Scroll', 'elementor-ultra-pro' ),
                'fixed'  => esc_html__( 'Fixed (Parallax)', 'elementor-ultra-pro' ),
            ],
            'selectors' => [ '{{WRAPPER}} .cep-hero' => 'background-attachment: {{VALUE}}' ],
        ] );

        $this->add_control( 'video_bg_url', [
            'label'       => esc_html__( 'Video Background URL (MP4)', 'elementor-ultra-pro' ),
            'description' => esc_html__( 'Self-hosted video URL. Overrides background image.', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'placeholder' => 'https://example.com/video.mp4',
            'dynamic'     => [ 'active' => true ],
        ] );

        $this->end_controls_section();

        /* ── Section: Scroll Indicator ──────────────────────── */
        $this->start_controls_section( 'sec_scroll', [
            'label' => esc_html__( '⬇️ Scroll Indicator', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'show_scroll', [
            'label'        => esc_html__( 'Show Scroll Indicator', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'scroll_label', [
            'label'     => esc_html__( 'Label', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'default'   => esc_html__( 'Scroll Down', 'elementor-ultra-pro' ),
            'condition' => [ 'show_scroll' => 'yes' ],
        ] );

        $this->add_control( 'scroll_target', [
            'label'       => esc_html__( 'Scroll Target (#id or .class)', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'placeholder' => '#next-section',
            'condition'   => [ 'show_scroll' => 'yes' ],
        ] );

        $this->end_controls_section();

        /* ────────────────────────────────────────────────────────
           STYLE TAB
        ──────────────────────────────────────────────────────── */

        /* ── Style: Layout ──────────────────────────────────── */
        $this->start_controls_section( 'style_layout', [
            'label' => esc_html__( 'Layout', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'hero_bg_color', [
            'label'     => esc_html__( 'Background Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => '#1a1a2e',
            'selectors' => [ '{{WRAPPER}} .cep-hero' => 'background-color: {{VALUE}}' ],
        ] );

        $this->add_responsive_control( 'min_height', [
            'label'      => esc_html__( 'Min Height', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px', 'vh' ],
            'range'      => [ 'px' => [ 'min' => 200, 'max' => 1200 ], 'vh' => [ 'min' => 20, 'max' => 100 ] ],
            'default'    => [ 'size' => 85, 'unit' => 'vh' ],
            'selectors'  => [ '{{WRAPPER}} .cep-hero' => 'min-height: {{SIZE}}{{UNIT}}' ],
        ] );

        $this->add_responsive_control( 'content_max_width', [
            'label'      => esc_html__( 'Content Max Width', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px', '%' ],
            'range'      => [ 'px' => [ 'min' => 400, 'max' => 1400 ] ],
            'default'    => [ 'size' => 760, 'unit' => 'px' ],
            'selectors'  => [ '{{WRAPPER}} .cep-hero__content' => 'max-width: {{SIZE}}{{UNIT}}' ],
        ] );

        $this->add_control( 'content_align', [
            'label'   => esc_html__( 'Horizontal Alignment', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'left'   => [ 'title' => 'Left',   'icon' => 'eicon-text-align-left' ],
                'center' => [ 'title' => 'Center', 'icon' => 'eicon-text-align-center' ],
                'right'  => [ 'title' => 'Right',  'icon' => 'eicon-text-align-right' ],
            ],
            'default'   => 'center',
            'selectors' => [ '{{WRAPPER}} .cep-hero__content' => 'text-align: {{VALUE}}' ],
        ] );

        $this->add_control( 'vertical_align', [
            'label'   => esc_html__( 'Vertical Alignment', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'center',
            'options' => [
                'flex-start' => esc_html__( 'Top', 'elementor-ultra-pro' ),
                'center'     => esc_html__( 'Middle', 'elementor-ultra-pro' ),
                'flex-end'   => esc_html__( 'Bottom', 'elementor-ultra-pro' ),
            ],
            'selectors' => [ '{{WRAPPER}} .cep-hero' => 'align-items: {{VALUE}}' ],
        ] );

        $this->add_responsive_control( 'hero_padding', [
            'label'      => esc_html__( 'Padding', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', 'em', '%' ],
            'default'    => [ 'top' => '80', 'right' => '20', 'bottom' => '80', 'left' => '20', 'unit' => 'px', 'isLinked' => false ],
            'selectors'  => [ '{{WRAPPER}} .cep-hero' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}' ],
        ] );

        $this->end_controls_section();

        /* ── Style: Overlay ─────────────────────────────────── */
        $this->start_controls_section( 'style_overlay', [
            'label' => esc_html__( 'Overlay', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'overlay_type', [
            'label'   => esc_html__( 'Overlay Type', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'gradient',
            'options' => [
                'none'     => esc_html__( 'None', 'elementor-ultra-pro' ),
                'solid'    => esc_html__( 'Solid Color', 'elementor-ultra-pro' ),
                'gradient' => esc_html__( 'Gradient', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'overlay_color', [
            'label'     => esc_html__( 'Overlay Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'rgba(26,26,46,0.75)',
            'condition' => [ 'overlay_type' => 'solid' ],
            'selectors' => [ '{{WRAPPER}} .cep-hero__overlay' => 'background: {{VALUE}}' ],
        ] );

        $this->add_control( 'overlay_color1', [
            'label'     => esc_html__( 'Gradient Start', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'rgba(26,26,46,0.85)',
            'condition' => [ 'overlay_type' => 'gradient' ],
        ] );

        $this->add_control( 'overlay_color2', [
            'label'     => esc_html__( 'Gradient End', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'rgba(108,99,255,0.45)',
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

        /* ── Style: Badge ───────────────────────────────────── */
        $this->start_controls_section( 'style_badge', [
            'label'     => esc_html__( 'Badge', 'elementor-ultra-pro' ),
            'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
            'condition' => [ 'show_badge' => 'yes' ],
        ] );

        $this->add_control( 'badge_bg', [
            'label'     => esc_html__( 'Badge Background', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'rgba(108,99,255,0.3)',
            'selectors' => [ '{{WRAPPER}} .cep-hero__pre' => 'background: {{VALUE}}' ],
        ] );

        $this->add_control( 'badge_color', [
            'label'     => esc_html__( 'Badge Text Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => '#c7c5ff',
            'selectors' => [ '{{WRAPPER}} .cep-hero__pre' => 'color: {{VALUE}}' ],
        ] );

        $this->add_control( 'badge_border_color', [
            'label'     => esc_html__( 'Badge Border Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'rgba(108,99,255,0.5)',
            'selectors' => [ '{{WRAPPER}} .cep-hero__pre' => 'border-color: {{VALUE}}' ],
        ] );

        $this->end_controls_section();

        /* ── Style: Typography ──────────────────────────────── */
        $this->start_controls_section( 'style_typography', [
            'label' => esc_html__( 'Typography', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'title_color', [
            'label'     => esc_html__( 'Main Title Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .cep-hero__heading--main' => 'color: {{VALUE}}' ],
        ] );

        $this->add_control( 'sub_color', [
            'label'     => esc_html__( 'Sub-heading Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'rgba(255,255,255,0.6)',
            'selectors' => [ '{{WRAPPER}} .cep-hero__heading--sub' => 'color: {{VALUE}}' ],
        ] );

        $this->add_control( 'highlight_color1', [
            'label'   => esc_html__( 'Highlight Gradient – Start', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default' => '#c7c5ff',
        ] );

        $this->add_control( 'highlight_color2', [
            'label'   => esc_html__( 'Highlight Gradient – End', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default' => '#6c63ff',
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'title_typo',
            'label'    => esc_html__( 'Title Typography', 'elementor-ultra-pro' ),
            'selector' => '{{WRAPPER}} .cep-hero__heading',
        ] );

        $this->add_control( 'subtitle_color', [
            'label'     => esc_html__( 'Subtitle Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'rgba(255,255,255,0.8)',
            'selectors' => [ '{{WRAPPER}} .cep-hero__subtitle' => 'color: {{VALUE}}' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'subtitle_typo',
            'label'    => esc_html__( 'Subtitle Typography', 'elementor-ultra-pro' ),
            'selector' => '{{WRAPPER}} .cep-hero__subtitle',
        ] );

        $this->end_controls_section();

        /* ── Style: Scroll Indicator ────────────────────────── */
        $this->start_controls_section( 'style_scroll', [
            'label'     => esc_html__( 'Scroll Indicator', 'elementor-ultra-pro' ),
            'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
            'condition' => [ 'show_scroll' => 'yes' ],
        ] );

        $this->add_control( 'scroll_color', [
            'label'     => esc_html__( 'Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'rgba(255,255,255,0.6)',
            'selectors' => [
                '{{WRAPPER}} .cep-hero__scroll'       => 'color: {{VALUE}}',
                '{{WRAPPER}} .cep-hero__scroll-mouse' => 'border-color: {{VALUE}}',
                '{{WRAPPER}} .cep-hero__scroll-dot'   => 'background: {{VALUE}}',
            ],
        ] );

        $this->end_controls_section();
    }

    /* ═══════════════════════════════════════════════════════════
       RENDER
    ═══════════════════════════════════════════════════════════ */
    protected function render() {
        $s = $this->get_settings_for_display();

        // ── Overlay CSS ──────────────────────────────────────────
        $overlay_style = '';
        if ( ( $s['overlay_type'] ?? 'gradient' ) === 'gradient' ) {
            $c1    = $s['overlay_color1'] ?: 'rgba(26,26,46,0.85)';
            $c2    = $s['overlay_color2'] ?: 'rgba(108,99,255,0.45)';
            $angle = intval( $s['overlay_angle'] ?? 135 );
            $overlay_style = "background:linear-gradient({$angle}deg,{$c1} 0%,{$c2} 100%);";
        } elseif ( ( $s['overlay_type'] ?? '' ) === 'none' ) {
            $overlay_style = 'display:none;';
        }

        // ── Highlight gradient ───────────────────────────────────
        $hc1 = $s['highlight_color1'] ?: '#c7c5ff';
        $hc2 = $s['highlight_color2'] ?: '#6c63ff';
        $highlight_style = "background:linear-gradient(90deg,{$hc1},{$hc2});-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;display:inline-block;";

        // ── Background image ─────────────────────────────────────
        $bg_img_css = '';
        if ( ! empty( $s['background_image']['url'] ) ) {
            $bg_img_css = 'background-image:url(' . esc_url( $s['background_image']['url'] ) . ');';
        }

        // ── Foreground image flags ───────────────────────────────
        $has_fg  = ! empty( $s['fg_image']['url'] );
        $fg_pos  = $has_fg ? ( $s['fg_image_position'] ?? 'right' ) : '';
        $is_split = $has_fg && in_array( $fg_pos, [ 'right', 'left' ], true );

        $layout_class = $is_split ? ' cep-hero--split cep-hero--fg-' . esc_attr( $fg_pos ) : '';

        $img_classes  = '';
        if ( $has_fg ) {
            if ( ! empty( $s['fg_image_shadow'] ) )     $img_classes .= ' cep-img-shadow';
            if ( ! empty( $s['fg_image_rounded'] ) )    $img_classes .= ' cep-img-rounded';
            if ( ! empty( $s['fg_image_float_anim'] ) ) $img_classes .= ' cep-float';
        }
        ?>

        <div class="cep-hero<?php echo esc_attr( $layout_class ); ?>"
             style="<?php echo esc_attr( $bg_img_css ); ?>">

            <?php if ( ! empty( $s['video_bg_url'] ) ) : ?>
                <video class="cep-hero__video-bg" autoplay muted loop playsinline>
                    <source src="<?php echo esc_url( $s['video_bg_url'] ); ?>" type="video/mp4">
                </video>
            <?php endif; ?>

            <div class="cep-hero__overlay" style="<?php echo esc_attr( $overlay_style ); ?>"></div>

            <?php if ( $is_split ) : ?><div class="cep-hero__split-wrap"><?php endif; ?>

                <div class="cep-hero__content">

                    <?php /* Badge */ ?>
                    <?php if ( ! empty( $s['show_badge'] ) && ! empty( $s['pre_title'] ) ) : ?>
                        <span class="cep-hero__pre">
                            <?php if ( ! empty( $s['pre_title_icon']['value'] ) ) : ?>
                                <i class="<?php echo esc_attr( $s['pre_title_icon']['value'] ); ?>"></i>
                            <?php endif; ?>
                            <?php echo esc_html( $s['pre_title'] ); ?>
                        </span>
                    <?php endif; ?>

                    <?php /* Headings repeater */ ?>
                    <?php if ( ! empty( $s['headings'] ) ) : ?>
                        <div class="cep-hero__headings">
                        <?php foreach ( $s['headings'] as $h ) :
                            $allowed_tags = [ 'h1','h2','h3','h4','p','span' ];
                            $tag    = in_array( $h['heading_tag'] ?? 'h1', $allowed_tags, true ) ? $h['heading_tag'] : 'h1';
                            $type   = $h['heading_type'] ?? 'main';
                            $hclass = 'cep-hero__heading cep-hero__heading--' . esc_attr( $type );

                            $hstyle = '';
                            if ( ! empty( $h['heading_font_size']['size'] ) ) {
                                $hstyle .= 'font-size:' . floatval( $h['heading_font_size']['size'] ) . ( $h['heading_font_size']['unit'] ?? 'px' ) . ';';
                            }
                            if ( ! empty( $h['heading_weight'] ) ) {
                                $hstyle .= 'font-weight:' . intval( $h['heading_weight'] ) . ';';
                            }
                            if ( isset( $h['heading_line_height'] ) && $h['heading_line_height'] > 0 ) {
                                $hstyle .= 'line-height:' . floatval( $h['heading_line_height'] ) . ';';
                            }
                            if ( isset( $h['heading_margin_bottom'] ) ) {
                                $hstyle .= 'margin-bottom:' . intval( $h['heading_margin_bottom'] ) . 'px;';
                            }
                            if ( $type === 'highlight' ) {
                                $hstyle .= $highlight_style;
                            } elseif ( $type === 'custom' && ! empty( $h['heading_color'] ) ) {
                                $hstyle .= 'color:' . esc_attr( $h['heading_color'] ) . ';';
                            }
                            ?>
                            <<?php echo $tag; ?>
                                class="<?php echo esc_attr( $hclass ); ?>"
                                style="<?php echo esc_attr( $hstyle ); ?>">
                                <?php echo esc_html( $h['heading_text'] ); ?>
                            </<?php echo $tag; ?>>
                        <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php /* Subtitle */ ?>
                    <?php if ( ! empty( $s['show_subtitle'] ) && ! empty( $s['subtitle'] ) ) : ?>
                        <p class="cep-hero__subtitle"><?php echo esc_html( $s['subtitle'] ); ?></p>
                    <?php endif; ?>

                    <?php /* Buttons repeater */ ?>
                    <?php if ( ! empty( $s['buttons'] ) ) : ?>
                        <div class="cep-hero__btns">
                        <?php foreach ( $s['buttons'] as $btn ) :
                            $bstyle   = $btn['btn_style'] ?? 'primary';
                            $bsize    = $btn['btn_size']  ?? 'md';
                            $bclass   = 'cep-btn cep-btn--' . esc_attr( $bstyle ) . ' cep-btn--' . esc_attr( $bsize );
                            $bhref    = ! empty( $btn['btn_link']['url'] ) ? esc_url( $btn['btn_link']['url'] ) : '#';
                            $btarget  = ( $btn['btn_new_tab'] ?? '' ) === 'yes' ? '_blank' : '_self';
                            $brel     = ( ( $btn['btn_new_tab'] ?? '' ) === 'yes' ? 'noopener noreferrer ' : '' ) . ( ( $btn['btn_nofollow'] ?? '' ) === 'yes' ? 'nofollow' : '' );
                            $bradius  = intval( $btn['btn_border_radius'] ?? 8 );

                            $binline  = 'border-radius:' . $bradius . 'px;';
                            if ( ! empty( $btn['btn_custom_bg'] ) ) {
                                $binline .= 'background:' . esc_attr( $btn['btn_custom_bg'] ) . ';border-color:' . esc_attr( $btn['btn_custom_bg'] ) . ';';
                            }
                            if ( ! empty( $btn['btn_custom_color'] ) ) {
                                $binline .= 'color:' . esc_attr( $btn['btn_custom_color'] ) . ';';
                            }

                            $icon_val   = $btn['btn_icon']['value'] ?? '';
                            $icon_pos   = $btn['btn_icon_position'] ?? 'before';
                            $icon_html  = $icon_val ? '<i class="' . esc_attr( $icon_val ) . '"></i>' : '';
                            ?>
                            <a href="<?php echo $bhref; ?>"
                               class="<?php echo esc_attr( $bclass ); ?>"
                               style="<?php echo esc_attr( $binline ); ?>"
                               target="<?php echo esc_attr( $btarget ); ?>"
                               rel="<?php echo esc_attr( trim( $brel ) ); ?>">
                                <?php if ( $icon_pos === 'before' ) echo $icon_html; ?>
                                <?php if ( $icon_val && $icon_pos === 'before' ) echo ' '; ?>
                                <?php echo esc_html( $btn['btn_text'] ?? '' ); ?>
                                <?php if ( $icon_val && $icon_pos === 'after' ) echo ' '; ?>
                                <?php if ( $icon_pos === 'after' ) echo $icon_html; ?>
                            </a>
                        <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php /* Foreground image – below */ ?>
                    <?php if ( $has_fg && $fg_pos === 'below' ) : ?>
                        <div class="cep-hero__fg-img cep-hero__fg-img--below">
                            <img src="<?php echo esc_url( $s['fg_image']['url'] ); ?>"
                                 alt="<?php echo esc_attr( get_post_meta( attachment_url_to_postid( $s['fg_image']['url'] ), '_wp_attachment_image_alt', true ) ); ?>"
                                 class="<?php echo esc_attr( trim( $img_classes ) ); ?>" />
                        </div>
                    <?php endif; ?>

                </div><!-- .cep-hero__content -->

                <?php /* Foreground image – split right/left */ ?>
                <?php if ( $is_split ) : ?>
                    <div class="cep-hero__fg-img cep-hero__fg-img--side">
                        <img src="<?php echo esc_url( $s['fg_image']['url'] ); ?>"
                             alt=""
                             class="<?php echo esc_attr( trim( $img_classes ) ); ?>" />
                    </div>
                <?php endif; ?>

            <?php if ( $is_split ) : ?></div><!-- .cep-hero__split-wrap --><?php endif; ?>

            <?php /* Floating image */ ?>
            <?php if ( $has_fg && $fg_pos === 'float' ) : ?>
                <div class="cep-hero__fg-img cep-hero__fg-img--float<?php echo esc_attr( $img_classes ); ?>">
                    <img src="<?php echo esc_url( $s['fg_image']['url'] ); ?>" alt="" />
                </div>
            <?php endif; ?>

            <?php /* Scroll indicator */ ?>
            <?php if ( ! empty( $s['show_scroll'] ) ) : ?>
                <div class="cep-hero__scroll"
                     data-target="<?php echo esc_attr( $s['scroll_target'] ?? '' ); ?>">
                    <span class="cep-hero__scroll-mouse">
                        <span class="cep-hero__scroll-dot"></span>
                    </span>
                    <?php if ( ! empty( $s['scroll_label'] ) ) : ?>
                        <span class="cep-hero__scroll-label">
                            <?php echo esc_html( $s['scroll_label'] ); ?>
                        </span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        </div><!-- .cep-hero -->
        <?php
    }
}
