<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_share_buttons extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_share_buttons'; }
    public function get_title() { return __( 'Share Buttons', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-share-buttons'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Share Buttons', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control( 'network', [
            'label'   => __( 'Network', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'facebook',
            'options' => [
                'facebook'  => __( 'Facebook', 'elementor-ultra-pro' ),
                'twitter'   => __( 'Twitter', 'elementor-ultra-pro' ),
                'linkedin'  => __( 'LinkedIn', 'elementor-ultra-pro' ),
                'whatsapp'  => __( 'WhatsApp', 'elementor-ultra-pro' ),
                'reddit'    => __( 'Reddit', 'elementor-ultra-pro' ),
                'telegram'  => __( 'Telegram', 'elementor-ultra-pro' ),
                'email'     => __( 'Email', 'elementor-ultra-pro' ),
                'pinterest' => __( 'Pinterest', 'elementor-ultra-pro' ),
            ],
        ] );
        
        $repeater->add_control( 'custom_label', [
            'label'   => __( 'Custom Label', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ],
            'description' => __( 'Leave empty to use network default.', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'share_items', [
            'label'   => __( 'Share Buttons', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::REPEATER,
            'fields'  => $repeater->get_controls(),
            'default' => [
                [ 'network' => 'facebook' ],
                [ 'network' => 'twitter' ],
                [ 'network' => 'linkedin' ],
            ],
            'title_field' => '{{{ network.charAt(0).toUpperCase() + network.slice(1) }}}',
        ] );

        $this->add_control( 'view', [
            'label'   => __( 'View', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'icon-text',
            'options' => [
                'icon-text' => __( 'Icon & Text', 'elementor-ultra-pro' ),
                'icon'      => __( 'Icon', 'elementor-ultra-pro' ),
                'text'      => __( 'Text', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'skin', [
            'label'   => __( 'Skin', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'gradient',
            'options' => [
                'gradient'  => __( 'Gradient', 'elementor-ultra-pro' ),
                'minimal'   => __( 'Minimal', 'elementor-ultra-pro' ),
                'framed'    => __( 'Framed', 'elementor-ultra-pro' ),
                'boxed'     => __( 'Boxed Icon', 'elementor-ultra-pro' ),
                'flat'      => __( 'Flat', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'shape', [
            'label'   => __( 'Shape', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'rounded',
            'options' => [
                'square'  => __( 'Square', 'elementor-ultra-pro' ),
                'rounded' => __( 'Rounded', 'elementor-ultra-pro' ),
                'circle'  => __( 'Circle', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'target_url', [
            'label'   => __( 'Target URL', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'current',
            'options' => [
                'current' => __( 'Current Page', 'elementor-ultra-pro' ),
                'custom'  => __( 'Custom', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'custom_url', [
            'label'     => __( 'Link', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::URL, 'dynamic' => [ 'active' => true ],
            'condition' => [ 'target_url' => 'custom' ],
        ] );

        $this->add_responsive_control( 'align', [
            'label'   => __( 'Alignment', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'left'   => [ 'title' => __('Left','elementor-ultra-pro'), 'icon' => 'eicon-text-align-left' ],
                'center' => [ 'title' => __('Center','elementor-ultra-pro'), 'icon' => 'eicon-text-align-center' ],
                'right'  => [ 'title' => __('Right','elementor-ultra-pro'), 'icon' => 'eicon-text-align-right' ],
            ],
            'default' => 'center',
            'selectors' => [ '{{WRAPPER}} .cep-share-container' => 'justify-content: {{VALUE}};' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_section', [
            'label' => __( 'Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_responsive_control( 'btn_size', [
            'label' => __( 'Button Size', 'elementor-ultra-pro' ),
            'type'  => \Elementor\Controls_Manager::SLIDER,
            'range' => [ 'px' => [ 'min' => 0.5, 'max' => 3, 'step' => 0.1 ] ],
            'default' => [ 'size' => 1 ],
            'selectors' => [ '{{WRAPPER}} .cep-share-btn' => 'font-size: calc({{SIZE}} * 14px); padding: calc({{SIZE}} * 0.8em) calc({{SIZE}} * 1.2em);' ],
        ] );
        
        $this->add_responsive_control( 'btn_gap', [
            'label' => __( 'Gap', 'elementor-ultra-pro' ),
            'type'  => \Elementor\Controls_Manager::SLIDER,
            'range' => [ 'px' => [ 'min' => 0, 'max' => 50 ] ],
            'default' => [ 'size' => 10 ],
            'selectors' => [ '{{WRAPPER}} .cep-share-container' => 'gap: {{SIZE}}px;' ],
        ] );

        $this->end_controls_section();
    }
    
    private function get_network_specs() {
        return [
            'facebook'  => [ 'label' => 'Facebook', 'icon' => 'fab fa-facebook-f', 'color' => '#1877F2', 'url' => 'https://www.facebook.com/sharer/sharer.php?u=%s' ],
            'twitter'   => [ 'label' => 'Twitter',  'icon' => 'fab fa-twitter',    'color' => '#1DA1F2', 'url' => 'https://twitter.com/intent/tweet?text=%2$s&url=%1$s' ],
            'linkedin'  => [ 'label' => 'LinkedIn', 'icon' => 'fab fa-linkedin-in','color' => '#0A66C2', 'url' => 'https://www.linkedin.com/shareArticle?mini=true&url=%1$s&title=%2$s' ],
            'whatsapp'  => [ 'label' => 'WhatsApp', 'icon' => 'fab fa-whatsapp',   'color' => '#25D366', 'url' => 'https://api.whatsapp.com/send?text=%2$s%20%1$s' ],
            'reddit'    => [ 'label' => 'Reddit',   'icon' => 'fab fa-reddit-alien','color' => '#FF4500','url' => 'https://www.reddit.com/submit?url=%1$s&title=%2$s' ],
            'telegram'  => [ 'label' => 'Telegram', 'icon' => 'fab fa-telegram-plane','color' => '#0088CC','url' => 'https://telegram.me/share/url?url=%1$s&text=%2$s' ],
            'pinterest' => [ 'label' => 'Pinterest','icon' => 'fab fa-pinterest-p','color' => '#E60023', 'url' => 'https://pinterest.com/pin/create/button/?url=%1$s&description=%2$s' ],
            'email'     => [ 'label' => 'Email',    'icon' => 'fas fa-envelope',   'color' => '#E84A49', 'url' => 'mailto:?subject=%2$s&body=%1$s' ],
        ];
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $items = $settings['share_items'];
        if ( empty( $items ) ) return;

        $specs = $this->get_network_specs();

        $page_url = ( $settings['target_url'] === 'custom' && !empty($settings['custom_url']['url']) ) ? $settings['custom_url']['url'] : get_permalink();
        $page_title = get_the_title();

        echo '<div class="cep-share-wrapper">';
        echo '<div class="cep-share-container" style="display: flex; flex-wrap: wrap;">';

        $shape_class = 'cep-shape-' . $settings['shape'];
        $view_class  = 'cep-view-' . $settings['view'];
        $skin_class  = 'cep-skin-' . $settings['skin'];

        foreach ( $items as $item ) {
            $net = $item['network'];
            if ( !isset($specs[$net]) ) continue;
            
            $spec = $specs[$net];
            $label = !empty($item['custom_label']) ? $item['custom_label'] : $spec['label'];
            $share_link = sprintf( $spec['url'], urlencode($page_url), urlencode($page_title) );
            
            $bg_color = $spec['color'];
            $text_color = '#ffffff';
            
            $style = '';
            if ( $settings['skin'] === 'gradient' ) {
                $style = "background: {$bg_color}; color: {$text_color}; border: none;";
            } elseif ( $settings['skin'] === 'minimal' ) {
                $style = "background: transparent; color: {$bg_color}; border: none;";
            } elseif ( $settings['skin'] === 'framed' ) {
                $style = "background: transparent; color: {$bg_color}; border: 2px solid {$bg_color};";
            } elseif ( $settings['skin'] === 'boxed' ) {
                $style = "background: #f9f9f9; color: {$bg_color}; border: 1px solid #eee;";
            } elseif ( $settings['skin'] === 'flat' ) {
                $style = "background: {$bg_color}; color: {$text_color}; border: none; box-shadow: none;";
            }

            echo '<a href="' . esc_url($share_link) . '" target="_blank" rel="noopener noreferrer" class="cep-share-btn elementor-repeater-item-' . esc_attr($item['_id']) . ' ' . esc_attr($shape_class) . ' ' . esc_attr($view_class) . ' ' . esc_attr($skin_class) . '" style="display:inline-flex; align-items:center; justify-content:center; gap:8px; text-decoration:none; transition:0.3s all; font-weight:600; font-family:sans-serif; ' . $style . '">';
            
            if ( $settings['view'] !== 'text' ) {
                echo '<i class="' . esc_attr($spec['icon']) . '" style="font-size:1.1em; line-height:1;"></i>';
            }
            if ( $settings['view'] !== 'icon' ) {
                echo '<span class="cep-share-text" style="line-height:1;">' . esc_html($label) . '</span>';
            }
            
            echo '</a>';
        }

        echo '</div>'; // End container
        echo '</div>'; // End wrapper
        
        ?>
        <style>
            .cep-shape-rounded { border-radius: 6px; }
            .cep-shape-circle { border-radius: 50px; }
            .cep-shape-square { border-radius: 0; }
            .cep-view-icon { padding: calc(1 * 0.8em) !important; aspect-ratio: 1; }
            .cep-share-btn:hover { opacity: 0.85; transform: translateY(-2px); box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
            .cep-skin-minimal:hover { background: rgba(0,0,0,0.05) !important; box-shadow: none; }
            .cep-skin-framed:hover { background: currentColor !important; color: #fff !important; }
        </style>
        <?php
    }
}
