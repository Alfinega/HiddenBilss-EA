# Decisions

- **D-HB-001, 2026-12-23.** Do not reuse base.zip's words, photos, contacts, licence number or code. It is a copy of gusatravels.com, another company. Only the general shape was followed (safaris, places, activities, guides, enquiry form).
- **D-HB-002.** Static pages from a Python script instead of the WordPress copy. Works on cPanel and Vercel.
- **D-HB-003.** Colours, font and ringed circle come from the client's logo sheet: forest #0B3D2E, orange #F57C00, Montserrat. Body text is Literata.
- **D-HB-004.** The home page asks what the visitor needs, taken from the motto.
- **D-HB-005.** No photo is shown wider than about 1,024 px because the originals are that size.
- **D-HB-006.** Uganda only, on request.
- **D-HB-007.** A photo is tied to a place only with evidence. See [[PHOTO-EVIDENCE]].
- **D-HB-008.** No trip prices, reviews, team, years in business or licence are shown, because none were supplied. Official fees are shown.
- **D-HB-009.** Pages stay hidden from search until domain and a contact are set, so an unfinished site is not indexed.
- **D-HB-010.** Kibale, Kidepo and five others were added back after the third instruction, without photos.
- **D-HB-011.** The template's admin panel was not carried over. It edits the old page templates.
- **D-HB-012.** The client's logo files are named after the background they are for. "WHITE" goes on white, "BLACK" on dark.

- **D-HB-013, 2026-12-23.** Host on Vercel, chosen by Mullo. Pages stay hidden from search engines until an email or phone is set (D-HB-009 still applies). Change `url` when the client's own domain is ready.

- **D-HB-014, 2026-12-23.** Replaces the orange in D-HB-003. Both greens come from the logo: #4A9478 (hero, calls to action, map) and #0B3D2E (headings, buttons). Black #000 for the map band, footer and hero text. White for the page, with a very pale green tint (#EDF5F1) behind some panels.

- **D-HB-015, 2026-12-23.** Replaces the Python part of D-HB-002. PHP templates are turned into plain HTML before publishing, instead of running PHP on every visit. Vercel does not run PHP, and plain HTML is faster and safer. The form is the one part that needs PHP on the server.

- **D-HB-016, 2026-12-27.** PostgreSQL, chosen by Mullo. Requests are saved before emails are sent, and fall back to a file if the database is down, so none is lost.
- **D-HB-017, 2026-12-27.** Ends D-HB-011. A dashboard was written for requests and settings. It does not edit pages. One login.
- **D-HB-018, 2026-12-27.** First-time setup and forgotten passwords both need a code from a file on the server, so only someone with hosting access can claim the dashboard.
- **D-HB-019, 2026-12-27.** Replaces the contact condition in D-HB-009. Indexing is now a switch. Main address is hiddenblissea.com. Vercel is a preview only, replacing D-HB-013.
- **D-HB-020, 2026-12-27.** Thank-you emails never repeat free text, and are limited per address and per hour, so the form cannot be used to send adverts.
- **D-HB-021, 2026-12-27.** Cost guide adds up official fees only, one entry per night in a savanna park. No Hidden Bliss prices, because none were supplied.

- **D-HB-022, 2026-12-27.** Public address is info@, chosen by Claude because no name was given. admin@ and system@ stay out of the web pages to cut spam. info@ can be a forwarder to admin@, so it needs no extra password.

- **D-HB-023, 2026-12-27.** Email leaves through the hosting's own mail service, with no password stored on the website. Amends the SMTP part of C-HB-007. If the site moves to another host, set the mail server and password in the dashboard.

- **D-HB-024, 2026-12-29.** Business name everywhere: "Hidden Bliss EA". The website never says where an itinerary came from.

- **D-HB-025, 2026-12-29.** The client's "Meet the Team" picture is not used. All eight names and job titles in it are on another Ugandan operator's own public team page. They stay off until the client confirms they work for Hidden Bliss EA.

- Amendment 2026-12-29 to D-HB-025: Mullo traced the picture to the other operator's team page, which confirms it. Those people are not shown as Hidden Bliss EA's team.

- **D-HB-026, 2026-12-29.** Replaces D-HB-025. Mullo says Great Lakes Safaris and Hidden Bliss EA are merging into one company, that the eight people keep their titles, and that this may be shown publicly.
- **D-HB-027, 2026-12-30.** The trips on offer are called "itineraries", not "safaris", on every page, as Mullo asked. The word "safari" stays only where "itinerary" would be wrong: boat safaris, safaris on foot or horseback, a first safari, safari countries, a safari tent, and two lodge names. The code keeps its internal names (`safaris.json`, `pages/safari.php`, `$safaris`).
