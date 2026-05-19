<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_table_of_contents extends \Elementor\Widget_Base {
    public function get_name() { return 'cep_table_of_contents'; }
    public function get_title() { return __( 'Table of Contents', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-table-of-contents'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    
    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'TOC Setup', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );
        
        $this->add_control( 'toc_title', [
            'label'   => __( 'Title', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ],
            'default' => __( 'Table of Contents', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'headings', [
            'label'    => __( 'Include Target Headings', 'elementor-ultra-pro' ),
            'type'     => \Elementor\Controls_Manager::SELECT2,
            'multiple' => true,
            'options'  => [
                'h2' => 'H2',
                'h3' => 'H3',
                'h4' => 'H4',
                'h5' => 'H5',
                'h6' => 'H6',
            ],
            'default'  => [ 'h2', 'h3', 'h4' ],
        ] );

        $this->add_control( 'container', [
            'label'       => __( 'Specific Search Container', 'elementor-ultra-pro' ),
            'description' => __( 'Optional class/ID of the body area generating your post content (e.g. .elementor-widget-theme-post-content). Leave as body if scanning the whole page.', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ],
            'default'     => 'body',
        ] );

        $repeater = new \Elementor\Repeater();
        $repeater->add_control('text', [
            'label' => __('Text', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'dynamic' => ['active' => true],
            'default' => __('Custom Link', 'elementor-ultra-pro'),
        ]);
        $repeater->add_control('url', [
            'label' => __('Link', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::URL,
            'dynamic' => ['active' => true],
            'placeholder' => __('#your-anchor', 'elementor-ultra-pro'),
        ]);
        
        $this->add_control('custom_links', [
            'label' => __('Manual Custom Links', 'elementor-ultra-pro'),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'title_field' => '{{{ text }}}',
            'description' => __('Manually add additional links using this button.', 'elementor-ultra-pro'),
        ]);

        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        $title    = $settings['toc_title'];
        $headings = !empty($settings['headings']) ? implode(',', $settings['headings']) : 'h2,h3,h4';
        $container = !empty($settings['container']) ? $settings['container'] : 'body';
        
        $uid = 'cep-toc-' . $this->get_id();
        
        echo '<div class="cep-table_of_contents-wrapper elementor-widget-container" style="background:#fff; padding:25px; border-radius:12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">';
        if ( ! empty( $title ) ) {
            echo '<h4 class="cep-toc-title" style="margin-top:0; margin-bottom:20px; font-weight:600; border-bottom:2px solid #f4f4f4; padding-bottom:12px; color:#1a1a2e;">' . esc_html( $title ) . '</h4>';
        }
        echo '<div id="' . esc_attr( $uid ) . '" class="cep-toc-body"></div>';
        
        // Output Manual Custom Links via Repeater
        $custom_links = $settings['custom_links'] ?? [];
        if ( !empty($custom_links) ) {
            // Check if we need top border based on whether JS auto-TOC finds anything, 
            // but statically adding some spacing is safest.
            echo '<ul class="cep-toc-custom-links" style="list-style-type:none; padding-left:0; margin:15px 0 0 0; border-top:1px dashed #eee; padding-top:15px;">';
            foreach ($custom_links as $item) {
                $url = !empty($item['url']['url']) ? esc_url($item['url']['url']) : '#';
                $target = !empty($item['url']['is_external']) ? ' target="_blank"' : '';
                $rel = !empty($item['url']['nofollow']) ? ' rel="nofollow"' : '';
                
                echo '<li style="margin-bottom:12px; font-size:16px; font-weight:500;" class="elementor-repeater-item-'.esc_attr($item['_id']).'">';
                echo '<a href="'.$url.'"'.$target.$rel.' style="color:#6c63ff; text-decoration:none; display:block; transition:0.2s color;" onmouseover="this.style.color=\'#1a1a2e\'" onmouseout="this.style.color=\'#6c63ff\'">' . esc_html($item['text']) . '</a>';
                echo '</li>';
            }
            echo '</ul>';
        }
        
        echo '</div>';

        // Auto-executing vanilla JS to systematically scan the DOM on standard load and Editor Reacts seamlessly
        ?>
        <script>
        (function() {
            var buildTOC = function() {
                var tocContainer = document.getElementById('<?php echo esc_js($uid); ?>');
                if (!tocContainer) return;
                
                var searchArea = document.querySelector('<?php echo esc_js($container); ?>');
                var headingsSelector = '<?php echo esc_js($headings); ?>';
                
                if (!searchArea) return;
                
                var elements = searchArea.querySelectorAll(headingsSelector);
                
                // Clear state incase repeated via AJAX editor re-renders
                tocContainer.innerHTML = '';

                if (elements.length === 0) {
                    tocContainer.innerHTML = '<p style="color:#999; font-style:italic; font-size:14px; margin:0;">Headings not found. Start placing H2-H4 tags onto the page!</p>';
                    return;
                }

                var tocList = document.createElement('ul');
                tocList.style.listStyleType = 'none';
                tocList.style.paddingLeft = '0';
                tocList.style.margin = '0';
                
                elements.forEach(function(el, index) {
                    // Prevent circular loop indexing TOC's own title
                    if (el.classList.contains('cep-toc-title')) return;
                    
                    // Assign a seamless functional anchor ID if heading is bare
                    if (!el.id) el.id = 'cep-anchor-' + Math.random().toString(36).substring(7);

                    var li = document.createElement('li');
                    li.style.marginBottom = '12px';
                    li.style.position = 'relative';
                    
                    // Indent Sub-Headings
                    var tagLevel = parseInt(el.tagName.substring(1));
                    if(tagLevel > 2) {
                        li.style.paddingLeft = ((tagLevel - 2) * 15) + 'px';
                        li.style.fontSize = '14px';
                    } else {
                        li.style.fontSize = '16px';
                        li.style.fontWeight = '500';
                    }

                    var a = document.createElement('a');
                    a.href = '#' + el.id;
                    a.innerText = el.innerText || el.textContent;
                    a.style.color = '#6c63ff';
                    a.style.textDecoration = 'none';
                    a.style.display = 'block';
                    a.style.transition = '0.2s color';
                    
                    // Allow hover pseudo effects mimicking element states
                    a.onmouseover = function() { this.style.color = '#1a1a2e'; };
                    a.onmouseout = function() { this.style.color = '#6c63ff'; };

                    // Implement Native Browser Smooth Scrolling behavior to the anchors natively!
                    a.addEventListener('click', function(e) {
                        e.preventDefault();
                        var target = document.getElementById(el.id);
                        if (target) {
                            window.scrollTo({
                                top: target.offsetTop - 80,
                                behavior: 'smooth'
                            });
                        }
                    });

                    li.appendChild(a);
                    tocList.appendChild(li);
                });

                tocContainer.appendChild(tocList);
            };

            // Run universally immediately
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', buildTOC);
            } else {
                buildTOC();
            }
            
            // Capture Elementor frontend JS editor hooks ensuring live reloading upon edits
            if (typeof jQuery !== 'undefined') {
                jQuery(window).on('elementor/frontend/init', function() {
                    elementorFrontend.hooks.addAction('frontend/element_ready/cep_table_of_contents.default', function() {
                        buildTOC();
                    });
                });
            }
        })();
        </script>
        <?php
    }
}
