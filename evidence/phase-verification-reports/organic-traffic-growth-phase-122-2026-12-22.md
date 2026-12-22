# Phase 122 — Organic enquiry conversion and GA4 attribution audit

**Date:** 22 December 2026 (Dubai)  
**Status:** Scoped production change verified; domain-specific attribution and successful lead delivery remain unverified.

## Analytics evidence
- Inspected the available GA4 traffic-acquisition report with 18–20 December compared against 15–17 December. A DubaiPropertyDevelopment.com hostname condition was present in the report URL, but its filter label was blank and the hostname secondary dimension returned `--` in every channel row. Thus the displayed figures are not reliable domain-specific counts.
- The inspected shared property had one web stream, whose URL is Zenith Developer, not DubaiPropertyDevelopment.com. Its Search Console link also points to Zenith Developer. No dedicated main-site stream was identified in this inspected property. Other available properties were not validated as the main site's destination.
- The report listed `submit_lead_form`, with zero displayed event and key-event counts in both selected windows. This is neither a verified domain-only zero nor proof that no real enquiries occurred.
- Checked the published investment guide and contact page: a Google tag is present; no explicit lead-success event handler was visible in the sampled inline scripts. External/bundled event logic was not ruled out. No analytics destination or shared property settings were changed, and no test or fabricated lead was sent.
- A large displayed direct-traffic spike is not organic growth evidence. Private traffic counts, property IDs, tag IDs, account details and contact information are deliberately omitted.

## Production optimization
URL: https://dubaipropertydevelopment.com/top-property-development/

Edited the existing Elementor `DPD Contact` form only. Made the optional requirements field explicit, provided a buyer/partnership-specific prompt, and increased the textarea from two to three rows. Kept existing required fields, interest options, form identity, honeypot and delivery settings unchanged. No additional mandatory field, plugin, tracking script, or submit action was introduced.

## Verification
- Elementor desktop and mobile portrait previews showed the new label, placeholder and existing submit button.
- Published and loaded the public URL in a fresh browser tab. DOM verified exact new label and placeholder; textarea attributes `required=false` and `rows=3`; existing form name and submit button; required name/email/telephone; optional select with six interest options and optional honeypot.
- No successful submission or delivery was tested. No conversion-rate, traffic or enquiry uplift is claimed. The edit is intended to clarify expectations and encourage more useful enquiry details; performance must be measured.

## Next measurement gate
1. Confirm the live tag's destination in Site Kit/Google tag settings and identify a correctly scoped existing GA4 property/stream. If none, obtain approval for dedicated measurement routing while preserving other domains' collection.
2. Verify hostname or stream scope using actual report values, not merely a filter label; use complete comparable date windows, Organic Search channel, landing page and accepted lead counts.
3. Audit pre-existing success listeners and configure one deduplicated success-only event (e.g. existing `submit_lead_form` or GA4 recommended `generate_lead`), excluding form field values and personally identifiable data. Avoid counting button clicks or failed validation as leads.
4. With fresh explicit approval for a labelled test, verify success confirmation, delivery and corresponding GA4 event in DebugView/realtime and the processed report. Exclude test/internal traffic from genuine outcomes.
5. Track domain-specific organic sessions, genuine deduplicated accepted enquiries and rate (organic sessions with qualifying key event / organic sessions) over matched complete 28-day windows; reconcile with actual lead records.

[Implementation and rollback](../../implementation/phase-122-contact-form-2026-12-22.json).
