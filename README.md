# Elementor Ultra Pro Addon v5.0.0

**Pro-grade Elementor addon — 19 widgets, comprehensive security hardening, caching layer, audit log, widget presets CPT, shortcodes, dynamic tags, dark mode, WooCommerce, import/export, multisite, and WPML/Polylang support.**

---

## 🔐 Security Improvements in v5.0.0

All security features are in `core/security.php` and applied throughout:

| Feature | Detail |
|---|---|
| **Rate Limiting** | `cep_rate_limit_check()` on all public AJAX endpoints. Contact form: 3/min. Add-to-cart: 20/min. Impressions: 60/min. |
| **Nonce Verification** | `check_ajax_referer()` / `check_admin_referer()` on every handler — dies immediately on failure |
| **Capability Checks** | `cep_require_capability()` wrapper used in every admin handler — returns HTTP 403 |
| **Input Sanitisation** | Centralised helpers: `cep_sanitize_color()`, `cep_sanitize_url()`, `cep_sanitize_int()`, `cep_sanitize_slug()`. All `$_POST`/`$_GET` run through appropriate WP sanitise functions |
| **File Upload Validation** | Import file validated for: upload error, size ≤512 KB, MIME type, `.json` extension, valid JSON, and plugin signature |
| **Audit Log** | Every sensitive action logged: settings import/export, preset save, plugin update. Stored in `cep_audit_log` option. Viewable at **Audit Log** admin page |
| **Security Headers** | `X-Content-Type-Options`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy` on all admin pages |
| **SQL Injection** | All DB queries use `$wpdb->prepare()`. Column names whitelisted before interpolation |
| **SSL Verification** | All outbound `wp_remote_*` calls use `'sslverify' => true` |
| **Nonce Refresh** | Heartbeat API keeps admin nonces fresh — prevents 403 on long-open admin pages |
| **IP Detection** | Conservative by default (`REMOTE_ADDR` only); proxy headers opt-in via `cep/trust_proxy_headers` filter |
| **Output Escaping** | All output uses appropriate escape functions: `esc_html()`, `esc_attr()`, `esc_url()`, `wp_kses_post()` |
| **ABSPATH Guard** | Every PHP file begins with `if ( ! defined( 'ABSPATH' ) ) exit;` |
| **Uninstall** | `uninstall.php` uses `WP_UNINSTALL_PLUGIN` check. Removes all data when "Remove on uninstall" is enabled |

---

## 📁 File Structure (v5.0.0)

```text
elementor-ultra-pro/
├── elementor-ultra-pro.php            # Plugin bootstrap · v5.0.0 · version guards
├── uninstall.php               # Secure cleanup on plugin deletion
├── core/
│   ├── security.php            # Rate limiting · capability helper · file validation · audit log · security headers · sanitisation
│   ├── cache.php               # Object cache + transient wrapper · hot-option caching
│   ├── hooks.php               # Public action/filter API · shortcodes [cep_widget] [cep_contact_form]
│   ├── cpt.php                 # Widget Presets CPT · meta box
│   ├── init.php                # Ordered module loader · correct load sequence
│   ├── assets.php              # Enqueue · SRI on FA CDN · cached brand/settings · safe custom CSS
│   ├── license.php             # Permanently unlocked license handler via standard options
│   ├── updater.php             # Auto-update · SSL verify · version_compare · post-update cache flush
│   ├── settings.php            # 11 admin pages + quick actions + new security settings
│   ├── ajax.php                # Rate-limited · validated · hooked · i18n JSON responses
│   ├── global-settings.php     # Brand colours (light+dark) · font search AJAX
│   ├── white-label.php         # Rename plugin · menu · category · hide
│   ├── multisite.php           # Network admin · force-brand · network license
│   ├── wpml.php                # WPML + Polylang helpers
│   ├── woocommerce.php         # WC guard · rate-limited add-to-cart · product purchasable check
│   ├── dynamic-tags.php        # 5 Elementor dynamic tags
│   ├── import-export.php       # Full file validation · per-field sanitisation · audit log
│   ├── analytics.php           # Impression/click tracking · whitelist · rate limited · cached queries
│   └── performance.php         # Smart asset loading · preconnect · defer JS
├── widgets/ (19 widgets)
│   ├── card.php                animated_heading.php   blog_posts.php
│   ├── contact_form.php        counter.php            faq.php
│   ├── hero.php                icon_box.php           image_gallery.php
│   ├── popup_trigger.php       pricing.php            progress_bars.php
│   ├── social_share.php        tabs.php               team.php
│   ├── testimonials.php        timeline.php           video_widget.php
│   └── woo_product_card.php
├── assets/
│   ├── style.css               # All widget styles · CSS custom properties · dark mode
│   └── main.js                 # All interactions · i18n via CEP.i18n · analytics
└── admin/
    ├── admin.css               # Admin styles · audit log · security badge
    └── admin.js                # Color picker · font browser · AJAX notices · heartbeat nonce
```

---

## 🔌 Public Extension API (`core/hooks.php`)

### Actions
```php
// Fire before/after any widget renders
add_action( 'cep/before_widget_render', fn($name, $settings) => ... );
add_action( 'cep/after_widget_render',  fn($name, $settings) => ... );

// Fires after valid contact form submission (before email)
add_action( 'cep/form_submitted', fn($data) => ... );

// Fires after brand/settings saved
add_action( 'cep/brand_saved',    fn($brand) => ... );
add_action( 'cep/settings_saved', fn($settings) => ... );
```

### Filters
```php
// Override contact form email recipient
add_filter( 'cep/contact_form_recipient', fn($email, $data) => 'custom@email.com' );

// Modify widget file list before registration
add_filter( 'cep/widget_list', fn($files) => $files );

// Trust reverse-proxy headers for rate limiting
add_filter( 'cep/trust_proxy_headers', '__return_true' );

// Add extra data to settings export
add_filter( 'cep/export_data', fn($data) => $data );

// Modify imported data before DB writes
add_filter( 'cep/import_data', fn($data) => $data );
```

---

## 🗂️ Shortcodes

```php
// Render any Elementor template/page by ID
[cep_widget id="123"]

// Standalone contact form (no Elementor needed)
[cep_contact_form title="Contact Us" btn_text="Send" success="Thanks!"]
```

---

## 📋 Widget Presets CPT

Create reusable widget configurations at **Elementor Ultra Pro → Widget Presets**:
- Select widget type
- Paste settings JSON (from Elementor: right-click widget → Copy Settings)
- Save as a named preset

---

## 🗄️ Caching (`core/cache.php`)

```php
cep_get_settings();   // Cached get_option('cep_settings')
cep_get_brand();      // Cached get_option('cep_brand')
cep_cache_get($key, $persistent);  // Object cache + optional transient
cep_cache_set($key, $value, $persistent, $ttl);
cep_cache_flush();    // Called automatically on option save
```

---

## 📊 Admin Pages (11)

| Page | URL slug | Description |
|---|---|---|
| Dashboard | `elementor-ultra-pro` | Quick actions · stats · widget table |
| Widgets | `elementor-ultra-pro-widgets` | Enable/disable per widget |
| Settings | `elementor-ultra-pro-settings` | FA · dark mode · smart loading · uninstall option |
| Brand | `elementor-ultra-pro-brand` | 5 light + 4 dark colour pickers |
| Fonts | `elementor-ultra-pro-fonts` | Google Fonts browser |
| White Label | `elementor-ultra-pro-white-label` | Client rebrand |
| License | `elementor-ultra-pro-license` | Unlocked access wrapper |
| Tools | `elementor-ultra-pro-tools` | Cache clear · reset · import/export JSON |
| Analytics | `elementor-ultra-pro-analytics` | Top widgets by impression (30d) |
| Audit Log | `elementor-ultra-pro-audit` | Security event log · clear button |
| Network | Network admin | Multisite network settings |

---

## 📦 Requirements

- WordPress 5.9+ · PHP 7.4+ · Elementor 3.0+
- WooCommerce 6.0+ *(optional)*
- Elementor Pro *(optional)*
- WPML or Polylang *(optional)*

---

## 🛠️ Setup

1. Upload and activate the plugin
2. Set brand colours at **Elementor Ultra Pro → Brand**
3. Choose Google Fonts at **Elementor Ultra Pro → Fonts**
4. Configure standard settings at **Elementor Ultra Pro → Settings**
5. Check the **Audit Log** page periodically for unexpected activity
