<?php
// Phase 72 — exact page-scoped WordPress rendering rule. Code Snippets manages opening PHP tag.
function dpd_top20_phase72_intro($html) {
    if (is_admin() || !is_page(1781) || !is_string($html)) {
        return $html;
    }
    $old = array(
        '<p class="dp-intro">Explore signature projects, compare developers and request brochures.</p>',
        '<p class="dp-intro">Compare 20 Dubai property developers through examples of their work. Project names are reference points for your research. Check current availability on each project page.</p>'
    );
    $new = '<p class="dp-intro">Compare 20 featured Dubai real estate developers by their projects, communities and available brochures. This editorial shortlist includes Zenith Developer and is not an independent performance ranking. Verify project details and availability before enquiring.</p>';
    return str_replace($old, $new, $html);
}
foreach (array('the_content', 'elementor/frontend/the_content', 'elementor/widget/render_content') as $hook) {
    add_filter($hook, 'dpd_top20_phase72_intro', PHP_INT_MAX);
}
