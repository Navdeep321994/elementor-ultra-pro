<?php
/**
 * CEP Stats Counter Widget – animated number counter.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_counter extends \Elementor\Widget_Base {

    public function get_name()       { return 'cep_counter'; }
    public function get_title()      { return esc_html__( 'Stats Counter', 'elementor-ultra-pro' ); }
    public function get_icon()       { return 'eicon-counter'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    public function get_keywords()   { return [ 'counter', 'stats', 'number', 'cep' ]; }

    protected function register_controls() {

        $this->start_controls_section( 'content', [ 'label' => esc_html__( 'Counter Items', 'elementor-ultra-pro' ) ] );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control( 'icon', [
            'label'   => esc_html__( 'Icon', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::ICONS,
            'default' => [ 'value' => 'fas fa-star', 'library' => 'fa-solid' ],
        ] );

        $repeater->add_responsive_control( 'number', [
            'label'   => esc_html__( 'Target Number', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::NUMBER, 'dynamic' => [ 'active' => true ], 
            'default' => 100,
        ] );

        $repeater->add_control( 'suffix', [
            'label'   => esc_html__( 'Suffix', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'default' => '+',
        ] );

        $repeater->add_control( 'label', [
            'label'   => esc_html__( 'Label', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'default' => esc_html__( 'Happy Clients', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'items', [
            'label'       => esc_html__( 'Counter Items', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $repeater->get_controls(),
            'default'     => [
                [ 'icon' => [ 'value' => 'fas fa-users', 'library' => 'fa-solid' ],  'number' => 1500, 'suffix' => '+', 'label' => esc_html__( 'Happy Clients', 'elementor-ultra-pro' ) ],
                [ 'icon' => [ 'value' => 'fas fa-project-diagram', 'library' => 'fa-solid' ], 'number' => 320,  'suffix' => '+', 'label' => esc_html__( 'Projects Done', 'elementor-ultra-pro' ) ],
                [ 'icon' => [ 'value' => 'fas fa-award', 'library' => 'fa-solid' ],   'number' => 45,   'suffix' => '',  'label' => esc_html__( 'Awards Won', 'elementor-ultra-pro' ) ],
                [ 'icon' => [ 'value' => 'fas fa-clock', 'library' => 'fa-solid' ],   'number' => 10,   'suffix' => 'y', 'label' => esc_html__( 'Years Experience', 'elementor-ultra-pro' ) ],
            ],
            'title_field' => '{{{ label }}}',
        ] );

        $this->add_responsive_control( 'count_duration', [
            'label'   => esc_html__( 'Count Duration (ms)', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::NUMBER, 'dynamic' => [ 'active' => true ], 
            'default' => 2000,
            'min'     => 500,
            'max'     => 5000,
        ] );

        $this->end_controls_section();

        // Style
        $this->start_controls_section( 'style', [
            'label' => esc_html__( 'Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'number_color', [
            'label'     => esc_html__( 'Number Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => '#6c63ff',
            'selectors' => [ '{{WRAPPER}} .cep-counter__number' => 'color: {{VALUE}}' ],
        ] );

        $this->add_control( 'icon_color', [
            'label'     => esc_html__( 'Icon Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => '#6c63ff',
            'selectors' => [ '{{WRAPPER}} .cep-counter__icon i' => 'color: {{VALUE}}' ],
        ] );

        $this->add_control( 'label_color', [
            'label'     => esc_html__( 'Label Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'selectors' => [ '{{WRAPPER}} .cep-counter__label' => 'color: {{VALUE}}' ],
        ] );

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        if ( empty( $s['items'] ) ) return;
        ?>
        <div class="cep-counters-wrap" data-duration="<?php echo esc_attr( $s['count_duration'] ); ?>">
            <?php foreach ( $s['items'] as $item ) : ?>
                <div class="cep-counter-item">
                    <?php if ( ! empty( $item['icon']['value'] ) ) : ?>
                        <div class="cep-counter__icon">
                            <i class="<?php echo esc_attr( $item['icon']['value'] ); ?>"></i>
                        </div>
                    <?php endif; ?>
                    <div class="cep-counter__number" data-target="<?php echo esc_attr( $item['number'] ); ?>">0</div>
                    <?php if ( ! empty( $item['suffix'] ) ) : ?>
                        <span class="cep-counter__suffix"><?php echo esc_html( $item['suffix'] ); ?></span>
                    <?php endif; ?>
                    <p class="cep-counter__label"><?php echo esc_html( $item['label'] ); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
    }
}
