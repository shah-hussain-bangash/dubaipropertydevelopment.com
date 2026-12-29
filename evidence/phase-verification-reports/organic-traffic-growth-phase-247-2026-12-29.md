# Phase 247 — Commercial enquiry pathway and publication verification

**Date:** 29 December 2026 (Dubai)  
**Site:** https://dubaipropertydevelopment.com/  
**Source:** https://dubaipropertydevelopment.com/top-10-real-estate-agencies-in-dubai/  
**Existing destination:** https://dubaipropertydevelopment.com/top-property-development/#enquiry

## Objective
Reduce friction between the existing commercial agency guide and a relevant enquiry form without changing the page URL, title, article body, analytics instrumentation or form configuration. Phase 245 observed 526 impressions and zero clicks for the target query; Phase 246 published a title test. These are pre-existing observations, not current-phase growth.

## Before and after
| Surface | Before | After / observation |
|---|---|---|
| Final source link | Inline “contact Dubai Property Development” pointing to /top-property-development/ | WordPress editor saved a distinct, question-led CTA with “Send a property enquiry” linking to /top-property-development/#enquiry |
| Destination | Existing enquiry form | Public form remains accessible; no change to form |
| Source public response | Original inline contact link | Still original after save, refresh and page-specific purge attempt |
| Google live crawl | Phase 246 passed | Fresh test 12:36 PM Dubai: URL is available to Google; page can be indexed |
| Google fetched body | Existing link | Fresh tested HTML search located original inline contact link; new CTA not confirmed |
| Outcomes | No phase-specific lead baseline | No new enquiry, click or conversion uplift verified |

## Implementation and safeguards
Only the exact final contact fragment of the source editor was replaced; reversing the replacement returned the original source byte-for-byte. Editor showed “Page updated”; reload retained the new link and omitted the original text. The previously verified SEO title and self-canonical remained unchanged publicly. 
The new invitation reads: “Planning a purchase or investment in Dubai? Share your preferred area, budget range and timeline with our team.” The button points to the existing unique enquiry anchor.
One matching page-specific NitroPack purge control was activated. It returned to its original state; no explicit purge-success notice was observed, so successful invalidation is not claimed. Public reload still showed the prior link. Google-tested HTML also showed the original link. Cache or alternate rendering source is possible but the cause is not established. No global purge or speculative production change was made.

## Destination verification
Public destination self-canonical, “Talk to our team” and “Planning a property enquiry” headings, existing POST form with unique #enquiry parent and enabled Send enquiry button. Empty required name/email/phone fields; optional interest selection and requirements. The form was not submitted and no personal information was entered.
- Mobile 390×844: anchor top approximately 205px, form width 300px, left 37.5px and right 337.5px; document width 375px.
- Desktop 1366×900: form approximately 568px wide, left 671px/right 1239px; document width 1351px. Desktop anchor positioning not independently verified.
- Screenshot below is a genuine cropped visitor-side form (upper portion partly clipped). It proves destination availability, not source CTA publication or delivery.

![Public form, empty and unsubmitted](../screenshots/public-enquiry-form-phase-247-2026-12-29.jpg)

## Fresh crawl
The Google smartphone live result at 12:36 PM on 29 December displayed **URL is available to Google** and **Page can be indexed**. This is a live eligibility result, not stored inclusion or an index request. Tested HTML search located the legacy contact link. The existing Phase 246 accepted request was not repeated.

## Status and next step
**Partial implementation: saved in WordPress; visitor-side publication not verified.** Check exact public serving/rendering path (page-specific cache and builder content source) before making further edits to this source. Once source HTML contains the new CTA, verify anchor navigation, recrawl and monitor actual organic click and qualified enquiry KPIs. No derived conversion uplift, GA4 events, rankings or lead generation results are claimed.

Rollback if necessary: restore the original trailing inline contact link to /top-property-development/ using the original editor fragment preserved during scoped replacement; verify public output. No rollback performed because the saved change is intentional and no public breakage was observed.
