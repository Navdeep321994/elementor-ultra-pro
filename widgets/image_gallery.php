<?php
/**
 * CEP Image Gallery Widget – filterable masonry/grid gallery.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_image_gallery extends \Elementor\Widget_Base {
    public function get_name()       { return 'cep_image_gallery'; }
    public function get_title()      { return esc_html__( 'Image Gallery', 'elementor-ultra-pro' ); }
    public function get_icon()       { return 'eicon-gallery-grid'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    public function get_keywords()   { return [ 'gallery', 'images', 'grid', 'masonry', 'cep' ]; }

    protected function register_controls() {
        $this->start_controls_section( 'content', [ 'label' => __( 'Gallery', 'elementor-ultra-pro' ) ] );

        $this->add_control( 'gallery', [
            'label'      => __( 'Add Images', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::GALLERY, 'dynamic' => [ 'active' => true ], 
            'show_label' => false,
        ] );

        $this->add_control( 'layout', [
            'label'   => __( 'Layout', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'grid',
            'options' => [
                'grid'    => __( 'Grid', 'elementor-ultra-pro' ),
                'masonry' => __( 'Masonry', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'columns', [
            'label'   => __( 'Columns', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => '3',
            'options' => [ '2'=>'2','3'=>'3','4'=>'4','5'=>'5','6'=>'6' ],
        ] );

        $this->add_responsive_control( 'gap', [
            'label'      => __( 'Gap (px)', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
            'default'    => [ 'size' => 12 ],
            'selectors'  => [ '{{WRAPPER}} .cep-gallery' => 'gap: {{SIZE}}px' ],
        ] );

        $this->add_control( 'aspect_ratio', [
            'label'   => __( 'Image Ratio (Grid)', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => '66',
            'options' => [ '56'=>'16:9','66'=>'3:2','75'=>'4:3','100'=>'1:1','133'=>'3:4' ],
        ] );

        $this->add_control( 'lightbox', [
            'label'        => __( 'Enable Lightbox', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'hover_effect', [
            'label'   => __( 'Hover Effect', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'zoom',
            'options' => [
                'zoom'    => __( 'Zoom', 'elementor-ultra-pro' ),
                'fade'    => __( 'Fade Overlay', 'elementor-ultra-pro' ),
                'none'    => __( 'None', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style', [ 'label' => __( 'Style', 'elementor-ultra-pro' ), 'tab' => \Elementor\Controls_Manager::TAB_STYLE ] );
        $this->add_responsive_control( 'border_radius', [
            'label'      => __( 'Border Radius', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 30 ] ],
            'default'    => [ 'size' => 8 ],
            'selectors'  => [ '{{WRAPPER}} .cep-gallery__item' => 'border-radius: {{SIZE}}px; overflow:hidden;' ],
        ] );
        $this->add_control( 'overlay_color', [
            'label'     => __( 'Hover Overlay Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'rgba(108,99,255,0.6)',
            'selectors' => [ '{{WRAPPER}} .cep-gallery__overlay' => 'background: {{VALUE}}' ],
        ] );
        $this->end_controls_section();
    }

    protected function render() {
        $s        = $this->get_settings_for_display();
        $gallery  = $s['gallery'] ?? [];
        if ( empty( $gallery ) ) return;
        $cols     = intval( $s['columns'] ?? 3 );
        $layout   = $s['layout'] ?? 'grid';
        $ratio    = $s['aspect_ratio'] ?? '66';
        $lightbox = $s['lightbox'] === 'yes';
        $hover    = $s['hover_effect'] ?? 'zoom';
        ?>
        <div class="cep-gallery cep-gallery--<?php echo esc_attr($layout); ?> cep-gallery--hover-<?php echo esc_attr($hover); ?>"
             style="--cep-cols:<?php echo $cols; ?>;"
             data-lightbox="<?php echo $lightbox ? '1' : '0'; ?>">
            <?php foreach ( $gallery as $img ) :
                $url  = esc_url( $img['url'] );
                $full = esc_url( wp_get_attachment_image_url( $img['id'], 'full' ) ?: $url );
                $alt  = esc_attr( get_post_meta( $img['id'], '_wp_attachment_image_alt', true ) );
                ?>
                <div class="cep-gallery__item" <?php echo $lightbox ? 'data-full="'.$full.'"' : ''; ?>>
                    <div class="cep-gallery__thumb" style="padding-bottom:<?php echo esc_attr($ratio); ?>%;">
                        <img src="<?php echo $url; ?>" alt="<?php echo $alt; ?>" loading="lazy" />
                        <div class="cep-gallery__overlay">
                            <?php if ($lightbox) : ?><span class="cep-gallery__icon"><i class="fas fa-expand-alt"></i></span><?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <!-- Lightbox -->
        <div class="cep-lightbox" style="display:none;">
            <div class="cep-lightbox__backdrop"></div>
            <div class="cep-lightbox__inner">
                <button class="cep-lightbox__close"><i class="fas fa-times"></i></button>
                <button class="cep-lightbox__prev"><i class="fas fa-chevron-left"></i></button>
                <img src="" alt="" class="cep-lightbox__img" />
                <button class="cep-lightbox__next"><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
        <?php
    }
}
