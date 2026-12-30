# Risks

- **R-HB-001, high.** Photo permission. No licence came with the photo bank, and 76 files name Matteo Marino as photographer. Get written permission from the Uganda Wildlife Authority for commercial use.
- **R-HB-002, high.** Gorilla and chimpanzee permits for foreign visitors can only be booked by licensed operators. Confirm the client's licence before launch.
- **R-HB-003, medium.** Trips, inclusions and "how we plan" were written for the client, not by them. They must approve them.
- **R-HB-004, medium.** The form needs PHP. On Vercel it cannot be received, and visitors are offered WhatsApp, email or copy instead.
- **R-HB-005, medium.** Drive times, park sizes and some directory entries come from general knowledge, not a checked source.
- **R-HB-006, medium.** Entry, health and safety advice changes. Recheck before launch and every quarter.
- **R-HB-007, low.** Some lodge photos show identifiable lodges. The site does not name them or claim a partnership.
- **R-HB-008, low.** The repo name is spelled "HiddenBilss".

- **R-HB-009, high, 2026-12-23.** The site is public but enquiries cannot reach anyone: no PHP on Vercel (R-HB-004) and no contact details to fall back on. The form says so honestly and offers "Copy my message". Fix with T-HB-001, then T-HB-012. R-HB-001 (photo permission) now also applies to a public site.

- **R-HB-010, low, 2026-12-23.** Editing HTML in `public/` by hand is lost at the next build. The README says so.

- **R-HB-011, high, 2026-12-27.** The client's hosting may not offer PostgreSQL. Check in cPanel. If not, a hosted PostgreSQL works if the host allows outgoing connections.
- **R-HB-012, medium, 2026-12-27.** Emails can land in spam without SPF and DKIM. Check Email Deliverability in cPanel.
- **R-HB-013, medium, 2026-12-27.** The site is open to search engines while photo permission (R-HB-001) and trip approval (R-HB-003) are still open.
- **R-HB-014, low, 2026-12-27.** Gorilla group counts and the 95 percent chimpanzee figure come from travel publishers, not the wildlife authority. Both are named on the page.
- Amendment 2026-12-27: R-HB-004 and R-HB-009 now apply to the Vercel preview only.

- **R-HB-015, high, 2026-12-27.** info@hiddenblissea.com does not exist until someone creates it in the client's cPanel. Mail sent to it before then is lost.

- Amendment 2026-12-27: R-HB-011 is closed, the hosting offers PostgreSQL. R-HB-015 is now active: the live site shows info@ before the mailbox exists.
- Amendment 2026-12-27: R-HB-001 answered by Mullo. He says written permission is held, and that the photos come from the public library of the Uganda Wildlife Authority and the tourism authorities. Claude has not seen the document. Keep a copy with the client's records. R-HB-002 (licence) and R-HB-003 (trip approval) are still open.

- **R-HB-016, medium, 2026-12-27.** The itinerary file names "Stone City Tours", another Ugandan operator, as author. Ownership not confirmed by the client. Our page uses new words, but the route and hotels come from it.
- **R-HB-017, medium, 2026-12-27.** Days 3 and 4 of that trip are very full. The page says so and advises a late flight. Hotels and inclusions not confirmed as bookable.

- Amendment 2026-12-29 to R-HB-016: the forwarded emails show the itineraries were sent in February 2024 as "stone city tours" packages by the same person who sent them to the client. Two of the seven (3-day Murchison, 5-day Kibale and Bwindi) carry the Hidden Bliss name, March 2026. Mullo chose to add all. The right to use the other five is still not confirmed.
- **R-HB-018, medium, 2026-12-29.** Hotels, inclusions and permits in the six trips are the client's word and have not been checked with the hotels. No prices were supplied. Jinja has no photos of its own.

- Amendment 2026-12-29: R-HB-016 closed. The client confirmed through Mullo that all seven itineraries may be used on this website.

- **R-HB-019, medium, 2026-12-29.** With the nine gone, no set safari covers Mgahinga, Toro-Semliki, Pian Upe or honeymoons. Their pages stay and lead to the plan page or to the nearest trip.

- **R-HB-020, high, 2026-12-29.** The merger and the right to show the eight people rest on Mullo's word. Claude found no public announcement and has seen no agreement from Great Lakes Safaris. Keep its written consent with the client's records.
- **R-HB-021, medium, 2026-12-30.** People search for "Uganda safari" far more naturally than "Uganda itinerary" (judgement, not measured). With the word gone from titles and headings, search visits may fall. Watch Search Console. To soften it, keep "safari" in the page titles only.
