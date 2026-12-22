<?php
// Phase 108: early connection to the Google Fonts stylesheet origin only on the homepage.
add_action('wp_head', function () {
    if (!is_front_page() || is_preview() || is_admin()) { return; }
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
}, 0);
// Rollback: deactivate snippet 19; no other code changed.
