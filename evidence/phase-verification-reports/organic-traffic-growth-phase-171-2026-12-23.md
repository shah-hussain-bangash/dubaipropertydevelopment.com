# Phase 171 — Verified homepage hero resource reduction and mobile LCP recovery

**Date:** 23 December 2026 (Dubai)  
**Scope:** Existing production WordPress homepage, Elementor hero widget and existing image preload snippet.  
**Public URL:** https://dubaipropertydevelopment.com/

## Problem and root-cause boundaries

The previous responsive image candidate and preload implementation left the 1774×887 original available. Phase 170 mobile Lighthouse continued reporting the original AVIF at 771,170 bytes (753.1 KiB). Responsive candidate selection is browser-dependent; lazy-load rewriting and cloned decorative image layers complicated source selection. The precise selection pathway was not conclusively isolated.

## Published and verified correction

- Independently confirmed the existing 1536×768 AVIF derivative loaded successfully and had the same 2:1 aspect ratio.
- Set the exact derivative as the single source in the existing hero widget and in the corresponding existing head preload. Retained eager loading, high fetch priority, explicit intrinsic dimensions and async decoding. Removed the ambiguous original candidate; the original media file remains available for rollback.
- The fixed source applies to all viewports; desktop uses the derivative too. Retained existing hero headline, primary CTA destinations and enquiry form in the editor preview and verified public DOM elements. No layout redesign.
- Public DOM inspection confirmed the decoded image dimensions, selected current source, matching single image preload, and decorative clone source references to the same derivative. Canonical URL unchanged.
- A bounded alternative WebP-generation attempt did not produce a publicly verifiable candidate; helper was deactivated, and the unverified file was not deployed.
- No change to active cache configuration or hosting. Fresh backup/cache migration remain gated by verified storage and restore readiness.

## Fresh Google PageSpeed Insights mobile lab evidence

Report generated 23 December 2026, after changes. Public audit: https://pagespeed.web.dev/analysis?url=https%3A%2F%2Fdubaipropertydevelopment.com%2F

| Metric | Phase 169 | Phase 170 | Phase 171 |
|---|---:|---:|---:|
| Performance score | 46 | 57 | 58 |
| LCP | 10.798 s | 12.025 s | 9.491 s |
| TBT | 701 ms | 290 ms | 267 ms |
| CLS | 0.000 | 0.020 | 0.000 |
| Hero audited resource size | Not measured here | 771,170 bytes | 549,446 bytes |

**Observed hero resource reduction:** 221,724 bytes (28.75%), or approximately 216.5 KiB. Lighthouse specifically identified the 1536×768 derivative at 536.6 KiB after deployment, rather than the 753.1 KiB original reported in Phase 170. **Observed single-run LCP reduction:** 21.07% compared with Phase 170. Phase 171 FCP was 2.579 s. This is a measured audit resource size, not a guarantee of per-visitor wire bytes or cache behavior.

## Remaining bottlenecks

Fresh mobile lab estimates: 344.6 KiB additional hero compression opportunity; 787 KiB unused JavaScript; 200 KiB unused CSS; 736 KiB cache-lifetime opportunity; 1,460 ms render-blocking opportunity; 1,200 ms document request latency opportunity. Total network payload 2,676 KiB. Estimated savings overlap and are not achieved outcomes. LCP remains poor versus 2.5 s target. No sufficient CrUX field data shown; repeat lab and field monitoring required. No organic traffic, rankings, lead or generative search improvement attributed to this change.

## Next steps

Qualify a genuinely smaller visually acceptable hero source, inspect LCP breakdown and render-blocking dependencies, review unused scripts individually with reversible changes, repeat mobile tests and preserve forms and user-facing functionality.

## Sanitization

No administrative identifiers, credentials, visitor records, analytics exports, private logs or screenshots are published. This report records public-facing technical evidence only.
