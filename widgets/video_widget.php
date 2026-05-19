<?php
/**
 * CEP Video Widget – self-hosted or YouTube/Vimeo with poster, play button & lightbox.
 */
if ( ! defined('ABSPATH') ) exit;

class CEP_video_widget extends \Elementor\Widget_Base {
    public function get_name()       { return 'cep_video_widget'; }
    public function get_title()      { return __('Video','elementor-ultra-pro'); }
    public function get_icon()       { return 'eicon-youtube'; }
    public function get_categories() { return ['elementor-ultra-pro']; }
    public function get_keywords()   { return ['video','youtube','vimeo','embed','cep']; }

    protected function register_controls() {
        $this->start_controls_section('content', ['label'=>__('Video','elementor-ultra-pro')]);
        $this->add_control('video_type', ['label'=>__('Source','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::SELECT,'default'=>'youtube','options'=>['youtube'=>'YouTube','vimeo'=>'Vimeo','self'=>__('Self-Hosted','elementor-ultra-pro')]]);
        $this->add_control('youtube_url', ['label'=>__('YouTube URL','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 'default'=>'https://www.youtube.com/watch?v=dQw4w9WgXcQ','placeholder'=>'https://www.youtube.com/watch?v=...','condition'=>['video_type'=>'youtube'],'dynamic'=>['active'=>true]]);
        $this->add_control('vimeo_url', ['label'=>__('Vimeo URL','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 'placeholder'=>'https://vimeo.com/...','condition'=>['video_type'=>'vimeo'],'dynamic'=>['active'=>true]]);
        $this->add_control('self_url', ['label'=>__('Video File URL','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::MEDIA, 'dynamic' => [ 'active' => true ], 'media_type'=>['video'],'condition'=>['video_type'=>'self']]);
        $this->add_control('poster', ['label'=>__('Poster / Thumbnail','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::MEDIA, 'dynamic' => [ 'active' => true ], ]);
        $this->add_control('play_on_click', ['label'=>__('Play Mode','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::SELECT,'default'=>'inline','options'=>['inline'=>__('Inline (embed in place)','elementor-ultra-pro'),'lightbox'=>__('Lightbox','elementor-ultra-pro')]]);
        $this->add_control('autoplay', ['label'=>__('Autoplay (inline)','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::SWITCHER,'return_value'=>'yes','condition'=>['play_on_click'=>'inline']]);
        $this->add_control('muted', ['label'=>__('Muted','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'yes','condition'=>['play_on_click'=>'inline']]);
        $this->add_control('loop', ['label'=>__('Loop','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::SWITCHER,'return_value'=>'yes']);
        $this->add_control('aspect_ratio', ['label'=>__('Aspect Ratio','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::SELECT,'default'=>'16-9','options'=>['16-9'=>'16:9','4-3'=>'4:3','1-1'=>'1:1','9-16'=>'9:16']]);
        $this->end_controls_section();

        $this->start_controls_section('style', ['label'=>__('Style','elementor-ultra-pro'),'tab'=>\Elementor\Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('play_icon_size', ['label'=>__('Play Icon Size (px)','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::SLIDER,'range'=>['px'=>['min'=>30,'max'=>120]],'default'=>['size'=>64],'selectors'=>['{{WRAPPER}} .cep-video__play'=>'width:{{SIZE}}px;height:{{SIZE}}px;font-size:calc({{SIZE}}px * 0.4)']]);
        $this->add_control('play_icon_color', ['label'=>__('Play Icon Color','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 'default'=>'#ffffff','selectors'=>['{{WRAPPER}} .cep-video__play'=>'color:{{VALUE}}']]);
        $this->add_control('play_bg_color', ['label'=>__('Play Button BG','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 'default'=>'var(--cep-primary,#6c63ff)','selectors'=>['{{WRAPPER}} .cep-video__play'=>'background:{{VALUE}}']]);
        $this->add_control('overlay_color', ['label'=>__('Overlay Color','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 'default'=>'rgba(0,0,0,0.25)','selectors'=>['{{WRAPPER}} .cep-video__overlay'=>'background:{{VALUE}}']]);
        $this->add_responsive_control('border_radius', ['label'=>__('Border Radius (px)','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>40]],'default'=>['size'=>12],'selectors'=>['{{WRAPPER}} .cep-video-wrap'=>'border-radius:{{SIZE}}px;overflow:hidden']]);
        $this->end_controls_section();
    }

    private function get_embed_url( $s ) {
        $type = $s['video_type'];
        $auto  = $s['autoplay']==='yes' ? 1 : 0;
        $loop  = $s['loop']==='yes' ? 1 : 0;
        $muted = $s['muted']==='yes' ? 1 : 0;

        if ($type==='youtube') {
            preg_match('/(?:v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $s['youtube_url']??'', $m);
            $vid = $m[1] ?? '';
            return $vid ? "https://www.youtube.com/embed/{$vid}?autoplay={$auto}&loop={$loop}&mute={$muted}&rel=0&enablejsapi=1" : '';
        }
        if ($type==='vimeo') {
            preg_match('/vimeo\.com\/(\d+)/', $s['vimeo_url']??'', $m);
            $vid = $m[1] ?? '';
            return $vid ? "https://player.vimeo.com/video/{$vid}?autoplay={$auto}&loop={$loop}&muted={$muted}" : '';
        }
        return $s['self_url']['url'] ?? '';
    }

    protected function render() {
        $s      = $this->get_settings_for_display();
        $ratio  = str_replace('-','/',$s['aspect_ratio']??'16-9');
        $embed  = $this->get_embed_url($s);
        $poster = $s['poster']['url'] ?? '';
        $mode   = $s['play_on_click'] ?? 'inline';
        $type   = $s['video_type'] ?? 'youtube';
        $is_self= $type === 'self';
        ?>
        <div class="cep-video-wrap" data-mode="<?php echo esc_attr($mode); ?>" data-embed="<?php echo esc_attr($embed); ?>" data-type="<?php echo esc_attr($type); ?>">
            <div class="cep-video__ratio" style="aspect-ratio:<?php echo esc_attr($ratio); ?>;">
                <?php if ($poster) : ?>
                    <img src="<?php echo esc_url($poster); ?>" class="cep-video__poster" alt="<?php esc_attr_e('Video poster','elementor-ultra-pro'); ?>" loading="lazy" />
                <?php endif; ?>
                <div class="cep-video__overlay"></div>
                <button class="cep-video__play" aria-label="<?php esc_attr_e('Play video','elementor-ultra-pro'); ?>">
                    <i class="fas fa-play"></i>
                </button>
                <?php if ($mode==='inline' && !$poster && $is_self && $embed) : ?>
                    <video class="cep-video__player" src="<?php echo esc_url($embed); ?>" <?php echo $s['autoplay']==='yes'?'autoplay':''; ?> <?php echo $s['muted']==='yes'?'muted':''; ?> <?php echo $s['loop']==='yes'?'loop':''; ?> playsinline controls></video>
                <?php endif; ?>
            </div>
            <!-- Video lightbox container -->
            <div class="cep-video-lightbox" style="display:none;">
                <div class="cep-lightbox__backdrop"></div>
                <div class="cep-video-lightbox__inner">
                    <button class="cep-lightbox__close"><i class="fas fa-times"></i></button>
                    <div class="cep-video-lightbox__frame"></div>
                </div>
            </div>
        </div>
        <?php
    }
}
