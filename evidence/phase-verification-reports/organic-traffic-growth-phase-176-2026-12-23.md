# Phase 176 — Mobile lab revalidation and scoped decorative rendering optimization

**Verified:** 23 December 2026 (Dubai)  
**Scope:** Homepage existing Elementor interaction widget, repeat Google PageSpeed Insights mobile lab tests, Search Console Core Web Vitals.

## Diagnosis

Search Console reported insufficient usage data in the last 90 days for both device types; PageSpeed Insights also showed no field data. Do not claim field CWV status, INP, or SEO uplift from lab measurements.

Fresh mobile baseline: performance 57, LCP 7.398 s, FCP 2.599 s, TBT 373 ms, CLS 0.000. The homepage interaction script mounts a decorative continuously animated canvas (34 particles) and seven cloned hero-image lighting layers plus seven bulb overlays. These are separate from commercial content, lead listener and form controls. The Phase 171 hero source and matching preload were intact; original-image compression remains pending source access.

## Published change

Used existing Elementor HTML interaction widget; copied its pre-change code for rollback. Guarded only the two decorative initialization calls against a viewport at or below 800 CSS pixels or a reduced-motion preference. Remaining interaction script, hero asset, preload, copy, navigation, chatbot and form unchanged. Guard runs on initial page load; dynamic resizing is not a supported transition test. Desktop users without reduced-motion preference retain the original effects.

Exact edited code verified in editor before publication; new guard verified in live homepage DOM. Desktop continued to mount one canvas and seven lighting clones. Main image decoded, calls-to-action and enquiry form present, lead listener and chatbot present. Tested toggling the investment panel and restored its initial selection; no enquiry submitted. Connected-browser 390px viewport attempt did not actually change the observed viewport, so no independent live mobile DOM/visual confirmation or complete cross-device regression claim. Fresh Lighthouse invoked its simulated mobile device.

## Mobile lab evidence

Fresh post-change audit: https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/ssgt1c1ug5tpih6izhhapu?form_factor=mobile

| Metric | Phase 172 | Phase 176 fresh baseline | Phase 176 after |
|---|---:|---:|---:|
| Performance | 65 | 57 | 62 |
| LCP (s) | 7.308 | 7.398 | 7.345 |
| FCP (s) | 2.576 | 2.599 | 2.574 |
| TBT (ms) | 173 | 373 | 239 |
| CLS | 0.020 | 0.000 | 0.000 |

TBT reduced 35.92% versus immediate baseline; LCP improved only 53 ms (~0.72%). Post-change score lower than Phase 172; individual run variability and no sustained field improvement claimed.

Remaining estimated opportunities: document request latency 1,390 ms; render-blocking requests 1,440 ms; image delivery 369 KiB; unused JavaScript 267 KiB. LCP trace breakdown shows TTFB 1,490 ms, resource load delay 160 ms, resource load duration 100 ms and element render delay 1,220 ms. Trace timings differ from the simulated LCP score; these are not independent additive savings.

## Next steps

Investigate narrowly scoped render-blocking dependencies, origin/server and cache readiness, and further actual hero compression. Revalidate mobile visual behavior using a working viewport/real device, confirm lead delivery separately with permission, and repeat lab tests and real-user monitoring. No user-facing content or metadata, GA4 settings, hosting, or caching changes in this phase.

Public technical evidence only. No private analytics, admin screenshots, internal identifiers, credentials, visitor records, or full proprietary widget source published.
