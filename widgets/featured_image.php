<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_featured_image extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_featured_image'; }
    public function get_title() { return __( 'Featured Image', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-featured-image'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Featured Image', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'image_size', [
            'label'   => __( 'Image Size', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'large',
            'options' => [
                'thumbnail'    => __( 'Thumbnail', 'elementor-ultra-pro' ),
                'medium'       => __( 'Medium', 'elementor-ultra-pro' ),
                'medium_large' => __( 'Medium Large', 'elementor-ultra-pro' ),
                'large'        => __( 'Large', 'elementor-ultra-pro' ),
                'full'         => __( 'Full', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'link_to', [
            'label'   => __( 'Link', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'post',
            'options' => [
                'none'   => __( 'None', 'elementor-ultra-pro' ),
                'file'   => __( 'Media File', 'elementor-ultra-pro' ),
                'post'   => __( 'Post Permalink', 'elementor-ultra-pro' ),
                'custom' => __( 'Custom URL', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'custom_url', [
            'label'     => __( 'Custom URL', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::URL,
            'condition' => [ 'link_to' => 'custom' ],
        ] );

        $this->add_responsive_control( 'align', [
            'label'   => __( 'Alignment', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'left'   => [ 'title' => __('Left','elementor-ultra-pro'), 'icon' => 'eicon-text-align-left' ],
                'center' => [ 'title' => __('Center','elementor-ultra-pro'), 'icon' => 'eicon-text-align-center' ],
                'right'  => [ 'title' => __('Right','elementor-ultra-pro'), 'icon' => 'eicon-text-align-right' ],
            ],
            'selectors' => [ '{{WRAPPER}} .cep-featured-image-wrapper' => 'text-align: {{VALUE}};' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_section', [
            'label' => __( 'Image Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_responsive_control( 'width', [
            'label'      => __( 'Width', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ '%', 'px', 'vw' ],
            'default'    => [ 'unit' => '%', 'size' => 100 ],
            'selectors'  => [ '{{WRAPPER}} .cep-featured-image-wrapper img' => 'width: {{SIZE}}{{UNIT}};' ],
        ] );

        $this->add_responsive_control( 'height', [
            'label'      => __( 'Height', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px', 'vh' ],
            'selectors'  => [ '{{WRAPPER}} .cep-featured-image-wrapper img' => 'height: {{SIZE}}{{UNIT}}; object-fit: cover;' ],
        ] );

        $this->add_responsive_control( 'border_radius', [
            'label'     => __( 'Border Radius', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::DIMENSIONS,
            'selectors' => [ '{{WRAPPER}} .cep-featured-image-wrapper img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Box_Shadow::get_type(), [
            'name'     => 'image_shadow',
            'selector' => '{{WRAPPER}} .cep-featured-image-wrapper img',
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        if ( ! has_post_thumbnail() ) {
            if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
                echo '<div style="padding:40px; border:2px dashed #ccc; text-align:center; color:#aaa;">Post has no Featured Image.</div>';
            }
            return;
        }

        $settings = $this->get_settings_for_display();
        $thumb_id = get_post_thumbnail_id();
        $img_src = wp_get_attachment_image_src( $thumb_id, $settings['image_size'] );
        $link = '';

        if ( $settings['link_to'] === 'file' ) {
            $link = wp_get_attachment_url( $thumb_id );
        } elseif ( $settings['link_to'] === 'post' ) {
            $link = get_permalink();
        } elseif ( $settings['link_to'] === 'custom' ) {
            $link = $settings['custom_url']['url'];
        }

        echo '<div class="cep-featured-image-wrapper" style="width:100%; transition:0.3s all;">';
        if ( !empty($link) ) {
            $target = $settings['custom_url']['is_external'] ? ' target="_blank"' : '';
            echo '<a href="' . esc_url($link) . '"' . $target . '>';
        }
        
        the_post_thumbnail( $settings['image_size'], [ 'style' => 'max-width:100%; height:auto; transition:0.3s all;' ] );

        if ( !empty($link) ) {
            echo '</a>';
        }
        echo '</div>';
    }
}
