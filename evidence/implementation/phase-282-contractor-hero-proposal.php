<?php
// Phase 282 proposal — NOT ACTIVE. Activated briefly and deactivated
// because a fresh production render could not be verified.
// Reassess with stable origin access before deploying.
function dpd_phase282_contractor_hero($html) {
    if (!is_string($html)) { return $html; }
    $old = '<h1>List of Contractor</h1><p>Explore construction, engineering and infrastructure companies in Dubai.</p>';
    $new = '<h1>Find construction contractors in Dubai</h1><p>Explore Dubai construction companies for building, civil engineering, infrastructure and MEP work. Compare relevant project experience and confirm service coverage before contacting a contractor.</p>';
    if (substr_count($html, $old) !== 1) { return $html; }
    return str_replace($old, $new, $html);
}
add_action('template_redirect', static function () {
    if (!is_page(1997) || is_admin() || is_preview() || is_feed() || isset($_GET['elementor-preview'])) { return; }
    ob_start('dpd_phase282_contractor_hero');
}, -1001);
