# Phase 37 — Agency search intent and rendering remediation draft
Date: 19 December 2026 (Dubai)
Status: public crawl comparison and implementation draft; not deployed.

## Evidence and limitations
- [Primary shortlist URL](https://dubaipropertydevelopment.com/top-10-real-estate-agencies-in-dubai/): a historical public crawl snapshot (reported as nine months old) consists largely of shared template sections and form text, without a clear article body in the extracted text. This is not proof of current live output or Googlebot rendering.
- [Broader agency guide](https://dubaipropertydevelopment.com/top-real-estate-agencies-in-dubai/): public crawl snapshots expose agency profiles and an introductory heading incorrectly mixing agency and developer language. Some statistics are described as 2025-era and need dated source verification. Repetitive text and directory completeness claims should be reviewed.
- Prior phase established the shortlist as a high-priority existing search-intent target; no new private analytics data published.
- Signed-in browser did not expose tabs after two connection attempts; no production editor, fresh GA4 or GSC inspection, or live rendering check available.

## Page intent and treatment
| Existing URL | Distinct purpose | Treatment |
|---|---|---|
| /top-10-real-estate-agencies-in-dubai/ | Buyer-facing agency selection and due diligence | Preserve URL, existing optimized metadata pending verification; ensure specific selection criteria and visible main article body. |
| /top-real-estate-agencies-in-dubai/ | Broader discovery directory | Correct category terminology and stale statistics, verify agency names and profile destinations, link to shortlist for comparison. |

Do not redirect, canonicalize across pages, noindex, or delete either page until fresh rendered content, index status, Google-selected canonicals, page-level and query-level performance and backlink signals are compared. If genuinely redundant and no independent demand remains, evaluate a permanent redirect separately with owner approval.

## Draft primary-page addition (unpublished)
**H2: How to choose a real estate agency in Dubai**

Start with the service you need: buying a completed home, purchasing off-plan, selling a property, leasing, or managing an investment. Shortlist agencies with relevant experience in your intended location and verify the office and individual broker through Dubai Land Department's official directory before sharing documents, signing an agreement or paying any fee. A familiar brand alone is not evidence that a particular agent or offer is suitable.

| What to compare | What to ask |
|---|---|
| Brokerage and broker registration | Can I verify the office and individual broker in the official directories? |
| Area experience | Can you explain recent comparable transactions and relevant local considerations? |
| Property type | Do you handle ready properties, off-plan purchases, leasing or commercial assets? |
| Fee transparency | Who pays the fee, how much is due, and at which milestone? |
| Documentation | Which party prepares the agreement, and how can the project and permit be checked? |
| Post-transaction support | Who handles handover, leasing, or property management if requested? |

The shortlist is an editorial selection, not an official DLD ranking. Use documented methodology and verifiable facts; disclose affiliated firms and any commercial relationships. Review listed companies at publication, and avoid numerical scores or claims of market leadership without supporting evidence.

**H2: Where can I check an agency or broker?**
The Dubai Land Department maintains an official licensed brokerage company directory and a separate licensed broker search. Check the office and individual independently. For wider discovery, explore the existing broader agency guide, which should serve as a directory rather than another competing shortlist.

## Draft broader-page opening (unpublished)
**H1: Dubai Real Estate Agency Directory — Explore Brokerage Firms**
**H2: Browse brokerage firms by name and service**

Use this directory to explore real estate brokerage firms in Dubai and follow their official websites to confirm their current services. The listed firms are a starting point for research, not a comprehensive government register or a performance ranking. Buyers and sellers should verify each office and broker before engaging them. For a comparison checklist and shortlist, visit the primary Top 10 guide. For the companies that build property, use the existing developer directory instead.

## Implementation gates
1. Recover actual custom rendering source in WordPress. Back up the exact template and inspect its usage scope; do not edit a global template blindly.
2. Inspect both current URL status, robots, self-canonical, H1, main article body, title and description. Compare anonymous/mobile and signed-in results; identify the shared template content and ensure unrelated modules do not dominate crawlable text.
3. Publish only scoped, verified differences; check profile destinations and any affiliation disclosures. Keep functional forms, navigation, and the existing URL.
4. Confirm public HTML and smartphone live test; request crawl once after validated changes. Record actual time and test result; Google indexing and search performance remain separate outcomes.
5. Recompare matched date windows after reprocessing; track query CTR, landing page clicks, organic sessions with attribution checks, and validated enquiry key events.
6. Restore active browser connection to continue the Phase 36 GA4 audit; success-only test still requires authorization.

## Sources
- [Dubai Land Department: licensed brokers](https://dubailand.gov.ae/en/eservices/licensed-real-estate-brokers/licensed-real-estate-brokers-list/?cardnum=31422&lang=en)
- [Dubai Land Department: brokerage companies](https://dubailand.gov.ae/en/eservices/licensed-real-estate-brokers-offices/licensed-real-estate-brokers-offices-list/?lang=en&officenum=59669)
- [Google Search: canonicalization](https://developers.google.com/search/docs/crawling-indexing/canonicalization)
- [Google Search: title links](https://developers.google.com/search/docs/appearance/title-link)

No production changes, new private metrics, indexing, ranking, or traffic increase claimed.
