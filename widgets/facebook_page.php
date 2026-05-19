<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_facebook_page extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_facebook_page'; }
    public function get_title() { return __( 'Facebook Page', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-facebook'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Facebook Page Settings', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'page_url', [
            'label'       => __( 'Page URL', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => 'https://www.facebook.com/facebook',
            'placeholder' => 'https://www.facebook.com/your-page',
            'label_block' => true,
        ] );

        $this->add_control( 'tabs', [
            'label'       => __( 'Tabs', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::SELECT2,
            'multiple'    => true,
            'default'     => [ 'timeline' ],
            'options'     => [
                'timeline' => __( 'Timeline', 'elementor-ultra-pro' ),
                'events'   => __( 'Events', 'elementor-ultra-pro' ),
                'messages' => __( 'Messages', 'elementor-ultra-pro' ),
            ],
            'label_block' => true,
        ] );

        $this->add_control( 'small_header', [
            'label'        => __( 'Small Header', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'default'      => '',
            'return_value' => 'true',
        ] );

        $this->add_control( 'hide_cover', [
            'label'        => __( 'Hide Cover', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'default'      => '',
            'return_value' => 'true',
        ] );

        $this->add_control( 'show_facepile', [
            'label'        => __( 'Show Friend\'s Faces', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'default'      => 'yes',
            'return_value' => 'true',
        ] );

        $this->add_control( 'adapt_container_width', [
            'label'        => __( 'Adapt to plugin container width', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'default'      => 'yes',
            'return_value' => 'true',
        ] );

        $this->add_responsive_control( 'height', [
            'label'   => __( 'Height', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SLIDER,
            'range'   => [ 'px' => [ 'min' => 100, 'max' => 1000 ] ],
            'default' => [ 'size' => 500 ],
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        if ( empty( $settings['page_url'] ) ) return;

        $page_url = urlencode( $settings['page_url'] );
        $tabs = implode( ',', $settings['tabs'] );
        $small_header = ($settings['small_header'] === 'true') ? 'true' : 'false';
        $hide_cover = ($settings['hide_cover'] === 'true') ? 'true' : 'false';
        $show_facepile = ($settings['show_facepile'] === 'true') ? 'true' : 'false';
        $adapt_width = ($settings['adapt_container_width'] === 'true') ? 'true' : 'false';
        $height = $settings['height']['size'] ?: 500;

        $src = "https://www.facebook.com/plugins/page.php?href={$page_url}&tabs={$tabs}&small_header={$small_header}&adapt_container_width={$adapt_width}&hide_cover={$hide_cover}&show_facepile={$show_facepile}&height={$height}";

        echo '<div class="cep-facebook-page-wrapper" style="width:100%; border-radius: 8px; overflow: hidden; height:' . $height . 'px;">';
        echo '<iframe src="' . esc_url($src) . '" width="100%" height="' . esc_attr($height) . '" style="border:none;overflow:hidden; width:100%;" scrolling="no" frameborder="0" allowfullscreen="true" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"></iframe>';
        echo '</div>';
    }
}
