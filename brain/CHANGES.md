# Changes

## C-HB-001, 2026-12-23, first build
Files: everything in `src/`, `tools/`, `public/`, `brain/`, `vercel.json`, `.htaccess`, README.
- 9 trips, 15 destinations (8 with photos), 32 photographed sites, 27 more places, 28 kinds of wildlife, 8 activity pages, 4 guides, questions, photos, about, plan, privacy.
- 114 photos chosen from 1,945 and exported in three sizes.
- Decisions: D-HB-001 to D-HB-012. Risks: R-HB-001 to R-HB-008. Checks: V-HB-001 to V-HB-008.
- Fixed while building: swapped logo versions, clipped and missing map labels, long titles, a table that could not be scrolled by keyboard.

## C-HB-002, 2026-12-23, live on Vercel
Mullo asked to push to GitHub and go live on Vercel.
- `alffy` fast-forwarded from 76bca80 to the first build (C-HB-001).
- Vercel project `hidden-bliss` (prj_5xl268soFqBveX4nPWAcXIOy0ByN, team alffy-alfinega) linked to the repo. Every push to `alffy` deploys to production.
- `src/site.json`: `url` set to https://hidden-bliss.vercel.app. Files rebuilt: all pages, robots.txt, llms.txt, sitemap.xml.
- Decision D-HB-013. Risk R-HB-009. Checks V-HB-010 onward.

## C-HB-003, 2026-12-23, green, black and white
Client said the theme colours are green, black and white. Orange and its darker shades removed from the design.
- Files: `public/css/site.css` (colour variables at the top), `src/build.py` (browser theme colour), all pages rebuilt.
- Decision D-HB-014. Check V-HB-012.
- Not changed: the logo keeps its orange sun, and photos keep their own colours.

## C-HB-004, 2026-12-23, domain hiddenblissea.dev.alfinega.com
Asked for by Mullo, through the cPanel zone.
- Vercel: domain added to project `hidden-bliss`.
- cPanel zone alfinega.com: one record added, `hiddenblissea.dev` A 216.198.79.1, TTL 3600, same as the other client sites. Zone serial 2026122310 to 2026122311. No existing record changed.
- `src/site.json` `url` changed to the new address and all pages rebuilt. Replaces the address set in C-HB-002. hidden-bliss.vercel.app still works.
- To undo: delete that one record and remove the domain in Vercel.

## C-HB-005, 2026-12-23, HTML, CSS, JavaScript and PHP only
Mullo asked for HTML, CSS and JS, with PHP where necessary. The live pages already were, but the build tool was Python.
- Added: `src/build.php`, `src/lib.php`, `src/layout.php`, `src/pages/` (14 templates), `src/parts/` (12 templates), `src/content/` (11 JSON files), `tools/images.php`, `tools/photos.json`.
- Removed: `src/build.py`, `src/content.py`, `src/images.json`, `tools/images.py`, `tools/picks.json`. They stay in git history up to 29ea83d.
- `public/`: same pages, only neater line breaks. CSS, JS and `enquiry.php` untouched.
- Decision D-HB-015. Risk R-HB-010. Checks V-HB-014 to V-HB-017.
- Correction to C-HB-005: 15 page templates and 13 parts, not 14 and 12. Pushed as commit 7909cc3.

## C-HB-006, 2026-12-23, zip for the client's cPanel
- `public/enquiry.php` now writes a `.htaccess` into the `private/` folder that blocks visitors, in case the site sits inside another site's public folder.
- `hidden-bliss-cpanel.zip` made from the contents of `public/` and given to Mullo. Not stored in the repo.
- The zip still carries the hiddenblissea.dev.alfinega.com address, no contact details, and the search block. Remake it once T-HB-001 is answered.
- Check V-HB-018. Open: T-HB-014.

## C-HB-007, 2026-12-27, dashboard, booking form, emails, real domain
Asked for by Mullo: a dashboard for all requests, thank-you emails (with a reference for bookings), a copy of everything to admin@ through system@, PostgreSQL, on the client's own hosting. He also sent Search Console's "URL not allowed" error for hiddenblissea.com/sitemap.xml.
- Added: `public/admin/`, `public/app/` (core, mail, views, PHPMailer 7.5.0), `public/css/admin.css`, `src/pages/book.php`.
- Changed: `public/enquiry.php` (both forms, PostgreSQL, emails), `public/js/site.js`, `site.css`, `public/.htaccess`, `src/build.php`, `layout.php`, plan, safari and privacy pages, `.vercelignore`, `vercel.json` (noindex on Vercel), README.
- Removed: `enquiry-config.php`, replaced by `app/site.php` (no secrets) and `private/config.php` on the server.
- `src/site.json`: `url` is now https://hiddenblissea.com, which fixes the sitemap. New `indexing` switch, set to true because the site is being submitted to Google.
- Decisions D-HB-016 to D-HB-020. Risks R-HB-011 to R-HB-013. Checks V-HB-019 to V-HB-021.

## C-HB-008, 2026-12-27, SEO, AEO and GEO pass
- One address per page: https, no www, no index.html, by 301 in `public/.htaccess`. www and index.html were serving copies.
- Three guides: `uganda-safari-cost`, `bwindi-or-mgahinga`, `kibale-or-kyambura`. Each opens with a direct answer and a comparison table.
- Place titles say what is on the page. Thin descriptions filled. Guides linked from places and activities (`for` in `guides.json`, `src/parts/guides.php`).
- Sitemap: photos, and true change dates kept in `src/changed.json`.
- Business data: other name "Hidden Bliss Adventure" (from the logo) and a booking action. `llms.txt`: contact, booking and every guide answer.
- `checked` stays 2026-12-23, the last day the tariff was read. Checks V-HB-022, V-HB-023.

## C-HB-009, 2026-12-27, contact details on the website
Mullo confirmed +256 755 196813 is the client's number and asked for it, and a new email address, on the site.
- `src/site.json`: phone, WhatsApp and `info@hiddenblissea.com`. They show in the footer, on `/plan/` and `/book/`, in the form fallback and in the business data.
- Added `src/parts/contact.php`, shared by the plan and booking pages.
- Decision D-HB-022. Risk R-HB-015. Check V-HB-024. Open: T-HB-017.

## C-HB-010, 2026-12-27, new version live on the client's cPanel
Asked for by Mullo ("upload the site and do everything"). Done in his Chrome, signed in by him.
- No site code changed. Uploaded only the 77 files that differ from the old zip (commit 2254a75). Tested first: old version plus the package equals `public/` at eaf4de2.
- Server: old site copied to `/home/hiddkylz/backup-old-site-2026-12-27`. `enquiry-config.php` and the public copy of the old zip moved to cPanel's trash. The package is still at `/home/hiddkylz/hidden-bliss-update.zip`.
- Created the empty PostgreSQL database `hiddkylz_bliss`. PHP 8.3 with `pdo_pgsql` was already on.
- Forwarder info@ to admin@ was refused because admin@ does not exist yet. Remaining: T-HB-015, T-HB-017.

## C-HB-011, 2026-12-27, Google Search Console
No files changed. In Mullo's Chrome, signed in to the client's Google account, at his request.
- Sitemap submitted again for the domain property hiddenblissea.com. Indexing requested for the home page.
- Google Business Profile read only, nothing changed: "Hidden Bliss EA", verified, category Tours, Kulambilo road, Kisaasi, Monday to Friday 09:00 to 17:00, phone, WhatsApp, website and description filled. Social profiles and service area are empty.

## C-HB-012, 2026-12-27, address on the website
Mullo asked for the client's address, as listed on their Google Business Profile, to be shown.
- `src/site.json`: Kulambilo Road, Kisaasi, Kampala. "Kampala" was added by Claude: the profile stops at Kisaasi. `src/parts/contact.php` now shows the address too. All pages rebuilt.
- 51 changed files uploaded to the client's cPanel. Check V-HB-029.
- Not done: mailboxes, database user and dashboard login. Claude does not create or type passwords, so Mullo does this step.

## C-HB-013, 2026-12-27, database and dashboard connected on the live site
No code changed. On the client's cPanel: Mullo created admin@, the database user `hiddkylz_web` and the dashboard login. Claude gave that user access to `hiddkylz_bliss`, added the forwarder info@ to admin@, and connected the dashboard with the password Mullo had entered.
- Remaining: system@ mailbox, email settings in the dashboard, then real tests of both forms.

## C-HB-014, 2026-12-27, email switched on without a password
The dashboard refused system@'s password because the default mail server, mail.hiddenblissea.com, is not on the hosting's certificate. Mullo asked not to deal with passwords again.
- `public/app/mail.php`: with no password saved, the hosting's own mail service sends (PHP mail), still from system@. With one saved, SMTP as before.
- `public/app/core.php`: `MAIL_HOST` is premium901.web-hosting.com. Used in `public/admin/index.php` and `public/app/views/settings.php`, where the password is now optional.
- Emails switched on in the live dashboard. Mullo created the system@ mailbox.

## C-HB-015, 2026-12-27, visitors always get the newest files
Found in the live test: a browser that had visited the old site ran the old `site.js`, so no booking reference showed.
- `src/layout.php`: script and style addresses carry a version taken from the file's contents. `public/.htaccess`: pages, scripts and styles are checked for changes on every visit. All pages rebuilt and uploaded.
- Server: upload packages moved to cPanel's trash. The three test requests are marked Spam, not deleted.

## C-HB-016, 2026-12-27, client's itinerary, team page, book now, coming soon
Asked for by Mullo. The client sent one itinerary, "Queen Elizabeth Expedition" (4 days).
- New safari `queen-elizabeth-expedition-4-days`, first in the list. Route, days, hotels, meals and included/excluded lists come from the client. Written in new words. Left out as wrong: "Uganda's biggest park", giraffes, boat past waterfalls, Kalya Courts near Bwindi. Lions are not promised.
- `src/pages/safari.php`: a safari can now have its own `included` and `extra` lists.
- `src/parts/call.php`: "Book now" section on every page that had the old one. Trip pages ask "Interested in this safari?", as the client requested.
- `src/pages/team.php`, `src/content/team.json` (empty), menu and footer links. No names were supplied, so none are shown. The page is noindex until the file has people.
- `src/pages/safaris.php`: "More safaris coming soon".
- Not yet uploaded: the client's cPanel was signed out.

- Amendment 2026-12-27 to C-HB-016: uploaded to the client's cPanel, 57 files. The site before it was copied to `/home/hiddkylz/backup-before-itinerary-2026-12-27` first.

## C-HB-017, 2026-12-29, six more safaris from the client
Mullo forwarded the client's email with seven itineraries and asked for them to be added. The seventh is the Queen Elizabeth one from C-HB-016.
- New in `src/content/safaris.json`: `gorilla-trek-1-day`, `jinja-adventure-2-days`, `murchison-falls-rhino-safari-3-days`, `kibale-bwindi-primates-5-days`, `chimps-and-big-game-6-days`, `all-uganda-parks-15-days`. 16 safaris in all, sorted by length, the client's first within each length.
- Written in new words. Fixed: black rhinos at Ziwa, wildebeest in Kidepo, Uganda kob at Lake Mburo, Jinja and other hotels "outside Bwindi", the two Kidepo days in the wrong order, night 2 in both Jinja and Sipi, the old US$15 porter price. No sighting is promised. Other company's name removed.
- `src/pages/safari.php`, `src/parts/trips.php`: handle 1-day trips and trips with no park fee. `src/pages/safaris.php`, `src/build.php`: "1 to 15 days".
- Not uploaded yet: Claude in Chrome is not connected.

## C-HB-018, 2026-12-29, the name is "Hidden Bliss EA"
Asked for by Mullo. `src/site.json` holds the name, so every page, the forms' emails and the dashboard follow. Also `src/content/guides.json`, the old alternate name in `src/lib.php`, and the phone header in `public/css/site.css` so the name stays on one line. The logo picture is unchanged.
- Packed with C-HB-017 in one upload. Not live yet: cPanel needs Mullo's sign-in.

- Amendment 2026-12-29 to C-HB-017 and C-HB-018: uploaded to the client's cPanel, 68 files. The site before it is in `/home/hiddkylz/backup-before-rename-2026-12-29`.

## C-HB-019, 2026-12-29, nine first safaris removed, first team member added
Asked for by the client, confirmed by Mullo. The nine safaris written at the start are gone. The client's own seven stay (C-HB-016, C-HB-017).
- `src/content/safaris.json`: removed `bwindi-gorilla-trek-3-days`, `murchison-falls-safari-3-days`, `lake-mburo-family-safari-3-days`, `queen-elizabeth-safari-4-days`, `mgahinga-volcanoes-golden-monkeys-4-days`, `semuliki-hot-springs-shoebill-4-days`, `pian-upe-karamoja-safari-4-days`, `uganda-honeymoon-safari-7-days`, `best-of-western-uganda-10-days`. Git history keeps them.
- Home: shows the first six of the seven. Moods in `needs.json` can now lead to a `trip`, a `place` or an `activity`. Quiet leads to Pian Upe, Family time to Lake Mburo, Romance to the honeymoon page, because none of the seven fits them.
- `places.json` `near` lists and `things-to-do.json` `trips` point to the seven. An activity with no safari (golden monkeys, honeymoons) shows "Planned for you" with a link to the plan page.
- `guides.json`: the cost guide's rows are examples now, not named trips. Fees unchanged.
- `public/.htaccess` and `vercel.json`: old addresses redirect to the closest safari or the list.
- `src/content/team.json`: Kasirye Adam Kad, with the photo and words the client sent on WhatsApp. `public/img/team/`. The team page is now open to search engines.
- Decision D-HB-025. Risk R-HB-019.

- Amendment 2026-12-29 to C-HB-019: the team page is laid out like the client's example, with round photos in centred rows (`.team` in `public/css/site.css`, `src/pages/team.php`). To add a person, add a line to `src/content/team.json` and a photo to `public/img/team/`, then build. No empty profiles are shown.

- Amendment 2026-12-29 to C-HB-019: uploaded to the client's cPanel, 56 files. The nine old folders are in cPanel's trash. The site before it is in `/home/hiddkylz/backup-before-safari-cleanup-2026-12-29`.

- Amendment 2026-12-29 to C-HB-019: a title in `team.json` is now optional (`src/pages/team.php`). The pages come out the same.

## C-HB-020, 2026-12-29, eight more people on the team page
Asked for by Mullo. Names, photos and job titles come from https://greatlakessafaris.com/our-team/, the page Mullo gave. No descriptions. `src/content/team.json`, `public/img/team/`. One spelling fixed: "Procurement".

- Amendment 2026-12-29 to C-HB-020: uploaded to the client's cPanel, 11 files. The backup for C-HB-019 is also the way back from this one.

## C-HB-021, 2026-12-29, one more person on the team page
Asked for by the client, who sent the photo, name and titles. Donald Wabwire is second on the page, after Kasirye Adam Kad. `src/content/team.json`, `public/img/team/donald-wabwire.webp` (cropped to head and shoulders), page and sitemap rebuilt.
- Decision: his titles "COO/ Cofounder" and "Tour operator" are shown as "COO and cofounder" with "Tour operator." under it, the same layout as Kasirye Adam Kad.
- Risk: none new. To undo, remove his entry from `team.json` and build.
- Not live yet: cPanel needs Mullo's sign-in.

- Amendment 2026-12-29 to C-HB-021: `team/index.html`, `sitemap.xml` and the photo uploaded to the client's cPanel. The site before it is in `/home/hiddkylz/backup-before-donald-2026-12-29`.

## C-HB-022, 2026-12-29, the CEO and founder comes first on the team page
Asked for by Mullo. Amos Wekesa has the first row alone, with a larger photo, a green ring and a larger name and title. Kasirye Adam Kad, Donald Wabwire and the others follow in the same order. No words added.
- `src/content/team.json`: `"lead": true` marks the person shown this way. `src/pages/team.php` and `.team .lead` in `public/css/site.css` do the rest.
- `public/img/team/amos-wekesa.webp`: the same photo at 530 px instead of 360, so it stays sharp.
- `src/pages/team.php`: photo addresses carry a version from the file's contents, as the styles do (C-HB-015), so visitors get a changed photo.
- Every page is rebuilt, because the style file's version changed. The backup for C-HB-021 is also the way back from this one.

- Amendment 2026-12-29 to C-HB-022: uploaded to the client's cPanel, 53 files. Space added above the first row before the upload.

## C-HB-023, 2026-12-30, the team page shows two people
Asked for by Mullo. Kasirye Adam Kad and Donald Wabwire stay. The other eight people are off the page, and their photos are removed from `public/img/team/`. Supersedes the eight entries of C-HB-020 and the first row of C-HB-022.
- `src/content/team.json`: two entries. `src/pages/team.php` and `.team.few` in `public/css/site.css`: with fewer than four people the photos and names are larger. The `lead` style stays in the code, unused.
- Every page is rebuilt, because the style file's version changed.
- To undo: restore the entries and photos from commit 0feea01 and build.
- Not live yet.

- Amendment 2026-12-30 to C-HB-023: live. 52 files uploaded to the client's cPanel, and the eight photo files moved to cPanel's trash. The site before it is in `/home/hiddkylz/backup-before-two-people-2026-12-30`.

## C-HB-024, 2026-12-30, "safaris" become "itineraries"
Asked for by Mullo. Decision D-HB-027, risk R-HB-021.
- Words: menu, footer, headings, buttons, page titles and descriptions, search data, forms, `llms.txt`. Files in `src/pages`, `src/parts`, `src/content`, `src/build.php`, `src/layout.php`, `src/lib.php`. A few sentences were reworded so they still read well.
- Addresses: `/safaris/` is `/itineraries/`, with every trip page under it. `murchison-falls-rhino-safari-3-days` is `murchison-falls-and-rhinos-3-days`. `/guides/uganda-safari-cost/` is `/guides/uganda-itinerary-cost/`.
- Redirects in `public/.htaccess` and `vercel.json`: every old address, those from C-HB-019 included, goes straight to its new one.
- To undo: build from commit 8a08349.
- On the preview only. Not live yet: cPanel needs Mullo's sign-in. The old `safaris` and `guides/uganda-safari-cost` folders must be moved to the trash there after the upload.
- **C-HB-024, amendment, 2026-12-30.** Live since 11:25 AM Kampala. Backup on the hosting: `backup-before-itineraries-2026-12-30`. The old `safaris` and `guides/uganda-safari-cost` folders are in the hosting trash. Test: V-HB-046.
