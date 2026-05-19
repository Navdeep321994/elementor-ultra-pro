<?php
if (!defined('ABSPATH')) {
    exit;
}

class CEP_hover_expand_slider extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'cep_hover_expand_slider';
    }

    public function get_title()
    {
        return __('Hover Expand Slider', 'elementor-ultra-pro');
    }

    public function get_icon()
    {
        return 'eicon-columns';
    }

    public function get_categories()
    {
        return ['elementor-ultra-pro'];
    }

    protected function _register_controls()
    {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Slides', 'elementor-ultra-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'title',
            [
                'label' => __('Title', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('Slide Title', 'elementor-ultra-pro'),
            ]
        );

        $repeater->add_control(
            'description',
            [
                'label' => __('Description', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __('Slide description goes here.', 'elementor-ultra-pro'),
            ]
        );

        $repeater->add_control(
            'image',
            [
                'label' => __('Background Image', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $repeater->add_control(
            'link',
            [
                'label' => __('Link', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => __('https://your-link.com', 'elementor-ultra-pro'),
            ]
        );

        $this->add_control(
            'slides',
            [
                'label' => __('Slides', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    ['title' => 'Artificial intelligence', 'description' => 'Modern AI solutions tailored to your needs.'],
                    ['title' => 'Generative AI', 'description' => 'Create content at the speed of thought.'],
                    ['title' => 'AR/VR', 'description' => 'Immersive experiences for next-gen businesses.'],
                    ['title' => 'Blockchain', 'description' => 'Secure and decentralized infrastructure.'],
                    ['title' => 'Metaverse', 'description' => 'Connecting communities in virtual spaces.'],
                    ['title' => 'Data Analytics', 'description' => 'Powerful insights driven by core metrics.'],
                ],
                'title_field' => '{{{ title }}}',
            ]
        );

        $this->add_responsive_control(
            'height',
            [
                'label' => __('Container Height (px)', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 600,
            ]
        );

        $this->add_responsive_control(
            'active_flex',
            [
                'label' => __('Expanded Width Ratio', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 4,
                'description' => __('Higher number makes the expanded slide much wider than the others.', 'elementor-ultra-pro')
            ]
        );

        $this->add_responsive_control(
            'expand_speed',
            [
                'label' => __('Expand Speed (ms)', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['ms'],
                'range' => [
                    'ms' => ['min' => 100, 'max' => 2000, 'step' => 50],
                ],
                'default' => [
                    'unit' => 'ms',
                    'size' => 600,
                ],
            ]
        );

        $this->add_control(
            'expand_easing',
            [
                'label' => __('Expand Easing', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'cubic-bezier(0.25, 1, 0.5, 1)' => 'Smooth (Default)',
                    'ease' => 'Ease',
                    'ease-in' => 'Ease In',
                    'ease-out' => 'Ease Out',
                    'ease-in-out' => 'Ease In-Out',
                    'linear' => 'Linear',
                    'cubic-bezier(0.68, -0.55, 0.27, 1.55)' => 'Bounce',
                ],
                'default' => 'cubic-bezier(0.25, 1, 0.5, 1)',
            ]
        );

        $this->add_control(
            'expand_action',
            [
                'label' => __('Expand On', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'hover',
                'options' => [
                    'hover' => __('Hover', 'elementor-ultra-pro'),
                    'click' => __('Click', 'elementor-ultra-pro'),
                    'none' => __('None', 'elementor-ultra-pro'),
                ],
                'description' => __('Choose whether slides expand automatically on hover, only when clicked, or not at all.', 'elementor-ultra-pro'),
            ]
        );

    }

    public function get_style_depends()
    {
        return ['cep-widgets'];
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $slides = empty($settings['slides']) ? [] : $settings['slides'];
        $uid = 'cep-h-ext-' . $this->get_id();
        $height = isset($settings['height']) ? intval($settings['height']) : 600;
        $flex = isset($settings['active_flex']) ? intval($settings['active_flex']) : 4;
        $speed_ms = intval($settings['expand_speed']['size'] ?? 600);
        $speed_s = round($speed_ms / 1000, 2) . 's';
        $easing = $settings['expand_easing'] ?? 'cubic-bezier(0.25, 1, 0.5, 1)';
        $expand_action = $settings['expand_action'] ?? 'hover';

        if (empty($slides)) {
            return;
        }
        ?>
        <div class="cep-hover-slider-container action-<?php echo esc_attr($expand_action); ?>"
            id="<?php echo esc_attr($uid); ?>" style="height: <?php echo esc_attr($height); ?>px;">
            <?php foreach ($slides as $index => $item):
                $bg_image = !empty($item['image']['url']) ? esc_url($item['image']['url']) : '';
                $style = $bg_image ? "background-image: url('{$bg_image}');" : "background-color: #0b1a2a;";

                $link_url = !empty($item['link']['url']) ? esc_url($item['link']['url']) : '#';
                $target = !empty($item['link']['is_external']) ? ' target="_blank"' : '';
                $nofollow = !empty($item['link']['nofollow']) ? ' rel="nofollow"' : '';

                // Initially make the first one active if you want, or just wait for hover. 
                // Using 2nd to last as active matches the screenshot logic, but let's default to standard hover logic.
                ?>
                <a href="<?php echo $link_url; ?>" <?php echo $target . $nofollow; ?> class="cep-hover-slide"
                    style="<?php echo $style; ?>">
                    <div class="cep-hover-slide-overlay"></div>

                    <div class="cep-hover-slide-content">
                        <div class="cep-hover-slide-top">
                            <h3 class="cep-hover-slide-title"><?php echo esc_html($item['title']); ?></h3>
                            <div class="cep-hover-slide-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M5 19L19 5M19 5V15M19 5H9" stroke="white" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>
                        </div>

                        <?php if (!empty($item['description'])): ?>
                            <div class="cep-hover-slide-desc">
                                <p><?php echo wp_kses_post($item['description']); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

        <style>
            #<?php echo esc_attr($uid); ?> {
                height:
                    <?php echo esc_attr($height); ?>
                    px;
                --cep-flex:
                    <?php echo esc_attr($flex); ?>
                ;
                --cep-speed:
                    <?php echo $speed_s; ?>
                ;
                --cep-easing:
                    <?php echo $easing; ?>
                ;
            }

            <?php if ($expand_action === 'click' || $expand_action === 'none'): ?>
                #<?php echo esc_attr($uid); ?> .cep-hover-slide:not(.active):hover {
                    flex: 1 !important;
                }

                #<?php echo esc_attr($uid); ?> .cep-hover-slide:not(.active):hover .cep-hover-slide-desc {
                    height: 0 !important;
                    opacity: 0 !important;
                    padding-bottom: 0 !important;
                }

                #<?php echo esc_attr($uid); ?> .cep-hover-slide:not(.active):hover .cep-hover-slide-desc p {
                    transform: translateY(20px) !important;
                }

                #<?php echo esc_attr($uid); ?> .cep-hover-slide:not(.active):hover .cep-hover-slide-icon {
                    opacity: 0 !important;
                    transform: scale(0.8) rotate(-45deg) !important;
                    border-color: rgba(255, 255, 255, 0.4) !important;
                }

                @media (max-width: 768px) {
                    #<?php echo esc_attr($uid); ?> .cep-hover-slide:not(.active):hover {
                        min-height: 100px !important;
                    }
                }

            <?php endif; ?>
        </style>

        <script>
            function init_hover_slider_<?php echo esc_js(str_replace('-', '_', $uid)); ?>() {
                var container = document.getElementById('<?php echo esc_js($uid); ?>');
                if (!container) return;

                var slides = container.querySelectorAll('.cep-hover-slide');
                var action = '<?php echo esc_js($expand_action); ?>';

                // Prevent multiple bindings if called multiple times in editor
                if (container.dataset.initialized === 'true') return;
                container.dataset.initialized = 'true';

                if (action === 'none') return;

                slides.forEach(function (slide) {
                    if (action === 'click') {
                        slide.addEventListener('click', function (e) {
                            if (!this.classList.contains('active')) {
                                e.preventDefault();
                                slides.forEach(function (s) { s.classList.remove('active'); });
                                this.classList.add('active');
                            }
                        });
                    } else {
                        // Remove persistent active states. Rely natively on CSS :hover for desktop.
                        // Add minimal touch support for mobile devices.
                        slide.addEventListener('touchstart', function (e) {
                            if (!this.classList.contains('active')) {
                                e.preventDefault(); // allow first tap to expand
                                slides.forEach(function (s) { s.classList.remove('active'); });
                                this.classList.add('active');
                            }
                        }, { passive: false });
                    }
                });

                // Reset active states if outside click/tap
                var eventTrigger = (action === 'click') ? 'click' : 'touchstart';
                document.addEventListener(eventTrigger, function (e) {
                    if (!container.contains(e.target)) {
                        slides.forEach(function (s) { s.classList.remove('active'); });
                    }
                }, { passive: true });
            }

            // In Elementor editor mode, fire immediately, otherwise wait for DOMContentLoaded
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', init_hover_slider_<?php echo esc_js(str_replace('-', '_', $uid)); ?>);
            } else {
                init_hover_slider_<?php echo esc_js(str_replace('-', '_', $uid)); ?>();
            }
        </script>
        <?php
    }
}
