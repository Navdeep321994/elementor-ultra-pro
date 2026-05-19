<?php
/**
 * Elementor Ultra Pro – Bootstrap  v5.0.0
 *
 * Load order matters:
 *  1. security.php   – rate limits, capability helpers (no hooks yet)
 *  2. cache.php      – caching layer (no hooks yet)
 *  3. hooks.php      – public API + shortcodes
 *  4. assets.php     – enqueue scripts/styles
 *  5. All other core modules
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ── OOP Architecture Refactor ──────────────────────────────────────────────────
final class CEP_Bootstrap {

    private static $instance = null;

    /**
     * Get the singleton instance.
     */
    public static function get_instance() {
        if ( is_null( self::$instance ) ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor: initialize hooks and load resources.
     */
    private function __construct() {
        $this->load_text_domain();
        $this->load_core_modules();
        $this->load_feature_modules();
        $this->register_elementor_hooks();
    }

    /**
     * Load translations.
     */
    private function load_text_domain() {
        add_action( 'init', function () {
            load_plugin_textdomain( 'elementor-ultra-pro', false, dirname( CEP_BASENAME ) . '/languages' );
        }, 1 );
    }

    /**
     * Load required core modules that do not depend on WP hooks.
     */
    private function load_core_modules() {
        require_once CEP_PATH . 'core/security.php';
        require_once CEP_PATH . 'core/cache.php';
        require_once CEP_PATH . 'core/hooks.php';
    }

    /**
     * Load feature components.
     */
    private function load_feature_modules() {
        $modules = [
            'assets', 'license', 'updater', 'settings',
            'ajax', 'global-settings', 'white-label', 'multisite',
            'wpml', 'woocommerce', 'dynamic-tags',
            'import-export', 'analytics', 'performance',
            'cpt',
        ];

        foreach ( $modules as $module ) {
            $path = CEP_PATH . "core/{$module}.php";
            if ( file_exists( $path ) ) {
                require_once $path;
            }
        }
    }

    /**
     * Register external hooks strictly for Elementor integrations.
     */
    private function register_elementor_hooks() {
        add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
        add_action( 'elementor/elements/categories_registered', [ $this, 'register_category' ] );
        add_action( 'elementor/editor/after_enqueue_styles', [ $this, 'enqueue_editor_assets' ] );
    }

    /**
     * Dynamic widget registration.
     */
    public function register_widgets( $manager ) {
        $settings = cep_get_settings();
        $disabled = (array) ( $settings['disable_widgets'] ?? [] );

        $files = cep_apply_filters( 'widget_list', glob( CEP_PATH . 'widgets/*.php' ) ?: [] );

        foreach ( $files as $file ) {
            if ( ! is_readable( $file ) ) continue;
            
            $slug = basename( $file, '.php' );
            if ( in_array( $slug, $disabled, true ) ) continue;
            
            require_once $file;
            $class = 'CEP_' . $slug;
            
            if ( class_exists( $class ) ) {
                $manager->register( new $class() );
                cep_do_action( 'widget_registered', $slug );
            }
        }
    }

    /**
     * Inject custom Elementor widget category.
     */
    public function register_category( $manager ) {
        $wl    = get_option( 'cep_white_label', [] );
        $title = ! empty( $wl['category_name'] ) ? esc_html( $wl['category_name'] ) : esc_html__( 'Elementor Ultra Pro', 'elementor-ultra-pro' );
        $manager->add_category( 'elementor-ultra-pro', [ 'title' => $title, 'icon' => 'fa fa-solid fa-plug' ] );
    }

    /**
     * Load styles exclusively inside the Elementor editor.
     */
    public function enqueue_editor_assets() {
        wp_enqueue_style( 'cep-editor-style', CEP_URL . 'assets/style.css', [], CEP_VERSION );
    }
}

// Instantiate the Bootstrap component
CEP_Bootstrap::get_instance();
