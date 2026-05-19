<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_post_comments extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_post_comments'; }
    public function get_title() { return __( 'Post Comments', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-post-comments'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Post Comments', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'skin', [
            'label'   => __( 'Skin', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'classic',
            'options' => [
                'classic' => __( 'Classic', 'elementor-ultra-pro' ),
                'modern'  => __( 'Modern (Bubble)', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style_section', [
            'label' => __( 'Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'bg_color', [
            'label'     => __( 'Background Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .cep-post-comments-wrapper' => 'background-color: {{VALUE}};' ],
        ] );

        $this->add_responsive_control( 'padding', [
            'label'      => __( 'Padding', 'elementor-ultra-pro' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%', 'em' ],
            'selectors'  => [ '{{WRAPPER}} .cep-post-comments-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ] );

        $this->end_controls_section();
    }
    
    protected function render() {
        if ( ! comments_open() && ! get_comments_number() ) return;

        echo '<div class="cep-post-comments-wrapper" style="width:100%;">';
        
        // Elementor Pro native behavior for comments loading
        if ( is_singular() ) {
            ?>
            <style>
                #commentform { display: grid; gap: 15px; }
                #commentform p { margin: 0; }
                #commentform input[type="text"], #commentform input[type="email"], #commentform textarea { width: 100%; padding: 12px; border: 1px solid #eee; border-radius: 4px; box-sizing: border-box; }
                #commentform input[type="submit"] { background: #6c63ff; color: #fff; border: none; padding: 12px 30px; border-radius: 4px; cursor: pointer; font-weight: 600; transition: 0.3s; }
                #commentform input[type="submit"]:hover { background: #564fcc; }
                .comment-list { list-style: none; padding: 0; margin: 30px 0; }
                .comment-list .comment { margin-bottom: 25px; border-bottom: 1px solid #f4f4f4; padding-bottom: 25px; }
                .comment-meta { margin-bottom: 15px; font-weight: bold; display: flex; align-items: center; gap: 10px; }
                .comment-author img { border-radius: 50%; }
                .reply { margin-top: 10px; }
                .reply a { color: #6c63ff; text-decoration: none; font-weight: 600; font-size: 14px; }
            </style>
            <?php
            comments_template();
        } else {
            echo '<div style="text-align:center; padding:20px; color:#aaa;">Post Comments are available on singular pages.</div>';
        }
        
        echo '</div>';
    }
}
