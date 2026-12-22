# Phase 128 — Investment keyword relevance and organic click recovery

**Verified:** 22 December 2026 (Dubai) | **Status:** published, public DOM verified, Google live test passed; performance outcome pending.

## Search diagnosis
Authenticated Search Console, correct URL-prefix property, Web search. Three-month property-level baseline reviewed (21 September–20 December). Search Console overview identified the existing [how-to-invest guide](https://dubaipropertydevelopment.com/how-to-invest-in-dubai-real-estate/) as an impression-growth opportunity. Opened the exact page-filtered matched weekly comparison (13–19 December versus 6–12 December). Impressions more than doubled, but clicks fell to zero, CTR declined, and impression-weighted average position deteriorated. Weak ranking is a likely barrier to click capture; not a snippet-only problem.

Current page-filtered Queries include "property investment dubai", "dubai real estate investment", "dubai property investment", "buy property in dubai for investment", "buying rental property in dubai" and "dubai property investment opportunities". All reviewed terms showed increased impressions in the comparison; page-level zero clicks establishes no captured clicks for that page in the current week. This is not an exact-query-only property-wide comparison, and no assertion is made that the page is the sole ranking URL for these terms.

Public version withholds private numerical query/search metrics and account identifiers. Dated numerical comparison delivered privately to the owner. The chart accessibility range was malformed, so used the explicitly dated cards and table, not the chart.

## Published scoped improvement
Existing SEO title and description are already useful and query-aligned; preserved both, as well as H1, URL, index/follow, canonical and existing step-by-step/ROI material. Selected one legacy section with repeated phrases and unsupported location/return claims: "Emerging Hotspots and Market Trends". Replaced the same two paragraphs in both desktop and mobile Elementor text widgets (abd7b4f, ce68f23).

- Practical community/property shortlist criteria based on intended tenant, property type, location, supply and registered sale comparables.
- Rental-property cash-flow comparison sheet with acquisition costs, achieved rent, service charges, vacancy, maintenance and net income before financing; separates off-plan construction from rental-income period. No promised returns.
- Two contextual same-tab links per widget, four total placements: [community guide](https://dubaipropertydevelopment.com/best-areas-to-buy-property-in-dubai/) and [market analysis](https://dubaipropertydevelopment.com/dubai-property-market-analysis/). Both destinations were freshly checked during Phase 127.

## Production and Google verification
- Confirmed the exact old HTML in both variants, edited desktop and mobile separately, checked previews, and published once. Publish control returned disabled.
- Reloaded the normal public URL: exact new text in both widget IDs, both contextual links in each, zero occurrences of selected legacy opening phrase. H1, exact SEO title/description, self canonical and robots directives unchanged.
- Google index: "URL is on Google", "Page is indexed", HTTPS and one valid breadcrumb.
- Live URL test tested on 22 December at 1:10 PM: "URL is available to Google" and "Page can be indexed", valid breadcrumb. In Google's tested HTML search, line 1510 displayed both exact new paragraphs and contextual hrefs in desktop widget abd7b4f, along with preserved adjacent sections. Public DOM separately verified both responsive variants. Google panel showed the earlier request as "Request again"; an earlier Phase 114 accepted request exists. Did not duplicate an existing request. A live test is not a recrawl queue confirmation or proof of updated indexed content.

## Retest
Compare the same page-filtered query cohort over completed matched weekly windows after Google recrawls, then validate with matched 28-day windows. Track clicks, impressions, CTR and average position; segment by query and device where sufficient data exists. Check indexed crawl date before requesting again. No new ranking/CTR gain or traffic improvement is claimed; the impression gain predates this publication. No change to unrelated developer pages, sitemap or sitewide configuration. Other legacy passages and promotional modules remain outside this scoped improvement.

[Exact implementation and rollback](../../implementation/phase-128-investment-guide-relevance-2026-12-22.json).
