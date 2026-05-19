<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_social_share extends \Elementor\Widget_Base {
    public function get_name()       { return 'cep_social_share'; }
    public function get_title()      { return __('Social Buttons', 'elementor-ultra-pro'); }
    public function get_icon()       { return 'eicon-share'; }
    public function get_categories() { return ['elementor-ultra-pro']; }
    public function get_keywords()   { return ['share','social','facebook','twitter','cep']; }

    protected function register_controls() {
        $this->start_controls_section('content_section', [
            'label' => __('Social Icons & Links', 'elementor-ultra-pro'),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);
        
        $repeater = new \Elementor\Repeater();
        
        $repeater->add_control('icon', [
            'label'   => __('Icon', 'elementor-ultra-pro'),
            'type'    => \Elementor\Controls_Manager::ICONS,
            'default' => [
                'value'   => 'fab fa-facebook-f',
                'library' => 'fa-brands',
            ],
            // Ensures Elementor loads FontAwesome inline or external CSS strictly for this icon
        ]);
        
        $repeater->add_control('url', [
            'label'       => __('Custom Link', 'elementor-ultra-pro'),
            'description' => __('Enter the specific sharing URL or your directly connected profile link.', 'elementor-ultra-pro'),
            'type'        => \Elementor\Controls_Manager::URL, 'dynamic' => [ 'active' => true ],
            'placeholder' => __('https://...', 'elementor-ultra-pro'),
            'default'     => [
                'url'         => '',
                'is_external' => true,
                'nofollow'    => false,
            ]
        ]);
        
        $repeater->add_control('bg_color', [
            'label'     => __('Brand Background Color', 'elementor-ultra-pro'),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ],
            'default'   => '#1877f2',
            // Applying inline dynamically
        ]);
        
        $this->add_control('social_items', [
            'label'       => __('Social Items', 'elementor-ultra-pro'),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $repeater->get_controls(),
            'default'     => [
                [
                    'icon'     => ['value' => 'fab fa-facebook-f', 'library' => 'fa-brands'],
                    'bg_color' => '#1877f2',
                    'url'      => ['url' => 'https://facebook.com/sharer/sharer.php?u=']
                ],
                [
                    'icon'     => ['value' => 'fab fa-twitter', 'library' => 'fa-brands'],
                    'bg_color' => '#1da1f2',
                    'url'      => ['url' => 'https://twitter.com/intent/tweet?url=']
                ],
                [
                    'icon'     => ['value' => 'fab fa-whatsapp', 'library' => 'fa-brands'],
                    'bg_color' => '#25d366',
                    'url'      => ['url' => 'https://api.whatsapp.com/send?text=']
                ]
            ],
            // Visual helper rendering icon in standard library
            'title_field' => '<# var iconHTML = elementor.helpers.renderIcon( this, icon, {}, "i", "panel" ); #>{{{ iconHTML || "Social Icon" }}}',
        ]);
        
        $this->add_control('shape', [
            'label'   => __('Icon Shape', 'elementor-ultra-pro'),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'rounded',
            'options' => [
                'rounded' => __('Rounded', 'elementor-ultra-pro'),
                'square'  => __('Square', 'elementor-ultra-pro'),
                'circle'  => __('Circle', 'elementor-ultra-pro'),
            ],
        ]);
        
        $this->add_control('align', [
            'label'   => __( 'Alignment', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'flex-start' => [ 'title' => __('Left','elementor-ultra-pro'), 'icon' => 'eicon-text-align-left' ],
                'center'     => [ 'title' => __('Center','elementor-ultra-pro'), 'icon' => 'eicon-text-align-center' ],
                'flex-end'   => [ 'title' => __('Right','elementor-ultra-pro'), 'icon' => 'eicon-text-align-right' ],
            ],
            'default' => 'center',
            'selectors' => [
                '{{WRAPPER}} .cep-social-wrapper' => 'justify-content: {{VALUE}};',
            ],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('style_section', ['label' => __('Style', 'elementor-ultra-pro'), 'tab' => \Elementor\Controls_Manager::TAB_STYLE]);
        
        $this->add_responsive_control('icon_size', [
            'label'     => __('Icon Size', 'elementor-ultra-pro'),
            'type'      => \Elementor\Controls_Manager::SLIDER,
            'range'     => ['px' => ['min' => 10, 'max' => 100]],
            'default'   => ['size' => 18],
            'selectors' => [
                '{{WRAPPER}} .cep-social-icon' => 'font-size: {{SIZE}}{{UNIT}}; padding: calc({{SIZE}}{{UNIT}} * 0.7); min-width: calc({{SIZE}}{{UNIT}} * 2.4); min-height: calc({{SIZE}}{{UNIT}} * 2.4);',
            ],
        ]);
        
        $this->add_control('icon_color', [
            'label'     => __('Icon Color', 'elementor-ultra-pro'),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'selectors' => [
                '{{WRAPPER}} .cep-social-icon' => 'color: {{VALUE}}; fill: {{VALUE}};',
            ],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $shape_class = 'cep-shape-' . $settings['shape'];
        
        echo '<div class="cep-social-wrapper" style="display: flex; gap: 12px; flex-wrap: wrap;">';
        
        if ( ! empty( $settings['social_items'] ) ) {
            foreach ( $settings['social_items'] as $item ) {
                $target   = !empty($item['url']['is_external']) ? ' target="_blank"' : '';
                $nofollow = !empty($item['url']['nofollow']) ? ' rel="nofollow"' : '';
                $url      = !empty($item['url']['url']) ? esc_url($item['url']['url']) : '#';
                
                // Fallback brand colors locally if user leaves it somehow blank
                $bg_color = !empty($item['bg_color']) ? esc_attr($item['bg_color']) : '#000000';

                echo '<a href="'.$url.'"'.$target.$nofollow.' class="cep-social-icon elementor-repeater-item-' . esc_attr($item['_id']) . ' ' . esc_attr($shape_class) . '" style="background-color: '.$bg_color.'; display:inline-flex; align-items:center; justify-content:center; text-decoration:none; transition: 0.3s all; box-sizing:border-box;">';
                
                // Employs Elementor's native Icon Manager ensuring raw SVG injection OR FontAwesome load triggers
                \Elementor\Icons_Manager::render_icon( $item['icon'], [ 'aria-hidden' => 'true', 'style' => 'width:1em; height:auto;' ] );
                
                echo '</a>';
            }
        }
        
        echo '</div>';
        
        ?>
        <style>
            .cep-shape-rounded { border-radius: 8px; }
            .cep-shape-circle { border-radius: 50%; }
            .cep-shape-square { border-radius: 0; }
            .cep-social-icon:hover { opacity: 0.85; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        </style>
        <?php
    }
}
