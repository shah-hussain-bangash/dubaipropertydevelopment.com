# Qualified referral measurement protocol
**Phase 285 — decision record (proposed workflow, not activated).**

| Gate | Evidence required | Action on failure |
|---|---|---|
| Property identity | GA4 property and stream match exact Search Console association and website | Pause attribution; ask owner to open established property |
| Hostname | Confirm stream URL, hostname reporting, and source scope | Isolate cross-site activity; do not report mixed totals |
| Traffic quality | GA4 traffic acquisition channel and session source/medium, complete dates, engagement and test exclusions | Investigate discrepancy; keep sources separate |
| Referral citation | Live contextual source and correct public destination, documented in Phase 284 | Correct a broken destination only when verified |
| Attribution | Actual referral session with expected source and landing page; note absent referrer/consent limitations | Do not imply referral traffic based on link counts |
| Lead conversion | Successful submission event; independently validated receipt and CRM qualified disposition | Do not count contact-page views or synthetic enquiries as leads |
| Outcome | Matched complete seven-day and 28-day windows, real clicks, engagement and qualified lead comparison | Keep uplift pending |

Use only existing reporting properties and preserve their histories. Do not merge, unlink or create tags without owner authorization and root cause evidence. Primary property access is the immediate dependency. Non-commercial QA only where explicitly approved, clearly labelled and excluded from commercial reporting. No artificially generated visits or promotional paid link schemes.
