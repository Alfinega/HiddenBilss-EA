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
