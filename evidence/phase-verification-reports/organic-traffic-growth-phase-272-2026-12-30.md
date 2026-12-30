# Phase 272 — Traffic recovery reset
**Verified:** 30 December 2026, Dubai. **Status:** Diagnostic evidence and prioritized backlog; no production edit or new Google live URL inspection in this phase.

## Matched 28-day Google Web search performance
| Metric | 3–30 Nov 2026 | 1–28 Dec 2026 | Change |
|---|---:|---:|---:|
| Clicks | 184 | 92 | −50.0% |
| Impressions | 43,343 | 63,802 | +47.2% |
| Calculated CTR | 0.4245% | 0.1442% | −0.2803 percentage points |
| Average position | 36.6 | 42.5 | 5.9 positions worse |

More impressions have not translated into traffic. Google clicks are not unique visitors or qualified leads. No causal claim about previous edits.

## Largest observed page-level losses
| Page | Prior clicks | Latest clicks | Change |
|---|---:|---:|---:|
| Complete developer directory | 45 | 13 | −32 |
| Top 50 developer directory | 44 | 14 | −30 |
| Homepage | 12 | 3 | −9 |
| DAMAC PDF | 20 | 11 | −9 |
| Top 20 developer directory | 6 | 1 | −5 |
| Contractor directory | 14 | 11 | −3 |

The first two pages lost 62 clicks combined, equivalent to 67.4% of the net sitewide decline of 92; not a causal attribution or exhaustive reconciliation.

## Query attribution
Exact “top 50 real estate developers in dubai”: 203 → 125 impressions; 30 → 6 clicks; calculated CTR 14.8% → 4.8%; average position 4.7 → 5.4. Primary landing page /top-50-property-developers-in-dubai/ generated 190 → 121 impressions, 29 → 6 clicks and position 2.5 → 5.1. Complete directory only 1 → 4 impressions and zero clicks; homepage 9 → 3 impressions, 1 → 0 clicks; Top 20 3 → 0 impressions, zero clicks. No meaningful competing URL demonstrated for this query. Exact “top 50 developers in uae” 65 → 62 impressions, 2 → 0 clicks, position 3.8 → 6.0; “contractor dubai” 31 → 35 impressions, 2 → 0 clicks, position 14.5 → 18.3.

## Public rendering and index diagnostics
Both main directories loaded successfully in an ordinary browser. Both have relevant titles, descriptions, self-canonicals, H1 and cross-links. Top 50 has 50 profiles and search, with early promotional blocks interrupting the list; assess mobile UX and commercial distraction before a bounded layout change. This is not proof of a ranking factor or causal loss. Do not duplicate the recently implemented metadata or create competing pages.

Google indexing report dated 25 Dec: 210 indexed and 407 excluded across all known URLs (617); includes 184 crawled not indexed, 108 alternate canonical, 48 redirected, 30 noindex, 8 404, 1 other 4xx, and 2 server errors (validation passed); remaining categories not itemized here. Many exclusions can be intentional. Historical submitted sitemap cohort from Phase 213: 188/285 indexed, 97 excluded; submitted-only cohort was not freshly reverified today. Google crawl stats showed 10.6K crawl requests over 90 days. Phase 271 reported an admin 520 despite successful live Google fetch; root cause still open. No hosting control panel tab was identified in current browser inventory. Do not change cache, DNS, WAF or PHP configuration without logs and evidence.

## Recovery priorities and acceptance gates
1. P0: correlate origin/edge 5xx timestamps with PHP/DB errors and hosting limits; verify stable public fetches and GSC live tests for homepage, directories and commercial URLs. No changes without evidence.
2. P0: recover the two existing developer directory URLs. Review mobile list accessibility, first-screen readability, profile source/date accuracy, official links and noninterruptive qualified shortlist CTA. Make one bounded change at a time, verify rendering/search and Google live fetch. Preserve distinct intent and self-canonical.
3. P1: map submitted unindexed pages to intent, canonical, status, internal links and demand; fix only unintended exclusions. Consolidate demonstrably redundant thin pages with mapping and safe redirects if validated. Pause mass page creation.
4. P1: focus query/page CTR testing on page-one and near-page-one terms; track matched device/country/query segments with sufficient impressions, not isolated zero clicks.
5. P1: validate actual GA4 organic landing sessions and qualified enquiry events; distinguish test traffic and direct traffic. Strengthen real editorial citations, directory accuracy, local/business relevance and outreach to relevant industry partners; no artificial traffic or link schemes.
6. Evaluate 7-day trend and matched 28-day windows. Target recovery to 184 Google clicks/28 days; next CTR milestone 0.30% (about 191 clicks at unchanged 63,802 impressions). These are targets/scenarios, not forecasts. Report actual qualified leads separately.

## Evidence classification
Public rendering and GSC comparison verified. No fresh live Google URL test, no production change, no server access, no proven recovery or conversion uplift in Phase 272. This report records the corrective prioritization, not an implementation claim.
