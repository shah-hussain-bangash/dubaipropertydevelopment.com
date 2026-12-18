# Phase 23 — Agency-directory search CTR opportunity
**Date:** 18 December 2026 (Dubai time)  
**Production URL:** https://dubaipropertydevelopment.com/top-10-real-estate-agencies-in-dubai/  
**Scope:** Page-specific WordPress Rank Math metadata, followed by Google Search Console live verification.

## Observed baseline (Web Search; 17 September–16 December 2026)
| Scope | Clicks | Impressions | CTR | Average position |
|---|---:|---:|---:|---:|
| Property total | 530 | 129,133 | 0.4% (reported rounded) | 35.8 |
| Selected URL | 4 | 4,912 | 0.08% (calculated) | 39.9 |
| Selected URL + query: top real estate companies in dubai | 0 | 840 | 0% | 11.7 |

Source: Google Search Console Performance, Web Search, page filter for selected URL and query table. These are historical pre-change observations, not uplift or a forecast. The selected query has near-first-page average visibility, but position is an average, not a fixed search rank.

## Production change
WordPress page ID 18131, matching the production permalink. Rank Math title previously used the default template, with empty description override and no focus keyword. Published title: **Top 10 Real Estate Agencies in Dubai | Companies Guide**. Published description: **Explore real estate agencies and companies in Dubai for buying, selling or renting. Check broker services and credentials before choosing.** Focus keyword: **top real estate companies in Dubai** (editorial setting, not a Google ranking signal). WordPress displayed “Page updated.”

## Verification
Google Search Console recorded the URL as indexed before the change. A fresh smartphone live test at 5:00:07 PM Dubai time on 18 December passed fetch and crawl/index eligibility; self-canonical and one valid breadcrumb. In the live-tested page HTML the exact delivered title was `Top 10 Real Estate Agencies In Dubai | Companies Guide` and the precise description matched the saved wording. Direct browser navigation timed out; verification is from Google's live-tested HTML, not independent public DOM. No new indexing request in this phase; no content or layout changes.

## Outcome and next steps
- Review the article's actual company entries and broker-vs-developer distinction; remove unverified superlatives and add official DLD credential-check guidance if appropriate.
- Recheck current title and canonical from a direct request when available, then request recrawl after substantive content improvements.
- Compare the same URL and query across equal post-change windows after Google reprocesses the page; track impressions, clicks, CTR and average position alongside organic enquiries. No traffic uplift, new index inclusion or improved rankings demonstrated yet.
- Maintain 63 remaining priority excluded URL inspections; this page was already indexed.

[Evidence diagram](../agency-ctr-phase-23-2026-12-18.svg) — original visualization of observed metrics and metadata, not a screenshot or Google-issued report.
