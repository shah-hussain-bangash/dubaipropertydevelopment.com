# Phase 250 — High-ROI investment visibility loss and query routing diagnosis

**Date:** 29 December 2026, Dubai  
**Landing page:** https://dubaipropertydevelopment.com/high-roi-property-investments/  
**Source:** Google Search Console, exact page filter, Web search, matched 7-day periods (9–15 vs 16–22 December 2026). No metrics from artificial traffic.

## Verified page-level performance
| Metric | 9–15 Dec | 16–22 Dec | Change |
|---|---:|---:|---:|
| Impressions | 1,350 | 422 | −928 (−68.74%) |
| Clicks | 0 | 0 | 0 |
| CTR | 0% | 0% | 0 pp |
| Average position | 50.6 | 75.9 | 25.3 positions worse |

Google's recommendation reported 69% fewer impressions. The exact filtered performance comparison corroborates it. Both weeks had zero clicks; the observed change is in visibility and ranking, not a measured click loss on this page.

## Largest lost queries (page-level, ascending impression difference)
| Query | Prior impressions | Recent impressions | Difference | Prior position | Recent position |
|---|---:|---:|---:|---:|---:|
| dubai property investment | 80 | 7 | −73 | 56.1 | 89.6 |
| property investment dubai | 75 | 6 | −69 | 57.7 | 61.3 |
| property investment in dubai | 64 | 0 | −64 | 51.7 | — |
| dubai real estate investment | 46 | 12 | −34 | 12.6 | 44.4 |
| investment property dubai | 26 | 0 | −26 | 70.0 | — |
| residential property investment | 23 | 0 | −23 | 45.7 | — |
| property investment | 24 | 4 | −20 | 49.8 | 94.0 |
| dubai property investment opportunities | 23 | 3 | −20 | 64.7 | 98.7 |

A zero-impression row has no meaningful position; it is not rank zero. Query row totals may not equal page totals due to anonymized data and reporting aggregation.

## Exact-query sitewide routing
For "dubai property investment", sitewide impressions 136 → 137 and position 52.8 → 66.4. The page distribution changed:
| Landing page | Prior impressions | Recent impressions |
|---|---:|---:|
| /how-to-invest-in-dubai-real-estate/ | 42 | 80 |
| /real-estate-investment-in-dubai/ | 13 | 55 |
| /how-to-invest-in-dubai/ | 18 | 13 |
| /high-roi-property-investments/ | 80 | 7 |
| /property-investment-deals-in-dubai/ | 16 | 0 |

Page-level figures do not sum to property-level counts because Search Console aggregates differently. Observed redistribution supports the intent-overlap investigation; it does not establish that one page caused another page's ranking loss.

For "high roi property dubai", the entire property recorded 42 → 28 impressions and position 39.7 → 69.3. The high-ROI URL recorded 32 → 28 impressions and position 42.7 → 69.3; the other two observed landing pages dropped to zero impressions. The specialist guide captured all 28 recent property-level impressions for this exact query. Other relevant rows varied: "high-yield properties in dubai" 13 → 23, "high roi investments dubai" 10 → 17, "high yield dubai properties" 31 → 22, and "high roi properties dubai" 27 → 12. Thus both broad intent redistribution and loss of ranking for a core high-ROI query warrant monitoring.

## Fresh crawl and page checks
- Stored Google status: URL is on Google, page indexed. Googlebot smartphone last crawl 24 Dec 2026 at 10:55:39 AM; crawl allowed, successful fetch, indexing allowed, user canonical self, Google-selected inspected URL.
- Google fresh live test: 29 Dec 2026 at 2:23 PM Dubai, URL is available to Google, page can be indexed, one valid breadcrumb. Tested HTML contained the answer-first high-ROI explanation, which distinguishes net income and resale from advertised gross yield and highlights vacancy, charges and other costs.
- Frontend title: High ROI Property Investments In Dubai | Yield & Risk. Meta description describes rental yield, ownership costs, cash flow and risk. Self-canonical and index/follow. The rendered content already contains worked hypothetical gross and net yield comparisons, downside examples and contextually linked official resources.
- Broad guide /how-to-invest-in-dubai-real-estate/ already links contextually to the specialist guide; the specialist guide links back to the broad purchase-process guide. Both published pages inspected in an authenticated frontend session.
- The broad guide still contains repetitive keyword-heavy sections and unsupported broad claims in commercial opportunities, diversification, sustainability, HNWI and market-prediction sections. These are candidates for a separately scoped editorial improvement, not proven causes of ranking losses. No new legal, financial or market claims were added.

## Decision
Preserve the high-ROI article's specialist intent, existing URL, title, canonical and reciprocal links. Do not duplicate broad keywords, redirect, noindex or consolidate otherwise indexed pages based on a single matched-week comparison. No speculative production change in Phase 250; no fresh indexing request for an already indexed page. Prioritize a scoped quality audit/revision of the broader investment guide, followed by fresh publication and Google tested-HTML checks, and monitor comparable 7- and 28-day windows. No new traffic or lead gain is asserted.

Evidence is a faithful text record of live Search Console and frontend observations. Two attempted cropped screenshot exports timed out; no new screenshot is represented as saved. Existing Phase 249 screenshot remains in the portfolio.
