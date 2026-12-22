# Phase 138 — Commercial indexing recovery: new property developments
**Verified:** 22 December 2026 (Dubai).

Target: [New Property Developments in Dubai](https://dubaipropertydevelopment.com/new-property-developments-in-dubai/).

## Diagnosis and selection
Reviewed the all-known URL coverage report (last updated 18 December 2026). The crawled-not-indexed cohort includes actual commercial pages, assets, query variants and system URLs; blanket indexation is inappropriate. The submitted-only filter could not be independently verified. The direct exclusion report, opened from an existing URL inspection, revealed the new developments guide among the commercial URLs. Exact URL inspection subsequently confirmed **URL is not on Google**, **Crawled - currently not indexed**, successful Googlebot smartphone crawl on 16 October 2026, crawl and indexing permitted, both sitemap references, no detected referring page and matching user-declared/Google-selected canonical. The prior project development services guide remained excluded in its stored inspection despite today's earlier accepted recrawl; no redundant request was made for it.

## Production implementation
Published a scoped update to WordPress page 45965. Replaced two repetitive promotional sections, each containing two paragraphs. Widget c212ea5 now describes comparing ready, under-construction and announced projects, shortlisting comparable projects and verifying developer/project details. Widget abd2485 now describes total acquisition and operating costs, timing before handover, assessing a written payment schedule and avoiding assumptions about returns, tax treatment or incentives.

| Check | Result |
|---|---|
| Paragraphs | 4/4 independently verified in fresh public DOM after publish |
| Contextual anchors | 2/2 exact hrefs verified |
| Developer directory | /complete-list-of-developers-in-dubai/ opened successfully, self canonical |
| Market analysis | /analysis/ opened successfully, self canonical |
| Existing H1 | Preserved |
| Canonical | Exact self-referencing target URL preserved |
| Robots | index, follow, other existing directives preserved |
| Google live test | URL available to Google; Page can be indexed; 1 valid breadcrumb item |
| Google-tested HTML | Both complete updated widgets (four paragraphs) and both exact contextual anchor/href pairs verified at source lines 1446 and 1454 as displayed |
| Crawl request | Attempted once; Google returned **Quota Exceeded**, not accepted |

The live test was displayed as 22 December 2026, 3:04 PM. Google’s current index data is distinct from this live test. No claim of actual indexing, ranking or organic traffic gains. The new content addresses specific quality issues but the remaining article has not been comprehensively rewritten. No metadata or global settings changes were made.

## Rollback and next action
[Exact scoped implementation and rollback](../../implementation/phase-138-new-property-developments-2026-12-22.json). Preserve current content; retry a single priority recrawl on a later day if still unindexed and the quota permits. Consider a relevant inbound contextual link from an established indexed guide: Google reported no detected referring page; this is not proof that there are no links. Monitor indexing and matched-period Search Console performance after processing.

Authenticated account details, system tokens, private coverage figures and screenshots are excluded from public evidence.
