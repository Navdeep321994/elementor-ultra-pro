<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_post_navigation extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_post_navigation'; }
    public function get_title() { return __( 'Post Navigation', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-post-navigation'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Post Navigation', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'show_labels', [
            'label'   => __( 'Labels', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ] );

        $this->add_control( 'prev_label', [
            'label'     => __( 'Previous Label', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::TEXT,
            'default'   => __( 'Previous', 'elementor-ultra-pro' ),
            'condition' => [ 'show_labels' => 'yes' ],
        ] );

        $this->add_control( 'next_label', [
            'label'     => __( 'Next Label', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::TEXT,
            'default'   => __( 'Next', 'elementor-ultra-pro' ),
            'condition' => [ 'show_labels' => 'yes' ],
        ] );

        $this->add_control( 'show_titles', [
            'label'   => __( 'Page Title', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_section', [
            'label' => __( 'Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'item_color', [
            'label'     => __( 'Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#6c63ff',
            'selectors' => [ '{{WRAPPER}} .cep-post-navigation a' => 'color: {{VALUE}};' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'typography',
            'selector' => '{{WRAPPER}} .cep-post-navigation a',
        ] );
        
        $this->add_control( 'border_top', [
            'label'     => __( 'Borders', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SWITCHER,
            'default'   => 'yes',
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        if ( ! is_singular() ) return;
        
        $settings = $this->get_settings_for_display();
        
        $prev_post = get_previous_post();
        $next_post = get_next_post();

        if ( ! $prev_post && ! $next_post ) return;

        echo '<div class="cep-post-navigation-wrapper" style="width:100%;">';
        
        $border_style = $settings['border_top'] === 'yes' ? 'border-top:1px solid #f0f0f0; border-bottom:1px solid #f0f0f0; padding:20px 0;' : '';

        echo '<div class="cep-post-navigation" style="display:flex; justify-content:space-between; align-items:center; ' . $border_style . '">';

        if ( $prev_post ) {
            $prev_url = get_permalink( $prev_post->ID );
            echo '<div class="cep-nav-prev" style="text-align:left; flex:1;">';
            echo '<a href="' . esc_url($prev_url) . '" style="text-decoration:none; display:flex; flex-direction:column; gap:5px; transition:0.3s all;">';
            if ( $settings['show_labels'] === 'yes' ) {
                echo '<span class="cep-nav-label" style="font-size:12px; font-weight:600; text-transform:uppercase; letter-spacing:1px; color:#aaa;">' . esc_html($settings['prev_label']) . '</span>';
            }
            if ( $settings['show_titles'] === 'yes' ) {
                echo '<span class="cep-nav-title" style="font-weight:700; font-size:18px;">' . esc_html($prev_post->post_title) . '</span>';
            }
            echo '</a>';
            echo '</div>';
        } else {
            echo '<div style="flex:1;"></div>';
        }

        if ( $next_post ) {
            $next_url = get_permalink( $next_post->ID );
            echo '<div class="cep-nav-next" style="text-align:right; flex:1;">';
            echo '<a href="' . esc_url($next_url) . '" style="text-decoration:none; display:flex; flex-direction:column; gap:5px; transition:0.3s all;">';
            if ( $settings['show_labels'] === 'yes' ) {
                echo '<span class="cep-nav-label" style="font-size:12px; font-weight:600; text-transform:uppercase; letter-spacing:1px; color:#aaa;">' . esc_html($settings['next_label']) . '</span>';
            }
            if ( $settings['show_titles'] === 'yes' ) {
                echo '<span class="cep-nav-title" style="font-weight:700; font-size:18px;">' . esc_html($next_post->post_title) . '</span>';
            }
            echo '</a>';
            echo '</div>';
        } else {
            echo '<div style="flex:1;"></div>';
        }

        echo '</div>'; // End nav
        echo '</div>'; // End wrapper
        
        ?>
        <style>
            .cep-post-navigation a:hover .cep-nav-title { color: #564fcc !important; }
            .cep-post-navigation a:hover { transform: translateY(-2px); }
        </style>
        <?php
    }
}
