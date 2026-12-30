# Phase 267 — Dubai property investment query attribution and search-intent differentiation

**Verification:** 30 December 2026, Dubai. **Exact query:** dubai real estate investment. **Source:** Google Search Console Web search, comparison UI “Last 28 days” vs “Previous 28 days”. Exact calendar endpoints were not separately captured.

| Property-level metric | Prior | Latest | Change |
|---|---:|---:|---:|
| Impressions | 21 | 479 | +458 (+2,180.95%) |
| Clicks | 0 | 0 | 0 |
| CTR | 0% | 0% | 0 pp |
| Average position | 24.8 | 48.2 | 23.4 positions worse |

| Landing page | Prior impressions | Latest impressions | Prior position | Latest position |
|---|---:|---:|---:|---:|
| /how-to-invest-in-dubai-real-estate/ | 0 | 181 | — | 54.4 |
| /high-roi-property-investments/ | 20 | 158 | 24.5 | 25.7 |
| /real-estate-investment-in-dubai/ | 0 | 118 | — | 78.3 |
| /how-to-invest-in-dubai/ | 1 | 48 | 30.0 | 44.4 |
| /why-invest-in-dubai-real-estate/ | 0 | 20 | — | 63.3 |
| /dubai-real-estate-investment/ | 0 | 2 | — | 8.0 |

All page rows recorded zero clicks in both periods. No ranking for zero-impression prior rows is represented. Property-level impressions are the canonical metric; page rows may overlap and should not be summed as unique property impressions. The guide had the largest latest page-level exposure; the high-ROI guide had better ranking among the three leading rows. The 2-impression position-8 row has insufficient evidence to establish dominance. Multiple URLs do not prove harmful cannibalization or a causal ranking loss.

## Scope and findings

The primary editorial buying guide /how-to-invest-in-dubai-real-estate/ has documented purchase steps, costs, project checking and financing; it was directly accessible with a self-canonical. The /high-roi-property-investments/ specialist covers yield and total returns; Phase 266 answer retained in fresh production. The third article /real-estate-investment-in-dubai/ already compared investment methods in its opening but its step-by-step section used keyword repetition and asserted success. Duplicate intent was addressed through differentiated contextual routing, rather than a redirect or canonical consolidation.

## Actual implementation

Replaced the existing Step-by-Step Guide to Real Estate Investment In Dubai Text Editor widget in both responsive article variants (identical original sources). Three paragraphs: direct investment route comparison; contextual links to the buying guide and yield specialist with no profit guarantee; qualified enquiry requesting budget range, preferred area/property type, holding period and objective. No metadata, schema, page removals, redirects, global templates, server settings or form settings changed. Other legacy repetitive copy and keyword-only blocks and promotional projected-return banner remain; review in later controlled scope. All exact before/after editor input is preserved for rollback.

## Verification

- Elementor saved (Publish disabled). Mobile portrait preview contained the new question and CTA.
- Fresh production reload showed both responsive copies with three paragraphs each, matching all three intended hrefs; previous success claim absent. Self-canonical and index/follow preserved.
- Direct buying guide, yield guide and enquiry anchor loaded; one existing enquiry form with brief field. No inline click traversal or form submission/delivery tested.
- Stored Google inspection: URL on Google, indexed, HTTPS. Live inspection 30 Dec 2026 9:03 AM Dubai: URL available to Google, page can be indexed, valid breadcrumb. Google-fetched HTML contains exact new question, risk statement, both guide links and enquiry href.
- Indexing request accepted: URL added to priority crawl queue. Acceptance is not proof of refreshed index or improved ranking.

## Measurement

Recompare exact query and URL attribution over complete matched 28-day periods, monitor the three leading landing pages and the low-volume position-8 page, track organic clicks, CTR and qualified enquiries separately. Only re-evaluate consolidation with sustained intent and performance evidence. No measured post-change rankings, traffic, AI citations or qualified leads yet.

[Implementation and rollback](../implementation/phase-267-investment-route-elementor-content.json) · [Professional attribution graphic](../portfolio/phase-267-investment-attribution.svg)
