<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_wc_archive_products extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_wc_archive_products'; }
    public function get_title() { return __( 'Archive Products', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-products'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        // CONTENT SECTION
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Content', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_responsive_control( 'columns', [
            'label'   => __( 'Columns', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 4,
            'min'     => 1,
            'max'     => 12,
        ] );

        $this->add_responsive_control( 'limit', [
            'label'   => __( 'Products Per Page', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 12,
        ] );

        $this->add_control( 'orderby', [
            'label'   => __( 'Order By', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'date',
            'options' => [
                'date'       => __( 'Date', 'elementor-ultra-pro' ),
                'title'      => __( 'Title', 'elementor-ultra-pro' ),
                'price'      => __( 'Price', 'elementor-ultra-pro' ),
                'popularity' => __( 'Popularity', 'elementor-ultra-pro' ),
                'rating'     => __( 'Rating', 'elementor-ultra-pro' ),
                'rand'       => __( 'Random', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'order', [
            'label'   => __( 'Order', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'DESC',
            'options' => [
                'ASC'  => __( 'ASC', 'elementor-ultra-pro' ),
                'DESC' => __( 'DESC', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'paginate', [
            'label'     => __( 'Pagination', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SWITCHER,
            'label_on'  => __( 'Show', 'elementor-ultra-pro' ),
            'label_off' => __( 'Hide', 'elementor-ultra-pro' ),
            'default'   => 'no',
        ] );

        $this->end_controls_section();

        // STYLE SECTION
        $this->start_controls_section( 'section_style', [
            'label' => __( 'Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_responsive_control( 'column_gap', [
            'label'     => __( 'Column Gap', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SLIDER,
            'selectors' => [ '{{WRAPPER}} .products' => 'grid-column-gap: {{SIZE}}{{UNIT}}; column-gap: {{SIZE}}{{UNIT}};' ],
        ] );

        $this->add_responsive_control( 'row_gap', [
            'label'     => __( 'Row Gap', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SLIDER,
            'selectors' => [ '{{WRAPPER}} .products' => 'grid-row-gap: {{SIZE}}{{UNIT}}; row-gap: {{SIZE}}{{UNIT}};' ],
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $shortcode_atts = [
            'limit'    => $settings['limit'],
            'columns'  => $settings['columns'],
            'orderby'  => $settings['orderby'],
            'order'    => $settings['order'],
            'paginate' => ( 'yes' === $settings['paginate'] ) ? 'true' : 'false',
        ];

        // If on a real archive page, WC's [products] with no 'ids' often defaults to current query
        $shortcode = sprintf( 
            '[products limit="%s" columns="%s" orderby="%s" order="%s" paginate="%s"]',
            esc_attr($shortcode_atts['limit']),
            esc_attr($shortcode_atts['columns']),
            esc_attr($shortcode_atts['orderby']),
            esc_attr($shortcode_atts['order']),
            esc_attr($shortcode_atts['paginate'])
        );

        echo '<div class="cep-wc_archive_products-wrapper woocommerce">';
        echo do_shortcode( $shortcode );
        echo '</div>';
    }
}
