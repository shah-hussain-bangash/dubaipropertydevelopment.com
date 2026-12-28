# Phase 227 — Commercial topical authority gap and fresh search comparison
**Date:** 28 December 2026 (Dubai). **Status:** fresh GSC verified; public competitor and content review; scoped editorial proposal, not deployed.

## Fresh Search Console evidence
Browser access restored to the exact URL-prefix property. Read Google's overview recommendations and clicked each page performance link, Search type Web, exact page filter. Exact date endpoints visible.

| Page | Prior week | Latest week | Prior impressions | Latest impressions | Prior/latest clicks | Prior/latest CTR | Prior/latest position |
|---|---|---|---:|---:|---|---|---|
| /how-to-invest-in-dubai-real-estate/ | Dec 11–17 | Dec 18–24 | 1,108 | 2,380 | 0 / 0 | 0% / 0% | 54.7 / 65.1 |
| /high-roi-property-investments/ | Dec 9–15 | Dec 16–22 | 1,350 | 422 | 0 / 0 | 0% / 0% | 50.6 / 75.9 |

How-to impressions +114.8%; ROI impressions -68.7%; positions worsened 10.4 and 25.3 respectively. Different date windows: do not aggregate or treat as like-for-like cross-page overlap. These are descriptive, not proof of root cause or post-edit effect.

| Page-filtered exact query | Previous impressions | Latest impressions |
|---|---:|---:|
| property investment dubai | 52 | 85 |
| invest in dubai real estate | 34 | 73 |
| buy property in dubai for investment | 36 | 72 |
| buying rental property in dubai | 12 | 42 |
| (ROI page) high roi property dubai | 32 | 28 |
| (ROI page) high-yield properties in dubai | 13 | 23 |

The rental-property query grew by 250% from a small base. Page total clicks zero in both weeks; query impressions are not keyword volume or proof of top ranking. No fresh query-to-all-pages or canonical check.

## Content and competitor gap
- [How-to investment guide](https://dubaipropertydevelopment.com/how-to-invest-in-dubai-real-estate/) public retrieved text (4-day crawl label on first open; refreshed search extraction also available) contains useful answer-first content, official DLD transactional references, current residential comparison and net yield paragraph. The residential section mentions reviewing an existing lease, payments and maintenance, but text searches for Ejari and security deposit returned no matches. This is a potential specific content gap, not proof all desktop/mobile layouts currently omit it.
- Existing contextual link from how-to opening to Dubai property yield and ROI guide already present; preserve and do not add redundant link. ROI guide's public content was not freshly verified in this phase; Phase 219 already prepared a scoped credibility patch, not deployed. Preserve its distinct net yield and scenario assessment role rather than create another broad investment page.
- [Sobha Realty tenanted-property buyer guide](https://sobharealty.com/media-center/blogs/buying-tenanted-property-dubai) retrieved search extract includes tenancy, payment, deposit and transfer checklist. [Conveyancing Guide](https://conveyancingguide.ae/buying-a-tenanted-property/) distinguishes intended possession and existing lease review. Public content benchmarks, not measured keyword rankings.
- [DLD Dubai REST](https://dubailand.gov.ae/en/eservices/dubai-rest/) supports property, lease, rent and service-charge services; [DLD Rental Index](https://dubailand.gov.ae/en/eservices/rental-index-overview/rental-index/) provides property-specific inputs. These do not independently prove the rent or tenancy terms of a given unit.

## Proposed scoped addition (not deployed)
Add to existing Residential Property Investment section after the current lease-review sentence, only if current responsive widgets do not already contain equivalent guidance. Preserve original published content, title, URL and source links; do not duplicate Phase 128 location and rental property guidance.

### Should you buy an occupied or vacant rental property in Dubai?
An occupied home may provide rental income sooner, but the existing rent, lease expiry, payment record and obligations affect the investor's actual cash flow. A vacant unit offers a different leasing timeline; budget for marketing, vacancy, preparation and maintenance before assuming rental income.

| Comparison | Occupied unit | Vacant unit |
|---|---|---|
| Income assumptions | Review the signed lease and registered tenancy details (where applicable), payment history and any arrears | Estimate achievable rent from comparable evidence, with an explicit initial vacancy period |
| Documents | Reconcile lease dates, rent and any outstanding notices or disputes; seek independent advice on rights and obligations | Ask for evidence of vacant possession and inspect readiness before committing |
| Transfer | Agree in writing how prepaid rent, deposit and management records will be handled | Estimate preparation, leasing and operating costs |
| Next step | Verify with authorized parties rather than relying on a listing's yield promise | Obtain building-specific charges and compare the downside scenario |

Use [Dubai REST](https://dubailand.gov.ae/en/eservices/dubai-rest/) and the [DLD rental index](https://dubailand.gov.ae/en/eservices/rental-index-overview/rental-index/) as starting points for official services and rental benchmarks; confirm exact tenancy and contract matters independently. Do not assume a purchase automatically ends an existing lease; obtain qualified advice before relying on a possession date. Never request a tenant's personal information in public enquiry forms.

**Practical illustration, not actual market rent:** a unit with AED 80,000 annual contractual rent but AED 20,000 already received by the seller for the buyer's post-transfer period needs a documented apportionment discussion; the buyer should not assume receipt of an entire year's rent immediately after transfer. Actual amount and transfer treatment depend on agreement and verified records. Compare operating costs and cash timing using the already-linked ROI guide.

## Implementation and monitoring
- Verify current WordPress page and relevant responsive elements; preserve useful existing sections and avoid duplicate links. Review source URLs, visible copy, mobile and HTTP success, then Google live eligibility and indexing request if appropriate.
- Recheck page-filtered query performance over complete matched windows, and query-to-page distribution for rental-property vs broad investment and high-ROI terms before any further canonical or content consolidation. Historically server 5xx issues unresolved; no fresh live crawl was performed now.
- Track genuine enquiries separately; no new lead, ranking, indexing or traffic uplift attributed to this phase. No production edit or hosting change, no fresh public ROI snapshot verified. Public sanitized evidence includes aggregate GSC metrics and sources only; no user identifiers, credentials or private visitor data.
