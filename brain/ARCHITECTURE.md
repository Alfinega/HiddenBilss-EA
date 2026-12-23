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
