# Phase 257 — Page-one zero-click keyword recovery
**Date:** 29 December 2026 (Dubai)  
**Target:** https://dubaipropertydevelopment.com/top-20-developers/

## Evidence and prioritization
Search Console Web, property-level, 30 November–27 December 2026, top 250 query rows sorted by impressions. Five visible zero-click queries with average position <= 10:

| Query | Impressions | Average position | Clicks |
|---|---:|---:|---:|
| contractor near me | 272 | 7.8 | 0 |
| top 20 developers in dubai | 102 | 8.1 | 0 |
| top 50 real estate companies in uae | 79 | 6.9 | 0 |
| who are the best real estate agencies in dubai for international investors? | 74 | 4.9 | 0 |
| top 50 developers in uae | 62 | 5.2 | 0 |

589 impressions and zero clicks across these five selected query rows. Average positions are not guarantees of individual page-one appearances. "Contractor near me" is geographically ambiguous. Select Dubai Top 20 query because it maps to an existing specific commercial guide and an observable landing-page mismatch.

Exact query filter, Pages tab:
| Landing path | Impressions | Avg position | Clicks |
|---|---:|---:|---:|
| /top-50-property-developers-in-dubai/ | 70 | 8.1 | 0 |
| / | 23 | 6.0 | 0 |
| /top-20-developers/ | 12 | 8.1 | 0 |
| /list-of-next-top-20-developers-in-dubai/ | 5 | 8.2 | 0 |
| /complete-list-of-developers-in-dubai/ | 1 | 1.0 | 0 |
| /real-estate-developers-in-dubai/ | 1 | 93.0 | 0 |

Page-level impressions can overlap and are not additive to property query total 102. This is evidence of overlapping query attribution, not proof of causal cannibalization. Top 20 and Top 50 already have distinct title/intent/self-canonical and existing reciprocal links; no merger, redirect or title change warranted here.

## Production implementation
- In one existing Elementor HTML research-guide widget, uniquely replaced one generic paragraph with two question/action-led headings and explanatory paragraphs. Clarified Top 20 versus broader directories; retained editorial disclaimer and existing official DLD links. Added contextual /top-property-development/#enquiry route and a project-specific enquiry brief.
- Desktop preview verified; mobile portrait widget 345 CSS px wide with scrollWidth=clientWidth=345. Publish action completed and button disabled.
- Fresh production reload: both headings and new href present, existing two additional rendered links retained; 20 developer profile headings and 20 enquiry controls retained; title, description and self-canonical unchanged. No changes to listing data, form, plugins or server.
- Existing enquiry destination separately verified: #enquiry with a form visible at the exact target URL. Click/keyboard navigation from inline link and fresh directory filter interaction were inconclusive due to browser interaction failures. Do not claim fully tested click-through or filter behavior; no enquiry submitted.

## Google verification
- Stored URL inspection: URL is on Google, page indexed.
- Google live test 29 December 2026 at 3:50 PM Dubai: URL is available to Google; page can be indexed. Tested page viewer disabled; exact new HTML not independently verified by Google.
- Request indexing accepted; Google displayed priority crawl queue confirmation.
- Next: verify click-through and directory filtering in a normal browser, then compare matched seven- and 28-day query/page CTR, impressions and qualified enquiries after recrawl. No measured ranking gain, traffic gain, AI citation gain or lead uplift attributable to Phase 257.

[Scoped actual editor input and rollback](../implementation/phase-257-top-20-elementor-content.json) · [Visual evidence](../portfolio/phase-257-page-one-recovery.svg)
