<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_carousel extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_carousel'; }
    public function get_title() { return __( 'Universal Carousel', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-carousel'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Carousel Content', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control( 'image', [
            'label'   => __( 'Choose Image', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::MEDIA,
            'default' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
        ] );

        $repeater->add_control( 'title', [
            'label'   => __( 'Title', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Carousel Title', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'slides', [
            'label'   => __( 'Slides', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::REPEATER,
            'fields'  => $repeater->get_controls(),
            'default' => [
                [ 'title' => __( 'Slide #1', 'elementor-ultra-pro' ) ],
                [ 'title' => __( 'Slide #2', 'elementor-ultra-pro' ) ],
                [ 'title' => __( 'Slide #3', 'elementor-ultra-pro' ) ],
            ],
            'title_field' => '{{{ title }}}',
        ] );

        $this->add_responsive_control( 'slides_to_show', [
            'label'   => __( 'Slides to Show', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => '3',
            'options' => [
                '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5',
            ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'slider_settings', [
            'label' => __( 'Slider Settings', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'autoplay', [
            'label'        => __( 'Autoplay', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'default'      => 'yes',
            'return_value' => 'yes',
        ] );

        $this->add_responsive_control( 'autoplay_speed', [
            'label'     => __( 'Autoplay Speed (ms)', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::NUMBER,
            'default'   => 3000,
            'condition' => [ 'autoplay' => 'yes' ],
        ] );

        $this->add_control( 'infinite_loop', [
            'label'        => __( 'Infinite Loop', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'default'      => 'yes',
            'return_value' => 'yes',
        ] );

        $this->add_control( 'show_dots', [
            'label'        => __( 'Show Pagination (Dots)', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'default'      => 'yes',
            'return_value' => 'yes',
        ] );

        $this->add_control( 'show_arrows', [
            'label'        => __( 'Show Navigation (Arrows)', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'default'      => 'yes',
            'return_value' => 'yes',
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_section', [
            'label' => __( 'Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_responsive_control( 'image_height', [
            'label'      => __( 'Slide Height', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px', 'vh' ],
            'default'    => [ 'size' => 300 ],
            'selectors'  => [ '{{WRAPPER}} .cep-carousel-image' => 'height: {{SIZE}}{{UNIT}};' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_navigation', [
            'label'     => __( 'Navigation Arrows', 'elementor-ultra-pro' ),
            'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
            'condition' => [ 'show_arrows' => 'yes' ],
        ] );

        $this->add_control( 'arrows_color', [
            'label'     => __( 'Icon Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev' => 'color: {{VALUE}};',
            ],
        ] );

        $this->add_control( 'arrows_bg_color', [
            'label'     => __( 'Background Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev' => 'background-color: {{VALUE}};',
            ],
        ] );

        $this->add_responsive_control( 'arrows_size', [
            'label'     => __( 'Icon Size', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SLIDER,
            'range'     => [ 'px' => [ 'min' => 10, 'max' => 60 ] ],
            'selectors' => [
                '{{WRAPPER}} .swiper-button-next::after, {{WRAPPER}} .swiper-button-prev::after' => 'font-size: {{SIZE}}{{UNIT}};',
            ],
        ] );

        $this->add_responsive_control( 'arrows_bg_size', [
            'label'     => __( 'Background Size (Width/Height)', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SLIDER,
            'range'     => [ 'px' => [ 'min' => 20, 'max' => 100 ] ],
            'selectors' => [
                '{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; display: flex; align-items: center; justify-content: center;',
            ],
        ] );

        $this->add_responsive_control( 'arrows_border_radius', [
            'label'      => __( 'Border Radius', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%', 'em' ],
            'selectors'  => [
                '{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_pagination', [
            'label'     => __( 'Pagination Dots', 'elementor-ultra-pro' ),
            'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
            'condition' => [ 'show_dots' => 'yes' ],
        ] );

        $this->add_control( 'dots_color', [
            'label'     => __( 'Color (Inactive)', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .swiper-pagination-bullet' => 'background: {{VALUE}}; opacity: 0.5;' ],
        ] );

        $this->add_control( 'dots_active_color', [
            'label'     => __( 'Color (Active)', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .swiper-pagination-bullet-active' => 'background: {{VALUE}}; opacity: 1;' ],
        ] );

        $this->add_responsive_control( 'dots_width', [
            'label'     => __( 'Width', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SLIDER,
            'range'     => [ 'px' => [ 'min' => 4, 'max' => 100 ] ],
            'selectors' => [ '{{WRAPPER}} .swiper-pagination-bullet' => 'width: {{SIZE}}{{UNIT}} !important; box-sizing: border-box !important; display: inline-block !important;' ],
        ] );

        $this->add_responsive_control( 'dots_height', [
            'label'     => __( 'Height', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SLIDER,
            'range'     => [ 'px' => [ 'min' => 4, 'max' => 100 ] ],
            'selectors' => [ '{{WRAPPER}} .swiper-pagination-bullet' => 'height: {{SIZE}}{{UNIT}} !important;' ],
        ] );

        $this->add_responsive_control( 'dots_active_width', [
            'label'     => __( 'Active Bullets Width', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SLIDER,
            'range'     => [ 'px' => [ 'min' => 4, 'max' => 100 ] ],
            'selectors' => [ '{{WRAPPER}} .swiper-pagination-bullet-active' => 'width: {{SIZE}}{{UNIT}} !important;' ],
        ] );

        $this->add_responsive_control( 'dots_border_radius', [
            'label'      => __( 'Border Radius (Roundness)', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%', 'em' ],
            'selectors'  => [ '{{WRAPPER}} .swiper-pagination-bullet' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;' ],
        ] );

        $this->add_responsive_control( 'dots_padding', [
            'label'     => __( 'Carousel Bottom Padding', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SLIDER,
            'range'     => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
            'selectors' => [ '{{WRAPPER}} .cep-universal-carousel' => 'padding-bottom: {{SIZE}}{{UNIT}};' ],
        ] );

        $this->add_responsive_control( 'dots_bottom', [
            'label'     => __( 'Dots Offset (Bottom)', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SLIDER,
            'range'     => [ 'px' => [ 'min' => -50, 'max' => 100 ], '%' => [ 'min' => 0, 'max' => 100 ] ],
            'size_units' => [ 'px', '%' ],
            'selectors' => [ '{{WRAPPER}} .swiper-pagination' => 'bottom: {{SIZE}}{{UNIT}};' ],
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        $slides = $settings['slides'];
        if ( empty($slides) ) return;

        $uid = 'cep-c-' . $this->get_id();

        echo '<div id="' . esc_attr($uid) . '" class="cep-universal-carousel swiper-container" style="overflow:hidden; position:relative; width:100%;">';
        echo '<div class="swiper-wrapper">';

        foreach ( $slides as $slide ) {
            $img_url = ! empty( $slide['image']['url'] ) ? esc_url( $slide['image']['url'] ) : \Elementor\Utils::get_placeholder_image_src();
            echo '<div class="swiper-slide cep-carousel-slide" style="text-align:center;">';
            echo '<div class="cep-carousel-image" style="width:100%; height:300px; background-image:url(' . $img_url . '); background-size:cover; background-position:center; border-radius:12px; transition:0.3s all;"></div>';
            echo '<h4 style="margin-top:15px; font-weight:700;">' . esc_html($slide['title']) . '</h4>';
            echo '</div>';
        }

        echo '</div>'; // End swiper-wrapper

        if ( $settings['show_dots'] === 'yes' ) {
            echo '<div class="swiper-pagination"></div>';
        }
        
        if ( $settings['show_arrows'] === 'yes' ) {
            echo '<div class="swiper-button-next"></div>';
            echo '<div class="swiper-button-prev"></div>';
        }

        echo '</div>'; // End container
        
        $s_m = !empty($settings['slides_to_show_mobile']) ? (int)$settings['slides_to_show_mobile'] : 1;
        $s_t = !empty($settings['slides_to_show_tablet']) ? (int)$settings['slides_to_show_tablet'] : 2;
        $s_d = !empty($settings['slides_to_show']) ? (int)$settings['slides_to_show'] : 3;
        $speed = !empty($settings['autoplay_speed']) ? (int)$settings['autoplay_speed'] : 3000;
        ?>
        <script>
        function cep_init_carousel_<?php echo esc_js( str_replace('-', '_', $uid) ); ?>() {
            var widget = document.getElementById('<?php echo esc_js($uid); ?>');
            if ( !widget || widget.swiper ) return;
            
            var swiperOptions = {
                slidesPerView: <?php echo $s_m; ?>,
                spaceBetween: 30,
                loop: <?php echo $settings['infinite_loop'] === 'yes' ? 'true' : 'false'; ?>,
                autoplay: <?php echo $settings['autoplay'] === 'yes' ? '{ delay: ' . $speed . ', disableOnInteraction: false }' : 'false'; ?>,
                pagination: {
                    el: widget.querySelector('.swiper-pagination'),
                    clickable: true,
                },
                navigation: {
                    nextEl: widget.querySelector('.swiper-button-next'),
                    prevEl: widget.querySelector('.swiper-button-prev'),
                },
                breakpoints: {
                    320: { slidesPerView: <?php echo $s_m; ?> },
                    768: { slidesPerView: <?php echo $s_t; ?> },
                    1024: { slidesPerView: <?php echo $s_d; ?> }
                }
            };

            if ( 'undefined' === typeof Swiper ) {
                if ( window.elementorFrontend && window.elementorFrontend.utils && window.elementorFrontend.utils.swiper ) {
                    new window.elementorFrontend.utils.swiper( widget, swiperOptions ).then( function(newSwiper) {
                        widget.swiper = newSwiper;
                    });
                } else {
                    setTimeout(cep_init_carousel_<?php echo esc_js( str_replace('-', '_', $uid) ); ?>, 500);
                }
            } else {
                widget.swiper = new Swiper( widget, swiperOptions );
            }
        }

        if ( window.elementorFrontend && window.elementorFrontend.isEditMode() ) {
            // Give Elementor a moment to render the iframe widgets
            setTimeout(cep_init_carousel_<?php echo esc_js( str_replace('-', '_', $uid) ); ?>, 300);
        } else {
            // Frontend
            if ( document.readyState === 'loading' ) {
                document.addEventListener('DOMContentLoaded', cep_init_carousel_<?php echo esc_js( str_replace('-', '_', $uid) ); ?>);
            } else {
                cep_init_carousel_<?php echo esc_js( str_replace('-', '_', $uid) ); ?>();
            }
        }
        </script>
        <?php
    }
}
