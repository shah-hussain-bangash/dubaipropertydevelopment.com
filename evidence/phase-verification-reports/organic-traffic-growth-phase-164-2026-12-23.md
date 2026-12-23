# Phase 164 — Primary GA4 destination and successful enquiry QA

**Date:** 23 December 2026 (Dubai)  
**Website:** https://dubaipropertydevelopment.com/  
**Status:** Production routing corrected; end-to-end analytics receipt pending.

## Baseline and diagnosis

- Compared the separate same-site Analytics properties. The established property already has the exact Search Console association, an active web stream, published search reports and acquisition history; the secondary property previously showed Realtime visitor receipt but is not the linked reporting property.
- The established property's 28-day traffic acquisition report showed recorded Direct, Organic Search and AI Assistant sessions, but no recorded key events. The existing lead key event was already registered; no recent stream receipt was detected.
- The linked Google organic search landing-page report showed a large discrepancy between homepage Google search clicks and associated Analytics users. These have different measurement definitions and reporting latency; neither the discrepancy nor the unusual December activity is evidence of qualified traffic growth. Further hostname, source/medium and traffic-quality reconciliation is needed.
- Inspected the active WordPress success-only homepage listener in Code Snippets and in served HTML. Its explicit destination was the secondary property, not the established reporting stream. The Google tag documentation confirms that event-level destination routing overrides the default route.

## Verified production change

With explicit site-owner authorization, changed only the destination of the existing homepage Elementor successful-enquiry listener to the measurement destination of the established, Search Console-linked web stream.

- Existing successful-submission trigger, scoped form selector, event names, diagnostic branch and non-personal parameters preserved.
- WordPress confirmed the save; editor reload confirmed the active snippet and revised destination; the freshly loaded homepage contained the same revised listener.
- Existing Search Console association, both properties, historical records, measurement configuration and consent preferences preserved. No property was deleted, disconnected or merged. Secondary visitor routing was not disabled; duplicate event counts within a property have not been established.

## Controlled test

- One explicitly authorized synthetic enquiry was labelled as a test, used non-customer data and returned the form's successful-submission message.
- The query-scoped diagnostic path uses a separate non-key event and debug mode; normal successful submissions retain the production lead event. No synthetic commercial conversion was claimed.
- Primary DebugView and Realtime did not show the diagnostic event within the observed verification window. Primary Realtime did show ordinary visitor events. CRM/email receipt, analytics collection for the success listener, and actual organic lead attribution remain unverified.
- The browser was signed in to WordPress; normal administrator exclusions and consent preferences were preserved. No new test was submitted after the successful response.

## Reporting and next gates

1. Use the owner-approved established property as the primary reporting source; never add its totals to the secondary property.
2. Recheck processed event receipt and controlled diagnostic receipt using a consent-respecting ordinary visitor test only with fresh authorization.
3. Verify successful lead receipt, source/medium, landing page and CRM-qualified outcomes before reporting organic conversion gains.
4. Investigate the December homepage traffic anomaly, source/medium and host validity independently; assess secondary collection dependencies before any further consolidation.
5. Preserve the linked Search Console reports and history. Restored the existing Reports snapshot view from its template selection screen; no report data or access was modified.

## References

- Google tag event routing: https://developers.google.com/tag-platform/gtagjs/routing
- Search Console and Analytics linkage: https://support.google.com/analytics/answer/10737381

No private analytics figures, property or stream identifiers, account information, test contact fields, credentials, visitor payloads or screenshots are included. This is production configuration and QA evidence, not evidence of traffic or conversion growth.
