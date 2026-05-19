<?php
if (!defined('ABSPATH')) {
    exit;
}

class CEP_hyper_scroll_cards extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'cep_hyper_scroll_cards';
    }

    public function get_title()
    {
        return __('Hyper Scroll Scene', 'elementor-ultra-pro');
    }

    public function get_icon()
    {
        return 'eicon-time-line';
    }

    public function get_categories()
    {
        return ['elementor-ultra-pro'];
    }

    protected function _register_controls()
    {
        // ----------------------------------------------------------------------
        // CONTENT TAB
        // ----------------------------------------------------------------------
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Scene Content', 'elementor-ultra-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $words_repeater = new \Elementor\Repeater();
        $words_repeater->add_control(
            'word',
            [
                'label' => __('Text / Word', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'SYSTEM',
            ]
        );

        $this->add_control(
            'words_list',
            [
                'label' => __('Text Vocabulary', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $words_repeater->get_controls(),
                'default' => [
                    ['word' => 'IMPACT'],
                    ['word' => 'VELOCITY'],
                    ['word' => 'BRUTAL'],
                    ['word' => 'SYSTEM'],
                    ['word' => 'FUTURE'],
                    ['word' => 'DESIGN'],
                    ['word' => 'PIXEL'],
                    ['word' => 'HYPER'],
                    ['word' => 'NEON'],
                    ['word' => 'VOID'],
                ],
                'title_field' => '{{{ word }}}',
                'description' => __('These words are randomly pulled for the 3D cards and giant text floaters.', 'elementor-ultra-pro'),
            ]
        );

        $this->add_responsive_control(
            'item_count',
            [
                'label' => __('Total Items in Loop', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 20,
            ]
        );

        $this->add_responsive_control(
            'star_count',
            [
                'label' => __('Total Stars (Particles)', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 150,
            ]
        );

        $this->add_responsive_control(
            'scroll_height',
            [
                'label' => __('Section Scroll Height (vh)', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 300,
                'description' => __('Determines how long you can scroll before the section ends. 100vh = 1 screen height.', 'elementor-ultra-pro'),
            ]
        );

        $this->end_controls_section();

        // ----------------------------------------------------------------------
        // STYLE TAB
        // ----------------------------------------------------------------------
        $this->start_controls_section(
            'style_section',
            [
                'label' => __('Style & Colors', 'elementor-ultra-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'bg_color',
            [
                'label' => __('Background Color', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#030303',
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label' => __('Text Base Color', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#e0e0e0',
            ]
        );

        $this->add_control(
            'accent_1',
            [
                'label' => __('Accent Color 1 (Red)', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ff003c',
            ]
        );

        $this->add_control(
            'accent_2',
            [
                'label' => __('Accent Color 2 (Cyan)', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#00f3ff',
            ]
        );

        $this->add_control(
            'card_bg',
            [
                'label' => __('Card Background', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => 'rgba(10, 10, 10, 0.4)',
            ]
        );

        $this->add_responsive_control(
            'cam_speed',
            [
                'label' => __('Camera Advance Speed', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => ['min' => 0.1, 'max' => 10, 'step' => 0.1],
                ],
                'default' => ['size' => 2.5],
            ]
        );

        $this->add_responsive_control(
            'z_gap',
            [
                'label' => __('Z-Axis Gap Between Items', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => ['min' => 100, 'max' => 2000, 'step' => 50],
                ],
                'default' => ['size' => 800],
            ]
        );

        $this->add_control(
            'overlays_heading',
            [
                'label' => __('Overlays', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'enable_hud',
            [
                'label' => __('Show Cyber HUD', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'enable_scanlines',
            [
                'label' => __('Show Scanlines', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'enable_noise',
            [
                'label' => __('Show Noise Grain', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $uid = 'cep-hyper-' . $this->get_id();

        $words = !empty($settings['words_list']) ? array_column($settings['words_list'], 'word') : ['IMPACT', 'VOID'];

        $item_count = absint($settings['item_count']);
        $star_count = absint($settings['star_count']);
        $scroll_height = absint($settings['scroll_height'] ?? 300);
        $cam_speed = floatval($settings['cam_speed']['size'] ?? 2.5);
        $z_gap = intval($settings['z_gap']['size'] ?? 800);

        $bg_color = $settings['bg_color'];
        $text_color = $settings['text_color'];
        $accent_1 = $settings['accent_1'];
        $accent_2 = $settings['accent_2'];
        $card_bg = $settings['card_bg'];

        $show_hud = $settings['enable_hud'] === 'yes';
        $show_scanlines = $settings['enable_scanlines'] === 'yes';
        $show_noise = $settings['enable_noise'] === 'yes';

        // Escaping output payload
        $config_payload = json_encode([
            'words' => $words,
            'itemCount' => $item_count,
            'starCount' => $star_count,
            'camSpeed' => $cam_speed,
            'zGap' => $z_gap,
            'accent1' => $accent_1,
            'accent2' => $accent_2,
        ]);
        ?>

        <div id="<?php echo esc_attr($uid); ?>" class="cep-hyper-wrapper">
            <div class="cep-hyper-viewport">

                <!-- OVERLAYS -->
                <?php if ($show_scanlines): ?>
                    <div class="scanlines"></div><?php endif; ?>
                <div class="vignette"></div>
                <?php if ($show_noise): ?>
                    <div class="noise"></div><?php endif; ?>

                <!-- HUD -->
                <?php if ($show_hud): ?>
                    <div class="hud">
                        <div class="hud-top">
                            <span>SYS.READY</span>
                            <div class="hud-line"></div>
                            <span>FPS: <strong class="fps-val">60</strong></span>
                        </div>
                        <div class="center-nav"
                            style="align-self: flex-start; margin-top: auto; margin-bottom: auto; writing-mode: vertical-rl; transform: rotate(180deg);">
                            SCROLL VELOCITY // <strong class="vel-val">0.00</strong>
                        </div>
                        <div class="hud-bottom">
                            <span>COORD: <strong class="coord-val">000.000</strong></span>
                            <div class="hud-line"></div>
                            <span>VER 2.0.4 [BETA]</span>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- 3D WORLD -->
                <div class="world"></div>
            </div>
        </div>

        <style>
            @import url("https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;800&family=Syncopate:wght@400;700&display=swap");

            #<?php echo $uid; ?> {
                --bg:
                    <?php echo esc_attr($bg_color); ?>
                ;
                --card-bg:
                    <?php echo esc_attr($card_bg); ?>
                ;
                --text:
                    <?php echo esc_attr($text_color); ?>
                ;
                --accent:
                    <?php echo esc_attr($accent_1); ?>
                ;
                --accent-2:
                    <?php echo esc_attr($accent_2); ?>
                ;
                --border: rgba(255, 255, 255, 0.1);
                --font-display: 'Syncopate', sans-serif;
                --font-code: 'JetBrains Mono', monospace;

                position: relative;
                width: 100%;
                height:
                    <?php echo esc_attr($scroll_height); ?>
                    vh;
                /* Section scroll length */
                background: var(--bg);
                color: var(--text);
                font-family: var(--font-display);
            }

            #<?php echo $uid; ?> .cep-hyper-viewport {
                position: sticky;
                top: 0;
                width: 100%;
                height: 100vh;
                perspective: 1000px;
                overflow: hidden;
                z-index: 1;
                cursor: crosshair;
            }

            /* --- POST PROCESSING & OVERLAYS --- */
            #<?php echo $uid; ?> .scanlines {
                position: absolute;
                inset: 0;
                background: linear-gradient(to bottom,
                        rgba(255, 255, 255, 0),
                        rgba(255, 255, 255, 0) 50%,
                        rgba(0, 0, 0, 0.2) 50%,
                        rgba(0, 0, 0, 0.2));
                background-size: 100% 4px;
                pointer-events: none;
                z-index: 10;
            }

            #<?php echo $uid; ?> .vignette {
                position: absolute;
                inset: 0;
                background: radial-gradient(circle, transparent 40%, var(--bg) 120%);
                z-index: 11;
                pointer-events: none;
                mix-blend-mode: multiply;
            }

            #<?php echo $uid; ?> .noise {
                position: absolute;
                inset: 0;
                z-index: 12;
                opacity: 0.07;
                pointer-events: none;
                background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.8' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)'/%3E%3C/svg%3E");
            }

            /* --- HUD --- */
            #<?php echo $uid; ?> .hud {
                position: absolute;
                inset: 2rem;
                z-index: 20;
                pointer-events: none;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                font-family: var(--font-code);
                font-size: 10px;
                color: rgba(255, 255, 255, 0.5);
                text-transform: uppercase;
            }

            #<?php echo $uid; ?> .hud-top,
            #<?php echo $uid; ?> .hud-bottom {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            #<?php echo $uid; ?> .hud strong {
                color: var(--accent-2);
            }

            #<?php echo $uid; ?> .hud-line {
                flex: 1;
                height: 1px;
                background: rgba(255, 255, 255, 0.2);
                margin: 0 1rem;
                position: relative;
            }

            #<?php echo $uid; ?> .hud-line::after {
                content: '';
                position: absolute;
                right: 0;
                top: -2px;
                width: 5px;
                height: 5px;
                background: var(--accent);
            }

            /* --- 3D SCENE --- */
            #<?php echo $uid; ?> .world {
                position: absolute;
                top: 50%;
                left: 50%;
                transform-style: preserve-3d;
                will-change: transform;
            }

            #<?php echo $uid; ?> .item {
                position: absolute;
                left: 0;
                top: 0;
                backface-visibility: hidden;
                transform-origin: center center;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            /* --- CARDS & CONTENT --- */
            #<?php echo $uid; ?> .card {
                width: 320px;
                height: 460px;
                background: var(--card-bg);
                border: 1px solid var(--border);
                position: relative;
                padding: 2rem;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                /* Glassmorphism */
                backdrop-filter: blur(8px);
                -webkit-backdrop-filter: blur(8px);
                box-shadow: 0 0 0 1px rgba(0, 0, 0, 0.5), 0 20px 50px rgba(0, 0, 0, 0.5);
                transition: border-color 0.3s, box-shadow 0.3s, background-color 0.3s;
                transform: translate(-50%, -50%);
            }

            #<?php echo $uid; ?> .card::before,
            #<?php echo $uid; ?> .card::after {
                content: '';
                position: absolute;
                width: 10px;
                height: 10px;
                border: 1px solid transparent;
                transition: 0.3s;
            }

            #<?php echo $uid; ?> .card::before {
                top: -1px;
                left: -1px;
                border-top-color: var(--text);
                border-left-color: var(--text);
            }

            #<?php echo $uid; ?> .card::after {
                bottom: -1px;
                right: -1px;
                border-bottom-color: var(--text);
                border-right-color: var(--text);
            }

            /* Hover Effect for non-touch */
            @media (hover: hover) {
                #<?php echo $uid; ?> .item:hover .card {
                    border-color: var(--accent);
                    box-shadow: 0 0 30px rgba(255, 0, 60, 0.2);
                    background: rgba(20, 20, 20, 0.8);
                }

                #<?php echo $uid; ?> .item:hover .card::before,
                #<?php echo $uid; ?> .item:hover .card::after {
                    width: 100%;
                    height: 100%;
                    border-color: var(--accent);
                }
            }

            #<?php echo $uid; ?> .card-header {
                border-bottom: 1px solid var(--border);
                padding-bottom: 1rem;
                margin-bottom: 1rem;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            #<?php echo $uid; ?> .card-id {
                font-family: var(--font-code);
                color: var(--accent);
                font-size: 0.8rem;
            }

            #<?php echo $uid; ?> .card h2 {
                font-size: 2.5rem;
                line-height: 0.9;
                margin: 0;
                text-transform: uppercase;
                font-weight: 700;
                color: #fff;
                mix-blend-mode: normal;
                /* Removed hard-light because backgrounds are dark */
            }

            #<?php echo $uid; ?> .card-footer {
                margin-top: auto;
                font-family: var(--font-code);
                font-size: 0.7rem;
                color: rgba(255, 255, 255, 0.4);
                display: flex;
                justify-content: space-between;
            }

            /* --- BIG TEXT --- */
            #<?php echo $uid; ?> .big-text {
                font-size: 15vw;
                font-weight: 800;
                color: transparent;
                -webkit-text-stroke: 2px rgba(255, 255, 255, 0.15);
                text-transform: uppercase;
                white-space: nowrap;
                transform: translate(-50%, -50%);
                pointer-events: none;
                letter-spacing: -0.5rem;
            }

            /* --- PARTICLES --- */
            #<?php echo $uid; ?> .star {
                position: absolute;
                width: 2px;
                height: 2px;
                background: white;
                transform: translate(-50%, -50%);
            }
        </style>

        <script>
            (function () {
                var wrapper = document.getElementById('<?php echo esc_js($uid); ?>');
                if (!wrapper || wrapper.dataset.init === 'true') return;
                wrapper.dataset.init = 'true';

                var viewport = wrapper.querySelector('.cep-hyper-viewport');
                var world = wrapper.querySelector('.world');

                var data = <?php echo $config_payload; ?>;
                var texts = data.words;
                var loopSize = data.itemCount * data.zGap;

                var items = [];
                var state = {
                    scroll: 0,
                    velocity: 0,
                    targetScale: 0,
                    mouseX: 0,
                    mouseY: 0
                };

                // BUILD DOM
                for (var i = 0; i < data.itemCount; i++) {
                    var el = document.createElement('div');
                    el.className = 'item';

                    var isHeading = i % 4 === 0;

                    if (isHeading) {
                        var txt = document.createElement('div');
                        txt.className = 'big-text';
                        txt.innerText = texts[i % texts.length];
                        el.appendChild(txt);
                        items.push({
                            el: el, type: 'text',
                            x: 0, y: 0, rot: 0,
                            baseZ: -i * data.zGap
                        });
                    } else {
                        var card = document.createElement('div');
                        card.className = 'card';
                        var randId = Math.floor(Math.random() * 9999);
                        card.innerHTML = `
                            <div class="card-header">
                                <span class="card-id">ID-${randId}</span>
                                <div style="width: 10px; height: 10px; background: var(--accent);"></div>
                            </div>
                            <h2>${texts[i % texts.length]}</h2>
                            <div class="card-footer">
                                <span>GRID: ${Math.floor(Math.random() * 10)}x${Math.floor(Math.random() * 10)}</span>
                                <span>DATA_SIZE: ${(Math.random() * 100).toFixed(1)}MB</span>
                            </div>
                            <div style="position:absolute; bottom:2rem; right:2rem; font-size:4rem; opacity:0.1; font-weight:900;">0${i}</div>
                        `;
                        el.appendChild(card);

                        // Position logic
                        var angle = (i / data.itemCount) * Math.PI * 6;
                        var radius = 200 + Math.random() * 200;
                        var x = Math.cos(angle) * (window.innerWidth * 0.3);
                        var y = Math.sin(angle) * (window.innerHeight * 0.3);
                        var rot = (Math.random() - 0.5) * 30;

                        items.push({
                            el: el, type: 'card',
                            x: x, y: y, rot: rot,
                            baseZ: -i * data.zGap
                        });
                    }
                    world.appendChild(el);
                }

                // BUILD STARS
                for (var i = 0; i < data.starCount; i++) {
                    var el = document.createElement('div');
                    el.className = 'star';
                    world.appendChild(el);
                    items.push({
                        el: el, type: 'star',
                        x: (Math.random() - 0.5) * 3000,
                        y: (Math.random() - 0.5) * 3000,
                        baseZ: -Math.random() * loopSize
                    });
                }

                // MOUSE MOVE TILT
                viewport.addEventListener('mousemove', function (e) {
                    var rect = viewport.getBoundingClientRect();
                    state.mouseX = ((e.clientX - rect.left) / rect.width - 0.5) * 2;
                    state.mouseY = ((e.clientY - rect.top) / rect.height - 0.5) * 2;
                });

                // SCROLL MAGIC - using native intercept mapped to the wrapper
                var fpsEl = wrapper.querySelector('.fps-val');
                var velEl = wrapper.querySelector('.vel-val');
                var coordEl = wrapper.querySelector('.coord-val');

                var lastTime = 0;
                var currentScrollVal = 0;
                var targetScrollVal = 0;

                function raf(time) {
                    var delta = time - lastTime;
                    lastTime = time;
                    if (fpsEl && time % 10 < 1) fpsEl.innerText = Math.round(1000 / delta);

                    // Calculate bounding box overlap to get local scroll position
                    var rect = wrapper.getBoundingClientRect();
                    var viewHeight = window.innerHeight;

                    // We only move Z axis when the viewport is pinned (top <= 0 and bottom >= windowHeight)
                    // Let's implement a smooth scroll tracker that starts at 0 
                    // when the top of the wrapper hits the top of the screen
                    var scrolledPastTop = Math.max(0, -rect.top);

                    // Add smooth spring lerping to the local scroll target
                    targetScrollVal = scrolledPastTop;

                    var velDiff = (targetScrollVal - currentScrollVal);
                    currentScrollVal += velDiff * 0.08; // Lerp smooth

                    // Update HUD variables
                    state.velocity += (velDiff - state.velocity) * 0.1;
                    state.scroll = currentScrollVal;

                    if (velEl) velEl.innerText = Math.abs(state.velocity).toFixed(2);
                    if (coordEl) coordEl.innerText = state.scroll.toFixed(0);

                    // --- Render ---
                    var tiltX = state.mouseY * 5 - state.velocity * 0.3;
                    var tiltY = state.mouseX * 5;
                    world.style.transform = `rotateX(${tiltX}deg) rotateY(${tiltY}deg)`;

                    var fov = 1000 - Math.min(Math.abs(state.velocity) * 5, 500);
                    viewport.style.perspective = `${fov}px`;

                    var cameraZ = state.scroll * data.camSpeed;
                    var modC = loopSize;

                    for (var i = 0; i < items.length; i++) {
                        var item = items[i];
                        var relZ = item.baseZ + cameraZ;
                        var vizZ = ((relZ % modC) + modC) % modC;
                        if (vizZ > 500) vizZ -= modC;

                        var alpha = 1;
                        if (vizZ < -3000) alpha = 0;
                        else if (vizZ < -2000) alpha = (vizZ + 3000) / 1000;
                        if (vizZ > 100 && item.type !== 'star') alpha = 1 - ((vizZ - 100) / 400);

                        if (alpha < 0) alpha = 0;
                        item.el.style.opacity = alpha;

                        if (alpha > 0) {
                            var trans = `translate3d(${item.x}px, ${item.y}px, ${vizZ}px)`;

                            if (item.type === 'star') {
                                var stretch = Math.max(1, Math.min(1 + Math.abs(state.velocity) * 0.1, 10));
                                trans += ` scale3d(1, 1, ${stretch})`;
                            } else if (item.type === 'text') {
                                trans += ` rotateZ(${item.rot}deg)`;
                                if (Math.abs(state.velocity) > 1) {
                                    var offset = state.velocity * 1;
                                    item.el.style.textShadow = `${offset}px 0 ${data.accent1}, ${-offset}px 0 ${data.accent2}`;
                                } else {
                                    item.el.style.textShadow = 'none';
                                }
                            } else {
                                var t = time * 0.001;
                                var floatY = Math.sin(t + item.x) * 10;
                                trans += ` rotateZ(${item.rot}deg) rotateY(${floatY}deg)`;
                            }

                            item.el.style.transform = trans;
                        }
                    }

                    requestAnimationFrame(raf);
                }

                requestAnimationFrame(raf);
            })();
        </script>

        <?php
    }
}
