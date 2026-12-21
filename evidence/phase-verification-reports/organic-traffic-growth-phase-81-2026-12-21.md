# Phase 81 — Native partnership/off-plan content and renderer diagnosis
Date: 21 December 2026 (Dubai).

## Renderer investigation
- WordPress installed plugins inventory identifies active DPD Directory & Guide Navigation v1.0.3 (dpd-directory/main.php), described as responsive directory cards sourced from existing Elementor content with navigation. This is a likely source of the directory editor/public differences; PHP source was not available for verification. Do not treat exact implementation mechanism as proven.
- Active DPD Journal Layout v1.0.1 manages original journal pages; its admin list includes the Top 50 and partnership/off-plan guide. DPD Elementor Page Release v1.0 is inactive. No plugin activation, deactivation, bulk journal restoration or sitewide settings changes made.
- Recommend source-controlled backup/staging inspection of the directory renderer, then a narrow patch and anonymous responsive/indexability checks. Do not disable active production plugin as a diagnostic shortcut.

## Search opportunity
Reviewed comparable 28-day Search Console query and landing-page reports. Continued low click capture despite meaningful impressions. Selected existing property-development-in-dubai landing page, distinct partnership-versus-off-plan intent, rather than another competing article. Private new numeric figures not republished.

## Production edit and verification
- URL https://dubaipropertydevelopment.com/property-development-in-dubai/, WordPress page 424.
- Native Elementor edits to four widget IDs 5d0b66ea, 755ec9bc, f819fcb, 21c1108. Two sections revised in both responsive variants (four list items per widget). Removed language implying significantly higher partnership returns, below-market pricing and instant equity in these targeted lists; added project-risk, payment, delivery, costs, control and exit considerations without numerical promises.
- Public normal URL DOM confirms all four exact revised widgets, 16 list items, zero occurrences of two targeted outdated phrases. Original H1 Property Development In Dubai; title Dubai Development Partnerships Vs Off-Plan Sales; existing description, self-canonical and index/follow all preserved.
- No new shortcode, snippet or page. No blanket financial or content accuracy claim: other article sections and promotional cards still need review. General project checks can be supported with official DLD project status service: https://dubailand.gov.ae/en/eservices/real-estate-project-status-landing.
- [Exact implementation and rollback](../../implementation/phase-81-partnership-offplan-comparison-2026-12-21.md).
- Google fresh inspection/recrawl not repeated after same-day quota limit. Full anonymous/mobile visual and speed QA, actual ranking and enquiry growth remain pending. No independent links acquired or outreach sent.

## Follow-up
Resolve source renderer safely; prepare individually authorized editorial outreach; review remaining valuable excluded URLs, complete mobile lab assessment and GA4 test lead verification. Reassess comparable 28-day metrics after time for recrawl. No new private data or uplift claimed.
