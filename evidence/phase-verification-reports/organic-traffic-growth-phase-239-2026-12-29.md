# Phase 239 — Top 20 developer directory recovery

Verification date: 29 December 2026 (Dubai).
Scope: https://dubaipropertydevelopment.com/top-20-developers/
Source: Search Console performance and URL Inspection, plus public page review.
Matched windows: 30 November–27 December vs 2–29 November 2026.

## Measured performance

| Metric | Prior | Current |
|---|---:|---:|
| Clicks | 9 | 1 |
| Impressions | 2,793 | 2,700 |
| CTR (GSC rounded) | 0.3% | 0% |
| Average position | 36.2 | 41.9 |

Clicks fell 88.9%. Average position deteriorated by 5.7. Screened first 100 of 249 query rows.

| Query | Prior position | Current position |
|---|---:|---:|
| top real estate developers in Dubai | 27.8 | 47.8 |
| top developers in Dubai | 31.4 | 46.7 |
| top developers in UAE | 54.4 | 66.5 |
| best developers in Dubai | 34.9 | 48.2 |
| list of property developers in Dubai | 14.6 | 39.4 |
| real estate developers in UAE | 29.0 | 13.7 |

Near-page-one opportunities on the dedicated page: top 20 developers in Dubai (12 impressions, position 8.1); top 20 developers in UAE (6, 12.5); real estate developers in UAE (75, 13.7); all zero clicks.

## Exact query-to-page mapping

| Exact query | Landing page | Latest impressions | Prior impressions | Latest position | Prior position |
|---|---|---:|---:|---:|---:|
| top 20 developers in Dubai | /top-50-property-developers-in-dubai/ | 70 | 115 | 8.1 | 5.2 |
| top 20 developers in Dubai | /top-20-developers/ | 12 | 3 | 8.1 | 8.7 |
| top 20 developers in UAE | /top-50-property-developers-in-dubai/ | 93 | 134 | 6.8 | 5.2 |
| top 20 developers in UAE | /top-20-developers/ | 6 | 3 | 12.5 | 7.7 |

Property-level exact query totals: Dubai query 139 → 102 impressions, zero clicks both, position 6.3 → 8.1. UAE query 181 → 146 impressions, 1 → 0 clicks, position 7.6 → 10.6. Page-level impressions can exceed property-level counts when multiple URLs appear. These are overlapping search intents, not proven causal cannibalization.

## Technical and live content verification

Stored URL Inspection: indexed; last Googlebot smartphone crawl Dec 24 2026 11:34:08 PM as displayed; crawl and indexing allowed; successful fetch; declared and selected canonical match inspected URL; HTTPS and one valid breadcrumb item. URL-specific temporary sitemap processing warning remains; this does not establish a sitewide sitemap failure.

Fresh Google live test on Dec 29 2026 at 9:54 AM (as displayed): URL available to Google, page can be indexed, one valid breadcrumbs item.

Public title: Top 20 Developers In Dubai | Property Projects & Brochures.
Public description: Compare 20 featured property developers in Dubai by project and community. Explore official websites, available brochures and enquiry options.
Public H1: Top 20 property developers in Dubai.
Self-canonical, 20 featured developer profile headings, selection guidance confirmed.

## Decision and next steps

No production changes made: no demonstrated canonical/indexability defect, and the metadata already directly addresses the target intent. No redundant recrawl requested because page is already indexed and unchanged. No traffic improvement claimed. Distinguish shortlist vs broader directory vs continuation page using a comparative content/internal link audit before deploying evidence-backed changes. Investigate URL-specific sitemap warning separately. Monitor exact query landing-page share, clicks and CTR following validated changes.

Sanitized evidence: public URLs and aggregated metrics only; no account identifiers, credentials or raw visitor data.
