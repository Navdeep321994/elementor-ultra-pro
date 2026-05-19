<?php
if (!defined('ABSPATH'))
    exit;

class CEP_off_canvas extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'cep_off_canvas';
    }
    public function get_title()
    {
        return __('Off Canvas', 'elementor-ultra-pro');
    }
    public function get_icon()
    {
        return 'eicon-off-canvas';
    }
    public function get_categories()
    {
        return ['elementor-ultra-pro'];
    }

    private function get_available_menus()
    {
        $menus = wp_get_nav_menus();
        $options = ['0' => __('Select Menu', 'elementor-ultra-pro')];
        foreach ($menus as $menu) {
            $options[$menu->slug] = $menu->name;
        }
        return $options;
    }

    protected function register_controls()
    {
        $this->start_controls_section('content_section', [
            'label' => __('Off Canvas', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('button_text', [
            'label' => __('Button Title', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => __('Toggle Canvas', 'elementor-ultra-pro'),
        ]);

        $this->add_control('canvas_title', [
            'label' => __('Overlay Heading', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => __('Navigation', 'elementor-ultra-pro'),
        ]);

        $this->add_control('show_menu', [
            'label' => __('Show Nav Menu', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ]);

        $this->add_control('menu', [
            'label' => __('Select Menu', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => $this->get_available_menus(),
            'default' => '0',
            'condition' => ['show_menu' => 'yes'],
        ]);

        $this->add_control('canvas_content', [
            'label' => __('Canvas Sidebar Text', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => __('This is your native Off-Canvas widget content.', 'elementor-ultra-pro'),
        ]);

        $this->add_control('side', [
            'label' => __('Side', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'right',
            'options' => [
                'left' => __('Left', 'elementor-ultra-pro'),
                'right' => __('Right', 'elementor-ultra-pro'),
            ],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('style_section', [
            'label' => __('Style', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('btn_bg', [
            'label' => __('Button Background', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#6c63ff',
            'selectors' => ['{{WRAPPER}} .cep-oc-trigger' => 'background-color: {{VALUE}};'],
        ]);

        $this->add_control('overlay_bg', [
            'label' => __('Overlay Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => 'rgba(0,0,0,0.5)',
        ]);

        $this->add_control('menu_color', [
            'label' => __('Menu Links Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#333333',
            'selectors' => ['{{WRAPPER}} .cep-oc-menu a' => 'color: {{VALUE}};'],
            'condition' => ['show_menu' => 'yes'],
        ]);

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $uid = 'cep-oc-' . $this->get_id();

        echo '<div class="cep-oc-wrapper">';

        echo '<button class="cep-oc-trigger" id="' . $uid . '-btn" style="padding:15px 30px; background:#6c63ff; color:#fff; border:none; border-radius:4px; font-weight:700; cursor:pointer; transition:0.3s all;">' . esc_html($settings['button_text']) . '</button>';

        echo '<div class="cep-oc-overlay" id="' . $uid . '-overlay" style="position:fixed; top:0; left:0; width:100%; height:100%; background:' . esc_attr($settings['overlay_bg']) . '; z-index:9998; opacity:0; visibility:hidden; transition:0.4s all;"></div>';

        $side_css = $settings['side'] === 'right' ? 'right:-400px;' : 'left:-400px;';
        echo '<div class="cep-oc-sidebar" id="' . $uid . '-sidebar" style="position:fixed; top:0; width:350px; height:100%; background:#fff; z-index:9999; ' . $side_css . ' transition:0.4s all; padding:40px; box-shadow:0 0 50px rgba(0,0,0,0.1); overflow-y:auto;">';

        echo '<button class="cep-oc-close" id="' . $uid . '-close" style="position:absolute; top:20px; right:20px; background:none; border:none; font-size:30px; cursor:pointer; color:#aaa;">&times;</button>';

        echo '<div class="cep-oc-content">';
        echo '<h3 style="margin-top:0; font-size:24px; margin-bottom: 25px;">' . esc_html($settings['canvas_title']) . '</h3>';

        if ($settings['show_menu'] === 'yes' && !empty($settings['menu']) && $settings['menu'] !== '0') {
            echo '<div class="cep-oc-menu" style="margin-bottom:30px;">';
            wp_nav_menu([
                'menu' => $settings['menu'],
                'container' => false,
                'menu_class' => 'cep-oc-ul',
                'fallback_cb' => false,
            ]);
            echo '</div>';
        }

        echo '<div style="color:#555; line-height:1.6;">' . wp_kses_post($settings['canvas_content']) . '</div>';
        echo '</div>'; // End content

        echo '</div>'; // End sidebar

        echo '</div>'; // End wrapper

        ?>
        <style>
            .cep-oc-ul {
                list-style: none;
                padding: 0;
                margin: 0;
            }

            .cep-oc-ul li {
                margin-bottom: 12px;
                border-bottom: 1px solid #f9f9f9;
                padding-bottom: 8px;
            }

            .cep-oc-ul li a {
                text-decoration: none;
                font-weight: 500;
                font-size: 16px;
                transition: 0.2s;
                display: block;
            }

            .cep-oc-ul li a:hover {
                color: #6c63ff !important;
                padding-left: 5px;
            }

            .cep-oc-ul .sub-menu {
                padding-left: 15px;
                margin-top: 10px;
                border-left: 2px solid #eee;
            }
        </style>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var btn = document.getElementById('<?php echo esc_js($uid); ?>-btn');
                var overlay = document.getElementById('<?php echo esc_js($uid); ?>-overlay');
                var side = document.getElementById('<?php echo esc_js($uid); ?>-sidebar');
                var close = document.getElementById('<?php echo esc_js($uid); ?>-close');
                var sideType = '<?php echo esc_js($settings['side']); ?>';

                if (!btn || !overlay || !side) return;

                btn.onclick = function () {
                    overlay.style.opacity = '1';
                    overlay.style.visibility = 'visible';
                    side.style[sideType] = '0';
                };

                var closeFn = function () {
                    overlay.style.opacity = '0';
                    overlay.style.visibility = 'hidden';
                    side.style[sideType] = '-400px';
                };

                overlay.onclick = closeFn;
                close.onclick = closeFn;
            });
        </script>
        <?php
    }
}
