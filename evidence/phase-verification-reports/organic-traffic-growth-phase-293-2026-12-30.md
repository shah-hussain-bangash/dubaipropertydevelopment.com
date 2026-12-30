# Phase 293 — Homepage commercial search and conversion improvement
**Website:** DubaiPropertyDevelopment.com · **Date:** 30 December 2026 (Dubai) · **Status:** One scoped hero copy change published and verified.

## Fresh Google Search Console evidence
Exact Web query "property development dubai", 1–28 December 2026: 271 impressions, zero clicks, 0% CTR, average position 8.9. Page breakdown:

| Page | Impressions | Clicks | Position |
|---|---:|---:|---:|
| / | 250 | 0 | 2.8 |
| /real-estate-developers-in-dubai/ | 14 | 0 | 83.7 |
| /property-development-in-dubai/ | 4 | 0 | 65.8 |
| /buy-sale-and-invest/ | 3 | 0 | 94.3 |

Country: UAE 238 (position 6.7); India 27 (29.4); UK 3 (5.0); US 2 (4.0); Australia 1 (4.0). Device: desktop 187 (10.8), mobile 84 (4.6). All zero clicks. Country and device are separate breakdowns; do not infer joint segment values. Positions are averages, impressions are not visitors.

Phase 275 already revised homepage title and description for this query; Phase 283 revised the development studio paragraph for a related term. Avoid changing metadata again before complete post-change data accrue. The new phase improved the hero's first-view proposition rather than adding a competing URL.

## Published implementation
WordPress homepage post 25371, Elementor HTML widget 2918fc5d ("Skyline, headline and investment calculator"). One exact source match replaced; all remaining HTML/CSS unchanged by the replacement.

Before: `Explore exceptional homes, investment opportunities <br>and development partnerships.`

After: `Explore off-plan homes, property investments <br>and land development or joint venture options.`

Rollback: reverse this exact string once in the same widget after checking current source and preview; publish, reload and verify.

## Verification
- Elementor preview showed revised copy and both existing hero actions; mobile preview width 345px, paragraph x=21.6–323.4, y=282.3–363.3; heading bottom 260.3; actions top 391.3. Text and actions fit and did not geometrically overlap. Hero section reported scrollWidth > clientWidth; baseline was not measured; no claim of complete responsive QA.
- Publish completed and fresh public reload displayed exact revised copy. Original H1, title, description and self-canonical preserved. Existing two hero CTA hrefs, development-services links and #enquire anchor/form present. No enquiry submitted; form delivery not tested.
- Indexed Google URL; HTTPS verified. Fresh Google smartphone inspection 2:37:31 PM Dubai, URL available, fetch successful, crawl and indexing permitted, self-declared canonical preserved. Live report has no enhancements. Exact Google-tested HTML not inspected; no request indexing submitted.
- Existing illustrative calculator and published projected ROI figures remain unchanged and require separate substantiation review. No hosting/server configuration change. Homepage loaded this phase; previous intermittent access issues not established resolved.

No measured additional clicks, organic visitors, ranking gain, lead uplift or AI citation gain. Observe complete matched 28-day query/page cohorts and genuine enquiries.

![Homepage commercial search opportunity](../portfolio/phase-293-homepage-commercial-intent.svg)
