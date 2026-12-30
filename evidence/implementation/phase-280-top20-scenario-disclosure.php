<?php
// Phase 280: deployed via Code Snippets (omit opening PHP tag there).
// Rollback: deactivate this snippet only; recheck both calculator modes.
function dpd_phase280_scenario_disclosure() {
    if (is_admin() || !is_page(1781)) { return; }
    ?>
    <script>
    (function () {
        'use strict';
        var labels = {
            'Projected ROI': 'Assumed return',
            'Projected profit': 'Illustrative gain',
            'Projected total': 'Illustrative total'
        };
        function clarify(box) {
            box.querySelectorAll('.roi-results div').forEach(function (el) {
                Array.from(el.childNodes).forEach(function (node) {
                    if (node.nodeType === 3 && Object.prototype.hasOwnProperty.call(labels, node.textContent.trim())) {
                        node.textContent = labels[node.textContent.trim()];
                    }
                });
            });
            Array.from(box.children).forEach(function (el) {
                if (el.tagName !== 'SMALL') { return; }
                var text = el.textContent.trim().toLowerCase();
                if (text === 'explore the potential') {
                    el.textContent = 'Hypothetical examples — not forecasts';
                } else if (text === 'illustration only. returns are not guaranteed.') {
                    el.textContent = 'Fixed hypothetical assumptions, not expected returns. Simple arithmetic excludes costs and fees; actual returns may be lower or negative and capital may be lost.';
                }
            });
        }
        function attach() {
            var box = document.querySelector('aside.roi-box[aria-label="Investment examples"]');
            if (!box) { return false; }
            clarify(box);
            new MutationObserver(function () { clarify(box); }).observe(box, {childList:true, subtree:true, characterData:true});
            return true;
        }
        function init() {
            if (attach() || !document.body) { return; }
            var observer = new MutationObserver(function () {
                if (attach()) { observer.disconnect(); }
            });
            observer.observe(document.body, {childList:true, subtree:true});
            setTimeout(function () { observer.disconnect(); }, 10000);
        }
        if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', init, {once:true}); }
        else { init(); }
    }());
    </script>
    <?php
}
add_action('wp_footer', 'dpd_phase280_scenario_disclosure', 99);
