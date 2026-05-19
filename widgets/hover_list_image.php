<?php
if (!defined('ABSPATH')) {
    exit;
}

class CEP_hover_list_image extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'cep_hover_list_image';
    }

    public function get_title()
    {
        return __('Hover List Image', 'elementor-ultra-pro');
    }

    public function get_icon()
    {
        return 'eicon-featured-image';
    }

    public function get_categories()
    {
        return ['elementor-ultra-pro'];
    }

    protected function _register_controls()
    {

        // ── Content Section ─────────────────────────────────────────
        $this->start_controls_section('section_items', [
            'label' => __('List Items', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $repeater = new \Elementor\Repeater();

        $repeater->add_control('title', [
            'label' => __('Title', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => __('List Item Title', 'elementor-ultra-pro'),
        ]);

        $repeater->add_control('description', [
            'label' => __('Description', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => __('Short description for this list item.', 'elementor-ultra-pro'),
        ]);

        $repeater->add_control('icon', [
            'label' => __('Icon', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::ICONS,
            'default' => [
                'value' => 'fas fa-star',
                'library' => 'solid',
            ],
        ]);

        $repeater->add_control('image', [
            'label' => __('Image', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::MEDIA,
            'default' => ['url' => \Elementor\Utils::get_placeholder_image_src()],
        ]);

        $repeater->add_control('link', [
            'label' => __('Link (optional)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::URL,
            'placeholder' => 'https://your-link.com',
        ]);

        $this->add_control('items', [
            'label' => __('Items', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                ['title' => 'Artificial Intelligence (AI)', 'description' => 'Our AI development services implement AI to create smarter apps with personalized recommendations, intelligent chatbots, and real-time decision-making capabilities.'],
                ['title' => 'Generative AI', 'description' => 'Create content at the speed of thought with our generative AI solutions for text, images, and code.'],
                ['title' => 'Machine Learning (ML)', 'description' => 'We empower your app to learn from user behavior and data patterns, helping you deliver predictive experiences, improved analytics, and automation.'],
                ['title' => 'Internet of Things (IoT)', 'description' => 'Connect real-world devices to the cloud for seamless data exchange, smart monitoring, and automation at scale.'],
                ['title' => 'Cloud', 'description' => 'Scalable, secure cloud infrastructure tailored to your business needs — from migration to optimization.'],
                ['title' => 'Blockchain', 'description' => 'Build trustless, decentralized systems that transform operations with transparency and immutability.'],
            ],
            'title_field' => '{{{ title }}}',
        ]);

        $this->end_controls_section();

        // ── Layout Section ──────────────────────────────────────────
        $this->start_controls_section('section_layout', [
            'label' => __('Layout', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('image_position', [
            'label' => __('Image Position', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => ['left' => 'Left', 'right' => 'Right'],
            'default' => 'left',
        ]);

        $this->add_responsive_control('image_width', [
            'label' => __('Image Width (%)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => ['%'],
            'range' => ['%' => ['min' => 20, 'max' => 70]],
            'default' => ['unit' => '%', 'size' => 45],
        ]);

        $this->add_responsive_control('min_height', [
            'label' => __('Min Height (px)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 520,
        ]);

        $this->add_responsive_control('expand_speed', [
            'label' => __('Expand Speed (ms)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => ['ms'],
            'range' => [
                'ms' => ['min' => 100, 'max' => 2000, 'step' => 50],
            ],
            'default' => [
                'unit' => 'ms',
                'size' => 450,
            ],
        ]);

        $this->add_control('expand_easing', [
            'label' => __('Expand Easing', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => [
                'cubic-bezier(0.4, 0, 0.2, 1)' => 'Smooth (Default)',
                'ease' => 'Ease',
                'ease-in' => 'Ease In',
                'ease-out' => 'Ease Out',
                'ease-in-out' => 'Ease In-Out',
                'linear' => 'Linear',
                'cubic-bezier(0.68, -0.55, 0.27, 1.55)' => 'Bounce',
            ],
            'default' => 'cubic-bezier(0.4, 0, 0.2, 1)',
        ]);

        $this->end_controls_section();

        // ── Style Section ───────────────────────────────────────────
        $this->start_controls_section('section_style', [
            'label' => __('Style', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('bg_color', [
            'label' => __('Widget Background', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#0a0a0a',
        ]);

        $this->add_control('item_bg', [
            'label' => __('Item Background', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#141414',
        ]);

        $this->add_control('item_bg_hover', [
            'label' => __('Item Hover Background', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#1e1e1e',
        ]);

        $this->add_control('icon_bg', [
            'label' => __('Icon Background', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#1a56db',
        ]);

        $this->add_control('title_color', [
            'label' => __('Title Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#ffffff',
        ]);

        $this->add_control('desc_color', [
            'label' => __('Description Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#a0a0b0',
        ]);

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $items = !empty($settings['items']) ? $settings['items'] : [];
        $uid = 'cep-hli-' . $this->get_id();

        if (empty($items))
            return;

        $img_pos = $settings['image_position'] ?? 'left';
        $img_width = $settings['image_width']['size'] ?? 45;
        $list_width = 100 - $img_width;
        $min_height = intval($settings['min_height'] ?? 520);

        $bg = esc_attr($settings['bg_color'] ?? '#0a0a0a');
        $item_bg = esc_attr($settings['item_bg'] ?? '#141414');
        $item_hover = esc_attr($settings['item_bg_hover'] ?? '#1e1e1e');
        $icon_bg = esc_attr($settings['icon_bg'] ?? '#1a56db');
        $title_col = esc_attr($settings['title_color'] ?? '#ffffff');
        $desc_col = esc_attr($settings['desc_color'] ?? '#a0a0b0');
        $expand_ms = intval($settings['expand_speed']['size'] ?? 450);
        $expand_s = round($expand_ms / 1000, 2) . 's';
        $expand_easing = $settings['expand_easing'] ?? 'cubic-bezier(0.4, 0, 0.2, 1)';

        // Durations relative to main expand speed for natural feel
        $img_duration = round(($expand_ms + 100) / 1000, 2) . 's';
        $opacity_dur = round(($expand_ms - 50) / 1000, 2) . 's';
        $margin_dur = round(($expand_ms - 100) / 1000, 2) . 's';

        $flex_dir = ($img_pos === 'left') ? 'row' : 'row-reverse';
        $uid_esc = esc_attr($uid);

        // Build CSS fully in PHP to avoid code-formatter breaking inline values
        $css = "
        <style>
            #{$uid_esc} {
                display: flex;
                flex-direction: {$flex_dir};
                gap: 24px;
                min-height: {$min_height}px;
                background: {$bg};
                border-radius: 20px;
                overflow: hidden;
                align-items: stretch;
                box-sizing: border-box;
            }
            #{$uid_esc} .hli-image-panel {
                width: {$img_width}%;
                flex-shrink: 0;
                position: relative;
                border-radius: 16px;
                overflow: hidden;
                background: #111;
            }
            #{$uid_esc} .hli-image-panel .hli-img {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
                border-radius: 16px;
                opacity: 0;
                transition: opacity {$img_duration} cubic-bezier(0.4, 0, 0.2, 1), transform {$img_duration} cubic-bezier(0.4, 0, 0.2, 1);
                transform: scale(1.04);
                will-change: opacity, transform;
            }
            #{$uid_esc} .hli-image-panel .hli-img.active {
                opacity: 1;
                transform: scale(1);
            }
            #{$uid_esc} .hli-list-panel {
                width: {$list_width}%;
                display: flex;
                flex-direction: column;
                gap: 10px;
                padding: 10px 10px 10px 0;
                justify-content: center;
                box-sizing: border-box;
                overflow-y: auto;
            }
            #{$uid_esc} .hli-item {
                background: {$item_bg};
                border-radius: 14px;
                padding: 16px 20px;
                cursor: pointer;
                transition: background 0.3s ease, box-shadow 0.3s ease;
                border: 1px solid rgba(255,255,255,0.05);
                overflow: hidden;
            }
            #{$uid_esc} .hli-item:hover,
            #{$uid_esc} .hli-item.active {
                background: {$item_hover};
                box-shadow: 0 4px 24px rgba(0,0,0,0.35);
                border-color: rgba(255,255,255,0.10);
            }
            #{$uid_esc} .hli-item-header {
                display: flex;
                align-items: center;
                gap: 14px;
            }
            #{$uid_esc} .hli-icon-box {
                width: 42px;
                height: 42px;
                border-radius: 10px;
                background: {$icon_bg};
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                transition: transform 0.3s ease;
            }
            #{$uid_esc} .hli-item:hover .hli-icon-box,
            #{$uid_esc} .hli-item.active .hli-icon-box {
                transform: scale(1.08);
            }
            #{$uid_esc} .hli-icon-box i,
            #{$uid_esc} .hli-icon-box svg {
                color: #fff;
                font-size: 18px;
                width: 20px;
                height: 20px;
            }
            #{$uid_esc} .hli-item-title {
                font-size: 16px;
                font-weight: 600;
                color: {$title_col};
                margin: 0;
                line-height: 1.3;
            }
            #{$uid_esc} .hli-item-desc {
                max-height: 0;
                overflow: hidden;
                transition: max-height {$expand_s} {$expand_easing}, opacity {$opacity_dur} ease, margin-top {$margin_dur} ease;
                opacity: 0;
                margin-top: 0;
            }
            #{$uid_esc} .hli-item:hover .hli-item-desc,
            #{$uid_esc} .hli-item.active .hli-item-desc {
                max-height: 1000px;
                opacity: 1;
                margin-top: 12px;
            }
            #{$uid_esc} .hli-item-desc p {
                margin: 0;
                font-size: 14px;
                color: {$desc_col};
                line-height: 1.65;
            }
            @media (max-width: 768px) {
                #{$uid_esc} { flex-direction: column; }
                #{$uid_esc} .hli-image-panel { width: 100%; min-height: 240px; position: relative; }
                #{$uid_esc} .hli-list-panel  { width: 100%; padding: 0 10px 10px; }
            }
        </style>";

        echo $css;
        ?>

        <div id="<?php echo esc_attr($uid); ?>">

            <!-- Image Panel -->
            <div class="hli-image-panel">
                <?php foreach ($items as $i => $item):
                    $img_url = !empty($item['image']['url']) ? esc_url($item['image']['url']) : \Elementor\Utils::get_placeholder_image_src();
                    $active_class = ($i === 0) ? ' active' : '';
                    ?>
                    <img src="<?php echo $img_url; ?>" alt="<?php echo esc_attr($item['title']); ?>"
                        class="hli-img<?php echo $active_class; ?>" data-index="<?php echo $i; ?>">
                <?php endforeach; ?>
            </div>

            <!-- List Panel -->
            <div class="hli-list-panel">
                <?php foreach ($items as $i => $item):
                    $active_class = ($i === 0) ? ' active' : '';
                    $link_url = !empty($item['link']['url']) ? esc_url($item['link']['url']) : '';
                    $target = !empty($item['link']['is_external']) ? 'target="_blank"' : '';
                    $nofollow = !empty($item['link']['nofollow']) ? 'rel="nofollow"' : '';
                    ?>
                    <div class="hli-item<?php echo $active_class; ?>" data-index="<?php echo $i; ?>">
                        <div class="hli-item-header">
                            <div class="hli-icon-box">
                                <?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true']); ?>
                            </div>
                            <h3 class="hli-item-title">
                                <?php if ($link_url): ?>
                                    <a href="<?php echo $link_url; ?>" <?php echo $target . ' ' . $nofollow; ?>
                                        style="color:inherit;text-decoration:none;">
                                        <?php echo esc_html($item['title']); ?>
                                    </a>
                                <?php else: ?>
                                    <?php echo esc_html($item['title']); ?>
                                <?php endif; ?>
                            </h3>
                        </div>
                        <?php if (!empty($item['description'])): ?>
                            <div class="hli-item-desc">
                                <p><?php echo wp_kses_post($item['description']); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>

        <script>
            (function () {
                function initHLI() {
                    var widget = document.getElementById('<?php echo esc_js($uid); ?>');
                    if (!widget) return;

                    var listItems = widget.querySelectorAll('.hli-item');
                    var images = widget.querySelectorAll('.hli-img');

                    function activate(index) {
                        listItems.forEach(function (el) { el.classList.remove('active'); });
                        images.forEach(function (el) { el.classList.remove('active'); });
                        var targetItem = widget.querySelector('.hli-item[data-index="' + index + '"]');
                        var targetImg = widget.querySelector('.hli-img[data-index="' + index + '"]');
                        if (targetItem) targetItem.classList.add('active');
                        if (targetImg) targetImg.classList.add('active');
                    }

                    // Desktop — hover triggers image change + desc expand
                    listItems.forEach(function (item) {
                        item.addEventListener('mouseenter', function () {
                            activate(parseInt(this.dataset.index));
                        });
                    });

                    // Mobile — tap to activate
                    listItems.forEach(function (item) {
                        item.addEventListener('touchstart', function (e) {
                            var idx = parseInt(this.dataset.index);
                            if (!this.classList.contains('active')) {
                                e.preventDefault();
                                activate(idx);
                            }
                        }, { passive: false });
                    });
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initHLI);
                } else {
                    initHLI();
                }

                if (typeof jQuery !== 'undefined') {
                    jQuery(window).on('elementor/frontend/init', function () {
                        elementorFrontend.hooks.addAction(
                            'frontend/element_ready/cep_hover_list_image.default',
                            function () { initHLI(); }
                        );
                    });
                }
            })();
        </script>
        <?php
    }
}

