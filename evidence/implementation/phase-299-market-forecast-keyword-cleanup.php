<?php
// Phase 299: production snippet; deactivate the snippet for rollback.
function dpd_phase299_forecast_exclude_keyword_widgets($should_render, $widget) {
    if (!$should_render || is_admin() || !is_page(45198)) return $should_render;
    if (!is_object($widget) || !method_exists($widget, 'get_id') || !method_exists($widget, 'get_name')) return $should_render;
    $ids = array(
        'e545f76','d5ec435','7970062','8c68e8b','4c7ef34','3546e36',
        '5439eb8','418fe9b','93d93f2','d37d681','96fd740','a55cfe5',
        'd7aa463','8b32a0f','e72100f','6d0f3c8','7f11794','bdb73fe',
        '85e4419','6e52673','652020e','5022c19','692b4df','8eda6ac',
        'dc16445'
    );
    if (in_array($widget->get_name(), array('heading','text-editor'), true)
        && in_array($widget->get_id(), $ids, true)) return false;
    return $should_render;
}
add_filter('elementor/frontend/widget/should_render', 'dpd_phase299_forecast_exclude_keyword_widgets', 99, 2);
function dpd_phase299_forecast_exclude_cached_headings($html) {
    if (is_admin() || !is_page(45198) || !is_string($html)) return $html;
    $ids = 'd7aa463|8b32a0f|e72100f|6d0f3c8|7f11794|bdb73fe|85e4419|6e52673|652020e|5022c19|692b4df|8eda6ac|dc16445';
    $pattern = '~<div\b(?=[^>]*\bdata-id=["\x27](?:' . $ids . ')["\x27])[^>]*>\s*<div\b[^>]*>\s*<h2\b[^>]*>[^<]*</h2>\s*</div>\s*</div>~i';
    $updated = preg_replace($pattern, '', $html);
    return is_string($updated) ? $updated : $html;
}
add_filter('elementor/frontend/the_content', 'dpd_phase299_forecast_exclude_cached_headings', PHP_INT_MAX);
add_filter('the_content', 'dpd_phase299_forecast_exclude_cached_headings', PHP_INT_MAX);
