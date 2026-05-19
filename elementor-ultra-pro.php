<?php
/**
 * Plugin Name:       Elementor Ultra Pro
 * Plugin URI:        https://your-server.com/elementor-ultra-pro
 * Description:       Pro-grade Elementor addon – 19 widgets, security hardening, rate limiting, audit log, widget presets CPT, caching layer, shortcodes, dynamic tags, dark mode, WooCommerce, import/export, multisite, WPML & REST API.
 * Version:           5.0.0
 * Requires at least: 5.9
 * Requires PHP:      7.4
 * Author:            Ultra Pro Team
 * Author URI:        https://your-server.com
 * License:           GPL-2.0-or-later
 * Text Domain:       elementor-ultra-pro
 * Domain Path:       /languages
 * Network:           true
 * Elementor tested up to: 3.21
 * Elementor Pro tested up to: 3.21
 */


if ( ! defined( 'ABSPATH' ) ) exit;
// ── OOP Architecture Refactor ──────────────────────────────────────────────────
final class Elementor_Ultra_Pro {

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
     * Constructor: initialize plugin hooks.
     */
    private function __construct() {
        $this->setup_constants();
        $this->includes();
        $this->hooks();
    }

    /**
     * Define plugin constants.
     */
    private function setup_constants() {
        if ( ! defined( 'CEP_VERSION' ) )       define( 'CEP_VERSION',  '5.0.0' );
        if ( ! defined( 'CEP_URL' ) )           define( 'CEP_URL',      plugin_dir_url( __FILE__ ) );
        if ( ! defined( 'CEP_PATH' ) )          define( 'CEP_PATH',     plugin_dir_path( __FILE__ ) );
        if ( ! defined( 'CEP_BASENAME' ) )      define( 'CEP_BASENAME', plugin_basename( __FILE__ ) );
        if ( ! defined( 'CEP_API_BASE' ) )      define( 'CEP_API_BASE', 'https://your-server.com/api' );
        if ( ! defined( 'CEP_MIN_ELEMENTOR' ) ) define( 'CEP_MIN_ELEMENTOR', '3.0.0' );
        if ( ! defined( 'CEP_MIN_PHP' ) )       define( 'CEP_MIN_PHP',       '7.4' );
    }

    /**
     * Bootstrap the plugin application files.
     */
    private function includes() {
        add_action( 'plugins_loaded', [ $this, 'bootstrap' ] );
    }

    /**
     * Main application bootstrap loader.
     */
    public function bootstrap() {
        if ( ! $this->check_environment() ) {
            return;
        }
        require_once CEP_PATH . 'core/init.php';
    }

    /**
     * Validate the runtime environment.
     */
    private function check_environment() {
        // PHP version check
        if ( version_compare( PHP_VERSION, CEP_MIN_PHP, '<' ) ) {
            add_action( 'admin_notices', [ $this, 'admin_notice_minimum_php_version' ] );
            return false;
        }

        // Elementor installation check
        if ( ! did_action( 'elementor/loaded' ) ) {
            add_action( 'admin_notices', [ $this, 'admin_notice_missing_elementor' ] );
            return false;
        }

        // Elementor version check
        if ( ! version_compare( ELEMENTOR_VERSION, CEP_MIN_ELEMENTOR, '>=' ) ) {
            add_action( 'admin_notices', [ $this, 'admin_notice_minimum_elementor_version' ] );
            return false;
        }

        return true;
    }

    public function admin_notice_minimum_php_version() {
        printf( '<div class="notice notice-error"><p><strong>Elementor Ultra Pro</strong>: PHP %s+ required. You are running PHP %s.</p></div>', CEP_MIN_PHP, PHP_VERSION );
    }

    public function admin_notice_missing_elementor() {
        printf( '<div class="notice notice-error"><p>%s</p></div>', wp_kses_post( sprintf( __( '<strong>Elementor Ultra Pro</strong> requires %s to be installed and activated.', 'elementor-ultra-pro' ), '<a href="https://wordpress.org/plugins/elementor/" target="_blank">Elementor</a>' ) ) );
    }

    public function admin_notice_minimum_elementor_version() {
        printf( '<div class="notice notice-error"><p><strong>Elementor Ultra Pro</strong>: Elementor %s+ required.</p></div>', CEP_MIN_ELEMENTOR );
    }

    private function hooks() {
        register_activation_hook( __FILE__, [ $this, 'activate' ] );
        register_deactivation_hook( __FILE__, [ $this, 'deactivate' ] );
        add_action( 'wp_insert_site', [ $this, 'multisite_new_blog' ] );
        add_action( 'admin_head-plugin-editor.php', [ $this, 'hide_plugin_editor_warning' ] );
    }

    /**
     * Hide the "Making changes to active plugins is not recommended" warning.
     */
    public function hide_plugin_editor_warning() {
        echo '<style>.active-plugin-edit-warning { display: none !important; }</style>';
    }

    /**
     * Fires upon plugin activation.
     */
    public function activate( $network_wide = false ) {
        if ( is_multisite() && $network_wide ) {
            foreach ( get_sites( [ 'fields' => 'ids' ] ) as $blog_id ) {
                switch_to_blog( $blog_id );
                $this->set_default_options();
                restore_current_blog();
            }
        } else {
            $this->set_default_options();
        }
        $this->create_analytics_table();
        flush_rewrite_rules();
    }

    /**
     * Fires upon plugin deactivation.
     */
    public function deactivate() {
        flush_rewrite_rules();
    }

    /**
     * Seed initial configuration options.
     */
    private function set_default_options() {
        if ( false === get_option( 'cep_settings' ) ) {
            update_option( 'cep_settings', [
                'disable_widgets'  => [],
                'load_fa'          => '1',
                'custom_css'       => '',
                'dark_mode'        => '0',
                'lazy_assets'      => '1',
                'google_fonts_local'=> '0',
            ]);
        }
        if ( false === get_option( 'cep_brand' ) ) {
            update_option( 'cep_brand', [
                'primary'   => '#6c63ff',
                'secondary' => '#1a1a2e',
                'accent'    => '#f59e0b',
                'text'      => '#444444',
                'heading'   => '#1a1a2e',
                'font_body' => '',
                'font_head' => '',
                'dark_primary'   => '#a78bfa',
                'dark_bg'        => '#0f0f1a',
                'dark_text'      => '#e0e0e0',
                'dark_heading'   => '#ffffff',
            ]);
        }
    }

    /**
     * Prepare custom analytics table.
     */
    private function create_analytics_table() {
        global $wpdb;
        $table = $wpdb->prefix . 'cep_widget_analytics';
        $charset = $wpdb->get_charset_collate();
        $sql = "CREATE TABLE IF NOT EXISTS {$table} (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            widget_slug VARCHAR(100) NOT NULL,
            post_id BIGINT UNSIGNED NOT NULL,
            impressions BIGINT UNSIGNED DEFAULT 0,
            clicks BIGINT UNSIGNED DEFAULT 0,
            recorded_date DATE NOT NULL,
            PRIMARY KEY (id),
            KEY widget_slug (widget_slug),
            KEY recorded_date (recorded_date)
        ) {$charset};";
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql );
    }

    /**
     * Intercept newly created sites in WP Multisite.
     */
    public function multisite_new_blog( $site ) {
        if ( is_plugin_active_for_network( CEP_BASENAME ) ) {
            switch_to_blog( $site->blog_id );
            $this->set_default_options();
            restore_current_blog();
        }
    }
}

// Instantiate the Ultimate Plugin class
Elementor_Ultra_Pro::get_instance();
