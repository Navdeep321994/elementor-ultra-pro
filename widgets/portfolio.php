<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_portfolio extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_portfolio'; }
    public function get_title() { return __( 'Portfolio', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-portfolio'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'query_section', [
            'label' => __( 'Query', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_responsive_control( 'posts_per_page', [
            'label'   => __( 'Posts Per Page', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 6,
        ] );

        $this->add_control( 'orderby', [
            'label'   => __( 'Order By', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'date',
            'options' => [
                'date'  => __( 'Date', 'elementor-ultra-pro' ),
                'title' => __( 'Title', 'elementor-ultra-pro' ),
                'rand'  => __( 'Random', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'layout_section', [
            'label' => __( 'Layout & Overlay', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_responsive_control( 'columns', [
            'label'   => __( 'Columns', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => '3',
            'options' => [
                '1' => '1',
                '2' => '2',
                '3' => '3',
                '4' => '4',
            ],
            'selectors' => [ '{{WRAPPER}} .cep-portfolio-grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);' ],
        ] );

        $this->add_control( 'overlay_bg', [
            'label'     => __( 'Overlay Background', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => 'rgba(108, 99, 255, 0.9)',
            'selectors' => [ '{{WRAPPER}} .cep-portfolio-overlay' => 'background-color: {{VALUE}};' ],
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $args = [
            'post_type'      => 'post',
            'posts_per_page' => $settings['posts_per_page'],
            'orderby'        => $settings['orderby'],
            'order'          => 'DESC',
        ];
        
        $query = new \WP_Query( $args );

        echo '<div class="cep-portfolio-wrapper" style="width:100%;">';
        echo '<div class="cep-portfolio-grid" style="display: grid; gap: 20px;">';

        while ( $query->have_posts() ) {
            $query->the_post();
            
            echo '<div class="cep-portfolio-item" style="position:relative; aspect-ratio:1/1; overflow:hidden; border-radius:8px; cursor:pointer;">';
            if ( has_post_thumbnail() ) {
                the_post_thumbnail( 'large', [ 'style' => 'width:100%; height:100%; object-fit:cover; transition:0.5s all;' ] );
            }
            
            echo '<a href="' . get_permalink() . '" class="cep-portfolio-overlay" style="position:absolute; top:0; left:0; width:100%; height:100%; display:flex; flex-direction:column; align-items:center; justify-content:center; opacity:0; transition:0.4s all; text-decoration:none; padding:20px; text-align:center; color:#fff;">';
            echo '<h3 class="cep-portfolio-title" style="margin:0; font-size:20px; font-weight:700;">' . get_the_title() . '</h3>';
            echo '<span style="font-size:12px; margin-top:5px; text-transform:uppercase; letter-spacing:1px; opacity:0.8;">' . get_the_date() . '</span>';
            echo '</a>';
            echo '</div>';
        }
        
        wp_reset_postdata();

        echo '</div>'; // End grid
        echo '</div>'; // End wrapper
        
        ?>
        <style>
            .cep-portfolio-item:hover img { transform: scale(1.1); }
            .cep-portfolio-item:hover .cep-portfolio-overlay { opacity: 1; transform: scale(1.05); }
        </style>
        <?php
    }
}
