<?php
/**
 * CEP FAQ / Accordion Widget.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_faq extends \Elementor\Widget_Base {
    public function get_name()       { return 'cep_faq'; }
    public function get_title()      { return esc_html__( 'FAQ / Accordion', 'elementor-ultra-pro' ); }
    public function get_icon()       { return 'eicon-accordion'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    public function get_keywords()   { return [ 'faq','accordion','toggle','cep' ]; }

    protected function register_controls() {
        $this->start_controls_section( 'content', [ 'label' => __( 'FAQ Items', 'elementor-ultra-pro' ) ] );

        $repeater = new \Elementor\Repeater();
        $repeater->add_control( 'question', [
            'label'       => __( 'Question', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'default'     => __( 'What is your return policy?', 'elementor-ultra-pro' ),
            'label_block' => true,
            'dynamic'     => [ 'active' => true ],
        ] );
        $repeater->add_control( 'answer', [
            'label'   => __( 'Answer', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::WYSIWYG, 'dynamic' => [ 'active' => true ], 
            'default' => __( 'We offer a 30-day hassle-free return policy on all items.', 'elementor-ultra-pro' ),
            'dynamic' => [ 'active' => true ],
        ] );
        $repeater->add_control( 'open_default', [
            'label'        => __( 'Open by Default', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
        ] );

        $this->add_control( 'items', [
            'label'       => __( 'Items', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $repeater->get_controls(),
            'default'     => [
                [ 'question' => __('What is Elementor Ultra Pro?','elementor-ultra-pro'),       'answer' => __('Elementor Ultra Pro is a premium Elementor addon with beautiful widgets.','elementor-ultra-pro'), 'open_default'=>'yes' ],
                [ 'question' => __('Is WooCommerce supported?','elementor-ultra-pro'),   'answer' => __('Yes! CEP includes WooCommerce product widgets.','elementor-ultra-pro') ],
                [ 'question' => __('Can I use it on multiple sites?','elementor-ultra-pro'), 'answer' => __('Your license allows use on a set number of sites. Check your plan.','elementor-ultra-pro') ],
            ],
            'title_field' => '{{{ question }}}',
        ] );

        $this->add_control( 'accordion_mode', [
            'label'        => __( 'Accordion Mode (close others)', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'icon_open', [
            'label'   => __( 'Open Icon', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::ICONS,
            'default' => [ 'value' => 'fas fa-minus', 'library' => 'fa-solid' ],
        ] );

        $this->add_control( 'icon_closed', [
            'label'   => __( 'Closed Icon', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::ICONS,
            'default' => [ 'value' => 'fas fa-plus', 'library' => 'fa-solid' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style', [ 'label' => __( 'Style', 'elementor-ultra-pro' ), 'tab' => \Elementor\Controls_Manager::TAB_STYLE ] );
        $this->add_control( 'question_color', [
            'label'     => __( 'Question Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'var(--cep-heading,#1a1a2e)',
            'selectors' => [ '{{WRAPPER}} .cep-faq__q' => 'color: {{VALUE}}' ],
        ] );
        $this->add_control( 'active_bg', [
            'label'     => __( 'Active Header BG', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'var(--cep-primary,#6c63ff)',
            'selectors' => [ '{{WRAPPER}} .cep-faq__item.active .cep-faq__header' => 'background: {{VALUE}}' ],
        ] );
        $this->add_control( 'active_color', [
            'label'     => __( 'Active Question Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .cep-faq__item.active .cep-faq__q' => 'color: {{VALUE}}' ],
        ] );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name' => 'q_typo', 'selector' => '{{WRAPPER}} .cep-faq__q',
        ] );
        $this->end_controls_section();
    }

    protected function render() {
        $s    = $this->get_settings_for_display();
        $mode = $s['accordion_mode'] === 'yes' ? '1' : '0';
        $icon_o = $s['icon_open']['value']   ?? 'fas fa-minus';
        $icon_c = $s['icon_closed']['value'] ?? 'fas fa-plus';
        ?>
        <div class="cep-faq" data-accordion="<?php echo esc_attr($mode); ?>">
            <?php foreach ( $s['items'] as $i => $item ) :
                $open = $item['open_default'] === 'yes';
                // Register WPML strings
                cep_register_string( 'Elementor Ultra Pro – FAQ Widget', 'Question '.$i, $item['question'] );
                cep_register_string( 'Elementor Ultra Pro – FAQ Widget', 'Answer '.$i,   $item['answer'] );
                $question = cep_translate_string( 'Elementor Ultra Pro – FAQ Widget', 'Question '.$i, $item['question'] );
                $answer   = cep_translate_string( 'Elementor Ultra Pro – FAQ Widget', 'Answer '.$i,   $item['answer'] );
                ?>
                <div class="cep-faq__item <?php echo $open ? 'active' : ''; ?>"
                     itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                    <div class="cep-faq__header" role="button" tabindex="0" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>">
                        <span class="cep-faq__q" itemprop="name"><?php echo esc_html( $question ); ?></span>
                        <span class="cep-faq__icon">
                            <i class="cep-icon-open <?php echo esc_attr($icon_o); ?>"></i>
                            <i class="cep-icon-closed <?php echo esc_attr($icon_c); ?>"></i>
                        </span>
                    </div>
                    <div class="cep-faq__body" style="<?php echo $open ? '' : 'display:none;'; ?>"
                         itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                        <div class="cep-faq__answer" itemprop="text">
                            <?php echo wp_kses_post( $answer ); ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
    }
}
