# Phase 305 — Homepage third-party resource and performance diagnosis

**Date:** 30 December 2026, Dubai UTC+4  
**URL:** https://dubaipropertydevelopment.com/

## Existing safeguards verified
Homepage loaded in signed-in browser. Hero AVIF has eager loading, high fetch priority and async decoding. Visible lower-page project/article images use lazy loading. Google font preconnects exist, font CSS uses display=swap. Most visible text uses DM Sans; Montserrat and other fonts are still represented. Ahrefs analytics script async. Three forms and 76 Elementor anchors present. Popup Maker administration lists 50 popups (45 published, 5 drafts), including investor and agency forms. Its asset controls could change typography or break popups; no settings altered.

## Fresh Google live test
Homepage already indexed. 4:45 PM Dubai: Google smartphone fetch successful; crawl and indexing allowed; HTTP 200. Two of 46 resources did not load: DM Sans hosted font and a NitroPack endpoint (both marked other error). All 50 displayed JavaScript console messages classified Info, not errors; many were NitroPack preload messages. Do not interpret message count as error count.

| Diagnostic | Contractor URL (Phase 304) | Homepage (Phase 305) |
|---|---:|---:|
| Tested resources | 151 | 46 |
| Failed resources | 5 | 2 |
| Console messages | 4 | 50 |

This is a cross-page comparison, not a before/after improvement or timing benchmark. Both pages passed Google HTTP fetch, but contractor direct browser timeouts remain unresolved. Repeated NitroPack endpoint and font failure categories warrant investigation. Exact root cause and real visitor impact unknown.

## Next actions
Test logged-out performance and user pathways with controlled evidence. Verify font requests and NitroPack logs; use staging before removing popup, analytics or other linked JS/CSS dependencies. Do not disable any conversion tracking or plugin solely because Googlebot reports a third-party resource issue. No production changes, new leads, backlinks, or traffic improvement measured.

[Structured evidence](../implementation/phase-305-homepage-resource-diagnostics.json) · [Graphic](../portfolio/phase-305-homepage-resource-diagnostics.svg)
