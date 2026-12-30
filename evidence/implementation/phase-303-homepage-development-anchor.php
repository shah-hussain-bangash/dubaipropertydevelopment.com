<?php
// Phase 303: reversible homepage-only anchor label change.
function dpd_phase303_homepage_development_anchor($html) {
    if (is_admin() || !is_front_page() || !is_string($html)) return $html;
    $pattern = '~(<a\b(?=[^>]*\bhref=["\x27]/property-development-in-dubai/["\x27])[^>]*>\s*<span\b[^>]*>\s*<span\b[^>]*>)Read article(</span>\s*</span>\s*</a>)~i';
    $updated = preg_replace_callback($pattern, function($m) {
        return $m[1] . 'Compare development options' . $m[2];
    }, $html, 1);
    return is_string($updated) ? $updated : $html;
}
add_filter('elementor/frontend/the_content', 'dpd_phase303_homepage_development_anchor', PHP_INT_MAX);
add_filter('the_content', 'dpd_phase303_homepage_development_anchor', PHP_INT_MAX);
