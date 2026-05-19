<?php
/**
 * CEP Tabs Widget.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_tabs extends \Elementor\Widget_Base {
    public function get_name()       { return 'cep_tabs'; }
    public function get_title()      { return esc_html__( 'Tabs', 'elementor-ultra-pro' ); }
    public function get_icon()       { return 'eicon-tabs'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    public function get_keywords()   { return [ 'tabs','tabbed','panels','cep' ]; }

    protected function register_controls() {
        $this->start_controls_section( 'content', [ 'label' => __('Tabs','elementor-ultra-pro') ] );

        $repeater = new \Elementor\Repeater();
        $repeater->add_control( 'tab_label', [ 'label'=>__('Tab Label','elementor-ultra-pro'), 'type'=>\Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ],  'default'=>'Tab One', 'label_block'=>true ] );
        $repeater->add_control( 'tab_icon',  [ 'label'=>__('Icon','elementor-ultra-pro'),      'type'=>\Elementor\Controls_Manager::ICONS ] );
        $repeater->add_control( 'tab_content',['label'=>__('Content','elementor-ultra-pro'),   'type'=>\Elementor\Controls_Manager::WYSIWYG, 'dynamic' => [ 'active' => true ],  'default'=>__('Tab content goes here.','elementor-ultra-pro') ] );

        $this->add_control( 'tabs', [
            'label'       => __('Tabs','elementor-ultra-pro'),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $repeater->get_controls(),
            'default'     => [
                [ 'tab_label'=>__('Features','elementor-ultra-pro'),   'tab_content'=>__('Our product has amazing features designed for developers.','elementor-ultra-pro') ],
                [ 'tab_label'=>__('Benefits','elementor-ultra-pro'),   'tab_content'=>__('Save hours of work with our pre-built widget library.','elementor-ultra-pro') ],
                [ 'tab_label'=>__('Pricing','elementor-ultra-pro'),    'tab_content'=>__('Affordable plans for freelancers and agencies.','elementor-ultra-pro') ],
            ],
            'title_field' => '{{{ tab_label }}}',
        ] );

        $this->add_control( 'tabs_position', [
            'label'   => __('Tabs Position','elementor-ultra-pro'),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'top',
            'options' => [ 'top'=>__('Top','elementor-ultra-pro'),'left'=>__('Left','elementor-ultra-pro') ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style', [ 'label'=>__('Style','elementor-ultra-pro'), 'tab'=>\Elementor\Controls_Manager::TAB_STYLE ] );
        $this->add_control( 'active_tab_bg', [
            'label'     => __('Active Tab BG','elementor-ultra-pro'),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'var(--cep-primary,#6c63ff)',
            'selectors' => [ '{{WRAPPER}} .cep-tabs__nav-item.active' => 'background: {{VALUE}}; color:#fff;' ],
        ] );
        $this->add_control( 'tab_text_color', [
            'label'     => __('Tab Text Color','elementor-ultra-pro'),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'selectors' => [ '{{WRAPPER}} .cep-tabs__nav-item' => 'color: {{VALUE}}' ],
        ] );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'=>'content_typo','selector'=>'{{WRAPPER}} .cep-tabs__panel',
        ] );
        $this->end_controls_section();
    }

    protected function render() {
        $s    = $this->get_settings_for_display();
        $pos  = $s['tabs_position'] ?? 'top';
        $tabs = $s['tabs'] ?? [];
        if ( empty($tabs) ) return;
        $uid  = 'cep-tabs-' . $this->get_id();
        ?>
        <div class="cep-tabs cep-tabs--<?php echo esc_attr($pos); ?>" id="<?php echo esc_attr($uid); ?>">
            <div class="cep-tabs__nav" role="tablist">
                <?php foreach ($tabs as $i=>$tab) :
                    $icon = $tab['tab_icon']['value'] ?? '';
                    ?>
                    <button class="cep-tabs__nav-item <?php echo $i===0?'active':''; ?>"
                            role="tab" data-tab="<?php echo $i; ?>"
                            aria-selected="<?php echo $i===0?'true':'false'; ?>">
                        <?php if ($icon) : ?><i class="<?php echo esc_attr($icon); ?>"></i><?php endif; ?>
                        <?php echo esc_html($tab['tab_label']); ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <div class="cep-tabs__content">
                <?php foreach ($tabs as $i=>$tab) : ?>
                    <div class="cep-tabs__panel <?php echo $i===0?'active':''; ?>"
                         role="tabpanel" data-panel="<?php echo $i; ?>"
                         style="<?php echo $i===0?'':'display:none;'; ?>">
                        <?php echo wp_kses_post($tab['tab_content']); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
    }
}
