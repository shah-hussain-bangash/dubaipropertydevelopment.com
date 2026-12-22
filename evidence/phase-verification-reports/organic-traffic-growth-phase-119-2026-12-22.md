# Phase 119 — Mobile performance audit and guarded hero derivative experiment

**22 December 2026 (Dubai)** · https://dubaipropertydevelopment.com/

## Comparable live lab tests

PageSpeed Insights mobile, Lighthouse 13.9.0, Headless Chromium 159, emulated Moto G Power, Slow 4G, initial page load; no CrUX field data in either report.

| Metric | 11:36 baseline | 11:40 repeat (unchanged production) |
|---|---:|---:|
| Performance | 63 | 59 |
| LCP | 10.4 s | 11.0 s |
| FCP | 2.7 s | 2.6 s |
| CLS | 0.023 | 0.023 |
| TBT | 60 ms | 190 ms |
| Speed Index | 7.9 s | 11.1 s |
| Accessibility | 97 | 97 |
| Best Practices | 100 | 100 |
| SEO | 100 | 100 |
| Estimated document latency savings | 1350 ms | 1310 ms |
| Estimated render-blocking savings | 1570 ms | 690 ms |
| Estimated cache lifetime savings | 823 KiB | 823 KiB |
| Estimated image delivery savings | 521 KiB | 521 KiB |
| Estimated unused CSS savings | 200 KiB | 200 KiB |
| Estimated unused JS savings | 711 KiB | 710 KiB |
| Network payload | 2708 KiB | 2708 KiB |

- [Baseline public report](https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/y95lh5u58m9glup6qagw8v?form_factor=mobile)
- [Repeat public report](https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/aedojg3jmdu0z8eusra306?form_factor=mobile)

The four-point variation, unchanged payload and image opportunity, and LCP worsening by 0.6 s are not evidence of a deployment or causal regression. Field LCP, CLS and INP are unavailable. Lighthouse SEO 100 is not an overall SEO score or proof of passing field CWV.

## Image candidate and targeted approach
- Current hero: https://dubaipropertydevelopment.com/wp-content/uploads/2026/12/dubai-waterfront-cinematic.avif ; WordPress attachment 46497 displays 753 KB and 1774 × 887 pixels. Existing preload and fetchpriority=high.
- WordPress attachment preview emitted and decoded https://dubaipropertydevelopment.com/wp-content/uploads/2026/12/dubai-waterfront-cinematic-1536x768.avif at natural dimensions 1536 × 768, same 2:1 ratio. Smaller dimensions alone do not prove smaller transfer bytes or equivalent visual quality.
- Homepage hero rendered from Elementor HTML widget 2918fc5d with seven decorative overlay images. Existing Phase 95 snippet 17 emits the original preload, requests defer for three scripts, and preserves mobile light layout safeguards.
- Prepared a guarded revision with existing file check, fixed attachment/name, local filesize test requiring at least 20% reduction, fallback to original, shared preload and exact widget-only replacement. Preserves original dimensions/aspect and prior Phase 95 hooks; no file writes, no global cache/settings change. Needs production verification and visual QA. Proposed code: [NOT DEPLOYED](../../implementation/phase-119-hero-derivative-PROPOSED-NOT-DEPLOYED-2026-12-22.php).

## Deployment result and safe preservation
Two editor save attempts showed proposed code in editor but subsequent independent editor reload showed original Phase 95 code still active. Fresh homepage reload independently showed original AVIF, original matching high-priority preload without proposed byte attributes, original Phase 95 CSS, canonical and page title retained, three form elements and eight hero image elements present. No proof proposed logic ever executed; no candidate byte result available. Original snippet remains active; no rollback needed. No form submissions, anonymous mobile visual test, plugin installation, purchase, bulk optimization, or sitewide settings changes. Phase 108 font hint not edited.

## Next implementation gate
Resolve snippet persistence with authorized WordPress/hosting access or safely deploy in controlled staging first. Confirm derivative byte size, visual equivalence on mobile and desktop, then synchronize exact hero source, overlay references and matching priority preload. Verify rendered browser image and no duplicate resource, canonical/form controls and independent public PSI repeats. If guard does not pass, encode a separate same-geometry AVIF/WebP from source with verified size and quality. Investigate document latency/cache and unused dependency graph separately. No new verified deployment, earned backlink, traffic, ranking, conversion or CWV pass claimed.
