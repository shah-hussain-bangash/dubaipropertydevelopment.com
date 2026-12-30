<?php
/**
 * Phase 294: exact-match page-specific rendering filter.
 * Public verification: 6/10 targeted labels corrected. Four remained.
 * Rollback: deactivate standalone Phase 294 snippet.
 */
function dpd_phase294_top50_responsible_copy($html) {
    if (is_admin() || !is_page(40735) || !is_string($html)) return $html;
    return strtr($html, array(
        'Projected ROI · ~2 years <b>50%+</b>' => 'Investment outcome <b>Subject to assessment</b>',
        'Projected ROI · ~2 years<b>50%+</b>' => 'Investment outcome <b>Subject to assessment</b>',
        'Projected ROI · ~2 years <b>70%+</b>' => 'Project outcome <b>Subject to feasibility</b>',
        'Projected ROI · ~2 years<b>70%+</b>' => 'Project outcome <b>Subject to feasibility</b>'
    ));
}
foreach (array('the_content', 'elementor/frontend/the_content', 'elementor/widget/render_content') as $hook) add_filter($hook, 'dpd_phase294_top50_responsible_copy', PHP_INT_MAX);
