<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_sitemap extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_sitemap'; }
    public function get_title() { return __( 'Sitemap', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-sitemap'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    // Dynamic payload retrieval for ALL registered CPTs system-wide
    private function get_public_post_types() {
        $options = [];
        $types = get_post_types( [ 'public' => true ], 'objects' );
        foreach ( $types as $type ) {
            $options[ $type->name ] = $type->label . ' (' . $type->name . ')';
        }
        return $options;
    }

    private function get_public_taxonomies() {
        $options = [];
        $taxs = get_taxonomies( [ 'public' => true ], 'objects' );
        foreach ( $taxs as $tax ) {
            $options[ $tax->name ] = $tax->label . ' (' . $tax->name . ')';
        }
        return $options;
    }

    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Sitemap Lists', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $repeater = new \Elementor\Repeater();
        
        $repeater->add_control( 'title', [
            'label'   => __( 'Section Title', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ],
            'default' => __( 'Site Pages', 'elementor-ultra-pro' ),
        ] );

        $repeater->add_control( 'source_type', [
            'label'   => __( 'Source Block', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'post_type',
            'options' => [
                'post_type' => __( 'Post Type (Posts, Pages)', 'elementor-ultra-pro' ),
                'taxonomy'  => __( 'Taxonomy (Categories, Tags)', 'elementor-ultra-pro' ),
            ],
        ] );

        $repeater->add_control( 'post_type', [
            'label'     => __( 'Select Post Type', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SELECT2,
            'options'   => $this->get_public_post_types(),
            'default'   => 'page',
            'condition' => [ 'source_type' => 'post_type' ],
        ] );

        $repeater->add_control( 'taxonomy', [
            'label'     => __( 'Select Taxonomy', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SELECT2,
            'options'   => $this->get_public_taxonomies(),
            'default'   => 'category',
            'condition' => [ 'source_type' => 'taxonomy' ],
        ] );

        $repeater->add_control( 'orderby', [
            'label'   => __( 'Order By', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'title',
            'options' => [
                'date'       => __( 'Date', 'elementor-ultra-pro' ),
                'title'      => __( 'Title', 'elementor-ultra-pro' ),
                'menu_order' => __( 'Menu Order', 'elementor-ultra-pro' ),
            ],
        ] );

        $repeater->add_control( 'order', [
            'label'   => __( 'Direction', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'ASC',
            'options' => [
                'ASC'  => __( 'Ascending (A-Z)', 'elementor-ultra-pro' ),
                'DESC' => __( 'Descending (Z-A)', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'sitemap_items', [
            'label'   => __( 'Lists to Show', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::REPEATER,
            'fields'  => $repeater->get_controls(),
            'default' => [
                [
                    'title'       => __( 'Our Pages', 'elementor-ultra-pro' ),
                    'source_type' => 'post_type',
                    'post_type'   => 'page',
                ],
                [
                    'title'       => __( 'Categories', 'elementor-ultra-pro' ),
                    'source_type' => 'taxonomy',
                    'taxonomy'    => 'category',
                ],
            ],
            'title_field' => '{{{ title }}}',
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'layout_section', [
            'label' => __( 'Layout & Columns', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_responsive_control( 'columns', [
            'label'   => __( 'Columns', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SLIDER,
            'range'   => [ 'px' => [ 'min' => 1, 'max' => 6 ] ],
            'default' => [ 'size' => 2 ],
            'selectors' => [
                '{{WRAPPER}} .cep-sitemap-grid' => 'grid-template-columns: repeat({{SIZE}}, 1fr);',
            ],
        ] );

        $this->end_controls_section();
        
        $this->start_controls_section( 'style_section', [
            'label' => __( 'Sitemap Styling', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );
        
        $this->add_control( 'title_color', [
            'label'     => __( 'Heading Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#222222',
            'selectors' => [ '{{WRAPPER}} .cep-sitemap-title' => 'color: {{VALUE}};' ],
        ] );

        $this->add_control( 'link_color', [
            'label'     => __( 'Link Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#6c63ff',
            'selectors' => [ '{{WRAPPER}} .cep-sitemap-item > a' => 'color: {{VALUE}};' ],
        ] );
        
        $this->add_control( 'link_hover_color', [
            'label'     => __( 'Link Hover Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .cep-sitemap-item > a:hover' => 'color: {{VALUE}};' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'title_typography',
            'label'    => __( 'Heading Typography', 'elementor-ultra-pro' ),
            'selector' => '{{WRAPPER}} .cep-sitemap-title',
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'list_typography',
            'label'    => __( 'List Typography', 'elementor-ultra-pro' ),
            'selector' => '{{WRAPPER}} .cep-sitemap-item > a',
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        $items = $settings['sitemap_items'];
        if ( empty( $items ) ) return;

        echo '<div class="cep-sitemap-wrapper" style="width:100%;">';
        echo '<div class="cep-sitemap-grid" style="display: grid; gap: 40px; justify-content: space-between;">';

        foreach ( $items as $item ) {
            echo '<div class="cep-sitemap-column">';
            
            if ( !empty($item['title']) ) {
                echo '<h3 class="cep-sitemap-title" style="margin-top: 0; margin-bottom: 25px; font-weight: 600; font-size: 24px; text-transform:uppercase; letter-spacing:1px; border-bottom: 3px solid #f4f4f4; padding-bottom: 12px; display:inline-block;">' . esc_html($item['title']) . '</h3>';
            }
            
            echo '<ul class="cep-sitemap-list" style="list-style-type: none; padding-left: 0; margin: 0;">';
            
            $source = $item['source_type'];
            
            if ( $source === 'post_type' && post_type_exists($item['post_type']) ) {
                
                $args = [
                    'post_type'      => $item['post_type'],
                    'posts_per_page' => -1,
                    'post_status'    => 'publish',
                    'orderby'        => $item['orderby'],
                    'order'          => $item['order'],
                ];
                
                // If it's hierarchical (e.g. nested Parent/Child Pages), wp_list_pages correctly builds trees identically to Elementor Pro Strategy
                if ( is_post_type_hierarchical($item['post_type']) ) {
                    $args['title_li'] = '';
                    $args['echo'] = false;
                    $html = wp_list_pages( $args );
                    
                    // Regex injector to apply classes seamlessly
                    $html = str_replace('<li', '<li class="cep-sitemap-item" style="margin-bottom: 15px; position:relative;"', $html);
                    $html = str_replace('<a ', '<a style="text-decoration:none; transition: 0.2s all; display:inline-block;" ', $html);
                    
                    if (strpos($html, 'cep-sitemap-item') === false) {
                        echo '<li style="color:#aaa;">' . __( 'No items found for this post type.', 'elementor-ultra-pro' ) . '</li>';
                    } else {
                        echo $html;
                    }
                } else {
                    $query = new \WP_Query( $args );
                    if ( $query->have_posts() ) {
                        while ( $query->have_posts() ) {
                            $query->the_post();
                            echo '<li class="cep-sitemap-item" style="margin-bottom: 15px; position:relative;">';
                            echo '<a href="' . get_permalink() . '" style="text-decoration:none; transition: 0.2s all; display:inline-block;">' . get_the_title() . '</a>';
                            echo '</li>';
                        }
                        wp_reset_postdata();
                    } else {
                        echo '<li style="color:#aaa;">' . __( 'No items found.', 'elementor-ultra-pro' ) . '</li>';
                    }
                }
                
            } elseif ( $source === 'taxonomy' && taxonomy_exists($item['taxonomy']) ) {
                
                $args = [
                    'taxonomy'   => $item['taxonomy'],
                    'hide_empty' => true,
                    'title_li'   => '',
                    'echo'       => false,
                    'orderby'    => $item['orderby'] === 'date' ? 'id' : 'name',
                    'order'      => $item['order'],
                ];
                
                $html = wp_list_categories( $args );
                if ( $html && stripos($html, 'li') !== false && !stripos($html, 'No categories') ) {
                    $html = str_replace('<li', '<li class="cep-sitemap-item" style="margin-bottom: 15px; position:relative;"', $html);
                    $html = str_replace('<a ', '<a style="text-decoration:none; transition: 0.2s all; display:inline-block;" ', $html);
                    echo $html;
                } else {
                    echo '<li style="color:#aaa;">' . __( 'No terms found or are empty.', 'elementor-ultra-pro' ) . '</li>';
                }
            } else {
                echo '<li style="color:#aaa;">' . __( 'Underlying Data Source Disabled/Not Found.', 'elementor-ultra-pro' ) . '</li>';
            }
            
            echo '</ul>';
            echo '</div>'; // End single taxonomy/post structural Column
        }

        echo '</div>'; // End Grid CSS Box
        echo '</div>'; // End Output Wrapper
        
        ?>
        <style>
            .cep-sitemap-grid { grid-template-columns: repeat(1, 1fr); align-items: start; }
            .cep-sitemap-item > a:hover { opacity: 0.85; transform: translateX(5px); }
            .cep-sitemap-list ul { padding-left: 20px !important; margin-top: 10px !important; list-style-type: disc !important; color: #ccc; }
            .cep-sitemap-list ul li { margin-bottom: 8px !important; }
        </style>
        <?php
    }
}
