# Phase 187 — Commercial investment query overlap and Elementor rendering discrepancy
**Date:** 23 December 2026 | **Domain:** DubaiPropertyDevelopment.com

## Verified measurement and intent mapping
Exact Search Console Web comparison date controls confirmed 24 November–21 December 2026 vs 27 October–23 November 2026, resolving the earlier chart-date anomaly. The Dubai property investment query gained visibility and improved average position but click capture remains weak. Query-to-page mapping showed overlapping visibility across:
- https://dubaipropertydevelopment.com/high-roi-property-investments/ — most impressions, no recorded clicks; already received metadata improvements.
- https://dubaipropertydevelopment.com/how-to-invest-in-dubai-real-estate/ — the clicked landing page.
- https://dubaipropertydevelopment.com/real-estate-investment-in-dubai/
- https://dubaipropertydevelopment.com/how-to-invest-in-dubai/ — strongest average position of the mapped pages.
- https://dubaipropertydevelopment.com/property-investment-deals-in-dubai/

This is observed overlapping visibility rather than proven causal cannibalization. Preserve distinct process, yield/cost, overview and deal intents; do not redirect or alter canonicals without a stronger intent/content review.

## Scoped saved revision
Selected the existing how-to-invest-in-dubai guide. The signed-in WordPress page list, public guide and code editor opened. Five legacy text sections (market context, ready/off-plan comparison, off-plan verification, commercial premises, downside risk) were rewritten in both identical content variants. Exact editor readback verified both copies of each replacement and byte-for-byte preservation of content outside the changes. WordPress confirmed Page updated; a fresh editor reload confirmed the changes persisted. No title, URL, schema, plugins, lead forms or sitewide setting changes.

Official source checks: [DLD real estate data](https://dubailand.gov.ae/en/open-data/real-estate-data/), [Project Status Enquiry](https://dubailand.gov.ae/en/eservices/real-estate-project-status-landing/), [Service Charge Index](https://dubailand.gov.ae/en/eservices/service-charge-index-overview/service-charge-index/). New text avoids broad assurances of profitability, uses conditional comparables and preserves the previous illustrative example and links.

## Critical production rendering discrepancy
Fresh public navigation and a query-parameter cache-bypass check showed old text, despite persisted WordPress content; original title and self canonical were retained. Existing index inclusion confirmed. Google's live URL test reported availability, indexability and valid breadcrumb, but its HTML search confirmed the legacy paragraph still appears inside a separate Elementor text-editor widget. Therefore the WordPress revision is saved but **not publicly verified as rendered**. Elementor editor opened and relevant desktop/mobile widget pair was located; widget edit control did not become reliably accessible. No Elementor content publication claimed, no cache flush or recrawl requested while the old version remains served. No attribution of traffic, rankings, AI citations or lead improvements.

Next: synchronize the authoritative Elementor widgets to the exact saved revision, verify both responsive variants, fresh canonical HTML and Google-tested source; then request recrawl. Further remaining legacy investment statements elsewhere were not audited or rewritten in this scoped phase.

Public evidence excludes private analytics volumes and derived percentages, private account identifiers, screenshots and visitor data.
