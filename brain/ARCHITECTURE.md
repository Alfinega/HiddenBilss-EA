# Architecture

- `src/site.json` business details. `src/content.py` all words. `src/build.py` turns both into `public/`.
- `src/images.json` made by `tools/images.py` from `tools/picks.json`. Holds size, alt text and place for each photo.
- `src/uganda.path` map outline from Natural Earth (public domain) through the world-atlas package.
- `public/` is the website. HTML, `og/`, `robots.txt`, `llms.txt`, `sitemap.xml`, `site.webmanifest` and `enquiry-config.php` are generated. `css/`, `js/`, `.htaccess` and `enquiry.php` are written by hand.
- `enquiry.php` saves to `../private/enquiries.jsonl`, outside the public folder, then emails.
- `SITE_CONFIG` and `OUT` environment variables let you build a test copy elsewhere.

## Search and AI layer
Each page: one H1, a direct answer first, visible questions matching the FAQPage data, breadcrumbs, canonical (once `url` is set), social picture. Types used: TravelAgency, TouristTrip, TouristAttraction, Park, TouristDestination, Article, ItemList, FAQPage. Prices carry a check date and a link to the official tariff.

## Places in two kinds
`PARKS` have photos. `MORE_PARKS` have none yet and lead with the map. `DIRECTORY` is a text list.
Links: [[DECISIONS]] [[PHOTO-EVIDENCE]]

## Amendment, 2026-12-23 (C-HB-005)
Replaces the file list above where they differ. Build: `php src/build.php`. Words are in `src/content/*.json`, templates in `src/pages` and `src/parts`, page frame in `src/layout.php`, helpers in `src/lib.php`. Photos: list in `tools/photos.json`, run `php tools/images.php <folder>`, which writes `src/content/images.json`. A place with an `img` has a photo; one without leads with the map. `SITE_CONFIG` and `OUT` still work for test copies.

## Amendment, 2026-12-27 (C-HB-007)
Form, then `enquiry.php`, then PostgreSQL (`hb_requests`, `hb_events`), then two emails by SMTP. `app/core.php` holds settings, database and limits. `app/mail.php` holds the emails. `admin/index.php` is the dashboard, with pages in `app/views/`. Settings live in `private/config.php` beside the website folder. `enquiry-config.php` no longer exists.

## Amendment, 2026-12-27 (C-HB-014)
Emails go by PHP mail when no password is saved, by SMTP when one is. The live site uses PHP mail.
