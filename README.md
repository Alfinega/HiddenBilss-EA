# Hidden Bliss

Website for Hidden Bliss, a Uganda safari company. Made with HTML, CSS, JavaScript and PHP. No frameworks and nothing to install except PHP.

## Where things are

| Folder | What it holds |
|---|---|
| `public/` | The finished website. Plain HTML pages, `css/site.css`, `js/site.js`, photos, `enquiry.php` for the forms, and the dashboard |
| `src/site.json` | Phone, email, WhatsApp, address, web address, licence |
| `src/content/` | The words: safaris, places, guides, questions and so on, as JSON |
| `src/pages/`, `src/parts/`, `src/layout.php` | HTML templates with a little PHP. The header and footer are in `layout.php` |
| `src/build.php` | Joins the words and templates into the pages in `public/` |
| `tools/images.php` | Prepares new photos |
| `brain/` | Project history and decisions. Start at [brain/README.md](brain/README.md) |

## Making a change

1. Edit a file in `src/`.
2. Run `php src/build.php`.
3. Commit and push to `alffy`. The live site updates by itself.

CSS and JavaScript are edited directly in `public/` and need no build. Do not edit the HTML in `public/` by hand, because the build writes over it.

To see it on your computer: `php -S localhost:8000 -t public`, then open http://localhost:8000.

Set `indexing` to `false` in `src/site.json` to keep search engines away.

## Forms, emails and dashboard

- `/plan/` sends an enquiry. `/book/` sends a booking request and gives a reference such as HB-K7M4QX.
- Both go to `public/enquiry.php`, which saves to PostgreSQL, then sends two emails from the system address: a copy to the admin address and a thank-you to the traveller.
- The dashboard is at `/admin/`. Its code is in `public/admin/`, `public/app/` and `public/css/admin.css`.
- Passwords and settings are saved on the server in `private/config.php`, beside the website folder. They are never in this repo.
- If the database is down, requests wait in `private/enquiries.jsonl` and join the dashboard when it is back.

First-time setup on the hosting:
1. Create a PostgreSQL database and user in cPanel, and turn on the `pdo_pgsql` PHP extension. Needs PHP 8.1 or newer.
2. Create the email accounts `system@` and `admin@`.
3. Open `/admin/`, enter the code from `private/setup-code.txt`, then follow the pages.

## Hosting

- **Live site:** https://hiddenblissea.com, on the client's own cPanel. Upload what is inside `public/` to the website folder. Never delete the `private/` folder.
- **Vercel:** preview only. It does not run PHP, so forms and dashboard do not work there, and search engines are told to skip it.
