# Phase 74 — Successful homepage enquiry measurement

21 December 2026 (Dubai)

## Implementation
- Confirmed live homepage Elementor form name and existing Google tag.
- Reviewed active snippet inventories and inspected the unnamed HTML snippet for overlapping tracking.
- Activated a reversible homepage-scoped WordPress PHP snippet. It listens for Elementor's successful-submission signal, not clicks or form starts. Only static non-PII event parameters are passed to the existing tag.
- Configured the recommended GA4 `generate_lead` event as a key event in the existing property, once per event, with no invented monetary value. No new Google tag or property.
- A labelled QA submission using the dedicated test URL parameter is routed to a separate non-key debug event; it must not be treated as a genuine enquiry.

## Verification
- WordPress confirmed snippet activation.
- Normal homepage DOM contained the target form, the existing Google tag and exactly one copy of the new handler.
- GA4 key-event list displayed the registered event. Receipt of an actual successful submission has not been verified.
- End-to-end testing, anonymous cache delivery, consent behavior, CRM/email delivery and other form types remain pending. No test submission was made.

## Rollback
Deactivate the Phase 74 snippet in Code Snippets and, if appropriate, unmark the corresponding GA4 key event. Do not remove the existing tag. Record the rollback and verify live delivery.

## References
- [Google Analytics recommended events](https://developers.google.com/analytics/devguides/collection/ga4/reference/events)
- [Elementor successful submission tracking implementation reference](https://webgate.digital/academy/triggering-elementor-form-successful-submissions-in-google-tag-manager/)
- [Deployed source](../../implementation/phase-74-homepage-enquiry-tracking-2026-12-21.php)

No newly observed private analytics figures, lead contact data or traffic gains are published. Configuration is not proof of traffic recovery.
