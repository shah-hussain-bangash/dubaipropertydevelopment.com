# Phase 155 — Traffic-quality investigation, mobile optimization, and SEO/GEO/AEO measurement

**Verification date:** 23 December 2026 (Dubai)  
**Scope:** [Public homepage](https://dubaipropertydevelopment.com/), authenticated aggregated WordPress Statistics and Google Search Console reports, public PageSpeed Insights.  
**Status:** Production optimization and verification completed; traffic growth and Core Web Vitals recovery remain unproven.

## Traffic-quality investigation

The 30-day pageview increase diverged from declining visitor and search referral totals. Date-filtered Visitor Insights and Top Visitors isolated the 17 December anomaly: a single direct-traffic visitor accounted for the overwhelming majority of recorded pageviews on that day. A sensitivity analysis removing that visitor's recorded views reverses the apparent 30-day pageview growth. This establishes concentration, not the visitor's identity or whether the activity was internal, automated, or a tracking anomaly. No traffic records were removed or filters changed. Private quantities, visitor-level identifiers, timestamps, destinations and account details are intentionally omitted.

## Measured mobile lab results

Public homepage, same Lighthouse 13.9.0, Headless Chromium 159, emulated Moto G Power and Slow 4G settings, initial page load:

| Metric | Before (10:01 GST) | After (10:06 GST) |
|---|---:|---:|
| Performance | 61 | 62 |
| LCP | 10.7 s | 10.4 s |
| FCP | 2.6 s | 2.7 s |
| TBT | 170 ms | 160 ms |
| CLS | 0.000 | 0.023 |
| Speed Index | 8.2 s | 7.8 s |
| Accessibility | 97 | 97 |
| Best Practices | 100 | 100 |
| SEO | 100 | 100 |
| Agentic Browsing (experimental) | 3/4 | 3/4 |
| Non-composited animated elements | 2 | 1 |

- [Pre-deployment public PSI report](https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/mv1s8gtwhfsaclvnukz0ng?form_factor=mobile)
- [Post-deployment public PSI report](https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/ed3un9l5xa4yjd1mzztb4m?form_factor=mobile)

The baseline specifically flagged ROI number background-position and SVG ring stroke-dasharray animations. The 753.1 KiB hero remains the dominant image opportunity (497 KiB estimated savings), with total image optimization savings of 521 KiB, document latency 1,200 ms, render-blocking resources 1,450–1,540 ms, unused JavaScript 711 KiB and cache-lifetime opportunity 823 KiB. The estimates are diagnostic, not additive or guaranteed. No CrUX field data was available. These single before/after runs fall within recent observed lab variability; no causal speed, ranking or field CWV uplift is claimed.

## Published intervention

Homepage-only Elementor HTML widget:
- Explicit `loading="eager"` on the existing LCP hero; preserved its URL, dimensions, existing `fetchpriority="high"`, async decoding and matched preload.
- Scoped mobile/reduced-motion CSS for the two audit-flagged decorative animations:

```css
@media(max-width:800px),(prefers-reduced-motion:reduce){
  .signature-cover #hero-roi,
  .signature-cover .return-orbit .return-arc{
    animation-duration:1ms!important;
    animation-delay:0s!important;
    animation-iteration-count:1!important
  }
}
```

Exact editor code round-trip verified before publishing; mobile editor preview retained main content, call-to-action links and calculator. Fresh independent public DOM confirmed the CSS, eager attribute, matched single hero preload, successful natural image load, unchanged H1/title/canonical/index-follow directives and calculator toggle in both directions. No form submission or change to investment projections. Rollback: remove the Phase 155 CSS block and explicit eager attribute only; preserve existing Phase 95 layout CSS and priority preload. No sitewide caching, plugin, resource URL, or metadata changes. No duplicate Google recrawl request for presentation-only changes.

## Integrated measurement protocol

A new authenticated Google Search Console Generative AI features (Beta) Web (text) report was reviewed at both 3-month and 28-day intervals; measurable impressions and clicks were verified. The developer directory is a commercially relevant AI landing page; the homepage, investment offers, contractor directory and agency guide show impressions without clicks in the 28-day report. Private counts, percentages and identifiers excluded. Google report visibility is not evidence of independent citations by ChatGPT, Gemini, Perplexity or Bing.

| Channel | Weekly measurement | Validation |
|---|---|---|
| SEO | Matched 28-day clicks, impressions, CTR, position, landing pages, indexing and qualified organic leads | GSC Web search, URL Inspection, GA4 hostname and conversion verification |
| GEO | AI report impressions/clicks/CTR, cited landing pages, external AI citations, identifiable AI referrals and qualified enquiries | GSC Generative AI features, Bing AI Performance if available, fixed logged prompt panel with date/model/source URLs; distinguish citations from visit attribution |
| AEO | Question-based search clicks, snippet appearance, answer completeness and factual accuracy | Fixed question panel, source verification, answer-first visible HTML; structured data only where truthful and applicable |
| Technical | Repeat comparable mobile LCP, CLS, TBT; p75 field LCP/INP/CLS when available | PSI plus Search Console CWV/CrUX; do not equate TBT with INP |
| Business | Qualified leads and conversion rates by channel and landing page | Verified GA4 key-event delivery, CRM deduplication, anomaly sensitivity analysis; avoid double-counting or claiming unverified attribution |

Recommended effort allocation SEO 40%, GEO 30%, AEO 30%; planning choice, not performance score. Prioritize commercial directory links and accurate developer comparison questions; test official-source citations and clear ownership/disclosures, avoid fabricated authority or investment claims. Next technical gate: verified lower-byte hero preserving crop, preload and actual visual quality; then repeated comparable lab tests, origin/cache diagnostics and field monitoring. No AI ranking uplift, independent earned citation, field CWV pass, or traffic growth attributed to this phase.

## Evidence handling

Public PSI links and public HTML implementation details only. Private analytics values, visitor records, account identifiers, credentials and personal information excluded. The anomalous event remains in underlying statistics; its classification is unresolved.
