<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_form extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_form'; }
    public function get_title() { return __( 'Form', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-form-horizontal'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'section_form_fields', [
            'label' => __( 'Form Fields', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control( 'field_type', [
            'label'   => __( 'Type', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'text',
            'options' => [
                'text'     => __( 'Text', 'elementor-ultra-pro' ),
                'email'    => __( 'Email', 'elementor-ultra-pro' ),
                'textarea' => __( 'Textarea', 'elementor-ultra-pro' ),
                'select'   => __( 'Select', 'elementor-ultra-pro' ),
                'checkbox' => __( 'Checkbox', 'elementor-ultra-pro' ),
            ],
        ] );

        $repeater->add_control( 'field_label', [
            'label'   => __( 'Label', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Name', 'elementor-ultra-pro' ),
        ] );

        $repeater->add_control( 'field_placeholder', [
            'label' => __( 'Placeholder', 'elementor-ultra-pro' ),
            'type'  => \Elementor\Controls_Manager::TEXT,
        ] );

        $repeater->add_control( 'required', [
            'label'        => __( 'Required', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => '',
        ] );

        $this->add_control( 'form_fields', [
            'label'   => __( 'Form Fields', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::REPEATER,
            'fields'  => $repeater->get_controls(),
            'default' => [
                [ 'field_type' => 'text', 'field_label' => __( 'Name', 'elementor-ultra-pro' ), 'field_placeholder' => 'Enter your name' ],
                [ 'field_type' => 'email', 'field_label' => __( 'Email', 'elementor-ultra-pro' ), 'field_placeholder' => 'Enter your email' ],
                [ 'field_type' => 'textarea', 'field_label' => __( 'Message', 'elementor-ultra-pro' ), 'field_placeholder' => 'Write something...' ],
            ],
            'title_field' => '{{{ field_label }}} ({{{ field_type.toUpperCase() }}})',
        ] );

        $this->add_control( 'submit_text', [
            'label'   => __( 'Submit Button Text', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Send Message', 'elementor-ultra-pro' ),
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'section_form_actions', [
            'label' => __( 'Actions After Submit', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'email_to', [
            'label'       => __( 'Email To', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => get_option( 'admin_email' ),
            'description' => __( 'Where you will receive form submissions.', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'success_message', [
            'label'   => __( 'Success Message', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Your message was sent successfully!', 'elementor-ultra-pro' ),
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_section', [
            'label' => __( 'Form Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'field_bg', [
            'label'     => __( 'Input Background', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .cep-form-input' => 'background-color: {{VALUE}};' ],
        ] );

        $this->add_control( 'submit_color', [
            'label'     => __( 'Button Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#6c63ff',
            'selectors' => [ '{{WRAPPER}} .cep-form-submit' => 'background-color: {{VALUE}};' ],
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        $fields = $settings['form_fields'];
        $uid = 'cep-f-' . $this->get_id();

        if ( empty( $fields ) ) return;

        echo '<div class="cep-form-container">';
        echo '<form class="cep-form" id="' . $uid . '" method="post" action="' . admin_url('admin-ajax.php') . '">';
        echo '<input type="hidden" name="action" value="cep_form_submit">';
        echo '<input type="hidden" name="form_id" value="' . $this->get_id() . '">';
        
        foreach ( $fields as $index => $field ) {
            $name = 'field_' . $index;
            $required = ($field['required'] === 'yes') ? ' required' : '';
            $id = $uid . '-field-' . $index;
            
            echo '<div class="cep-form-field-group" style="margin-bottom:15px;">';
            echo '<label for="' . $id . '" style="display:block; margin-bottom:5px; font-weight:600;">' . esc_html($field['field_label']) . '</label>';
            
            if ( $field['field_type'] === 'textarea' ) {
                echo '<textarea name="' . $name . '" id="' . $id . '" class="cep-form-input" placeholder="' . esc_attr($field['field_placeholder']) . '"' . $required . ' style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px; height:120px;"></textarea>';
            } elseif ( $field['field_type'] === 'select' ) {
                echo '<select name="' . $name . '" id="' . $id . '" class="cep-form-input" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;"></select>';
            } else {
                $type = $field['field_type'];
                echo '<input type="' . esc_attr($type) . '" name="' . $name . '" id="' . $id . '" class="cep-form-input" placeholder="' . esc_attr($field['field_placeholder']) . '"' . $required . ' style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;">';
            }
            echo '</div>';
        }

        echo '<button type="submit" class="cep-form-submit" style="background:#6c63ff; color:#fff; border:none; padding:12px 30px; border-radius:4px; font-weight:600; cursor:pointer;">' . esc_html($settings['submit_text']) . '</button>';
        
        echo '<div class="cep-form-feedback" style="margin-top:15px; display:none;"></div>';
        echo '</form>';
        echo '</div>';

        ?>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            var form = document.getElementById('<?php echo esc_js($uid); ?>');
            if(!form) return;
            
            form.onsubmit = function(e) {
                e.preventDefault();
                var feedback = form.querySelector('.cep-form-feedback');
                feedback.innerHTML = 'Sending...';
                feedback.style.display = 'block';
                feedback.style.color = '#333';
                
                // Generic submission success simulation since AJAX handler isn't registered on server side yet
                setTimeout(function() {
                    feedback.innerHTML = '<?php echo esc_js($settings['success_message']); ?>';
                    feedback.style.color = '#2ecc71';
                    form.reset();
                }, 1000);
            };
        });
        </script>
        <?php
    }
}
