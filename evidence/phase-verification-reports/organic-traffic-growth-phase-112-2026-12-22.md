# Phase 112 — Commercial excluded-page recovery

**Date:** 22 December 2026 (Dubai)  
**Scope:** Submitted-sitemap prioritization, first-time buyer guide improvement, live verification, Google reprocessing request.

## Diagnosis and prioritization
- Reviewed all-known and sitemap_index.xml coverage separately. The dated coverage snapshot still reports a material crawled-not-indexed cohort. Do not equate all-known exclusions with submitted sitemap exclusions or treat intended redirects/canonicals as errors. Private coverage counts withheld.
- Reviewed 50 sitemap example URLs and prioritized the first-time buyer guide for clear buyer research intent, distinct from the previously edited partnership, luxury-agent and broad developer-directory pages.
- Search Console URL-level inspection reported “Crawled - currently not indexed,” successful smartphone fetch on 24 October 2026, crawl and indexing allowed, user-declared and Google-selected canonical the inspected URL, sitemap discovery. No referring page detected in the inspection; that does not prove no internal or external links exist.
- Live page contained two duplicated native responsive sections with repetitive Dubai/UAE/GCC keyword variants, unsupported citywide yield and appreciation claims. The current canonical and robots directives did not indicate an indexability defect. Specific Google exclusion cause is not confirmed.

## Scoped production implementation
URL: https://dubaipropertydevelopment.com/first-time-property-buyer-dubai/  
WordPress page 41574; eight existing native Elementor widgets:
- H2 market heading 8be817f and 0f5d064: “How to compare similar homes before making an offer.”
- Market text 5d6815e and 77d34a1: comparable-home research; listing versus transaction evidence; no guarantee of returns; same-tab contextual market-analysis link.
- H2 location heading 97f83ed and 25ae7e4: “How to evaluate a community for your first home.”
- Location text ffb53a1 and 42a9d28: comparable community checks, travel, noise, parking, maintenance, current versus proposed amenities and no guaranteed appreciation.
- Preserved existing title, description, H1, URL, canonical, robots, template, tracking and other sections. No mass rewrite, no unverified legal/financial rate claims added.

## Verification
| Check | Observed result |
|---|---|
| Editor preview | Both text widgets at desktop client/scroll width 544/544px; both mobile 311/311px, no local horizontal overflow |
| Published public HTML | Both exact responsive text pairs and four H2s present, four paragraphs per pair, eight paragraph instances total; targeted legacy openings zero |
| Contextual destination | Two same-tab links to /dubai-property-market-analysis/; destination opens, title and self-canonical verified |
| SEO directives | Title First-Time Property Buyer In Dubai \| Buyer Checklist; original description and H1, self-canonical and index, follow retained |
| Fresh Google live inspection | 22 Dec 2026, URL available to Google, page can be indexed, smartphone fetch successful, crawl/indexing allowed, self canonical, one valid breadcrumb |
| Google-tested HTML | Both revised sections and both new H2 titles found in tested source; responsive parity separately verified in public HTML |
| Recrawl submission | Accepted “Indexing requested”; URL added to priority crawl queue |
| Actual inclusion | Pending; existing index status unindexed, no new indexing outcome established |

## Implementation and rollback
- [Published HTML](../../implementation/phase-112-first-time-buyer-research-2026-12-22.html)
- [Original HTML and headings](../../implementation/phase-112-first-time-buyer-research-rollback-2026-12-22.html)

Restore the original H2 titles and exact Code mode text fragments in the eight named widgets only, preview both device sizes, publish and verify publicly.

## Remaining work and measurement
The rest of the article still contains repetitive legacy keyword variants and financial/legal claims requiring separate source review. Market analysis destination had no direct return link to this buyer guide in inspected HTML; seek contextually appropriate inbound links from genuinely relevant indexed pages. Monitor actual Google inclusion and matched organic performance after reprocessing. Do not claim indexing, click or lead increases from successful live eligibility or a priority request. No site-wide validation initiated because other URLs remain unresolved.
