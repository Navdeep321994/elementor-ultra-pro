<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_animated_headline extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_animated_headline'; }
    public function get_title() { return __( 'Animated Headline', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-animated-headline'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Headline', 'elementor-ultra-pro' ),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'headline_style', [
            'label' => __( 'Style', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'highlight',
            'options' => [
                'highlight' => __( 'Highlighted', 'elementor-ultra-pro' ),
                'rotate' => __( 'Rotating', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'highlight_shape', [
            'label' => __( 'Shape', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'marker',
            'options' => [
                'marker' => __( 'Marker', 'elementor-ultra-pro' ),
                'underline' => __( 'Underline', 'elementor-ultra-pro' ),
                'double_underline' => __( 'Double Underline', 'elementor-ultra-pro' ),
                'strikethrough' => __( 'Strikethrough', 'elementor-ultra-pro' ),
                'wavy' => __( 'Wavy Underline', 'elementor-ultra-pro' ),
            ],
            'condition' => [ 'headline_style' => 'highlight' ],
        ] );

        $this->add_control( 'rotate_animation', [
            'label' => __( 'Animation', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'typing',
            'options' => [
                'typing' => __( 'Typing', 'elementor-ultra-pro' ),
                'fade' => __( 'Fade', 'elementor-ultra-pro' ),
                'slide_up' => __( 'Slide Up', 'elementor-ultra-pro' ),
            ],
            'condition' => [ 'headline_style' => 'rotate' ],
        ] );

        $this->add_control( 'before_text', [
            'label' => __( 'Before Text', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'This is', 'elementor-ultra-pro' ),
            'dynamic' => [ 'active' => true ],
        ] );

        $this->add_control( 'animated_text', [
            'label' => __( 'Animated Text', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => __( 'Awesome', 'elementor-ultra-pro' ),
            'description' => __( 'For rotating style, enter one word per line.', 'elementor-ultra-pro' ),
            'dynamic' => [ 'active' => true ],
        ] );

        $this->add_control( 'after_text', [
            'label' => __( 'After Text', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Feature', 'elementor-ultra-pro' ),
            'dynamic' => [ 'active' => true ],
        ] );

        $this->add_control( 'link', [
            'label' => __( 'Link', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::URL,
            'dynamic' => [ 'active' => true ],
            'placeholder' => __( 'https://your-link.com', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'alignment', [
            'label' => __( 'Alignment', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'left' => [ 'title' => __( 'Left', 'elementor-ultra-pro' ), 'icon' => 'eicon-text-align-left' ],
                'center' => [ 'title' => __( 'Center', 'elementor-ultra-pro' ), 'icon' => 'eicon-text-align-center' ],
                'right' => [ 'title' => __( 'Right', 'elementor-ultra-pro' ), 'icon' => 'eicon-text-align-right' ],
            ],
            'default' => 'center',
            'prefix_class' => 'elementor-align-',
        ] );

        $this->add_control( 'title_tag', [
            'label' => __( 'HTML Tag', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => [
                'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'h5' => 'H5', 'h6' => 'H6',
                'div' => 'div', 'span' => 'span', 'p' => 'p',
            ],
            'default' => 'h3',
        ] );

        $this->end_controls_section();

        // STYLE
        $this->start_controls_section( 'style_section', [
            'label' => __( 'Headline Style', 'elementor-ultra-pro' ),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'text_color', [
            'label' => __( 'Text Color', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .cep-animated-headline' => 'color: {{VALUE}};' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name' => 'typography',
            'selector' => '{{WRAPPER}} .cep-animated-headline',
        ] );

        $this->add_control( 'animated_text_heading', [
            'label' => __( 'Animated Text', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::HEADING,
            'separator' => 'before',
        ] );

        $this->add_control( 'animated_text_color', [
            'label' => __( 'Animated Text Color', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .cep-animated-text' => 'color: {{VALUE}};' ],
        ] );
        
        $this->add_control( 'highlight_color', [
            'label' => __( 'Highlight Color', 'elementor-ultra-pro' ),
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#87d653',
            'selectors' => [
                '{{WRAPPER}} .cep-shape-marker' => 'background: linear-gradient(transparent 60%, {{VALUE}} 40%);',
                '{{WRAPPER}} .cep-shape-underline' => 'border-bottom-color: {{VALUE}};',
                '{{WRAPPER}} .cep-shape-double_underline' => 'border-bottom-color: {{VALUE}};',
                '{{WRAPPER}} .cep-shape-strikethrough' => 'text-decoration-color: {{VALUE}};',
                '{{WRAPPER}} .cep-shape-wavy' => 'text-decoration-color: {{VALUE}};',
            ],
            'condition' => [ 'headline_style' => 'highlight' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name' => 'animated_typography',
            'selector' => '{{WRAPPER}} .cep-animated-text, {{WRAPPER}} .cep-rotating-word, {{WRAPPER}} .cep-typing-cursor',
        ] );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $before      = wp_kses_post( $settings['before_text'] );
        $animated    = $settings['animated_text'];
        $after       = wp_kses_post( $settings['after_text'] );
        $style       = $settings['headline_style'];
        $shape       = $settings['highlight_shape'];
        $animation   = $settings['rotate_animation'];
        $tag         = \Elementor\Utils::validate_html_tag( $settings['title_tag'] );
        $widget_id   = $this->get_id();
        
        // Link handling
        $link_html_open = '';
        $link_html_close = '';
        if ( ! empty( $settings['link']['url'] ) ) {
            $is_external = $settings['link']['is_external'] ? ' target="_blank"' : '';
            $is_nofollow = $settings['link']['nofollow'] ? ' rel="nofollow"' : '';
            $link_html_open = '<a href="' . esc_url( $settings['link']['url'] ) . '"' . $is_external . $is_nofollow . ' style="color:inherit; text-decoration:none;">';
            $link_html_close = '</a>';
        }

        echo '<' . $tag . ' class="cep-animated-headline">';
        echo $link_html_open;
        
        if ( ! empty( $before ) ) {
            echo '<span class="cep-before-text">' . $before . '</span> ';
        }

        if ( $style === 'highlight' ) {
            $classes = 'cep-animated-text cep-shape-' . esc_attr( $shape );
            echo '<span class="' . $classes . '">' . esc_html( $animated ) . '</span>';
        } else {
            // Rotating
            $words = explode( "\n", str_replace( "\r", "", $animated ) );
            $words = array_filter( array_map( 'trim', $words ) );
            $words_json = htmlspecialchars( json_encode( array_values( $words ) ), ENT_QUOTES, 'UTF-8' );
            $classes = 'cep-animated-text cep-rotate-type-' . esc_attr( $animation );
            echo '<span class="' . $classes . '" data-words="' . $words_json . '" id="cep-animated-' . esc_attr($widget_id) . '">';
            // Default first word
            echo '<span class="cep-current-word">' . ( ! empty( $words ) ? esc_html( $words[0] ) : '' ) . '</span>';
            if ( $animation === 'typing' ) {
                echo '<span class="cep-typing-cursor"></span>';
            }
            echo '</span>';
        }

        if ( ! empty( $after ) ) {
            echo ' <span class="cep-after-text">' . $after . '</span>';
        }

        echo $link_html_close;
        echo '</' . $tag . '>';
        
        ?>
        <style>
            .elementor-element-<?php echo esc_attr($widget_id); ?> .cep-animated-headline { display: inline-block; width: 100%; margin: 0; }
            .elementor-element-<?php echo esc_attr($widget_id); ?> .cep-animated-text { display: inline-block; position: relative; font-weight: bold; white-space: nowrap; }
            
            /* Highlight Styles */
            .elementor-element-<?php echo esc_attr($widget_id); ?> .cep-shape-marker { padding: 0 5px; background: linear-gradient(transparent 60%, rgba(135,214,83,0.5) 40%); transition: background 0.3s ease; }
            .elementor-element-<?php echo esc_attr($widget_id); ?> .cep-shape-underline { border-bottom: 3px solid #87d653; padding-bottom: 2px; }
            .elementor-element-<?php echo esc_attr($widget_id); ?> .cep-shape-double_underline { border-bottom: 4px double #87d653; padding-bottom: 2px; }
            .elementor-element-<?php echo esc_attr($widget_id); ?> .cep-shape-strikethrough { text-decoration: line-through; text-decoration-thickness: 3px; text-decoration-color: #87d653; }
            .elementor-element-<?php echo esc_attr($widget_id); ?> .cep-shape-wavy { text-decoration: underline wavy; text-decoration-color: #87d653; text-decoration-skip-ink: none; }
            
            /* Rotate Base */
            .elementor-element-<?php echo esc_attr($widget_id); ?> .cep-rotate-type-fade { position: relative; }
            .elementor-element-<?php echo esc_attr($widget_id); ?> .cep-rotate-type-slide_up { position: relative; overflow: hidden; vertical-align: bottom; }
            .elementor-element-<?php echo esc_attr($widget_id); ?> .cep-typing-cursor { 
                display: inline-block;
                width: 3px;
                height: 1em;
                background-color: currentColor;
                vertical-align: baseline;
                animation: cep-blink 1s infinite; 
                margin-left: 2px; 
            }
            
            @keyframes cep-blink { 0%, 50% { opacity: 1; } 51%, 100% { opacity: 0; } }

            .elementor-element-<?php echo esc_attr($widget_id); ?> .cep-rotating-word { position: absolute; top: 0; left: 0; width: 100%; opacity: 0; visibility: hidden; }
            .elementor-element-<?php echo esc_attr($widget_id); ?> .cep-rotating-word.cep-active { position: relative; opacity: 1; visibility: visible; }
            
            /* Fade */
            .elementor-element-<?php echo esc_attr($widget_id); ?> .cep-rotate-type-fade .cep-rotating-word { transition: opacity 0.5s ease; }
            
            /* Slide Up */
            .elementor-element-<?php echo esc_attr($widget_id); ?> .cep-rotate-type-slide_up .cep-rotating-word { transform: translateY(100%); transition: transform 0.5s ease, opacity 0.5s ease; }
            .elementor-element-<?php echo esc_attr($widget_id); ?> .cep-rotate-type-slide_up .cep-rotating-word.cep-active { transform: translateY(0); }
            .elementor-element-<?php echo esc_attr($widget_id); ?> .cep-rotate-type-slide_up .cep-rotating-word.cep-out { transform: translateY(-100%); opacity: 0; position: absolute; }
            
        </style>
        <?php if ( $style === 'rotate' ) : ?>
        <script>
            (function() {
                var rotator = document.getElementById('cep-animated-<?php echo esc_attr($widget_id); ?>');
                if (!rotator || rotator.dataset.initialized) return;
                rotator.dataset.initialized = "true";

                var wordsRaw = rotator.getAttribute('data-words');
                if(!wordsRaw) return;
                var words = JSON.parse(wordsRaw);
                if (words.length <= 1) return;

                var wordIndex = 0;
                
                if (rotator.classList.contains('cep-rotate-type-typing')) {
                    var wordSpan = rotator.querySelector('.cep-current-word');
                    var isDeleting = false;
                    var text = words[wordIndex];
                    var timeout = 200;
                    var timerId = null;

                    function type() {
                        var currentWord = words[wordIndex];
                        
                        if (isDeleting) {
                            text = currentWord.substring(0, text.length - 1);
                            timeout = 50;
                        } else {
                            text = currentWord.substring(0, text.length + 1);
                            timeout = 150;
                        }

                        if(wordSpan) wordSpan.innerHTML = text;

                        if (!isDeleting && text === currentWord) {
                            timeout = 2000;
                            isDeleting = true;
                        } else if (isDeleting && text === '') {
                            isDeleting = false;
                            wordIndex = (wordIndex + 1) % words.length;
                            timeout = 500;
                        }

                        timerId = setTimeout(type, timeout);
                    }
                    
                    if(wordSpan) timerId = setTimeout(type, 1000);
                    
                } else if (rotator.classList.contains('cep-rotate-type-fade') || rotator.classList.contains('cep-rotate-type-slide_up')) {
                    rotator.innerHTML = '';
                    words.forEach(function(word, i) {
                        var span = document.createElement('span');
                        span.className = 'cep-rotating-word' + (i === 0 ? ' cep-active' : '');
                        span.innerHTML = word;
                        rotator.appendChild(span);
                    });
                    
                    setInterval(function() {
                        var spans = rotator.querySelectorAll('.cep-rotating-word');
                        if(!spans.length) return;
                        var currentSpan = spans[wordIndex];
                        wordIndex = (wordIndex + 1) % spans.length;
                        var nextSpan = spans[wordIndex];
                        
                        currentSpan.classList.remove('cep-active');
                        nextSpan.classList.remove('cep-out');
                        nextSpan.classList.add('cep-active');
                        
                        if (rotator.classList.contains('cep-rotate-type-slide_up')) {
                            currentSpan.classList.add('cep-out');
                        }
                    }, 3000);
                }
            })();
        </script>
        <?php endif; ?>
        <?php
    }
}
