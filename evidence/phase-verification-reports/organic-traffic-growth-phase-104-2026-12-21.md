# Phase 104 — Exact property-feature route migration
**Date:** 21 December 2026 (Dubai)  
**Site:** https://dubaipropertydevelopment.com/

## Implementation
WordPress property-feature term links now use the `/feature/` base; the previous `/property_feature/` paths were historical missing URLs. The feature terms exist and their admin-generated View URLs match the same slugs. Verified destination fetchability before publishing four exact, active Rank Math 301 rules.

| Source (relative path) | Destination | Match | Type |
|---|---|---|---|
| property_feature/natural-light/ | https://dubaipropertydevelopment.com/feature/natural-light/ | Exact | 301 |
| property_feature/patio/ | https://dubaipropertydevelopment.com/feature/patio/ | Exact | 301 |
| property_feature/solar-panels/ | https://dubaipropertydevelopment.com/feature/solar-panels/ | Exact | 301 |
| property_feature/furnished-floors/ | https://dubaipropertydevelopment.com/feature/furnished-floors/ | Exact | 301 |

No changes to general taxonomy settings, global redirect rules, property assignments, robots, sitemap or existing unrelated redirections. Do not use a regex or redirect unknown terms to an unrelated destination.

## Verification and limitations
- WordPress listed all four rules as active 301 and registered subsequent hits on each.
- Direct browser navigation to old and replacement paths timed out; therefore no independent raw HTTP response-chain trace is claimed.
- Separate authorized Google live inspection was used to verify the corresponding destination fetch and tested archive titles after the change. Destination archives retain follow/noindex; no new indexable landing pages are created.
- Prior active 301 for the obsolete investment article was retained.
- `/download/` and `/testing-page/`: no exact replacement verified by searching the Pages inventory. Retain until legitimate replacement or referring link is identified. The literal plugin-resource example is not a landing-page candidate; do not probe or redirect a broad path.
- Historical Google coverage clearance remains pending. No new indexing request, traffic, backlink or conversion improvement established. No private account data, screenshots or analytics counts reproduced.

## Rollback
WordPress → Rank Math SEO → Redirections → locate each exact source above → Deactivate only the individual Phase 104 rule. Retain all prior rules. Recheck current behavior, including destination and index directives. Do not delete the associated terms or properties.
