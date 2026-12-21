# Phase 95 — Mobile Lighthouse regression / Core Web Vitals diagnosis

Date: 21 December 2026, 15:08 Dubai time. Target: https://dubaipropertydevelopment.com/. 
[Fresh PageSpeed Insights report](https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/lqyeskyyihl7473qmfywf8?form_factor=mobile).

## Observations
PSI mobile field data: No Data. Single mobile Lighthouse 13.8.0 lab run, emulated Moto G Power, slow 4G, initial load, HeadlessChromium 159.0.8154.58. Historical baseline from 17 Dec: [CSV](../pagespeed/baseline-2026-12-17.csv). This is a descriptive comparison of individual runs, not a controlled experiment or field-level trend.

| Lab metric | 17 Dec | 21 Dec |
|---|---:|---:|
| Performance | 76 | 35 |
| Accessibility | 100 | 97 |
| Best practices | 100 | 100 |
| SEO | 100 | 100 |
| FCP (s) | 1.4 | 2.6 |
| LCP (s) | 3.1 | 11.3 |
| TBT (ms) | 50 | 220 |
| CLS | 0.36 | 0.778 |
| Speed index (s) | 2.5 | 9.1 |

Lighthouse layout-shift culprit insight: section.signature-cover > div.skyline-scene > div.skyline-photo-stage > img scored 0.778, displayed markup included src, data-src, empty alt, fetchpriority=high and decoding=async. No width/height attributes shown in truncated audit snippet; confirm source and computed layout before change. A separate group involving brand small text and Montserrat web font had rounded score 0.000. No claim of measured root cause beyond affected element. LCP breakdown/discovery expansion timed out; precise LCP element not confirmed.

| Diagnostic | Estimated opportunity |
|---|---:|
| Render blocking | 1,440 ms |
| Cache lifetimes | 823 KiB |
| Image delivery | 521 KiB |
| Unused JS | 711 KiB |
| Unused CSS | 200 KiB |
| Legacy JS / minify JS | 29 KiB each (overlapping estimates possible) |
| Total network payload | 2,708 KiB |
| Main-thread work | 2.7 s |
| Long main-thread tasks | 9 |

Savings are Lighthouse estimates, not additive or actual savings.

## Implementation plan (not deployed)
1. Reconnect authorized WordPress session; capture actual homepage hero HTML/CSS and existing plugin/cache settings before changes. Confirm responsive image intrinsic dimensions, final stage size and whether lazy-load rewrites the image. Restore correct dimensions/aspect ratio and reserve stage dimensions in critical CSS; preserve intended hero crop and layout at all breakpoints. Do not assume a fixed aspect ratio. Hero already has high fetch priority; verify whether src is directly discoverable and avoid additional preload unless trace warrants.
2. Determine actual LCP node and time breakdown. If image is LCP, resize and modern-encode a preserved equivalent, verify responsive srcset/sizes and exclusion from lazy load; avoid duplicative download.
3. Inspect render-blocking CSS and JS dependencies; scope deferred scripts only after form, navigation, translation, analytics and responsive regression tests. Never indiscriminately delay all scripts. Cache static assets with safe versioning; preserve dynamic user/admin behavior.
4. Retest same mobile URL under comparable settings, report median of three runs before/after where possible. Confirm desktop and mobile hero, navigation, contact forms, metadata and Google indexability, with rollback. Field CWV remains pending sufficient real-user data.
5. Design goals (not guaranteed): LCP ≤2.5s, CLS ≤0.1, INP ≤200ms at field p75. [Google Web Vitals](https://web.dev/articles/vitals) and [CLS optimization](https://web.dev/articles/optimize-cls).

## Status
Fresh lab diagnostics and baseline comparison verified. Connected local browser returned zero tabs on two attempts; authenticated WordPress editing unavailable. The public report was obtained via separate public browser. No site modification or performance gain claimed. Do not deploy speculative edits. Restore WordPress access to inspect source and implement the specific hero repair safely.
