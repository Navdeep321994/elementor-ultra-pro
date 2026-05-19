<?php
if (!defined('ABSPATH'))
    exit; // Exit if accessed directly

class CEP_elegant_cta extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'cep_elegant_cta';
    }
    public function get_title()
    {
        return __('Modern Call To Action', 'elementor-ultra-pro');
    }
    public function get_icon()
    {
        return 'eicon-call-to-action';
    }
    public function get_categories()
    {
        return ['elementor-ultra-pro'];
    }

    protected function register_controls()
    {
        // --- CONTENT SECTION ---
        $this->start_controls_section('content_section', [
            'label' => __('CTA Content & Layout', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('cta_style', [
            'label' => __('Select Layout Style', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'style_1',
            'options' => [
                'style_1' => __('Style 1 (Team Invite & Avatars)', 'elementor-ultra-pro'),
                'style_2' => __('Style 2 (Gradient Glassmorphism)', 'elementor-ultra-pro'),
                'style_3' => __('Style 3 (Split Content + Image)', 'elementor-ultra-pro'),
                'style_4' => __('Style 4 (Dark & Neon Hover)', 'elementor-ultra-pro'),
                'style_5' => __('Style 5 (Minimal Float Newsletter)', 'elementor-ultra-pro'),
            ],
        ]);

        $this->add_control('badge_text', [
            'label' => __('Badge Text', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => __('New Feature', 'elementor-ultra-pro'),
            'condition' => [
                'cta_style' => ['style_2', 'style_5'],
            ],
        ]);

        $this->add_control('title', [
            'label' => __('Title', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => __('Ready to get started?', 'elementor-ultra-pro'),
            'label_block' => true,
        ]);

        $this->add_control('subtitle', [
            'label' => __('Subtitle', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => __('Join thousands of users and elevate your workflow today. No credit card required.', 'elementor-ultra-pro'),
        ]);

        $this->add_control('feature_image', [
            'label' => __('Feature Image', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::MEDIA,
            'default' => ['url' => \Elementor\Utils::get_placeholder_image_src()],
            'condition' => [
                'cta_style' => 'style_3',
            ],
        ]);

        $this->add_control('has_input', [
            'label' => __('Show Email Input?', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
            'separator' => 'before',
        ]);

        $this->add_control('placeholder', [
            'label' => __('Input Placeholder', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => __('youremail@address.com', 'elementor-ultra-pro'),
            'condition' => ['has_input' => 'yes'],
        ]);

        $this->add_control('button_text', [
            'label' => __('Button Text', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => __('Subscribe', 'elementor-ultra-pro'),
        ]);

        $this->add_control('button_icon', [
            'label' => __('Button Icon', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::ICONS,
            'default' => [
                'value' => 'fas fa-arrow-right',
                'library' => 'fa-solid',
            ],
        ]);

        $this->add_control('button_link', [
            'label' => __('Button Link / Action URL', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::URL,
            'default' => ['url' => '#'],
        ]);

        $this->end_controls_section();

        // --- AVATARS SECTION (Only for Style 1) ---
        $this->start_controls_section('avatars_section', [
            'label' => __('Avatars (Style 1)', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            'condition' => ['cta_style' => 'style_1'],
        ]);

        $repeater = new \Elementor\Repeater();
        $repeater->add_control('avatar_image', [
            'label' => __('Choose Image', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::MEDIA,
            'default' => ['url' => \Elementor\Utils::get_placeholder_image_src()],
        ]);

        $this->add_control('avatars_list', [
            'label' => __('Avatars List', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                ['avatar_image' => ['url' => \Elementor\Utils::get_placeholder_image_src()]],
                ['avatar_image' => ['url' => \Elementor\Utils::get_placeholder_image_src()]],
                ['avatar_image' => ['url' => \Elementor\Utils::get_placeholder_image_src()]],
                ['avatar_image' => ['url' => \Elementor\Utils::get_placeholder_image_src()]],
                ['avatar_image' => ['url' => \Elementor\Utils::get_placeholder_image_src()]],
            ],
            'title_field' => __('Avatar', 'elementor-ultra-pro'),
        ]);

        $this->end_controls_section();


        // ============================
        // STYLE SECTIONS
        // ============================

        // --- Layout / Alignment ---
        $this->start_controls_section('style_layout_section', [
            'label' => __('Layout & Alignment', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_responsive_control('content_alignment', [
            'label' => __('Alignment', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'flex-start' => ['title' => __('Left', 'elementor-ultra-pro'), 'icon' => 'eicon-text-align-left'],
                'center' => ['title' => __('Center', 'elementor-ultra-pro'), 'icon' => 'eicon-text-align-center'],
                'flex-end' => ['title' => __('Right', 'elementor-ultra-pro'), 'icon' => 'eicon-text-align-right'],
            ],
            'default' => 'center',
            'selectors' => [
                '{{WRAPPER}} .cep-cta-action-wrapper' => 'justify-content: {{VALUE}};',
                '{{WRAPPER}} .cep-s1-inner, {{WRAPPER}} .cep-s2-glass, {{WRAPPER}} .cep-s3-content, {{WRAPPER}} .cep-s4-wrap, {{WRAPPER}} .cep-s5-card' => 'text-align: {{VALUE}}; align-items: {{VALUE}};'
            ],
        ]);

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'wrapper_bg',
                'label' => __('Outer Background', 'elementor-ultra-pro'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .cep-s1-wrap, {{WRAPPER}} .cep-s2-wrap, {{WRAPPER}} .cep-s3-wrap, {{WRAPPER}} .cep-s4-wrap, {{WRAPPER}} .cep-s5-wrap',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'inner_bg',
                'label' => __('Inner Background', 'elementor-ultra-pro'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .cep-s1-inner, {{WRAPPER}} .cep-s2-glass, {{WRAPPER}} .cep-s3-content, {{WRAPPER}} .cep-s5-card',
                'separator' => 'before',
                'condition' => [
                    'cta_style!' => 'style_4' // Style 4 inherently doesn't have an inner card block
                ]
            ]
        );

        $this->end_controls_section();

        // --- Title Typography & Color ---
        $this->start_controls_section('style_title_section', [
            'label' => __('Title', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('title_color', [
            'label' => __('Text Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-cta-title' => 'color: {{VALUE}} !important;'],
        ]);

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .cep-cta-title',
            ]
        );
        $this->end_controls_section();

        // --- Subtitle Typography & Color ---
        $this->start_controls_section('style_subtitle_section', [
            'label' => __('Subtitle', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('subtitle_color', [
            'label' => __('Text Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-cta-subtitle' => 'color: {{VALUE}} !important;'],
        ]);

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'subtitle_typography',
                'selector' => '{{WRAPPER}} .cep-cta-subtitle',
            ]
        );
        $this->end_controls_section();

        // --- Form/Button Typography & Color ---
        $this->start_controls_section('style_button_section', [
            'label' => __('Form & Action Button', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'button_typography',
                'label' => __('Button Typography', 'elementor-ultra-pro'),
                'selector' => '{{WRAPPER}} .cep-form-btn, {{WRAPPER}} .cep-no-input-btn',
            ]
        );

        $this->start_controls_tabs('tabs_button_style');

        $this->start_controls_tab('tab_button_normal', ['label' => __('Normal', 'elementor-ultra-pro')]);

        $this->add_control('btn_text_color', [
            'label' => __('Text Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-form-btn, {{WRAPPER}} .cep-no-input-btn' => 'color: {{VALUE}} !important;'],
        ]);

        $this->add_control('btn_bg_color', [
            'label' => __('Background Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-form-btn, {{WRAPPER}} .cep-no-input-btn' => 'background-color: {{VALUE}} !important;'],
        ]);

        $this->end_controls_tab();

        $this->start_controls_tab('tab_button_hover', ['label' => __('Hover', 'elementor-ultra-pro')]);

        $this->add_control('btn_hover_text_color', [
            'label' => __('Text Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-form-btn:hover, {{WRAPPER}} .cep-no-input-btn:hover' => 'color: {{VALUE}} !important;'],
        ]);

        $this->add_control('btn_hover_bg_color', [
            'label' => __('Background Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-form-btn:hover, {{WRAPPER}} .cep-no-input-btn:hover' => 'background-color: {{VALUE}} !important;'],
        ]);

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();
    }

    protected function render_cta_form_and_btn($settings)
    {
        $link_url = !empty($settings['button_link']['url']) ? $settings['button_link']['url'] : '#';
        $target = !empty($settings['button_link']['is_external']) ? ' target="_blank"' : '';
        $nofollow = !empty($settings['button_link']['nofollow']) ? ' rel="nofollow"' : '';

        $has_input = ($settings['has_input'] === 'yes');
        $btn_text = esc_html($settings['button_text']);

        echo '<div class="cep-cta-action-wrapper" style="display:flex; width:100%;">';

        if ($has_input) {
            ?>
            <form class="cep-form-common" action="<?php echo esc_url($link_url); ?>" <?php echo $target . $nofollow; ?>>
                <input type="text" class="cep-form-input" placeholder="<?php echo esc_attr($settings['placeholder']); ?>"
                    required />
                <button type="submit" class="cep-form-btn">
                    <?php if ($btn_text)
                        echo '<span>' . $btn_text . '</span>'; ?>
                    <?php \Elementor\Icons_Manager::render_icon($settings['button_icon'], ['aria-hidden' => 'true']); ?>
                </button>
            </form>
            <?php
        } else {
            ?>
            <a href="<?php echo esc_url($link_url); ?>" class="cep-no-input-btn" <?php echo $target . $nofollow; ?>>
                <?php if ($btn_text)
                    echo '<span>' . $btn_text . '</span>'; ?>
                <?php \Elementor\Icons_Manager::render_icon($settings['button_icon'], ['aria-hidden' => 'true']); ?>
            </a>
            <?php
        }

        echo '</div>';
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $style = $settings['cta_style'];

        echo '<div class="cep-multi-cta-wrapper">';

        // ----------------------------------------------------
        // STYLE 1: Team Invite & Avatars
        // ----------------------------------------------------
        if ($style === 'style_1') {
            ?>
            <div class="cep-s1-wrap">
                <div class="cep-s1-inner">
                    <?php if (!empty($settings['title'])): ?>
                        <h3 class="cep-s1-title cep-cta-title"><?php echo esc_html($settings['title']); ?></h3>
                    <?php endif; ?>
                    <?php if (!empty($settings['subtitle'])): ?>
                        <p class="cep-s1-subtitle cep-cta-subtitle"><?php echo wp_kses_post($settings['subtitle']); ?></p>
                    <?php endif; ?>

                    <?php $this->render_cta_form_and_btn($settings); ?>
                </div>

                <?php if (!empty($settings['avatars_list'])): ?>
                    <div class="cep-s1-avatars">
                        <?php foreach ($settings['avatars_list'] as $avatar):
                            $avatar_url = !empty($avatar['avatar_image']['url']) ? $avatar['avatar_image']['url'] : '';
                            if ($avatar_url):
                                ?>
                                <div class="cep-s1-av" style="background-image: url('<?php echo esc_url($avatar_url); ?>');"></div>
                            <?php endif; endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php
        }

        // ----------------------------------------------------
        // STYLE 2: Gradient Glassmorphism
        // ----------------------------------------------------
        elseif ($style === 'style_2') {
            ?>
            <div class="cep-s2-wrap">
                <div class="cep-s2-glass">
                    <?php if (!empty($settings['badge_text'])): ?>
                        <span class="cep-s2-badge cep-cta-badge"><?php echo esc_html($settings['badge_text']); ?></span>
                    <?php endif; ?>
                    <?php if (!empty($settings['title'])): ?>
                        <h3 class="cep-s2-title cep-cta-title"><?php echo esc_html($settings['title']); ?></h3>
                    <?php endif; ?>
                    <?php if (!empty($settings['subtitle'])): ?>
                        <p class="cep-s1-subtitle cep-cta-subtitle" style="margin-bottom:30px;">
                            <?php echo wp_kses_post($settings['subtitle']); ?>
                        </p>
                    <?php endif; ?>

                    <?php $this->render_cta_form_and_btn($settings); ?>
                </div>
            </div>

            <?php
        }

        // ----------------------------------------------------
        // STYLE 3: Split Content + Image
        // ----------------------------------------------------
        elseif ($style === 'style_3') {
            $img_url = !empty($settings['feature_image']['url']) ? $settings['feature_image']['url'] : '';
            ?>
            <div class="cep-s3-wrap">
                <div class="cep-s3-content">
                    <?php if (!empty($settings['title'])): ?>
                        <h3 class="cep-s3-title cep-cta-title"><?php echo esc_html($settings['title']); ?></h3>
                    <?php endif; ?>
                    <?php if (!empty($settings['subtitle'])): ?>
                        <p class="cep-s3-subtitle cep-cta-subtitle"><?php echo wp_kses_post($settings['subtitle']); ?></p>
                    <?php endif; ?>

                    <?php $this->render_cta_form_and_btn($settings); ?>
                </div>
                <div class="cep-s3-image" style="background-image: url('<?php echo esc_url($img_url); ?>');"></div>
            </div>
            <?php
        }

        // ----------------------------------------------------
        // STYLE 4: Dark & Neon Hover
        // ----------------------------------------------------
        elseif ($style === 'style_4') {
            ?>
            <div class="cep-s4-wrap">
                <?php if (!empty($settings['title'])): ?>
                    <h3 class="cep-s4-title cep-cta-title"><?php echo esc_html($settings['title']); ?></h3>
                <?php endif; ?>
                <?php if (!empty($settings['subtitle'])): ?>
                    <p class="cep-s4-subtitle cep-cta-subtitle"><?php echo wp_kses_post($settings['subtitle']); ?></p>
                <?php endif; ?>

                <?php $this->render_cta_form_and_btn($settings); ?>
            </div>
            <?php
        }

        // ----------------------------------------------------
        // STYLE 5: Minimal Float Newsletter
        // ----------------------------------------------------
        elseif ($style === 'style_5') {
            ?>
            <div class="cep-s5-wrap">
                <div class="cep-s5-card">
                    <?php if (!empty($settings['badge_text'])): ?>
                        <span class="cep-s2-badge cep-cta-badge"
                            style="background:rgba(59,90,242,0.1); color:#3b5af2;"><?php echo esc_html($settings['badge_text']); ?></span>
                    <?php endif; ?>
                    <?php if (!empty($settings['title'])): ?>
                        <h3 class="cep-s5-title cep-cta-title"><?php echo esc_html($settings['title']); ?></h3>
                    <?php endif; ?>
                    <?php if (!empty($settings['subtitle'])): ?>
                        <p class="cep-s5-subtitle cep-cta-subtitle"><?php echo wp_kses_post($settings['subtitle']); ?></p>
                    <?php endif; ?>

                    <?php $this->render_cta_form_and_btn($settings); ?>
                </div>
            </div>
            <?php
        }

        echo '</div>'; // end multi-wrapper
        ?>

        <!-- Inject dynamic CSS -->
        <style>
            /* Common Form Elements */
            .cep-multi-cta-wrapper .cep-form-common {
                display: flex;
                align-items: center;
                background: #fff;
                border-radius: 50px;
                padding: 6px 6px 6px 20px;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
                transition: 0.3s;
                margin: 0;
                width: 100%;
                max-width: 450px;
            }

            .cep-multi-cta-wrapper .cep-form-common:focus-within {
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
                transform: translateY(-2px);
            }

            .cep-multi-cta-wrapper .cep-form-input {
                border: none;
                background: transparent;
                flex: 1;
                outline: none;
                font-size: 15px;
                color: #333;
                margin: 0;
                box-shadow: none !important;
            }

            .cep-multi-cta-wrapper .cep-form-btn {
                background: #3b5af2;
                color: #fff;
                border: none;
                border-radius: 50px;
                padding: 12px 25px;
                font-weight: 600;
                cursor: pointer;
                display: flex;
                align-items: center;
                gap: 8px;
                transition: 0.3s;
            }

            .cep-multi-cta-wrapper .cep-form-btn:hover {
                background: #2a45d0;
                transform: translateX(3px);
                box-shadow: 0 10px 20px rgba(42, 69, 208, 0.3);
            }

            .cep-multi-cta-wrapper .cep-no-input-btn {
                border-radius: 50px;
                padding: 15px 35px;
                font-size: 16px;
                font-weight: 700;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                gap: 10px;
                transition: 0.3s;
            }

            .cep-multi-cta-wrapper .cep-no-input-btn:hover {
                transform: translateY(-3px);
                box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
            }

            /* Style 1 */
            .cep-s1-wrap {
                background: #e2e9ff;
                padding: 24px;
                border-radius: 24px;
                text-align: center;
                position: relative;
                margin-bottom: 35px;
            }

            .cep-s1-inner {
                background: #3b5af2;
                padding: 60px 20px 85px;
                border-radius: 18px;
            }

            .cep-s1-title {
                color: #fff;
                font-size: 32px;
                font-weight: 700;
                margin: 0 0 15px;
            }

            .cep-s1-subtitle {
                color: rgba(255, 255, 255, 0.85);
                margin: 0 0 30px;
                font-size: 16px;
                max-width: 600px;
                margin-inline: auto;
            }

            .cep-s1-avatars {
                position: absolute;
                bottom: -35px;
                left: 50%;
                transform: translateX(-50%);
                display: flex;
                z-index: 5;
            }

            .cep-s1-av {
                width: 70px;
                height: 70px;
                border-radius: 50%;
                border: 4px solid #e2e9ff;
                margin-left: -15px;
                background-size: cover;
                background-position: center;
                box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
                transition: 0.3s;
            }

            .cep-s1-av:first-child {
                margin-left: 0;
            }

            .cep-s1-av:hover {
                transform: translateY(-8px);
                z-index: 10;
                box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
            }

            .cep-s1-inner .cep-form-common {
                background: rgba(255, 255, 255, 0.15);
                border: 1px solid rgba(255, 255, 255, 0.3);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                box-shadow: none;
                padding: 8px 8px 8px 24px;
            }

            .cep-s1-inner .cep-form-input {
                color: #fff;
            }

            .cep-s1-inner .cep-form-input::placeholder {
                color: rgba(255, 255, 255, 0.7);
            }

            .cep-s1-inner .cep-form-btn,
            .cep-s1-inner .cep-no-input-btn {
                background: #fff;
                color: #3b5af2;
            }

            /* Style 2 - Gradient Mesh */
            .cep-s2-wrap {
                background: linear-gradient(-45deg, #FF6B6B, #4ECDC4, #45B7D1, #556270);
                background-size: 400% 400%;
                animation: cepGradientBG 15s ease infinite;
                padding: 60px 40px;
                border-radius: 20px;
                color: #fff;
                text-align: center;
                position: relative;
                overflow: hidden;
            }

            @keyframes cepGradientBG {
                0% {
                    background-position: 0% 50%;
                }

                50% {
                    background-position: 100% 50%;
                }

                100% {
                    background-position: 0% 50%;
                }
            }

            .cep-s2-glass {
                background: rgba(255, 255, 255, 0.15);
                backdrop-filter: blur(15px);
                -webkit-backdrop-filter: blur(15px);
                border: 1px solid rgba(255, 255, 255, 0.3);
                padding: 50px 40px;
                border-radius: 20px;
                max-width: 650px;
                margin: 0 auto;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            }

            .cep-s2-title {
                font-size: 36px;
                font-weight: 800;
                margin: 0 0 15px;
                color: #fff;
            }

            .cep-s2-badge {
                display: inline-block;
                padding: 6px 16px;
                border-radius: 50px;
                background: rgba(255, 255, 255, 0.2);
                font-size: 13px;
                font-weight: 700;
                margin-bottom: 20px;
                text-transform: uppercase;
                letter-spacing: 1px;
            }

            .cep-s2-glass .cep-form-common {
                background: rgba(255, 255, 255, 0.25);
                border: 1px solid rgba(255, 255, 255, 0.4);
            }

            .cep-s2-glass .cep-form-input {
                color: #fff;
                font-weight: 500;
            }

            .cep-s2-glass .cep-form-input::placeholder {
                color: rgba(255, 255, 255, 0.8);
            }

            .cep-s2-glass .cep-form-btn,
            .cep-s2-glass .cep-no-input-btn {
                background: #fff;
                color: #45B7D1;
            }

            /* Style 3 - Split Content */
            .cep-s3-wrap {
                display: flex;
                align-items: stretch;
                background: #fff;
                border-radius: 24px;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.06);
                overflow: hidden;
                border: 1px solid rgba(0, 0, 0, 0.03);
            }

            .cep-s3-content {
                padding: 60px;
                flex: 1;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: flex-start;
                text-align: left;
            }

            .cep-s3-image {
                flex: 1;
                min-height: 400px;
                background-size: cover;
                background-position: center;
                clip-path: polygon(10% 0, 100% 0, 100% 100%, 0 100%);
            }

            .cep-s3-title {
                font-size: 40px;
                font-weight: 800;
                color: #111;
                margin: 0 0 15px;
                line-height: 1.2;
            }

            .cep-s3-subtitle {
                color: #666;
                margin: 0 0 30px;
                font-size: 18px;
                line-height: 1.6;
            }

            .cep-s3-wrap .cep-form-common {
                margin: 0;
                border: 1px solid #e1e1e1;
                background: #f8f9fc;
            }

            .cep-s3-wrap .cep-no-input-btn {
                background: #111;
                border-radius: 12px;
            }

            @media (max-width: 768px) {
                .cep-s3-wrap {
                    flex-direction: column-reverse;
                }

                .cep-s3-image {
                    width: 100%;
                    min-height: 300px;
                    clip-path: none;
                }

                .cep-s3-content {
                    text-align: center;
                    align-items: center;
                }

                .cep-s3-wrap .cep-form-common {
                    margin: 0 auto;
                }
            }

            /* Style 4 - Dark & Neon */
            .cep-s4-wrap {
                background: #0f0f16;
                border-radius: 20px;
                padding: 70px 40px;
                text-align: center;
                border: 1px solid rgba(108, 99, 255, 0.2);
                position: relative;
                overflow: hidden;
                transition: 0.3s;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
            }

            .cep-s4-wrap:hover {
                border-color: rgba(108, 99, 255, 0.5);
                box-shadow: 0 20px 50px rgba(108, 99, 255, 0.15);
            }

            .cep-s4-wrap::before {
                content: '';
                position: absolute;
                top: -50%;
                left: -50%;
                width: 200%;
                height: 200%;
                background: radial-gradient(circle, rgba(108, 99, 255, 0.1) 0%, transparent 50%);
                pointer-events: none;
            }

            .cep-s4-title {
                font-size: 38px;
                font-weight: 800;
                color: #fff;
                margin: 0 0 18px;
                text-shadow: 0 0 20px rgba(255, 255, 255, 0.2);
            }

            .cep-s4-subtitle {
                color: #a0a0b0;
                margin: 0 auto 35px;
                font-size: 18px;
                max-width: 600px;
            }

            .cep-s4-wrap .cep-form-common {
                background: rgba(255, 255, 255, 0.03);
                border: 1px solid rgba(255, 255, 255, 0.08);
            }

            .cep-s4-wrap .cep-form-input {
                color: #fff;
            }

            .cep-s4-wrap .cep-form-input::placeholder {
                color: rgba(255, 255, 255, 0.5);
            }

            .cep-s4-wrap .cep-form-btn,
            .cep-s4-wrap .cep-no-input-btn {
                background: #6c63ff;
                color: #fff;
                box-shadow: 0 0 20px rgba(108, 99, 255, 0.4);
            }

            .cep-s4-wrap .cep-form-btn:hover,
            .cep-s4-wrap .cep-no-input-btn:hover {
                background: #7b74ff;
                box-shadow: 0 0 30px rgba(108, 99, 255, 0.6);
                transform: translateY(-2px);
            }

            /* Style 5 - Minimal Float (Newsletter style) */
            .cep-s5-wrap {
                background: radial-gradient(#f1f3f8 3px, transparent 4px);
                background-size: 20px 20px;
                background-color: #fcfcfd;
                padding: 80px 20px;
                display: flex;
                justify-content: center;
                align-items: center;
                border-radius: 20px;
            }

            .cep-s5-card {
                background: #fff;
                border-radius: 24px;
                padding: 50px 40px;
                max-width: 550px;
                width: 100%;
                box-shadow: 0 25px 50px rgba(0, 0, 0, 0.04);
                text-align: center;
                border: 1px solid rgba(0, 0, 0, 0.02);
            }

            .cep-s5-title {
                font-size: 32px;
                font-weight: 800;
                color: #111;
                margin: 0 0 12px;
            }

            .cep-s5-subtitle {
                color: #666;
                margin: 0 0 30px;
                font-size: 16px;
            }

            .cep-s5-card .cep-form-common {
                border: 2px solid #f0f2f5;
                box-shadow: none;
                padding: 8px 8px 8px 24px;
            }

            .cep-s5-card .cep-form-common:focus-within {
                border-color: #3b5af2;
                box-shadow: 0 5px 20px rgba(59, 90, 242, 0.1);
            }

            .cep-s5-card .cep-no-input-btn {
                background: #3b5af2;
                color: #fff;
                box-shadow: 0 10px 20px rgba(59, 90, 242, 0.2);
            }

            .cep-s5-card .cep-form-btn {
                background: #3b5af2;
            }
        </style>
        <?php
    }
}
