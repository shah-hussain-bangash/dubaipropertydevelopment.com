# Phase 152 — Commercial service URL discovery and indexing recovery

**Date:** 23 December 2026 (Dubai)  
**Target:** [Comprehensive Property Development Services](https://dubaipropertydevelopment.com/comprehensive-property-development-services/)  
**Related destination:** [Property development partnerships](https://dubaipropertydevelopment.com/property-development-services-2/)

## Diagnosis
Reviewed Google Search Console Page indexing (latest coverage snapshot dated 18 December 2026), distinguishing all known URLs from sitemap-submitted URLs. Submitted exclusions are dominated by crawled-but-not-indexed and discovered-but-not-indexed URLs, with a small redirect cohort. Utility/account URLs were not targeted for indexing.

The individual commercial service URL inspection reported “Discovered - currently not indexed,” no recorded crawl, no referring sitemaps detected and the page sitemap as the referring page. This was a URL-level discovery observation, not proof that the sitemap was malfunctioning. The public page loaded with a self-referencing canonical and index/follow directives. Initial Google live test reported eligibility and valid breadcrumbs. The page had vague introductory content and a placeholder development-management button with href="#" in each responsive layout.

## Implementation
Scoped Elementor edits in both existing responsive layouts:
- Replaced both introductory text widgets with an answer-first service roadmap: “Explore comprehensive property development services in Dubai, from land acquisition and design to construction management, sales and post-handover value creation. This roadmap helps investors, plot owners and developers compare the scope of each service, responsibilities and project milestones before discussing a development partnership.”
- Added the contextual anchor “property development services and partnership options” in both introductions, pointing to /property-development-services-2/.
- Replaced both “Start of Development Progress” placeholder buttons with “Explore Development Partnerships,” pointing to the same internal URL in the current tab.
- Retained existing URL, page title, service structure and index directives. The existing automatically derived meta description updated in response to the new opening copy. No template-wide configuration or sitemap change.

## Verification
- Confirmed both updated text widgets and their destinations and both repaired buttons in the Elementor preview; publication completed.
- Reloaded the production page and verified both actual rendered responsive HTML variants contain identical updated paragraphs and contextual links. Both buttons have the intended href and no new-tab target. Canonical and index/follow preserved.
- Opened the intended partnership-services destination; confirmed relevant service/partnership content and the existing reciprocal “Full development services” link to the target URL. No redundant incoming link was added.
- Fresh Google live URL inspection after publication: URL available to Google, page can be indexed, valid breadcrumb enhancement. Exact revised paragraph, contextual link and repaired button href/label were observed in the Google-tested HTML; both variants independently verified in production.
- Requested indexing once. Google displayed “Indexing requested” and confirmed the URL was added to a priority crawl queue.

## Remaining work and rollback
The URL had not been indexed at diagnosis; acceptance of a crawl request and live eligibility do not establish index inclusion or traffic gains. Reinspect after Google processes the request, and monitor the submitted-URL coverage report. Existing investment-return and ownership marketing claims elsewhere on the page were not validated or revised in this narrowly scoped change; refer these to the business/content owner for substantiation and compliance review. The automatic description can be refined in a subsequent scoped metadata review.

Rollback if required: restore the original two introductory text widgets and the original button text/link in Elementor revisions, then republish and retest.

## Evidence privacy
Qualitative sanitized evidence only; no private raw Search Console analytics, computed private percentages, screenshots, credentials or account identifiers.
