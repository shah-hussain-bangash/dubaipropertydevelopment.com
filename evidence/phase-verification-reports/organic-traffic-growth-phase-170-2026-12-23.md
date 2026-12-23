# Phase 170 — Sustainable caching assessment and responsive hero delivery

**Verification date:** 23 December 2026 (Dubai)  
**Target:** [DubaiPropertyDevelopment.com](https://dubaipropertydevelopment.com/)  
**Status:** Responsive source and preload implementation published and verified; mobile transfer savings and cache migration pending.

## Cache alternative and backup gate

- Prior Phase 169 confirmed exhaustion of the free optimization service's resource allowance. WordPress disclosed an Apache environment; the free WP Super Cache Simple mode is an appropriate candidate because it can serve static cache files without Expert mode's rewrite changes. LiteSpeed server-level caching prerequisites were not established.
- UpdraftPlus listed a combined file/database restore point dated 16 December and separate file and database backups dated 17 December. These predated recent changes and were not restore-tested. No recurring backup schedule or remote storage was configured.
- Owner authorized a fresh backup before migration, conditional on safe compatibility checks. Existing backup archives already use significant disk capacity and available hosting storage could not be verified. The full-backup dialog was inspected and cancelled without execution. No cache cutover, new plugin activation, purge, deletion of prior backups, subscription or hosting configuration change was performed.
- Before migration: verify free disk, independent recent recoverable files/database backup, and rollback access; record cache configuration, deactivate the previous page-cache plugin before activating any replacement, verify drop-ins and exclusions, enable Simple caching conservatively, test public and logged-in responses, forms, redirects, analytics, sitemaps and parameterized URLs. Avoid global aggressive preloading or script changes while origin reliability remains unresolved.

## Responsive hero delivery implementation

WordPress media edit preview exposed an existing derivative of the original hero AVIF. Opened the derivative independently and verified successful decoding and dimensions of 1536×768 versus the original 1774×887; same 2:1 aspect ratio. This is about 25% fewer pixels, not proven byte savings.

- Located the existing Elementor skyline/headline/calculator HTML widget and copied its exact existing editor text before modification.
- Added only responsive `srcset` and `sizes="(max-width: 800px) 100vw, 1774px"` to the original hero image, preserving its original src, dimensions, eager loading, high fetch priority, decoding and all unrelated markup.
- Independently located the existing homepage-specific preload code and matched `imagesrcset` and `imagesizes` to the image candidates. Preserved existing script deferral, homepage scope and mobile lighting CSS. Both editor changes were verified and published; no duplicate preload or new plugin.
- Elementor mobile preview displayed the main headline, links and enquiry form control and exposed the exact responsive image attribute. Fresh public homepage markup verified matching preload and image candidates, full-size desktop image selection, preserved headline, form elements and Phase 169 layout rule. Script-created lighting layers retained the responsive candidates in their data attributes; exact mobile runtime selection was not confirmed.
- Existing source references remain available for rollback. Form presence is not submission or lead delivery verification.

## Mobile lab comparison

Individual PageSpeed Insights Lighthouse 13.9.0 simulated mobile runs; field data unavailable.

| Metric | Phase 169 post-change | Phase 170 (14:20:45) |
|---|---:|---:|
| Performance | 46 | 57 |
| FCP (s) | 2.599 | 2.575 |
| LCP (s) | 10.798 | 12.025 |
| TBT (ms) | 701 | 290 |
| CLS | 0.000 | 0.020 |

The report still identifies the full-size original image (753.1 KiB) with an estimated 497 KiB compression opportunity. Therefore responsive markup is verified, but actual mobile image transfer savings and overall speed recovery are not established. LCP worsened in this run; variation in individual lab runs is not attributed to the image change. No real-user CWV, rankings, traffic or conversion uplift claimed.

## Next gates

1. Verify hosting free-disk and backup recoverability, preferably with off-server backup; complete explicitly authorized migration only when safe.
2. Investigate actual mobile resource selection and interaction with lazy-loading and cloned decorative layers; use a visually matched lower-byte image, ensure responsive preload and source selection agree, and test transfer sizes on repeat mobile lab runs.
3. Investigate server-origin latency and render-blocking JavaScript while preserving commercial forms, consent and analytics.

**References:** [WP Super Cache official plugin documentation](https://wordpress.org/plugins/wp-super-cache/) · [LiteSpeed Cache official plugin documentation](https://wordpress.org/plugins/litespeed-cache/).

Sanitized report excludes raw backup/archive details, credentials, account IDs, server paths, private screenshots, analytics and subscription usage figures.
