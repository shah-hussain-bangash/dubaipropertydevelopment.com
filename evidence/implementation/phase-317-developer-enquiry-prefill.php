<?php
/**
 * Phase 317: page-specific fallback enquiry links.
 * Installed as a PHP snippet without the opening PHP tag.
 * Deactivate the snippet to roll back. No original directory code is replaced.
 */
add_action('wp_footer', static function () {
    if (!is_page(1993) || is_admin()) {
        return;
    }
    echo <<<'DPD_ENQUIRY_LINKS'
<script id="dpd-phase317-directory-enquiry">
(function () {
    'use strict';
    function init() {
        const cards = document.querySelector('.dp-cards');
        if (!cards) return;
        function enhance() {
            cards.querySelectorAll('a[href="/top-property-development/"]').forEach(function (link) {
                const company = link.querySelector('strong');
                const name = company ? company.textContent.trim() : '';
                if (!name) return;
                link.setAttribute('href', '/top-property-development/?developer=' +
                    encodeURIComponent(name) + '#form-field-message');
            });
        }
        enhance();
        new MutationObserver(enhance).observe(cards, {childList: true, subtree: true});
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init, {once: true});
    } else {
        init();
    }
})();
</script>
DPD_ENQUIRY_LINKS;
}, 100);
