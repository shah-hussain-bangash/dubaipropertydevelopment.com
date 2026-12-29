# Phase 249 — Elementor commercial enquiry CTA recovery

**Site:** DubaiPropertyDevelopment.com  
**Date:** 29 December 2026, Dubai time  
**Source:** https://dubaipropertydevelopment.com/top-10-real-estate-agencies-in-dubai/  
**Destination:** https://dubaipropertydevelopment.com/top-property-development/#enquiry

## Problem and resolution
Phase 247 saved a conversion CTA in the standard WordPress editor, but the public and Google-tested page still showed the old contact link. Phase 248 located the legacy link in the Elementor HTML widget. Phase 249 authenticated to WordPress, opened the existing Elementor editor, and copied the full original widget source using the code editor's normal select/copy. The source contained exactly one old link fragment. Only that fragment was replaced; reversing the substitution reproduces the original source. Code editor copy-back matched the intended complete content exactly (9,269 → 9,601 characters), the preview rendered the button, and Publish changed back to disabled after saving.

## Evidence
| Verification | Observed result |
|---|---|
| Editor source | Exactly one scoped replacement, full source copy-back match |
| Frontend canonical URL (authenticated browser) | New CTA present once; old contact link absent; correct destination; previous title and self-canonical preserved |
| Navigation | Real CTA click reached /top-property-development/#enquiry |
| Destination | Exactly one enquiry anchor, actual form present, enabled Send enquiry button, anchor top approximately 192 px |
| Google stored inspection | “URL is on Google”; “Page is indexed” before fresh live test |
| Google fresh live inspection | 29 December 2026, 2:10 PM Dubai: “URL is available to Google”; “Page can be indexed”; one valid breadcrumb |
| Google tested HTML | Search for “Send a property enquiry” revealed exact CTA markup and /top-property-development/#enquiry link |
| Lead outcomes | No submission, tracking change or lead uplift verification |

![Genuine Google live tested HTML and crawl status, cropped to omit account details](../screenshots/gsc-phase-249-tested-cta-2026-12-29.jpg)

The frontend test had a logged-in admin toolbar, so it is not a separate anonymous browser test. The Google live test independently fetched the new public markup. No duplicate indexing request was sent; Phase 246 previously obtained acceptance and stored status is indexed. A live test confirms access and fetched contents, not that the new content has already been incorporated into the stored Google index.

## Scoped implementation
Old inline link: `contact Dubai Property Development` to `/top-property-development/`.

New markup:
```html
<div style="margin:24px 0 0;padding:20px;border:1px solid #e2e6e9;border-radius:12px;background:#f5f8fa"><p style="margin:0 0 12px"><strong>Planning a purchase or investment in Dubai?</strong> Share your preferred area, budget range and timeline with our team.</p><a href="/top-property-development/#enquiry" style="display:inline-block;padding:12px 18px;border-radius:6px;background:#245771;color:#fff;font-weight:600;text-decoration:none;line-height:1.4">Send a property enquiry</a></div>
```

Rollback is a scoped replacement of the new block with the former inline link and restoration of the paragraph ending inside the same Elementor widget. No unrelated widget, plugin, cache, form or analytics changes were made.

## Measurement
Implementation and Google fetch are verified. Actual ranking, CTR, organic traffic, lead submission receipt and conversion rate changes are not yet demonstrated. Recheck the target query and target landing page in comparable measurement windows, and retain honest distinction between optimization and results. The website's prior matched 28-day clicks remained 95 vs 189 and impressions 62,900 vs 42,825; those pre-date this work.

[Phase 248 diagnosis](organic-traffic-growth-phase-248-2026-12-29.md) · [Phase 247 initial implementation](organic-traffic-growth-phase-247-2026-12-29.md)
