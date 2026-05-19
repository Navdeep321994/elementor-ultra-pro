<?php
if (!defined('ABSPATH')) {
    exit;
}

class CEP_scroll_list_animation extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'cep_scroll_list_animation';
    }

    public function get_title()
    {
        return __('Scroll List Animation', 'elementor-ultra-pro');
    }

    public function get_icon()
    {
        return 'eicon-text-area';
    }

    public function get_categories()
    {
        return ['elementor-ultra-pro'];
    }

    protected function _register_controls()
    {

        $this->start_controls_section('section_list', [
            'label' => __('List Content', 'elementor-ultra-pro'),
        ]);

        $repeater = new \Elementor\Repeater();
        $repeater->add_control('title', [
            'label' => __('Title', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => __('List Item Title', 'elementor-ultra-pro'),
            'label_block' => true,
        ]);
        $repeater->add_control('description', [
            'label' => __('Description', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => __('List item description goes here.', 'elementor-ultra-pro'),
        ]);

        $this->add_control('list_items', [
            'label' => __('Items', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                ['title' => 'Innovative Design', 'description' => 'We create beautiful interfaces that stand out.'],
                ['title' => 'Smooth Animations', 'description' => 'Interact with elements seamlessly with proper hardware acceleration.'],
                ['title' => 'Continuous Loop', 'description' => 'Never ending content cycle tied fluidly to your scroll.'],
                ['title' => 'High Performance', 'description' => 'Optimized for speed and efficiency using vanilla JS API.'],
                ['title' => 'Modern UI Patterns', 'description' => 'Following the latest design trends in web development.'],
            ],
            'title_field' => '{{{ title }}}',
        ]);

        $this->add_control('autoplay', [
            'label' => __('Autoplay', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ]);

        $this->add_responsive_control('speed', [
            'label' => __('Autoplay Speed (ms)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 3000,
            'condition' => ['autoplay' => 'yes'],
        ]);

        $this->add_responsive_control('anim_speed', [
            'label' => __('Animation Speed (ms)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 600,
            'description' => __('Lower is faster. Controls the slide-in/out transition speed.', 'elementor-ultra-pro'),
        ]);

        $this->end_controls_section();

        // Style Section
        $this->start_controls_section('section_style', [
            'label' => __('Style', 'elementor-ultra-pro'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('bg_color', [
            'label' => __('Item Background Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#f9f9f9',
            'selectors' => ['{{WRAPPER}} .cep-slist-item-inner' => 'background-color: {{VALUE}};'],
        ]);

        $this->add_group_control(\Elementor\Group_Control_Border::get_type(), [
            'name' => 'item_border',
            'selector' => '{{WRAPPER}} .cep-slist-item-inner',
        ]);

        $this->add_responsive_control('item_radius', [
            'label' => __('Border Radius (px)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'selectors' => ['{{WRAPPER}} .cep-slist-item-inner' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;'],
        ]);

        $this->add_responsive_control('item_padding', [
            'label' => __('Padding', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'selectors' => ['{{WRAPPER}} .cep-slist-item-inner' => 'padding: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;'],
            'default' => ['top' => '20', 'right' => '20', 'bottom' => '20', 'left' => '20', 'unit' => 'px', 'isLinked' => true],
        ]);

        $this->add_responsive_control('spacing', [
            'label' => __('Spacing Between Items', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'selectors' => ['{{WRAPPER}} .cep-slist-item' => 'margin-bottom: {{SIZE}}{{UNIT}};'],
            'default' => ['size' => 15],
        ]);

        // Title Style
        $this->add_control('title_heading', [
            'label' => __('Title', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::HEADING,
            'separator' => 'before',
        ]);
        $this->add_control('title_color', [
            'label' => __('Title Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#333333',
            'selectors' => ['{{WRAPPER}} .cep-slist-title' => 'color: {{VALUE}};'],
        ]);
        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
            'name' => 'title_typography',
            'selector' => '{{WRAPPER}} .cep-slist-title',
        ]);

        // Desc Style
        $this->add_control('desc_heading', [
            'label' => __('Description', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::HEADING,
            'separator' => 'before',
        ]);
        $this->add_control('desc_color', [
            'label' => __('Description Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#666666',
            'selectors' => ['{{WRAPPER}} .cep-slist-desc' => 'color: {{VALUE}};'],
        ]);
        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
            'name' => 'desc_typography',
            'selector' => '{{WRAPPER}} .cep-slist-desc',
        ]);

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $items = $settings['list_items'];
        if (empty($items))
            return;

        $uid = 'cep-slist-' . $this->get_id();
        $autoplay = $settings['autoplay'] === 'yes' ? 'yes' : 'no';
        $speed = $settings['speed'] ?? 3000;
        $anim_speed = $settings['anim_speed'] ?? 600;
        ?>
        <div id="<?php echo esc_attr($uid); ?>" class="cep-scroll-list-widget"
            data-autoplay="<?php echo esc_attr($autoplay); ?>" data-speed="<?php echo esc_attr($speed); ?>"
            data-anim-speed="<?php echo esc_attr($anim_speed); ?>">

            <style>
                #<?php echo $uid; ?> .cep-slist {
                    list-style: none;
                    margin: 0;
                    padding: 0;
                    overflow: hidden;
                    display: flex;
                    flex-direction: column;
                }

                #<?php echo $uid; ?> .cep-slist-item {
                    overflow: hidden;
                    box-sizing: border-box;
                    will-change: transform, opacity, height, margin;
                }

                #<?php echo $uid; ?> .cep-slist-item-inner {
                    display: block;
                    box-sizing: border-box;
                }

                #<?php echo $uid; ?> .cep-slist-title {
                    margin: 0 0 5px 0;
                }

                #<?php echo $uid; ?> .cep-slist-desc {
                    margin: 0;
                }
            </style>

            <ul class="cep-slist">
                <?php foreach ($items as $item): ?>
                    <li class="cep-slist-item" role="article">
                        <div class="cep-slist-item-inner">
                            <h4 class="cep-slist-title"><?php echo esc_html($item['title']); ?></h4>
                            <p class="cep-slist-desc"><?php echo wp_kses_post($item['description']); ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <script>
            (function () {
                var initWidget = function () {
                    if (typeof window.CepScrollList === 'undefined') {
                        window.CepScrollList = class ScrollListAnim {
                            constructor(el) {
                                this.el = el;
                                this.list = el.querySelector('.cep-slist');
                                if (!this.list) return;
                                this.isAnimating = false;
                                this.autoplay = el.dataset.autoplay === 'yes';
                                this.speed = parseInt(el.dataset.speed) || 3000;
                                this.animSpeed = parseInt(el.dataset.animSpeed) || 600;
                                this.timer = null;

                                this.bindEvents = this.bindEvents.bind(this);
                                this.onWheel = this.onWheel.bind(this);
                                this.next = this.next.bind(this);
                                this.prev = this.prev.bind(this);
                                this.init();
                            }

                            init() {
                                this.bindEvents();
                                if (this.autoplay) {
                                    this.play();
                                    this.list.addEventListener('mouseenter', () => this.pause());
                                    this.list.addEventListener('mouseleave', () => this.play());
                                }
                            }

                            bindEvents() {
                                this.wheelTimeout = false;
                                if ('IntersectionObserver' in window) {
                                    const observer = new IntersectionObserver((entries) => {
                                        entries.forEach(entry => {
                                            if (entry.isIntersecting) {
                                                window.addEventListener('wheel', this.onWheel, { passive: true });
                                            } else {
                                                window.removeEventListener('wheel', this.onWheel);
                                            }
                                        });
                                    }, { threshold: 0.1 });
                                    observer.observe(this.el);
                                } else {
                                    window.addEventListener('wheel', this.onWheel, { passive: true });
                                }
                            }

                            onWheel(e) {
                                if (this.isAnimating || this.wheelTimeout) return;

                                this.wheelTimeout = true;
                                setTimeout(() => { this.wheelTimeout = false; }, this.animSpeed + 150);

                                if (this.autoplay) {
                                    this.pause();
                                    clearTimeout(this.resumeTimer);
                                    this.resumeTimer = setTimeout(() => this.play(), 4000);
                                }

                                if (e.deltaY < 0) {
                                    this.prev(); // UP -> prev
                                } else if (e.deltaY > 0) {
                                    this.next(); // DOWN -> next
                                }
                            }

                            next() {
                                if (this.isAnimating || this.list.children.length < 2) return;
                                this.isAnimating = true;

                                const first = this.list.firstElementChild;
                                const clone = first.cloneNode(true);
                                this.list.appendChild(clone);

                                const style = window.getComputedStyle(first);
                                const h = first.offsetHeight;
                                const marginB = parseFloat(style.marginBottom) || 0;

                                // Fix inner height so text doesn't wrap/reflow during squash
                                first.firstElementChild.style.height = h + 'px';
                                clone.firstElementChild.style.height = h + 'px';

                                const animConfig = { duration: this.animSpeed, easing: 'cubic-bezier(0.4, 0.0, 0.2, 1)' };

                                const outAnim = first.animate([
                                    { transform: 'translateX(0)', opacity: 1, height: h + 'px', marginBottom: marginB + 'px' },
                                    { transform: 'translateX(-100%)', opacity: 0, height: '0px', marginBottom: '0px' }
                                ], animConfig);

                                const inAnim = clone.animate([
                                    { transform: 'translateX(-100%)', opacity: 0, height: '0px', marginBottom: '0px' },
                                    { transform: 'translateX(0)', opacity: 1, height: h + 'px', marginBottom: marginB + 'px' }
                                ], animConfig);

                                let completeCount = 0;
                                const onFinish = () => {
                                    completeCount++;
                                    if (completeCount === 2) {
                                        first.remove();
                                        clone.firstElementChild.style.height = '';
                                        this.isAnimating = false;
                                    }
                                };
                                outAnim.onfinish = onFinish;
                                inAnim.onfinish = onFinish;
                            }

                            prev() {
                                if (this.isAnimating || this.list.children.length < 2) return;
                                this.isAnimating = true;

                                const last = this.list.lastElementChild;
                                const clone = last.cloneNode(true);
                                this.list.insertBefore(clone, this.list.firstElementChild);

                                const style = window.getComputedStyle(last);
                                const h = last.offsetHeight;
                                const marginB = parseFloat(style.marginBottom) || 0;

                                last.firstElementChild.style.height = h + 'px';
                                clone.firstElementChild.style.height = h + 'px';

                                const animConfig = { duration: this.animSpeed, easing: 'cubic-bezier(0.4, 0.0, 0.2, 1)' };

                                // Bottom item disappears left-to-right
                                const outAnim = last.animate([
                                    { transform: 'translateX(0)', opacity: 1, height: h + 'px', marginBottom: marginB + 'px' },
                                    { transform: 'translateX(100%)', opacity: 0, height: '0px', marginBottom: '0px' }
                                ], animConfig);

                                // Top item enters right-to-left
                                const inAnim = clone.animate([
                                    { transform: 'translateX(100%)', opacity: 0, height: '0px', marginBottom: '0px' },
                                    { transform: 'translateX(0)', opacity: 1, height: h + 'px', marginBottom: marginB + 'px' }
                                ], animConfig);

                                let completeCount = 0;
                                const onFinish = () => {
                                    completeCount++;
                                    if (completeCount === 2) {
                                        last.remove();
                                        clone.firstElementChild.style.height = '';
                                        this.isAnimating = false;
                                    }
                                };
                                outAnim.onfinish = onFinish;
                                inAnim.onfinish = onFinish;
                            }

                            play() {
                                if (this.timer) clearInterval(this.timer);
                                this.timer = setInterval(() => this.next(), this.speed);
                            }

                            pause() {
                                clearInterval(this.timer);
                            }
                        };
                    }

                    var widget = document.getElementById('<?php echo esc_js($uid); ?>');
                    if (widget && !widget.dataset.initialized) {
                        new window.CepScrollList(widget);
                        widget.dataset.initialized = 'true';
                    }
                };

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initWidget);
                } else {
                    initWidget();
                }

                // Elementor editor support
                if (typeof jQuery !== 'undefined') {
                    jQuery(window).on('elementor/frontend/init', function () {
                        elementorFrontend.hooks.addAction(
                            'frontend/element_ready/cep_scroll_list_animation.default',
                            function () { initWidget(); }
                        );
                    });
                }
            })();
        </script>
        <?php
    }
}
