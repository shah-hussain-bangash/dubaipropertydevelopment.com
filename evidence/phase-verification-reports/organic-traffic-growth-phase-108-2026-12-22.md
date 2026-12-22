# Phase 108 — Mobile performance optimization and repeatable verification
**22 December 2026 (Dubai, GMT+4)** · https://dubaipropertydevelopment.com/

## Baseline and diagnosis
Fresh PageSpeed Insights mobile run at 08:57, Lighthouse 13.9.0, Moto G Power / Slow 4G. No CrUX field data. LCP element is the homepage hero image, 1774 × 887; original resource size 753.1 KiB (771,170 bytes), estimated compression opportunity 497.0 KiB. Logo 24.3 KiB with estimated 24.0 KiB opportunity (545 × 566 source versus 65 × 65 display). Baseline estimated document latency 1,420 ms and render-blocking opportunity 1,460 ms. LCP diagnostic subparts (trace values, not directly comparable with simulated LCP): TTFB 1,520 ms, resource load delay 180 ms, load duration 430 ms, render delay 1,270 ms. Google Fonts CSS requests for Montserrat, Inter and DM Sans appeared in render-blocking list. Existing head contained DNS prefetch for fonts.googleapis.com and crossorigin preconnect for fonts.gstatic.com, but no preconnect to the stylesheets' origin.

## Image experiment — NOT deployed
Media Library confirmed attachment 46497, original PNG, currently delivered AVIF URL with 1774 × 887 dimensions; UI reported 753 KB. Prepared a restricted administrator-only one-asset WebP derivative script (snippet 18). It validates fixed original/current filenames, dimensions and output format, does not overwrite originals, and attempts one separate output with quality 76. No success notice observed, attempted direct public validation timed out; derivative creation and byte savings unverified. Deactivated snippet 18 and verified its switch returned to Activate. No replacement of live image/preload, no bulk processing, no plugin installation, no purchase. The original remains active. [Inactive experiment code](../../implementation/phase-108-hero-preparation-experiment-INACTIVE-2026-12-22.php). It is possible an unused derivative was created; do not assume it exists or delete without verification.

## Production change
Snippet 19, front-end scope, early wp_head hook (priority 0), guarded to homepage and non-preview. Adds one preconnect to existing font stylesheet origin. No new third-party destination, CSS changes, font changes, dependency removal, site-wide cache or plugin changes. Exact code [here](../../implementation/phase-108-homepage-font-preconnect-2026-12-22.php). Rollback: deactivate snippet 19; confirm stylesheet-origin hint absent and original fonts remain.

## Verification
- Saved editor status checked, front-end-only scope. Fresh live homepage DOM confirmed exactly one Google Fonts stylesheet-origin preconnect before the Jost, Montserrat and Inter stylesheet references; prior fonts.gstatic.com crossorigin hint remained.
- Separate public partnership article returned its canonical and zero Google Fonts stylesheet-origin preconnects: confirms scope on the tested non-homepage.
- Homepage original hero source and matching preload retained, all seven overlay images and three forms present; title, canonical, robots index/follow, and description preserved.
- Live menu expanded correctly and hero calculator switched its illustrative value and selected state; restored prior calculator selection and closed menu. No form submission; no captured browser errors. This is control QA, not lead-event or conversion verification.

## Mobile lab results (same Lighthouse version and device)
| Metric | Baseline 08:57 | Retest 09:04 | Repeat 09:04 |
|---|---:|---:|---:|
| Performance | 61 | 61 | 63 |
| LCP (s) | 10.6 | 10.8 | 10.6 |
| CLS | 0 | 0 | 0 |
| TBT (ms) | 150 | 190 | 10 |
| FCP (s) | 2.6 | 2.6 | 2.7 |
| Speed Index (s) | 8.9 | 8.3 | 7.9 |
| Accessibility | 97 | 97 | 97 |
| Best Practices | 100 | 100 | 100 |
| SEO | 100 | 100 | 100 |
| Render-blocking estimated opportunity (ms) | 1460 | 1410 | 1560 |
| Document-latency estimated opportunity (ms) | 1420 | 1360 | 1300 |
| Image estimated opportunity (KiB) | 521 | 521 | 521 |

- [Baseline](https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/74oytdxth58p477lmakm9l?form_factor=mobile)
- [First retest](https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/2e1k5o9cz1qgjwpoijsfgz?form_factor=mobile)
- [Repeat retest](https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/u9bzmjnvxqwmp0m2a8ah0a?form_factor=mobile)

**Decision:** retain narrowly scoped verified hint. Speed Index lower in both individual runs; TBT varied, LCP unchanged to one decimal in repeat and slightly worse in first. Score 63 is not proof of an attributable or sustained improvement. CLS 0 retained. No actual field Core Web Vitals, INP measurement, indexing, traffic, or lead uplift claimed. Earlier Phase 95 lab used 13.8.0, so compare within today's 13.9.0 runs first.

## Next
Provide the source PNG or a verified compressed alternative for offline encoding at same geometry with visual and byte validation; upload a separate media asset, update matched hero and preload references only after verification. Investigate server response time/cache configuration with authorized hosting access before changing global caching. Assess theme/Elementor dependency graph for eliminating unnecessary resources without damaging forms. No claim of passing Core Web Vitals.