<?php
if (!defined('ABSPATH')) {
    exit;
}

class CEP_gravity_hero extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'cep_gravity_hero';
    }

    public function get_title()
    {
        return __('Gravity Hero Scene', 'elementor-ultra-pro');
    }

    public function get_icon()
    {
        return 'eicon-globe';
    }

    public function get_categories()
    {
        return ['elementor-ultra-pro'];
    }

    protected function _register_controls()
    {
        // ----------------------------------------------------------------------
        // CONTENT TAB
        // ----------------------------------------------------------------------
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Content', 'elementor-ultra-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => __('Main Title', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'GRAVITY',
            ]
        );

        $this->add_control(
            'word_1',
            [
                'label' => __('Sub Word 1', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'DONT',
            ]
        );

        $this->add_control(
            'word_2',
            [
                'label' => __('Sub Word 2', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'LET',
            ]
        );

        $this->add_control(
            'word_3',
            [
                'label' => __('Sub Word 3', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'GO',
            ]
        );

        $this->add_responsive_control(
            'min_height',
            [
                'label' => __('Section Minimum Height (vh)', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 100,
            ]
        );

        $this->end_controls_section();

        // ----------------------------------------------------------------------
        // STYLE TAB : ATMOSPHERE
        // ----------------------------------------------------------------------
        $this->start_controls_section(
            'style_atmosphere',
            [
                'label' => __('Atmosphere & Space', 'elementor-ultra-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'bg_bottom',
            [
                'label' => __('Space Color Bottom', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#0C1116',
            ]
        );

        $this->add_control(
            'bg_top',
            [
                'label' => __('Space Color Top', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#090a0f',
            ]
        );

        $this->add_control(
            'horizon_base',
            [
                'label' => __('Horizon Outer Base', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#038bff',
            ]
        );

        $this->add_control(
            'horizon_mid',
            [
                'label' => __('Horizon Mid Layer', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#51AFFF',
            ]
        );

        $this->add_control(
            'horizon_inner',
            [
                'label' => __('Horizon Inner Edge', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#B0DAFF',
            ]
        );

        $this->add_control(
            'horizon_deep',
            [
                'label' => __('Horizon Deep Glow', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#215496',
            ]
        );

        $this->add_control(
            'earth_shadow',
            [
                'label' => __('Earth Edge Shadow', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => 'rgba(60,105,138,0.85)',
            ]
        );

        $this->end_controls_section();

        // ----------------------------------------------------------------------
        // STYLE TAB : TYPOGRAPHY
        // ----------------------------------------------------------------------
        $this->start_controls_section(
            'style_typography',
            [
                'label' => __('Typography', 'elementor-ultra-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color_start',
            [
                'label' => __('Title Gradient Start', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
            ]
        );

        $this->add_control(
            'title_color_end',
            [
                'label' => __('Title Gradient End', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#38495a',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => __('Title Typography', 'elementor-ultra-pro'),
                'selector' => '{{WRAPPER}} .cep-gravity-title',
            ]
        );

        $this->add_control(
            'sub_color',
            [
                'label' => __('Subtitle Color', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => 'rgb(216, 216, 216)',
                'separator' => 'before',
                'selectors' => [
                    '{{WRAPPER}} .cep-gravity-subtitle span' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'sub_typography',
                'label' => __('Subtitle Typography', 'elementor-ultra-pro'),
                'selector' => '{{WRAPPER}} .cep-gravity-subtitle',
            ]
        );

        $this->end_controls_section();
    }

    private function generate_box_shadows($count)
    {
        $shadows = [];
        // Max widths roughly equivalent to full screen to prevent empty spots during horizontal scaling
        $max_x = 3000;
        $max_y = 2000;

        for ($i = 0; $i < $count; $i++) {
            $shadows[] = rand(1, $max_x) . 'px ' . rand(1, $max_y) . 'px #FFF';
        }

        return implode(', ', $shadows);
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();

        $uid = 'cep-gravity-' . $this->get_id();

        $title = $settings['title'];
        $word1 = $settings['word_1'];
        $word2 = $settings['word_2'];
        $word3 = $settings['word_3'];

        $min_height = absint($settings['min_height']);

        // Star generation strings
        $shadows_small = $this->generate_box_shadows(700);
        $shadows_medium = $this->generate_box_shadows(200);
        $shadows_big = $this->generate_box_shadows(100);

        // Colors
        $bg_bottom = $settings['bg_bottom'];
        $bg_top = $settings['bg_top'];
        $hz_base = $settings['horizon_base'];
        $hz_mid = $settings['horizon_mid'];
        $hz_inner = $settings['horizon_inner'];
        $hz_deep = $settings['horizon_deep'];
        $earth_shadow = $settings['earth_shadow'];

        $tcs = $settings['title_color_start'];
        $tce = $settings['title_color_end'];

        ?>
        <div id="<?php echo esc_attr($uid); ?>" class="cep-gravity-wrapper">
            <!-- Stars -->
            <div class="stars1"></div>
            <div class="stars2"></div>
            <div class="stars3"></div>

            <!-- Horizon -->
            <div class="horizon">
                <div class="glow"></div>
            </div>

            <!-- Earth -->
            <div class="earth"></div>

            <!-- Typography -->
            <div class="cep-gravity-content">
                <?php if ($title): ?>
                    <h1 class="cep-gravity-title"><?php echo wp_kses_post($title); ?></h1>
                <?php endif; ?>

                <div class="cep-gravity-subtitle">
                    <?php if ($word1): ?><span><?php echo esc_html($word1); ?></span><?php endif; ?>
                    <?php if ($word2): ?><span><?php echo esc_html($word2); ?></span><?php endif; ?>
                    <?php if ($word3): ?><span><?php echo esc_html($word3); ?></span><?php endif; ?>
                </div>
            </div>
        </div>

        <style>
            @import url("https://fonts.googleapis.com/css?family=Lato:300,400,700");

            /* Default styles */
            #<?php echo $uid; ?> {
                position: relative;
                width: 100%;
                min-height: <?php echo esc_attr($min_height); ?>vh;
                overflow: hidden;
                font-family: 'Lato', sans-serif;
                background: radial-gradient(ellipse at bottom, <?php echo esc_attr($bg_bottom); ?> 0%, <?php echo esc_attr($bg_top); ?> 100%);
                color: #FFF;
                -webkit-transform: translateZ(0); /* Hardware accelerate component bounds */
            }

            /* ---------- STARS ---------- */
            /* Added will-change and zero-transforms to push huge box-shadow loops to dedicated GPU layers */
            #<?php echo $uid; ?> .stars1,
            #<?php echo $uid; ?> .stars2,
            #<?php echo $uid; ?> .stars3 {
                will-change: transform;
                transform: translateZ(0); 
            }

            #<?php echo $uid; ?> .stars1 {
                width: 1px;
                height: 1px;
                background: transparent;
                box-shadow: <?php echo $shadows_small; ?>;
                animation: cepAnimStar_<?php echo str_replace('-', '_', $uid); ?> 50s linear infinite;
            }
            #<?php echo $uid; ?> .stars1:after {
                content: " ";
                position: absolute;
                top: 2000px;
                width: 1px;
                height: 1px;
                background: transparent;
                box-shadow: <?php echo $shadows_small; ?>;
            }

            #<?php echo $uid; ?> .stars2 {
                width: 2px;
                height: 2px;
                background: transparent;
                box-shadow: <?php echo $shadows_medium; ?>;
                animation: cepAnimStar_<?php echo str_replace('-', '_', $uid); ?> 100s linear infinite;
            }
            #<?php echo $uid; ?> .stars2:after {
                content: " ";
                position: absolute;
                top: 2000px;
                width: 2px;
                height: 2px;
                background: transparent;
                box-shadow: <?php echo $shadows_medium; ?>;
            }

            #<?php echo $uid; ?> .stars3 {
                width: 3px;
                height: 3px;
                background: transparent;
                box-shadow: <?php echo $shadows_big; ?>;
                animation: cepAnimStar_<?php echo str_replace('-', '_', $uid); ?> 150s linear infinite;
            }
            #<?php echo $uid; ?> .stars3:after {
                content: " ";
                position: absolute;
                top: 2000px;
                width: 3px;
                height: 3px;
                background: transparent;
                box-shadow: <?php echo $shadows_big; ?>;
            }

            /* Ensure 3D GPU handling for translations */
            @keyframes cepAnimStar_<?php echo str_replace('-', '_', $uid); ?> {
                from { transform: translateY(0px) translateZ(0); }
                to { transform: translateY(-2000px) translateZ(0); }
            }

            /* ---------- HORIZON ---------- */
            /* Isolating massive filter blurs off the main thread to prevent text layout triggers from re-calculating them */
            #<?php echo $uid; ?> .horizon,
            #<?php echo $uid; ?> .horizon:before,
            #<?php echo $uid; ?> .horizon:after,
            #<?php echo $uid; ?> .horizon .glow {
                will-change: transform; 
                transform: translateZ(0);
            }

            #<?php echo $uid; ?> .horizon {
                position: absolute;
                width: 160%;
                height: 70%;
                border-radius: 100% / 100%;
                background: <?php echo esc_attr($hz_base); ?>;
                filter: blur(30px);
                -webkit-filter: blur(30px);
                left: 50%;
                bottom: -20%;
                margin-left: -80%;
            }
            #<?php echo $uid; ?> .horizon:before {
                content: " ";
                position: absolute;
                width: 81.25%;
                height: 70%;
                border-radius: 100% / 100%;
                background: <?php echo esc_attr($hz_mid); ?>;
                filter: blur(30px);
                -webkit-filter: blur(30px);
                opacity: 0.6;
                margin-left: 9.375%;
            }
            #<?php echo $uid; ?> .horizon:after {
                content: " ";
                position: absolute;
                width: 32%;
                height: 20%;
                border-radius: 650px / 350px;
                background: <?php echo esc_attr($hz_inner); ?>;
                filter: blur(30px);
                -webkit-filter: blur(30px);
                opacity: 0.5;
                margin-left: 34%;
            }
            #<?php echo $uid; ?> .horizon .glow {
                position: absolute;
                width: 100%;
                height: 100%;
                border-radius: 100% / 100%;
                background: <?php echo esc_attr($hz_deep); ?>;
                filter: blur(200px);
                -webkit-filter: blur(200px);
                opacity: 0.7;
                top: -10%;
            }

            /* ---------- EARTH ---------- */
            #<?php echo $uid; ?> .earth {
                position: absolute;
                width: 200%;
                height: 100%;
                background: black;
                border-radius: 100% / 100%;
                left: 50%;
                bottom: -50%;
                margin-left: -100%;
                transform: translateZ(0);
                will-change: transform;
            }
            #<?php echo $uid; ?> .earth:before {
                content: " ";
                position: absolute;
                width: 100%;
                height: 100%;
                border-radius: 100% / 100%;
                box-shadow: inset 0px 0px 62px 20px <?php echo esc_attr($earth_shadow); ?>;
            }
            #<?php echo $uid; ?> .earth:after {
                background: -webkit-linear-gradient(left, rgba(0,0,0,1) 0%, rgba(0,0,0,0) 50%, rgba(0,0,0,1) 100%);
                background: linear-gradient(to right, rgba(0,0,0,1) 0%, rgba(0,0,0,0) 50%, rgba(0,0,0,1) 100%);
                content: " ";
                position: absolute;
                width: 100%;
                height: 100%;
                border-radius: 100% / 100%;
            }

            /* ---------- TYPOGRAPHY ---------- */
            #<?php echo $uid; ?> .cep-gravity-content {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                pointer-events: none;
            }

            #<?php echo $uid; ?> .cep-gravity-title,
            #<?php echo $uid; ?> .cep-gravity-subtitle span {
                will-change: letter-spacing, transform, padding-left;
                transform: translateZ(0);
            }

            #<?php echo $uid; ?> .cep-gravity-title {
                position: absolute;
                font-weight: 300;
                top: 36%;
                left: 0;
                right: 0;
                margin-top: -80px;

                font-size: 130px;
                text-align: center;
                letter-spacing: 20px;
                padding-left: 20px;
                
                background: -webkit-linear-gradient(<?php echo esc_attr($tce); ?>, rgb(219, 221, 224), <?php echo esc_attr($tcs); ?>);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                
                animation: cepAnimGravity_<?php echo str_replace('-', '_', $uid); ?> 6s ease infinite;
            }

            #<?php echo $uid; ?> .cep-gravity-subtitle {
                position: absolute;
                font-weight: 300;
                top: 70%;
                left: 0;
                right: 0;
                
                font-size: 25px;
                text-align: center;
                letter-spacing: 6px;
            }

            #<?php echo $uid; ?> .cep-gravity-subtitle span {
                animation: 6s ease infinite;
                display: inline-block;
                padding: 0 10px;
            }
            
            #<?php echo $uid; ?> .cep-gravity-subtitle span:nth-child(1) { animation-name: cepAnimDont_<?php echo str_replace('-', '_', $uid); ?>; }
            #<?php echo $uid; ?> .cep-gravity-subtitle span:nth-child(2) { animation-name: cepAnimLet_<?php echo str_replace('-', '_', $uid); ?>; }
            #<?php echo $uid; ?> .cep-gravity-subtitle span:nth-child(3) { animation-name: cepAnimGo_<?php echo str_replace('-', '_', $uid); ?>; }

            /* Text Keyframes using translate3d layout engines */
            @keyframes cepAnimGravity_<?php echo str_replace('-', '_', $uid); ?> {
                0% { transform: translate3d(0, -26px, 0); opacity: 0; }
                30%, 80% { letter-spacing: 40px; padding-left: 40px; transform: translate3d(0, 0, 0); opacity: 1; }
                92%, 100% { letter-spacing: 35px; padding-left: 35px; transform: translate3d(0, -4px, 0); opacity: 0; }
            }

            @keyframes cepAnimDont_<?php echo str_replace('-', '_', $uid); ?> {
                0%, 15% { transform: translate3d(0, -26px, 0); opacity: 0; }
                35%, 80% { transform: translate3d(0, 0, 0); opacity: 1; }
                92%, 100% { transform: translate3d(0, -4px, 0); opacity: 0; }
            }

            @keyframes cepAnimLet_<?php echo str_replace('-', '_', $uid); ?> {
                0%, 25% { transform: translate3d(0, -26px, 0); opacity: 0; }
                45%, 80% { transform: translate3d(0, 0, 0); opacity: 1; }
                92%, 100% { transform: translate3d(0, -4px, 0); opacity: 0; }
            }

            @keyframes cepAnimGo_<?php echo str_replace('-', '_', $uid); ?> {
                0%, 35% { transform: translate3d(0, -26px, 0); opacity: 0; }
                55%, 80% { transform: translate3d(0, 0, 0); opacity: 1; }
                92%, 100% { transform: translate3d(0, -4px, 0); opacity: 0; }
            }

            @media (max-width: 1024px) {
                #<?php echo $uid; ?> .cep-gravity-title { font-size: 80px; letter-spacing: 10px; margin-top: -40px; }
                @keyframes cepAnimGravity_<?php echo str_replace('-', '_', $uid); ?> {
                    0% { transform: translate3d(0, -26px, 0); opacity: 0; }
                    30%, 80% { letter-spacing: 20px; padding-left: 20px; transform: translate3d(0, 0, 0); opacity: 1; }
                    92%, 100% { letter-spacing: 15px; padding-left: 15px; transform: translate3d(0, -4px, 0); opacity: 0; }
                }
            }

            @media (max-width: 768px) {
                #<?php echo $uid; ?> .cep-gravity-title { font-size: 50px; letter-spacing: 5px; margin-top: -20px; }
                #<?php echo $uid; ?> .cep-gravity-subtitle { font-size: 16px; top: 60%; }
            }
        </style>
        <?php
    }
}
