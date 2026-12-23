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
