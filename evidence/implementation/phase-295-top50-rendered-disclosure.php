<?php
/** Phase 295: page-scoped rendered offer and hypothetical scenario clarification. Rollback: deactivate standalone snippet. */
function dpd_phase295_rendered_offer_disclosure() {
    if (is_admin() || !is_page(40735)) return;
    ?>
<script>
(function () {
    'use strict';
    var seen = new WeakSet();
    function replaceText(el, from, to) {
        if (!el) return;
        Array.from(el.childNodes).forEach(function (n) {
            if (n.nodeType === 3 && n.nodeValue.trim() === from) n.nodeValue = to;
        });
    }
    function clarify(box) {
        var top = box.querySelector('.roi-top > div');
        replaceText(top, 'Projected ROI', 'Hypothetical return');
        box.querySelectorAll('.roi-pair > div').forEach(function (el) {
            replaceText(el, 'Projected profit', 'Example profit');
        });
        replaceText(box.querySelector('.roi-total'), 'Projected total', 'Example total');
        Array.from(box.children).forEach(function (el) {
            if (el.tagName !== 'SMALL') return;
            if (el.textContent.trim() === 'Explore the potential') el.textContent = 'Hypothetical examples — not forecasts';
            if (el.textContent.trim() === 'Illustration only. Returns are not guaranteed.') el.textContent = 'Fixed hypothetical assumptions, not expected returns. Excludes costs and fees; actual returns may be lower or negative and capital may be lost.';
        });
    }
    function update(root) {
        root.querySelectorAll('a.article-invest .offer-stats > div').forEach(function (el) {
            var b = el.querySelector('b');
            if (!b) return;
            var v = b.textContent.trim();
            if (v !== '50%+' && v !== '70%+') return;
            if (el.firstChild && el.firstChild.nodeType === 3 && el.firstChild.nodeValue.trim() === 'Projected ROI · ~2 years') {
                el.firstChild.nodeValue = v === '50%+' ? 'Investment outcome' : 'Project outcome';
                b.textContent = v === '50%+' ? 'Subject to assessment' : 'Subject to feasibility';
            }
        });
        root.querySelectorAll('.read-options .read-option').forEach(function (el) {
            var em = el.querySelector('em'), p = el.querySelector('p');
            if (!em || !p || em.textContent.trim() !== 'Projected ROI · ~2 years') return;
            if (p.textContent.trim() !== 'Pooled from AED 500K · 50%+Partnership from AED 5M · 70%+') return;
            em.textContent = 'Subject to assessment and feasibility';
            replaceText(p, 'Pooled from AED 500K · 50%+', 'Pooled from AED 500K');
            replaceText(p, 'Partnership from AED 5M · 70%+', 'Partnership from AED 5M');
        });
        root.querySelectorAll('aside.roi-box[aria-label="Investment examples"]').forEach(function (box) {
            clarify(box);
            if (!seen.has(box)) {
                seen.add(box);
                new MutationObserver(function () { clarify(box); }).observe(box, {childList:true,subtree:true,characterData:true});
            }
        });
    }
    function init() {
        var root = document.querySelector('.elementor-40735');
        if (!root) return;
        update(root);
        var observer = new MutationObserver(function () { update(root); });
        observer.observe(root, {childList:true,subtree:true});
        setTimeout(function () { observer.disconnect(); }, 10000);
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, {once:true}); else init();
}());
</script>
<?php
}
add_action('wp_footer', 'dpd_phase295_rendered_offer_disclosure', 99);
