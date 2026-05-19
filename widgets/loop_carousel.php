<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_loop_carousel extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_loop_carousel'; }
    public function get_title() { return __( 'Loop Carousel', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-loop-carousel'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Loop Carousel', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'skin', [
            'label'   => __( 'Skin', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'default',
            'options' => [
                'default' => __( 'Default (Dynamic Cards)', 'elementor-ultra-pro' ),
                'custom'  => __( 'Custom Template', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'template_id', [
            'label'       => __( 'Loop Template ID', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'description' => __( 'Enter ID of the Elementor Template to use for the loop skin.', 'elementor-ultra-pro' ),
            'condition'   => [ 'skin' => 'custom' ],
        ] );

        $this->add_responsive_control( 'posts_per_page', [
            'label'   => __( 'Total Posts', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 6,
        ] );

        $this->add_responsive_control( 'slides_to_show', [
            'label'   => __( 'Slides to Show', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 3,
            'min'     => 1,
            'max'     => 10,
        ] );

        $this->add_control( 'show_title', [
            'label'   => __( 'Show Title', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
            'condition' => [ 'skin' => 'default' ],
        ] );

        $this->add_control( 'show_excerpt', [
            'label'   => __( 'Show Excerpt', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
            'condition' => [ 'skin' => 'default' ],
        ] );

        $this->add_control( 'show_read_more', [
            'label'   => __( 'Read More Button', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
            'condition' => [ 'skin' => 'default' ],
        ] );

        $this->add_control( 'read_more_label', [
            'label'   => __( 'Button Text', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Read More', 'elementor-ultra-pro' ),
            'condition' => [ 'show_read_more' => 'yes', 'skin' => 'default' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_section', [
            'label' => __( 'Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_responsive_control( 'slider_gap', [
            'label' => __( 'Gap', 'elementor-ultra-pro' ),
            'type'  => \Elementor\Controls_Manager::SLIDER,
            'range' => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
            'default' => [ 'size' => 30 ],
        ] );

        $this->add_control( 'card_bg', [
            'label'     => __( 'Card Background', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .cep-lc-card' => 'background-color: {{VALUE}};' ],
            'condition' => [ 'skin' => 'default' ],
        ] );

        $this->add_control( 'btn_bg', [
            'label'     => __( 'Button Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#6c63ff',
            'selectors' => [ '{{WRAPPER}} .cep-lc-read-more' => 'background-color: {{VALUE}};' ],
            'condition' => [ 'show_read_more' => 'yes', 'skin' => 'default' ],
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $args = [
            'post_type'      => 'post',
            'posts_per_page' => $settings['posts_per_page'],
            'orderby'        => 'date',
            'order'          => 'DESC',
        ];
        
        $query = new \WP_Query( $args );

        if ( ! $query->have_posts() ) {
            echo '<div style="padding:20px; border:1px dashed #ccc; text-align:center;">No posts found to display in carousel.</div>';
            return;
        }

        $uid = 'cep-lc-' . $this->get_id();

        echo '<div id="' . esc_attr($uid) . '" class="cep-loop-carousel swiper-container" style="overflow:hidden; width:100%; min-height:100px;">';
        echo '<div class="swiper-wrapper">';

        while ( $query->have_posts() ) {
            $query->the_post();
            
            echo '<div class="swiper-slide cep-loop-item" style="height: auto; padding-bottom: 10px;">';
            
            if ( $settings['skin'] === 'custom' && ! empty( $settings['template_id'] ) ) {
                $content = \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( (int)$settings['template_id'] );
                if ( ! empty( $content ) ) {
                    echo $content;
                } else {
                    echo '<div style="background:#f9f9f9; padding:20px; text-align:center; color:#aaa;">Template ID ' . esc_html($settings['template_id']) . ' not found.</div>';
                }
            } else {
                // Default skin logic
                echo '<div class="cep-lc-card" style="background:#fff; border:1px solid #eee; padding:25px; border-radius:12px; height: 100%; display: flex; flex-direction: column; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">';
                if ( has_post_thumbnail() ) {
                    echo '<div class="cep-lc-thumb" style="margin: -25px -25px 20px -25px; overflow: hidden; border-radius: 12px 12px 0 0;">';
                    the_post_thumbnail( 'medium_large', [ 'style' => 'width:100%; height:220px; object-fit:cover; transition: 0.4s all;' ] );
                    echo '</div>';
                }
                
                if ( $settings['show_title'] === 'yes' ) {
                    echo '<h3 style="margin: 0 0 12px 0; font-size:20px; line-height: 1.4; font-weight: 700;">' . get_the_title() . '</h3>';
                }
                
                if ( $settings['show_excerpt'] === 'yes' ) {
                    echo '<div style="color:#666; font-size:15px; line-height: 1.6; margin-bottom: 25px; flex-grow: 1;">' . wp_trim_words( get_the_excerpt(), 20 ) . '</div>';
                }
                
                if ( $settings['show_read_more'] === 'yes' ) {
                    $btn_label = !empty($settings['read_more_label']) ? $settings['read_more_label'] : 'Read More';
                    echo '<a href="' . get_permalink() . '" class="cep-lc-read-more" style="display: inline-block; background: #6c63ff; color: #fff; padding: 12px 25px; border-radius: 50px; text-decoration: none; font-size: 14px; font-weight: 700; text-align: center; align-self: flex-start; transition: 0.3s all;">' . esc_html($btn_label) . '</a>';
                }
                echo '</div>';
            }
            echo '</div>';
        }
        
        wp_reset_postdata();

        echo '</div>';
        echo '</div>';
        
        ?>
        <style>
            .cep-lc-thumb img:hover { transform: scale(1.08); }
            .cep-lc-read-more:hover { background: #564fcc; transform: translateY(-3px); box-shadow: 0 8px 20px rgba(108, 99, 255, 0.3); }
            .cep-lc-card { transition: 0.4s all; }
            .cep-lc-card:hover { border-color: #6c63ff; transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
        </style>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof Swiper !== 'undefined') {
                new Swiper('#<?php echo esc_js($uid); ?>', {
                    slidesPerView: <?php echo (int)($settings['slides_to_show_mobile'] ?: ($settings['slides_to_show_tablet'] ?: ($settings['slides_to_show'] ?: 3))); ?>,
                    spaceBetween: <?php echo (int)($settings['slider_gap']['size'] ?: 30); ?>,
                    loop: true,
                    centeredSlides: false,
                    autoplay: { delay: 4000, disableOnInteraction: false },
                    breakpoints: {
                        320: { slidesPerView: 1 },
                        768: { slidesPerView: <?php echo (int)($settings['slides_to_show_tablet'] ?: 2); ?> },
                        1024: { slidesPerView: <?php echo (int)($settings['slides_to_show'] ?: 3); ?> }
                    }
                });
            }
        });
        </script>
        <?php
    }
}
