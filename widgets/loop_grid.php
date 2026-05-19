<?php
if (!defined('ABSPATH'))
    exit;

class CEP_loop_grid extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'cep_loop_grid';
    }
    public function get_title()
    {
        return __('Advanced AJAX Loop Grid', 'elementor-ultra-pro');
    }
    public function get_icon()
    {
        return 'eicon-loop-grid';
    }
    public function get_categories()
    {
        return ['elementor-ultra-pro'];
    }

    public static function build_query_args($settings, $page = 1)
    {
        $args = [
            'post_type' => $settings['post_type'] ?? 'post',
            'posts_per_page' => isset($settings['posts_per_page']) ? intval($settings['posts_per_page']) : 6,
            'paged' => max(1, $page),
            'post_status' => 'publish',
        ];
        if (!empty($settings['taxonomy_name']) && !empty($settings['taxonomy_terms'])) {
            $terms = array_filter(array_map('trim', explode(',', $settings['taxonomy_terms'])));
            if (!empty($terms)) {
                $args['tax_query'] = [
                    [
                        'taxonomy' => sanitize_text_field($settings['taxonomy_name']),
                        'field' => 'slug',
                        'terms' => $terms,
                    ]
                ];
            }
        }
        return $args;
    }

    public static function render_post_item($settings)
    {
        $btn_text = !empty($settings['button_text']) ? $settings['button_text'] : __('Read More', 'elementor-ultra-pro');
        ?>
        <div class="cep-lg-item" role="article">
            <div class="cep-lg-item-inner">
                <?php if (has_post_thumbnail()): ?>
                    <a href="<?php echo esc_url(get_permalink()); ?>" class="cep-lg-thumb-link">
                        <div class="cep-lg-thumb"
                            style="background-image: url('<?php echo get_the_post_thumbnail_url(get_the_ID(), 'medium_large'); ?>');">
                        </div>
                    </a>
                <?php endif; ?>
                <div class="cep-lg-content">
                    <h3 class="cep-lg-title"><a
                            href="<?php echo esc_url(get_permalink()); ?>"><?php echo get_the_title(); ?></a></h3>
                    <div class="cep-lg-desc"><?php echo wp_trim_words(get_the_excerpt(), 20); ?></div>
                    <a href="<?php echo esc_url(get_permalink()); ?>" class="cep-lg-btn"><?php echo esc_html($btn_text); ?></a>
                </div>
            </div>
        </div>
        <?php
    }

    public static function render_pagination_html($max_pages, $current_page, $settings)
    {
        if ($max_pages <= 1)
            return;
        $pag_type = $settings['pagination_type'] ?? 'numbers';
        if ($pag_type === 'none')
            return;
        if ($pag_type === 'load_more') {
            if ($current_page < $max_pages) {
                $load_more_text = !empty($settings['load_more_text']) ? $settings['load_more_text'] : __('Load More', 'elementor-ultra-pro');
                echo '<a href="?paged=' . ($current_page + 1) . '" class="cep-lg-load-more" data-next-page="' . ($current_page + 1) . '">' . esc_html($load_more_text) . '</a>';
            }
            return;
        }

        echo '<nav class="cep-lg-pagination-nav" aria-label="Pagination">';
        if ($current_page > 1) {
            echo '<a href="?paged=' . ($current_page - 1) . '" class="cep-lg-page-btn cep-lg-page-prev" data-page="' . ($current_page - 1) . '">&laquo; ' . __('Prev', 'elementor-ultra-pro') . '</a>';
        }
        if ($pag_type === 'numbers') {
            for ($i = 1; $i <= $max_pages; $i++) {
                $active = ($i === $current_page) ? 'active' : '';
                echo '<a href="?paged=' . $i . '" class="cep-lg-page-btn cep-lg-page-num ' . $active . '" data-page="' . $i . '">' . $i . '</a>';
            }
        }
        if ($current_page < $max_pages) {
            echo '<a href="?paged=' . ($current_page + 1) . '" class="cep-lg-page-btn cep-lg-page-next" data-page="' . ($current_page + 1) . '">' . __('Next', 'elementor-ultra-pro') . ' &raquo;</a>';
        }
        echo '</nav>';
    }

    protected function _register_controls()
    {
        // --- 1. CONTENT: QUERY ---
        $this->start_controls_section('section_query', ['label' => __('Query', 'elementor-ultra-pro')]);
        $post_types = get_post_types(['public' => true], 'objects');
        $pt_options = [];
        foreach ($post_types as $pt)
            $pt_options[$pt->name] = $pt->label;

        $this->add_control('post_type', [
            'label' => __('Post Type', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => $pt_options,
            'default' => 'post',
        ]);
        $this->add_control('taxonomy_name', [
            'label' => __('Taxonomy Name (Optional)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'description' => __('Enter the taxonomy slug e.g. category, post_tag.', 'elementor-ultra-pro'),
        ]);
        $this->add_control('taxonomy_terms', [
            'label' => __('Taxonomy Terms (Slugs)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'description' => __('Comma-separated slug list.', 'elementor-ultra-pro'),
            'condition' => ['taxonomy_name!' => ''],
        ]);
        $this->add_responsive_control('posts_per_page', [
            'label' => __('Posts Per Page', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 6,
        ]);
        $this->end_controls_section();

        // --- 2. CONTENT: LOOP ITEM ---
        $this->start_controls_section('section_item_content', ['label' => __('Item Content', 'elementor-ultra-pro')]);
        $this->add_control('button_text', [
            'label' => __('Button Text', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => __('Read More', 'elementor-ultra-pro'),
        ]);
        $this->end_controls_section();

        // --- 3. CONTENT: PAGINATION ---
        $this->start_controls_section('section_pagination', ['label' => __('Pagination', 'elementor-ultra-pro')]);
        $this->add_control('pagination_type', [
            'label' => __('Pagination Type', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => [
                'none' => __('None', 'elementor-ultra-pro'),
                'numbers' => __('Numbers + Prev/Next', 'elementor-ultra-pro'),
                'next_prev' => __('Prev/Next Only', 'elementor-ultra-pro'),
                'load_more' => __('Load More Button', 'elementor-ultra-pro'),
            ],
            'default' => 'numbers',
        ]);
        $this->add_control('load_more_text', [
            'label' => __('Load More Text', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => __('Load More Posts', 'elementor-ultra-pro'),
            'condition' => ['pagination_type' => 'load_more'],
        ]);
        $this->end_controls_section();

        // --- STYLE: GRID / CARD ---
        $this->start_controls_section('style_grid', ['label' => __('Grid & Box', 'elementor-ultra-pro'), 'tab' => \Elementor\Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('columns', [
            'label' => __('Columns', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => ['1' => '1', '2' => '2', '3' => '3', '4' => '4'],
            'default' => '3',
            'selectors' => ['{{WRAPPER}} .cep-lg-grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);'],
        ]);
        $this->add_responsive_control('gap', [
            'label' => __('Gap', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'selectors' => ['{{WRAPPER}} .cep-lg-grid' => 'gap: {{SIZE}}{{UNIT}};'],
            'default' => ['size' => 20, 'unit' => 'px'],
        ]);
        $this->add_responsive_control('card_min_height', [
            'label' => __('Card Min Height', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => ['px', 'vh'],
            'range' => [
                'px' => ['min' => 100, 'max' => 1000],
                'vh' => ['min' => 10, 'max' => 100],
            ],
            'selectors' => ['{{WRAPPER}} .cep-lg-item-inner' => 'min-height: {{SIZE}}{{UNIT}};'],
        ]);
        $this->start_controls_tabs('card_tabs');

        $this->start_controls_tab('card_normal', ['label' => __('Normal', 'elementor-ultra-pro')]);
        $this->add_control('card_bg', [
            'label' => __('Card Background', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-lg-item-inner' => 'background-color: {{VALUE}};'],
            'default' => '#ffffff',
            'separator' => 'before',
        ]);
        $this->add_group_control(\Elementor\Group_Control_Border::get_type(), [
            'name' => 'card_border',
            'selector' => '{{WRAPPER}} .cep-lg-item-inner',
        ]);
        $this->add_group_control(\Elementor\Group_Control_Box_Shadow::get_type(), [
            'name' => 'card_shadow',
            'selector' => '{{WRAPPER}} .cep-lg-item-inner',
        ]);
        $this->end_controls_tab();

        $this->start_controls_tab('card_hover', ['label' => __('Hover', 'elementor-ultra-pro')]);
        $this->add_control('card_bg_hover', [
            'label' => __('Card Background', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-lg-item-inner:hover' => 'background-color: {{VALUE}};'],
        ]);
        $this->add_group_control(\Elementor\Group_Control_Border::get_type(), [
            'name' => 'card_border_hover',
            'selector' => '{{WRAPPER}} .cep-lg-item-inner:hover',
        ]);
        $this->add_group_control(\Elementor\Group_Control_Box_Shadow::get_type(), [
            'name' => 'card_shadow_hover',
            'selector' => '{{WRAPPER}} .cep-lg-item-inner:hover',
        ]);
        $this->add_responsive_control('card_transform_hover', [
            'label' => __('Hover Translate Y (px)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'range' => ['px' => ['min' => -50, 'max' => 50]],
            'selectors' => ['{{WRAPPER}} .cep-lg-item-inner:hover' => 'transform: translateY({{SIZE}}{{UNIT}});'],
        ]);
        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control('card_radius', [
            'label' => __('Border Radius', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'selectors' => ['{{WRAPPER}} .cep-lg-item-inner' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);
        $this->add_responsive_control('card_padding', [
            'label' => __('Content Padding', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'selectors' => ['{{WRAPPER}} .cep-lg-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);
        $this->add_control('card_custom_css', [
            'label' => __('Custom CSS (.cep-lg-item-inner)', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::CODE,
            'language' => 'css',
            'description' => __('Use "selector" to target the inner post card wrapper.', 'elementor-ultra-pro'),
            'separator' => 'before',
        ]);
        $this->end_controls_section();

        // --- STYLE: IMAGE ---
        $this->start_controls_section('style_image', ['label' => __('Image', 'elementor-ultra-pro'), 'tab' => \Elementor\Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('img_height', [
            'label' => __('Height', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'range' => ['px' => ['min' => 50, 'max' => 800]],
            'selectors' => ['{{WRAPPER}} .cep-lg-thumb' => 'height: {{SIZE}}{{UNIT}};'],
        ]);
        $this->add_responsive_control('img_radius', [
            'label' => __('Border Radius', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'selectors' => ['{{WRAPPER}} .cep-lg-thumb' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);
        $this->add_control('img_position', [
            'label' => __('Position', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => [
                'center center' => __('Center Center', 'elementor-ultra-pro'),
                'center top' => __('Center Top', 'elementor-ultra-pro'),
                'center bottom' => __('Center Bottom', 'elementor-ultra-pro'),
                'left center' => __('Left Center', 'elementor-ultra-pro'),
                'left top' => __('Left Top', 'elementor-ultra-pro'),
                'right center' => __('Right Center', 'elementor-ultra-pro'),
                'right top' => __('Right Top', 'elementor-ultra-pro'),
            ],
            'default' => 'center center',
            'selectors' => ['{{WRAPPER}} .cep-lg-thumb' => 'background-position: {{VALUE}};'],
        ]);
        $this->add_responsive_control('img_margin', [
            'label' => __('Margin', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'selectors' => ['{{WRAPPER}} .cep-lg-thumb-link' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; display: block;'],
        ]);
        $this->end_controls_section();

        // --- STYLE: TITLE ---
        $this->start_controls_section('style_title', ['label' => __('Title', 'elementor-ultra-pro'), 'tab' => \Elementor\Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('title_align', [
            'label' => __('Alignment', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'left' => ['title' => __('Left', 'elementor-ultra-pro'), 'icon' => 'eicon-text-align-left'],
                'center' => ['title' => __('Center', 'elementor-ultra-pro'), 'icon' => 'eicon-text-align-center'],
                'right' => ['title' => __('Right', 'elementor-ultra-pro'), 'icon' => 'eicon-text-align-right'],
                'justify' => ['title' => __('Justified', 'elementor-ultra-pro'), 'icon' => 'eicon-text-align-justify'],
            ],
            'selectors' => ['{{WRAPPER}} .cep-lg-title' => 'text-align: {{VALUE}};'],
        ]);
        $this->add_control('title_color', [
            'label' => __('Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-lg-title a' => 'color: {{VALUE}};'],
        ]);
        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
            'name' => 'title_typo',
            'selector' => '{{WRAPPER}} .cep-lg-title',
        ]);
        $this->add_responsive_control('title_spacing', [
            'label' => __('Spacing', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'selectors' => ['{{WRAPPER}} .cep-lg-title' => 'margin-bottom: {{SIZE}}{{UNIT}};'],
        ]);
        $this->end_controls_section();

        // --- STYLE: DESCRIPTION ---
        $this->start_controls_section('style_desc', ['label' => __('Description', 'elementor-ultra-pro'), 'tab' => \Elementor\Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('desc_align', [
            'label' => __('Alignment', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'left' => ['title' => __('Left', 'elementor-ultra-pro'), 'icon' => 'eicon-text-align-left'],
                'center' => ['title' => __('Center', 'elementor-ultra-pro'), 'icon' => 'eicon-text-align-center'],
                'right' => ['title' => __('Right', 'elementor-ultra-pro'), 'icon' => 'eicon-text-align-right'],
                'justify' => ['title' => __('Justified', 'elementor-ultra-pro'), 'icon' => 'eicon-text-align-justify'],
            ],
            'selectors' => ['{{WRAPPER}} .cep-lg-desc' => 'text-align: {{VALUE}};'],
        ]);
        $this->add_control('desc_color', [
            'label' => __('Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-lg-desc' => 'color: {{VALUE}};'],
        ]);
        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
            'name' => 'desc_typo',
            'selector' => '{{WRAPPER}} .cep-lg-desc',
        ]);
        $this->end_controls_section();

        // --- STYLE: BUTTON ---
        $this->start_controls_section('style_button', ['label' => __('Button', 'elementor-ultra-pro'), 'tab' => \Elementor\Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('btn_align', [
            'label' => __('Alignment', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'flex-start' => ['title' => __('Left', 'elementor-ultra-pro'), 'icon' => 'eicon-text-align-left'],
                'center' => ['title' => __('Center', 'elementor-ultra-pro'), 'icon' => 'eicon-text-align-center'],
                'flex-end' => ['title' => __('Right', 'elementor-ultra-pro'), 'icon' => 'eicon-text-align-right'],
                'stretch' => ['title' => __('Stretch', 'elementor-ultra-pro'), 'icon' => 'eicon-text-align-justify'],
            ],
            'selectors' => ['{{WRAPPER}} .cep-lg-btn' => 'align-self: {{VALUE}};'],
        ]);
        $this->start_controls_tabs('btn_tabs');
        $this->start_controls_tab('btn_normal', ['label' => __('Normal', 'elementor-ultra-pro')]);
        $this->add_control('btn_color', [
            'label' => __('Text Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-lg-btn' => 'color: {{VALUE}};'],
            'default' => '#ffffff',
        ]);
        $this->add_control('btn_bg', [
            'label' => __('Background Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-lg-btn' => 'background-color: {{VALUE}};'],
            'default' => '#6c63ff',
        ]);
        $this->add_group_control(\Elementor\Group_Control_Border::get_type(), [
            'name' => 'btn_border',
            'selector' => '{{WRAPPER}} .cep-lg-btn',
        ]);
        $this->end_controls_tab();
        $this->start_controls_tab('btn_hover', ['label' => __('Hover', 'elementor-ultra-pro')]);
        $this->add_control('btn_color_hover', [
            'label' => __('Text Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-lg-btn:hover' => 'color: {{VALUE}};'],
        ]);
        $this->add_control('btn_bg_hover', [
            'label' => __('Background Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-lg-btn:hover' => 'background-color: {{VALUE}};'],
        ]);
        $this->add_group_control(\Elementor\Group_Control_Border::get_type(), [
            'name' => 'btn_border_hover',
            'selector' => '{{WRAPPER}} .cep-lg-btn:hover',
        ]);
        $this->end_controls_tab();
        $this->end_controls_tabs();
        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
            'name' => 'btn_typo',
            'selector' => '{{WRAPPER}} .cep-lg-btn',
        ]);
        $this->add_responsive_control('btn_radius', [
            'label' => __('Border Radius', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'selectors' => ['{{WRAPPER}} .cep-lg-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);
        $this->add_responsive_control('btn_padding', [
            'label' => __('Padding', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'selectors' => ['{{WRAPPER}} .cep-lg-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);
        $this->end_controls_section();

        // --- STYLE: PAGINATION ---
        $this->start_controls_section('style_pagination', ['label' => __('Pagination', 'elementor-ultra-pro'), 'tab' => \Elementor\Controls_Manager::TAB_STYLE]);
        $this->add_control('pag_color', [
            'label' => __('Text Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-lg-page-btn, {{WRAPPER}} .cep-lg-load-more' => 'color: {{VALUE}};'],
        ]);
        $this->add_control('pag_bg', [
            'label' => __('Background', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-lg-page-btn, {{WRAPPER}} .cep-lg-load-more' => 'background-color: {{VALUE}};'],
        ]);
        $this->add_control('pag_color_active', [
            'label' => __('Active Text Color', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-lg-page-btn.active, {{WRAPPER}} .cep-lg-page-btn:hover, {{WRAPPER}} .cep-lg-load-more:hover' => 'color: {{VALUE}};'],
        ]);
        $this->add_control('pag_bg_active', [
            'label' => __('Active Background', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cep-lg-page-btn.active, {{WRAPPER}} .cep-lg-page-btn:hover, {{WRAPPER}} .cep-lg-load-more:hover' => 'background-color: {{VALUE}};'],
        ]);
        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
            'name' => 'pag_typo',
            'selector' => '{{WRAPPER}} .cep-lg-page-btn, {{WRAPPER}} .cep-lg-load-more',
        ]);
        $this->add_responsive_control('pag_spacing', [
            'label' => __('Top Spacing', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'selectors' => ['{{WRAPPER}} .cep-lg-pagination-wrapper' => 'margin-top: {{SIZE}}{{UNIT}};'],
        ]);
        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $page = get_query_var('paged') ? get_query_var('paged') : 1;
        $args = self::build_query_args($settings, $page);
        $query = new \WP_Query($args);

        $safe_settings = [
            'post_type' => $settings['post_type'] ?? 'post',
            'taxonomy_name' => $settings['taxonomy_name'] ?? '',
            'taxonomy_terms' => $settings['taxonomy_terms'] ?? '',
            'posts_per_page' => $settings['posts_per_page'] ?? 6,
            'button_text' => $settings['button_text'] ?? '',
            'pagination_type' => $settings['pagination_type'] ?? 'numbers',
            'load_more_text' => $settings['load_more_text'] ?? '',
        ];

        $uid = 'cep-loop-grid-' . $this->get_id();

        $custom_css = '';
        if (!empty($settings['card_custom_css'])) {
            $custom_css = str_replace('selector', '#' . $uid . ' .cep-lg-item-inner', $settings['card_custom_css']);
        }
        ?>
        <style>
            <?php if ($custom_css)
                echo wp_strip_all_tags($custom_css); ?>

            .cep-lg-grid {
                display: grid;
                transition: opacity 0.3s ease;
            }

            .cep-lg-item-inner {
                display: flex;
                flex-direction: column;
                height: 100%;
                border: 1px solid #eee;
                overflow: hidden;
                transition: all 0.3s ease;
            }

            .cep-lg-thumb {
                width: 100%;
                height: 200px;
                background-size: cover;
                background-position: center;
                border-radius: inherit;
                border-bottom-left-radius: 0;
                border-bottom-right-radius: 0;
            }

            .cep-lg-content {
                padding: 20px;
                display: flex;
                flex-direction: column;
                flex-grow: 1;
            }

            .cep-lg-title {
                margin: 0 0 10px 0;
            }

            .cep-lg-title a {
                text-decoration: none;
                color: inherit;
            }

            .cep-lg-desc {
                flex-grow: 1;
                margin-bottom: 20px;
            }

            .cep-lg-btn {
                display: inline-block;
                padding: 10px 20px;
                text-decoration: none;
                border-radius: 4px;
                transition: all 0.3s ease;
            }

            .cep-lg-pagination-wrapper {
                margin-top: 30px;
                display: flex;
                justify-content: center;
            }

            .cep-lg-pagination-nav {
                display: flex;
                gap: 10px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .cep-lg-page-btn {
                padding: 8px 16px;
                border: 1px solid #ddd;
                color: #333;
                text-decoration: none;
                border-radius: 4px;
                transition: 0.3s;
            }

            .cep-lg-load-more {
                padding: 12px 24px;
                border: none;
                cursor: pointer;
                text-decoration: none;
                border-radius: 4px;
                display: inline-block;
            }

            .cep-loop-grid-widget.is-loading .cep-lg-grid {
                opacity: 0.5;
                pointer-events: none;
            }

            @media (max-width: 767px) {
                .cep-lg-grid {
                    grid-template-columns: 1fr !important;
                }
            }
        </style>

        <div id="<?php echo esc_attr($uid); ?>" class="cep-loop-grid-widget"
            data-settings="<?php echo esc_attr(wp_json_encode($safe_settings)); ?>">
            <div class="cep-lg-grid">
                <?php
                if ($query->have_posts()) {
                    while ($query->have_posts()) {
                        $query->the_post();
                        self::render_post_item($settings);
                    }
                } else {
                    echo '<div style="grid-column: 1 / -1;"><p>' . __('No posts found.', 'elementor-ultra-pro') . '</p></div>';
                }
                wp_reset_postdata();
                ?>
            </div>
            <div class="cep-lg-pagination-wrapper">
                <?php self::render_pagination_html($query->max_num_pages, $page, $settings); ?>
            </div>
        </div>

        <script>
            (function () {
                var initCEPGrid = function () {
                    const widgets = document.querySelectorAll('#<?php echo esc_js($uid); ?>:not(.initialized)');
                    widgets.forEach(wrapper => {
                        wrapper.classList.add('initialized');
                        const grid = wrapper.querySelector('.cep-lg-grid');
                        const pagContainer = wrapper.querySelector('.cep-lg-pagination-wrapper');
                        const settings = wrapper.dataset.settings;
                        const ajaxUrl = window.CEP ? window.CEP.ajax_url : '<?php echo esc_url(admin_url("admin-ajax.php")); ?>';
                        const nonce = window.CEP ? window.CEP.nonce : '';

                        wrapper.addEventListener('click', function (e) {
                            const pageBtn = e.target.closest('.cep-lg-page-btn');
                            const loadMoreBtn = e.target.closest('.cep-lg-load-more');

                            if (pageBtn || loadMoreBtn) {
                                e.preventDefault();
                                e.stopPropagation();
                            }

                            if (pageBtn && !pageBtn.classList.contains('active')) {
                                fetchPosts(pageBtn.dataset.page, false);
                            } else if (loadMoreBtn && !loadMoreBtn.classList.contains('loading')) {
                                fetchPosts(loadMoreBtn.dataset.nextPage, true);
                            }
                        });

                        function fetchPosts(page, isLoadMore) {
                            if (!isLoadMore) {
                                wrapper.classList.add('is-loading');
                            } else {
                                const btn = wrapper.querySelector('.cep-lg-load-more');
                                if (btn) {
                                    btn.classList.add('loading');
                                    btn.innerHTML = '<?php echo esc_js(__("Loading...", "elementor-ultra-pro")); ?>';
                                }
                            }

                            const formData = new FormData();
                            formData.append('action', 'cep_loop_grid_paginate');
                            formData.append('nonce', nonce);
                            formData.append('settings', settings);
                            formData.append('page', page);

                            fetch(ajaxUrl, { method: 'POST', body: formData })
                                .then(res => res.json())
                                .then(response => {
                                    if (response.success) {
                                        const data = response.data;
                                        if (isLoadMore) {
                                            grid.insertAdjacentHTML('beforeend', data.html);
                                            pagContainer.innerHTML = data.pagination;
                                        } else {
                                            grid.innerHTML = data.html;
                                            pagContainer.innerHTML = data.pagination;
                                            const y = wrapper.getBoundingClientRect().top + window.scrollY - 80;
                                            window.scrollTo({ top: y, behavior: 'smooth' });
                                        }
                                    }
                                    wrapper.classList.remove('is-loading');
                                }).catch(() => wrapper.classList.remove('is-loading'));
                        }
                    });
                };
                if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', initCEPGrid); } else { initCEPGrid(); }
                if (typeof jQuery !== 'undefined') { jQuery(window).on('elementor/frontend/init', function () { elementorFrontend.hooks.addAction('frontend/element_ready/cep_loop_grid.default', initCEPGrid); }); }
            })();
        </script>
        <?php
    }
}
