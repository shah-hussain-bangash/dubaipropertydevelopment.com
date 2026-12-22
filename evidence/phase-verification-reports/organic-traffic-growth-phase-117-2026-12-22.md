# Phase 117 — Competitor content and keyword opportunity analysis

**Date:** 22 December 2026 (Dubai)  
**Scope:** Qualitative search-result and content benchmarking, scoped production implementation and verification.

## Method
Reviewed returned web-search results for Dubai off-plan property buyer checklists, developers, payment-plan research, reservation-deposit refund questions and SPA/handover due diligence. Competitor pages are content benchmarks, not a measured Google SERP rank export. No third-party keyword volume, paid keyword difficulty, or competitor traffic estimate was obtained; keyword priority is editorial judgment based on relevance to the buyer decision and gaps in the live guide. Do not claim these terms are exclusive or absent from all pages.

| Source | Observed coverage | Content opportunity |
|---|---|---|
| [Bayut off-plan listings](https://www.bayut.com/new-projects/dubai/) | Project discovery, purchase stages, documents and payments | Practical written-term checks rather than generic purchase steps |
| [Property Finder due diligence](https://www.propertyfinder.ae/blog/what-is-due-diligence-real-estate/) | Risk checks, title/developer credentials, agreement and financial review | Explicit contract checklist and links to existing investment research |
| [M&M Real Estate booking-to-handover guide](https://www.mandmrealestate.ae/insights/off-plan-booking-to-handover-what-each-stage-requires) | Reservation terms, cancellation, agreement and records | Clear booking and contract transitions |
| [DDA Consulting reservation deposit guide](https://ddalegal.ae/blog/dubai-off-plan-booking-form-reservation-deposit-1210) | Refund conditions and reservation payment allocation | Original numerical example testing cash required at the first due date |
| [DLD project status enquiry](https://dubailand.gov.ae/en/eservices/real-estate-project-status-landing/) | Official project verification service | Direct reference in the SPA section |

## Keyword-to-page mapping
| Query cluster | Target and action |
|---|---|
| Dubai off-plan property booking deposit; is off-plan booking deposit refundable Dubai | Existing off-plan guide; replace reservation section with conditional payment/refund checks |
| Off-plan SPA checklist Dubai; Dubai off-plan sale and purchase agreement | Same guide; replace generic agreement section, distinguish registration charge from document |
| Off-plan developer verification Dubai | Same guide, already improved in Phase 116; preserve |
| Dubai off-plan payment plan comparison | Existing payment-plan section; preserve and supplement with cash requirement example |
| Off-plan handover delays Dubai | Covered partially in revised agreement checks; consider deeper construction/handover section |

Prioritized existing [off-plan buyer guide](https://dubaipropertydevelopment.com/buy-off-plan-property-dubai/) rather than publishing competing thin pages. Phase 116 URL inspection identified the guide as unindexed with correct prior technical eligibility; Phase 116 indexing request was accepted earlier today. Competitor benchmarks informed the gaps, but content is independently written.

## Implementation
The live booking section claimed typical deposit ranges guaranteed exclusive allocation and minimized risk; the legacy SPA paragraphs conflated a fee with the registration certificate. Replaced both desktop and mobile variants with three practical paragraphs each, a contract-document comparison, a DLD official reference and internal link to the investment guide. Original worked example: AED 1,350,000 hypothetical price; AED 35,000 reservation; AED 135,000 first scheduled payment. If fully credited, additional cash is AED 100,000 and paid total AED 135,000; if additional, cash due is AED 135,000 and paid total AED 170,000. Difference AED 35,000. Explicitly hypothetical, before fees, not an offer or general refund right. No legal guarantee or fixed transaction fee asserted; independent advice recommended.

## Production tests
- Captured exact four original widget HTML values, updated via Elementor Code/Visual synchronization, confirmed mobile preview correct and desktop counterparts hidden in the mobile preview.
- Published and independently reloaded the live page. Confirmed all four exact body sections, two matching responsive pairs, DLD and investment-guide href/target/rel values, and prior Phase 116 developer/community text unchanged. Title, description, canonical and robots unchanged.
- [Implementation and rollback record](../../implementation/phase-117-off-plan-booking-spa-2026-12-22.json) contains the exact before and after HTML with public widget IDs.
- No new Google request or live test performed in this phase because the same URL was already queued today in Phase 116. No separate public real-device test performed. Google index inclusion, actual rankings, CTR and organic clicks remain unverified.
- Remaining legacy construction/diversification paragraphs, collapsed keyword-only lists, sitemap processing and inbound links need review.

## Measurement
Monitor keyword variants against this URL after it is indexed; compare matched 28-day periods, distinguish query and page-level metrics, and evaluate assisted journeys/qualified leads only when attributable. No extrapolation of traffic from competitor search result presence. No private Search Console metrics or account identifiers disclosed.
