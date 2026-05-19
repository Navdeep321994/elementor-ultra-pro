<?php
/**
 * Elementor Ultra Pro – AJAX Handlers
 *
 * Security model:
 *  - All handlers verify nonce first (check_ajax_referer dies on failure)
 *  - Rate limiting applied to public-facing endpoints
 *  - Every input sanitised with the appropriate WP function
 *  - JSON responses never expose internal PHP errors
 */

if (!defined('ABSPATH'))
    exit;

/* ═══════════════════════════════════════════════════════════════════════════════
   CONTACT FORM
═══════════════════════════════════════════════════════════════════════════════ */
add_action('wp_ajax_cep_submit_form', 'cep_ajax_submit_form');
add_action('wp_ajax_nopriv_cep_submit_form', 'cep_ajax_submit_form');
function cep_ajax_submit_form(): void
{
    // 1. Nonce
    check_ajax_referer('cep_nonce', 'nonce');

    // 2. Rate limit: 3 submissions per 60 s per IP
    if (!cep_rate_limit_check('cep_form_submit', 3, 60)) {
        wp_send_json_error([
            'message' => __('Too many submissions. Please wait a moment.', 'elementor-ultra-pro'),
        ], 429);
    }

    // 3. Sanitise inputs
    $name = sanitize_text_field(wp_unslash($_POST['cep_name'] ?? ''));
    $email = sanitize_email(wp_unslash($_POST['cep_email'] ?? ''));
    $message = sanitize_textarea_field(wp_unslash($_POST['cep_message'] ?? ''));

    // 4. Validate
    $errors = [];
    if (empty($name))
        $errors[] = __('Name is required.', 'elementor-ultra-pro');
    if (!is_email($email))
        $errors[] = __('A valid email address is required.', 'elementor-ultra-pro');
    if (mb_strlen($name) > 100)
        $errors[] = __('Name is too long.', 'elementor-ultra-pro');
    if (empty($message))
        $errors[] = __('Message is required.', 'elementor-ultra-pro');
    if (mb_strlen($message) > 5000)
        $errors[] = __('Message is too long (max 5000 characters).', 'elementor-ultra-pro');

    if (!empty($errors)) {
        wp_send_json_error(['message' => implode(' ', $errors)], 422);
    }

    // 5. Fire hook so third-parties can hook in (e.g. CRM integrations)
    $form_data = compact('name', 'email', 'message');
    cep_do_action('form_submitted', $form_data);

    // 6. Get recipient (filterable)
    $to = cep_apply_filters('contact_form_recipient', get_option('admin_email'), $form_data);
    if (!is_email($to)) {
        wp_send_json_error(['message' => __('Server configuration error.', 'elementor-ultra-pro')], 500);
    }

    // 7. Build email
    $subject = cep_apply_filters(
        'contact_form_subject',
        sprintf(__('[%s] New message from %s', 'elementor-ultra-pro'), get_bloginfo('name'), $name),
        $form_data
    );

    $body = sprintf("Name: %s\nEmail: %s\n\n%s", $name, $email, $message);
    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $email,
    ];

    // 8. Send
    $sent = wp_mail($to, $subject, $body, $headers);

    if ($sent) {
        wp_send_json_success(['message' => __('Message sent successfully!', 'elementor-ultra-pro')]);
    } else {
        wp_send_json_error(['message' => __('Failed to send. Please try again later.', 'elementor-ultra-pro')], 500);
    }
}

/* ═══════════════════════════════════════════════════════════════════════════════
   ADMIN: DISMISS NOTICE
═══════════════════════════════════════════════════════════════════════════════ */
add_action('wp_ajax_cep_dismiss_notice', 'cep_ajax_dismiss_notice');
function cep_ajax_dismiss_notice(): void
{
    check_ajax_referer('cep_admin_nonce', 'nonce');
    cep_require_capability('manage_options');

    $notice = sanitize_key(wp_unslash($_POST['notice'] ?? ''));
    if ($notice) {
        $dismissed = get_option('cep_dismissed_notices', []);
        $dismissed[] = $notice;
        update_option('cep_dismissed_notices', array_unique($dismissed));
    }

    wp_send_json_success();
}

/* ═══════════════════════════════════════════════════════════════════════════════
   LOOP GRID: AJAX PAGINATION
═══════════════════════════════════════════════════════════════════════════════ */
add_action('wp_ajax_cep_loop_grid_paginate', 'cep_ajax_loop_grid_paginate');
add_action('wp_ajax_nopriv_cep_loop_grid_paginate', 'cep_ajax_loop_grid_paginate');

function cep_ajax_loop_grid_paginate()
{
    check_ajax_referer('cep_nonce', 'nonce');

    // Ensure the Loop Grid widget class is loaded
    if (!class_exists('CEP_loop_grid')) {
        require_once CEP_PATH . 'widgets/loop_grid.php';
    }

    $settings = isset($_POST['settings']) ? json_decode(wp_unslash($_POST['settings']), true) : [];
    $page = isset($_POST['page']) ? intval($_POST['page']) : 1;
    if (empty($settings)) {
        wp_send_json_error(['message' => 'Invalid settings.']);
    }

    $args = CEP_loop_grid::build_query_args($settings, $page);
    $query = new \WP_Query($args);

    ob_start();
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            CEP_loop_grid::render_post_item($settings);
        }
    } else {
        echo '<div style="grid-column: 1 / -1;"><p>' . __('No posts found.', 'elementor-ultra-pro') . '</p></div>';
    }
    $html = ob_get_clean();

    ob_start();
    CEP_loop_grid::render_pagination_html($query->max_num_pages, $page, $settings);
    $pagination = ob_get_clean();

    wp_reset_postdata();

    wp_send_json_success([
        'html' => $html,
        'pagination' => $pagination,
        'max_pages' => $query->max_num_pages,
    ]);
}
