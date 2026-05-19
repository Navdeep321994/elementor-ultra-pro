<?php
if (!defined('ABSPATH')) {
    exit;
}

class CEP_flip_card_grid extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'cep_flip_card_grid';
    }

    public function get_title()
    {
        return __('Flip Card Grid', 'elementor-ultra-pro');
    }

    public function get_icon()
    {
        return 'eicon-flip-box';
    }

    public function get_categories()
    {
        return ['elementor-ultra-pro'];
    }

    protected function _register_controls()
    {

        // ── Cards Repeater ─────────────────────────────────────────
        $this->start_controls_section('section_cards', [
            'label' => __('Cards', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $repeater = new \Elementor\Repeater();

        // ─ Front Side ─
        $repeater->add_control('front_heading', [
            'label' => __('── Front Side ──', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::HEADING,
        ]);

        $repeater->add_control('front_image', [
            'label' => __('Background Image', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::MEDIA,
            'default' => ['url' => \Elementor\Utils::get_placeholder_image_src()],
        ]);

        $repeater->add_control('front_icon', [
            'label' => __('Icon / Logo', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::MEDIA,
            'description' => __('Small icon shown bottom-left over the image.', 'elementor-ultra-pro'),
        ]);

        $repeater->add_control('front_title', [
            'label' => __('Title', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => __('Card Title', 'elementor-ultra-pro'),
        ]);

        // ─ Back Side ─
        $repeater->add_control('back_heading', [
            'label' => __('── Back Side ──', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::HEADING,
            'separator' => 'before',
        ]);

        $repeater->add_control('back_bg_color', [
            'label' => __('Back Background Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#1565c0',
        ]);

        $repeater->add_control('back_description', [
            'label' => __('Description', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => __('Short description of this card goes here.', 'elementor-ultra-pro'),
        ]);

        $repeater->add_control('back_features', [
            'label' => __('Feature Points (one per line)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => "Feature One\nFeature Two\nFeature Three",
            'description' => __('Each line becomes a bullet point.', 'elementor-ultra-pro'),
        ]);

        $repeater->add_control('back_btn_text', [
            'label' => __('Button Text', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => __('Get in Touch', 'elementor-ultra-pro'),
        ]);

        $repeater->add_control('back_btn_link', [
            'label' => __('Button Link', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::URL,
            'placeholder' => 'https://your-link.com',
        ]);

        $this->add_control('cards', [
            'label' => __('Cards', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                [
                    'front_title' => 'Social Media Fitness App Development',
                    'back_description' => 'We build powerful fitness apps that integrate with social media to keep users engaged and motivated every day.',
                    'back_features' => "Social Sharing Integration\nReal-time Activity Feed\nCustom Workout Plans\nLeaderboards & Challenges",
                    'back_btn_text' => 'Get in Touch',
                    'back_bg_color' => '#1565c0',
                ],
                [
                    'front_title' => 'Sleep Cycle App Development',
                    'back_description' => 'Our sleep tracking apps help users understand their sleep patterns and improve overall health.',
                    'back_features' => "Smart Alarm Integration\nSleep Stage Analysis\nHealth Data Sync\nPersonalized Insights",
                    'back_btn_text' => 'Get in Touch',
                    'back_bg_color' => '#1565c0',
                ],
                [
                    'front_title' => 'Activity Tracking App Development',
                    'back_description' => 'Apptunix specializes in Activity Tracking App Development, helping you build a fitness app that tracks daily activities easily.',
                    'back_features' => "Track Activities in Real time\nSimple, User-friendly Design\nWorks with Wearable Devices\nProvides Helpful Data & Insights",
                    'back_btn_text' => 'Get in Touch',
                    'back_bg_color' => '#1565c0',
                ],
            ],
            'title_field' => '{{{ front_title }}}',
        ]);

        $this->end_controls_section();

        // ── Layout ─────────────────────────────────────────────────
        $this->start_controls_section('section_layout', [
            'label' => __('Layout', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('columns', [
            'label' => __('Columns', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => ['2' => '2', '3' => '3', '4' => '4'],
            'default' => '3',
        ]);

        $this->add_responsive_control('card_height', [
            'label' => __('Card Height (px)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 380,
        ]);

        $this->add_responsive_control('card_gap', [
            'label' => __('Gap Between Cards (px)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 16,
        ]);

        $this->add_responsive_control('border_radius', [
            'label' => __('Border Radius (px)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 16,
        ]);

        // ── Flip Controls ──────────────────────────────────────────
        $this->add_control('flip_controls_heading', [
            'label' => __('── Flip Controls ──', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::HEADING,
            'separator' => 'before',
        ]);

        $this->add_control('flip_trigger', [
            'label' => __('Flip Trigger', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => [
                'hover' => 'Hover',
                'click' => 'Click',
            ],
            'default' => 'hover',
            'description' => __('Choose whether the card flips on hover or on click.', 'elementor-ultra-pro'),
        ]);

        $this->add_control('flip_direction', [
            'label' => __('Flip Direction', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => [
                'right' => 'Left → Right (Horizontal)',
                'left' => 'Right → Left (Horizontal)',
                'up' => 'Bottom → Top (Vertical)',
                'down' => 'Top → Bottom (Vertical)',
            ],
            'default' => 'right',
        ]);

        $this->add_responsive_control('flip_speed', [
            'label' => __('Flip Speed (ms)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => ['ms'],
            'range' => ['ms' => ['min' => 100, 'max' => 2000, 'step' => 50]],
            'default' => ['unit' => 'ms', 'size' => 700],
            'description' => __('Duration of the flip animation.', 'elementor-ultra-pro'),
        ]);

        $this->add_control('flip_easing', [
            'label' => __('Flip Easing', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => [
                'cubic-bezier(0.4,0.2,0.2,1)' => 'Smooth (Default)',
                'ease' => 'Ease',
                'ease-in' => 'Ease In',
                'ease-out' => 'Ease Out',
                'ease-in-out' => 'Ease In-Out',
                'linear' => 'Linear',
                'cubic-bezier(0.68,-0.55,0.27,1.55)' => 'Bounce',
            ],
            'default' => 'cubic-bezier(0.4,0.2,0.2,1)',
        ]);

        $this->end_controls_section();

        // ── Front Style ────────────────────────────────────────────
        $this->start_controls_section('section_front_style', [
            'label' => __('Front Style', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('front_title_color', [
            'label' => __('Title Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#ffffff',
        ]);

        $this->add_responsive_control('front_title_size', [
            'label' => __('Title Font Size (px)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 20,
        ]);

        $this->add_control('overlay_color', [
            'label' => __('Image Overlay Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => 'rgba(0,0,0,0.35)',
        ]);

        $this->end_controls_section();

        // ── Back Style ─────────────────────────────────────────────
        $this->start_controls_section('section_back_style', [
            'label' => __('Back Style', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('back_text_color', [
            'label' => __('Text Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#ffffff',
        ]);

        $this->add_responsive_control('back_desc_size', [
            'label' => __('Description Font Size (px)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 14,
        ]);

        $this->add_control('back_feature_color', [
            'label' => __('Feature Text Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#e0f0ff',
        ]);

        $this->add_control('btn_bg_color', [
            'label' => __('Button Background', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#1976d2',
        ]);

        $this->add_control('btn_text_color', [
            'label' => __('Button Text Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#ffffff',
        ]);

        $this->add_control('btn_border_color', [
            'label' => __('Button Border Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => 'transparent',
            'separator' => 'before',
        ]);

        $this->add_responsive_control('btn_border_width', [
            'label' => __('Button Border Width (px)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 0,
            'min' => 0,
            'max' => 10,
        ]);

        $this->add_control('btn_border_style', [
            'label' => __('Button Border Style', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => [
                'solid' => 'Solid',
                'dashed' => 'Dashed',
                'dotted' => 'Dotted',
                'double' => 'Double',
                'none' => 'None',
            ],
            'default' => 'solid',
        ]);

        $this->add_responsive_control('btn_border_radius', [
            'label' => __('Button Border Radius (px)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 50,
            'min' => 0,
            'max' => 100,
        ]);

        $this->add_control('btn_padding', [
            'label' => __('Button Padding (px)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => '10px 22px',
            'description' => __('CSS shorthand e.g. 10px 22px or 8px 18px 8px 18px', 'elementor-ultra-pro'),
        ]);

        $this->add_responsive_control('btn_font_size', [
            'label' => __('Button Font Size (px)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 14,
        ]);

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $cards = !empty($settings['cards']) ? $settings['cards'] : [];
        $uid = 'cep-fcg-' . $this->get_id();

        if (empty($cards))
            return;

        $cols = intval($settings['columns'] ?? 3);
        $card_height = intval($settings['card_height'] ?? 380);
        $gap = intval($settings['card_gap'] ?? 16);
        $radius = intval($settings['border_radius'] ?? 16);

        $front_title_color = esc_attr($settings['front_title_color'] ?? '#ffffff');
        $front_title_size = intval($settings['front_title_size'] ?? 20);
        $overlay_color = esc_attr($settings['overlay_color'] ?? 'rgba(0,0,0,0.35)');

        $back_text_color = esc_attr($settings['back_text_color'] ?? '#ffffff');
        $back_desc_size = intval($settings['back_desc_size'] ?? 14);
        $back_feature_color = esc_attr($settings['back_feature_color'] ?? '#e0f0ff');
        $btn_bg = esc_attr($settings['btn_bg_color'] ?? '#1976d2');
        $btn_text = esc_attr($settings['btn_text_color'] ?? '#ffffff');
        $btn_border_color = esc_attr($settings['btn_border_color'] ?? 'transparent');
        $btn_border_width = intval($settings['btn_border_width'] ?? 0);
        $btn_border_style = esc_attr($settings['btn_border_style'] ?? 'solid');
        $btn_border_rad = intval($settings['btn_border_radius'] ?? 50);
        $btn_padding = esc_attr($settings['btn_padding'] ?? '10px 22px');
        $btn_font_size = intval($settings['btn_font_size'] ?? 14);

        // Flip
        $flip_trigger = esc_attr($settings['flip_trigger'] ?? 'hover');
        $flip_direction = esc_attr($settings['flip_direction'] ?? 'right');
        $flip_speed_ms = intval($settings['flip_speed']['size'] ?? 700);
        $flip_easing = esc_attr($settings['flip_easing'] ?? 'cubic-bezier(0.4,0.2,0.2,1)');

        $flip_map = [
            'right' => ['back_init' => 'rotateY(180deg)', 'hover' => 'rotateY(180deg)'],
            'left' => ['back_init' => 'rotateY(-180deg)', 'hover' => 'rotateY(-180deg)'],
            'up' => ['back_init' => 'rotateX(180deg)', 'hover' => 'rotateX(180deg)'],
            'down' => ['back_init' => 'rotateX(-180deg)', 'hover' => 'rotateX(-180deg)'],
        ];
        $flip_back_init = $flip_map[$flip_direction]['back_init'];
        $flip_hover = $flip_map[$flip_direction]['hover'];
        $flip_speed_s = round($flip_speed_ms / 1000, 2);

        $uid_esc = esc_attr($uid);

        // Build CSS as PHP string — safe from formatter corruption
        $css = "
        <style>
            #{$uid_esc} {
                display: grid;
                grid-template-columns: repeat({$cols}, 1fr);
                gap: {$gap}px;
                width: 100%;
                box-sizing: border-box;
            }

            #{$uid_esc} .fcg-card {
                height: {$card_height}px;
                perspective: 1200px;
                cursor: pointer;
            }

            #{$uid_esc} .fcg-inner {
                position: relative;
                width: 100%;
                height: 100%;
                transform-style: preserve-3d;
                transition: transform {$flip_speed_s}s {$flip_easing};
                border-radius: {$radius}px;
            }

            #{$uid_esc} .fcg-card.is-flipped .fcg-inner,
            #{$uid_esc} .fcg-card.hover-flip:hover .fcg-inner {
                transform: {$flip_hover};
            }

            #{$uid_esc} .fcg-front,
            #{$uid_esc} .fcg-back {
                position: absolute;
                inset: 0;
                border-radius: {$radius}px;
                backface-visibility: hidden;
                -webkit-backface-visibility: hidden;
                overflow: hidden;
                transform-style: preserve-3d;
            }

            #{$uid_esc} .fcg-front {
                transform: rotateY(0deg);
                pointer-events: auto;
            }

            #{$uid_esc} .fcg-back {
                transform: {$flip_back_init};
                pointer-events: none;
            }

            #{$uid_esc} .fcg-card.is-flipped .fcg-front,
            #{$uid_esc} .fcg-card.hover-flip:hover .fcg-front {
                pointer-events: none;
            }

            #{$uid_esc} .fcg-card.is-flipped .fcg-back,
            #{$uid_esc} .fcg-card.hover-flip:hover .fcg-back {
                pointer-events: auto;
            }

            /* ── FRONT ── */
            #{$uid_esc} .fcg-front {
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
            }

            #{$uid_esc} .fcg-front-overlay {
                position: absolute;
                inset: 0;
                background: linear-gradient(
                    to bottom,
                    {$overlay_color} 0%,
                    rgba(0,0,0,0) 40%,
                    rgba(0,0,0,0.65) 100%
                );
                border-radius: {$radius}px;
            }

            #{$uid_esc} .fcg-front-content {
                position: absolute;
                bottom: 0;
                left: 0;
                right: 0;
                padding: 20px;
                z-index: 2;
            }

            #{$uid_esc} .fcg-icon-wrap {
                width: 52px;
                height: 52px;
                border-radius: 12px;
                background: #fff;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-bottom: 12px;
                overflow: hidden;
                box-shadow: 0 4px 12px rgba(0,0,0,0.25);
            }

            #{$uid_esc} .fcg-icon-wrap img {
                width: 38px;
                height: 38px;
                object-fit: contain;
            }

            #{$uid_esc} .fcg-front-title {
                font-size: {$front_title_size}px;
                font-weight: 700;
                color: {$front_title_color};
                margin: 0;
                line-height: 1.3;
            }

            /* ── BACK ── */
            #{$uid_esc} .fcg-back {
                padding: 28px 24px;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                box-sizing: border-box;
            }

            #{$uid_esc} .fcg-back-body {
                flex: 1;
                overflow: hidden;
            }

            #{$uid_esc} .fcg-back-desc {
                font-size: {$back_desc_size}px;
                color: {$back_text_color};
                line-height: 1.65;
                margin: 0 0 16px;
            }

            #{$uid_esc} .fcg-divider {
                border: none;
                border-top: 1px solid rgba(255,255,255,0.3);
                margin: 14px 0;
            }

            #{$uid_esc} .fcg-features {
                list-style: none;
                margin: 0;
                padding: 0;
            }

            #{$uid_esc} .fcg-features li {
                display: flex;
                align-items: center;
                gap: 8px;
                font-size: 13px;
                color: {$back_feature_color};
                margin-bottom: 8px;
                line-height: 1.4;
            }

            #{$uid_esc} .fcg-features li::before {
                content: '';
                width: 18px;
                height: 18px;
                border-radius: 50%;
                background: rgba(255,255,255,0.2);
                background-image: url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23ffffff'%3E%3Cpath d='M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z'/%3E%3C/svg%3E\");
                background-size: 13px;
                background-repeat: no-repeat;
                background-position: center;
                flex-shrink: 0;
            }

            #{$uid_esc} .fcg-back-footer {
                padding-top: 16px;
            }

            #{$uid_esc} .fcg-btn {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                background: {$btn_bg} !important;
                color: {$btn_text} !important;
                text-decoration: none !important;
                padding: {$btn_padding};
                border-radius: {$btn_border_rad}px;
                font-size: {$btn_font_size}px;
                font-weight: 600;
                border: {$btn_border_width}px {$btn_border_style} {$btn_border_color} !important;
                transition: filter 0.2s ease, transform 0.2s ease;
                box-sizing: border-box;
                pointer-events: all;
                cursor: pointer;
                position: relative;
                z-index: 10;
            }

            #{$uid_esc} .fcg-back-footer a.fcg-btn:hover,
            #{$uid_esc} .fcg-btn:hover {
                filter: brightness(1.15);
                transform: translateX(3px);
                text-decoration: none !important;
            }

            #{$uid_esc} .fcg-btn svg {
                width: 16px;
                height: 16px;
                stroke: {$btn_text};
                stroke-width: 2;
                fill: none;
            }

            /* Responsive */
            @media (max-width: 900px) {
                #{$uid_esc} { grid-template-columns: repeat(2, 1fr); }
            }
            @media (max-width: 560px) {
                #{$uid_esc} { grid-template-columns: 1fr; }
            }
        </style>";

        echo $css;
        ?>

        <div id="<?php echo esc_attr($uid); ?>">
            <?php foreach ($cards as $index => $card):
                $front_img = !empty($card['front_image']['url']) ? esc_url($card['front_image']['url']) : '';
                $front_icon = !empty($card['front_icon']['url']) ? esc_url($card['front_icon']['url']) : '';
                $front_title = !empty($card['front_title']) ? esc_html($card['front_title']) : '';

                $back_bg = !empty($card['back_bg_color']) ? esc_attr($card['back_bg_color']) : '#1565c0';
                $back_desc = !empty($card['back_description']) ? wp_kses_post($card['back_description']) : '';
                $features_raw = !empty($card['back_features']) ? $card['back_features'] : '';
                $features = array_filter(array_map('trim', explode("\n", $features_raw)));

                $btn_text_val = !empty($card['back_btn_text']) ? esc_html($card['back_btn_text']) : '';
                $btn_url = !empty($card['back_btn_link']['url']) ? esc_url($card['back_btn_link']['url']) : '#';
                $btn_target = !empty($card['back_btn_link']['is_external']) ? 'target="_blank"' : '';
                $btn_rel = !empty($card['back_btn_link']['nofollow']) ? 'rel="nofollow"' : '';
                ?>
                <div class="cep-fcg-card-wrap">
                    <div class="fcg-card <?php echo ($flip_trigger === 'hover') ? 'hover-flip' : 'click-flip'; ?>" role="article">
                        <div class="fcg-inner">

                            <!-- FRONT -->
                            <div class="fcg-front" style="background-image: url('<?php echo $front_img; ?>');">
                                <div class="fcg-front-overlay"></div>
                                <div class="fcg-front-content">
                                    <?php if ($front_icon): ?>
                                        <div class="fcg-icon-wrap">
                                            <img src="<?php echo $front_icon; ?>" alt="<?php echo $front_title; ?>">
                                        </div>
                                    <?php endif; ?>
                                    <h3 class="fcg-front-title"><?php echo $front_title; ?></h3>
                                </div>
                            </div>

                            <!-- BACK -->
                            <div class="fcg-back" style="background-color: <?php echo $back_bg; ?>;">
                                <div class="fcg-back-body">
                                    <?php if ($back_desc): ?>
                                        <p class="fcg-back-desc"><?php echo $back_desc; ?></p>
                                    <?php endif; ?>

                                    <?php if (!empty($features)): ?>
                                        <hr class="fcg-divider">
                                        <ul class="fcg-features">
                                            <?php foreach ($features as $feat): ?>
                                                <li><?php echo esc_html($feat); ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                </div>

                                <?php if ($btn_text_val): ?>
                                    <div class="fcg-back-footer">
                                        <a href="<?php echo $btn_url; ?>" <?php echo $btn_target . ' ' . $btn_rel; ?> class="fcg-btn">
                                            <?php echo $btn_text_val; ?>
                                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M9 6l6 6-6 6" />
                                            </svg>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($flip_trigger === 'click'): ?>
            <script>
                (function () {
                    function initFlipClick() {
                        var widget = document.getElementById('<?php echo esc_js($uid); ?>');
                        if (!widget) return;
                        var cards = widget.querySelectorAll('.fcg-card.click-flip');
                        cards.forEach(function (card) {
                            card.addEventListener('click', function (e) {
                                if (e.target.closest('.fcg-btn')) return;
                                this.classList.toggle('is-flipped');
                            });
                        });
                    }
                    if (document.readyState === 'loading') {
                        document.addEventListener('DOMContentLoaded', initFlipClick);
                    } else {
                        initFlipClick();
                    }
                    if (typeof jQuery !== 'undefined') {
                        jQuery(window).on('elementor/frontend/init', function () {
                            elementorFrontend.hooks.addAction(
                                'frontend/element_ready/cep_flip_card_grid.default',
                                function () { initFlipClick(); }
                            );
                        });
                    }
                })();
            </script>
        <?php endif; ?>
    <?php
    }
}
