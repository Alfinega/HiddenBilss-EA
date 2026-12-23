# Hidden Bliss

Website for Hidden Bliss, a Uganda safari company. Plain HTML, CSS and a little JavaScript, built by one Python script.

| To change | Edit | Then run |
|---|---|---|
| Phone, email, WhatsApp, address, web address, licence | `src/site.json` | `python3 src/build.py` |
| Any words, trips, places or prices | `src/content.py` | `python3 src/build.py` |
| Photos | `tools/picks.json` | `python3 tools/images.py <photo-bank-folder>`, then the build |
| Look | `public/css/site.css` | nothing |

Needs Python 3 and Pillow. Do not edit the HTML in `public/` by hand, because the build replaces it.

**Until `url` and either `email` or `phone` are set in `src/site.json`, every page tells search engines to stay away.**

- **cPanel:** upload what is inside `public/` to `public_html/`. The form saves to a `private/` folder beside `public_html/` and emails the address in `site.json`.
- **Vercel:** works from this repo as it is, except that the form cannot be received there (no PHP).

Project history and decisions are in [brain/README.md](brain/README.md).
