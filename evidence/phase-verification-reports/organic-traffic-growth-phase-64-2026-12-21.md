# Phase 64 — Traffic Recovery Program: query audit and Top 50 directory correction

**Date:** 21 December 2026 (Dubai). **Status:** baseline and first production correction complete; performance outcome pending.
**Property:** https://dubaipropertydevelopment.com/ (URL-prefix property). **Search type:** Web. User explicitly authorized publication of the following newly measured Search Console metrics.

## Matched history (before today's implementation)

| Metric | 23 Oct–19 Nov 2026 | 20 Nov–17 Dec 2026 | Change |
|---|---:|---:|---:|
| Google organic clicks | 194 | 138 | -28.9% |
| Impressions | 38,125 | 55,336 | +45.1% |
| Displayed CTR | 0.5% | 0.2% | -0.3 percentage points (rounded) |
| Average position | 38.4 | 36.6 | -1.8 (improved) |

These are equal 28-day historical windows that precede the new correction. They are not post-change results, unique visitors, or GA4 sessions. GSC's chart accessible date text showed an anomalous date, but the selected custom date labels and metric cards confirmed the exact windows above.

## Query audit

Sorted all retrieved query rows by current-period impressions, selected the top 100 unique queries, and retained their matched-period metrics in [CSV audit](phase-64-top100-query-audit-2026-12-21.csv). The selected 100 rows recorded 22,082 query impressions; 92 had zero current-period clicks. This is a query cohort, not an additive URL-level total, and anonymized queries may be omitted by Google.

Priority grouping: near-page-one, important existing losses, higher-volume development clusters and investor-tool relevance. Navigational queries for other companies and ambiguous local intent excluded from the priority list when not appropriate. This is a qualitative prioritization, not a ranking prediction.

| Query | Current impressions | Current clicks | Previous clicks | Current position | Previous position |
|---|---:|---:|---:|---:|---:|
| top real estate companies in dubai | 647 | 0 | 0 | 8.6 | 22.2 |
| top 20 developers in uae | 165 | 0 | 3 | 7.2 | 7.5 |
| top 50 real estate developers in dubai | 164 | 16 | 22 | 4.3 | 4.9 |
| top 20 developers in dubai | 129 | 0 | 1 | 6.7 | 5.8 |
| dubai real estate development | 219 | 0 | 0 | 12.8 | 19.5 |
| property development in dubai | 157 | 0 | 1 | 11.7 | 14.8 |
| real estate development in dubai | 204 | 0 | 0 | 17.9 | 19.6 |
| top 50 real estate companies in dubai | 147 | 0 | 0 | 10.1 | 9.9 |
| dubai property development | 194 | 3 | 2 | 3.2 | 8.6 |
| property development dubai | 356 | 1 | 0 | 21.8 | 12.9 |
| property developers in dubai | 718 | 0 | 0 | 39.2 | 30.7 |
| dubai property developers | 694 | 1 | 0 | 32 | 28.9 |
| property developers dubai | 552 | 0 | 0 | 31 | 25.7 |
| real estate developers dubai | 618 | 0 | 0 | 51.3 | 39.2 |
| property development companies in dubai | 341 | 0 | 0 | 29.6 | 25.4 |
| real estate development dubai | 308 | 0 | 1 | 31.4 | 32.8 |
| top real estate developers in dubai | 283 | 0 | 1 | 39.2 | 32.8 |
| top developers in dubai | 153 | 0 | 2 | 39.2 | 33 |
| dubai real estate investment | 268 | 0 | 0 | 34.5 | 23.7 |
| dubai property roi | 119 | 0 | 0 | 44.3 | 48.6 |

## Landing-page recovery

| Page | Previous clicks | Current clicks | Current impressions | Current position |
|---|---:|---:|---:|---:|
| /top-50-property-developers-in-dubai/ | 43 | 27 | 2,015 | 24.3 |
| /complete-list-of-developers-in-dubai/ | 40 | 25 | 12,143 | 44.5 |
| / | 12 | 5 | 8,450 | 27.9 |
| /top-20-developers/ | 8 | 2 | 2,550 | 40.5 |
| /top-10-developers-in-dubai/ | 3 | 0 | 1,204 | 21.9 |
| /high-roi-property-investments/ | 2 | 0 | 3,678 | 45.1 |

## Actual production implementation

Target: [Top 50 Property Developers in Dubai](https://dubaipropertydevelopment.com/top-50-property-developers-in-dubai/).

A reversible WordPress Code Snippets filter restricted to the existing page ID replaces eight specific observed text patterns in rendered content. Includes an introduction clarifying the 50 profile directory scope and stating that the list is a research shortlist rather than a quality/return ranking. Replaces language about promised capital growth, maximum ROI, higher appreciation, guaranteed delivery, assured profitability, unmatched value and securing future wealth with neutral research/verification language.

Before: Explore signature projects, compare developers and request brochures.
After: Compare 50 Dubai real estate developer profiles, selected projects, communities, official websites and available brochures. Use this directory as a research shortlist, not a ranking of developer quality or expected returns.

Before: guaranteed project delivery.
After: Delivery and returns are not guaranteed.

- Browser verified revised opening and both responsive legacy content copies, and zero matches for the three sampled old claims.
- Preserved title, visible H1, self-canonical and index/follow directives, page structure and directory profiles.
- Control test: complete directory retained original H1, canonical, 2,023 entries indication, and no new Top 50 intro.
- Search Console URL inspection: already indexed; live test 21 Dec 2026 09:56 Dubai: available to Google, indexable, one valid breadcrumb. Google-tested HTML viewer disabled, so revised content confirmed in authenticated browser only, not in Google-tested HTML.
- Indexing request accepted: added to priority crawl queue. Does not guarantee recrawl or ranking.
- Independent anonymous browser, mobile interaction verification and wider legacy promotional content review remain pending. No blanket replacement or title change was attempted.

## Remaining traffic-growth work

1. Map keyword clusters to exact landing pages before metadata changes; recover complete directory, homepage and Top 20 guide.
2. Build an independent user-input returns calculator (gross/net yields, vacancy, service costs, acquisition/financing costs). Make formulas and assumptions explicit; no guaranteed results. Validate before publishing.
3. Build original evidence-backed research assets; identify independent relevant publishers and prepare personalized outreach. No outreach sent in this phase.
4. Track matched 28-day GSC clicks/CTR/position; weekly actual visitors and qualified enquiries via consistent analytics, with enquiry form event and CRM verification. Compare after recrawl and sufficient observation period; do not attribute traffic changes solely to implementation.

**Actual post-change traffic, conversion and backlink gains are not yet measured.**
