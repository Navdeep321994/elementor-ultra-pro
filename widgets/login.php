<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_login extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_login'; }
    public function get_title() { return __( 'Login Form', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-lock-user'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Login Form', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'show_labels', [
            'label'   => __( 'Labels', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ] );

        $this->add_control( 'redirect_url', [
            'label'   => __( 'Redirect URL', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::URL,
            'default' => [ 'url' => home_url() ],
            'placeholder' => __( 'https://your-page.com', 'elementor-ultra-pro' ),
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_section', [
            'label' => __( 'Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'form_bg', [
            'label'     => __( 'Form Background', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .cep-login-wrapper' => 'background-color: {{VALUE}};' ],
        ] );

        $this->add_control( 'btn_color', [
            'label'     => __( 'Button Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#6c63ff',
            'selectors' => [ '{{WRAPPER}} .cep-login-wrapper input[type="submit"]' => 'background-color: {{VALUE}};' ],
        ] );

        $this->add_group_control( \Elementor\Group_Control_Box_Shadow::get_type(), [
            'name'     => 'form_shadow',
            'selector' => '{{WRAPPER}} .cep-login-wrapper',
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        if ( is_user_logged_in() && ! \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
            $user = wp_get_current_user();
            echo '<div class="cep-login-wrapper" style="text-align:center; padding:30px; border:1px solid #eee;">';
            echo '<p>Logged in as <strong>' . esc_html($user->display_name) . '</strong>.</p>';
            echo '<a href="' . wp_logout_url( get_permalink() ) . '" style="color:#6c63ff;">Logout</a>';
            echo '</div>';
            return;
        }
        
        $settings = $this->get_settings_for_display();
        $redirect = ! empty( $settings['redirect_url']['url'] ) ? esc_url( $settings['redirect_url']['url'] ) : home_url();

        echo '<div class="cep-login-wrapper" style="width:100%; max-width:400px; margin:0 auto; padding:30px; border:1px solid #eee; border-radius:8px; box-shadow:0 10px 40px rgba(0,0,0,0.05);">';
        
        $args = [
            'echo'           => true,
            'redirect'       => $redirect,
            'form_id'        => 'cep-login-form',
            'label_username' => $settings['show_labels'] === 'yes' ? __( 'Username or Email Address', 'elementor-ultra-pro' ) : '',
            'label_password' => $settings['show_labels'] === 'yes' ? __( 'Password', 'elementor-ultra-pro' ) : '',
            'label_remember' => __( 'Remember Me', 'elementor-ultra-pro' ),
            'label_log_in'   => __( 'Log In', 'elementor-ultra-pro' ),
            'remember'       => true,
            'value_remember' => true,
        ];

        ?>
        <style>
            .cep-login-wrapper label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; color: #333; }
            .cep-login-wrapper input[type="text"], .cep-login-wrapper input[type="password"] { border: 1px solid #ddd; padding: 12px; border-radius: 4px; width: 100%; box-sizing: border-box; margin-bottom: 20px; outline: none; transition: 0.3s; }
            .cep-login-wrapper input:focus { border-color: #6c63ff; }
            .cep-login-wrapper input[type="submit"] { background: #6c63ff; color: #fff; border: none; padding: 12px 30px; border-radius: 4px; font-weight: 700; cursor: pointer; width: 100%; transition: 0.3s; }
            .cep-login-wrapper input[type="submit"]:hover { background: #564fcc; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
            .cep-login-wrapper .login-remember { display: flex; align-items: center; gap: 8px; margin-bottom: 20px; }
            .cep-login-wrapper .login-remember label { margin-bottom: 0; font-weight: normal; font-size: 13px; }
        </style>
        <?php
        wp_login_form( $args );
        echo '</div>';
    }
}
