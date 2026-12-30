# Verification, 2026-12-23

- **V-HB-001 VERIFIED.** Links, pictures, titles, descriptions, headings, duplicate IDs, structured data and FAQ text match: 47 pages, 2,103 links, 0 problems.
- **V-HB-002 VERIFIED.** axe-core WCAG 2.2 A and AA rules at 360 px on all pages, and at 1360 px on home and places: 0 violations. Automated rules only.
- **V-HB-003 VERIFIED.** No sideways overflow at 360 and 1360 px, no JavaScript errors.
- **V-HB-004 VERIFIED.** Need picker, filters, phone menu, trip pre-selection, and picker links with JavaScript off.
- **V-HB-005 VERIFIED.** Form on local PHP: saves, rejects bad email, missing fields, other websites and GET, stops after 5 in 15 minutes, saved file not reachable from the web.
- **V-HB-006 NOT VERIFIED.** Email sending. No address or mail server was available.
- **V-HB-007 VERIFIED.** Build with a test domain gives index tags, canonicals, 46-page sitemap, WhatsApp links.
- **V-HB-008 BLOCKED.** Google Rich Results and PageSpeed need a public address.
- **V-HB-009 BLOCKED.** Photos from Wikimedia Commons. The workspace network does not allow the site.

## 2026-12-23, after launch (C-HB-002)
- **V-HB-010 VERIFIED.** Production deployment dpl_63664HxwTCCKsxLvT1etHAUbZjqv READY; home page opened in a browser at https://hidden-bliss.vercel.app.
- **V-HB-011 FAILED, then fixed.** First push of C-HB-002 was rejected because the local `alffy` was stale. Nothing was lost. Pushed again from `hidden-bliss-site`.

## 2026-12-23, recolour (C-HB-003)
- **V-HB-012 VERIFIED.** Link and data check: 0 problems. axe-core including colour contrast: 0 violations. No overflow, no script errors. Checked by eye at 1360 and 390 px on home, and at 1360 px on a trip page and a place page.

## 2026-12-23, domain (C-HB-004)
- **V-HB-013 VERIFIED.** Vercel reads the A record and reports the domain configured. https://hiddenblissea.dev.alfinega.com/about/ opened over HTTPS in a browser with the green, black and white theme.

## 2026-12-23, PHP build (C-HB-005)
- **V-HB-014 VERIFIED.** All 47 pages from `php src/build.php` compared with the live Python build: same elements, attributes, text and structured data. sitemap, robots, llms.txt and manifest also match.
- **V-HB-015 VERIFIED.** Position and size of every element compared at 1360 and 390 px on 46 pages (gallery not compared): no change except half-pixel rounding of the footer logo on two pages.
- **V-HB-016 VERIFIED.** Links and data 0 problems, axe-core 0 violations, no overflow, no script errors, picker, filters, menu and form on local PHP all work.
- **V-HB-017 VERIFIED.** `tools/images.php` exported a test photo in three sizes and the build recreated a missing share picture, in a throwaway copy.

## 2026-12-23, cPanel zip (C-HB-006)
- **V-HB-018 VERIFIED.** Zip unpacked on Apache with PHP: pages, 404 page, no folder listing, caching, form saving, and saved enquiries refused (403) when the folder is inside the public one. Email sending NOT VERIFIED, no address set. Not tested on the client's own cPanel.

## 2026-12-27, dashboard, forms and search (C-HB-007, C-HB-008)
- **V-HB-019 VERIFIED.** On Apache, PHP 8.3 and PostgreSQL 16 with an encrypted test mail server: setup, wrong and right passwords, both forms, both emails and their From, To and Reply-To, limits, bad input, foreign origin, script text shown as text, search, filters, status, notes, resend, export, delete, sign-out on password change, login guessing, closed folders, mail down, database down and recovery.
- **V-HB-020 FAILED, then fixed.** Filters lost their values between tabs, a silent mail server could hold a page for minutes, booking details were shown out of order.
- **V-HB-021 NOT VERIFIED.** The client's own hosting: PostgreSQL, PHP extension, real mail delivery.
- **V-HB-022 VERIFIED.** 51 pages: links, titles, descriptions, structured data, valid sitemap. Redirects for www, http and index.html on Apache.
- **V-HB-023 NOT VERIFIED.** Google Rich Results, PageSpeed, and the sitemap in Search Console after upload.

## 2026-12-27, contact details (C-HB-009)
- **V-HB-024 VERIFIED.** Phone, WhatsApp and email links on all 51 pages, business data, link check 0 problems, axe-core 0 violations. NOT VERIFIED: that the mailbox exists or that the number answers on WhatsApp.

## 2026-12-27, live on the client's hosting (C-HB-010)
- **V-HB-025 VERIFIED.** On https://hiddenblissea.com, by fetching each address: all 50 sitemap pages answer 200, use the real domain, show info@ and carry no noindex. `/app/` answers 403, private and old files 404, unknown pages 404. `/admin/` opens its setup page and wrote `private/` beside the website folder.
- **V-HB-026 FAILED.** Forwarder info@ to admin@: refused until admin@ exists. Retry.
- **V-HB-027 NOT VERIFIED.** Database user, dashboard setup, both forms and real mail on the live site. Amends V-HB-021: PostgreSQL and the PHP extension are present.

- **V-HB-028 VERIFIED.** Search Console: sitemap status Success, 50 pages found (it was 46 errors). "Indexing requested" shown for the home page. NOT VERIFIED: that Google has indexed it. Its last crawl, 26 December, saw the old noindex tag.

- **V-HB-029 VERIFIED.** All 50 sitemap pages on hiddenblissea.com show the address in the footer and in the business data.

- **V-HB-030 VERIFIED.** Live dashboard says "The database is connected" and lists requests (none yet). The forwarder info@ to admin@ is listed in cPanel, which closes V-HB-026. NOT VERIFIED: a message actually arriving through it, and both forms.

- **V-HB-031 FAILED, then fixed.** SMTP to mail.hiddenblissea.com: certificate name does not match (C-HB-014). Booking reference missing on screen with a cached script (C-HB-015).
- **V-HB-032 VERIFIED.** Live site, one enquiry and two bookings: saved, listed in the dashboard, copies in admin@'s inbox. Both thank-you emails to a Gmail address arrived in the inbox, not spam. Second booking showed HB-TUG3Q6 on screen. Closes V-HB-027.
- **V-HB-033 VERIFIED.** SPF, DKIM and reverse DNS valid in cPanel. Pages, script and style answer with no-cache; pages link the versioned script.
- **NOT VERIFIED.** Rich Results and PageSpeed (T-HB-010), delivery to Outlook or Yahoo, and SMTP with the corrected server name.

- **V-HB-034 VERIFIED, local only.** 53 pages build. Trip, safari list and team page checked at 1280, 1010 and 390 px: no sideways scroll. "Book now" preselects the new safari in the form. NOT VERIFIED on the live site.

- **V-HB-035 VERIFIED.** Live: all 51 sitemap pages answer 200 with the team link and no noindex. Team page answers 200, noindex, "coming soon". The booking form preselects the new safari and the server accepts it (checked with an empty date, so nothing was saved). Closes the live part of V-HB-034.

- **V-HB-036 VERIFIED, local only.** 59 pages, 57 in the sitemap. The six trips and the list at 1280 and 390 px: no sideways scroll, no broken pictures, right number of days, all 54 internal links answer 200, booking form preselects each trip. NOT VERIFIED on the live site.

- **V-HB-037 VERIFIED, local only.** No page, form file or text file has the name without "EA", and none names an itinerary's origin. Header fits at 1280, 1010, 390 and 360 px.

- **V-HB-038 VERIFIED.** Live: 57 sitemap pages plus the team page, llms.txt, manifest and dashboard answer 200, all say "Hidden Bliss EA", none names an itinerary's origin. 16 safaris listed. The booking form accepts all six new ones (checked with an empty date, nothing saved). NOT VERIFIED: a real email with the new name.

- **V-HB-039 VERIFIED, local only.** 50 pages build. A crawl of 401 addresses finds no broken link or picture. Safari list, forms and dashboard list have the seven only.

- **V-HB-040 VERIFIED.** Live: 49 sitemap pages plus llms.txt, manifest and dashboard answer 200. No page mentions a removed safari, and 124 other links and files answer. All nine old addresses redirect. The booking form accepts a current safari and refuses a removed one (checked with an empty date, nothing saved). Team, home and safari pages looked at on desktop, team and home at 500 px wide. NOT VERIFIED: a real phone, a real booking email.

- **V-HB-041 VERIFIED.** Live team page shows nine people with the right names, titles and photos, on desktop and at 500 px wide. NOT VERIFIED: a real phone.
- **V-HB-042 PARTIALLY VERIFIED, 2026-12-29.** `php src/build.php`: 50 pages built. Local server: the team page lists ten people and all ten photos answer 200. NOT VERIFIED: the live site (C-HB-021 is not uploaded yet).
- Amendment 2026-12-29 to V-HB-042: VERIFIED live. The team page showed Donald Wabwire after the upload of C-HB-021.
- **V-HB-043 VERIFIED, 2026-12-29 (C-HB-022).** Live: all 49 sitemap pages answer 200 with the new style file. The team page shows ten people, no broken photo, the CEO and founder first with the larger photo, looked at on desktop and at 500 px wide. The upload packages are off the site. NOT VERIFIED: a real phone.
- **V-HB-044 VERIFIED, 2026-12-30 (C-HB-023).** Live: all 49 sitemap pages answer 200, and none of them, nor the sitemap, `llms.txt`, script or style file, names any of the eight people. Their eight photo addresses answer 404, the two that stay answer 200. The team page was looked at on desktop and at 500 px wide. Preview: the team page shows the same two people, and one old photo address was tried and is gone. NOT VERIFIED: a real phone.
- **V-HB-045 PARTIALLY VERIFIED, 2026-12-30 (C-HB-024).** Build: 50 pages, 437 internal addresses, none missing. The 20 old addresses and forms of them, run through the new `.htaccess` patterns in a script, each lead in one step to a page that exists. Preview: two old addresses redirect correctly, and the home page, the list at three widths and one trip page were looked at. The word "safari" is left only where D-HB-027 says. NOT VERIFIED: the live site and its real Apache redirects, because C-HB-024 is not uploaded yet; a real phone.
- **V-HB-046 VERIFIED live, 2026-12-30, 11:29 AM Kampala (C-HB-024, completes V-HB-045).** Checked on hiddenblissea.com by a script in the browser: all 49 sitemap pages answer 200, 174 internal addresses on them all answer without a redirect, 21 old addresses end on the right new page, a made-up address still gives 404, and the uploaded zip is gone. The word "safari" is left only where D-HB-027 says. The booking form lists the 7 trips and picks the right one from a link; `enquiry.php` answers. Home page looked at on a wide and a narrow window. NOT VERIFIED: a real booking was not sent, and no real phone was used.
