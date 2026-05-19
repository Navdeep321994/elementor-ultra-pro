<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_progress_tracker extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_progress_tracker'; }
    public function get_title() { return __( 'Progress Tracker', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-progress-tracker'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Progress Tracker', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );
        
        $this->add_control( 'tracker_type', [
            'label'   => __( 'Type', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'horizontal',
            'options' => [
                'horizontal' => __( 'Horizontal', 'elementor-ultra-pro' ),
                'circular'   => __( 'Circular', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'relative_to', [
            'label'   => __( 'Relative To', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'entire_page',
            'options' => [
                'entire_page' => __( 'Entire Page', 'elementor-ultra-pro' ),
                'selector'    => __( 'Selector', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'selector', [
            'label'       => __( 'Selector', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => '#main',
            'placeholder' => __( '.my-content or #main', 'elementor-ultra-pro' ),
            'condition'   => [ 'relative_to' => 'selector' ],
            'description' => __( 'CSS Selector of the element to track progress for.', 'elementor-ultra-pro' )
        ] );

        $this->add_control( 'percentage', [
            'label'   => __( 'Percentage Display', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_section', [
            'label' => __( 'Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'progress_color', [
            'label'     => __( 'Progress Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#6c63ff',
        ] );
        
        $this->add_control( 'background_color', [
            'label'     => __( 'Background Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#f4f4f4',
        ] );

        $this->add_control( 'text_color', [
            'label'     => __( 'Text Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#333333',
            'condition' => [ 'percentage' => 'yes' ],
        ] );

        $this->add_responsive_control( 'bar_height', [
            'label'      => __( 'Size / Height', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'range'      => [ 'px' => [ 'min' => 2, 'max' => 200 ] ],
            'default'    => [ 'size' => 50 ],
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $uid = 'cep-pt-' . $this->get_id();
        $is_circular = $settings['tracker_type'] === 'circular';
        $p_color = !empty($settings['progress_color']) ? $settings['progress_color'] : '#6c63ff';
        $b_color = !empty($settings['background_color']) ? $settings['background_color'] : '#f4f4f4';
        $t_color = !empty($settings['text_color']) ? $settings['text_color'] : '#333';
        $size    = !empty($settings['bar_height']['size']) ? $settings['bar_height']['size'] : 50;
        
        $selector = $settings['relative_to'] === 'selector' && !empty($settings['selector']) ? esc_attr($settings['selector']) : 'body';

        echo '<div id="' . esc_attr($uid) . '" class="cep-progress-tracker-wrapper" data-selector="' . $selector . '" style="position:relative; display:inline-block; width:100%; z-index:99;">';

        if ( $is_circular ) {
            // Circular SVG rendering
            $radius = ($size / 2) - 4; // 4 is stroke width
            // Circumference will be computed natively in JS for precision
            
            echo '<div class="cep-pt-circular" style="width:' . $size . 'px; height:' . $size . 'px; position:relative; display:flex; align-items:center; justify-content:center; margin: 0 auto;">';
            echo '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 ' . $size . ' ' . $size . '" style="transform: rotate(-90deg); position:absolute; top:0; left:0;">';
            
            // Background Circle
            echo '<circle cx="' . ($size/2) . '" cy="' . ($size/2) . '" r="' . (($size/2)-4) . '" fill="none" stroke="' . esc_attr($b_color) . '" stroke-width="8"></circle>';
            // Progress Circle
            echo '<circle class="cep-pt-circle-path" cx="' . ($size/2) . '" cy="' . ($size/2) . '" r="' . (($size/2)-4) . '" fill="none" stroke="' . esc_attr($p_color) . '" stroke-width="8" stroke-linecap="round" stroke-dasharray="0 999" data-r="' . (($size/2)-4) . '" style="transition: stroke-dashoffset 0.1s linear;"></circle>';
            
            echo '</svg>';
            
            if ( $settings['percentage'] === 'yes' ) {
                echo '<span class="cep-pt-percentage" style="position:relative; font-size:calc(' . $size . 'px * 0.25); font-weight:bold; color:' . esc_attr($t_color) . ';">0%</span>';
            }
            
            echo '</div>'; // End circular
            
        } else {
            // Horizontal Line
            echo '<div class="cep-pt-horizontal" style="width:100%; height:' . $size . 'px; background:' . esc_attr($b_color) . '; border-radius:100px; display:flex; align-items:center; position:relative; overflow:hidden;">';
            echo '<div class="cep-pt-bar" style="width:0%; height:100%; background:' . esc_attr($p_color) . '; transition:width 0.1s linear; position:absolute; top:0; left:0;"></div>';
            
            if ( $settings['percentage'] === 'yes' ) {
                echo '<span class="cep-pt-percentage" style="position:absolute; width:100%; text-align:center; z-index:2; font-size:calc(' . $size . 'px * 0.4); font-weight:bold; color:' . esc_attr($t_color) . ';">0%</span>';
            }
            echo '</div>'; // End horizontal
        }

        echo '</div>'; // end wrapper

        // Inject Native JS Scroll tracker securely
        ?>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            var el = document.getElementById('<?php echo esc_js($uid); ?>');
            if (!el) return;

            var selector = el.getAttribute('data-selector');
            var target = selector === 'body' ? document.documentElement : document.querySelector(selector);
            
            if (!target) return;
            
            var isCircular = <?php echo $is_circular ? 'true' : 'false'; ?>;
            var bar = el.querySelector('.cep-pt-bar');
            var circlePath = el.querySelector('.cep-pt-circle-path');
            var percentageLabel = el.querySelector('.cep-pt-percentage');
            
            var radius, circumference;
            if (isCircular && circlePath) {
                radius = parseFloat(circlePath.getAttribute('data-r'));
                circumference = 2 * Math.PI * radius;
                circlePath.style.strokeDasharray = circumference + ' ' + circumference;
                circlePath.style.strokeDashoffset = circumference;
            }

            function updateProgress() {
                var scrollPosition = window.pageYOffset || document.documentElement.scrollTop;
                
                var targetTop = 0;
                var targetHeight = 0;
                
                if (selector === 'body') {
                    // Entire page scrolling
                    targetHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                } else {
                    // Element scrolling
                    var rect = target.getBoundingClientRect();
                    targetTop = rect.top + scrollPosition;
                    targetHeight = rect.height - document.documentElement.clientHeight;
                }
                
                var scrolled = selector === 'body' ? scrollPosition : scrollPosition - targetTop;
                
                if (targetHeight <= 0) targetHeight = 1; // Prevent div zero
                
                var progress = Math.min(Math.max(scrolled / targetHeight, 0), 1);
                var percentage = Math.round(progress * 100);
                
                if (percentageLabel) {
                    percentageLabel.innerText = percentage + '%';
                }
                
                if (isCircular && circlePath) {
                    var offset = circumference - progress * circumference;
                    circlePath.style.strokeDashoffset = offset;
                } else if (bar) {
                    bar.style.width = percentage + '%';
                }
            }
            
            window.addEventListener('scroll', updateProgress);
            window.addEventListener('resize', updateProgress);
            setTimeout(updateProgress, 100); // trigger calculation safely after DOM render
        });
        </script>
        <?php
    }
}
