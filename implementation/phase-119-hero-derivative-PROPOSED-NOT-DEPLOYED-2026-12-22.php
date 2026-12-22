<?php
/** PROPOSED ONLY — NOT DEPLOYED. Phase 119 save did not persist. Review and stage before use. */
/** Phase 119: use existing same-ratio hero derivative only when substantially smaller. */
function dpd_phase119_hero_asset() {
    static $asset = null;
    if ($asset !== null) { return $asset; }
    $uploads = wp_get_upload_dir();
    $relative = '/2026/12/dubai-waterfront-cinematic.avif';
    $asset = array('url' => $uploads['baseurl'] . $relative, 'bytes' => 0, 'original_bytes' => 0);
    $original = get_attached_file(46497);
    if (!$original || basename($original) !== 'dubai-waterfront-cinematic.avif' || !is_readable($original)) { return $asset; }
    $candidate = dirname($original) . '/dubai-waterfront-cinematic-1536x768.avif';
    if (!is_file($candidate) || !is_readable($candidate)) { return $asset; }
    $old = filesize($original);
    $new = filesize($candidate);
    $asset['original_bytes'] = (int) $old;
    if (!$old || !$new || $new > $old * 0.8) { return $asset; }
    $asset['url'] = $uploads['baseurl'] . '/2026/12/dubai-waterfront-cinematic-1536x768.avif';
    $asset['bytes'] = (int) $new;
    return $asset;
}

add_action('wp_head', function () {
    if (!is_front_page() || is_preview()) { return; }
    $hero = dpd_phase119_hero_asset();
    printf('<link rel="preload" as="image" href="%s" fetchpriority="high" data-dpd-hero-bytes="%d" data-dpd-original-bytes="%d">', esc_url($hero['url']), $hero['bytes'], $hero['original_bytes']);
}, 1);

add_filter('elementor/widget/render_content', function ($content, $widget) {
    if (!is_front_page() || is_preview() || $widget->get_id() !== '2918fc5d' || strpos($content, 'skyline-photo-stage') === false) { return $content; }
    $hero = dpd_phase119_hero_asset();
    if (!$hero['bytes']) { return $content; }
    $old = wp_get_upload_dir()['baseurl'] . '/2026/12/dubai-waterfront-cinematic.avif';
    return str_replace($old, $hero['url'], $content);
}, 20, 2);

/** Preserve Phase 95 script strategies and mobile layout stability. */
add_action('wp_enqueue_scripts', function () {
    if (!is_front_page() || is_preview()) { return; }
    foreach (array('houzez-studio','houzez-all-in-one','houzez-custom') as $handle) {
        wp_script_add_data($handle, 'strategy', 'defer');
    }
}, 100);
add_action('wp_head', function () {
    if (!is_front_page() || is_preview()) { return; }
    echo '<style id="dpd-phase95-static-mobile-light">@media(max-width:800px){.signature-cover .skyline-light{animation:none!important;transform:none!important;transition:none!important}}</style>';
}, 2);
