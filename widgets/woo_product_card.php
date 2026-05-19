<?php
/**
 * CEP WooCommerce Product Card Widget.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_woo_product_card extends \Elementor\Widget_Base {
    public function get_name()       { return 'cep_woo_product_card'; }
    public function get_title()      { return esc_html__( 'Woo Product Card', 'elementor-ultra-pro' ); }
    public function get_icon()       { return 'eicon-woocommerce'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    public function get_keywords()   { return [ 'woocommerce','product','card','shop','cep' ]; }

    protected function register_controls() {
        $this->start_controls_section( 'content', [ 'label' => __( 'Product', 'elementor-ultra-pro' ) ] );

        $this->add_control( 'source', [
            'label'   => __( 'Product Source', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'latest',
            'options' => [
                'latest'   => __( 'Latest Products', 'elementor-ultra-pro' ),
                'featured' => __( 'Featured Products', 'elementor-ultra-pro' ),
                'sale'     => __( 'On Sale', 'elementor-ultra-pro' ),
                'specific' => __( 'Specific Product ID', 'elementor-ultra-pro' ),
                'category' => __( 'By Category', 'elementor-ultra-pro' ),
            ],
        ] );

        $this->add_responsive_control( 'product_id', [
            'label'     => __( 'Product ID', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::NUMBER, 'dynamic' => [ 'active' => true ], 
            'condition' => [ 'source' => 'specific' ],
        ] );

        $this->add_control( 'category_slug', [
            'label'       => __( 'Category Slug', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'placeholder' => 'e.g. clothing',
            'condition'   => [ 'source' => 'category' ],
        ] );

        $this->add_responsive_control( 'products_count', [
            'label'   => __( 'Number of Products', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::NUMBER, 'dynamic' => [ 'active' => true ], 
            'default' => 3,
            'min'     => 1,
            'max'     => 12,
            'condition' => [ 'source!' => 'specific' ],
        ] );

        $this->add_control( 'columns', [
            'label'   => __( 'Columns', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => '3',
            'options' => [ '1'=>'1','2'=>'2','3'=>'3','4'=>'4' ],
        ] );

        $this->add_control( 'show_badge', [
            'label'        => __( 'Show Sale Badge', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'show_rating', [
            'label'        => __( 'Show Rating', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'show_add_to_cart', [
            'label'        => __( 'Show Add to Cart', 'elementor-ultra-pro' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'add_to_cart_text', [
            'label'     => __( 'Button Text', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 
            'default'   => __( 'Add to Cart', 'elementor-ultra-pro' ),
            'condition' => [ 'show_add_to_cart' => 'yes' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'style', [ 'label' => __('Style','elementor-ultra-pro'), 'tab' => \Elementor\Controls_Manager::TAB_STYLE ] );
        $this->add_control( 'btn_bg', [
            'label'     => __('Button BG','elementor-ultra-pro'),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'var(--cep-primary,#6c63ff)',
            'selectors' => [ '{{WRAPPER}} .cep-woo-card__btn' => 'background: {{VALUE}}' ],
        ] );
        $this->add_control( 'price_color', [
            'label'     => __('Price Color','elementor-ultra-pro'),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => 'var(--cep-primary,#6c63ff)',
            'selectors' => [ '{{WRAPPER}} .cep-woo-card__price' => 'color: {{VALUE}}' ],
        ] );
        $this->add_control( 'badge_bg', [
            'label'     => __('Badge BG','elementor-ultra-pro'),
            'type'      => \Elementor\Controls_Manager::COLOR, 'dynamic' => [ 'active' => true ], 
            'default'   => '#ef4444',
            'selectors' => [ '{{WRAPPER}} .cep-woo-card__badge' => 'background: {{VALUE}}' ],
        ] );
        $this->end_controls_section();
    }

    protected function render() {
        if ( ! cep_wc_active() ) {
            echo '<p style="color:#c00;padding:16px;border:1px solid #fca;background:#fff5f5;border-radius:8px;">';
            esc_html_e( 'WooCommerce is required for this widget.', 'elementor-ultra-pro' );
            echo '</p>';
            return;
        }

        $s       = $this->get_settings_for_display();
        $cols    = intval( $s['columns'] ?? 3 );
        $count   = intval( $s['products_count'] ?? 3 );
        $source  = $s['source'] ?? 'latest';

        // Build WP_Query args
        $args = [
            'post_type'      => 'product',
            'posts_per_page' => $source === 'specific' ? 1 : $count,
            'post_status'    => 'publish',
        ];

        if ( $source === 'specific' && ! empty( $s['product_id'] ) ) {
            $args['p'] = absint( $s['product_id'] );
        } elseif ( $source === 'featured' ) {
            $args['tax_query'] = [ [ 'taxonomy' => 'product_visibility', 'field' => 'name', 'terms' => 'featured' ] ];
        } elseif ( $source === 'sale' ) {
            $args['post__in'] = array_merge( [ 0 ], wc_get_product_ids_on_sale() );
        } elseif ( $source === 'category' && ! empty( $s['category_slug'] ) ) {
            $args['tax_query'] = [ [ 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => sanitize_text_field( $s['category_slug'] ) ] ];
        } else {
            $args['orderby'] = 'date';
            $args['order']   = 'DESC';
        }

        $query = new WP_Query( $args );
        if ( ! $query->have_posts() ) {
            echo '<p>' . esc_html__( 'No products found.', 'elementor-ultra-pro' ) . '</p>';
            return;
        }
        ?>
        <div class="cep-woo-grid" style="--cep-cols:<?php echo $cols; ?>;">
        <?php while ( $query->have_posts() ) :
            $query->the_post();
            $product = wc_get_product( get_the_ID() );
            if ( ! $product ) continue;
            $on_sale = $product->is_on_sale();
            $rating  = $product->get_average_rating();
            $rcount  = $product->get_rating_count();
            $img_id  = $product->get_image_id();
            $img_url = $img_id ? wp_get_attachment_image_url( $img_id, 'woocommerce_thumbnail' ) : wc_placeholder_img_src();
            ?>
            <div class="cep-woo-card cep-card cep-hover-lift">
                <?php if ( $on_sale && $s['show_badge'] === 'yes' ) : ?>
                    <span class="cep-woo-card__badge"><?php esc_html_e( 'Sale', 'elementor-ultra-pro' ); ?></span>
                <?php endif; ?>
                <div class="cep-card__image">
                    <a href="<?php echo esc_url( get_permalink() ); ?>">
                        <img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" />
                    </a>
                </div>
                <div class="cep-card__body">
                    <h3 class="cep-card__title">
                        <a href="<?php echo esc_url( get_permalink() ); ?>"><?php the_title(); ?></a>
                    </h3>
                    <?php if ( $s['show_rating'] === 'yes' && $rcount > 0 ) : ?>
                        <div class="cep-woo-card__rating">
                            <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
                                <i class="<?php echo $i <= round($rating) ? 'fas' : 'far'; ?> fa-star"></i>
                            <?php endfor; ?>
                            <span>(<?php echo esc_html( $rcount ); ?>)</span>
                        </div>
                    <?php endif; ?>
                    <div class="cep-woo-card__price">
                        <?php echo wp_kses_post( $product->get_price_html() ); ?>
                    </div>
                    <?php if ( $s['show_add_to_cart'] === 'yes' ) : ?>
                        <button class="cep-woo-card__btn"
                                data-product-id="<?php echo esc_attr( $product->get_id() ); ?>"
                                data-nonce="<?php echo esc_attr( wp_create_nonce('cep_nonce') ); ?>">
                            <i class="fas fa-shopping-cart"></i>
                            <?php echo esc_html( $s['add_to_cart_text'] ); ?>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; wp_reset_postdata(); ?>
        </div>
        <?php
    }
}
