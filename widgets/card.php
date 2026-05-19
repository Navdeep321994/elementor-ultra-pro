<?php
/**
 * CEP Card Widget – enhanced version of the original.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_card extends \Elementor\Widget_Base {

    public function get_name()       { return 'cep_card'; }
    public function get_title()      { return esc_html__( 'Modern Card', 'elementor-ultra-pro' ); }
    public function get_icon()       { return 'eicon-image-box'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    public function get_keywords()   { return [ 'card', 'box', 'cep', 'image' ]; }

    protected function register_controls() {

        // ── Content ──────────────────────────────────────────────────────────
        $this->start_controls_section( 'section_content', [
            'label' => esc_html__( 'Content', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'image', [
            'label'   => esc_html__( 'Image', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::MEDIA, 'dynamic' => [ 'active' => true ], 
            'default' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
        ] );

        $this->add_control( 'title', [
            'label'   => esc_html__( 'Title', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'default' => esc_html__( 'Card Title', 'elementor-ultra-pro' ),
            'dynamic' => [ 'active' => true ],
        ] );

        $this->add_control( 'description', [
            'label'   => esc_html__( 'Description', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXTAREA, 'dynamic' => [ 'active' => true ],
            'default' => esc_html__( 'A short description for your card widget.', 'elementor-ultra-pro' ),
            'dynamic' => [ 'active' => true ],
        ] );

        $this->add_control( 'button_text', [
            'label'   => esc_html__( 'Button Text', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'default' => esc_html__( 'Learn More', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'button_link', [
            'label'   => esc_html__( 'Button Link', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::URL, 'dynamic' => [ 'active' => true ], 
            'default' => [ 'url' => '#' ],
            'dynamic' => [ 'active' => true ],
        ] );

        $this->add_control( 'badge_text', [
            'label'       => esc_html__( 'Badge Text', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'placeholder' => esc_html__( 'New', 'elementor-ultra-pro' ),
        ] );

        $this->end_controls_section();

        // ── Style: Card ───────────────────────────────────────────────────────
        $this->start_controls_section( 'section_style_card', [
            'label' => esc_html__( 'Card', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'bg_color', [
            'label'     => esc_html__( 'Background', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .cep-card' => 'background: {{VALUE}}' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Box_Shadow::get_type(), [
            'name'     => 'card_shadow',
            'selector' => '{{WRAPPER}} .cep-card',
        ] );

        $this->add_group_control( \Elementor\Group_Control_Border::get_type(), [
            'name'     => 'card_border',
            'selector' => '{{WRAPPER}} .cep-card',
        ] );

        $this->add_responsive_control( 'card_border_radius', [
            'label'      => esc_html__( 'Border Radius', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%' ],
            'selectors'  => [ '{{WRAPPER}} .cep-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ] );

        $this->add_control( 'hover_lift', [
            'label'        => esc_html__( 'Hover Lift Effect', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'label_on'     => esc_html__( 'Yes', 'elementor-ultra-pro' ),
            'label_off'    => esc_html__( 'No', 'elementor-ultra-pro' ),
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->end_controls_section();

        // ── Style: Typography ─────────────────────────────────────────────────
        $this->start_controls_section( 'section_style_typography', [
            'label' => esc_html__( 'Typography', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'title_color', [
            'label'     => esc_html__( 'Title Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'selectors' => [ '{{WRAPPER}} .cep-card__title' => 'color: {{VALUE}}' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'title_typography',
            'selector' => '{{WRAPPER}} .cep-card__title',
        ] );

        $this->add_control( 'desc_color', [
            'label'     => esc_html__( 'Description Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'selectors' => [ '{{WRAPPER}} .cep-card__desc' => 'color: {{VALUE}}' ],
        ] );

        $this->end_controls_section();

        // ── Style: Button ─────────────────────────────────────────────────────
        $this->start_controls_section( 'section_style_button', [
            'label' => esc_html__( 'Button', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'btn_bg', [
            'label'     => esc_html__( 'Background', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => '#6c63ff',
            'selectors' => [ '{{WRAPPER}} .cep-card__btn' => 'background: {{VALUE}}' ],
        ] );

        $this->add_control( 'btn_color', [
            'label'     => esc_html__( 'Text Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .cep-card__btn' => 'color: {{VALUE}}' ],
        ] );

        $this->end_controls_section();
    }

    protected function render() {
        $s    = $this->get_settings_for_display();
        $lift = $s['hover_lift'] === 'yes' ? ' cep-hover-lift' : '';
        $link = ! empty( $s['button_link']['url'] ) ? esc_url( $s['button_link']['url'] ) : '#';
        $target = ! empty( $s['button_link']['is_external'] ) ? '_blank' : '_self';
        $norel  = ! empty( $s['button_link']['nofollow'] ) ? 'nofollow' : '';
        ?>
        <div class="cep-card<?php echo esc_attr( $lift ); ?>">
            <?php if ( ! empty( $s['badge_text'] ) ) : ?>
                <span class="cep-card__badge"><?php echo esc_html( $s['badge_text'] ); ?></span>
            <?php endif; ?>

            <?php if ( ! empty( $s['image']['url'] ) ) : ?>
                <div class="cep-card__image">
                    <img src="<?php echo esc_url( $s['image']['url'] ); ?>" alt="<?php echo esc_attr( $s['title'] ); ?>" />
                </div>
            <?php endif; ?>

            <div class="cep-card__body">
                <?php if ( ! empty( $s['title'] ) ) : ?>
                    <h3 class="cep-card__title"><?php echo esc_html( $s['title'] ); ?></h3>
                <?php endif; ?>

                <?php if ( ! empty( $s['description'] ) ) : ?>
                    <p class="cep-card__desc"><?php echo esc_html( $s['description'] ); ?></p>
                <?php endif; ?>

                <?php if ( ! empty( $s['button_text'] ) ) : ?>
                    <a href="<?php echo $link; ?>" target="<?php echo esc_attr( $target ); ?>"
                       rel="<?php echo esc_attr( $norel ); ?>" class="cep-card__btn">
                        <?php echo esc_html( $s['button_text'] ); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
}
