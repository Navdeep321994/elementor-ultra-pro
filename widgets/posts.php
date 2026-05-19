<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_posts extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_posts'; }
    public function get_title() { return __( 'Posts', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-post-list'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Query Options', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );
        
        $this->add_responsive_control( 'posts_per_page', [
            'label'   => __( 'Posts Per Page', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 6,
            'min'     => 1,
            'max'     => 100,
        ] );

        $this->add_control( 'orderby', [
            'label'   => __( 'Order By', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'date',
            'options' => [
                'date'          => __( 'Date', 'elementor-ultra-pro' ),
                'title'         => __( 'Title', 'elementor-ultra-pro' ),
                'menu_order'    => __( 'Menu Order', 'elementor-ultra-pro' ),
                'rand'          => __( 'Random', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'order', [
            'label'   => __( 'Order Direction', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'DESC',
            'options' => [
                'ASC'  => __( 'ASC', 'elementor-ultra-pro' ),
                'DESC' => __( 'DESC', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->end_controls_section();
        
        $this->start_controls_section( 'layout_section', [
            'label' => __( 'Layout & Grid', 'elementor-ultra-pro' ),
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
            'selectors' => [ '{{WRAPPER}} .cep-posts-grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);' ],
        ] );
        
        $this->add_control( 'show_image', [
            'label'   => __( 'Show Image Thumbnail', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ] );

        $this->add_control( 'show_excerpt', [
            'label'   => __( 'Show Description', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ] );

        $this->add_responsive_control( 'excerpt_length', [
            'label'     => __( 'Excerpt Length (Words)', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::NUMBER,
            'default'   => 20,
            'condition' => [ 'show_excerpt' => 'yes' ],
        ] );

        $this->add_control( 'read_more', [
            'label'   => __( 'Read More Text', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ],
            'default' => __( 'Read More »', 'elementor-ultra-pro' ),
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_section', [
            'label' => __( 'Card Settings', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'card_bg', [
            'label'     => __( 'Card Background', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .cep-post-card' => 'background-color: {{VALUE}};' ],
        ] );
        
        $this->add_group_control( \Elementor\Group_Control_Box_Shadow::get_type(), [
            'name'     => 'card_shadow',
            'selector' => '{{WRAPPER}} .cep-post-card',
        ] );

        $this->add_responsive_control( 'card_radius', [
            'label'      => __( 'Border Radius', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%', 'em' ],
            'selectors'  => [ '{{WRAPPER}} .cep-post-card, {{WRAPPER}} .cep-post-thumbnail' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $args = [
            'post_type'           => 'post',
            'posts_per_page'      => $settings['posts_per_page'],
            'orderby'             => $settings['orderby'],
            'order'               => $settings['order'],
            'ignore_sticky_posts' => 1,
        ];
        
        $query = new \WP_Query( $args );

        echo '<div class="cep-posts-wrapper" style="width:100%;">';
        
        if ( ! $query->have_posts() ) {
            echo '<div class="cep-no-posts" style="text-align:center; padding: 40px; color:#999;">' . __( 'No posts matched your query.', 'elementor-ultra-pro' ) . '</div>';
            return;
        }

        echo '<div class="cep-posts-grid" style="display: grid; gap: 30px; align-items: stretch;">';

        while ( $query->have_posts() ) {
            $query->the_post();
            
            echo '<div class="cep-post-card" style="display: flex; flex-direction: column; overflow: hidden; transition: 0.3s all; border: 1px solid #f4f4f4;">';
            
            if ( $settings['show_image'] === 'yes' && has_post_thumbnail() ) {
                echo '<div class="cep-post-thumbnail" style="width:100%; height:220px; overflow:hidden;">';
                echo '<a href="' . get_permalink() . '">';
                echo get_the_post_thumbnail( get_the_ID(), 'medium_large', [ 'style' => 'width:100%; height:100%; object-fit:cover; transition:0.5s all; display:block;' ] );
                echo '</a>';
                echo '</div>';
            }
            
            echo '<div class="cep-post-content" style="padding: 25px; flex-grow: 1; display: flex; flex-direction: column;">';
            
            echo '<div style="margin-bottom:10px; font-size:12px; font-weight:600; text-transform:uppercase; letter-spacing:1px; color:#aaa;">' . get_the_date() . '</div>';
            echo '<h3 class="cep-post-title" style="margin-top: 0; margin-bottom: 15px; font-size: 24px; line-height: 1.35; font-weight:700;">';
            echo '<a href="' . get_permalink() . '" style="color:#222; text-decoration:none; transition:0.2s color;">' . get_the_title() . '</a>';
            echo '</h3>';
            
            if ( $settings['show_excerpt'] === 'yes' ) {
                echo '<div class="cep-post-excerpt" style="color:#666; font-size:16px; line-height:1.6; margin-bottom:20px;">';
                echo wp_trim_words( get_the_excerpt(), $settings['excerpt_length'], '...' );
                echo '</div>';
            }
            
            if ( !empty($settings['read_more']) ) {
                echo '<div style="margin-top: auto; padding-top: 15px; border-top: 1px solid #eee;">';
                echo '<a href="' . get_permalink() . '" class="cep-post-readmore" style="color:#6c63ff; font-weight:600; text-decoration:none; font-size:14px; text-transform:uppercase; letter-spacing:0.5px;">' . esc_html($settings['read_more']) . '</a>';
                echo '</div>';
            }
            
            echo '</div>'; // end content
            echo '</div>'; // end card
        }
        
        wp_reset_postdata();

        echo '</div>'; // end grid
        echo '</div>'; // end wrapper
        
        ?>
        <style>
            .cep-posts-grid { grid-template-columns: repeat(3, 1fr); }
            @media (max-width: 1024px) { .cep-posts-grid { grid-template-columns: repeat(2, 1fr) !important; } }
            @media (max-width: 767px) { .cep-posts-grid { grid-template-columns: 1fr !important; } }
            .cep-post-card { box-shadow: 0 5px 25px rgba(0,0,0,0.06); border-radius: 8px; }
            .cep-post-card:hover { transform: translateY(-8px); box-shadow: 0 15px 35px rgba(0,0,0,0.12); }
            .cep-post-thumbnail a:hover img { transform: scale(1.08); }
            .cep-post-title a:hover { color: #6c63ff !important; }
        </style>
        <?php
    }
}
