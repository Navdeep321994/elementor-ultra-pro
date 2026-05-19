/**
 * Elementor Ultra Pro – Admin JS  v5.0.0
 * Improvements: i18n via CEP_ADMIN.i18n, dismissible notices via AJAX,
 * colour picker live preview, font browser, widget toggles, confirm reset.
 */
jQuery(function ($) {
    'use strict';

    var ADMIN = window.CEP_ADMIN || {};

    /* ── WP Color Picker ─────────────────────────────────────────────── */
    if ($.fn.wpColorPicker) {
        $('.cep-color-picker').wpColorPicker({
            change: function (event, ui) {
                var $preview = $(this).closest('td').find('.cep-color-preview');
                $preview.css('background', ui.color.toString());
            },
            clear: function () {
                $(this).closest('td').find('.cep-color-preview').css('background', '#fff');
            }
        });
    }

    /* ── Google Font Browser ─────────────────────────────────────────── */
    var $dropdown    = $('#cep-font-dropdown');
    var $searchInput = $('#cep-font-search-input');
    var $results     = $('#cep-font-results');
    var activeTarget = null;
    var searchTimer;

    $(document).on('click', '.cep-font-search-btn', function () {
        activeTarget = $(this).data('target');
        var pos = $(this).offset();
        $dropdown.css({ top: pos.top + 38, left: pos.left }).fadeIn(150);
        $searchInput.val('').trigger('focus');
        fetchFonts('');
    });

    $searchInput.on('input', function () {
        clearTimeout(searchTimer);
        var q = $(this).val();
        searchTimer = setTimeout(function () { fetchFonts(q); }, 280);
    });

    function fetchFonts(q) {
        $results.html('<em style="color:#999;padding:8px;display:block;">Loading…</em>');
        $.post(ADMIN.ajax_url, {
            action: 'cep_search_fonts',
            nonce:  ADMIN.fonts_nonce,
            q:      q
        }, function (res) {
            $results.empty();
            if (res.success && res.data.length) {
                res.data.forEach(function (font) {
                    $('<div class="cep-font-item">')
                        .text(font)
                        .on('click', function () {
                            if (activeTarget) {
                                $('#' + activeTarget).val(font);
                            }
                            $dropdown.fadeOut(150);
                        })
                        .on('mouseenter', function () { $(this).css('background', '#f0f0ff'); })
                        .on('mouseleave', function () { $(this).css('background', ''); })
                        .appendTo($results);
                });
            } else {
                $results.html('<em style="color:#999;padding:8px;display:block;">No fonts found.</em>');
            }
        });
    }

    $(document).on('click', function (e) {
        if (!$(e.target).closest('#cep-font-dropdown, .cep-font-search-btn').length) {
            $dropdown.fadeOut(150);
        }
    });

    /* ── Widget toggle live preview ──────────────────────────────────── */
    $(document).on('change', '.cep-widget-toggle input[type="checkbox"]', function () {
        var $t = $(this).closest('.cep-widget-toggle');
        var $d = $t.find('.cep-status-dot');
        if ($(this).is(':checked')) {
            $t.removeClass('enabled').addClass('disabled');
            $d.removeClass('on').addClass('off');
        } else {
            $t.removeClass('disabled').addClass('enabled');
            $d.removeClass('off').addClass('on');
        }
    });

    /* ── License key: clear mask on focus ────────────────────────────── */
    $('input[name="cep_license_key"]').on('focus', function () {
        if ($(this).val().indexOf('*') !== -1) $(this).val('');
    });

    /* ── Copy system info ────────────────────────────────────────────── */
    var $sys = $('textarea[readonly]').first();
    if ($sys.length) {
        var label   = (ADMIN.i18n && ADMIN.i18n.copy_info) ? ADMIN.i18n.copy_info : 'Copy System Info';
        var copied  = (ADMIN.i18n && ADMIN.i18n.copied)    ? ADMIN.i18n.copied    : 'Copied!';
        var $copy   = $('<button type="button" class="button" style="margin-top:8px;">').text(label);
        $sys.after($copy);
        $copy.on('click', function () {
            $sys[0].select();
            document.execCommand('copy');
            $copy.text(copied);
            setTimeout(function () { $copy.text(label); }, 2000);
        });
    }

    /* ── Dismissible admin notices (AJAX) ────────────────────────────── */
    $(document).on('click', '.notice.is-dismissible[data-cep-notice] .notice-dismiss', function () {
        var $notice = $(this).closest('.notice[data-cep-notice]');
        var key     = $notice.data('cep-notice');
        if (!key || !ADMIN.nonce) return;
        $.post(ADMIN.ajax_url, {
            action: 'cep_dismiss_notice',
            nonce:  ADMIN.nonce,
            notice: key
        });
    });

    /* ── Reset confirm (redundant safeguard beyond onclick) ──────────── */
    $('[name="cep_tool"][value="reset_settings"]').on('click', function (e) {
        var msg = (ADMIN.i18n && ADMIN.i18n.confirm_reset)
            ? ADMIN.i18n.confirm_reset
            : 'This will delete all CEP settings. Continue?';
        if (!window.confirm(msg)) e.preventDefault();
    });

    /* ── Auto-dismiss non-critical notices after 5 s ─────────────────── */
    setTimeout(function () {
        $('.notice-success.is-dismissible, .notice-info.is-dismissible').fadeOut(400);
    }, 5000);

    /* ── Nonce refresh via Heartbeat (keep admin nonces fresh) ───────── */
    $(document).on('heartbeat-tick', function (e, data) {
        if (data['cep-new-nonce']) {
            ADMIN.nonce = data['cep-new-nonce'];
        }
    });
    $(document).on('heartbeat-send', function (e, data) {
        data['cep-nonce-refresh'] = true;
    });
});
