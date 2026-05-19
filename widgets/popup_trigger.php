<?php
/**
 * CEP Popup Trigger Widget – Elementor Popup Builder integration.
 * Renders a customisable button that opens an Elementor Pro popup.
 * Falls back gracefully when Elementor Pro is not active.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_popup_trigger extends \Elementor\Widget_Base {
    public function get_name()       { return 'cep_popup_trigger'; }
    public function get_title()      { return esc_html__( 'Popup Trigger Button', 'elementor-ultra-pro' ); }
    public function get_icon()       { return 'eicon-button'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    public function get_keywords()   { return [ 'popup','modal','trigger','button','cep' ]; }

    protected function register_controls() {
        $this->start_controls_section( 'content', [ 'label' => __('Button','elementor-ultra-pro') ] );

        $this->add_control( 'btn_text', [
            'label'   => __( 'Button Text', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'default' => __( 'Open Popup', 'elementor-ultra-pro' ),
            'dynamic' => [ 'active' => true ],
        ] );

        $this->add_control( 'btn_icon', [
            'label'   => __( 'Icon', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::ICONS,
            'default' => [ 'value' => 'fas fa-external-link-alt', 'library' => 'fa-solid' ],
        ] );

        $this->add_control( 'icon_position', [
            'label'   => __( 'Icon Position', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'before',
            'options' => [ 'before' => __('Before Text','elementor-ultra-pro'), 'after' => __('After Text','elementor-ultra-pro') ],
        ] );

        $this->add_responsive_control( 'popup_id', [
            'label'       => __( 'Elementor Popup ID', 'elementor-ultra-pro' ),
            'description' => __( 'Enter the numeric post ID of your Elementor Pro popup template.', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::NUMBER, 'dynamic' => [ 'active' => true ], 
            'default'     => '',
        ] );

        $this->add_control( 'fallback_heading', [
            'label'   => __( 'Fallback Heading', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'default' => __( 'Popup Content', 'elementor-ultra-pro' ),
            'dynamic' => [ 'active' => true ],
        ] );

        $this->add_control( 'fallback_description', [
            'label'   => __( 'Fallback Description', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXTAREA, 'dynamic' => [ 'active' => true ],
            'default' => __( 'Enter an Elementor Popup or Template ID in the widget settings, or add Elementor Pro for full popup builder support.', 'elementor-ultra-pro' ),
            'dynamic' => [ 'active' => true ],
        ] );

        $this->add_control( 'toggle_mode', [
            'label'        => __( 'Toggle (click again to close)', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
        ] );

        $this->add_control( 'btn_style', [
            'label'   => __( 'Button Style', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'primary',
            'options' => [
                'primary'  => __('Primary','elementor-ultra-pro'),
                'outline'  => __('Outline','elementor-ultra-pro'),
                'ghost'    => __('Ghost/Text','elementor-ultra-pro'),
                'gradient' => __('Gradient','elementor-ultra-pro'),
            ],
        ] );

        $this->add_control( 'btn_size', [
            'label'   => __( 'Size', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'md',
            'options' => [ 'sm'=>'Small','md'=>'Medium','lg'=>'Large','xl'=>'Extra Large' ],
        ] );

        $this->add_control( 'full_width', [
            'label'        => __( 'Full Width', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style', [ 'label'=>__('Style','elementor-ultra-pro'), 'tab'=>\Elementor\Controls_Manager::TAB_STYLE ] );
        $this->add_control( 'custom_bg', [
            'label'     => __('Custom BG Color','elementor-ultra-pro'),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'selectors' => [ '{{WRAPPER}} .cep-popup-trigger-btn' => 'background: {{VALUE}} !important; border-color: {{VALUE}} !important;' ],
        ] );
        $this->add_control( 'custom_color', [
            'label'     => __('Custom Text Color','elementor-ultra-pro'),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'selectors' => [ '{{WRAPPER}} .cep-popup-trigger-btn' => 'color: {{VALUE}} !important;' ],
        ] );
        $this->add_responsive_control( 'border_radius', [
            'label'      => __('Border Radius (px)','elementor-ultra-pro'),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'range'      => [ 'px'=>['min'=>0,'max'=>60] ],
            'default'    => ['size'=>8],
            'selectors'  => [ '{{WRAPPER}} .cep-popup-trigger-btn' => 'border-radius: {{SIZE}}px' ],
        ] );
        $this->add_group_control( \Elementor\Group_Control_Box_Shadow::get_type(), [
            'name' => 'btn_shadow', 'selector' => '{{WRAPPER}} .cep-popup-trigger-btn',
        ] );
        $this->end_controls_section();
    }

    protected function render() {
        $s         = $this->get_settings_for_display();
        $popup_id  = absint( $s['popup_id'] ?? 0 );
        $icon_val  = $s['btn_icon']['value'] ?? '';
        $icon_pos  = $s['icon_position'] ?? 'before';
        $btn_class = 'cep-btn cep-btn--' . esc_attr($s['btn_style']) . ' cep-btn--' . esc_attr($s['btn_size']) . ' cep-popup-trigger-btn';
        if ( $s['full_width'] === 'yes' ) $btn_class .= ' cep-btn--full';
        $toggle    = $s['toggle_mode'] === 'yes' ? '1' : '0';

        $icon_html = $icon_val ? '<i class="' . esc_attr($icon_val) . '"></i>' : '';
        $is_elementor_pro = defined('ELEMENTOR_PRO_VERSION');
        ?>
        <div class="cep-popup-trigger-wrap">
            <?php if ( $is_elementor_pro && $popup_id ) :
                // Use Elementor Pro's data-elementor-open-lightbox attribute
                ?>
                <button class="<?php echo esc_attr($btn_class); ?>"
                        data-elementor-open-lightbox="yes"
                        data-elementor-lightbox-slideshow="cep-popup-<?php echo $popup_id; ?>"
                        data-elementor-lightbox-template="<?php echo $popup_id; ?>"
                        data-cep-toggle="<?php echo $toggle; ?>">
                    <?php if ($icon_html && $icon_pos==='before') echo $icon_html . ' '; ?>
                    <?php echo esc_html($s['btn_text']); ?>
                    <?php if ($icon_html && $icon_pos==='after') echo ' ' . $icon_html; ?>
                </button>
            <?php else :
                // Fallback: native CEP modal (no Elementor Pro required)
                $target_id = 'cep-modal-' . $this->get_id();
                ?>
                <button class="<?php echo esc_attr($btn_class); ?>"
                        data-cep-modal="<?php echo esc_attr($target_id); ?>"
                        data-cep-toggle="<?php echo $toggle; ?>">
                    <?php if ($icon_html && $icon_pos==='before') echo $icon_html . ' '; ?>
                    <?php echo esc_html($s['btn_text']); ?>
                    <?php if ($icon_html && $icon_pos==='after') echo ' ' . $icon_html; ?>
                </button>

                <!-- Native CEP Modal (fallback) -->
                <div id="<?php echo esc_attr($target_id); ?>" class="cep-modal" style="display:none;" role="dialog" aria-modal="true">
                    <div class="cep-modal__backdrop"></div>
                    <div class="cep-modal__box">
                        <button class="cep-modal__close" aria-label="<?php esc_attr_e('Close','elementor-ultra-pro'); ?>">
                            <i class="fas fa-times"></i>
                        </button>
                        <div class="cep-modal__content">
                            <?php if ( $popup_id && get_post($popup_id) ) :
                                echo do_shortcode('[elementor-template id="'.$popup_id.'"]');
                            else : ?>
                                <?php if ( ! empty( $s['fallback_heading'] ) ) : ?>
                                    <h2><?php echo esc_html( $s['fallback_heading'] ); ?></h2>
                                <?php endif; ?>
                                <?php if ( ! empty( $s['fallback_description'] ) ) : ?>
                                    <p><?php echo wp_kses_post( $s['fallback_description'] ); ?></p>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }
}
