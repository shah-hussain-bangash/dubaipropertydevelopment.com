<?php
// Phase 84 revision of active Phase 78 rule. Omit opening PHP tag when using snippet editor.
function dpd_phase78_directory_research($content) {
    if (!is_page(1993) || !is_string($content)) {
        return $content;
    }
    $old = <<<'HTML'
<p>Compare company names with the records available from the Dubai Land Department. For broader market context, read our <a href="/dubai-property-market-analysis/">Dubai property market analysis</a> covering transaction activity, completed development supply and the limitations of citywide statistics.</p>
HTML;
    $new = <<<'HTML'
<p>Use the A–Z directory to find a Dubai real estate developer by its company name. Compare the legal name with the project documents, then look it up in the <a href="https://dubailand.gov.ae/en/eservices/approved-real-estate-developers/approved-developers/" target="_blank" rel="noopener noreferrer">Dubai Land Department licensed developer register</a>. Separately, check the individual project through the <a href="https://dubailand.gov.ae/en/eservices/real-estate-project-status-landing" target="_blank" rel="noopener noreferrer">Dubai Land Department project status service</a>. A directory listing is not proof of current registration or project approval.</p><p>For broader market context, read our <a href="/dubai-property-market-analysis/">Dubai property market analysis</a> covering transaction activity, completed development supply and the limitations of citywide statistics. To explore project and partnership enquiry routes, visit <a href="/">Dubai property development and investment options</a>.</p>
HTML;
    if (substr_count($content, $old) === 1) {
        $content = str_replace($old, $new, $content);
    }
    $old_link = '<a href="https://dubaipropertydevelopment.com/top-50-property-developers-in-dubai/" target="_blank" rel="noopener">Top 50 developers in Dubai</a>';
    $new_link = '<a href="https://dubaipropertydevelopment.com/top-50-property-developers-in-dubai/">Top 50 developers in Dubai</a>';
    if (substr_count($content, $old_link) === 1) {
        $content = str_replace($old_link, $new_link, $content);
    }
    return $content;
}
foreach (array('the_content', 'elementor/frontend/the_content', 'elementor/widget/render_content') as $hook) {
    add_filter($hook, 'dpd_phase78_directory_research', PHP_INT_MAX);
}
