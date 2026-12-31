<?php
add_action('wp_footer', function () {
    if (is_admin() || !is_page(1999)) { return; }
    ?>
    <script id="dpd-phase-318-agency-registration">
    (() => {
        const target = '/real-estate-agency/#agency-registration';
        const hero = document.querySelector('.dp-city .dp-links');
        if (hero && !hero.querySelector('a[data-dpd-agency-registration]')) {
            const link = document.createElement('a');
            link.href = target;
            link.textContent = 'Register your agency';
            link.setAttribute('data-dpd-agency-registration', 'true');
            hero.appendChild(link);
        }
        document.querySelectorAll('.dp-links a[href="/real-estate-agency/"]').forEach(link => {
            if (link.textContent.trim() === 'Agency partnerships') {
                link.href = target;
                link.textContent = 'Agency partnership enquiry';
            }
        });
    })();
    </script>
    <?php
}, 100);
