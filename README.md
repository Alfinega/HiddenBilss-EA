# Hidden Bliss

Website for Hidden Bliss, a Uganda safari company. Made with HTML, CSS, JavaScript and PHP. No frameworks and nothing to install except PHP.

## Where things are

| Folder | What it holds |
|---|---|
| `public/` | The finished website. Plain HTML pages, `css/site.css`, `js/site.js`, photos, and `enquiry.php` for the form |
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

**Until `url` and either `email` or `phone` are set in `src/site.json`, every page tells search engines to stay away.**

## Hosting

- **Vercel (now):** serves everything except the form, because Vercel does not run PHP.
- **cPanel:** upload what is inside `public/` to the site's folder. The form then works: it saves to a `private/` folder beside it and emails the address in `site.json`. Needs PHP 8.
