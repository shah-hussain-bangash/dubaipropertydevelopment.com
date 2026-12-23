# Phase 173 — Further hero and logo compression qualification

**Audit date:** 23 December 2026 (Dubai)  
**Scope:** Production homepage, existing WordPress media attachments and latest available Google PageSpeed Insights mobile lab report.

## Verified baseline

The Phase 172 audit (https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/7zmdfdtsb5s7khguyrkhty?form_factor=mobile) remains the latest verified baseline. No new performance run or production deployment occurred in this audit.

| Asset | Audited resource bytes | Estimated remaining savings | Intrinsic dimensions |
|---|---:|---:|---|
| Hero AVIF | 549,446 | 352,838 | 1536 × 768 |
| Header logo AVIF | 24,924 | 24,585 | 545 × 566 |
| Total | 574,370 | 377,423 | — |

Estimated combined savings 65.7%, not achieved. Actual displayed logo dimensions were 56 × 56 CSS pixels in the inspected browser and 65 × 65 in the baseline audit. The hero and its single matching preload still reference the Phase 171 derivative.

## Source asset and quality review

WordPress media library confirmed the hero original AVIF 1774 × 887 and logo original AVIF 545 × 566; both retain links to their original PNG files. Other logo attachments examined have materially different dimensions/aspect ratios and were not substituted. A supported browser asset-export attempt failed because its local filesystem capability was unavailable. One standard derived-size URL check per asset timed out without confirming the candidate file. No candidate was assumed valid, no image edited in place, and no plugin or cache settings were changed.

## Implementation gate

Obtain the exact original hero and logo PNG files from the owner's media library (or a verified equivalent original). Prepare independent compressed assets without modifying existing attachments. Target a roughly 150–220 KiB hero at 1536 × 768, subject to visual review, and a roughly 2–8 KiB logo with original aspect ratio and transparency where applicable; these are engineering targets, not verified outcomes.

Before publishing, verify image decode, dimensions, visual fidelity, appropriate actual resource bytes, and upload success. Replace only the scoped existing hero widget source, matching preload and header logo reference. Verify desktop/mobile display, header navigation, hero CTAs, chatbot and enquiry form. Re-run mobile Lighthouse and report actual resource size and LCP; repeat field measurements separately.

## Status

Audit completed; asset compression and production deployment pending source-file access and verification. No new LCP, traffic, rankings, conversion or field Core Web Vitals improvement claimed. Current site and GA4 tracking unchanged.

Sanitized public technical evidence only; no credentials, identifiers, analytics exports, visitor details, admin screenshots or private records.
