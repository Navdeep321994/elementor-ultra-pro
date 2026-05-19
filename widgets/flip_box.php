<?php
if (!defined('ABSPATH'))
    exit;

class CEP_flip_box extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'cep_flip_box';
    }
    public function get_title()
    {
        return __('Flip Box', 'elementor-ultra-pro');
    }
    public function get_icon()
    {
        return 'eicon-flip-box';
    }
    public function get_categories()
    {
        return ['elementor-ultra-pro'];
    }

    protected function register_controls()
    {
        // Front Side
        $this->start_controls_section('section_side_front', [
            'label' => __('Front Side', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('front_icon', [
            'label' => __('Icon (Optional)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::ICONS,
            'default' => ['value' => 'fas fa-star', 'library' => 'solid'],
        ]);

        $this->add_control('front_image', [
            'label' => __('Image', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::MEDIA,
            'dynamic' => ['active' => true],
        ]);

        $this->add_control('front_title', [
            'label' => __('Title', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'dynamic' => ['active' => true],
            'default' => __('This is the Front Title', 'elementor-ultra-pro'),
        ]);

        $this->add_control('front_description', [
            'label' => __('Description', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'dynamic' => ['active' => true],
            'default' => __('Add some text here relating to the front image or icon.', 'elementor-ultra-pro'),
        ]);

        $this->end_controls_section();

        // Back Side
        $this->start_controls_section('section_side_back', [
            'label' => __('Back Side', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('back_image', [
            'label' => __('Image', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::MEDIA,
            'dynamic' => ['active' => true],
        ]);

        $this->add_control('back_title', [
            'label' => __('Title', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'dynamic' => ['active' => true],
            'default' => __('This is the Back Title', 'elementor-ultra-pro'),
        ]);

        $this->add_control('back_description', [
            'label' => __('Description', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'dynamic' => ['active' => true],
            'default' => __('Add your detailed description for the back side here.', 'elementor-ultra-pro'),
        ]);

        $this->add_control('btn_text', [
            'label' => __('Button Text', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'dynamic' => ['active' => true],
            'default' => __('Click Here', 'elementor-ultra-pro'),
        ]);

        $this->add_control('btn_link', [
            'label' => __('Link', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::URL,
            'dynamic' => ['active' => true],
            'default' => ['url' => '#'],
        ]);

        $this->end_controls_section();

        // Settings section
        $this->start_controls_section('section_settings', [
            'label' => __('Settings', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('flip_effect', [
            'label' => __('Flip Effect', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'flip-h',
            'options' => [
                'flip-h' => __('Flip Horizontal', 'elementor-ultra-pro'),
                'flip-v' => __('Flip Vertical', 'elementor-ultra-pro'),
            ],
        ]);

        $this->add_responsive_control('height', [
            'label' => __('Height', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'range' => ['px' => ['min' => 100, 'max' => 1000]],
            'default' => ['size' => 300],
            'selectors' => ['{{WRAPPER}} .cep-fb-container' => 'height: {{SIZE}}{{UNIT}};'],
        ]);

        $this->end_controls_section();

        // Style section
        $this->start_controls_section('style_front', [
            'label' => __('Front Styling', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('front_bg', [
            'label' => __('Background', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#6c63ff',
            'selectors' => ['{{WRAPPER}} .cep-fb-front' => 'background-color: {{VALUE}};'],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('style_back', [
            'label' => __('Back Styling', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('back_bg', [
            'label' => __('Background', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#2d3436',
            'selectors' => ['{{WRAPPER}} .cep-fb-back' => 'background-color: {{VALUE}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $uid = 'cep-fb-' . $this->get_id();
        $effect_class = 'cep-fb-effect-' . $settings['flip_effect'];

        echo '<div class="cep-fb-container ' . $effect_class . '" style="perspective: 1000px; width: 100%;">';
        echo '<div class="cep-fb-flipper" style="position: relative; width: 100%; height: 100%; transition: transform 0.6s ease-in-out; transform-style: preserve-3d;">';

        // Front
        echo '<div class="cep-fb-front" style="position: absolute; top:0; left:0; width:100%; height:100%; backface-visibility: hidden; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 30px; border-radius: 12px; color:#fff; text-align:center;">';

        if (!empty($settings['front_image']['url'])) {
            echo '<img src="' . esc_url($settings['front_image']['url']) . '" style="max-width: 100%; height: auto; max-height: 120px; border-radius: 8px; margin-bottom: 20px; object-fit: cover;" alt="' . esc_attr($settings['front_title']) . '">';
        } elseif (!empty($settings['front_icon']['value'])) {
            echo '<div style="font-size: 50px; margin-bottom: 20px;">';
            \Elementor\Icons_Manager::render_icon($settings['front_icon'], ['aria-hidden' => 'true']);
            echo '</div>';
        }

        echo '<h3 style="margin:0; font-size: 24px; font-weight: 700;">' . esc_html($settings['front_title']) . '</h3>';
        echo '<p style="margin-top: 15px; font-size: 15px; opacity: 0.9;">' . wp_kses_post($settings['front_description']) . '</p>';
        echo '</div>';

        // Back
        $back_transform = $settings['flip_effect'] === 'flip-v' ? 'rotateX(180deg)' : 'rotateY(180deg)';
        echo '<div class="cep-fb-back" style="position: absolute; top:0; left:0; width:100%; height:100%; backface-visibility: hidden; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 30px; border-radius: 12px; color:#fff; text-align:center; transform: ' . $back_transform . ';">';

        if (!empty($settings['back_image']['url'])) {
            echo '<img src="' . esc_url($settings['back_image']['url']) . '" style="max-width: 100%; height: auto; max-height: 120px; border-radius: 8px; margin-bottom: 20px; object-fit: cover;" alt="' . esc_attr($settings['back_title']) . '">';
        }

        echo '<h3 style="margin:0; font-size: 24px; font-weight: 700;">' . esc_html($settings['back_title']) . '</h3>';
        echo '<p style="margin-top: 15px; font-size: 15px; opacity: 0.9;">' . wp_kses_post($settings['back_description']) . '</p>';

        if (!empty($settings['btn_text'])) {
            $is_external = !empty($settings['btn_link']['is_external']) ? ' target="_blank"' : '';
            $is_nofollow = !empty($settings['btn_link']['nofollow']) ? ' rel="nofollow"' : '';
            echo '<a href="' . esc_url($settings['btn_link']['url']) . '"' . $is_external . $is_nofollow . ' style="margin-top: 25px; background: #fff; color: #333; padding: 10px 25px; border-radius: 50px; text-decoration: none; font-weight: 700; font-size: 14px; transition: 0.3s all;">' . esc_html($settings['btn_text']) . '</a>';
        }
        echo '</div>'; // End Back

        echo '</div>'; // End Flipper
        echo '</div>'; // End Container

    }
}
