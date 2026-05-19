<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_post_excerpt extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_post_excerpt'; }
    public function get_title() { return __( 'Post Excerpt', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-post-excerpt'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Post Excerpt', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_responsive_control( 'excerpt_length', [
            'label'   => __( 'Excerpt Length (Words)', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 55,
            'min'     => 1,
            'max'     => 300,
        ] );

        $this->add_control( 'read_more_text', [
            'label'   => __( 'Read More Text', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( '...', 'elementor-ultra-pro' ),
        ] );

        $this->add_responsive_control( 'align', [
            'label'   => __( 'Alignment', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'left'    => [ 'title' => __('Left','elementor-ultra-pro'), 'icon' => 'eicon-text-align-left' ],
                'center'  => [ 'title' => __('Center','elementor-ultra-pro'), 'icon' => 'eicon-text-align-center' ],
                'right'   => [ 'title' => __('Right','elementor-ultra-pro'), 'icon' => 'eicon-text-align-right' ],
                'justify' => [ 'title' => __('Justified','elementor-ultra-pro'), 'icon' => 'eicon-text-align-justify' ],
            ],
            'selectors' => [ '{{WRAPPER}} .cep-post-excerpt' => 'text-align: {{VALUE}};' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_section', [
            'label' => __( 'Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'text_color', [
            'label'     => __( 'Text Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .cep-post-excerpt' => 'color: {{VALUE}};' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'typography',
            'selector' => '{{WRAPPER}} .cep-post-excerpt',
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $post = get_post();
        if ( ! $post ) return;
        
        $excerpt = get_the_excerpt();
        if ( empty( $excerpt ) ) {
            $excerpt = $post->post_content;
        }

        $excerpt = wp_trim_words( $excerpt, $settings['excerpt_length'], $settings['read_more_text'] );

        echo '<div class="cep-post-excerpt" style="width:100%; transition: 0.3s all;">';
        echo wp_kses_post( $excerpt );
        echo '</div>';
    }
}
