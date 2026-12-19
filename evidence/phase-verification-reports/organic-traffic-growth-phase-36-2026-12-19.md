# Phase 36 — Organic attribution and enquiry measurement audit
**Verified:** 19 December 2026 (Dubai) · **Status:** diagnostic completed; remediation pending.

## Observed evidence
- Compared Google Search Console Web clicks with GA4 Google / organic sessions using the same complete calendar-date window. Not equivalent measures, but the magnitude and homepage concentration warrant an attribution and data-quality investigation, not a traffic-uplift claim.
- Verified organic acquisition and the production hostname in the active Analytics property. Homepage concentration and engagement behavior require source, session and data-quality checks.
- Mapped a high-impression, zero-click, near-first-page agency query to the existing [agency selection guide](https://dubaipropertydevelopment.com/top-10-real-estate-agencies-in-dubai/). The similarly themed alternate landing page had very limited query visibility; protect the existing primary URL.
- Inspected the production Forminator admin. The Agency Consultancy Request form has recent recorded submissions and an inline success message. No corresponding GA4 key events were observed. Form records alone are not evidence of organic or qualified leads.
- Direct visitor navigation to the target agency article timed out. No live edit attempted or claimed.

## Proposed remediation and verification gates
1. Audit Google organic sessions by landing page/date/device/country and investigate spikes, referral/UTM handling, duplicated instrumentation and server-log corroboration. Check consent effects and time zones. Do not assume bots or misconfiguration without evidence.
2. Preserve the existing Google tag. Confirm real form submission-success callback and active form submission method; use a success-only `generate_lead` event with nonsensitive form category. Do not transmit names, contact details, addresses, comments or other submitted form values. Avoid duplicate triggers. Do not count clicks, starts or failed submissions as leads.
3. Validate with a consented, clearly labeled internal test and a negative test; reconcile exactly one stored successful submission to one debug event, then mark the verified event as a GA4 key event. Exclude the test from business results and separately validate CRM-qualified leads. Test or deployment not performed during this checkpoint.
4. Recover the agency guide's actual rendering source, revise buyer-focused criteria and source-backed verification guidance without competing URLs, then verify desktop/mobile and Google smartphone rendering. Measure query/landing CTR after reprocessing.
5. Pursue independent editorial backlinks with useful, evidence-based resources. Do not treat affiliated cross-links or paid ranking links as independent authority.

## Reporting rules
- Search Console clicks, GA4 sessions, recorded submissions and qualified enquiries are separate metrics.
- Compare equivalent date windows and segmented landing pages; account for seasonality and reporting delays.
- Existing public baseline remains unchanged. No newly observed private metrics, account identifiers, screenshots or lead details are disclosed.
- No production content, tag, form settings or analytics event configuration changed; no test enquiry sent, no new ranking/indexation result, traffic increase or lead uplift claimed.

## Reference documentation
- [Google Analytics recommended events](https://developers.google.com/analytics/devguides/collection/ga4/reference/events)
- [Google Search Console and Analytics comparison](https://support.google.com/webmasters/answer/17010575)

[Visual audit workflow](../organic-attribution-audit-phase-36-2026-12-19.svg)
