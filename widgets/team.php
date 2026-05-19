<?php
/**
 * CEP Team Members Widget.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_team extends \Elementor\Widget_Base {
    public function get_name()       { return 'cep_team'; }
    public function get_title()      { return esc_html__( 'Team Members', 'elementor-ultra-pro' ); }
    public function get_icon()       { return 'eicon-person'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    public function get_keywords()   { return [ 'team','members','staff','people','cep' ]; }

    protected function register_controls() {
        $this->start_controls_section( 'content', [ 'label' => __( 'Team Members', 'elementor-ultra-pro' ) ] );

        $repeater = new \Elementor\Repeater();
        $repeater->add_control( 'photo',   [ 'label' => __('Photo','elementor-ultra-pro'), 'type' => \Elementor\Controls_Manager::MEDIA , 'dynamic' => [ 'active' => true ], ] );
        $repeater->add_control( 'name',    [ 'label' => __('Name','elementor-ultra-pro'),  'type' => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ],  'default' => 'Jane Doe' ] );
        $repeater->add_control( 'role',    [ 'label' => __('Role','elementor-ultra-pro'),  'type' => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ],  'default' => 'Lead Designer' ] );
        $repeater->add_control( 'bio',     [ 'label' => __('Bio','elementor-ultra-pro'),   'type' => \Elementor\Controls_Manager::TEXTAREA, 'dynamic' => [ 'active' => true ], 'default' => 'Passionate about creating beautiful user experiences.' ] );
        $repeater->add_control( 'link_twitter',  [ 'label' => 'Twitter',  'type' => \Elementor\Controls_Manager::URL , 'dynamic' => [ 'active' => true ], ] );
        $repeater->add_control( 'link_linkedin', [ 'label' => 'LinkedIn', 'type' => \Elementor\Controls_Manager::URL , 'dynamic' => [ 'active' => true ], ] );
        $repeater->add_control( 'link_github',   [ 'label' => 'GitHub',   'type' => \Elementor\Controls_Manager::URL , 'dynamic' => [ 'active' => true ], ] );
        $repeater->add_control( 'link_website',  [ 'label' => 'Website',  'type' => \Elementor\Controls_Manager::URL , 'dynamic' => [ 'active' => true ], ] );

        $this->add_control( 'members', [
            'label'       => __( 'Members', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $repeater->get_controls(),
            'default'     => [
                [ 'name'=>'Alice Johnson','role'=>'CEO & Founder',   'bio'=>'Visionary leader with 10+ years in tech.' ],
                [ 'name'=>'Mark Davis',   'role'=>'Lead Developer',  'bio'=>'Full-stack developer and open-source advocate.' ],
                [ 'name'=>'Sara Kim',     'role'=>'UX Designer',     'bio'=>'Crafting pixel-perfect designs since 2015.' ],
            ],
            'title_field' => '{{{ name }}}',
        ] );

        $this->add_control( 'columns', [
            'label'   => __( 'Columns', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => '3',
            'options' => [ '2'=>'2','3'=>'3','4'=>'4' ],
        ] );

        $this->add_control( 'card_style', [
            'label'   => __( 'Card Style', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'card',
            'options' => [ 'card'=>__('Card','elementor-ultra-pro'),'minimal'=>__('Minimal','elementor-ultra-pro') ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style', [ 'label' => __('Style','elementor-ultra-pro'), 'tab' => \Elementor\Controls_Manager::TAB_STYLE ] );
        $this->add_control( 'role_color', [
            'label'     => __('Role Color','elementor-ultra-pro'),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'var(--cep-primary,#6c63ff)',
            'selectors' => [ '{{WRAPPER}} .cep-team__role' => 'color: {{VALUE}}' ],
        ] );
        $this->add_control( 'social_color', [
            'label'     => __('Social Icon Color','elementor-ultra-pro'),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'var(--cep-primary,#6c63ff)',
            'selectors' => [ '{{WRAPPER}} .cep-team__social a' => 'color: {{VALUE}}' ],
        ] );
        $this->end_controls_section();
    }

    protected function render() {
        $s       = $this->get_settings_for_display();
        $cols    = intval( $s['columns'] ?? 3 );
        $cstyle  = $s['card_style'] ?? 'card';
        $socials = [ 'twitter'=>'fab fa-twitter','linkedin'=>'fab fa-linkedin','github'=>'fab fa-github','website'=>'fas fa-globe' ];
        ?>
        <div class="cep-team cep-team--<?php echo esc_attr($cstyle); ?>" style="--cep-cols:<?php echo $cols; ?>;">
            <?php foreach ( $s['members'] as $m ) :
                $photo = $m['photo']['url'] ?? '';
                ?>
                <div class="cep-team__card">
                    <div class="cep-team__photo-wrap">
                        <?php if ($photo) : ?>
                            <img src="<?php echo esc_url($photo); ?>" alt="<?php echo esc_attr($m['name']); ?>" class="cep-team__photo" loading="lazy" />
                        <?php else : ?>
                            <div class="cep-team__photo cep-team__photo--placeholder">
                                <?php echo esc_html( mb_substr($m['name'],0,1) ); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="cep-team__info">
                        <h3 class="cep-team__name"><?php echo esc_html($m['name']); ?></h3>
                        <p class="cep-team__role"><?php echo esc_html($m['role']); ?></p>
                        <?php if (!empty($m['bio'])) : ?>
                            <p class="cep-team__bio"><?php echo esc_html($m['bio']); ?></p>
                        <?php endif; ?>
                        <div class="cep-team__social">
                            <?php foreach ($socials as $key=>$icon) :
                                $link = $m['link_'.$key]['url'] ?? '';
                                if (!$link) continue; ?>
                                <a href="<?php echo esc_url($link); ?>" target="_blank" rel="noopener noreferrer" title="<?php echo esc_attr(ucfirst($key)); ?>">
                                    <i class="<?php echo esc_attr($icon); ?>"></i>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
    }
}
