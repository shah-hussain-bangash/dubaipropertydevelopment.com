# Phase 116 — Commercial off-plan excluded-page recovery

**Date:** 22 December 2026 (Dubai)  
**Status:** Published, crawler-tested and priority recrawl accepted; actual index inclusion pending.

## Selection and diagnosis
Reviewed both all-known and sitemap-filtered Page indexing reports (last update 18 December 2026). Intentional alternate canonicals and redirects are not equivalent to errors. Prioritized the sitemap's crawled-but-unindexed cohort and screened the top ten examples: the market analysis and investment-trends guides, partnership guide and luxury-agent guide had prior scoped improvements; the off-plan purchase guide is commercially relevant and has substantial remaining legacy content. No private coverage counts or account identifiers are included.

Target: [How to Buy Off-Plan Property in Dubai](https://dubaipropertydevelopment.com/buy-off-plan-property-dubai/)

Google URL Inspection confirmed URL is not on Google, status “Crawled - currently not indexed.” Last Googlebot smartphone crawl: 16 December 2026. Successful fetch, crawl and indexing allowed, self-declared canonical matching inspected URL and Google-selected canonical inspected URL. Sitemap row exists in the filtered coverage report, but individual URL Inspection reported a temporary sitemap processing error and no detected referring page. Neither is asserted resolved by this intervention. Technical eligibility did not explain the exclusion; low-value repetitive content was a plausible quality issue, not a proven Google ranking/indexing cause.

## Published change
Preserved earlier introductory risk guidance and payment-plan comparison. Replaced the developer-reputation and community-selection body paragraphs in both responsive variants, avoiding keyword stuffing and unsubstantiated return promises. Removed the stale “Top 20 Property Developers in Dubai 2024” references in the two developer widgets. Added practical comparisons of developer identity, completed project handover history, written terms, community comparable properties, existing versus proposed amenities and affordability/downside risk. Two descriptive ordinary same-tab contextual links point to the previously verified A–Z developer directory and investment guide.

Two unique sections, four Elementor Text Editor widgets. Desktop and mobile versions now use matching content. The [implementation and rollback record](../../implementation/phase-116-off-plan-buyer-guide-2026-12-22.json) gives exact before and after HTML and public widget identifiers; no sitewide template or index settings were changed.

## Evidence
| Check | Result |
|---|---|
| Elementor | Four exact revised preview widgets, correct mobile visibility; published |
| Live page | All four widget bodies and contextual hrefs confirmed in independent reload; desktop visible pair and hidden mobile pair |
| Source metadata | Original title, description, self-canonical and index/follow preserved |
| Google live URL inspection | 22 Dec 2026, 10:58 AM displayed: URL is available to Google; Page can be indexed |
| Google tested HTML | Both exact revised section paragraphs and new anchor hrefs confirmed using source search; matching metadata |
| Breadcrumb structured data | One valid item |
| Recrawl request | Indexing requested; URL added to priority crawl queue |

No separate real-device mobile test was performed. Google's live test is not proof of index inclusion or refreshed rankings. No claim of click, ranking or lead improvement.

## Remaining actions
- Monitor individual indexed-state inspection after the recrawl; avoid repeated requests.
- Investigate sitemap processing separately; confirm inbound internal linking from a relevant indexed source, since the prior inspection reported no detected referrer.
- Review remaining older sections (booking deposit, agreement, construction, diversification) and legacy collapsed keyword-only search lists; intentionally not removed in this scoped edit.
- Compare matched 28-day query/page performance only after sufficient data accumulates. Do not claim a lower exclusion count until Google updates its indexing report.
