<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_wc_archive_description extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_wc_archive_description'; }
    public function get_title() { return __( 'Archive Description', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-text-area'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        // CONTENT SECTION
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Content', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'source', [
            'label'   => __( 'Source', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'default',
            'options' => [
                'default' => __( 'Archive Description', 'elementor-ultra-pro' ),
                'custom'  => __( 'Custom', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'custom_text', [
            'label'       => __( 'Custom Text', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::TEXTAREA,
            'placeholder' => __( 'Enter your description', 'elementor-ultra-pro' ),
            'condition'   => [ 'source' => 'custom' ],
            'dynamic'     => [ 'active' => true ],
        ] );

        $this->add_responsive_control( 'alignment', [
            'label'     => __( 'Alignment', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::CHOOSE,
            'options'   => [
                'left'   => [ 'title' => __( 'Left', 'elementor-ultra-pro' ), 'icon' => 'eicon-text-align-left' ],
                'center' => [ 'title' => __( 'Center', 'elementor-ultra-pro' ), 'icon' => 'eicon-text-align-center' ],
                'right'  => [ 'title' => __( 'Right', 'elementor-ultra-pro' ), 'icon' => 'eicon-text-align-right' ],
            ],
            'selectors' => [ '{{WRAPPER}} .cep-wc_archive_description-wrapper' => 'text-align: {{VALUE}};' ],
        ] );

        $this->end_controls_section();

        // STYLE SECTION
        $this->start_controls_section( 'section_style', [
            'label' => __( 'Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'text_color', [
            'label'     => __( 'Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .cep-wc_archive_description-wrapper' => 'color: {{VALUE}};' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'typography',
            'selector' => '{{WRAPPER}} .cep-wc_archive_description-wrapper',
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        echo '<div class="cep-wc_archive_description-wrapper woocommerce">';
        
        if ( 'custom' === $settings['source'] ) {
            echo wp_kses_post( $settings['custom_text'] );
        } else {
            if ( function_exists( 'woocommerce_taxonomy_archive_description' ) ) {
                // Buffer output because WC function echoes directly
                ob_start();
                woocommerce_taxonomy_archive_description();
                $description = ob_get_clean();
                
                if ( ! empty( $description ) ) {
                    echo $description;
                } elseif ( \Elementor\Plugin::instance()->editor->is_edit_mode() ) {
                    echo __( 'This is where the archive description will appear.', 'elementor-ultra-pro' );
                }
            } else {
                echo __( 'WooCommerce not active.', 'elementor-ultra-pro' );
            }
        }
        
        echo '</div>';
    }
}
