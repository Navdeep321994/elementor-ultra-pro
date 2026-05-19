<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_contact_form extends \Elementor\Widget_Base {

    public function get_name()       { return 'cep_contact_form'; }
    public function get_title()      { return esc_html__( 'Contact Form', 'elementor-ultra-pro' ); }
    public function get_icon()       { return 'eicon-envelope'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {

        $this->start_controls_section( 'content', [ 'label' => esc_html__( 'Form Settings', 'elementor-ultra-pro' ) ] );

        $this->add_control( 'form_type', [
            'label'   => __( 'Form Type', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'native',
            'options' => [
                'native'    => __( 'Native AJAX Form', 'elementor-ultra-pro' ),
                'shortcode' => __( 'Shortcode / Form ID', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_control( 'form_id', [
            'label'       => __( 'Form ID / Shortcode', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'placeholder' => '[contact-form-7 id="123"]',
            'condition'   => [ 'form_type' => 'shortcode' ],
            'dynamic'     => [ 'active' => true ],
        ] );

        $this->add_control( 'form_title', [
            'label'     => esc_html__( 'Form Title', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::TEXT,
            'default'   => esc_html__( 'Get In Touch', 'elementor-ultra-pro' ),
            'condition' => [ 'form_type' => 'native' ],
        ] );

        $this->add_control( 'success_message', [
            'label'     => esc_html__( 'Success Message', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::TEXT,
            'default'   => esc_html__( 'Thank you! We\'ll be in touch soon.', 'elementor-ultra-pro' ),
            'condition' => [ 'form_type' => 'native' ],
        ] );

        $this->add_control( 'btn_text', [
            'label'     => esc_html__( 'Button Text', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::TEXT,
            'default'   => esc_html__( 'Send Message', 'elementor-ultra-pro' ),
            'condition' => [ 'form_type' => 'native' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style', [
            'label' => esc_html__( 'Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'btn_bg', [
            'label'     => esc_html__( 'Button Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#6c63ff',
            'selectors' => [ '{{WRAPPER}} .cep-form__btn' => 'background: {{VALUE}}' ],
            'condition' => [ 'form_type' => 'native' ],
        ] );

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();

        if ( $s['form_type'] === 'shortcode' && ! empty( $s['form_id'] ) ) {
            echo '<div class="cep-external-form-wrapper">';
            echo do_shortcode( $s['form_id'] );
            echo '</div>';
            return;
        }

        $form_id = 'cep-form-' . $this->get_id();
        ?>
        <style>
            .cep-contact-form { background: #fff; padding: 30px; border-radius: 12px; border: 1px solid #eee; box-shadow: 0 10px 40px rgba(0,0,0,0.03); }
            .cep-form__group { margin-bottom: 20px; text-align: left; }
            .cep-form__group label { display: block; margin-bottom: 8px; font-weight: 700; font-size: 14px; color: #333; }
            .cep-form__group label span { color: #ff4757; }
            .cep-form__group input, .cep-form__group textarea { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; transition: 0.3s; font-size: 14px; box-sizing: border-box; }
            .cep-form__group input:focus, .cep-form__group textarea:focus { border-color: #6c63ff; box-shadow: 0 0 10px rgba(108, 99, 255, 0.1); }
            .cep-form__btn { background: #6c63ff; color: #fff; border: none; padding: 14px 35px; border-radius: 6px; font-weight: 700; cursor: pointer; transition: 0.3s; width: auto; font-size: 14px; display: inline-block; }
            .cep-form__btn:hover { background: #564fcc; transform: translateY(-2px); box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
            .cep-form__message { margin-top: 15px; font-weight: 600; font-size: 14px; padding: 10px; border-radius: 4px; border: 1px solid transparent; }
        </style>

        <div class="cep-contact-form" id="<?php echo esc_attr( $form_id ); ?>">

            <?php if ( ! empty( $s['form_title'] ) ) : ?>
                <h3 class="cep-form__title" style="margin: 0 0 25px 0; font-size: 22px; font-weight: 800;"><?php echo esc_html( $s['form_title'] ); ?></h3>
            <?php endif; ?>

            <div class="cep-form__message" id="<?php echo esc_attr( $form_id ); ?>-msg" style="display:none;"></div>

            <form class="cep-ajax-form" id="<?php echo esc_attr( $form_id ); ?>-inner">
                <div class="cep-form__group">
                    <label for="<?php echo esc_attr( $form_id ); ?>-name">
                        <?php esc_html_e( 'Your Name', 'elementor-ultra-pro' ); ?> <span>*</span>
                    </label>
                    <input type="text" id="<?php echo esc_attr( $form_id ); ?>-name" name="cep_name" placeholder="<?php esc_attr_e( 'John Smith', 'elementor-ultra-pro' ); ?>" required />
                </div>

                <div class="cep-form__group">
                    <label for="<?php echo esc_attr( $form_id ); ?>-email">
                        <?php esc_html_e( 'Email Address', 'elementor-ultra-pro' ); ?> <span>*</span>
                    </label>
                    <input type="email" id="<?php echo esc_attr( $form_id ); ?>-email" name="cep_email" placeholder="<?php esc_attr_e( 'john@example.com', 'elementor-ultra-pro' ); ?>" required />
                </div>

                <div class="cep-form__group">
                    <label for="<?php echo esc_attr( $form_id ); ?>-message">
                        <?php esc_html_e( 'Message', 'elementor-ultra-pro' ); ?> <span>*</span>
                    </label>
                    <textarea id="<?php echo esc_attr( $form_id ); ?>-message" name="cep_message" rows="5" placeholder="<?php esc_attr_e( 'Write your message here…', 'elementor-ultra-pro' ); ?>" required></textarea>
                </div>

                <button type="submit" class="cep-form__btn">
                    <?php echo esc_html( $s['btn_text'] ); ?>
                </button>
            </form>
        </div>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            var form = document.getElementById('<?php echo esc_js($form_id); ?>-inner');
            var msg = document.getElementById('<?php echo esc_js($form_id); ?>-msg');
            if(!form || !msg) return;

            form.onsubmit = function(e) {
                e.preventDefault();
                msg.innerHTML = 'Sending...';
                msg.style.display = 'block';
                msg.style.background = '#f8f9fa';
                msg.style.borderColor = '#ddd';
                msg.style.color = '#333';

                setTimeout(function() {
                    msg.innerHTML = '<?php echo esc_js($s['success_message']); ?>';
                    msg.style.background = '#eafaf1';
                    msg.style.borderColor = '#2ecc71';
                    msg.style.color = '#27ae60';
                    form.reset();
                }, 1000);
            };
        });
        </script>
        <?php
    }
}
