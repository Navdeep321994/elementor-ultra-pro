<?php
/**
 * CEP Icon Box Widget – icon + title + description + optional link/button.
 */
if ( ! defined('ABSPATH') ) exit;

class CEP_icon_box extends \Elementor\Widget_Base {
    public function get_name()       { return 'cep_icon_box'; }
    public function get_title()      { return __('Icon Box','elementor-ultra-pro'); }
    public function get_icon()       { return 'eicon-icon-box'; }
    public function get_categories() { return ['elementor-ultra-pro']; }
    public function get_keywords()   { return ['icon','box','feature','service','cep']; }

    protected function register_controls() {
        $this->start_controls_section('content', ['label'=>__('Content','elementor-ultra-pro')]);
        $this->add_control('icon', ['label'=>__('Icon','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::ICONS,'default'=>['value'=>'fas fa-star','library'=>'fa-solid']]);
        $this->add_control('icon_position', ['label'=>__('Icon Position','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::SELECT,'default'=>'top','options'=>['top'=>__('Top','elementor-ultra-pro'),'left'=>__('Left','elementor-ultra-pro'),'right'=>__('Right','elementor-ultra-pro')]]);
        $this->add_control('title', ['label'=>__('Title','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 'default'=>__('Our Feature','elementor-ultra-pro'),'label_block'=>true,'dynamic'=>['active'=>true]]);
        $this->add_control('description', ['label'=>__('Description','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::TEXTAREA, 'dynamic' => [ 'active' => true ],'default'=>__('Describe your amazing feature or service here.','elementor-ultra-pro'),'dynamic'=>['active'=>true]]);
        $this->add_control('link', ['label'=>__('Link (whole box)','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::URL, 'dynamic' => [ 'active' => true ], 'default'=>['url'=>''],'dynamic'=>['active'=>true]]);
        $this->add_control('btn_text', ['label'=>__('Button Text','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 'default'=>'']);
        $this->add_control('btn_link', ['label'=>__('Button Link','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::URL, 'dynamic' => [ 'active' => true ], 'default'=>['url'=>'#']]);
        $this->add_control('hover_animation', ['label'=>__('Hover Animation','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::SELECT,'default'=>'lift','options'=>['none'=>__('None','elementor-ultra-pro'),'lift'=>__('Lift','elementor-ultra-pro'),'glow'=>__('Glow','elementor-ultra-pro'),'border'=>__('Border Accent','elementor-ultra-pro')]]);
        $this->end_controls_section();

        $this->start_controls_section('style', ['label'=>__('Style','elementor-ultra-pro'),'tab'=>\Elementor\Controls_Manager::TAB_STYLE]);
        $this->add_control('icon_style', ['label'=>__('Icon Style','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::SELECT,'default'=>'circle','options'=>['plain'=>__('Plain','elementor-ultra-pro'),'circle'=>__('Circle BG','elementor-ultra-pro'),'square'=>__('Square BG','elementor-ultra-pro'),'outline'=>__('Outline','elementor-ultra-pro')]]);
        $this->add_responsive_control('icon_size', ['label'=>__('Icon Size (px)','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::SLIDER,'range'=>['px'=>['min'=>16,'max'=>80]],'default'=>['size'=>28],'selectors'=>['{{WRAPPER}} .cep-icon-box__icon i'=>'font-size:{{SIZE}}px']]);
        $this->add_control('icon_color', ['label'=>__('Icon Color','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 'default'=>'var(--cep-primary,#6c63ff)','selectors'=>['{{WRAPPER}} .cep-icon-box__icon i'=>'color:{{VALUE}}']]);
        $this->add_control('icon_bg', ['label'=>__('Icon BG Color','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 'default'=>'rgba(108,99,255,0.1)','selectors'=>['{{WRAPPER}} .cep-icon-box__icon'=>'background:{{VALUE}}']]);
        $this->add_control('title_color', ['label'=>__('Title Color','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 'default'=>'var(--cep-heading,#1a1a2e)','selectors'=>['{{WRAPPER}} .cep-icon-box__title'=>'color:{{VALUE}}']]);
        $this->add_control('desc_color', ['label'=>__('Description Color','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 'selectors'=>['{{WRAPPER}} .cep-icon-box__desc'=>'color:{{VALUE}}']]);
        $this->add_control('box_bg', ['label'=>__('Box Background','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 'default'=>'#ffffff','selectors'=>['{{WRAPPER}} .cep-icon-box'=>'background:{{VALUE}}']]);
        $this->add_control('box_align', ['label'=>__('Alignment','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::CHOOSE,'options'=>['left'=>['title'=>'Left','icon'=>'eicon-text-align-left'],'center'=>['title'=>'Center','icon'=>'eicon-text-align-center'],'right'=>['title'=>'Right','icon'=>'eicon-text-align-right']],'default'=>'center','selectors'=>['{{WRAPPER}} .cep-icon-box'=>'text-align:{{VALUE}}']]);
        $this->add_group_control(\Elementor\Group_Control_Box_Shadow::get_type(), ['name'=>'box_shadow','selector'=>'{{WRAPPER}} .cep-icon-box']);
        $this->add_group_control(\Elementor\Group_Control_Border::get_type(), ['name'=>'box_border','selector'=>'{{WRAPPER}} .cep-icon-box']);
        $this->add_responsive_control('box_radius', ['label'=>__('Border Radius','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::DIMENSIONS,'size_units'=>['px','%'],'selectors'=>['{{WRAPPER}} .cep-icon-box'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->end_controls_section();
    }

    protected function render() {
        $s    = $this->get_settings_for_display();
        $icon = $s['icon']['value'] ?? '';
        $pos  = $s['icon_position'] ?? 'top';
        $hanim= $s['hover_animation'] ?? 'lift';
        $istyle = $s['icon_style'] ?? 'circle';
        $link_url = $s['link']['url'] ?? '';
        $box_tag = $link_url ? 'a' : 'div';
        $box_attrs = $link_url ? 'href="'.esc_url($link_url).'"'.(!empty($s['link']['is_external'])?' target="_blank"':'') : '';
        ?>
        <<?php echo $box_tag; ?> class="cep-icon-box cep-icon-box--<?php echo esc_attr($pos.' cep-icon-box--anim-'.$hanim.' cep-icon-box--icon-'.$istyle); ?>" <?php echo $box_attrs; ?>>
            <?php if ($icon) : ?>
            <div class="cep-icon-box__icon">
                <i class="<?php echo esc_attr($icon); ?>" aria-hidden="true"></i>
            </div>
            <?php endif; ?>
            <div class="cep-icon-box__body">
                <?php if (!empty($s['title'])) : ?>
                    <h3 class="cep-icon-box__title"><?php echo esc_html($s['title']); ?></h3>
                <?php endif; ?>
                <?php if (!empty($s['description'])) : ?>
                    <p class="cep-icon-box__desc"><?php echo esc_html($s['description']); ?></p>
                <?php endif; ?>
                <?php if (!empty($s['btn_text'])) : ?>
                    <a href="<?php echo esc_url($s['btn_link']['url']??'#'); ?>" class="cep-icon-box__btn cep-card__btn">
                        <?php echo esc_html($s['btn_text']); ?>
                    </a>
                <?php endif; ?>
            </div>
        </<?php echo $box_tag; ?>>
        <?php
    }
}
