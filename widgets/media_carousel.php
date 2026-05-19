<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_media_carousel extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_media_carousel'; }
    public function get_title() { return __( 'Media Carousel', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-media-carousel'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Media Carousel', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control( 'image', [
            'label'   => __( 'Image', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::MEDIA,
            'default' => [],
        ] );

        $this->add_control( 'slides', [
            'label'   => __( 'Slides', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::REPEATER,
            'fields'  => $repeater->get_controls(),
            'default' => [
                [ 'image' => [] ],
                [ 'image' => [] ],
                [ 'image' => [] ],
            ],
        ] );

        $this->add_responsive_control( 'slides_to_show', [
            'label'   => __( 'Slides to Show', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 3,
            'min'     => 1,
            'max'     => 10,
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_section', [
            'label' => __( 'Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_responsive_control( 'slide_height', [
            'label'      => __( 'Slide Height', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px', 'vh' ],
            'default'    => [ 'size' => 300 ],
            'selectors'  => [ '{{WRAPPER}} .cep-media-slide' => 'height: {{SIZE}}{{UNIT}};' ],
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        $slides = $settings['slides'];
        if ( empty( $slides ) ) return;

        $uid = 'cep-mc-' . $this->get_id();

        echo '<div id="' . esc_attr($uid) . '" class="cep-media-carousel swiper-container" style="overflow:hidden; width:100%;">';
        echo '<div class="swiper-wrapper">';

        foreach ( $slides as $slide ) {
            $img_url = ! empty( $slide['image']['url'] ) ? esc_url( $slide['image']['url'] ) : '';
            if ( empty( $img_url ) ) continue;

            echo '<div class="swiper-slide cep-media-slide" style="height:300px; background:#f4f4f4;">';
            echo '<img src="' . $img_url . '" style="width:100%; height:100%; object-fit:cover;">';
            echo '</div>';
        }

        echo '</div>'; // End wrapper
        echo '</div>'; // End container
        
        ?>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof Swiper !== 'undefined') {
                new Swiper('#<?php echo esc_js($uid); ?>', {
                    slidesPerView: <?php echo (int)($settings['slides_to_show'] ?: 3); ?>,
                    spaceBetween: 30,
                    loop: true,
                    autoplay: { delay: 3000, disableOnInteraction: false },
                    breakpoints: {
                        320: { slidesPerView: 1 },
                        768: { slidesPerView: 2 },
                        1024: { slidesPerView: <?php echo (int)($settings['slides_to_show'] ?: 3); ?> }
                    }
                });
            }
        });
        </script>
        <?php
    }
}
