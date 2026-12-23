# Phase 161 — Exact-domain GA4 attribution, enquiry tracking and commercial search recovery
**Verification date:** 23 December 2026 (Dubai)  
**Site:** https://dubaipropertydevelopment.com/

## Analytics diagnosis
- Distinguished the similarly named vendors subdomain property from the exact production-domain GA4 property. Selected the latter and confirmed its single matching web stream reported no data received in its recent collection window. Its 28-day reports snapshot contained no source/medium or session data; organic attribution therefore remains unverifiable.
- Confirmed the existing homepage Elementor enquiry form and the success-only `generate_lead` listener. The `generate_lead` key event is already registered in the correct property, with no stream data detected. The dedicated stream measurement ID was not present in the original homepage's rendered tag configuration; Site Kit referenced a different destination and its setup screen presented disabled Google sign-in. No settings were changed in the vendor or shared property.

## Scoped production implementation
Activated a separate reversible WordPress PHP snippet, DPD Phase 161 — dedicated GA4 destination routing. Uses the existing Google tag script handle, appends one guarded destination configuration for the exact domain, preserves prior routing and avoids a second manually installed base tag. Skips ordinary logged-in visitors and permits the existing explicitly requested QA mode only for authorized administrators, with automatic test pageview disabled and debug flag enabled. Does not override consent, change the existing success listener or send form fields to Analytics. No identifiers or executable configuration are published here.

Verified save/active status. On the administrator QA URL, confirmed the destination configuration appeared once after the existing tag and the debug and no-pageview options were present. Google's destination-specific loader appeared independently of the original base tag. The original matching form and success listener remained present. A Google live fetch of an indexed commercial guide independently confirmed the correct dedicated destination configuration in public anonymous HTML with ordinary options, without QA debug settings. This verifies configuration deployment, not collection or receipt.

## Controlled QA
With explicit user approval, submitted exactly one labelled non-customer synthetic enquiry via the existing non-conversion test route. The live Elementor form displayed its successful-submission response. The correct GA4 DebugView remained waiting for debug events across repeated checks; the exact-domain report was still empty. No confirmed event receipt, CRM/email receipt, historic attribution recovery, organic conversion or additional enquiry claimed. The existing test route separates diagnostic events from production `generate_lead`. Do not count the QA action as a commercial conversion.

## Commercial opportunity
Target: https://dubaipropertydevelopment.com/best-investment-offers-in-dubai-with-high-roi/

The page is indexed and showed zero-click visibility in the recent Google Generative AI features report. Google's original fetched title and canonical were appropriate, but the meta description ended with an incomplete phrase. Prepared a complete risk-aware description: “Looking for high-ROI investment offers in Dubai? Compare payment plans, total costs, potential rental returns and risks before deciding.” Retained existing title, URL and canonical. First standard editor save did not persist; native text entry retry survived a full editor reload. Google's subsequent live fetch still showed prior metadata despite passing eligibility and breadcrumb checks. Public deployment is not claimed; direct navigation timed out and no sitewide cache purge or indexing request was made for this unverified change. Elementor preview did not load reliably, so no AEO body update claimed. Treat the next answer-first comparison section as a future task requiring distinct useful content, not duplicate keyword targeting.

## Next verification
- Recheck authorized analytics configuration, consent state, realtime and DebugView; establish actual test-event receipt before verifying production conversion attribution. Investigate form-success handler dispatch and collection/destination routing without repeating the approved test. Verify ordinary anonymous pageviews in the exact-domain stream and channel/source-medium reports, then verify legitimate success-only key events.
- Recheck public metadata against the saved description, perform only safe page-specific cache invalidation if appropriate, and request recrawl after the intended output is confirmed.
- Use the established SEO/GEO/AEO measurement approach; monitor commercial query and AI-feature click capture, qualified organic enquiries and event delivery separately. Do not infer traffic uplift from successful form submission or deployed code.

**Rollback:** deactivate only the new Phase 161 routing snippet; the original tag and existing success-only listener remain intact. Restore prior description only if necessary; the public output was unchanged at verification.
**Sanitization:** no private analytics counts, account/stream/measurement identifiers, visitor details, QA contact information, screenshots or credentials are published.
