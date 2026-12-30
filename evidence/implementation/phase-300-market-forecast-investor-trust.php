<?php
// Phase 300: active page-specific rendering filter. Deactivate snippet to roll back.
function dpd_phase300_forecast_trust_copy($html) {
    if (is_admin() || !is_page(45198) || !is_string($html)) return $html;
    $groups = array(
        array(array('6833259','1c16153'), array('888036d','f72c3ed'), 'Evaluating Dubai Property Investment Opportunities', '<p>Assess a property\'s investment potential using comparable completed sales, registered rental evidence, the building\'s condition and the expected holding period. A citywide forecast cannot establish that an individual apartment, villa or commercial unit will appreciate.</p><p>Compare the total purchase cost, recurring expenses and likely resale liquidity. For off-plan properties, evaluate the developer\'s track record, construction milestones and payment schedule. Model a downside scenario as well as a base case before making a commitment.</p>'),
        array(array('9c9f6b4','fa4ccb7'), array('3d85889','837837c'), 'Calculating Gross and Net Rental Yield', '<p>Gross annual rental yield is annual rent divided by the purchase price, multiplied by 100. Net rental yield is estimated annual income after vacancy, service charges, maintenance, insurance and management costs, divided by the total acquisition cost, multiplied by 100.</p><p>Use comparable rental contracts and current property-specific costs rather than a generic percentage. Financing costs affect cash flow, and resale values can rise or fall. Rental yield is not the same as total investment return.</p>'),
        array(array('1db6333','218fbc1'), array('5decc19','bd96226'), 'Comparing Dubai Neighbourhoods and Property Types', '<p>Compare neighbourhoods by recent completed transactions, rental demand, competing supply, transport access, building quality and ongoing ownership costs. Residential, commercial and off-plan properties have different tenant, completion and liquidity risks.</p><p>Review the specific project and unit rather than assuming that a popular district will outperform. Verify project and developer information with official records, and obtain independent advice where needed. Market growth does not guarantee individual returns.</p>'),
        array(array('42f1001','bc0df79'), array('926394b','dfc0e2a'), 'Stress-Testing Property Cash Flow and Total Return', '<p>Estimate cash flow under several assumptions for rental income, vacancy, operating costs and financing. Include acquisition and sale expenses when calculating total return, and distinguish rental income from potential capital appreciation.</p><p>Test the impact of weaker rental demand, delayed handover or lower resale prices. A property may produce lower income than expected or lose value; no market forecast can guarantee a stable cash flow or a profitable exit.</p>')
    );
    foreach ($groups as $g) {
        $ids = implode('|', $g[0]);
        $pattern = '~(<div\b(?=[^>]*\bdata-id=["\x27](?:' . $ids . ')["\x27])[^>]*>\s*<div\b[^>]*>)(.*?)(</div>\s*</div>)~is';
        $updated = preg_replace_callback($pattern, function($m) use ($g) {
            if (preg_match('~<(?:a|div)\b~i', $m[2])) return $m[0];
            return $m[1] . $g[3] . $m[3];
        }, $html);
        if (is_string($updated)) $html = $updated;
        $heading_ids = implode('|', $g[1]);
        $heading_pattern = '~(<div\b(?=[^>]*\bdata-id=["\x27](?:' . $heading_ids . ')["\x27])[^>]*>\s*<div\b[^>]*>\s*<h2\b[^>]*>)[^<]*(</h2>\s*</div>\s*</div>)~i';
        $updated = preg_replace_callback($heading_pattern, function($m) use ($g) {
            return $m[1] . esc_html($g[2]) . $m[2];
        }, $html);
        if (is_string($updated)) $html = $updated;
    }
    return $html;
}
add_filter('elementor/frontend/the_content', 'dpd_phase300_forecast_trust_copy', PHP_INT_MAX);
add_filter('the_content', 'dpd_phase300_forecast_trust_copy', PHP_INT_MAX);
