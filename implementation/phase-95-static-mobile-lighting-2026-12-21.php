<?php
/** Phase 95: prioritize the homepage LCP image and safely request deferred scripts. */
add_action('wp_head', function () {
    if (!is_front_page() || is_preview()) { return; }
    $hero = wp_get_upload_dir()['baseurl'] . '/2026/12/dubai-waterfront-cinematic.avif';
    printf('<link rel="preload" as="image" href="%s" fetchpriority="high">', esc_url($hero));
}, 1);
add_action('wp_enqueue_scripts', function () {
    if (!is_front_page() || is_preview()) { return; }
    foreach (array('houzez-studio','houzez-all-in-one','houzez-custom') as $handle) {
        wp_script_add_data($handle, 'strategy', 'defer');
    }
}, 100);
/** Prevent a decorative lighting animation from contributing mobile layout instability. */
add_action('wp_head', function () {
    if (!is_front_page() || is_preview()) { return; }
    echo '<style id="dpd-phase95-static-mobile-light">@media(max-width:800px){.signature-cover .skyline-light{animation:none!important;transform:none!important;transition:none!important}}</style>';
}, 2);

// Rollback only the final wp_head callback to restore the prior LCP preload and script strategy.
// The optional CSS deferral experiment was removed and is not part of this deployed source.
