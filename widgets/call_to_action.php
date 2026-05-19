<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_call_to_action extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_call_to_action'; }
    public function get_title() { return __( 'Call to Action', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-call-to-action'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Call to Action', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'skin', [
            'label'   => __( 'Skin', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'classic',
            'options' => [
                'classic' => __( 'Classic', 'elementor-ultra-pro' ),
                'cover'   => __( 'Cover', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'image', [
            'label'   => __( 'Choose Image', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::MEDIA,
            'default' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
        ] );

        $this->add_control( 'title', [
            'label'   => __( 'Title', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Design Your Future', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'description', [
            'label'   => __( 'Description', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXTAREA,
            'default' => __( 'Discover the most advanced tools to build your professional portfolio today.', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'btn_text', [
            'label'   => __( 'Button Text', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Get Started', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'btn_link', [
            'label'   => __( 'Link', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::URL,
            'default' => [ 'url' => '#' ],
        ] );

        $this->add_control( 'ribbon_text', [
            'label'   => __( 'Ribbon Text', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => '',
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_section', [
            'label' => __( 'Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'overlay_color', [
            'label'     => __( 'Overlay Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => 'rgba(0,0,0,0.5)',
            'selectors' => [ '{{WRAPPER}} .cep-cta-overlay' => 'background-color: {{VALUE}};' ],
            'condition' => [ 'skin' => 'cover' ],
        ] );

        $this->add_control( 'btn_bg', [
            'label'     => __( 'Button Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#6c63ff',
            'selectors' => [ '{{WRAPPER}} .cep-cta-btn' => 'background-color: {{VALUE}};' ],
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        $img_url = ! empty( $settings['image']['url'] ) ? esc_url( $settings['image']['url'] ) : '';

        echo '<div class="cep-cta-container cep-cta-skin-' . esc_attr($settings['skin']) . '" style="position:relative; overflow:hidden; border-radius:12px; width:100%; min-height:350px; transition:0.3s all;">';

        if ( $settings['skin'] === 'cover' ) {
            echo '<div class="cep-cta-bg" style="position:absolute; top:0; left:0; width:100%; height:100%; background-image:url(' . $img_url . '); background-size:cover; background-position:center; transition:0.5s all;"></div>';
            echo '<div class="cep-cta-overlay" style="position:absolute; top:0; left:0; width:100%; height:100%; transition:0.3s all;"></div>';
        }

        echo '<div class="cep-cta-content" style="position:relative; padding:50px; color:' . ($settings['skin'] === 'cover' ? '#fff' : '#333') . '; text-align:center; display:flex; flex-direction:column; justify-content:center; align-items:center; height:100%; min-height:350px;">';
        
        if ( $settings['skin'] === 'classic' && $img_url ) {
            echo '<img src="' . $img_url . '" style="width:100%; max-width:400px; border-radius:8px; margin-bottom:25px; transition:0.4s all;">';
        }

        echo '<h3 style="margin:0; font-size:32px; font-weight:800; line-height:1.2;">' . esc_html($settings['title']) . '</h3>';
        echo '<p style="margin-top:15px; font-size:18px; line-height:1.6; max-width:600px; opacity:0.9;">' . esc_html($settings['description']) . '</p>';
        
        if ( !empty($settings['btn_text']) ) {
            echo '<a href="' . esc_url($settings['btn_link']['url']) . '" class="cep-cta-btn" style="margin-top:30px; color:#fff; padding:15px 40px; border-radius:50px; text-decoration:none; font-weight:700; transition:0.3s all;">' . esc_html($settings['btn_text']) . '</a>';
        }

        echo '</div>'; // End content

        if ( !empty($settings['ribbon_text']) ) {
            echo '<div class="cep-cta-ribbon" style="position:absolute; top:30px; right:-50px; background:#ff4757; color:#fff; padding:10px 60px; transform:rotate(45deg); font-weight:700; font-size:14px; box-shadow:0 5px 15px rgba(0,0,0,0.2);">' . esc_html($settings['ribbon_text']) . '</div>';
        }

        echo '</div>'; // End container
        ?>
        <style>
            .cep-cta-container:hover .cep-cta-bg { transform: scale(1.1); }
            .cep-cta-container:hover .cep-cta-content img { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.15); }
            .cep-cta-btn:hover { background-color: #564fcc !important; transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
        </style>
        <?php
    }
}
