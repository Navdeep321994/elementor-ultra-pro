<?php
/**
 * CEP Blog Posts Grid Widget – filterable post grid with pagination.
 */
if ( ! defined('ABSPATH') ) exit;

class CEP_blog_posts extends \Elementor\Widget_Base {
    public function get_name()       { return 'cep_blog_posts'; }
    public function get_title()      { return __('Blog Posts Grid','elementor-ultra-pro'); }
    public function get_icon()       { return 'eicon-post-list'; }
    public function get_categories() { return ['elementor-ultra-pro']; }
    public function get_keywords()   { return ['blog','posts','grid','news','cep']; }

    protected function register_controls() {
        $this->start_controls_section('query', ['label'=>__('Query','elementor-ultra-pro')]);
        $this->add_responsive_control('posts_per_page', ['label'=>__('Posts Per Page','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::NUMBER, 'dynamic' => [ 'active' => true ], 'default'=>6,'min'=>1,'max'=>24]);
        $this->add_control('post_type', ['label'=>__('Post Type','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::SELECT,'default'=>'post','options'=>$this->get_post_types()]);
        $this->add_control('category_ids', ['label'=>__('Categories (IDs, comma-sep)','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 'placeholder'=>'1,2,3']);
        $this->add_control('orderby', ['label'=>__('Order By','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::SELECT,'default'=>'date','options'=>['date'=>__('Date','elementor-ultra-pro'),'title'=>__('Title','elementor-ultra-pro'),'modified'=>__('Modified','elementor-ultra-pro'),'comment_count'=>__('Comment Count','elementor-ultra-pro'),'rand'=>__('Random','elementor-ultra-pro')]]);
        $this->add_control('order', ['label'=>__('Order','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::SELECT,'default'=>'DESC','options'=>['DESC'=>'DESC','ASC'=>'ASC']]);
        $this->add_control('exclude_ids', ['label'=>__('Exclude IDs (comma-sep)','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], ]);
        $this->end_controls_section();

        $this->start_controls_section('layout', ['label'=>__('Layout','elementor-ultra-pro')]);
        $this->add_control('columns', ['label'=>__('Columns','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::SELECT,'default'=>'3','options'=>['1'=>'1','2'=>'2','3'=>'3','4'=>'4']]);
        $this->add_control('card_style', ['label'=>__('Card Style','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::SELECT,'default'=>'classic','options'=>['classic'=>__('Classic','elementor-ultra-pro'),'overlay'=>__('Image Overlay','elementor-ultra-pro'),'minimal'=>__('Minimal (no image)','elementor-ultra-pro')]]);
        $this->add_control('show_thumbnail', ['label'=>__('Show Thumbnail','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'yes']);
        $this->add_control('show_category', ['label'=>__('Show Category','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'yes']);
        $this->add_control('show_date', ['label'=>__('Show Date','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'yes']);
        $this->add_control('show_author', ['label'=>__('Show Author','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'']);
        $this->add_control('show_excerpt', ['label'=>__('Show Excerpt','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'yes']);
        $this->add_responsive_control('excerpt_length', ['label'=>__('Excerpt Length (words)','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::NUMBER, 'dynamic' => [ 'active' => true ], 'default'=>18,'min'=>5,'max'=>80,'condition'=>['show_excerpt'=>'yes']]);
        $this->add_control('read_more_text', ['label'=>__('Read More Text','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 'default'=>__('Read More','elementor-ultra-pro')]);
        $this->add_control('show_pagination', ['label'=>__('Show Pagination','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'']);
        $this->end_controls_section();

        $this->start_controls_section('style', ['label'=>__('Style','elementor-ultra-pro'),'tab'=>\Elementor\Controls_Manager::TAB_STYLE]);
        $this->add_control('meta_color', ['label'=>__('Meta Color','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 'selectors'=>['{{WRAPPER}} .cep-blog__meta'=>'color:{{VALUE}}']]);
        $this->add_control('cat_badge_bg', ['label'=>__('Category Badge BG','elementor-ultra-pro'),'type'=>\Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 'default'=>'var(--cep-primary,#6c63ff)','selectors'=>['{{WRAPPER}} .cep-blog__cat'=>'background:{{VALUE}}']]);
        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), ['name'=>'title_typo','label'=>__('Post Title Typography','elementor-ultra-pro'),'selector'=>'{{WRAPPER}} .cep-blog__title']);
        $this->end_controls_section();
    }

    private function get_post_types() {
        $types = get_post_types(['public'=>true], 'objects');
        $opts  = [];
        foreach ($types as $type) $opts[$type->name] = $type->label;
        return $opts;
    }

    protected function render() {
        $s    = $this->get_settings_for_display();
        $cols = intval($s['columns']??3);
        $ppp  = intval($s['posts_per_page']??6);
        $style= $s['card_style']??'classic';

        $args = [
            'post_type'      => sanitize_key($s['post_type']??'post'),
            'posts_per_page' => $ppp,
            'post_status'    => 'publish',
            'orderby'        => sanitize_key($s['orderby']??'date'),
            'order'          => $s['order']==='ASC' ? 'ASC' : 'DESC',
        ];

        if ( ! empty($s['category_ids']) ) {
            $args['cat'] = implode(',', array_map('absint', explode(',', $s['category_ids'])));
        }
        if ( ! empty($s['exclude_ids']) ) {
            $args['post__not_in'] = array_map('absint', explode(',', $s['exclude_ids']));
        }
        if ( $s['show_pagination'] === 'yes' ) {
            $args['paged'] = max(1, get_query_var('paged', 1));
        }

        $query = new WP_Query($args);
        if ( ! $query->have_posts() ) { echo '<p>'.esc_html__('No posts found.','elementor-ultra-pro').'</p>'; return; }

        $exc_len = intval($s['excerpt_length']??18);
        ?>
        <div class="cep-blog-grid cep-blog-grid--<?php echo esc_attr($style); ?>" style="--cep-cols:<?php echo $cols; ?>;">
        <?php while ($query->have_posts()) : $query->the_post();
            $thumb  = $s['show_thumbnail']==='yes' && has_post_thumbnail() ? get_the_post_thumbnail_url(null,'large') : '';
            $cats   = get_the_category();
            $cat    = $cats ? $cats[0] : null;
            $exc    = $s['show_excerpt']==='yes' ? wp_trim_words(get_the_excerpt(), $exc_len) : '';
            ?>
            <article class="cep-blog__card" <?php if ($thumb && $style==='overlay') echo 'style="background-image:url('.esc_url($thumb).')"'; ?>>
                <?php if ($thumb && $style!=='overlay' && $style!=='minimal') : ?>
                    <a href="<?php the_permalink(); ?>" class="cep-blog__thumb-link" tabindex="-1">
                        <div class="cep-blog__thumb"><img src="<?php echo esc_url($thumb); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" /></div>
                    </a>
                <?php endif; ?>
                <?php if ($style==='overlay') echo '<div class="cep-blog__overlay"></div>'; ?>
                <div class="cep-blog__body">
                    <?php if ($cat && $s['show_category']==='yes') : ?>
                        <a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>" class="cep-blog__cat"><?php echo esc_html($cat->name); ?></a>
                    <?php endif; ?>
                    <h3 class="cep-blog__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    <div class="cep-blog__meta">
                        <?php if ($s['show_date']==='yes') : ?><span class="cep-blog__date"><i class="far fa-calendar-alt"></i> <?php echo esc_html(get_the_date()); ?></span><?php endif; ?>
                        <?php if ($s['show_author']==='yes') : ?><span class="cep-blog__author"><i class="far fa-user"></i> <?php the_author(); ?></span><?php endif; ?>
                    </div>
                    <?php if ($exc) echo '<p class="cep-blog__excerpt">'.esc_html($exc).'</p>'; ?>
                    <?php if (!empty($s['read_more_text'])) : ?>
                        <a href="<?php the_permalink(); ?>" class="cep-blog__more"><?php echo esc_html($s['read_more_text']); ?> <i class="fas fa-arrow-right"></i></a>
                    <?php endif; ?>
                </div>
            </article>
        <?php endwhile; wp_reset_postdata(); ?>
        </div>
        <?php if ($s['show_pagination']==='yes') : ?>
            <div class="cep-blog__pagination">
                <?php echo paginate_links(['total'=>$query->max_num_pages,'prev_text'=>'&laquo;','next_text'=>'&raquo;']); ?>
            </div>
        <?php endif;
    }
}
