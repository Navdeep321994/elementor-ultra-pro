<?php
/**
 * CEP Timeline Widget.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_timeline extends \Elementor\Widget_Base {
    public function get_name()       { return 'cep_timeline'; }
    public function get_title()      { return esc_html__( 'Timeline', 'elementor-ultra-pro' ); }
    public function get_icon()       { return 'eicon-time-line'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    public function get_keywords()   { return [ 'timeline','history','steps','cep' ]; }

    protected function register_controls() {
        $this->start_controls_section( 'content', [ 'label' => __('Timeline Items','elementor-ultra-pro') ] );

        $repeater = new \Elementor\Repeater();
        $repeater->add_control( 'date',        [ 'label'=>__('Date / Label','elementor-ultra-pro'), 'type'=>\Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ],  'default'=>'Jan 2024' ] );
        $repeater->add_control( 'title',       [ 'label'=>__('Title','elementor-ultra-pro'),        'type'=>\Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ],  'default'=>'Company Founded', 'label_block'=>true ] );
        $repeater->add_control( 'description', [ 'label'=>__('Description','elementor-ultra-pro'),  'type'=>\Elementor\Controls_Manager::TEXTAREA, 'dynamic' => [ 'active' => true ], 'default'=>'We launched our first product to the market.' ] );
        $repeater->add_control( 'icon',        [ 'label'=>__('Icon','elementor-ultra-pro'),         'type'=>\Elementor\Controls_Manager::ICONS, 'default'=>['value'=>'fas fa-star','library'=>'fa-solid'] ] );
        $repeater->add_control( 'highlight',   [ 'label'=>__('Highlight','elementor-ultra-pro'),    'type'=>\Elementor\Controls_Manager::SWITCHER, 'return_value'=>'yes' ] );

        $this->add_control( 'items', [
            'label'       => __('Items','elementor-ultra-pro'),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $repeater->get_controls(),
            'default'     => [
                [ 'date'=>'2018','title'=>'Company Founded',  'description'=>'Started with a small team of 3 people.', 'icon'=>['value'=>'fas fa-rocket'] ],
                [ 'date'=>'2020','title'=>'First Investment', 'description'=>'Raised $2M seed funding.',               'icon'=>['value'=>'fas fa-chart-line'], 'highlight'=>'yes' ],
                [ 'date'=>'2022','title'=>'Product Launch',   'description'=>'Released Elementor Ultra Pro to the world.',    'icon'=>['value'=>'fas fa-star'] ],
                [ 'date'=>'2024','title'=>'10,000 Users',     'description'=>'Hit our first major user milestone.',    'icon'=>['value'=>'fas fa-users'] ],
            ],
            'title_field' => '{{{ date }}} – {{{ title }}}',
        ] );

        $this->add_control( 'layout', [
            'label'   => __('Layout','elementor-ultra-pro'),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'alternate',
            'options' => [
                'alternate' => __('Alternate (left/right)','elementor-ultra-pro'),
                'left'      => __('All Left','elementor-ultra-pro'),
                'right'     => __('All Right','elementor-ultra-pro'),
            ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style', [ 'label'=>__('Style','elementor-ultra-pro'), 'tab'=>\Elementor\Controls_Manager::TAB_STYLE ] );
        $this->add_control( 'line_color', [
            'label'     => __('Line Color','elementor-ultra-pro'),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'var(--cep-primary,#6c63ff)',
            'selectors' => [ '{{WRAPPER}} .cep-timeline::before' => 'background: {{VALUE}}', '{{WRAPPER}} .cep-timeline__dot' => 'background: {{VALUE}}; border-color: {{VALUE}}' ],
        ] );
        $this->add_control( 'highlight_color', [
            'label'     => __('Highlight BG','elementor-ultra-pro'),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'var(--cep-primary,#6c63ff)',
            'selectors' => [ '{{WRAPPER}} .cep-timeline__item--highlight .cep-timeline__card' => 'background: {{VALUE}}; color:#fff;' ],
        ] );
        $this->end_controls_section();
    }

    protected function render() {
        $s      = $this->get_settings_for_display();
        $layout = $s['layout'] ?? 'alternate';
        ?>
        <div class="cep-timeline cep-timeline--<?php echo esc_attr($layout); ?>">
            <?php foreach ( $s['items'] as $i => $item ) :
                $side = $layout === 'right' ? 'right' : ( $layout === 'left' ? 'left' : ( $i % 2 === 0 ? 'left' : 'right' ) );
                $hl   = $item['highlight'] === 'yes' ? ' cep-timeline__item--highlight' : '';
                $icon = $item['icon']['value'] ?? 'fas fa-circle';
                ?>
                <div class="cep-timeline__item cep-timeline__item--<?php echo esc_attr($side.$hl); ?>">
                    <div class="cep-timeline__dot"><i class="<?php echo esc_attr($icon); ?>"></i></div>
                    <div class="cep-timeline__card">
                        <span class="cep-timeline__date"><?php echo esc_html($item['date']); ?></span>
                        <h3 class="cep-timeline__title"><?php echo esc_html($item['title']); ?></h3>
                        <p class="cep-timeline__desc"><?php echo esc_html($item['description']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
    }
}
