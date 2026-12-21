# Phase 95 follow-up — Homepage LCP preload and render-blocking audit
Date: 21 December 2026 (Dubai, GMT+4). URL: https://dubaipropertydevelopment.com/

## Diagnosis
The preceding post-CLS mobile PSI report identifies the 1774 × 887 skyline AVIF as LCP; transfer size 753.1 KiB, estimated compression saving 497.0 KiB. Logo 24.3 KiB, estimated 24.0 KiB savings. Total estimated image savings 521 KiB. LCP breakdown: TTFB 110ms, resource load delay 2,800ms, load duration 880ms, render delay 40ms (audit subparts are distinct from the throttled headline LCP). Render-blocking estimated 1,440ms; prominent theme assets include Houzez all-scripts 97.2 KiB and custom.js 51.7 KiB. NitroPack dashboard reported zero optimized pages, free-plan pageview and CDN allowances exceeded, reset Dec 30. No paid subscription, broad purge or sitewide mode change made.

## Deployed
Code Snippets entry 17, “DPD Phase 95 — Homepage LCP preload and deferred scripts”, active; final source: [PHP](../../implementation/phase-95-homepage-lcp-preload-2026-12-21.php). Early wp_head image preload with fetchpriority high, matching existing image URL; native WordPress dependency-aware defer requested for three identified Houzez script handles. Live authenticated homepage confirmed studio script defer; two large bundles remained synchronous. Do not force them to async/defer without dependency review.

Compression was attempted via the authorized administrator interface using WordPress image editor and a separate derivative destination; no usable variant was verified. The original AVIF remains in use. Removed the attempted generation, render filter and admin diagnostics from final snippet. No image bandwidth savings claimed. Original attachment untouched. The now-unused attempt flags may remain in WordPress; no deletion performed. Rollback: deactivate entry 17 independently of previous Elementor CLS repair.

## Regression and correction
Two intermediate independent mobile reports displayed SEO 92, missing meta description, although the normal browser DOM contained it. The snippet emitted a literal backslash-n in a PHP single-quoted head string. That can cause HTML parser head termination. Removed this escape; normal homepage confirmed actual meta description within document.head, no stray nonempty head text nodes, single matching preloaded image, original H1/title/canonical, index/follow directive, one stage, seven lighting overlays, 1774 × 887 dimensions. Menu opened and closed; investment calculator toggled between two structures and restored default. Three forms present; no submissions or conversion events sent deliberately. Browser dev log contained no captured errors. Final independent PSI SEO returned to 100, supporting diagnosis. No claims of full cross-browser/anonymous transaction QA.

## Mobile Lighthouse 13.8.0 lab results (Moto G Power, Slow 4G)
| Metric | Baseline before CLS | Post CLS | Intermediate run 1 | Intermediate run 2 | Final corrected |
|---|---:|---:|---:|---:|---:|
| Performance | 35 | 63 | 63 | 63 | 63 |
| LCP (s) | 11.3 | 11.0 | 10.4 | 10.3 | 10.7 |
| CLS | 0.778 | 0.023 | 0 | 0 | 0.023 |
| TBT (ms) | 220 | 80 | 200 | 210 | 50 |
| FCP (s) | 2.6 | 2.6 | 1.8 | 1.8 | 2.6 |
| Speed Index (s) | 9.1 | 8.2 | 7.8 | 7.7 | 9.0 |
| SEO | 100 | 100 | 92 | 92 | 100 |
| Accessibility | 97 | 97 | 97 | 97 | 97 |
| Best Practices | 100 | 100 | 100 | 100 | 100 |

- [Initial](https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/lqyeskyyihl7473qmfywf8?form_factor=mobile)
- [Post CLS baseline](https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/v237rk5uq5a0jyskwftwgs?form_factor=mobile)
- [Intermediate 1, 15:28](https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/gbg97yedji8tu3mldgzoaz?form_factor=mobile)
- [Intermediate 2, 15:29](https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/6yiiv6xxu1euz29qbb580z?form_factor=mobile)
- [Final corrected, 15:31](https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/2m6lhnagt4nbcgyzt78vsk?form_factor=mobile)

Final breakdown TTFB 130ms, resource delay 2,450ms, duration 280ms, render delay 840ms. Final estimated blocking savings 1,450ms (not improved vs 1,440ms baseline), image savings 521 KiB, total payload 2,708 KiB. Intermediate improvements are not final outcomes. Final LCP modestly lower and TBT lower, but performance score unchanged and speed index worse; lab variability means attribution is uncertain. No CrUX field data, field CWV pass, traffic lift, ranking movement or lead gains claimed.

## Next actions
1. Produce and verify a same-aspect compressed derivative of the source hero and responsive logo (size, visual quality, HTTP success and matched preload/source), then publish.
2. Audit critical CSS/theme dependency graph and nonessential assets at page level. Avoid forcing dependency-conflicting scripts; preserve analytics/enquiry behavior.
3. Inspect lazy-load transformation of skyline (data-src placeholder seen during normal browser load). Verify any exclusion with actual early request discovery and no duplicate downloads.
4. Retest with multiple equivalent mobile runs, monitor field data once available.
