<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_price_table extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_price_table'; }
    public function get_title() { return __( 'Price Table', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-price-table'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'header_section', [
            'label' => __( 'Header', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'title', [
            'label'   => __( 'Title', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ],
            'default' => __( 'Pro', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'subtitle', [
            'label'   => __( 'Description', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ],
            'default' => __( 'Premium options for you', 'elementor-ultra-pro' ),
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'pricing_section', [
            'label' => __( 'Pricing', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'currency', [
            'label'   => __( 'Currency Symbol', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => '$',
        ] );

        $this->add_control( 'price', [
            'label'   => __( 'Price', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ],
            'default' => '39',
        ] );

        $this->add_control( 'period', [
            'label'   => __( 'Sale Period', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ],
            'default' => 'Monthly',
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'features_section', [
            'label' => __( 'Features', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control( 'text', [
            'label'   => __( 'Text', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ],
            'default' => __( 'List Item', 'elementor-ultra-pro' ),
        ] );

        $repeater->add_control( 'icon', [
            'label'   => __( 'Icon', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::ICONS,
            'default' => [
                'value'   => 'far fa-check-circle',
                'library' => 'fa-regular',
            ],
        ] );

        $repeater->add_control( 'icon_color', [
            'label'     => __( 'Icon Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} {{CURRENT_ITEM}} i, {{WRAPPER}} {{CURRENT_ITEM}} svg' => 'color: {{VALUE}}; fill: {{VALUE}};' ],
        ] );

        $this->add_control( 'features_list', [
            'label'   => __( 'List Items', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::REPEATER,
            'fields'  => $repeater->get_controls(),
            'default' => [
                [ 'text' => __( 'Responsive Design', 'elementor-ultra-pro' ), 'icon' => ['value' => 'far fa-check-circle', 'library' => 'fa-regular'] ],
                [ 'text' => __( '24/7 Support', 'elementor-ultra-pro' ), 'icon' => ['value' => 'far fa-check-circle', 'library' => 'fa-regular'] ],
                [ 'text' => __( 'Premium Themes', 'elementor-ultra-pro' ), 'icon' => ['value' => 'far fa-check-circle', 'library' => 'fa-regular'] ],
            ],
            'title_field' => '{{{ text }}}',
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'action_section', [
            'label' => __( 'Footer Action', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'btn_text', [
            'label'   => __( 'Button Text', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ],
            'default' => __( 'Click Here', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'btn_link', [
            'label'   => __( 'Button Link', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::URL, 'dynamic' => [ 'active' => true ],
        ] );

        $this->add_control( 'ribbon', [
            'label'   => __( 'Ribbon', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SWITCHER,
            'default' => '',
        ] );

        $this->add_control( 'ribbon_title', [
            'label'     => __( 'Ribbon Title', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::TEXT,
            'default'   => __( 'Popular', 'elementor-ultra-pro' ),
            'condition' => [ 'ribbon' => 'yes' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_head', [
            'label' => __( 'Style - Header', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'head_bg', [
            'label'     => __( 'Background Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#6c63ff',
            'selectors' => [ '{{WRAPPER}} .cep-pt-header' => 'background-color: {{VALUE}};' ],
        ] );

        $this->add_control( 'head_color', [
            'label'     => __( 'Text Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .cep-pt-header h3, {{WRAPPER}} .cep-pt-header p' => 'color: {{VALUE}};' ],
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();

        echo '<div class="cep-price-table-wrapper" style="background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 30px rgba(0,0,0,0.08); text-align: center; position: relative;">';

        if ( $settings['ribbon'] === 'yes' && !empty($settings['ribbon_title']) ) {
            echo '<div class="cep-pt-ribbon" style="position: absolute; right: -35px; top: 20px; background: #e63946; color: #fff; padding: 5px 40px; transform: rotate(45deg); font-weight: 700; font-size: 13px; letter-spacing: 1px; text-transform: uppercase; z-index: 10;">' . esc_html($settings['ribbon_title']) . '</div>';
        }

        echo '<div class="cep-pt-header" style="padding: 40px 20px;">';
        if( !empty($settings['title']) ) echo '<h3 style="margin: 0 0 10px 0; font-size: 26px; font-weight: 700;">' . esc_html($settings['title']) . '</h3>';
        if( !empty($settings['subtitle']) ) echo '<p style="margin: 0; font-size: 15px; opacity: 0.9;">' . esc_html($settings['subtitle']) . '</p>';
        echo '</div>'; 

        echo '<div class="cep-pt-pricing" style="padding: 30px 20px 20px; color: #333;">';
        echo '<span class="cep-pt-currency" style="font-size: 30px; vertical-align: super; font-weight: 500;">' . esc_html($settings['currency']) . '</span>';
        echo '<span class="cep-pt-price" style="font-size: 60px; font-weight: 700; line-height: 1;">' . esc_html($settings['price']) . '</span>';
        if( !empty($settings['period']) ) echo '<span class="cep-pt-period" style="display: block; font-size: 14px; color: #888; font-weight: 500; text-transform: uppercase; margin-top: 10px;">/ ' . esc_html($settings['period']) . '</span>';
        echo '</div>'; 

        echo '<div class="cep-pt-features" style="padding: 20px 30px;">';
        if ( !empty($settings['features_list']) ) {
            echo '<ul style="list-style: none; padding: 0; margin: 0; text-align: left;">';
            foreach ( $settings['features_list'] as $item ) {
                echo '<li class="elementor-repeater-item-' . esc_attr($item['_id']) . '" style="padding: 12px 0; border-top: 1px solid #eee; display: flex; align-items: center; justify-content: center; gap: 10px; color: #555; font-size: 16px;">';
                \Elementor\Icons_Manager::render_icon( $item['icon'], [ 'aria-hidden' => 'true', 'style' => 'width:18px; height:20px; flex-shrink:0;' ] );
                echo '<span>' . wp_kses_post($item['text']) . '</span>';
                echo '</li>';
            }
            echo '</ul>';
        }
        echo '</div>'; 

        echo '<div class="cep-pt-footer" style="padding: 30px 20px 40px;">';
        if ( !empty($settings['btn_text']) ) {
            $btn_url = !empty($settings['btn_link']['url']) ? esc_url($settings['btn_link']['url']) : '#';
            $target = !empty($settings['btn_link']['is_external']) ? ' target="_blank"' : '';
            $nofollow = !empty($settings['btn_link']['nofollow']) ? ' rel="nofollow"' : '';
            echo '<a href="' . $btn_url . '"' . $target . $nofollow . ' class="cep-pt-btn" style="display: inline-block; background: #6c63ff; color: #fff; padding: 15px 40px; border-radius: 50px; text-decoration: none; font-weight: 600; font-size: 16px; transition: 0.3s all;">' . esc_html($settings['btn_text']) . '</a>';
        }
        echo '</div>'; 

        echo '</div>';
        ?>
        <style>
            .cep-price-table-wrapper:hover { transform: translateY(-10px); box-shadow: 0 15px 40px rgba(0,0,0,0.12); }
            .cep-price-table-wrapper { transition: 0.3s all; }
            .cep-pt-btn:hover { background: #564fcc !important; transform: scale(1.05); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
            .cep-pt-features li:first-child { border-top: none !important; }
        </style>
        <?php
    }
}
