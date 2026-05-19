<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_testimonial_carousel extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_testimonial_carousel'; }
    public function get_title() { return __( 'Testimonial Carousel', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-testimonial-carousel'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    public function get_script_depends() { return [ 'swiper' ]; }
    public function get_style_depends() { return [ 'swiper' ]; }

    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Testimonials', 'elementor-ultra-pro' ),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );
        
        $repeater = new \Elementor\Repeater();
        
        $repeater->add_control( 'content', [
            'label' => __( 'Content', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA, 'dynamic' => [ 'active' => true ],
            'default' => __( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 'elementor-ultra-pro' ),
        ] );

        $repeater->add_control( 'image', [
            'label' => __( 'Image', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::MEDIA, 'dynamic' => [ 'active' => true ],
            'default' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
        ] );

        $repeater->add_control( 'name', [
            'label' => __( 'Name', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ],
            'default' => __( 'John Doe', 'elementor-ultra-pro' ),
        ] );

        $repeater->add_control( 'title', [
            'label' => __( 'Title', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ],
            'default' => __( 'CEO', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'testimonials', [
            'label' => __( 'Testimonial Items', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                [ 'name' => __( 'Jane Doe', 'elementor-ultra-pro' ), 'title' => __( 'Designer', 'elementor-ultra-pro' ), 'content' => 'Outstanding experience and brilliant design!' ],
                [ 'name' => __( 'John Smith', 'elementor-ultra-pro' ), 'title' => __( 'Developer', 'elementor-ultra-pro' ), 'content' => 'The system functionality exceeded my wildest expectations.' ],
                [ 'name' => __( 'Emily White', 'elementor-ultra-pro' ), 'title' => __( 'Manager', 'elementor-ultra-pro' ), 'content' => 'Highly recommended. Our workflows are now fully optimized.' ]
            ],
            'title_field' => '{{{ name }}}',
        ] );
        
        $this->end_controls_section();

        $this->start_controls_section( 'carousel_section', [
            'label' => __( 'Carousel Settings', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_responsive_control( 'slides_to_show', [
            'label'   => __( 'Slides to Show', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 2,
        ] );

        $this->add_responsive_control( 'gap', [
            'label'   => __( 'Space Between (px)', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 20,
        ] );

        $this->add_control( 'autoplay', [
            'label'   => __( 'Autoplay', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ] );

        $this->end_controls_section();
        
        $this->start_controls_section('style_section', [
            'label' => __('Style', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);
        
        $this->add_control('text_color', [
            'label' => __('Text Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ],
            'selectors' => [ '{{WRAPPER}} .cep-testimonial-content' => 'color: {{VALUE}};' ],
        ]);
        
        $this->add_control('name_color', [
            'label' => __('Name Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ],
            'selectors' => [ '{{WRAPPER}} .cep-testimonial-name' => 'color: {{VALUE}};' ],
        ]);

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        $slides = absint( $settings['slides_to_show'] ) ?: 1;
        $gap = absint( $settings['gap'] );
        $autoplay = $settings['autoplay'] === 'yes' ? 'true' : 'false';
        $carousel_id = 'cep-tc-' . $this->get_id();

        if ( empty( $settings['testimonials'] ) ) {
            return;
        }

        echo '<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />';
        
        echo '<div class="elementor-widget-container cep-testimonial_carousel-wrapper">';
        echo '<div id="' . esc_attr( $carousel_id ) . '" class="swiper cep-testimonial-carousel swiper-container" style="overflow:hidden; width: 100%;">';
        echo '<div class="swiper-wrapper" style="padding-bottom: 30px;">';

        foreach ( $settings['testimonials'] as $item ) {
            echo '<div class="swiper-slide elementor-repeater-item-' . esc_attr($item['_id']) . '">';
            echo '<div class="cep-testimonial-item" style="padding: 30px; border: 1px solid #f0f0f0; border-radius: 12px; text-align: center; background: #fafafa; height: 100%; box-sizing: border-box; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">';
            if ( ! empty( $item['image']['url'] ) ) {
                echo '<img src="' . esc_url( $item['image']['url'] ) . '" alt="' . esc_attr( $item['name'] ) . '" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; margin: 0 auto 20px;">';
            }
            if ( ! empty( $item['content'] ) ) {
                echo '<div class="cep-testimonial-content" style="font-style: italic; margin-bottom: 20px; font-size: 16px; line-height: 1.6;">"' . wp_kses_post( $item['content'] ) . '"</div>';
            }
            if ( ! empty( $item['name'] ) ) {
                echo '<h4 class="cep-testimonial-name" style="margin: 0 0 5px; font-size: 18px; font-weight: 600;">' . esc_html( $item['name'] ) . '</h4>';
            }
            if ( ! empty( $item['title'] ) ) {
                echo '<span class="cep-testimonial-title" style="font-size: 14px; color: #888; text-transform: uppercase; letter-spacing: 1px;">' . esc_html( $item['title'] ) . '</span>';
            }
            echo '</div>'; // End item
            echo '</div>'; // End slide
        }

        echo '</div>'; // End swiper-wrapper
        
        echo '<div class="swiper-pagination"></div>';
        echo '<div class="swiper-button-prev"></div>';
        echo '<div class="swiper-button-next"></div>';
        
        echo '</div>'; // End swiper-container
        echo '</div>'; // End elementor-widget-container

        ?>
        <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            function initSwiper() {
                if (typeof Swiper !== 'undefined') {
                    new Swiper('#<?php echo esc_js( $carousel_id ); ?>', {
                        loop: true,
                        slidesPerView: <?php echo esc_js( $slides ); ?>,
                        spaceBetween: <?php echo esc_js( $gap ); ?>,
                        autoplay: <?php echo $autoplay === 'true' ? '{ delay: 3500, disableOnInteraction: false }' : 'false'; ?>,
                        pagination: { el: '#<?php echo esc_js( $carousel_id ); ?> .swiper-pagination', clickable: true },
                        navigation: { nextEl: '#<?php echo esc_js( $carousel_id ); ?> .swiper-button-next', prevEl: '#<?php echo esc_js( $carousel_id ); ?> .swiper-button-prev' },
                        breakpoints: {
                            320: { slidesPerView: 1 },
                            768: { slidesPerView: <?php echo $slides > 1 ? 2 : 1; ?> },
                            1024: { slidesPerView: <?php echo esc_js( $slides ); ?> }
                        }
                    });
                }
            }
            initSwiper();
            setTimeout(initSwiper, 1500);
        });
        </script>
        <style>
            #<?php echo esc_attr($carousel_id); ?> .swiper-button-next,
            #<?php echo esc_attr($carousel_id); ?> .swiper-button-prev {
                color: #6c63ff; 
                transform: scale(0.6);
                background: white;
                border-radius: 50%;
                width: 40px;
                height: 40px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }
            #<?php echo esc_attr($carousel_id); ?> .swiper-button-next:after,
            #<?php echo esc_attr($carousel_id); ?> .swiper-button-prev:after {
                font-size: 16px;
                font-weight: bold;
            }
            #<?php echo esc_attr($carousel_id); ?> .swiper-pagination {
                position: relative;
                margin-top: 20px;
            }
            #<?php echo esc_attr($carousel_id); ?> .swiper-pagination-bullet-active {
                background: #6c63ff;
            }
        </style>
        <?php
    }
}
