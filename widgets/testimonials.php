<?php
/**
 * CEP Testimonials Widget.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_testimonials extends \Elementor\Widget_Base {

    public function get_name()       { return 'cep_testimonials'; }
    public function get_title()      { return esc_html__( 'Testimonials', 'elementor-ultra-pro' ); }
    public function get_icon()       { return 'eicon-testimonial-carousel'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    public function get_keywords()   { return [ 'testimonial', 'review', 'cep' ]; }

    protected function register_controls() {

        $this->start_controls_section( 'content', [ 'label' => esc_html__( 'Testimonials', 'elementor-ultra-pro' ) ] );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control( 'avatar', [
            'label' => esc_html__( 'Avatar', 'elementor-ultra-pro' ),
            'type'  => \Elementor\Controls_Manager::MEDIA, 'dynamic' => [ 'active' => true ], 
        ] );

        $repeater->add_control( 'name', [
            'label'   => esc_html__( 'Name', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'default' => esc_html__( 'John Smith', 'elementor-ultra-pro' ),
        ] );

        $repeater->add_control( 'role', [
            'label'   => esc_html__( 'Role / Company', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'default' => esc_html__( 'CEO, Company Inc.', 'elementor-ultra-pro' ),
        ] );

        $repeater->add_control( 'quote', [
            'label'   => esc_html__( 'Quote', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXTAREA, 'dynamic' => [ 'active' => true ],
            'default' => esc_html__( 'This plugin transformed our workflow completely. Highly recommend!', 'elementor-ultra-pro' ),
        ] );

        $repeater->add_responsive_control( 'rating', [
            'label'   => esc_html__( 'Rating (1-5)', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::NUMBER, 'dynamic' => [ 'active' => true ], 
            'default' => 5,
            'min'     => 1,
            'max'     => 5,
        ] );

        $this->add_control( 'items', [
            'label'       => esc_html__( 'Items', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $repeater->get_controls(),
            'default'     => [
                [ 'name' => 'Alice Johnson', 'role' => 'Marketing Lead', 'quote' => 'Absolutely love Elementor Ultra Pro – the widgets are beautiful and easy to use.', 'rating' => 5 ],
                [ 'name' => 'Mark Davis',    'role' => 'Freelance Developer', 'quote' => 'Saves me hours every project. The card and hero widgets alone are worth it.', 'rating' => 5 ],
            ],
            'title_field' => '{{{ name }}}',
        ] );

        $this->add_control( 'autoplay', [
            'label'        => esc_html__( 'Auto Play', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style', [
            'label' => esc_html__( 'Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'card_bg', [
            'label'     => esc_html__( 'Card Background', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .cep-testi-item' => 'background: {{VALUE}}' ],
        ] );

        $this->add_control( 'star_color', [
            'label'     => esc_html__( 'Star Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => '#f59e0b',
            'selectors' => [ '{{WRAPPER}} .cep-testi-stars i' => 'color: {{VALUE}}' ],
        ] );

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        if ( empty( $s['items'] ) ) return;
        $autoplay = $s['autoplay'] === 'yes' ? 'data-autoplay="1"' : '';
        ?>
        <div class="cep-testimonials" <?php echo $autoplay; ?>>
            <div class="cep-testi-track">
            <?php foreach ( $s['items'] as $item ) : ?>
                <div class="cep-testi-item">
                    <div class="cep-testi-stars">
                        <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
                            <i class="<?php echo $i <= intval( $item['rating'] ) ? 'fas' : 'far'; ?> fa-star"></i>
                        <?php endfor; ?>
                    </div>
                    <blockquote class="cep-testi-quote"><?php echo esc_html( $item['quote'] ); ?></blockquote>
                    <div class="cep-testi-author">
                        <?php if ( ! empty( $item['avatar']['url'] ) ) : ?>
                            <img src="<?php echo esc_url( $item['avatar']['url'] ); ?>" alt="<?php echo esc_attr( $item['name'] ); ?>" class="cep-testi-avatar" />
                        <?php else : ?>
                            <div class="cep-testi-avatar cep-testi-avatar--placeholder">
                                <?php echo esc_html( mb_substr( $item['name'], 0, 1 ) ); ?>
                            </div>
                        <?php endif; ?>
                        <div>
                            <strong class="cep-testi-name"><?php echo esc_html( $item['name'] ); ?></strong>
                            <span class="cep-testi-role"><?php echo esc_html( $item['role'] ); ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            </div>
            <div class="cep-testi-dots"></div>
        </div>
        <?php
    }
}
