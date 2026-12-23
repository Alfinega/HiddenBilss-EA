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
