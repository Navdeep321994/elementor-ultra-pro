<?php
/**
 * Admin Settings Pages.
 * Pages: Dashboard · Widgets · Settings · Brand · Fonts · White Label · License · Tools
 */
if ( ! defined( 'ABSPATH' ) ) exit;

// ── Register menu ──────────────────────────────────────────────────────────────
add_action( 'admin_menu', 'cep_register_admin_menu' );
function cep_register_admin_menu() {
    $wl        = get_option( 'cep_white_label', [] );
    $menu_name = ! empty( $wl['menu_name'] ) ? esc_html( $wl['menu_name'] ) : esc_html__( 'Elementor Ultra Pro', 'elementor-ultra-pro' );

    add_menu_page( $menu_name, $menu_name, 'manage_options', 'elementor-ultra-pro', 'cep_page_dashboard', 'dashicons-superhero', 58 );

    $pages = [
        'elementor-ultra-pro'            => [ __( 'Dashboard',   'elementor-ultra-pro' ), 'cep_page_dashboard' ],
        'elementor-ultra-pro-widgets'    => [ __( 'Widgets',     'elementor-ultra-pro' ), 'cep_page_widgets' ],
        'elementor-ultra-pro-settings'   => [ __( 'Settings',    'elementor-ultra-pro' ), 'cep_page_settings' ],
        'elementor-ultra-pro-brand'      => [ __( 'Brand',       'elementor-ultra-pro' ), 'cep_page_brand' ],
        'elementor-ultra-pro-fonts'      => [ __( 'Fonts',       'elementor-ultra-pro' ), 'cep_page_fonts' ],
        'elementor-ultra-pro-white-label'=> [ __( 'White Label', 'elementor-ultra-pro' ), 'cep_page_white_label' ],
        'elementor-ultra-pro-license'    => [ __( 'License',     'elementor-ultra-pro' ), 'cep_page_license' ],
        'elementor-ultra-pro-tools'      => [ __( 'Tools',       'elementor-ultra-pro' ), 'cep_page_tools' ],
    ];
    foreach ( $pages as $slug => [ $label, $cb ] ) {
        add_submenu_page( 'elementor-ultra-pro', $label, $label, 'manage_options', $slug, $cb );
    }
}

// ── Shared header/footer ───────────────────────────────────────────────────────
function cep_admin_header( $active = '' ) {
    $wl = get_option( 'cep_white_label', [] );
    $plugin_name = ! empty( $wl['plugin_name'] ) ? esc_html( $wl['plugin_name'] ) : 'Elementor Ultra Pro';
    $tabs = [
        'elementor-ultra-pro'             => __( 'Dashboard',   'elementor-ultra-pro' ),
        'elementor-ultra-pro-widgets'     => __( 'Widgets',     'elementor-ultra-pro' ),
        'elementor-ultra-pro-settings'    => __( 'Settings',    'elementor-ultra-pro' ),
        'elementor-ultra-pro-brand'       => __( 'Brand',       'elementor-ultra-pro' ),
        'elementor-ultra-pro-fonts'       => __( 'Fonts',       'elementor-ultra-pro' ),
        'elementor-ultra-pro-white-label' => __( 'White Label', 'elementor-ultra-pro' ),
        'elementor-ultra-pro-license'     => __( 'License',     'elementor-ultra-pro' ),
        'elementor-ultra-pro-tools'       => __( 'Tools',       'elementor-ultra-pro' ),
    ];
    $status     = get_option( 'cep_license_status', 'inactive' );
    $badge_cls  = $status === 'valid' ? 'cep-badge-valid' : ( $status === 'invalid' ? 'cep-badge-invalid' : 'cep-badge-inactive' );
    $badge_txt  = $status === 'valid' ? __( 'Licensed', 'elementor-ultra-pro' ) : ( $status === 'invalid' ? __( 'Invalid', 'elementor-ultra-pro' ) : __( 'Inactive', 'elementor-ultra-pro' ) );
    ?>
    <div class="cep-admin-wrap">
    <div class="cep-admin-header">
        <div class="cep-logo">
            <span class="dashicons dashicons-superhero"></span>
            <strong><?php echo $plugin_name; ?></strong>
            <span class="cep-version">v<?php echo esc_html( CEP_VERSION ); ?></span>
        </div>
        <span class="cep-license-badge <?php echo esc_attr( $badge_cls ); ?>"><?php echo esc_html( $badge_txt ); ?></span>
    </div>
    <nav class="cep-admin-nav">
        <?php foreach ( $tabs as $slug => $label ) : ?>
            <a href="<?php echo esc_url( admin_url( 'admin.php?page=' . $slug ) ); ?>"
               class="cep-nav-tab <?php echo $active === $slug ? 'active' : ''; ?>">
               <?php echo esc_html( $label ); ?>
            </a>
        <?php endforeach; ?>
    </nav>
    <?php
}
function cep_admin_footer() { echo '</div><!-- .cep-admin-wrap -->'; }

// ── Dashboard ──────────────────────────────────────────────────────────────────
function cep_page_dashboard() {
    cep_admin_header( 'elementor-ultra-pro' );
    $widgets = glob( CEP_PATH . 'widgets/*.php' ) ?: [];
    $count   = count( $widgets );
    $status  = get_option( 'cep_license_status', 'inactive' );
    $expires = get_option( 'cep_license_expires', '' );
    $brand   = get_option( 'cep_brand', [] );
    $settings = get_option( 'cep_settings', [] );
    $disabled = (array) ( $settings['disable_widgets'] ?? [] );
    ?>
    <div class="cep-quick-actions">
        <?php $quick = [
            [ admin_url('admin.php?page=elementor-ultra-pro-brand'),       'admin-appearance', __('Brand Colours','elementor-ultra-pro') ],
            [ admin_url('admin.php?page=elementor-ultra-pro-fonts'),        'editor-textcolor', __('Google Fonts','elementor-ultra-pro') ],
            [ admin_url('admin.php?page=elementor-ultra-pro-widgets'),      'screenoptions',    __('Toggle Widgets','elementor-ultra-pro') ],
            [ admin_url('admin.php?page=elementor-ultra-pro-analytics'),    'chart-bar',        __('Analytics','elementor-ultra-pro') ],
            [ admin_url('admin.php?page=elementor-ultra-pro-white-label'),  'hidden',           __('White Label','elementor-ultra-pro') ],
            [ admin_url('admin.php?page=elementor-ultra-pro-tools'),        'admin-tools',      __('Tools','elementor-ultra-pro') ],
            [ rest_url('cep/v1/status'),                             'rest-api',         __('REST API','elementor-ultra-pro') ],
        ]; foreach ($quick as [$url,$icon,$label]) : ?>
        <a href="<?php echo esc_url($url); ?>" class="cep-quick-action" <?php echo strpos($url,'rest_url')!==false||strpos($url,'cep/v1')!==false?'target="_blank"':''; ?>>
            <span class="dashicons dashicons-<?php echo esc_attr($icon); ?>"></span>
            <?php echo esc_html($label); ?>
        </a>
        <?php endforeach; ?>
    </div>
    <div class="cep-dashboard-grid">
        <?php $cards = [
            [ 'screenoptions', $count, __( 'Total Widgets', 'elementor-ultra-pro' ) ],
            [ 'yes-alt',       count($widgets) - count($disabled), __( 'Active Widgets', 'elementor-ultra-pro' ) ],
            [ 'admin-plugins', CEP_VERSION, __( 'Plugin Version', 'elementor-ultra-pro' ) ],
            [ 'admin-network', ucfirst($status), __( 'License Status', 'elementor-ultra-pro' ) . ($expires?" ($expires)":'') ],
            [ 'editor-code',   PHP_MAJOR_VERSION.'.'.PHP_MINOR_VERSION, __( 'PHP Version', 'elementor-ultra-pro' ) ],
            [ 'cart',          cep_wc_active() ? __('Active','elementor-ultra-pro') : __('Not Installed','elementor-ultra-pro'), __( 'WooCommerce', 'elementor-ultra-pro' ) ],
            [ 'translation',   (function_exists('icl_t')?'WPML':(function_exists('pll__')?'Polylang':__('None','elementor-ultra-pro'))), __( 'Multilingual', 'elementor-ultra-pro' ) ],
            [ 'rest-api',      __( 'Enabled', 'elementor-ultra-pro' ), __( 'REST API', 'elementor-ultra-pro' ) ],
        ]; foreach ($cards as [$icon,$val,$lbl]) : ?>
        <div class="cep-card">
            <span class="dashicons dashicons-<?php echo esc_attr($icon); ?> cep-card-icon"></span>
            <h3><?php echo esc_html($val); ?></h3>
            <p><?php echo esc_html($lbl); ?></p>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="cep-widget-list">
        <h2><?php esc_html_e( 'Registered Widgets', 'elementor-ultra-pro' ); ?></h2>
        <table class="wp-list-table widefat fixed striped">
            <thead><tr>
                <th><?php esc_html_e('Widget','elementor-ultra-pro'); ?></th>
                <th><?php esc_html_e('File','elementor-ultra-pro'); ?></th>
                <th><?php esc_html_e('Status','elementor-ultra-pro'); ?></th>
            </tr></thead>
            <tbody>
            <?php foreach ($widgets as $file) :
                $slug = basename($file, '.php');
                $dis  = in_array($slug,$disabled,true); ?>
                <tr>
                    <td><strong><?php echo esc_html(ucwords(str_replace(['_','-'],' ',$slug))); ?></strong></td>
                    <td><code><?php echo esc_html('widgets/'.basename($file)); ?></code></td>
                    <td><?php echo $dis ? '<span style="color:#c00;">Disabled</span>' : '<span style="color:#090;">Active</span>'; ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php cep_admin_footer();
}

// ── Widgets toggle ─────────────────────────────────────────────────────────────
function cep_page_widgets() {
    if ( ! current_user_can('manage_options') ) return;
    if ( isset($_POST['cep_widgets_nonce']) && wp_verify_nonce(sanitize_key($_POST['cep_widgets_nonce']),'cep_save_widgets') ) {
        $settings = get_option('cep_settings',[]);
        $settings['disable_widgets'] = isset($_POST['disable_widgets']) ? array_map('sanitize_text_field', wp_unslash($_POST['disable_widgets'])) : [];
        update_option('cep_settings',$settings);
        echo '<div class="notice notice-success"><p>'.esc_html__('Widget settings saved.','elementor-ultra-pro').'</p></div>';
    }
    $settings = get_option('cep_settings',[]);
    $disabled = (array)($settings['disable_widgets']??[]);
    $widgets  = glob(CEP_PATH.'widgets/*.php') ?: [];
    cep_admin_header('elementor-ultra-pro-widgets');
    ?>
    <form method="post">
        <?php wp_nonce_field('cep_save_widgets','cep_widgets_nonce'); ?>
        <div class="cep-widgets-grid">
        <?php foreach ($widgets as $file) :
            $slug=$basename=basename($file,'.php');
            $label=ucwords(str_replace(['_','-'],' ',$slug));
            $checked=!in_array($slug,$disabled,true); ?>
        <div class="cep-widget-toggle <?php echo $checked?'enabled':'disabled'; ?>">
            <label>
                <input type="checkbox" name="disable_widgets[]" value="<?php echo esc_attr($slug); ?>" <?php echo !$checked?'checked':''; ?> />
                <span class="cep-widget-name"><?php echo esc_html($label); ?></span>
                <span class="cep-widget-slug"><?php echo esc_html($slug); ?></span>
            </label>
            <span class="cep-status-dot <?php echo $checked?'on':'off'; ?>"></span>
        </div>
        <?php endforeach; ?>
        </div>
        <p class="cep-hint"><?php esc_html_e('Checked = disabled.','elementor-ultra-pro'); ?></p>
        <?php submit_button(__('Save Widget Settings','elementor-ultra-pro')); ?>
    </form>
    <?php cep_admin_footer();
}

// ── General Settings ───────────────────────────────────────────────────────────
function cep_page_settings() {
    if ( ! current_user_can('manage_options') ) return;
    if ( isset($_POST['cep_settings_nonce']) && wp_verify_nonce(sanitize_key($_POST['cep_settings_nonce']),'cep_save_settings') ) {
        $old = get_option('cep_settings',[]);
        update_option('cep_settings', array_merge($old,[
            'load_fa'    => !empty($_POST['load_fa']) ? '1' : '0',
            'dark_mode'  => !empty($_POST['dark_mode']) ? '1' : '0',
            'lazy_assets'       => !empty($_POST['lazy_assets']) ? '1' : '0',
            'rest_require_auth' => !empty($_POST['rest_require_auth']) ? '1' : '0',
            'remove_on_uninstall'=> !empty($_POST['remove_on_uninstall']) ? '1' : '0',
            'custom_css' => isset($_POST['custom_css']) ? wp_strip_all_tags(wp_unslash($_POST['custom_css'])) : '',
        ]));
        echo '<div class="notice notice-success"><p>'.esc_html__('Settings saved.','elementor-ultra-pro').'</p></div>';
    }
    $s = get_option('cep_settings',[]);
    cep_admin_header('elementor-ultra-pro-settings');
    ?>
    <form method="post" class="cep-settings-form">
        <?php wp_nonce_field('cep_save_settings','cep_settings_nonce'); ?>
        <table class="form-table">
            <tr>
                <th><?php esc_html_e('Load Font Awesome','elementor-ultra-pro'); ?></th>
                <td>
                    <label><input type="checkbox" name="load_fa" value="1" <?php checked(!empty($s['load_fa'])); ?> />
                    <?php esc_html_e('Include Font Awesome 6 on front-end','elementor-ultra-pro'); ?></label>
                    <p class="description"><?php esc_html_e('Disable if theme already loads FA.','elementor-ultra-pro'); ?></p>
                </td>
            </tr>
            <tr>
                <th><?php esc_html_e('Dark Mode','elementor-ultra-pro'); ?></th>
                <td>
                    <label><input type="checkbox" name="dark_mode" value="1" <?php checked(!empty($s['dark_mode'])); ?> />
                    <?php esc_html_e('Enable dark mode on all CEP widgets (also respects system preference)','elementor-ultra-pro'); ?></label>
                    <p class="description"><?php esc_html_e('Colours can be customised in Brand → Dark Mode colours.','elementor-ultra-pro'); ?></p>
                </td>
            </tr>
            <tr>
                <th><?php esc_html_e('Smart Asset Loading','elementor-ultra-pro'); ?></th>
                <td>
                    <label><input type="checkbox" name="lazy_assets" value="1" <?php checked(!empty($s['lazy_assets'])); ?> />
                    <?php esc_html_e('Only load CEP CSS/JS on pages that contain CEP widgets','elementor-ultra-pro'); ?></label>
                    <p class="description"><?php esc_html_e('Recommended for performance. Disable if widgets don\'t appear correctly.','elementor-ultra-pro'); ?></p>
                </td>
            </tr>
            <tr>
                <th><?php esc_html_e('Custom CSS','elementor-ultra-pro'); ?></th>
                <td>
                    <textarea name="custom_css" rows="8" style="width:100%;font-family:monospace;"><?php echo esc_textarea($s['custom_css']??''); ?></textarea>
                    <p class="description"><?php esc_html_e('CSS injected on every front-end page.','elementor-ultra-pro'); ?></p>
                </td>
            </tr>
        </table>
        <?php submit_button(__('Save Settings','elementor-ultra-pro')); ?>
    </form>
    <?php cep_admin_footer();
}

// ── Brand Colours ──────────────────────────────────────────────────────────────
function cep_page_brand() {
    if ( ! current_user_can('manage_options') ) return;
    $notice = isset($_GET['notice']) ? sanitize_text_field(wp_unslash($_GET['notice'])) : '';
    if ($notice==='saved') echo '<div class="notice notice-success"><p>'.esc_html__('Brand settings saved.','elementor-ultra-pro').'</p></div>';
    $brand = get_option('cep_brand', [
        'primary'=>'#6c63ff','secondary'=>'#1a1a2e','accent'=>'#f59e0b',
        'text'=>'#444444','heading'=>'#1a1a2e','font_body'=>'','font_head'=>'',
    ]);
    cep_admin_header('elementor-ultra-pro-brand');
    ?>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <?php wp_nonce_field('cep_brand_action'); ?>
        <input type="hidden" name="action" value="cep_save_brand" />
        <p class="description" style="margin-bottom:20px;"><?php esc_html_e('These colours are injected as CSS variables (--cep-primary, --cep-secondary, etc.) and used by all CEP widgets automatically.','elementor-ultra-pro'); ?></p>
        <table class="form-table">
            <?php $color_fields = [
                'primary'   => __('Primary Colour','elementor-ultra-pro'),
                'secondary' => __('Secondary Colour','elementor-ultra-pro'),
                'accent'    => __('Accent Colour','elementor-ultra-pro'),
                'text'      => __('Body Text Colour','elementor-ultra-pro'),
                'heading'   => __('Heading Colour','elementor-ultra-pro'),
            ];
            foreach ($color_fields as $key => $label) : ?>
            <tr>
                <th><?php echo esc_html($label); ?></th>
                <td>
                    <input type="text" name="cep_<?php echo esc_attr($key); ?>"
                           value="<?php echo esc_attr($brand[$key]??''); ?>"
                           class="cep-color-picker" data-default-color="<?php echo esc_attr($brand[$key]??''); ?>" />
                    <div class="cep-color-preview" style="display:inline-block;width:24px;height:24px;border-radius:4px;background:<?php echo esc_attr($brand[$key]??'#fff'); ?>;border:1px solid #ccc;vertical-align:middle;margin-left:8px;"></div>
                </td>
            </tr>
            <?php endforeach; ?>
            <tr><td colspan="2"><div class="cep-brand-section-title"><?php esc_html_e('Dark Mode Colour Overrides','elementor-ultra-pro'); ?></div></td></tr>
            <?php $dark_fields = [
                'dark_primary'  => __('Dark Primary Colour','elementor-ultra-pro'),
                'dark_bg'       => __('Dark Background','elementor-ultra-pro'),
                'dark_text'     => __('Dark Body Text','elementor-ultra-pro'),
                'dark_heading'  => __('Dark Heading','elementor-ultra-pro'),
            ];
            foreach ($dark_fields as $key => $label) : ?>
            <tr>
                <th><?php echo esc_html($label); ?></th>
                <td>
                    <input type="text" name="cep_<?php echo esc_attr($key); ?>"
                           value="<?php echo esc_attr($brand[$key]??''); ?>"
                           class="cep-color-picker" data-default-color="<?php echo esc_attr($brand[$key]??''); ?>" />
                    <div class="cep-color-preview" style="display:inline-block;width:24px;height:24px;border-radius:4px;background:<?php echo esc_attr($brand[$key]??'#fff'); ?>;border:1px solid #ccc;vertical-align:middle;margin-left:8px;"></div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if ( is_multisite() && current_user_can('manage_network_options') ) : ?>
            <tr>
                <th><?php esc_html_e('Apply Network-Wide','elementor-ultra-pro'); ?></th>
                <td>
                    <label><input type="checkbox" name="cep_network_brand" value="1" />
                    <?php esc_html_e('Save as network-wide brand (overrides sub-site brands)','elementor-ultra-pro'); ?></label>
                </td>
            </tr>
            <?php endif; ?>
        </table>
        <?php submit_button(__('Save Brand Colours','elementor-ultra-pro')); ?>
    </form>
    <?php cep_admin_footer();
}

// ── Google Fonts ───────────────────────────────────────────────────────────────
function cep_page_fonts() {
    if (!current_user_can('manage_options')) return;
    $notice = isset($_GET['notice']) ? sanitize_text_field(wp_unslash($_GET['notice'])) : '';
    if ($notice==='saved') echo '<div class="notice notice-success"><p>'.esc_html__('Font settings saved.','elementor-ultra-pro').'</p></div>';
    $brand = get_option('cep_brand',[]);
    cep_admin_header('elementor-ultra-pro-fonts');
    ?>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <?php wp_nonce_field('cep_brand_action'); ?>
        <input type="hidden" name="action" value="cep_save_brand" />
        <p class="description" style="margin-bottom:20px;"><?php esc_html_e('Selected fonts are loaded from Google Fonts and applied via CSS variables. Leave blank to use the theme font.','elementor-ultra-pro'); ?></p>
        <table class="form-table">
            <tr>
                <th><?php esc_html_e('Body Font','elementor-ultra-pro'); ?></th>
                <td>
                    <input type="text" id="cep-font-body" name="cep_font_body"
                           value="<?php echo esc_attr($brand['font_body']??''); ?>"
                           placeholder="e.g. Inter" style="width:260px;" />
                    <button type="button" class="button cep-font-search-btn" data-target="cep-font-body"><?php esc_html_e('Browse Fonts','elementor-ultra-pro'); ?></button>
                    <?php if (!empty($brand['font_body'])) : ?>
                        <span style="font-family:'<?php echo esc_attr($brand['font_body']); ?>';margin-left:12px;">The quick brown fox</span>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <th><?php esc_html_e('Heading Font','elementor-ultra-pro'); ?></th>
                <td>
                    <input type="text" id="cep-font-head" name="cep_font_head"
                           value="<?php echo esc_attr($brand['font_head']??''); ?>"
                           placeholder="e.g. Poppins" style="width:260px;" />
                    <button type="button" class="button cep-font-search-btn" data-target="cep-font-head"><?php esc_html_e('Browse Fonts','elementor-ultra-pro'); ?></button>
                    <?php if (!empty($brand['font_head'])) : ?>
                        <span style="font-family:'<?php echo esc_attr($brand['font_head']); ?>';margin-left:12px;font-weight:700;">Heading Preview</span>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
        <div id="cep-font-dropdown" style="display:none;background:#fff;border:1px solid #ccc;border-radius:8px;padding:12px;max-width:400px;margin-top:8px;">
            <input type="text" id="cep-font-search-input" placeholder="<?php esc_attr_e('Search fonts…','elementor-ultra-pro'); ?>" style="width:100%;margin-bottom:8px;" />
            <div id="cep-font-results" style="max-height:200px;overflow-y:auto;"></div>
        </div>
        <?php submit_button(__('Save Font Settings','elementor-ultra-pro')); ?>
    </form>
    <?php cep_admin_footer();
}

// ── White Label ────────────────────────────────────────────────────────────────
function cep_page_white_label() {
    if (!current_user_can('manage_options')) return;
    $notice = isset($_GET['notice']) ? sanitize_text_field(wp_unslash($_GET['notice'])) : '';
    if ($notice==='saved') echo '<div class="notice notice-success"><p>'.esc_html__('White-label settings saved.','elementor-ultra-pro').'</p></div>';
    $wl = get_option('cep_white_label',[]);
    cep_admin_header('elementor-ultra-pro-white-label');
    ?>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <?php wp_nonce_field('cep_wl_action'); ?>
        <input type="hidden" name="action" value="cep_save_white_label" />
        <p class="description" style="margin-bottom:20px;"><?php esc_html_e('Rename and rebrand the plugin for client handoff. Leave blank to use plugin defaults.','elementor-ultra-pro'); ?></p>
        <table class="form-table">
            <tr>
                <th><?php esc_html_e('Plugin Display Name','elementor-ultra-pro'); ?></th>
                <td><input type="text" name="wl_plugin_name" value="<?php echo esc_attr($wl['plugin_name']??''); ?>" placeholder="Elementor Ultra Pro Addon" style="width:280px;" /></td>
            </tr>
            <tr>
                <th><?php esc_html_e('Author Name','elementor-ultra-pro'); ?></th>
                <td><input type="text" name="wl_plugin_author" value="<?php echo esc_attr($wl['plugin_author']??''); ?>" placeholder="CEP Team" style="width:280px;" /></td>
            </tr>
            <tr>
                <th><?php esc_html_e('Admin Menu Name','elementor-ultra-pro'); ?></th>
                <td><input type="text" name="wl_menu_name" value="<?php echo esc_attr($wl['menu_name']??''); ?>" placeholder="Elementor Ultra Pro" style="width:280px;" /></td>
            </tr>
            <tr>
                <th><?php esc_html_e('Elementor Category Name','elementor-ultra-pro'); ?></th>
                <td><input type="text" name="wl_category_name" value="<?php echo esc_attr($wl['category_name']??''); ?>" placeholder="Elementor Ultra Pro" style="width:280px;" /></td>
            </tr>
            <tr>
                <th><?php esc_html_e('Hide from Plugins List','elementor-ultra-pro'); ?></th>
                <td>
                    <label><input type="checkbox" name="wl_hide" value="1" <?php checked(!empty($wl['hide_from_plugins_list'])); ?> />
                    <?php esc_html_e('Hide plugin from non-network-admin users (Plugins page)','elementor-ultra-pro'); ?></label>
                </td>
            </tr>
        </table>
        <?php submit_button(__('Save White-Label Settings','elementor-ultra-pro')); ?>
    </form>
    <?php cep_admin_footer();
}

// ── License ────────────────────────────────────────────────────────────────────
function cep_page_license() {
    $notice = isset($_GET['notice']) ? sanitize_text_field(wp_unslash($_GET['notice'])) : '';
    if ($notice==='saved')       echo '<div class="notice notice-success"><p>'.esc_html__('License key saved. Verifying…','elementor-ultra-pro').'</p></div>';
    if ($notice==='deactivated') echo '<div class="notice notice-info"><p>'.esc_html__('License deactivated.','elementor-ultra-pro').'</p></div>';
    $key=$key=get_option('cep_license_key','');
    $status=get_option('cep_license_status','inactive');
    $expires=get_option('cep_license_expires','');
    cep_admin_header('elementor-ultra-pro-license');
    ?>
    <div class="cep-license-box">
        <div class="cep-license-status cep-status-<?php echo esc_attr($status); ?>">
            <span class="dashicons dashicons-<?php echo $status==='valid'?'yes-alt':'warning'; ?>"></span>
            <strong><?php
                if ($status==='valid') printf(esc_html__('License Active%s','elementor-ultra-pro'),$expires?' — '.esc_html__('Expires:','elementor-ultra-pro').' '.esc_html($expires):'');
                elseif ($status==='invalid') esc_html_e('License Invalid or Expired','elementor-ultra-pro');
                else esc_html_e('No License Key Entered','elementor-ultra-pro');
            ?></strong>
        </div>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <?php wp_nonce_field('cep_license_action'); ?>
            <input type="hidden" name="action" value="cep_save_license" />
            <table class="form-table">
                <tr>
                    <th><?php esc_html_e('License Key','elementor-ultra-pro'); ?></th>
                    <td>
                        <input type="text" name="cep_license_key" style="width:320px;"
                               value="<?php echo esc_attr($key?str_repeat('*',max(0,strlen($key)-8)).substr($key,-8):''); ?>"
                               placeholder="XXXX-XXXX-XXXX-XXXX" />
                    </td>
                </tr>
            </table>
            <p>
                <button type="submit" name="cep_action" value="activate" class="button button-primary"><?php esc_html_e('Activate License','elementor-ultra-pro'); ?></button>
                <?php if ($key) : ?>
                <button type="submit" name="cep_action" value="deactivate" class="button"
                        onclick="return confirm('<?php esc_attr_e('Deactivate this license?','elementor-ultra-pro'); ?>');"><?php esc_html_e('Deactivate','elementor-ultra-pro'); ?></button>
                <?php endif; ?>
            </p>
        </form>
    </div>
    <?php cep_admin_footer();
}

// ── Tools ──────────────────────────────────────────────────────────────────────
function cep_page_tools() {
    if (!current_user_can('manage_options')) return;

    // Handle notices from import/export redirects
    $notice = isset($_GET['notice']) ? sanitize_text_field(wp_unslash($_GET['notice'])) : '';
    if ($notice === 'imported')     echo '<div class="notice notice-success"><p>'.esc_html__('Settings imported successfully.','elementor-ultra-pro').'</p></div>';
    if ($notice === 'import_error') echo '<div class="notice notice-error"><p>'.esc_html(urldecode($_GET['msg'] ?? __('Import failed.','elementor-ultra-pro'))).'</p></div>';
    if ($notice === 'no_file')      echo '<div class="notice notice-error"><p>'.esc_html__('No file selected.','elementor-ultra-pro').'</p></div>';
    if ($notice === 'invalid_file') echo '<div class="notice notice-error"><p>'.esc_html__('Invalid file. Please upload a valid Elementor Ultra Pro export JSON.','elementor-ultra-pro').'</p></div>';

    if (isset($_POST['cep_tools_nonce']) && wp_verify_nonce(sanitize_key($_POST['cep_tools_nonce']),'cep_tools_action')) {
        $tool = sanitize_text_field(wp_unslash($_POST['cep_tool']??''));
        if ($tool==='clear_cache') {
            delete_transient('cep_license_checked');
            if (function_exists('cep_cache_flush')) cep_cache_flush();
            echo '<div class="notice notice-success"><p>'.esc_html__('Cache cleared.','elementor-ultra-pro').'</p></div>';
        } elseif ($tool==='reset_settings') {
            foreach (['cep_settings','cep_license_key','cep_license_status','cep_license_expires','cep_brand','cep_white_label'] as $opt) delete_option($opt);
            delete_transient('cep_license_checked');
            echo '<div class="notice notice-success"><p>'.esc_html__('All settings reset.','elementor-ultra-pro').'</p></div>';
        }
    }

    // Save security/advanced settings
    if (isset($_POST['cep_security_nonce']) && wp_verify_nonce(sanitize_key($_POST['cep_security_nonce']),'cep_save_security')) {
        $old = get_option('cep_settings', []);
        update_option('cep_settings', array_merge($old, [
            'rest_require_auth'   => !empty($_POST['rest_require_auth'])   ? '1' : '0',
            'remove_on_uninstall' => !empty($_POST['remove_on_uninstall']) ? '1' : '0',
        ]));
        echo '<div class="notice notice-success"><p>'.esc_html__('Security settings saved.','elementor-ultra-pro').'</p></div>';
    }

    $s = get_option('cep_settings', []);
    cep_admin_header('elementor-ultra-pro-tools');
    ?>
    <form method="post" class="cep-tools-form">
        <?php wp_nonce_field('cep_tools_action','cep_tools_nonce'); ?>
        <div class="cep-tools-grid">
            <div class="cep-tool-card">
                <span class="dashicons dashicons-update"></span>
                <h3><?php esc_html_e('Clear Cache','elementor-ultra-pro'); ?></h3>
                <p><?php esc_html_e('Clear the license verification and object cache.','elementor-ultra-pro'); ?></p>
                <button type="submit" name="cep_tool" value="clear_cache" class="button button-secondary"><?php esc_html_e('Clear Cache','elementor-ultra-pro'); ?></button>
            </div>
            <div class="cep-tool-card">
                <span class="dashicons dashicons-rest-api"></span>
                <h3><?php esc_html_e('REST API','elementor-ultra-pro'); ?></h3>
                <p><?php esc_html_e('Test the CEP REST API status endpoint.','elementor-ultra-pro'); ?></p>
                <a href="<?php echo esc_url(rest_url('cep/v1/status')); ?>" target="_blank" class="button button-secondary"><?php esc_html_e('Test /status','elementor-ultra-pro'); ?></a>
            </div>
            <div class="cep-tool-card">
                <span class="dashicons dashicons-trash"></span>
                <h3><?php esc_html_e('Reset All Settings','elementor-ultra-pro'); ?></h3>
                <p><?php esc_html_e('Delete all CEP settings from database.','elementor-ultra-pro'); ?></p>
                <button type="submit" name="cep_tool" value="reset_settings" class="button cep-btn-danger"
                        onclick="return confirm('<?php esc_attr_e('This will delete all CEP settings. Continue?','elementor-ultra-pro'); ?>');"><?php esc_html_e('Reset','elementor-ultra-pro'); ?></button>
            </div>
        </div>

        <h2><?php esc_html_e('System Info','elementor-ultra-pro'); ?></h2>
        <textarea readonly rows="12" style="width:100%;font-family:monospace;font-size:12px;"><?php
            $info = [
                'CEP Version'    => CEP_VERSION,
                'WordPress'      => get_bloginfo('version'),
                'PHP'            => PHP_VERSION,
                'Elementor'      => defined('ELEMENTOR_VERSION') ? ELEMENTOR_VERSION : 'N/A',
                'WooCommerce'    => defined('WC_VERSION') ? WC_VERSION : 'Not Active',
                'License Status' => get_option('cep_license_status','inactive'),
                'Site URL'       => home_url(),
                'Multisite'      => is_multisite() ? 'Yes' : 'No',
                'WPML'           => function_exists('icl_t') ? 'Active' : 'Not Active',
                'Polylang'       => function_exists('pll__') ? 'Active' : 'Not Active',
                'WP_DEBUG'       => defined('WP_DEBUG') && WP_DEBUG ? 'true' : 'false',
                'Active Widgets' => count(glob(CEP_PATH.'widgets/*.php') ?: []),
                'REST API Base'  => rest_url('cep/v1/'),
            ];
            foreach ($info as $k=>$v) echo esc_html(str_pad($k,20)).': '.esc_html($v)."\n";
        ?></textarea>
    </form>

    <h2 style="margin-top:32px;"><?php esc_html_e('Advanced / Security','elementor-ultra-pro'); ?></h2>
    <form method="post">
        <?php wp_nonce_field('cep_save_security','cep_security_nonce'); ?>
        <table class="form-table">
            <tr>
                <th><?php esc_html_e('Require Auth on REST API','elementor-ultra-pro'); ?></th>
                <td>
                    <label><input type="checkbox" name="rest_require_auth" value="1" <?php checked(!empty($s['rest_require_auth'])); ?> />
                    <?php esc_html_e('Require WordPress login for all public CEP REST endpoints','elementor-ultra-pro'); ?></label>
                    <p class="description"><?php esc_html_e('Locks /cep/v1/widgets, /brand, /status etc. to logged-in users.','elementor-ultra-pro'); ?></p>
                </td>
            </tr>
            <tr>
                <th><?php esc_html_e('Remove All Data on Uninstall','elementor-ultra-pro'); ?></th>
                <td>
                    <label><input type="checkbox" name="remove_on_uninstall" value="1" <?php checked(!empty($s['remove_on_uninstall'])); ?> />
                    <?php esc_html_e('Delete all CEP options, presets and analytics table when plugin is deleted','elementor-ultra-pro'); ?></label>
                </td>
            </tr>
        </table>
        <?php submit_button(__('Save Security Settings','elementor-ultra-pro')); ?>
    </form>

    <?php /* ── Import / Export ─────────────────────────────── */ ?>
    <h2 style="margin-top:32px;"><?php esc_html_e('Import / Export Settings','elementor-ultra-pro'); ?></h2>
    <div class="cep-tools-grid">
        <div class="cep-tool-card">
            <span class="dashicons dashicons-download"></span>
            <h3><?php esc_html_e('Export Settings','elementor-ultra-pro'); ?></h3>
            <p><?php esc_html_e('Download all CEP settings, brand, and white-label config as a JSON backup.','elementor-ultra-pro'); ?></p>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <?php wp_nonce_field('cep_export_action'); ?>
                <input type="hidden" name="action" value="cep_export_settings" />
                <button type="submit" class="button button-secondary"><?php esc_html_e('Download JSON','elementor-ultra-pro'); ?></button>
            </form>
        </div>
        <div class="cep-tool-card">
            <span class="dashicons dashicons-upload"></span>
            <h3><?php esc_html_e('Import Settings','elementor-ultra-pro'); ?></h3>
            <p><?php esc_html_e('Restore settings from a previously exported CEP JSON file.','elementor-ultra-pro'); ?></p>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" enctype="multipart/form-data">
                <?php wp_nonce_field('cep_import_action'); ?>
                <input type="hidden" name="action" value="cep_import_settings" />
                <input type="file" name="cep_import_file" accept=".json" style="display:block;margin-bottom:8px;" />
                <button type="submit" class="button button-secondary"><?php esc_html_e('Import JSON','elementor-ultra-pro'); ?></button>
            </form>
        </div>
    </div>
    <?php cep_admin_footer();
}

// ── Analytics page (added via menu extension) ──────────────────────────────────
add_action( 'admin_menu', 'cep_add_analytics_page', 20 );
function cep_add_analytics_page() {
    add_submenu_page( 'elementor-ultra-pro', __('Analytics','elementor-ultra-pro'), __('Analytics','elementor-ultra-pro'), 'manage_options', 'elementor-ultra-pro-analytics', 'cep_page_analytics' );
}

function cep_page_analytics() {
    if ( ! current_user_can('manage_options') ) return;
    cep_admin_header('elementor-ultra-pro-analytics');
    $top = function_exists('cep_get_top_widgets') ? cep_get_top_widgets(10) : [];
    ?>
    <h2><?php esc_html_e('Widget Analytics (Last 30 Days)','elementor-ultra-pro'); ?></h2>
    <p class="description"><?php esc_html_e('Impressions are counted when a widget scrolls into the viewport.','elementor-ultra-pro'); ?></p>
    <?php if ( empty($top) ) : ?>
        <p><?php esc_html_e('No analytics data yet. Publish pages with CEP widgets to start collecting data.','elementor-ultra-pro'); ?></p>
    <?php else : ?>
    <table class="wp-list-table widefat fixed striped">
        <thead><tr>
            <th><?php esc_html_e('Widget','elementor-ultra-pro'); ?></th>
            <th><?php esc_html_e('Impressions (30d)','elementor-ultra-pro'); ?></th>
        </tr></thead>
        <tbody>
        <?php foreach ($top as $row) : ?>
            <tr>
                <td><strong><?php echo esc_html(ucwords(str_replace(['_','-'],' ',$row['widget_slug']))); ?></strong></td>
                <td><?php echo esc_html(number_format_i18n((int)$row['total'])); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
    <p style="margin-top:20px;">
        <a href="<?php echo esc_url(rest_url('cep/v1/analytics?days=30')); ?>" target="_blank" class="button">
            <?php esc_html_e('View Full JSON via REST API','elementor-ultra-pro'); ?>
        </a>
    </p>
    <?php cep_admin_footer();
}

// ── Audit Log page ─────────────────────────────────────────────────────────────
add_action( 'admin_menu', 'cep_add_audit_log_page', 25 );
function cep_add_audit_log_page(): void {
    add_submenu_page( 'elementor-ultra-pro', __('Audit Log','elementor-ultra-pro'), __('Audit Log','elementor-ultra-pro'), 'manage_options', 'elementor-ultra-pro-audit', 'cep_page_audit_log' );
}

function cep_page_audit_log(): void {
    if ( ! current_user_can('manage_options') ) return;
    cep_admin_header('elementor-ultra-pro-audit');

    // Allow clearing log
    if ( isset($_POST['cep_clear_log_nonce']) && wp_verify_nonce(sanitize_key(wp_unslash($_POST['cep_clear_log_nonce'])),'cep_clear_log') ) {
        delete_option('cep_audit_log');
        echo '<div class="notice notice-success"><p>'.esc_html__('Audit log cleared.','elementor-ultra-pro').'</p></div>';
    }

    $log = get_option('cep_audit_log', []);
    ?>
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
        <h2 style="margin:0;"><?php esc_html_e('Admin Audit Log','elementor-ultra-pro'); ?></h2>
        <form method="post" style="margin:0;">
            <?php wp_nonce_field('cep_clear_log','cep_clear_log_nonce'); ?>
            <button type="submit" class="button button-secondary"
                    onclick="return confirm('<?php esc_attr_e('Clear the entire audit log?','elementor-ultra-pro'); ?>');">
                <?php esc_html_e('Clear Log','elementor-ultra-pro'); ?>
            </button>
        </form>
    </div>
    <?php if ( empty($log) ) : ?>
        <p><?php esc_html_e('No audit log entries yet.','elementor-ultra-pro'); ?></p>
    <?php else : ?>
    <table class="wp-list-table widefat fixed striped">
        <thead><tr>
            <th width="160"><?php esc_html_e('Time','elementor-ultra-pro'); ?></th>
            <th width="120"><?php esc_html_e('User','elementor-ultra-pro'); ?></th>
            <th width="120"><?php esc_html_e('IP','elementor-ultra-pro'); ?></th>
            <th><?php esc_html_e('Action','elementor-ultra-pro'); ?></th>
            <th><?php esc_html_e('Context','elementor-ultra-pro'); ?></th>
        </tr></thead>
        <tbody>
        <?php foreach ( $log as $entry ) : ?>
            <tr>
                <td><?php echo esc_html( wp_date( get_option('date_format').' '.get_option('time_format'), strtotime($entry['time']) ) ); ?></td>
                <td><?php echo esc_html( $entry['user'] ?? '—' ); ?></td>
                <td><code><?php echo esc_html( $entry['ip'] ?? '—' ); ?></code></td>
                <td><strong><?php echo esc_html( $entry['action'] ?? '—' ); ?></strong></td>
                <td><small><?php echo esc_html( implode(', ', array_map(fn($k,$v)=>"$k: $v", array_keys($entry['context']??[]), array_values($entry['context']??[]))) ); ?></small></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
    <?php cep_admin_footer();
}
