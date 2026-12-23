# Phase 177 — Homepage render-blocking CSS and font loading

**Date:** 23 December 2026 (Dubai time)  
**Scope:** https://dubaipropertydevelopment.com/ — public technical evidence only.

## Baseline and dependency audit
Phase 176 mobile Lighthouse baseline: 62 performance, LCP 7.345 s, FCP 2.574 s, TBT 239 ms, CLS 0.000. Public report: https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/ssgt1c1ug5tpih6izhhapu?form_factor=mobile

- The homepage Elementor inline CSS imports DM Sans with weights 400, 500, 600, 700 and display=swap. Existing preconnects to Google font origins were verified; the imported stylesheet itself had no early preload.
- Computed text styles showed DM Sans as the main family, with Montserrat and Inter also present. Do not assume all other fonts are unused in responsive or interactive states.
- Baseline public Lighthouse estimated 1,440 ms render-blocking opportunity and 222 KiB unused CSS. Examples: Houzez main CSS 43.3 KiB, Bootstrap 29.5 KiB, WordPress block editor 16.7 KiB, WordPress components 14.6 KiB, Landbot CSS 56.8 KiB estimated unused. These are single-run coverage estimates, not safely removable bytes.
- The public audit confirmed WordPress block-editor and component CSS, distinct from admin-only styles observed in the signed-in browser. Dependencies were not removed without interaction/responsive coverage.

## Implemented and verified
Updated the existing homepage-only early font preconnect snippet at wp_head priority 0, adding one resource hint for the exact existing imported stylesheet:

```html
<link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&amp;display=swap">
```

Preserved the original CSS import, preconnect, font weights and swap behavior. Existing front-page, preview and admin guards retained. Code was checked before saving and the live homepage head verified after reloading. Exactly one matching font hint, original hero image preload, heading font, three form controls (search, enquiry, chat), and existing lead listener markup were observed. The hint was absent from the separate developer guide. No new enquiry was submitted; actual GA4 receipt was not retested. No theme, plugin, stylesheet removal, cache or server configuration change.

Rationale: https://web.dev/learn/performance/optimize-resource-loading — preloading an imported stylesheet can mitigate late discovery while keeping the existing cascade. Rollback: remove only the added preload echo and comment from the existing snippet; retain the previous preconnect and guards.

## Mobile lab validation
All runs: public mobile PageSpeed Insights, Lighthouse 13.9.0, emulated Moto G Power, slow 4G, single initial page load.

| Metric | Phase 176 | Phase 177 run 1 (15:34) | Phase 177 run 2 (15:35) |
|---|---:|---:|---:|
| Performance | 62 | 52 | 66 |
| LCP (s) | 7.345 | 7.244 | 7.218 |
| FCP (s) | 2.574 | 2.606 | 2.578 |
| TBT (ms) | 239 | 547 | 155 |
| CLS (displayed) | 0.000 | 0.000 | 0.023 |
| Render-blocking estimated savings (ms) | 1440 | 1390 | 1490 |
| Unused CSS estimated savings (KiB) | 222 | 222 | 222 |

Run 1: https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/c5kfh1moicnu47nrb52jig?form_factor=mobile  
Run 2: https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/2nviaxrjluonavpdjo02mi?form_factor=mobile

Both post-change LCP measurements were marginally lower (101 and 127 ms); the repeat score improved by four points, but the first score fell by ten. TBT fluctuated markedly, and remaining CSS estimate did not change. The scoped hint is retained given its reversible nature and preserved page behavior, not a proven causal performance gain. No field data available in PSI; no claim of real-user Core Web Vitals recovery, SEO uplift or conversion improvement. No independent mobile visual interaction test performed.

Repeat trace LCP element remains eager high-priority 1536×768 hero image. Trace subparts: TTFB 1380 ms, load delay 160 ms, load duration 70 ms, element render delay 730 ms. Trace timings are distinct from simulated LCP metric. Remaining estimated opportunities include 1490 ms render-blocking, 1280 ms document latency, 369 KiB improved image delivery, 266 KiB unused JavaScript. Prioritize server response, original-image compression and dependency-aware CSS coverage including responsive menu, forms, popups, and chatbot before removing assets.

Public evidence excludes private analytics, account identifiers, screenshots, hosting logs and customer data.
