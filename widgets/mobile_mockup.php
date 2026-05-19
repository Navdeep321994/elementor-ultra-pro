<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_mobile_mockup extends \Elementor\Widget_Base {

    public function get_name() { 
        return 'cep_mobile_mockup'; 
    }

    public function get_title() { 
        return __( 'Mobile Mockup', 'elementor-ultra-pro' ); 
    }

    public function get_icon() { 
        return 'eicon-device-mobile'; 
    }

    public function get_categories() { 
        return [ 'elementor-ultra-pro' ]; 
    }

    protected function register_controls() {

        $this->start_controls_section( 'content_section', [
            'label' => __( 'Mockup Content', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control(
            'content_type',
            [
                'label'   => __( 'Content Type', 'elementor-ultra-pro' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'image',
                'options' => [
                    'image'           => __( 'Image', 'elementor-ultra-pro' ),
                    'editor'          => __( 'Text Editor', 'elementor-ultra-pro' ),
                    'template'        => __( 'Saved Template', 'elementor-ultra-pro' ),
                    'multiple_blocks' => __( 'Multiple Blocks (Builder)', 'elementor-ultra-pro' ),
                ],
            ]
        );

        $this->add_control(
            'mockup_image',
            [
                'label'   => __( 'Choose Image', 'elementor-ultra-pro' ),
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'dynamic' => [ 'active' => true ],
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'condition' => [ 'content_type' => 'image' ],
            ]
        );

        $this->add_control(
            'mockup_editor',
            [
                'label'   => __( 'Content', 'elementor-ultra-pro' ),
                'type'    => \Elementor\Controls_Manager::WYSIWYG,
                'dynamic' => [ 'active' => true ],
                'default' => __( '<p>Dynamic content goes here...</p>', 'elementor-ultra-pro' ),
                'condition' => [ 'content_type' => 'editor' ],
            ]
        );

        $templates = get_posts([
            'post_type'      => 'elementor_library',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
        ]);
        
        $template_options = [ '0' => __( '— Select Template —', 'elementor-ultra-pro' ) ];
        if ( ! empty( $templates ) && ! is_wp_error( $templates ) ) {
            foreach ( $templates as $template ) {
                $template_options[ $template->ID ] = $template->post_title;
            }
        }

        $this->add_control(
            'mockup_template',
            [
                'label'       => __( 'Select Template', 'elementor-ultra-pro' ),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'default'     => '0',
                'options'     => $template_options,
                'condition'   => [ 'content_type' => 'template' ],
                'description' => __( 'Create a template in Elementor > Templates > Saved Templates to use it here.', 'elementor-ultra-pro' ),
            ]
        );

        // Repeater for Multiple Blocks
        $repeater = new \Elementor\Repeater();
        
        $repeater->add_control(
            'block_type',
            [
                'label'   => __( 'Block Type', 'elementor-ultra-pro' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'text',
                'options' => [
                    'text'  => __( 'Text Content', 'elementor-ultra-pro' ),
                    'image' => __( 'Image', 'elementor-ultra-pro' ),
                ],
            ]
        );

        $repeater->add_control(
            'block_content',
            [
                'label'     => __( 'Text', 'elementor-ultra-pro' ),
                'type'      => \Elementor\Controls_Manager::WYSIWYG,
                'dynamic'   => [ 'active' => true ],
                'default'   => __( '<p>New block content...</p>', 'elementor-ultra-pro' ),
                'condition' => [ 'block_type' => 'text' ],
            ]
        );

        $repeater->add_control(
            'block_image',
            [
                'label'     => __( 'Image', 'elementor-ultra-pro' ),
                'type'      => \Elementor\Controls_Manager::MEDIA,
                'dynamic'   => [ 'active' => true ],
                'condition' => [ 'block_type' => 'image' ],
            ]
        );

        $this->add_control(
            'mockup_blocks',
            [
                'label'       => __( 'Content Blocks', 'elementor-ultra-pro' ),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'title_field' => '{{{ block_type === "text" ? "Text Block" : "Image Block" }}}',
                'condition'   => [ 'content_type' => 'multiple_blocks' ],
            ]
        );

        $this->add_control(
            'scroll_mechanism',
            [
                'label'   => __( 'Scroll Effect', 'elementor-ultra-pro' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'scrollbar',
                'options' => [
                    'scrollbar' => __( 'Native Scroll', 'elementor-ultra-pro' ),
                    'hover'     => __( 'Scroll on Hover (Image Translation)', 'elementor-ultra-pro' ),
                ],
            ]
        );

        $this->add_responsive_control(
            'frame_width',
            [
                'label'      => __( 'Frame Width', 'elementor-ultra-pro' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'vw' ],
                'range'      => [
                    'px' => [ 'min' => 150, 'max' => 600 ],
                ],
                'default'    => [ 'unit' => 'px', 'size' => 300 ],
                'selectors'  => [
                    '{{WRAPPER}} .cep-mobile-mockup' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'frame_height',
            [
                'label'      => __( 'Frame Height', 'elementor-ultra-pro' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'vh' ],
                'range'      => [
                    'px' => [ 'min' => 300, 'max' => 1000 ],
                ],
                'default'    => [ 'unit' => 'px', 'size' => 600 ],
                'selectors'  => [
                    '{{WRAPPER}} .cep-mobile-mockup' => 'height: {{SIZE}}{{UNIT}}; --frame-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section
        $this->start_controls_section( 'style_section', [
            'label' => __( 'Frame Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control(
            'frame_color',
            [
                'label'     => __( 'Frame Color', 'elementor-ultra-pro' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#1f1f1f',
                'selectors' => [
                    '{{WRAPPER}} .cep-mobile-mockup' => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} .cep-mobile-mockup::before' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'frame_border_width',
            [
                'label'      => __( 'Frame Thickness', 'elementor-ultra-pro' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range'      => [
                    'px' => [ 'min' => 5, 'max' => 30 ],
                ],
                'default'    => [ 'unit' => 'px', 'size' => 14 ],
                'selectors'  => [
                    '{{WRAPPER}} .cep-mobile-mockup' => 'border-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'frame_border_radius',
            [
                'label'      => __( 'Border Radius', 'elementor-ultra-pro' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range'      => [
                    'px' => [ 'min' => 0, 'max' => 100 ],
                ],
                'default'    => [ 'unit' => 'px', 'size' => 40 ],
                'selectors'  => [
                    '{{WRAPPER}} .cep-mobile-mockup' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'inner_background',
            [
                'label'     => __( 'Inner Background', 'elementor-ultra-pro' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .cep-mobile-mockup' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $content_type  = $settings['content_type'] ?? 'image';
        $image_url     = !empty( $settings['mockup_image']['url'] ) ? $settings['mockup_image']['url'] : '';
        $scroll_effect = $settings['scroll_mechanism'] ?? 'scrollbar';
        
        ?>
        <style>
            .cep-mobile-mockup {
                position: relative;
                margin: 0 auto;
                border-style: solid;
                box-shadow: 0 20px 40px rgba(0,0,0,0.15);
                overflow: hidden;
                box-sizing: border-box;
            }
            /* The Notch */
            .cep-mobile-mockup::before {
                content: '';
                position: absolute;
                top: -1px;
                left: 50%;
                transform: translateX(-50%);
                width: 45%;
                height: 25px;
                border-bottom-left-radius: 16px;
                border-bottom-right-radius: 16px;
                z-index: 10;
            }
            .cep-mobile-content {
                width: 100%;
                height: 100%;
                box-sizing: border-box;
                display: block;
            }
            
            /* Native Scrollbar Mode */
            .cep-mobile-content.type-scrollbar {
                overflow-y: auto;
                overflow-x: hidden;
            }
            .cep-mobile-content.type-scrollbar::-webkit-scrollbar {
                width: 4px;
            }
            .cep-mobile-content.type-scrollbar::-webkit-scrollbar-thumb {
                background-color: rgba(0,0,0,0.2);
                border-radius: 10px;
            }
            
            /* Scroll on Hover Mode */
            .cep-mobile-content.type-hover {
                overflow: hidden;
            }
            .cep-mobile-content.type-hover .cep-mockup-img,
            .cep-mobile-content.type-hover .cep-mockup-inner-content {
                transition: transform 3s ease-in-out;
                display: block;
            }
            .cep-mobile-mockup:hover .cep-mobile-content.type-hover .cep-mockup-img,
            .cep-mobile-mockup:hover .cep-mobile-content.type-hover .cep-mockup-inner-content {
                transform: translateY(calc(-100% + var(--frame-height, 600px))); 
            }
            
            .cep-mockup-img {
                width: 100%;
                height: auto;
                display: block;
            }
            
            .cep-mockup-inner-content {
                padding: 30px 15px 15px 15px; /* clear the top notch */
                box-sizing: border-box;
                min-height: 100%;
            }
            
        </style>

        <div class="cep-mobile-mockup-wrapper">
            <div class="cep-mobile-mockup">
                <div class="cep-mobile-content type-<?php echo esc_attr( $scroll_effect ); ?>">
                    <?php if ( $content_type === 'image' && $image_url ) : ?>
                        <img src="<?php echo esc_url( $image_url ); ?>" alt="Mockup" class="cep-mockup-img" />
                    <?php elseif ( $content_type === 'editor' ) : ?>
                        <div class="cep-mockup-inner-content">
                            <?php echo $this->parse_text_editor( $settings['mockup_editor'] ); ?>
                        </div>
                    <?php elseif ( $content_type === 'template' && ! empty( $settings['mockup_template'] ) ) : ?>
                        <div class="cep-mockup-inner-content">
                            <?php echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $settings['mockup_template'] ); ?>
                        </div>
                    <?php elseif ( $content_type === 'multiple_blocks' && ! empty( $settings['mockup_blocks'] ) ) : ?>
                        <div class="cep-mockup-inner-content">
                            <?php foreach ( $settings['mockup_blocks'] as $block ) : ?>
                                <div class="cep-mobile-block" style="margin-bottom: 20px;">
                                    <?php if ( $block['block_type'] === 'text' ) : ?>
                                        <?php echo $this->parse_text_editor( $block['block_content'] ); ?>
                                    <?php elseif ( $block['block_type'] === 'image' && ! empty( $block['block_image']['url'] ) ) : ?>
                                        <img src="<?php echo esc_url( $block['block_image']['url'] ); ?>" alt="Block Image" style="max-width: 100%; height: auto; display: block;" />
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php
    }
}
