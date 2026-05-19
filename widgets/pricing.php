<?php
/**
 * CEP Pricing Table Widget.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_pricing extends \Elementor\Widget_Base {

    public function get_name()       { return 'cep_pricing'; }
    public function get_title()      { return esc_html__( 'Pricing Table', 'elementor-ultra-pro' ); }
    public function get_icon()       { return 'eicon-price-table'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    public function get_keywords()   { return [ 'pricing', 'price', 'table', 'plan', 'cep' ]; }

    protected function register_controls() {

        $this->start_controls_section( 'content', [ 'label' => esc_html__( 'Pricing', 'elementor-ultra-pro' ) ] );

        $this->add_control( 'plan_name', [
            'label'   => esc_html__( 'Plan Name', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'default' => esc_html__( 'Pro Plan', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'price', [
            'label'   => esc_html__( 'Price', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'default' => '29',
        ] );

        $this->add_control( 'currency', [
            'label'   => esc_html__( 'Currency Symbol', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'default' => '$',
        ] );

        $this->add_control( 'period', [
            'label'   => esc_html__( 'Billing Period', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'default' => esc_html__( '/ month', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'description', [
            'label'   => esc_html__( 'Description', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXTAREA, 'dynamic' => [ 'active' => true ],
            'default' => esc_html__( 'Perfect for growing businesses.', 'elementor-ultra-pro' ),
        ] );

        // Features list
        $repeater = new \Elementor\Repeater();
        $repeater->add_control( 'feature', [
            'label'   => esc_html__( 'Feature', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'default' => esc_html__( 'Unlimited Widgets', 'elementor-ultra-pro' ),
        ] );
        $repeater->add_control( 'included', [
            'label'        => esc_html__( 'Included', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'features', [
            'label'       => esc_html__( 'Features', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $repeater->get_controls(),
            'default'     => [
                [ 'feature' => 'Unlimited Widgets',  'included' => 'yes' ],
                [ 'feature' => 'Priority Support',   'included' => 'yes' ],
                [ 'feature' => 'Auto Updates',       'included' => 'yes' ],
                [ 'feature' => 'White Label',        'included' => '' ],
            ],
            'title_field' => '{{{ feature }}}',
        ] );

        $this->add_control( 'btn_text', [
            'label'   => esc_html__( 'Button Text', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'default' => esc_html__( 'Get Started', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'btn_link', [
            'label'   => esc_html__( 'Button Link', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::URL, 'dynamic' => [ 'active' => true ], 
            'default' => [ 'url' => '#' ],
        ] );

        $this->add_control( 'featured', [
            'label'        => esc_html__( 'Featured / Popular', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => '',
        ] );

        $this->add_control( 'badge_label', [
            'label'     => esc_html__( 'Badge Label', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'default'   => esc_html__( 'Most Popular', 'elementor-ultra-pro' ),
            'condition' => [ 'featured' => 'yes' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style', [
            'label' => esc_html__( 'Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'accent_color', [
            'label'     => esc_html__( 'Accent Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => '#6c63ff',
            'selectors' => [
                '{{WRAPPER}} .cep-pricing__btn'    => 'background: {{VALUE}}',
                '{{WRAPPER}} .cep-pricing__price'  => 'color: {{VALUE}}',
                '{{WRAPPER}} .cep-pricing--featured' => 'border-color: {{VALUE}}',
            ],
        ] );

        $this->end_controls_section();
    }

    protected function render() {
        $s        = $this->get_settings_for_display();
        $featured = $s['featured'] === 'yes' ? ' cep-pricing--featured' : '';
        ?>
        <div class="cep-pricing<?php echo esc_attr( $featured ); ?>">
            <?php if ( $s['featured'] === 'yes' && ! empty( $s['badge_label'] ) ) : ?>
                <span class="cep-pricing__badge"><?php echo esc_html( $s['badge_label'] ); ?></span>
            <?php endif; ?>
            <div class="cep-pricing__header">
                <h3 class="cep-pricing__plan"><?php echo esc_html( $s['plan_name'] ); ?></h3>
                <div class="cep-pricing__price-wrap">
                    <span class="cep-pricing__currency"><?php echo esc_html( $s['currency'] ); ?></span>
                    <span class="cep-pricing__price"><?php echo esc_html( $s['price'] ); ?></span>
                    <span class="cep-pricing__period"><?php echo esc_html( $s['period'] ); ?></span>
                </div>
                <?php if ( ! empty( $s['description'] ) ) : ?>
                    <p class="cep-pricing__desc"><?php echo esc_html( $s['description'] ); ?></p>
                <?php endif; ?>
            </div>
            <ul class="cep-pricing__features">
                <?php foreach ( $s['features'] as $item ) : ?>
                    <li class="<?php echo $item['included'] === 'yes' ? 'included' : 'excluded'; ?>">
                        <i class="fas fa-<?php echo $item['included'] === 'yes' ? 'check' : 'times'; ?>"></i>
                        <?php echo esc_html( $item['feature'] ); ?>
                    </li>
                <?php endforeach; ?>
            </ul>
            <a href="<?php echo esc_url( $s['btn_link']['url'] ?? '#' ); ?>" class="cep-pricing__btn">
                <?php echo esc_html( $s['btn_text'] ); ?>
            </a>
        </div>
        <?php
    }
}
