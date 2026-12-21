# Phase 95 follow-up — Published homepage hero layout-shift repair
**Date:** 21 December 2026, Dubai (GMT+4)  
**URL:** https://dubaipropertydevelopment.com/  
**Status:** Implemented, independently lab-tested; further LCP optimization and field measurement pending.

## Diagnosis and implementation
The pre-repair mobile Lighthouse report attributed 0.778 CLS to the skyline photo-stage image. Inspection of the live Elementor source found that the source image lacked intrinsic width/height attributes, was dynamically moved into a new absolutely positioned stage, and awaited natural dimensions before JavaScript sized/repositioned the stage. The actual AVIF is 1774 × 887 (2:1). WordPress access was restored; two page-scoped Elementor HTML widgets were revised together. Static stage markup and responsive CSS reserve the geometry before JS; JS now mounts the original decorative overlays without image reparenting, load-event sizing or ResizeObserver. The hero design, asset, links and existing animations were retained.

[Exact implementation excerpts and rollback](../../implementation/phase-95-homepage-hero-layout-repair-2026-12-21.md).

## Live verification
The two prepared widget replacements matched editor clipboard readback exactly before publishing. After publication, a normal homepage load in the authenticated browser confirmed:
- One static stage, intrinsic attributes 1774 × 887 matching natural dimensions; no inline stage sizing; scene container-type size; both CSS and JS repair markers.
- At 971px viewport: scene 994 × 759px, stage and source 1518 × 759px, computed left −471.741px; seven building-light overlays.
- Homepage title “Dubai Property Development | Homes & Investment”, hero H1 “Dubai property development & investment.”, exact self-canonical and index/follow robots directive retained. Existing two hero CTA destinations unchanged (/buy-sale-and-invest/ and /investment/).
- Elementor mobile preview at 360px retained hero heading and page content. No form submission or transactional testing; full cross-browser compatibility not established.

## Independent before/after mobile lab snapshots
- [Before — Google PageSpeed Insights](https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/lqyeskyyihl7473qmfywf8?form_factor=mobile)
- [After — Google PageSpeed Insights](https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/v237rk5uq5a0jyskwftwgs?form_factor=mobile), captured 21 Dec 2026 at 3:18 PM GMT+4; Lighthouse 13.8.0, emulated Moto G Power, Slow 4G, initial page load.

| Metric | Before | After | Change |
|---|---:|---:|---:|
| Mobile performance | 35 | 63 | +28 points |
| CLS | 0.778 | 0.023 | −97.0% (rounded) |
| LCP | 11.3 s | 11.0 s | −0.3 s |
| TBT | 220 ms | 80 ms | −140 ms |
| FCP | 2.6 s | 2.6 s | unchanged |
| Speed Index | 9.1 s | 8.2 s | −0.9 s |
| SEO | 100 | 100 | unchanged |
| Accessibility | 97 | 97 | unchanged |
| Best Practices | 100 | 100 | unchanged |

Post-repair Layout shift culprits table reports total 0.023, entirely attributed to `section.signature-cover > div.skyline-light`; the original image is no longer listed. The lab CLS is within the good threshold (≤0.1). LCP is still poor. Real-user field data reported No Data. These are individual lab snapshots, not repeated controlled runs, a sustained field CWV pass, rank change, traffic improvement or lead outcome. Performance changes other than the directly diagnosed CLS fix may reflect run variability.

## Remaining work
1. Investigate LCP element/resource timing and responsive image delivery (PSI estimated 521 KiB image savings).
2. Audit render-blocking requests (estimated 1,440ms), cache lifetimes (823 KiB), unused JS (711 KiB) and CSS (200 KiB). These are estimates, not realized savings. Total payload 2,708 KiB.
3. Take repeated comparable mobile lab runs; verify additional templates, then monitor Search Console/CrUX when enough field data is available.
4. Keep SEO, analytics, enquiry forms, design and functionality regression checks alongside performance optimization. No sitewide cache purge or plugin configuration change made.

## Portfolio evidence integrity
A live implementation and public independent audit are documented; no fabricated field performance, traffic lift, leads or ranking claims.
