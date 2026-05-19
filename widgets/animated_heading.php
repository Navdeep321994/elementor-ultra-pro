<?php
/**
 * CEP Animated Heading Widget – typing, gradient, highlight, wave, split effects.
 */
if ( ! defined('ABSPATH') ) exit;

class CEP_animated_heading extends \Elementor\Widget_Base {
    public function get_name()       { return 'cep_animated_heading'; }
    public function get_title()      { return __('Animated Heading','elementor-ultra-pro'); }
    public function get_icon()       { return 'eicon-animated-headline'; }
    public function get_categories() { return ['elementor-ultra-pro']; }
    public function get_keywords()   { return ['heading','animated','typing','gradient','cep']; }

    protected function register_controls() {
        $this->start_controls_section('content', ['label'=>__('Content','elementor-ultra-pro')]);

        $this->add_control('before_text', ['label'=>__('Before Text','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 'default'=>__('We are','elementor-ultra-pro'),'label_block'=>true]);
        $this->add_control('animated_words', ['label'=>__('Animated Words (one per line)','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::TEXTAREA, 'dynamic' => [ 'active' => true ],'default'=>"Creators\nBuilders\nDreamers",'description'=>__('Each line is a separate word shown in the animation.','elementor-ultra-pro')]);
        $this->add_control('after_text', ['label'=>__('After Text','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 'default'=>'','label_block'=>true]);
        $this->add_control('html_tag', ['label'=>__('HTML Tag','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::SELECT,'default'=>'h2','options'=>['h1'=>'H1','h2'=>'H2','h3'=>'H3','h4'=>'H4','p'=>'P']]);
        $this->add_control('animation_type', ['label'=>__('Animation Type','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::SELECT,'default'=>'typing','options'=>['typing'=>__('Typing / Cursor','elementor-ultra-pro'),'slide'=>__('Slide Up','elementor-ultra-pro'),'fade'=>__('Fade','elementor-ultra-pro'),'flip'=>__('Flip','elementor-ultra-pro')]]);
        $this->add_responsive_control('word_delay', ['label'=>__('Word Duration (ms)','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::NUMBER, 'dynamic' => [ 'active' => true ], 'default'=>2500,'min'=>500,'max'=>8000]);
        $this->add_responsive_control('type_speed', ['label'=>__('Typing Speed (ms/char)','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::NUMBER, 'dynamic' => [ 'active' => true ], 'default'=>80,'min'=>20,'max'=>300,'condition'=>['animation_type'=>'typing']]);

        $this->end_controls_section();

        $this->start_controls_section('style', ['label'=>__('Style','elementor-ultra-pro'),'tab'=>\Elementor\Controls_Manager::TAB_STYLE]);
        $this->add_control('align', ['label'=>__('Alignment','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::CHOOSE,'options'=>['left'=>['title'=>'Left','icon'=>'eicon-text-align-left'],'center'=>['title'=>'Center','icon'=>'eicon-text-align-center'],'right'=>['title'=>'Right','icon'=>'eicon-text-align-right']],'default'=>'center','selectors'=>['{{WRAPPER}} .cep-anim-heading'=>'text-align:{{VALUE}}']]);
        $this->add_control('text_color', ['label'=>__('Static Text Color','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 'default'=>'var(--cep-heading,#1a1a2e)','selectors'=>['{{WRAPPER}} .cep-anim-heading'=>'color:{{VALUE}}']]);
        $this->add_control('animated_color', ['label'=>__('Animated Word Color','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 'default'=>'var(--cep-primary,#6c63ff)','selectors'=>['{{WRAPPER}} .cep-anim-word'=>'color:{{VALUE}}']]);
        $this->add_control('animated_gradient', ['label'=>__('Use Gradient on Word','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'']);
        $this->add_control('grad_color1', ['label'=>__('Gradient Start','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 'default'=>'#6c63ff','condition'=>['animated_gradient'=>'yes']]);
        $this->add_control('grad_color2', ['label'=>__('Gradient End','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 'default'=>'#a78bfa','condition'=>['animated_gradient'=>'yes']]);
        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), ['name'=>'heading_typo','selector'=>'{{WRAPPER}} .cep-anim-heading']);
        $this->add_group_control(\Elementor\Group_Control_Text_Shadow::get_type(), ['name'=>'text_shadow','selector'=>'{{WRAPPER}} .cep-anim-heading']);
        $this->end_controls_section();
    }

    protected function render() {
        $s     = $this->get_settings_for_display();
        $tag   = in_array($s['html_tag'],['h1','h2','h3','h4','p','div','span'],true) ? $s['html_tag'] : 'h2';
        $words = array_filter(array_map('trim', explode("\n", $s['animated_words'])));
        $words = array_values($words); // Re-index array
        $atype = $s['animation_type'] ?? 'typing';
        $wid   = $this->get_id();

        if ( empty($words) ) {
            $words = ['']; // Fallback empty
        }

        $grad_style = '';
        if ( $s['animated_gradient'] === 'yes' ) {
            $c1 = $s['grad_color1'] ?: '#6c63ff';
            $c2 = $s['grad_color2'] ?: '#a78bfa';
            $grad_style = "background:linear-gradient(90deg,{$c1},{$c2});-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;";
        }
        
        $json_words = htmlspecialchars(json_encode($words), ENT_QUOTES, 'UTF-8');
        
        ?>
        <<?php echo $tag; ?> class="cep-anim-heading" id="cep-anim-<?php echo esc_attr($wid); ?>"
            data-animation="<?php echo esc_attr($atype); ?>"
            data-delay="<?php echo intval($s['word_delay']??2500); ?>"
            data-type-speed="<?php echo intval($s['type_speed']??80); ?>"
            data-words="<?php echo $json_words; ?>">
            <?php if (!empty($s['before_text'])) : ?>
                <span class="cep-anim-before"><?php echo esc_html($s['before_text']); ?> </span>
            <?php endif; ?>
            <span class="cep-anim-words-wrapper cep-anim-type-<?php echo esc_attr($atype); ?>">
                <?php if ($atype === 'typing') : ?>
                    <span class="cep-anim-word" style="<?php echo esc_attr($grad_style); ?>"><?php echo esc_html($words[0]); ?></span><span class="cep-anim-cursor"></span>
                <?php else : ?>
                    <?php foreach ($words as $index => $word) : ?>
                        <span class="cep-anim-word <?php echo $index === 0 ? 'cep-active' : ''; ?>" style="<?php echo esc_attr($grad_style); ?>"><?php echo esc_html($word); ?></span>
                    <?php endforeach; ?>
                <?php endif; ?>
            </span>
            <?php if (!empty($s['after_text'])) : ?>
                <span class="cep-anim-after"> <?php echo esc_html($s['after_text']); ?></span>
            <?php endif; ?>
        </<?php echo $tag; ?>>
        
        <style>
            .elementor-element-<?php echo esc_attr($wid); ?> .cep-anim-words-wrapper { 
                display: inline-block; 
                position: relative; 
                vertical-align: bottom;
            }
            .elementor-element-<?php echo esc_attr($wid); ?> .cep-anim-cursor { 
                display: inline-block;
                width: 3px;
                height: 1em;
                background-color: currentColor;
                vertical-align: baseline;
                animation: cep-blink 1s infinite; 
                margin-left: 2px; 
            }
            @keyframes cep-blink { 0%, 50% { opacity: 1; } 51%, 100% { opacity: 0; } }

            /* Non-typing common */
            .elementor-element-<?php echo esc_attr($wid); ?> .cep-anim-type-slide .cep-anim-word,
            .elementor-element-<?php echo esc_attr($wid); ?> .cep-anim-type-fade .cep-anim-word,
            .elementor-element-<?php echo esc_attr($wid); ?> .cep-anim-type-flip .cep-anim-word {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                opacity: 0;
                visibility: hidden;
            }
            .elementor-element-<?php echo esc_attr($wid); ?> .cep-anim-type-slide .cep-anim-word.cep-active,
            .elementor-element-<?php echo esc_attr($wid); ?> .cep-anim-type-fade .cep-anim-word.cep-active,
            .elementor-element-<?php echo esc_attr($wid); ?> .cep-anim-type-flip .cep-anim-word.cep-active {
                position: relative;
                opacity: 1;
                visibility: visible;
            }

            /* Fade */
            .elementor-element-<?php echo esc_attr($wid); ?> .cep-anim-type-fade .cep-anim-word {
                transition: opacity 0.5s ease;
            }

            /* Slide */
            .elementor-element-<?php echo esc_attr($wid); ?> .cep-anim-words-wrapper.cep-anim-type-slide {
                overflow: hidden;
            }
            .elementor-element-<?php echo esc_attr($wid); ?> .cep-anim-type-slide .cep-anim-word {
                transform: translateY(100%);
                transition: transform 0.5s ease, opacity 0.5s ease;
            }
            .elementor-element-<?php echo esc_attr($wid); ?> .cep-anim-type-slide .cep-anim-word.cep-active {
                transform: translateY(0);
            }
            .elementor-element-<?php echo esc_attr($wid); ?> .cep-anim-type-slide .cep-anim-word.cep-out {
                transform: translateY(-100%);
                opacity: 0;
                position: absolute;
            }

            /* Flip */
            .elementor-element-<?php echo esc_attr($wid); ?> .cep-anim-words-wrapper.cep-anim-type-flip {
                perspective: 300px;
            }
            .elementor-element-<?php echo esc_attr($wid); ?> .cep-anim-type-flip .cep-anim-word {
                transform: rotateX(-90deg);
                transform-origin: 50% 100%;
                transition: transform 0.5s ease, opacity 0.5s ease;
            }
            .elementor-element-<?php echo esc_attr($wid); ?> .cep-anim-type-flip .cep-anim-word.cep-active {
                transform: rotateX(0deg);
            }
            .elementor-element-<?php echo esc_attr($wid); ?> .cep-anim-type-flip .cep-anim-word.cep-out {
                transform: rotateX(90deg);
                transform-origin: 50% 0%;
                opacity: 0;
                position: absolute;
            }
        </style>

        <script>
            (function() {
                var container = document.getElementById('cep-anim-<?php echo esc_attr($wid); ?>');
                if (!container || container.dataset.initialized) return;
                container.dataset.initialized = "true";

                var wordsStr = container.getAttribute('data-words');
                if(!wordsStr) return;
                var words = JSON.parse(wordsStr);
                if (words.length <= 1) return;

                var atype     = container.getAttribute('data-animation');
                var delay     = parseInt(container.getAttribute('data-delay')) || 2500;
                var typeSpeed = parseInt(container.getAttribute('data-type-speed')) || 80;
                
                var wordIndex = 0;

                if (atype === 'typing') {
                    var wordSpan = container.querySelector('.cep-anim-word');
                    var isDeleting = false;
                    var text = words[wordIndex];
                    var timeout = typeSpeed;

                    function type() {
                        var currentWord = words[wordIndex];
                        
                        if (isDeleting) {
                            text = currentWord.substring(0, text.length - 1);
                            timeout = typeSpeed / 2; // delete faster
                        } else {
                            text = currentWord.substring(0, text.length + 1);
                            timeout = typeSpeed;
                        }

                        if(wordSpan) wordSpan.innerHTML = text;

                        if (!isDeleting && text === currentWord) {
                            timeout = delay;
                            isDeleting = true;
                        } else if (isDeleting && text === '') {
                            isDeleting = false;
                            wordIndex = (wordIndex + 1) % words.length;
                            timeout = 500; // pause before typing next
                        }

                        setTimeout(type, timeout);
                    }
                    setTimeout(type, 1000);

                } else {
                    setInterval(function() {
                        var spans = container.querySelectorAll('.cep-anim-word');
                        if (!spans.length) return;
                        
                        var currentSpan = spans[wordIndex];
                        wordIndex = (wordIndex + 1) % spans.length;
                        var nextSpan = spans[wordIndex];
                        
                        currentSpan.classList.remove('cep-active');
                        nextSpan.classList.remove('cep-out');
                        nextSpan.classList.add('cep-active');
                        
                        if (atype === 'slide' || atype === 'flip') {
                            currentSpan.classList.add('cep-out');
                        }
                    }, delay);
                }
            })();
        </script>
        <?php
    }
}
