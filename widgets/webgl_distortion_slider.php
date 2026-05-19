<?php
if (!defined('ABSPATH')) {
    exit;
}

class CEP_webgl_distortion_slider extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'cep_webgl_distortion_slider';
    }

    public function get_title()
    {
        return __('WebGL Distortion Slider', 'elementor-ultra-pro');
    }

    public function get_icon()
    {
        return 'eicon-image-slider';
    }

    public function get_categories()
    {
        return ['elementor-ultra-pro'];
    }

    protected function _register_controls()
    {
        // ----------------------------------------------------------------------
        // CONTENT TAB: SLIDES
        // ----------------------------------------------------------------------
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Slides', 'elementor-ultra-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'image',
            [
                'label' => __('Slide Image', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $repeater->add_control(
            'title',
            [
                'label' => __('Slide Title', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __('Slide Title', 'elementor-ultra-pro'),
                'description' => __('Use &lt;br&gt; for line breaks.', 'elementor-ultra-pro'),
            ]
        );

        $repeater->add_control(
            'status',
            [
                'label' => __('Slide Subtitle / Status', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('Critically Endangered', 'elementor-ultra-pro'),
            ]
        );

        $this->add_control(
            'slides',
            [
                'label' => __('Items', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'title' => 'Amur<br>Leopard',
                        'status' => 'Critically Endangered',
                        'image' => ['url' => 'https://s3-us-west-2.amazonaws.com/s.cdpn.io/123024/leopard2.jpg'],
                    ],
                    [
                        'title' => 'Asiatic<br>Lion',
                        'status' => 'Endangered',
                        'image' => ['url' => 'https://s3-us-west-2.amazonaws.com/s.cdpn.io/123024/lion2.jpg'],
                    ],
                    [
                        'title' => 'Siberian<br>Tiger',
                        'status' => 'Endangered',
                        'image' => ['url' => 'https://s3-us-west-2.amazonaws.com/s.cdpn.io/123024/tiger2.jpg'],
                    ],
                ],
                'title_field' => '{{{ title }}}',
            ]
        );

        $this->end_controls_section();

        // ----------------------------------------------------------------------
        // STYLE TAB: SETTINGS & TYPOGRAPHY
        // ----------------------------------------------------------------------
        $this->start_controls_section(
            'style_layout_section',
            [
                'label' => __('Layout & Settings', 'elementor-ultra-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'slider_height',
            [
                'label' => __('Slider Height', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['vh', 'px'],
                'range' => [
                    'vh' => ['min' => 10, 'max' => 100],
                    'px' => ['min' => 300, 'max' => 1200],
                ],
                'default' => [
                    'unit' => 'vh',
                    'size' => 100,
                ],
                'selectors' => [
                    '{{WRAPPER}} .cep-wds-wrapper' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'bg_color',
            [
                'label' => __('Background Color', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#23272A',
                'selectors' => [
                    '{{WRAPPER}} .cep-wds-wrapper' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'distortion_intensity',
            [
                'label' => __('Distortion Intensity', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => ['min' => 0.1, 'max' => 2.0, 'step' => 0.1],
                ],
                'default' => ['size' => 0.3],
            ]
        );

        $this->add_responsive_control(
            'anim_speed',
            [
                'label' => __('Transition Speed (s)', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => ['min' => 0.1, 'max' => 3.0, 'step' => 0.1],
                ],
                'default' => ['size' => 1.0],
            ]
        );

        $this->end_controls_section();

        // ----------------------------------------------------------------------
        // TYPOGRAPHY Styles
        // ----------------------------------------------------------------------
        $this->start_controls_section(
            'style_typography_section',
            [
                'label' => __('Typography', 'elementor-ultra-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => __('Title Color', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .cep-wds-content h2' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => __('Title Typography', 'elementor-ultra-pro'),
                'selector' => '{{WRAPPER}} .cep-wds-content h2',
            ]
        );

        $this->add_control(
            'meta_color',
            [
                'label' => __('Static Label Color', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#88888a',
                'selectors' => [
                    '{{WRAPPER}} .cep-wds-content .meta' => 'color: {{VALUE}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'meta_typography',
                'label' => __('Static Label Typography', 'elementor-ultra-pro'),
                'selector' => '{{WRAPPER}} .cep-wds-content .meta',
            ]
        );

        $this->add_control(
            'status_color',
            [
                'label' => __('Status / Subtitle Color', 'elementor-ultra-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .cep-wds-content #cep-wds-slide-status' => 'color: {{VALUE}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'status_typography',
                'label' => __('Status Typography', 'elementor-ultra-pro'),
                'selector' => '{{WRAPPER}} .cep-wds-content #cep-wds-slide-status',
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $uid = 'cep-wds-' . $this->get_id();

        $slides = $settings['slides'];
        if (empty($slides)) {
            return;
        }

        $intensity = floatval($settings['distortion_intensity']['size']);
        $animSpeed = floatval($settings['anim_speed']['size']);

        $config_payload = json_encode([
            'intensity' => $intensity,
            'animSpeed' => $animSpeed,
        ]);

        ?>

        <!-- Load Dependencies cleanly (if already loaded in DOM, browsers cache them) -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
        <script src="https://unpkg.com/imagesloaded@5/imagesloaded.pkgd.min.js"></script>

        <div id="<?php echo esc_attr($uid); ?>" class="cep-wds-wrapper loading">
            <!-- Fullscreen Loading Cover -->
            <div class="cep-wds-loader-cover"></div>

            <div class="cep-wds-slider">
                <div class="cep-wds-slider-inner">
                    <div class="cep-wds-content">
                        <div class="meta"><?php esc_html_e('Species', 'elementor-ultra-pro'); ?></div>
                        <h2 data-target="title"><?php echo wp_kses_post($slides[0]['title']); ?></h2>
                        <?php foreach($slides as $index => $slide): ?>
                            <span class="d-none" data-slide-title="<?php echo $index; ?>"><?php echo wp_kses_post($slide['title']); ?></span>
                        <?php endforeach; ?>

                        <div class="meta"><?php esc_html_e('Status', 'elementor-ultra-pro'); ?></div>
                        <div id="cep-wds-slide-status" data-target="status"><?php echo wp_kses_post($slides[0]['status']); ?></div>
                        <?php foreach($slides as $index => $slide): ?>
                            <span class="d-none" data-slide-status="<?php echo $index; ?>"><?php echo wp_kses_post($slide['status']); ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Hidden Images for WebGL Mapping -->
                <div class="cep-wds-images d-none">
                    <?php foreach($slides as $slide): ?>
                        <img src="<?php echo esc_url($slide['image']['url']); ?>" alt="<?php echo esc_attr(strip_tags($slide['title'])); ?>" crossorigin="anonymous" />
                    <?php endforeach; ?>
                </div>

                <!-- WebGL output container -->
                <div class="cep-wds-canvas-container"></div>

                <div class="cep-wds-pagination">
                    <?php foreach($slides as $index => $slide): ?>
                        <button class="<?php echo $index === 0 ? 'active' : ''; ?>" data-slide="<?php echo $index; ?>"></button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <style>
            #<?php echo $uid; ?>.cep-wds-wrapper {
                position: relative;
                width: 100%;
                overflow: hidden;
            }

            #<?php echo $uid; ?> .d-none {
                display: none !important;
            }

            #<?php echo $uid; ?> .cep-wds-slider {
                width: 100%;
                max-width: 1200px;
                height: 100%;
                margin: 0 auto;
                position: relative;
            }

            #<?php echo $uid; ?> .cep-wds-slider canvas {
                width: 150%;
                height: 150%;
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                z-index: 2;
                pointer-events: none;
            }

            #<?php echo $uid; ?> .cep-wds-canvas-container {
                position: absolute;
                top: 0; left: 0;
                width: 100%; height: 100%;
                overflow: hidden;
                z-index: 1;
            }

            #<?php echo $uid; ?> .cep-wds-slider-inner {
                position: relative;
                display: flex;
                align-items: center;
                width: 100%;
                max-width: 1060px;
                height: 100%;
                margin: 0 auto;
                z-index: 5;
                pointer-events: none; /* Let clicks pass through if needed, except pagination */
            }

            #<?php echo $uid; ?> .cep-wds-content {
                padding: 0 10px;
            }

            #<?php echo $uid; ?> .cep-wds-content h2 {
                font-family: inherit;
                font-weight: 400;
                font-size: 80px;
                letter-spacing: -1px;
                line-height: 1.1;
                margin: 20px 0 60px;
            }

            @media screen and (min-width: 800px) {
                #<?php echo $uid; ?> .cep-wds-content h2 {
                    font-size: 110px;
                    line-height: 100px;
                }
            }

            #<?php echo $uid; ?> .cep-wds-content .meta {
                display: inline-block;
                font-family: Arial, sans-serif;
                font-size: 11px;
                letter-spacing: 5px;
                text-transform: uppercase;
                position: relative;
            }

            @media screen and (min-width: 800px) {
                #<?php echo $uid; ?> .cep-wds-content .meta {
                    font-size: 13px;
                }
            }

            #<?php echo $uid; ?> .cep-wds-content .meta:after {
                content: '';
                display: block;
                position: absolute;
                top: 5px;
                right: -55px;
                width: 45px;
                height: 2px;
                background-color: #393d40;
            }

            #<?php echo $uid; ?> .cep-wds-content #cep-wds-slide-status {
                margin-top: 10px;
                font-weight: 400;
                font-size: 18px;
            }

            @media screen and (min-width: 800px) {
                #<?php echo $uid; ?> .cep-wds-content #cep-wds-slide-status {
                    font-size: 34px;
                }
            }

            #<?php echo $uid; ?> .cep-wds-pagination {
                position: absolute;
                top: 50%;
                transform: translateY(-50%);
                right: 30px;
                z-index: 6;
                pointer-events: auto;
            }

            #<?php echo $uid; ?> .cep-wds-pagination button {
                display: block;
                border: 0;
                width: 16px;
                height: 16px;
                background-color: #FFFFFF;
                border-radius: 100%;
                padding: 0;
                margin: 30px 0;
                cursor: pointer;
                position: relative;
                opacity: 0.2;
                transition: opacity 0.2s ease-in-out;
                outline: none;
            }

            #<?php echo $uid; ?> .cep-wds-pagination button:hover {
                opacity: 0.5;
            }

            #<?php echo $uid; ?> .cep-wds-pagination button.active {
                opacity: 1;
            }

            #<?php echo $uid; ?> .cep-wds-pagination button.active:before {
                width: 300%;
                height: 300%;
                opacity: 1;
            }

            #<?php echo $uid; ?> .cep-wds-pagination button:before {
                content: '';
                display: block;
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 100%;
                height: 100%;
                border-radius: 100%;
                border: 1px solid rgba(255, 255, 255, 0.2);
                opacity: 0;
                transition: opacity 0.4s ease-in-out, width 0.4s ease-in-out, height 0.4s ease-in-out;
            }

            /* Loader Cover */
            #<?php echo $uid; ?>.loading .cep-wds-loader-cover {
                position: absolute;
                z-index: 10000;
                top: 0; left: 0; width: 100%; height: 100%;
                background: #000;
            }
            #<?php echo $uid; ?>.loading .cep-wds-loader-cover:after {
                content: '';
                position: absolute;
                top: 50%; left: 50%;
                width: 60px; height: 60px;
                margin: -30px 0 0 -30px;
                border-radius: 50%;
                opacity: 0.4;
                background: white;
                animation: cepWdsLoaderAnim 0.7s linear infinite alternate forwards;
            }

            @keyframes cepWdsLoaderAnim {
                to {
                    opacity: 1;
                    transform: scale3d(0.5, 0.5, 1);
                }
            }
        </style>

        <script>
            (function() {
                var wrapper = document.getElementById('<?php echo esc_js($uid); ?>');
                if (!wrapper || wrapper.dataset.init === 'true') return;
                wrapper.dataset.init = 'true';

                var cfg = <?php echo $config_payload; ?>;

                var vertex = `
                    varying vec2 vUv;
                    void main() {
                      vUv = uv;
                      gl_Position = projectionMatrix * modelViewMatrix * vec4( position, 1.0 );
                    }
                `;

                // Fix logic error from user code (orig2 * intensity) for vectors
                var fragment = `
                    varying vec2 vUv;
                    uniform sampler2D currentImage;
                    uniform sampler2D nextImage;
                    uniform float dispFactor;
                    uniform float intensity;

                    void main() {
                        vec2 uv = vUv;
                        vec4 _currentImage;
                        vec4 _nextImage;
                        
                        vec4 orig1 = texture2D(currentImage, uv);
                        vec4 orig2 = texture2D(nextImage, uv);
                        
                        // Use .r channel extraction from vec4 for mathematical displacement 
                        _currentImage = texture2D(currentImage, vec2(uv.x, uv.y + dispFactor * (orig2.r * intensity)));
                        _nextImage = texture2D(nextImage, vec2(uv.x, uv.y + (1.0 - dispFactor) * (orig1.r * intensity)));

                        vec4 finalTexture = mix(_currentImage, _nextImage, dispFactor);
                        gl_FragColor = finalTexture;
                    }
                `;

                function initWebGLSlider() {
                    // Make sure dependencies parsed
                    if(typeof THREE === 'undefined' || typeof gsap === 'undefined') {
                        setTimeout(initWebGLSlider, 50);
                        return;
                    }

                    var images = Array.from(wrapper.querySelectorAll('.cep-wds-images img'));
                    if (images.length === 0) {
                        wrapper.classList.remove('loading');
                        return;
                    }

                    var canvasContainer = wrapper.querySelector('.cep-wds-canvas-container');
                    var sliderImages = [];
                    var canvasWidth = wrapper.offsetWidth || window.innerWidth;
                    var canvasHeight = wrapper.offsetHeight || window.innerHeight;

                    var renderW = canvasWidth;
                    var renderH = canvasHeight;

                    var renderer = new THREE.WebGLRenderer({ antialias: false, alpha: true });
                    renderer.setPixelRatio(window.devicePixelRatio);
                    renderer.setClearColor(0x000000, 0); // Transparent to show wrapper bg if needed
                    renderer.setSize(renderW, renderH);
                    canvasContainer.appendChild(renderer.domElement);

                    var loader = new THREE.TextureLoader();
                    loader.crossOrigin = "anonymous";

                    images.forEach((img) => {
                        var texture = loader.load(img.src);
                        texture.magFilter = texture.minFilter = THREE.LinearFilter;
                        texture.anisotropy = renderer.capabilities.getMaxAnisotropy();
                        sliderImages.push(texture);
                    });

                    var scene = new THREE.Scene();
                    var camera = new THREE.OrthographicCamera(
                        renderW / -2, renderW / 2,
                        renderH / 2, renderH / -2,
                        1, 1000
                    );
                    camera.position.z = 1;

                    var mat = new THREE.ShaderMaterial({
                        uniforms: {
                            dispFactor: { type: "f", value: 0.0 },
                            currentImage: { type: "t", value: sliderImages[0] },
                            nextImage: { type: "t", value: sliderImages[1] },
                            intensity: { type: "f", value: cfg.intensity }
                        },
                        vertexShader: vertex,
                        fragmentShader: fragment,
                        transparent: true,
                        opacity: 1.0
                    });

                    // Match plane to element size 
                    // Using a slightly larger plane to handle UV displacing edges smoothly without tearing
                    var geometry = new THREE.PlaneBufferGeometry(renderW * 1.5, renderH * 1.5, 1);
                    var object = new THREE.Mesh(geometry, mat);
                    object.position.set(0, 0, 0);
                    scene.add(object);

                    var isAnimating = false;
                    var paginationButtons = Array.from(wrapper.querySelectorAll('.cep-wds-pagination button'));

                    paginationButtons.forEach((btn) => {
                        btn.addEventListener('click', function() {
                            if (isAnimating) return;
                            isAnimating = true;

                            // Update active bullet
                            wrapper.querySelector('.cep-wds-pagination .active').classList.remove('active');
                            this.classList.add('active');

                            var slideId = parseInt(this.dataset.slide, 10);

                            mat.uniforms.nextImage.value = sliderImages[slideId];
                            mat.uniforms.nextImage.needsUpdate = true;

                            gsap.to(mat.uniforms.dispFactor, {
                                value: 1,
                                duration: cfg.animSpeed,
                                ease: 'expo.inOut',
                                onComplete: function () {
                                    mat.uniforms.currentImage.value = sliderImages[slideId];
                                    mat.uniforms.currentImage.needsUpdate = true;
                                    mat.uniforms.dispFactor.value = 0.0;
                                    isAnimating = false;
                                }
                            });

                            var slideTitleEl = wrapper.querySelector('[data-target="title"]');
                            var slideStatusEl = wrapper.querySelector('[data-target="status"]');
                            var nextSlideTitle = wrapper.querySelector(`span[data-slide-title="${slideId}"]`).innerHTML;
                            var nextSlideStatus = wrapper.querySelector(`span[data-slide-status="${slideId}"]`).innerHTML;

                            // Animate Text
                            gsap.fromTo(slideTitleEl, 
                                { autoAlpha: 1, y: 0 },
                                {
                                    autoAlpha: 0, y: 20, duration: cfg.animSpeed * 0.5, ease: 'expo.in',
                                    onComplete: function () {
                                        slideTitleEl.innerHTML = nextSlideTitle;
                                        gsap.to(slideTitleEl, { autoAlpha: 1, y: 0, duration: cfg.animSpeed * 0.5 });
                                    }
                                }
                            );

                            gsap.fromTo(slideStatusEl, 
                                { autoAlpha: 1, y: 0 },
                                {
                                    autoAlpha: 0, y: 20, duration: cfg.animSpeed * 0.5, ease: 'expo.in',
                                    onComplete: function () {
                                        slideStatusEl.innerHTML = nextSlideStatus;
                                        gsap.to(slideStatusEl, { autoAlpha: 1, y: 0, duration: cfg.animSpeed * 0.5, delay: 0.1 });
                                    }
                                }
                            );
                        });
                    });

                    window.addEventListener('resize', function() {
                        // Debounce resize maybe, simple resize matching height natively handling bounds
                        renderW = wrapper.offsetWidth || window.innerWidth;
                        renderH = wrapper.offsetHeight || window.innerHeight;
                        renderer.setSize(renderW, renderH);
                        
                        camera.left = renderW / -2;
                        camera.right = renderW / 2;
                        camera.top = renderH / 2;
                        camera.bottom = renderH / -2;
                        camera.updateProjectionMatrix();
                        
                        object.geometry.dispose();
                        object.geometry = new THREE.PlaneBufferGeometry(renderW * 1.5, renderH * 1.5, 1);
                    });

                    function animate() {
                        requestAnimationFrame(animate);
                        renderer.render(scene, camera);
                    }
                    animate();
                }

                // ImagesLoaded wrapper
                function initPreloader() {
                    if (typeof imagesLoaded === 'undefined') {
                        setTimeout(initPreloader, 50);
                        return;
                    }
                    var imgs = wrapper.querySelectorAll('.cep-wds-images img');
                    imagesLoaded(imgs, function() {
                        wrapper.classList.remove('loading');
                        initWebGLSlider();
                    });
                }
                
                initPreloader();

            })();
        </script>

        <?php
    }
}
