# Phase 281 — High-impression developer query recovery

**Date:** 30 December 2026 (Dubai)  
**Page:** https://dubaipropertydevelopment.com/  
**Status:** Published, production verified and Google live fetch passed.

![Developer query and homepage attribution](../portfolio/phase-281-developer-query-recovery.svg)

## Fresh Search Console Web search data
1–28 December 2026: 92 clicks, 63.8K displayed impressions, average position 42.5. Three-month report 29 September–28 December: 492 clicks, approximately 147K impressions, average position 39.1. These are historical observations, not Phase 281 outcomes.

| Query | Impressions | Clicks | Average position |
|---|---:|---:|---:|
| dubai property developers | 577 | 0 | 24.3 |
| property developers in dubai | 524 | 0 | 35.6 |
| top real estate companies in dubai | 519 | 0 | 11.3 |
| real estate developers dubai | 486 | 0 | 47.4 |
| property investment dubai | 485 | 0 | 54.9 |

Exact query "dubai property developers" page attribution:
| URL | Impressions | Clicks | Average position |
|---|---:|---:|---:|
| Homepage | 479 | 0 | 13.5 |
| Complete directory | 86 | 0 | 85.2 |
| Top 20 | 23 | 0 | 55.1 |
| Top 50 | 2 | 0 | 41.0 |

Page-row totals need not equal property-level query totals. Homepage is dominant, not proof of harmful cannibalization.

## Production implementation
Appended one semantic details/summary question to the existing sixth FAQ HTML widget. Preserved question 06 exactly. New question 07 answers how to compare developers, links to both existing directories and the DLD project-status service. No new page, metadata rewrite, FAQ rich-result claim or ranking promise. [Exact HTML and rollback](../implementation/phase-281-homepage-developer-faq.html).

## Verification
- Public homepage: seven FAQ details, new answer present, accordion expanded, three linked destinations visible and hrefs verified.
- Prior question 06, homepage title, description, H1, enquiry anchor and agency partner CTA preserved.
- Google live smartphone homepage test 11:52 AM Dubai: URL available, successful fetch, crawling and indexing allowed.
- Exact Google-tested HTML search not confirmed; no new indexing request. Linked URLs were checked in DOM, not freshly fetched individually.
- No measured post-change ranking, click, traffic or qualified enquiry uplift. No hosting change.
