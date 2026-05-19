<?php
/**
 * CEP Progress Bars Widget.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_progress_bars extends \Elementor\Widget_Base {
    public function get_name()       { return 'cep_progress_bars'; }
    public function get_title()      { return esc_html__( 'Progress Bars', 'elementor-ultra-pro' ); }
    public function get_icon()       { return 'eicon-skill-bar'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    public function get_keywords()   { return [ 'progress','skills','bars','percentage','cep' ]; }

    protected function register_controls() {
        $this->start_controls_section( 'content', [ 'label' => __('Skills / Progress','elementor-ultra-pro') ] );

        $repeater = new \Elementor\Repeater();
        $repeater->add_control( 'label',      [ 'label'=>__('Label','elementor-ultra-pro'),    'type'=>\Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ],  'default'=>'Web Design' ] );
        $repeater->add_responsive_control( 'percentage', [ 'label'=>__('Percentage','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::NUMBER, 'dynamic' => [ 'active' => true ], 'default'=>80,'min'=>0,'max'=>100 ] );
        $repeater->add_control( 'bar_color',  [ 'label'=>__('Bar Color','elementor-ultra-pro'), 'type'=>\Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ],  'default'=>'' ] );
        $repeater->add_control( 'bar_gradient_end', [ 'label'=>__('Gradient End','elementor-ultra-pro'), 'type'=>\Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ],  'default'=>'' ] );

        $this->add_control( 'skills', [
            'label'       => __('Skills','elementor-ultra-pro'),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $repeater->get_controls(),
            'default'     => [
                [ 'label'=>'WordPress',   'percentage'=>95 ],
                [ 'label'=>'Elementor',   'percentage'=>90 ],
                [ 'label'=>'JavaScript',  'percentage'=>80 ],
                [ 'label'=>'WooCommerce', 'percentage'=>75 ],
            ],
            'title_field' => '{{{ label }}} – {{{ percentage }}}%',
        ] );

        $this->add_control( 'show_percentage', [
            'label'        => __('Show Percentage','elementor-ultra-pro'),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'bar_style', [
            'label'   => __('Bar Style','elementor-ultra-pro'),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'default',
            'options' => [ 'default'=>__('Standard','elementor-ultra-pro'),'striped'=>__('Striped','elementor-ultra-pro'),'rounded'=>__('Pill','elementor-ultra-pro') ],
        ] );

        $this->add_control( 'animate', [
            'label'        => __('Animate on Scroll','elementor-ultra-pro'),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style', [ 'label'=>__('Style','elementor-ultra-pro'), 'tab'=>\Elementor\Controls_Manager::TAB_STYLE ] );
        $this->add_responsive_control( 'bar_height', [
            'label'      => __('Bar Height (px)','elementor-ultra-pro'),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'range'      => [ 'px'=>['min'=>4,'max'=>40] ],
            'default'    => [ 'size'=>12 ],
            'selectors'  => [ '{{WRAPPER}} .cep-progress__track' => 'height: {{SIZE}}px' ],
        ] );
        $this->add_control( 'default_bar_color', [
            'label'     => __('Default Bar Color','elementor-ultra-pro'),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'var(--cep-primary,#6c63ff)',
            'selectors' => [ '{{WRAPPER}} .cep-progress__fill' => 'background: {{VALUE}}' ],
        ] );
        $this->add_control( 'track_bg', [
            'label'     => __('Track Background','elementor-ultra-pro'),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => '#e8e8f0',
            'selectors' => [ '{{WRAPPER}} .cep-progress__track' => 'background: {{VALUE}}' ],
        ] );
        $this->add_control( 'label_color', [
            'label'     => __('Label Color','elementor-ultra-pro'),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'selectors' => [ '{{WRAPPER}} .cep-progress__label' => 'color: {{VALUE}}' ],
        ] );
        $this->end_controls_section();
    }

    protected function render() {
        $s      = $this->get_settings_for_display();
        $skills = $s['skills'] ?? [];
        $style  = $s['bar_style'] ?? 'default';
        $anim   = $s['animate'] === 'yes' ? '1' : '0';
        $showp  = $s['show_percentage'] === 'yes';
        ?>
        <div class="cep-progress-bars cep-progress-bars--<?php echo esc_attr($style); ?>" data-animate="<?php echo $anim; ?>">
            <?php foreach ( $skills as $skill ) :
                $pct   = min(100, max(0, intval($skill['percentage'])));
                $bc    = $skill['bar_color'] ?? '';
                $bg2   = $skill['bar_gradient_end'] ?? '';
                $fill_style = '';
                if ($bc && $bg2) $fill_style = "background:linear-gradient(90deg,{$bc},{$bg2});";
                elseif ($bc)     $fill_style = "background:{$bc};";
                ?>
                <div class="cep-progress__item">
                    <div class="cep-progress__meta">
                        <span class="cep-progress__label"><?php echo esc_html($skill['label']); ?></span>
                        <?php if ($showp) : ?>
                            <span class="cep-progress__pct" data-pct="<?php echo $pct; ?>">0%</span>
                        <?php endif; ?>
                    </div>
                    <div class="cep-progress__track">
                        <div class="cep-progress__fill"
                             data-width="<?php echo $pct; ?>"
                             style="width:0%;<?php echo esc_attr($fill_style); ?>"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
    }
}
