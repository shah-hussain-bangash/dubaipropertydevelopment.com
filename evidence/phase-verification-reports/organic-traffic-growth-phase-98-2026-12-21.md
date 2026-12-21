# Phase 98 — Organic acquisition and lead-measurement QA

**21 December 2026 (Dubai).** Sanitized portfolio evidence; no private GA4/GSC counts, account/stream identifiers, screenshots, email addresses, form payloads or CRM records.

## Scope and objective
Review traffic acquisition, linked Search Console reporting, lead acquisition and the previously implemented homepage conversion handler. Separate genuine search activity, enquiry submission, analytics receipt and qualified sales outcomes. Avoid treating traffic volume or engagement as proof of business impact.

## Controlled production form test
With owner approval, performed exactly one clearly labelled synthetic test submission on the homepage using the existing test-mode route. No real customer's data was provided. The visible form returned **"Your submission was successful."** The test was not classified as an organic customer or genuine sales opportunity. No second form submission was made.

## Measurement design and verification boundaries
The existing published [Phase 74 success handler](../../implementation/phase-74-homepage-enquiry-tracking-2026-12-21.php) separates the ordinary `generate_lead` event from a dedicated `dpd_lead_test` debug event, does not pass form fields to Analytics and is scoped to the homepage Elementor form. The relevant form and handler were present in the delivered page. A successful form response verifies the front-end submission path only. Analytics receipt, duplicate prevention under repeated real submissions, delivery to the configured business mailbox, and qualified lead reconciliation have not been established; investigate before claiming an end-to-end conversion pass.

The owner should confirm the test notification in the configured business mailbox; do not reply to or process it as a lead. The test was deliberately excluded from genuine lead measurement. No production tag, form action, mailbox destination, privacy settings or key-event configuration changes made.

## Proposed next verification gates
1. Use [Google's DebugView guidance](https://support.google.com/analytics/answer/7201382?hl=en) and Tag Assistant on a dedicated test session; inspect consent, tag destination, dependency order, listener execution and actual event delivery. A non-conversion diagnostic must not be marked as a key event.
2. Confirm business mailbox receipt and, with explicit approval and documented retention/access policy, consider a durable submission/CRM record for reconciliation. Avoid storing personal data unnecessarily.
3. Keep the existing tag and approved production event; use Google's [recommended lead events](https://support.google.com/analytics/answer/9267735) only when the corresponding actual lifecycle stages occur. Never treat link clicks, form starts, or synthetic tests as genuine conversions.
4. Investigate anomalies using matched complete date windows, source/medium, hostname, landing page and Search Console web-search clicks. Document known test traffic separately; do not present automated traffic as organic growth.
5. Reconcile successful genuine submissions with consent-aware event receipt and CRM qualification; report acquisition and conversion separately. Require later verified reporting before any measured traffic, lead, or revenue uplift claim.

Private account report details are intentionally withheld from this public case study.
