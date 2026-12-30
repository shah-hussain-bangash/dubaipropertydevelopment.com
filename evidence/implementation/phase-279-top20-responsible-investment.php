<?php
// DPD Phase 279 — deployed via Code Snippets without opening PHP tag.
// Rollback: deactivate this snippet only; recheck the Top 20 page.
function dpd_phase279_top20_responsible_copy($html) {
    if (is_admin() || !is_page(1781) || !is_string($html)) {
        return $html;
    }
    return strtr($html, array(
        'Projected ROI · ~2 years <b>50%+</b>' => 'Investment outcome <b>Subject to assessment</b>',
        'Projected ROI · ~2 years <b>70%+</b>' => 'Project outcome <b>Subject to feasibility</b>'
    ));
}
foreach (array('the_content', 'elementor/frontend/the_content', 'elementor/widget/render_content') as $hook) {
    add_filter($hook, 'dpd_phase279_top20_responsible_copy', PHP_INT_MAX);
}
