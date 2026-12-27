# Xcodefix homepage

New homepage, ready for review. It is not live on xcodefix.com.

## Open it

- Quick look: double-click `preview.html`. It is a saved copy for review only. Do not upload it.
- Real version: download the repository, then in this folder run `php -S localhost:8000`, then open `http://localhost:8000`. XAMPP or WAMP should also work. Written for PHP 7.4 or newer, tested on PHP 8.3 only.

## Folder structure

Same layout as kalaisirpam.com: `assets/css`, `assets/js`, `assets/font`, `assets/images`.

```
index.php               homepage: content lists at the top, sections below
includes/config.php     site address, helpers for links, assets and icons
includes/head.php       title, description, canonical, Open Graph, stylesheets
includes/header.php     menu
includes/footer.php     footer, country pages, scripts
assets/css/style.css        shared by all pages: colours, fonts, buttons, header, form, footer
assets/css/main.css         homepage sections
assets/css/responsive.css   wider screens (mobile first)
assets/js/main.js           menu, counters, fan, video player, form checks, flight path
assets/images/              logo, home, services, clients, testimonials, icons
```

All files here are new. No existing Xcodefix file was changed.

New page: copy the top of `index.php`, set `$page`, and include `head.php`, `header.php` and `footer.php`. Give each page type its own stylesheet in `$page['css']`. Set `'grid' => true` when a page needs Bootstrap columns.

## Libraries compared with kalaisirpam.com

| Library | Kalaisirpam | This homepage | Reason |
|---|---|---|---|
| Bootstrap | 5.3.3, full | 5.3.3, reboot only. Grid file ready for other pages | Full file is 227 KB and mostly unused here |
| AOS | yes, version not checked | 2.3.4 | Scroll animations |
| Swiper | 11.1.14 | not used | The video row swipes with CSS |
| jQuery | 3.7.1 | not used | Kalaisirpam's own main.js does not use it either |
| jQuery Validate | 1.14.0 | not used | Same rules and messages as your live form, in main.js |
| smooth-scroll, lazysizes | yes | not used | Browsers do both now |

## Enquiry form (for the developer)

- Posts to `xcode-liam-func-new-1`, as on the live contact form. Sending is not connected or tested. On a local copy the button does not reach a mail script.
- Field names kept: `wenmers` name, `phne` phone, `eail` email, `svweb` website, `svicers` service, `msagers` message, `timbus-emoh` button.
- Spam checks kept: `firstname` (hidden, must stay empty) and `form_time`.

## Links

- No temporary `#` links. Every page link uses an address found on the live site.
- No AEO or GEO service page was found, so those two links go to your blog articles `aeo-vs-featured-snippets` and `geo-vs-seo-differences`.
- 11 page links were opened and work. The others were copied from the live site but not opened one by one.

## Headings

H1: Wherever people search, be found

H2, in order: What we have built / SEO, AEO and GEO work as one / Ten keys to better search / Our clients rise to number one / A few of our happy clients / Industries we know / Why businesses choose Xcodefix / What our clients say (screen readers only) / Pick up a good read / Ask us anything about search / What do you want to be found for?

H3: each pillar, service, place, reason, article and question.

"found" in the H1 is hidden text, because the banner picture shows the word.

## SEO checklist

- [x] One H1, no skipped heading levels
- [x] All text and links are in the HTML, without JavaScript
- [x] Title, description, canonical, Open Graph
- [x] No noindex or nofollow in `index.php`
- [x] Descriptive image names, alt text, sizes, lazy loading. Banner image loads first
- [x] FAQ answers fully visible
- [ ] Structured data: later, as the brief asks. The place is marked in `head.php`
- [ ] Tracking: none added

## Test results (27 Dec 2026, Chrome only)

| Test | Result |
|---|---|
| 20 widths, 320 to 3840 px | No sideways scrolling, no cut-off text |
| Lighthouse mobile, 3 runs | Performance 96 to 98. Accessibility, best practices, SEO 100 |
| Lighthouse desktop, 3 runs | Performance 99. Accessibility, best practices, SEO 100 |
| Mobile LCP / CLS / blocking time | 2.5 to 2.6 s / 0 / 20 to 70 ms |
| Desktop LCP / CLS / blocking time | 0.6 s / 0 / 70 to 80 ms |
| axe accessibility check, 3 widths | 0 violations |
| HTML validation | Passed |
| Menu, submenu, Escape key, video window, form checks | Working |

Lighthouse ran on a local test server with compression. Live results depend on your hosting. Mobile LCP is right at Google's 2.5 s limit in this slow-phone simulation. These are lab figures, not Core Web Vitals from real visitors.

Not tested: Firefox, Safari, Edge, real phones, a screen reader, YouTube playback (blocked in the test environment) and mail sending.

## Before going live

1. Connect and test the enquiry form.
2. Recheck the six number-one positions in the portfolio section.
3. Confirm the title and description in `index.php`. Both are new drafts.
4. Turn on compression and browser caching on the server.
5. Open every link once, and play each of the five videos.
6. Do not upload `preview.html` or this file.

## ThemeForest research (25 Dec 2026)

| Template | First listed | Last update | Strength | Weakness | Worth considering |
|---|---|---|---|---|---|
| [Loudline](https://themeforest.net/item/loudline-digital-marketing-seo-social-media-agency-wordpress-theme/65971456) | about 5 Dec 2026 | 10 Dec 2026 | One idea runs through every section | Sections stay blank until you scroll | One brand idea for the whole page |
| [Seoai](https://themeforest.net/item/seoai-seo-agency-digital-marketing-html-template/65079587) | about 23 Sep 2026 | 23 Sep 2026 | Clear headline, statistics straight after | Generic stock photos | Statistics under the banner |
| [Marrky](https://themeforest.net/item/marrky-seo-digital-marketing-agency-wordpress-theme/65115758) | about 29 Sep 2026 | 20 Oct 2026 | Large type, good white space | Mixes SEO with paid ads | Generous spacing |
| [Plexify SEO](https://themeforest.net/item/plexify-seo-agency-tailwind-css-template/64676726) | 6 Aug 2026 | 27 Aug 2026 | Closes with the enquiry form | Floating buttons cover content on phones | Form at the end |

Mentiva (GEO and AI search) was also found, but its preview did not load. No template was bought, installed or copied.

## Licences

Unbounded and Onest fonts: SIL Open Font License. Phosphor icons, Bootstrap, AOS: MIT. The 3D artwork was made for Xcodefix. The mascot, client logos and video pictures came from Xcodefix's own files, website and YouTube channel.
