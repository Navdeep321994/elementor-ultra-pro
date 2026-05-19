<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_countdown extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_countdown'; }
    public function get_title() { return __( 'Countdown', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-countdown'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Countdown', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'due_date', [
            'label'   => __( 'Due Date', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::DATE_TIME,
            'default' => date( 'Y-m-d H:i', strtotime( '+1 month' ) ),
            'description' => __( 'Date format: YYYY-MM-DD HH:MM', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'show_days', [
            'label'   => __( 'Days', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ] );

        $this->add_control( 'show_hours', [
            'label'   => __( 'Hours', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ] );
        
        $this->end_controls_section();

        $this->start_controls_section( 'style_section', [
            'label' => __( 'Boxes', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'box_bg', [
            'label'     => __( 'Background Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#6c63ff',
            'selectors' => [ '{{WRAPPER}} .cep-cd-item' => 'background-color: {{VALUE}};' ],
        ] );

        $this->add_control( 'number_color', [
            'label'     => __( 'Number Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .cep-cd-number' => 'color: {{VALUE}};' ],
        ] );

        $this->add_control( 'label_color', [
            'label'     => __( 'Label Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#eeeeee',
            'selectors' => [ '{{WRAPPER}} .cep-cd-label' => 'color: {{VALUE}};' ],
        ] );

        $this->add_responsive_control( 'box_radius', [
            'label'      => __( 'Border Radius', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%', 'em' ],
            'selectors'  => [ '{{WRAPPER}} .cep-cd-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        $due_date = $settings['due_date'];
        if ( ! $due_date ) return;
        
        $due_ts = strtotime( $due_date );
        $uid = 'cep-cd-' . $this->get_id();

        echo '<div class="cep-countdown-wrapper" id="' . esc_attr($uid) . '" data-date="' . esc_attr($due_ts) . '">';
        echo '<div class="cep-cd-grid" style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">';

        $items = [
            'days'    => __( 'Days', 'elementor-ultra-pro' ),
            'hours'   => __( 'Hours', 'elementor-ultra-pro' ),
            'minutes' => __( 'Minutes', 'elementor-ultra-pro' ),
            'seconds' => __( 'Seconds', 'elementor-ultra-pro' ),
        ];

        foreach ( $items as $key => $label ) {
            if ( $key === 'days' && $settings['show_days'] !== 'yes' ) continue;
            if ( $key === 'hours' && $settings['show_hours'] !== 'yes' ) continue;
            
            echo '<div class="cep-cd-item" style="background: #6c63ff; padding: 20px; border-radius: 8px; text-align: center; min-width: 100px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">';
            echo '<div class="cep-cd-number cep-cd-' . $key . '" style="color: #fff; font-size: 48px; font-weight: 700; line-height: 1;">00</div>';
            echo '<div class="cep-cd-label" style="color: rgba(255,255,255,0.8); font-size: 14px; text-transform: uppercase; margin-top: 5px; font-weight: 500; letter-spacing: 1px;">' . esc_html($label) . '</div>';
            echo '</div>';
        }

        echo '</div>'; // end grid
        echo '</div>'; // end wrapper

        // Inline JS Engine for Countdown Native Math Loop without Jquery
        ?>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            var el = document.getElementById('<?php echo esc_js($uid); ?>');
            if(!el) return;
            var targetTS = parseInt(el.getAttribute('data-date')) * 1000;
            var boxD = el.querySelector('.cep-cd-days');
            var boxH = el.querySelector('.cep-cd-hours');
            var boxM = el.querySelector('.cep-cd-minutes');
            var boxS = el.querySelector('.cep-cd-seconds');

            function updateTimer() {
                var now = new Date().getTime();
                var diff = targetTS - now;

                if (diff <= 0) {
                    if(boxD) boxD.innerText = '00';
                    if(boxH) boxH.innerText = '00';
                    if(boxM) boxM.innerText = '00';
                    if(boxS) boxS.innerText = '00';
                    return;
                }

                var d = Math.floor(diff / (1000 * 60 * 60 * 24));
                var h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                var m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                var s = Math.floor((diff % (1000 * 60)) / 1000);

                if(boxD) boxD.innerText = (d < 10 ? '0' : '') + d;
                if(boxH) boxH.innerText = (h < 10 ? '0' : '') + h;
                if(boxM) boxM.innerText = (m < 10 ? '0' : '') + m;
                if(boxS) boxS.innerText = (s < 10 ? '0' : '') + s;
            }

            setInterval(updateTimer, 1000);
            updateTimer();
        });
        </script>
        <?php
    }
}
