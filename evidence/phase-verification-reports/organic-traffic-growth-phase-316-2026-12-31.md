# Phase 316 — Directory enquiry pathway audit

**Date:** 31 December 2026 · **Status:** Diagnostic; no production changes

[Complete list of developers in Dubai](https://dubaipropertydevelopment.com/complete-list-of-developers-in-dubai/)

## Public-page tests
| Check | Result |
|---|---|
| A–Z company-name entries counted | 2,023 |
| Alphabet groups | 26 |
| Emaar keyword matches | 7 |
| Pagination | First page 1–12; next 13–24; reset passed |
| All seven sample enquiry links | Generic project destination |
| Destination company-specific query | Exact legal company name correctly prefilled |

The existing title, description, H1 and self-referencing canonical were preserved. The directory accurately describes entries as starting points, not verified active licenses.

## Proposed targeted conversion improvement
For directory fallback project enquiry links, pass the selected legal company name in a URL-encoded `developer` parameter and locate the enquiry message field. Keep links to official developer websites unchanged. Example: [Emaar company-specific destination](https://dubaipropertydevelopment.com/top-property-development/?developer=Emaar%20Properties%20(P.J.S.C)#form-field-message) (tested without submission). The destination message included the exact company name. The current directory still uses the generic fallback; this proposal is not deployed.

![Enquiry pathway audit](../portfolio/phase-316-directory-enquiry-audit.svg)

[Structured public evidence](../implementation/phase-316-directory-enquiry-audit.json)

## Limitations
- Directory script is a large HTML widget; a reliable narrow edit was not established. Existing code was left unchanged.
- No enquiry was submitted, no conversion uplift demonstrated.
- Private Search Console figures and diagnostics excluded.
