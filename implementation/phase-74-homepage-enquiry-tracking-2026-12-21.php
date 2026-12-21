<?php
// WordPress Code Snippets PHP implementation; omit opening PHP tag when pasting into the editor.
add_action('wp_enqueue_scripts', function () {
    if (!is_front_page()) {
        return;
    }
    wp_enqueue_script('jquery');
    wp_add_inline_script('jquery', <<<'JS'
(function ($) {
    $(document).off('submit_success.dpdPhase74', 'form.elementor-form[name="Dubai Property Development Home"]')
        .on('submit_success.dpdPhase74', 'form.elementor-form[name="Dubai Property Development Home"]', function () {
            if (typeof window.gtag !== 'function') return;
            var test = new URLSearchParams(window.location.search).get('dpd_lead_test') === '1';
            var params = {lead_source: 'website_form', form_name: 'homepage_enquiry'};
            if (test) params.debug_mode = true;
            window.gtag('event', test ? 'dpd_lead_test' : 'generate_lead', params);
        });
})(jQuery);
JS
    , 'after');
}, 20);
