# Phase 123 — GA4 domain attribution and lead-event configuration

**Date:** 22 December 2026 (Dubai)  
**Status:** Correct main-domain property and stream identified; lead key event configured and verified. Data collection and successful lead receipt still unresolved.

## Domain attribution investigation
- The WordPress Site Kit dashboard displayed that another administrator had already configured the site and that this administrator must sign in with a Google account with access to the connected services. No reset, disconnect, or OAuth authorization was performed.
- In GA4's universal picker, examined both properties under the vendor-related account. Their streams point to a partner domain and the vendors subdomain, not the main domain; neither was changed.
- Searched the universal picker for the exact main domain and located a separate property under the group account. Verified its sole web stream URL is https://dubaipropertydevelopment.com. Its stream status reported no data received in the past 48 hours / collection not active. This supersedes the Phase 122 assumption that the dedicated property had not yet been located.
- Compared live homepage and contact-page script markup. Site Kit loads an existing Google tag. The homepage also showed an analytics disable flag referring to a different measurement ID than the dedicated stream ID; this was observed in a signed-in browser and may reflect logged-in-user exclusion rather than general collection failure. The Google tag's actual destinations have not yet been established. Do not treat the presence of a tag or ID in markup as proof of collection or destination mismatch in all sessions.
- The earlier shared Zenith report is not a reliable source of DPD-only sessions or leads. No traffic count, historic backfill, or organic growth claimed.

## Enquiry tracking audit
- Found and inspected the active Code Snippets entry "DPD Phase 74 — Homepage successful enquiry tracking". It enqueues jQuery and listens for Elementor `submit_success` on the exact homepage form name, checks for gtag, emits `generate_lead` for normal submissions and a separate `dpd_lead_test` event with debug mode when the test query flag is set. No submitted field values are attached by that snippet.
- Confirmed the homepage DOM includes the exact form name and deployed listener. Contact page has a different named Elementor form and no explicit success handler in the sampled inline scripts; external/bundled listeners not ruled out. Phase 122 form changes preserved.
- The existing listener uses `generate_lead`, not the previously inspected `submit_lead_form`. Neither is verified as delivered to the correct property. No test enquiry or fabricated event was submitted.

## Verified configuration improvement
- In the exact-domain GA4 property, the initial Key events table contained only default purchase. Created a code-based event named `generate_lead`, enabled "Mark as key event", selected no default key event value, and retained once-per-event counting.
- Reopened the event list after save. `generate_lead` appeared with pressed key-event toggle and "No stream data detected". This verifies configuration, not event collection.
- Did not create a page-view/form-click conversion, assign arbitrary revenue, modify other GA4 properties, install a second tag, or alter the website's existing tracking snippets or data routing.

## Next controlled implementation
1. Existing WordPress administrator authorizes Site Kit using a Google account with access to this website's current connected services. Inspect the connected property, web stream, Google tag destinations and authenticated-user exclusion. Do not reset the plugin.
2. If existing routing doesn't include the exact-domain stream, agree a scoped change to connect this existing dedicated property, preserving other domains and avoiding double page views. Verify the destination on a signed-out/non-internal session with consent, Tag Assistant and GA4 Realtime.
3. Review any existing external listeners before adding a contact-form success-only hook matching the existing `generate_lead` convention. Preserve the current homepage code and separate test event. Omit all personal enquiry fields.
4. With fresh approval for one clearly labelled test enquiry, verify successful form delivery and separate test event reception, never treating it as a genuine lead. Then monitor real accepted enquiries.
5. After collection is active, compare complete matched periods for organic sessions, organic sessions with a genuine key event, and accepted lead counts. No retrospectively recovered history is promised.

## Privacy and rollback
Public evidence omits account, property, stream and tag identifiers and private traffic values. The only production configuration change was key-event registration on the main-domain property. To reverse it, open Admin > Events > Key events, find `generate_lead`, and unmark it as a key event; do not delete the property or change the tag. This changes future key-event classification, not previous event data.

[Configuration record](../../implementation/phase-123-ga4-key-event-2026-12-22.json).
