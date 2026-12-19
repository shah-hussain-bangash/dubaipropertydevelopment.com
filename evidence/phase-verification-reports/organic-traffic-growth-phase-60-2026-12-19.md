# Phase 60 | Top 20 developer shortlist intent differentiation
Date: 19 December 2026 (Dubai)

Target: https://dubaipropertydevelopment.com/top-20-developers/

## Diagnosis
The 28-day Search Console query cohort containing "top 20 developers" showed a click-capture opportunity and overlapping landing-page visibility. The Top 50 guide attracted the majority of observed URL-level impressions in this cohort. Both guides already cross-linked. This is not proof of harmful cannibalization; the existing Top 50 guide and its title, profile list and URL were preserved.

## Production change
Edited the specific Elementor HTML widget for "How to use the Top 20 shortlist", not the main template, listing code, or profile data. Clarified that the guide covers 20 featured Dubai developers and is not a UAE-wide or independently measured ranking. Added practical comparison criteria (location, property type, completed projects, current brochures, availability, price, payment schedule, delivery and after-sales service) and explained how the Top 50 guide, A–Z directory and property listings complement the shortlist. Retained all three widget links. Existing public enhancement links remained present.

## Verification
| Check | Result |
|---|---|
| Elementor save | Publish disabled after save |
| Normal published route | New guidance present on reload |
| Public title | Top 20 Dubai Property Developers \| Projects & Brochures (unchanged) |
| Canonical | https://dubaipropertydevelopment.com/top-20-developers/ |
| Visible H1 | One |
| Existing public contextual links | A–Z directory, Top 50, property listings, Top 10, presentation documents |
| Historical inspection | URL is on Google, page indexed, HTTPS, one valid breadcrumb item |
| Fresh live test | 19 December 2026, 1:33 PM Dubai; URL is available to Google; page can be indexed; one valid breadcrumb item |
| Google tested body HTML | Not separately confirmed |
| Independent mobile rendering and form functionality | Not tested |
| Fresh indexing request | Not submitted |
| Post-change organic clicks and enquiries | Not yet measured |

## Intent architecture
```mermaid
flowchart LR
 A[Top 20: focused shortlist] <--> B[Top 50: wider directory]
 A --> C[A–Z name-based research]
 A --> D[Property listings]
 D --> E[Potential enquiries]
```

No newly observed private analytics metrics are disclosed. No ranking, CTR or traffic gain is claimed. Further monitoring should use comparable periods and query-page dimensions.
