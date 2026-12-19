# Phase 35 — Active Analytics property recovery and developer template diagnosis

**Date:** 19 December 2026 (Dubai)  
**Status:** Verified diagnostic and completed Search Console–GA4 integration; no production website content or tag changes.

## Verified measurement findings

- Opened the domain-named GA4 property. Its home screen and web stream show no data collection.
- Google’s tag setup detected an existing Google tag already installed on the live website, with a different Analytics destination.
- Located the original Dubai Property Development property using the all-accounts property selector. Its web stream measurement identifier matched the on-site tag, and its stream reported receiving traffic in the past 48 hours.
- The original property has enhanced measurement enabled and received page views, contact-link clicks and form starts. Configured lead qualification and closed-conversion key events showed no recently detected stream data; form submission and qualified lead attribution remain unverified.
- Reviewed the original property's acquisition report. Organic search is its largest reported acquisition channel. The recently reported increase requires reconciliation with Search Console and traffic-quality checks; no causal SEO uplift can be asserted.
- GA4 recommended linking the existing Search Console property. With explicit owner consent, created the link to the original active web stream. Google displayed “Link created successfully” and the saved link appeared in the integration table dated 19 December 2026. Existing Google tag and property were preserved. Integrated report availability and successful enquiry events remain pending.

## Developer template root cause

The [Top 20 guide](https://dubaipropertydevelopment.com/top-20-developers/) is accessible in the regular WordPress editor. Its Classic-block body contains simplified text, not the rendered public directory, profiles and interactive brochure interface. The Elementor canvas does not expose this public presentation. The installed website includes custom DPD plugins and a separate Top 50 link-processing snippet, but the exact rendering owner was not conclusively identified. No replacement of the body, site-wide snippet, plugin or cache settings was performed.

The [Top 50 guide](https://dubaipropertydevelopment.com/top-50-property-developers-in-dubai/) should retain its broad discoverability and its established profile structure. Differentiate the Top 20 guide by project comparison and buyer verification rather than repeated profiles. An existing broader-directory link should be preserved. Proposed copy:

- Top 20: “Compare 20 selected Dubai property developers through project examples, locations and buyer due-diligence checks. This is a selected shortlist, not an official ranking. Verify project details before requesting a brochure.”
- Top 50: preserve broader discovery, developer profiles, and links; explain that selection is editorial, not a government ranking.

The proposed content remains unpublished.

## Independent editorial outreach

Build a verifiable Dubai project due-diligence checklist using the [Dubai Land Department real estate open data](https://dubailand.gov.ae/en/open-data/real-estate-data/) and [project status enquiry](https://dubailand.gov.ae/en/eservices/real-estate-project-status-landing). Offer original developer-side observations and a transparent methodology to [MEED editorial](https://www.meed.com/contacts) or other relevant independent publishers. No payments, link exchanges, unsolicited mass messages, outreach sends or acquired links are claimed.

## Measurement verification plan

1. Keep the original GA4 property; do not install a duplicate Google tag.
2. Reconcile identical date ranges and hostname/source filters; investigate sudden growth, Google organic attribution and possible anomalous automated traffic.
3. Validate the contact form's actual success response before emitting `generate_lead`; separately report contact clicks, form starts and brochure downloads.
4. Set up a qualified lead event only after CRM confirmation; avoid transmitting personal information.
5. Test using DebugView/Realtime and validate against actual CRM records, counting one successful submission once.

No account IDs, measurement IDs, raw private GA4/GSC metrics, or account screenshots are included. No new SEO traffic gain or verified enquiry count claimed.

![Analytics destination diagnosis](../analytics-destination-recovery-phase-35-2026-12-19.svg)

