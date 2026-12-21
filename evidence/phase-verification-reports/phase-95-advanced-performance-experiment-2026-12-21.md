# Phase 95 — Advanced homepage performance experiment and mobile lighting stabilization
Date: 21 December 2026 (Dubai, GMT+4). Production URL https://dubaipropertydevelopment.com/.

## Image compression attempt
The homepage source remains https://dubaipropertydevelopment.com/wp-content/uploads/2026/12/dubai-waterfront-cinematic.avif (1774 × 887, 753 KB in WP Media). The Media record id 46497 references an original PNG. The asset export capability failed because the connected browser lacks local filesystem export. Native edit UI exposed crop/scale, not a safe independent compression workflow; it was canceled without edits.

With explicit user approval, installed and activated official Elementor Image Optimization 1.7.9 from the WordPress plugin repository; the dashboard required an account connection. Following explicit approval to proceed to the free connection screen, it displayed "Error while connecting"; the plan remained Not connected. No subscription, credit purchase, image optimization, automatic or bulk optimization was carried out. Deactivated via Skip & Deactivate and verified inactive status; plugin remains installed but inactive. Original remains unchanged; no byte savings claimed. Need offline source upload or a functioning locally managed compression workflow.

## CSS/JS experiment
Initial live DOM verified all three Houzez JS handles `houzez-studio`, `houzez-all-in-one`, `houzez-custom` actually emitted defer. This supersedes the previous initial observation that only one was deferred. No new forced deferral of dependency-sensitive code.

DOM inspection found no .slick-slider, .slick-track, .bootstrap-select, .selectpicker, .datepicker or .ui-datepicker components in the normal rendered homepage. Experiment added a homepage-scoped style_loader_tag filter for Slick, Slick Theme, Bootstrap Select, Bootstrap Datepicker, switching media from print to all on load with standard noscript fallback. Code read back matched, all four tags and fallbacks were verified, then loaded to media all. Title/description/robots, original image, seven overlays, three forms, and three script defer tags retained. Menu and illustrative calculator toggled successfully without submitting forms; no captured browser errors.

The experiment did not establish repeatable benefit: 61 and 63 mobile performance scores, LCP 10.8 and 10.7 s, blocking opportunities 1,440 and 1,790 ms. Restored the prior exact snippet via editor and verified four normal stylesheets without onload handlers, original preload, meta description and all three defer tags. **Experiment code below is NOT deployed.**
```php
/** Load optional widget styles without blocking the homepage's first paint. */
add_filter('style_loader_tag', function ($html, $handle, $href, $media) {
    if (!is_front_page() || is_preview() || is_admin()) { return $html; }
    if (!in_array($handle, array('slick','slick-theme','bootstrap-select','bootstrap-datepicker'), true)) { return $html; }
    if ($media !== 'all' && $media !== '') { return $html; }
    if (!class_exists('WP_HTML_Tag_Processor')) { return $html; }
    $tag = new WP_HTML_Tag_Processor($html);
    if (!$tag->next_tag('link') || $tag->get_attribute('onload') !== null) { return $html; }
    $tag->set_attribute('media', 'print');
    $tag->set_attribute('onload', "this.onload=null;this.media='all'");
    return $tag->get_updated_html() . '<noscript>' . $html . '</noscript>';
}, 10, 4);

```

## New verified layout-shift repair
A fresh post-rollback PSI run reported CLS 0.240, entirely attributed to `section.signature-cover > div.skyline-light` (not the original image). Live CSS inspection found the oversize decorative gradient (position:absolute; inset:-30%) animating via skyline-light-drift. Added only a homepage head style under max-width 800px, disabling animation, transform and transition on that decorative layer. Existing gradient styling, seven building overlays, desktop animation and hero asset are retained. Published snippet 17; readback matched exact prepared code and head style was present; description and preload retained. A manual viewport override did not actually change the connected page viewport, so no phone-width DOM screenshot/computed-state verification is claimed; independent Lighthouse mobile test completed. Rollback: remove only final head callback.

[Final production snippet and rollback](../../implementation/phase-95-static-mobile-lighting-2026-12-21.php)

## Independent mobile Lighthouse snapshots
All mobile Moto G Power / Slow 4G, Lighthouse 13.8.0. No CrUX field data.
| Metric | Prior corrected | CSS run 1 | CSS run 2 | Rollback | Final light fix |
|---|---:|---:|---:|---:|---:|
| Performance | 63 | 61 | 63 | 46 | 63 |
| LCP (s) | 10.7 | 10.8 | 10.7 | 10.6 | 10.6 |
| CLS | .023 | .023 | 0 | .240 | 0 |
| TBT (ms) | 50 | 190 | 20 | 270 | 50 |
| FCP (s) | 2.6 | 2.6 | 2.9 | 2.6 | 2.7 |
| Speed Index (s) | 9.0 | 8.2 | 7.8 | 7.9 | 8.0 |
| SEO | 100 | 100 | 100 | 100 | 100 |
| Accessibility | 97 | 97 | 97 | 97 | 97 |
| Best Practices | 100 | 100 | 100 | 100 | 100 |

- [Prior corrected](https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/2m6lhnagt4nbcgyzt78vsk?form_factor=mobile)
- [CSS run 1, 15:38](https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/j7gwomiqi5lozo6p9i47o4?form_factor=mobile)
- [CSS run 2, 15:39](https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/ybzlxqau0q1iz63imhnbsl?form_factor=mobile)
- [Rollback, 15:41](https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/q0wamdpdgh8708plb5kws2?form_factor=mobile)
- [Final static mobile lighting, 15:42](https://pagespeed.web.dev/analysis/https-dubaipropertydevelopment-com/1zibbak03lvb0d5wkp6x2m?form_factor=mobile)

Final measured CLS 0 and 63 performance, original initial 35 performance and 0.778 CLS. These are individual lab runs, not sustained field improvement. Final estimated blocking opportunity 1,640ms, image opportunity 521 KiB, cache opportunity 823 KiB, unused JS 711 KiB and unused CSS 200 KiB; no realized savings claimed. LCP remains poor. No traffic, ranking, conversion or earned backlink claims.

## Next step
Download or provide the WordPress original PNG (public Media original URL https://dubaipropertydevelopment.com/wp-content/uploads/2026/12/dubai-waterfront-cinematic.png), produce locally compressed 2:1 AVIF/WebP retaining geometry and visual quality, compare bytes, upload as a separate verified attachment, and switch only matched image/preload references after confirmation. Retest and monitor real-user data. Dependency-level CSS/JS optimization remains pending.
