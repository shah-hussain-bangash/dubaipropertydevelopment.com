# Phase 169 — Mobile performance, cache availability and layout stability

**Verification date:** 23 December 2026 (Dubai)  
**Target:** [Homepage](https://dubaipropertydevelopment.com/)  
**Status:** Scoped production CSS correction published and independently verified. Overall mobile speed and real-user Core Web Vitals recovery remain pending.

## Measured diagnostics

Google Search Console Core Web Vitals (updated 22 December) reported insufficient usage data for both mobile and desktop. PageSpeed Insights likewise provided no field data. The following are individual simulated mobile Lighthouse 13.9.0 runs, not real-user measurements.

| Metric | Baseline 1 (13:31:57) | Baseline 2 (13:34:43) | Post-change (13:37:56) |
|---|---:|---:|---:|
| Performance score | 52 | 40 | 46 |
| FCP (s) | 2.588 | 2.581 | 2.599 |
| LCP (s) | 11.212 | 10.678 | 10.798 |
| TBT (ms) | 447 | 331 | 701 |
| CLS | 0.000 | 0.320 | 0.000 |

WordPress Site Health median response was 771 ms against the report's recommended 600 ms threshold (previous snapshot 793 ms). The difference is natural measurement variability, not an attributed change. Lighthouse's first run observed slow document response, render-blocking assets, unused scripts/styles, and an approximately 753 KiB hero image with estimated 497 KiB compression opportunity. The published markup already had dimensions, eager load, fetch priority and an image preload, so these were not duplicated.

## Cache availability

The WordPress NitroPack dashboard reported zero optimized pages, exceeded resource allowances, existing cache warmup and update invalidation, and an upcoming allowance reset. Vendor documentation confirms optimization stops when monthly resource limits are exhausted. This provides an evidence-based explanation for the unavailable optimizations, not proof of the Phase 168 origin errors. No subscription changes, cache replacement, global purge or new cache plugin were authorized or executed.

## Production implementation

Baseline 2 Lighthouse attributed its 0.320 layout shift to the empty, absolutely positioned, aria-hidden decorative skyline lighting layer. Published a reversible CSS-only WPCode snippet, scoped to the homepage and mobile screen width, to hide that layer and stop its animation:

```css
@media (max-width: 800px) {
  body.home .signature-cover .skyline-light[aria-hidden="true"] {
    display: none !important;
    animation: none !important;
  }
}
```

- Editor confirmed creation, saved active status and exact rule.
- Fresh independent public homepage confirmed rule publication, one matching decorative element, hero image and heading, navigation and form elements. Desktop viewport retained decorative layer display; first hero image retained high fetch priority.
- Post-deployment mobile lab run reported CLS 0.000, with the previously identified lighting element absent from the layout shift culprits. Earlier baseline also had zero CLS; repeat tests are required to establish durable improvement.
- Performance score improved relative to baseline 2 but remained below baseline 1; LCP remained poor, and TBT increased. No aggregate speed, conversion, traffic, ranking or real-user CWV uplift is claimed.
- Existing cache settings, hero content, metadata and lead pathways retained. Form presence verified, not submission or conversion delivery.

## Next gates

1. Resolve resource allowance exhaustion through owner-authorized cache strategy; reassess on allowance reset or after a safely staged replacement. Do not operate parallel page-cache plugins.
2. Produce a smaller, visually matched hero asset, preferably responsive sizes; verify existing preload and actual requested source coordinate before replacing any URL. Preserve original for rollback.
3. Audit script and style dependency chains with comparable mobile runs; protect interactive navigation, forms, consent and analytics from broad deferral changes.
4. Correlate intermittent origin errors with hosting logs when access is available. Repeat WordPress response and Google retrieval checks.
5. Monitor repeated lab tests and real-user CrUX if sufficient usage emerges.

**Vendor reference:** [NitroPack resource-limit behavior](https://support.nitropack.io/en/articles/8390376-what-happens-if-i-reach-my-pageviews-or-cdn-limit)

Public evidence excludes account identifiers, raw analytics/usage figures, billing information, credentials, server details, private screenshots and logs.
