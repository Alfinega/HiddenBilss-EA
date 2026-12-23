"""Builds the static website into public/. Run: python3 src/build.py
Needs only Python 3 and Pillow (for link-preview pictures)."""
import json, os, re, shutil, sys, html
from datetime import date
from urllib.parse import quote
HERE = os.path.dirname(os.path.abspath(__file__)); ROOT = os.path.dirname(HERE); sys.path.insert(0, HERE)
import content as C
CFG = json.load(open(os.environ.get("SITE_CONFIG", f"{HERE}/site.json"))); IMG = json.load(open(f"{HERE}/images.json"))
OUT = os.environ.get("OUT", f"{ROOT}/public"); MAP = open(f"{HERE}/uganda.path").read()
BASE = CFG["url"].rstrip("/"); NAME = CFG["name"]; e = lambda s: html.escape(str(s), quote=True)
READY = bool(BASE and (CFG["email"] or CFG["phone"]))
PARK = {p["slug"]: p for p in C.ALL_PARKS}; TRIP = {t["slug"]: t for t in C.TRIPS}; EXP = {x["slug"]: x for x in C.EXPERIENCES}
CHECKED = date.fromisoformat(CFG["checked"]).strftime("%-d %B %Y")
PAGES = []; OGS = set()

def img(slug, sizes="100vw", cls="", eager=False, alt=None):
    i = IMG[slug]
    s = ", ".join(f"/img/{slug}-{w}.webp {w}w" for w in i["sizes"])
    a = 'fetchpriority="high"' if eager else 'loading="lazy" decoding="async"'
    return f'<img src="/img/{slug}-{i["sizes"][-1]}.webp" srcset="{s}" sizes="{sizes}" width="{i["w"]}" height="{i["h"]}" alt="{e(i["alt"] if alt is None else alt)}" {a}{f" class={chr(34)}{cls}{chr(34)}" if cls else ""}>'

def og(slug):
    from PIL import Image, ImageOps
    p = f"{OUT}/og/{slug}.jpg"
    if slug not in OGS and not os.path.exists(p):
        os.makedirs(f"{OUT}/og", exist_ok=True); i = IMG[slug]
        ImageOps.fit(Image.open(f"{ROOT}/public/img/{slug}-{i['sizes'][-1]}.webp").convert("RGB"), (1200, 630), Image.LANCZOS, centering=(.5, .35)).save(p, quality=80)
    OGS.add(slug); return f"{BASE}/og/{slug}.jpg"

ORG = {"@type": "TravelAgency", "@id": BASE + "/#business", "name": NAME, "slogan": CFG["tagline"], "url": BASE + "/", "logo": BASE + "/img/logo-512.png",
       "image": BASE + "/img/logo-512.png", "description": "Safaris in Uganda: gorilla trekking, boat safaris, wildlife and culture.", "areaServed": {"@type": "Country", "name": "Uganda"},
       "knowsAbout": ["Gorilla trekking in Uganda", "Uganda national parks", "Boat safaris", "Birding in Uganda", "Batwa Trail"]}
if CFG["email"]: ORG["email"] = CFG["email"]
if CFG["phone"]: ORG["telephone"] = CFG["phone"]
if CFG["address"]["city"]: ORG["address"] = {"@type": "PostalAddress", "streetAddress": CFG["address"]["street"], "addressLocality": CFG["address"]["city"], "addressCountry": CFG["address"]["country"]}
if CFG["social"]: ORG["sameAs"] = CFG["social"]

NAV = [("/safaris/", "Safaris"), ("/places/", "Places"), ("/things-to-do/", "Things to do"), ("/guides/", "Guides"), ("/about/", "About")]
WA = f"https://wa.me/{re.sub(r'[^0-9]', '', CFG['whatsapp'])}" if CFG["whatsapp"] else ""

def faq_html(qs, title="Questions people ask", hid="questions"):
    return f'<section class="wrap faq" aria-labelledby="{hid}"><h2 id="{hid}">{title}</h2><div>' + "".join(f"<details><summary><h3>{e(q)}</h3></summary><p>{e(a)}</p></details>" for q, a in qs) + "</div></section>"
def faq_ld(url, qs):
    return {"@type": "FAQPage", "@id": url + "#faq", "mainEntity": [{"@type": "Question", "name": q, "acceptedAnswer": {"@type": "Answer", "text": a}} for q, a in qs]}
def src_html(s):
    return f'<p class="sources">Prices and rules checked {CHECKED}. ' + ("Source: " if len(s) == 1 else "Sources: ") + "; ".join(f'<a href="{e(u)}" rel="noopener">{e(n)}</a>' for n, u in s) + ". They can change, so we confirm them when we quote.</p>"
def crumbs(cs):
    return '<nav class="crumbs" aria-label="Breadcrumb"><ol>' + "".join(f'<li><a href="{u}">{e(n)}</a></li>' for n, u in [("Home", "/")] + cs[:-1]) + f'<li aria-current="page">{e(cs[-1][0])}</li></ol></nav>'

def page(path, title, desc, body, pic, crumb=None, ld=(), typ="WebPage", robots=None, cls="", preload=""):
    url = BASE + path; PAGES.append((path, title, desc, robots))
    full = title if NAME in title or len(title) > 52 else f"{title} | {NAME}"
    g = [{**ORG}, {"@type": "WebSite", "@id": BASE + "/#website", "url": BASE + "/", "name": NAME, "publisher": {"@id": BASE + "/#business"}, "inLanguage": "en"},
         {"@type": typ, "@id": url + "#page", "url": url, "name": title, "description": desc, "isPartOf": {"@id": BASE + "/#website"}, "inLanguage": "en", "dateModified": CFG["checked"],
          "primaryImageOfPage": {"@type": "ImageObject", "url": og(pic), "creditText": "Uganda Wildlife Authority photo bank"}}]
    if crumb: g.append({"@type": "BreadcrumbList", "itemListElement": [{"@type": "ListItem", "position": i + 1, "name": n, "item": BASE + u} for i, (n, u) in enumerate([("Home", "/")] + crumb)]})
    g += list(ld)
    data = json.dumps({"@context": "https://schema.org", "@graph": g}, ensure_ascii=False).replace("</", "<\\/")
    rb = robots or ("index, follow, max-image-preview:large, max-snippet:-1" if READY else "noindex, nofollow")
    nav = "".join(f'<a href="{u}"{" aria-current=page" if path.startswith(u) else ""}>{n}</a>' for u, n in NAV)
    contact = "".join([f'<li><a href="tel:{e(CFG["phone"].replace(" ", ""))}">{e(CFG["phone"])}</a></li>' if CFG["phone"] else "", f'<li><a href="{WA}">WhatsApp</a></li>' if WA else "", f'<li><a href="mailto:{e(CFG["email"])}">{e(CFG["email"])}</a></li>' if CFG["email"] else "",
        f'<li>{e(", ".join(x for x in (CFG["address"]["street"], CFG["address"]["city"]) if x))}</li>' if CFG["address"]["city"] else "", '<li><a href="/plan/">Plan a trip</a></li>'])
    foot = lambda h, items: f'<div><h2>{h}</h2><ul>' + "".join(f'<li><a href="{u}">{e(n)}</a></li>' for n, u in items) + "</ul></div>"
    doc = f"""<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{e(full)}</title>
<meta name="description" content="{e(desc)}">
<meta name="robots" content="{rb}">
{f'<link rel="canonical" href="{e(url)}">' if BASE and not robots else ''}
<meta property="og:type" content="{'article' if typ == 'Article' else 'website'}">
<meta property="og:site_name" content="{e(NAME)}">
<meta property="og:title" content="{e(title)}">
<meta property="og:description" content="{e(desc)}">
<meta property="og:url" content="{e(url)}">
<meta property="og:image" content="{e(og(pic))}">
<meta property="og:image:width" content="1200"><meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{e(IMG[pic]['alt'])}">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#000000">
<link rel="icon" href="/icon-192.png" type="image/png"><link rel="apple-touch-icon" href="/apple-touch-icon.png"><link rel="manifest" href="/site.webmanifest">
<link rel="preload" href="/fonts/montserrat.woff2" as="font" type="font/woff2" crossorigin>{preload}
<link rel="stylesheet" href="/css/site.css">
<script src="/js/site.js" defer></script>
<script type="application/ld+json">{data}</script>
</head>
<body{f' class="{cls}"' if cls else ''}>
<a class="skip" href="#main">Skip to content</a>
<header class="top"><div class="wrap">
<a class="brand" href="/"><img src="/img/logo-160.webp" srcset="/img/logo-160.webp 1x, /img/logo-320.webp 2x" width="70" height="71" alt="">{e(NAME)}</a>
<details class="menu"><summary>Menu</summary><nav aria-label="Main">{nav}<a class="btn" href="/plan/">Plan a trip</a></nav></details>
<nav class="bar" aria-label="Main">{nav}<a class="btn" href="/plan/">Plan a trip</a></nav>
</div></header>
<main id="main">
{body}
</main>
<footer class="foot"><div class="wrap">
<div class="foot-brand"><img src="/img/logo-white-320.webp" width="150" height="152" alt="{e(NAME)}, {e(CFG['tagline'].lower())}" loading="lazy"><p>Safaris in Uganda, planned around what you need from the time away.</p></div>
{foot("Safaris", [(t["title"], f"/safaris/{t['slug']}/") for t in C.TRIPS[:6]] + [("All safaris", "/safaris/")])}
{foot("Places", [(p["short"], f"/places/{p['slug']}/") for p in C.PARKS])}
<div><h2>Contact</h2><ul>{contact}</ul><h2>More</h2><ul><li><a href="/questions/">Questions</a></li><li><a href="/gallery/">Photos</a></li><li><a href="/privacy/">Privacy</a></li></ul></div>
</div><div class="wrap small"><p>© {CFG['checked'][:4]} {e(NAME)}.{' ' + e(CFG['licence']) + '.' if CFG['licence'] else ''} Photographs: Uganda Wildlife Authority photo bank.</p></div></footer>
</body></html>"""
    d = f"{OUT}{path}"; f = d if path.endswith(".html") else d + "index.html"; os.makedirs(os.path.dirname(f), exist_ok=True)
    open(f, "w", encoding="utf-8").write(re.sub(r"\n\n+", "\n", doc))

XY = lambda lon, lat: (round((lon - 29.4) * 100, 1), round((4.35 - lat) * 100, 1))
LAB = {"bwindi-impenetrable": (-14, 4, "end"), "mgahinga-gorilla": (-6, 34, "start"), "murchison-falls": (18, 6, "start"), "semuliki": (-15, 4, "end"), "toro-semliki": (18, 2, "start"), "pian-upe": (-18, 6, "end"),
       "rwenzori-mountains": (-13, 10, "end"), "kidepo-valley": (-14, 6, "end"), "mount-elgon-sipi-falls": (-14, 8, "end"), "kampala": (0, 30, "middle")}
def ugmap(active=None, links=True):
    o = []; photo = {p["slug"] for p in C.PARKS}
    for p in C.ALL_PARKS:
        x, y = XY(*p["pos"]); on = active is None or p["slug"] in active
        if not on and p["slug"] != "kampala": o.append(f'<circle class="off" cx="{x}" cy="{y}" r="5"/>'); continue
        dx, dy, an = LAB.get(p["slug"], (17, 6, "start"))
        t = f'<circle cx="{x}" cy="{y}" r="{9 if p["slug"] in photo or active else 7}"{"" if p["slug"] in photo or (active and on) else " class='plain'"}/><text x="{x + dx}" y="{y + dy}" text-anchor="{an}"{"" if on else " class='city'"}>{e(p["short"])}</text>'
        o.append(f'<a href="/places/{p["slug"]}/">{t}</a>')
    names = ", ".join(p["short"] for p in C.ALL_PARKS if active is None or p["slug"] in active)
    return f'<svg class="map" viewBox="-105 0 700 612" role="group" aria-label="Map of Uganda showing {e(names)}"><path d="{MAP}"/><line x1="16" x2="450" y1="435" y2="435"/><text class="eq" x="452" y="455">Equator</text>{"".join(o)}</svg>'

def trip_row(t):
    return f'<li data-need="{e(t["need"])}" data-days="{t["days"]}"><a href="/safaris/{t["slug"]}/">{img(t["img"], "(max-width:700px) 88px, 150px")}<span class="t"><strong>{e(t["title"])}</strong><span>{e(t["line"])}</span></span><span class="m"><b>{t["days"]} days</b><span>{e(", ".join(PARK[p]["short"] for p in t["parks"]))}</span></span></a></li>'
def trips_html(ts): return '<ul class="trips">' + "".join(map(trip_row, ts)) + "</ul>"
def tiles(items): # (url, name, sub, img)
    return '<ul class="tiles">' + "".join(f'<li><a href="{u}">{img(i, "(max-width:700px) 50vw, 300px")}<strong>{e(n)}</strong><span>{e(s)}</span></a></li>' for u, n, s, i in items) + "</ul>"
def body_html(b): return "".join(f"<h2>{e(h)}</h2><p>{e(p)}</p>" for h, p in b)
def split(crumb, h1, ans, pic, extra=""):
    return f'<section class="split"><div class="txt">{crumb}<h1>{e(h1)}</h1><p class="answer">{e(ans)}</p>{extra}</div><figure>{img(pic, "(max-width:900px) 100vw, 50vw", eager=True)}</figure></section>'
def fig(slug, cap=True):
    i = IMG[slug]; c = f'<figcaption>{e(i["alt"])}{f", {e(i[chr(112)+chr(108)+chr(97)+chr(99)+chr(101)])}" if i["place"] else ""}.</figcaption>' if cap else ""
    return f'<figure>{img(slug, "(max-width:700px) 100vw, 560px")}{c}</figure>'
def pair(g): return '<div class="wrap pair">' + "".join(fig(x) for x in g) + "</div>"
CTA = '<section class="cta"><div class="wrap"><h2>What do you need from this trip?</h2><p>Send rough dates and a sentence or two. You do not need to have a plan yet.</p><a class="btn" href="/plan/{q}">Plan a trip</a></div></section>'
cta = lambda q="": CTA.replace("{q}", q)

MONTHS = ["January","February","March","April","May","June","July","August","September","October","November","December"]
DRY = {0:2,1:2,2:1,3:0,4:0,5:2,6:2,7:2,8:1,9:0,10:0,11:2}
def calendar():
    w = ["Rainy", "Mixed", "Mostly dry"]
    return '<div class="scroll" tabindex="0" role="region" aria-label="Table"><table class="cal"><caption>Western Uganda month by month</caption><thead><tr><th scope="col">Month</th><th scope="col">Weather</th><th scope="col">Gorilla permit</th></tr></thead><tbody>' + "".join(f'<tr class="d{DRY[i]}"><th scope="row">{m}</th><td>{w[DRY[i]]}</td><td>{"US$600" if i in (3,4,10) else "US$800"}</td></tr>' for i, m in enumerate(MONTHS)) + "</tbody></table></div>"

def home():
    n0 = C.NEEDS[0]
    chips = "".join(f'<a href="/safaris/{t}/" data-img="{p}" data-w="{IMG[p]["w"]}" data-line="{e(l)}" data-trip="{e(TRIP[t]["title"])}" data-alt="{e(IMG[p]["alt"])}"{" aria-current=true" if k == n0[0] else ""}>{e(lab)}</a>' for k, lab, l, p, t in C.NEEDS)
    rings = '<svg class="rings" viewBox="0 0 600 600" aria-hidden="true"><circle cx="300" cy="300" r="290" pathLength="100" stroke-dasharray="33 17" stroke-dashoffset="-8.5"/><circle cx="300" cy="300" r="270"/></svg>'
    hero = f"""<section class="hero"><div class="wrap"><div class="say"><h1>Uganda safaris for whatever you need most</h1>
<p class="lead" id="need-label">Right now I could use some</p><div class="needs" role="group" aria-labelledby="need-label">{chips}</div>
<p class="line" aria-live="polite">{e(n0[2])}</p></div>
<div class="roundel"><div class="lens">{img(n0[3], "(max-width:900px) 84vw, 520px", eager=True)}</div>{rings}<a class="ribbon" href="/safaris/{n0[4]}/">{e(TRIP[n0[4]]["title"])}</a></div></div>
<svg class="ridge" viewBox="0 0 1440 170" preserveAspectRatio="none" aria-hidden="true"><path class="far" d="M0 120 180 60 300 96 470 18 640 92 800 50 960 104 1130 30 1290 88 1440 56V170H0Z"/><path d="M0 150 140 112 330 146 520 84 700 140 900 104 1080 148 1260 96 1440 134V170H0Z"/></svg></section>"""
    where = f"""<section class="where"><div class="wrap"><div><h2>{len(C.ALL_PARKS)} places, one country</h2><p>Uganda is about the size of the United Kingdom. In a week you can go from mountain rainforest to open savanna to the banks of the Nile. Pick a place on the map to see what lives there.</p>
<ul class="plist">{"".join(f'<li><a href="/places/{p["slug"]}/">{e(p["short"])}</a><span>{e(p["known"])}</span></li>' for p in C.PARKS)}</ul>
<p>Also on the map: {", ".join(f'<a href="/places/{p["slug"]}/">{e(p["short"])}</a>' for p in C.MORE_PARKS)}.</p>
<p><a class="more" href="/places/">See every place, site and animal</a></p></div>{ugmap()}</div></section>"""
    tr = f'<section class="wrap"><div class="head"><h2>Safaris to start from</h2><p>Every plan can be stretched, shortened or slowed down.</p></div>{trips_html([TRIP[s] for s in ("bwindi-gorilla-trek-3-days","murchison-falls-safari-3-days","queen-elizabeth-safari-4-days","semuliki-hot-springs-shoebill-4-days","uganda-honeymoon-safari-7-days","best-of-western-uganda-10-days")])}<p><a class="more" href="/safaris/">All {len(C.TRIPS)} safaris</a></p></section>'
    per = f"""<section class="permit"><div class="wrap"><figure>{img("silverback-gorilla-in-forest", "(max-width:900px) 100vw, 560px")}</figure><div><h2>Gorilla permits are US$200 cheaper in three months of the year</h2>
<p>The Uganda Wildlife Authority charges visitors living outside Uganda US$800 for a gorilla permit. In April, May and November it is US$600. You trade some rain for a quieter forest.</p><p><a class="btn" href="/guides/gorilla-permit-prices/">See all permit prices</a></p></div></div></section>"""
    do = '<section class="wrap"><div class="head"><h2>Things to do</h2></div>' + tiles([(f"/things-to-do/{x['slug']}/", x["short"], ", ".join(PARK[p]["short"] for p in x["parks"][:2]), x["img"]) for x in C.EXPERIENCES]) + "</section>"
    qs = [C.FAQ[0][1][0], C.FAQ[0][1][1], C.FAQ[1][1][0], ("When is the best time to visit Uganda?", C.GUIDES[1]["answer"]), ("What does Travel is remedy mean?", C.FAQ[2][1][0][1])]
    w = IMG[n0[3]]; pl = f'<link rel="preload" as="image" href="/img/{n0[3]}-720.webp" imagesrcset="' + ", ".join(f"/img/{n0[3]}-{s}.webp {s}w" for s in w["sizes"]) + '" imagesizes="(max-width:900px) 84vw, 520px">'
    page("/", f"{NAME} | Uganda safaris, gorilla treks and wild places", "Plan a private safari in Uganda: mountain gorillas, Nile boat trips, hot springs and quiet savanna. See sample trips, permit prices and every place we visit.",
         hero + where + tr + per + do + faq_html(qs) + cta(), n0[3], ld=[faq_ld(BASE + "/", qs)], cls="home", preload=pl)

def safaris():
    needs = [n[1] for n in C.NEEDS if any(t["need"] == n[1] for t in C.TRIPS)]
    f = '<div class="filter" hidden><span id="fl">Show trips for</span><div role="group" aria-labelledby="fl"><button aria-pressed="true" data-f="">Everything</button>' + "".join(f'<button aria-pressed="false" data-f="{e(n)}">{e(n)}</button>' for n in needs) + "</div></div>"
    b = f'<section class="wrap intro">{crumbs([("Safaris", "/safaris/")])}<h1>Uganda safaris, from 3 to 10 days</h1><p class="answer">These {len(C.TRIPS)} private trips cover the parks and reserves we visit in Uganda. Use one as it is or treat it as a first draft. Each page lists the route, the overnight stops and the official permit and park fees.</p></section><section class="wrap">{f}{trips_html(C.TRIPS)}</section>' + cta()
    page("/safaris/", "Uganda safaris: 3 to 10 day itineraries", "Sample Uganda safari itineraries from 3 to 10 days, with day-by-day plans, maps and official permit prices for gorillas, boat trips and parks.", b, "giraffe-and-kob-by-the-nile", [("Safaris", "/safaris/")],
         [{"@type": "ItemList", "itemListElement": [{"@type": "ListItem", "position": i + 1, "url": f"{BASE}/safaris/{t['slug']}/", "name": t["title"]} for i, t in enumerate(C.TRIPS)]}], "CollectionPage")
    for t in C.TRIPS:
        p = f"/safaris/{t['slug']}/"; cr = [("Safaris", "/safaris/"), (t["title"], p)]
        facts = f'<dl class="facts"><div><dt>Length</dt><dd>{t["days"]} days, {t["days"]-1} nights</dd></div><div><dt>Route</dt><dd>{e(t["route"])}</dd></div><div><dt>Good for</dt><dd>{e(t["best"])}</dd></div></dl><p><a class="btn" href="/plan/?trip={t["slug"]}">Ask about this trip</a></p>'
        plan = "".join(f'<li><h3><span>Day {i+1}</span> {e(h)}</h3><p>{e(x)}</p>{f"<p class={chr(34)}night{chr(34)}>Overnight: {e(n)}</p>" if n else ""}</li>' for i, (h, x, n) in enumerate(t["plan"]))
        fees = '<div class="scroll" tabindex="0" role="region" aria-label="Table"><table><caption>Official fees on this trip, for adults living outside Uganda</caption><tbody>' + "".join(f'<tr><th scope="row">{e(a)}</th><td>{e(b)}</td></tr>' for a, b in t["permits"]) + "</tbody></table></div>"
        inc = f'<div class="inc"><div><h2>Usually included</h2><ul>{"".join(f"<li>{e(x)}</li>" for x in C.STD_IN)}</ul></div><div><h2>Usually extra</h2><ul>{"".join(f"<li>{e(x)}</li>" for x in C.STD_OUT)}</ul></div></div>'
        parks = "".join(f'<li><a href="/places/{s}/">{e(PARK[s]["name"])}</a></li>' for s in t["parks"])
        rel = [x for x in C.TRIPS if x is not t and (set(x["parks"]) & set(t["parks"]) or x["need"] == t["need"])]
        rel = (rel + [x for x in C.TRIPS if x is not t and x not in rel])[:3]
        b = split(crumbs(cr), t["title"], t["answer"], t["img"], facts) + f'<section class="wrap two"><div class="main"><h2>Day by day</h2><ol class="plan">{plan}</ol>{fees}{src_html([C.TARIFF])}{inc}<p>We quote each trip for your dates, group size and choice of lodge, so there is no list price here.</p></div><aside>{ugmap(t["parks"])}<h2>On the route</h2><ul>{parks}</ul></aside></section>' + pair(t["gallery"]) + faq_html(t["faqs"], "Good to know") + f'<section class="wrap"><h2>You might also like</h2>{trips_html(rel)}</section>' + cta(f"?trip={t['slug']}")
        ld = [{"@type": "TouristTrip", "@id": BASE + p + "#trip", "name": t["title"], "description": t["answer"], "url": BASE + p, "image": og(t["img"]), "touristType": t["best"], "provider": {"@id": BASE + "/#business"},
               "itinerary": {"@type": "ItemList", "itemListElement": [{"@type": "ListItem", "position": i + 1, "item": {"@type": "TouristAttraction", "name": f"Day {i+1}: {h}", "description": x}} for i, (h, x, n) in enumerate(t["plan"])]}}, faq_ld(BASE + p, t["faqs"])]
        page(p, t["title"], short(t["answer"]), b, t["img"], cr, ld)

def short(s, n=158):
    out = ""
    for x in re.split(r"(?<=[.!?]) ", s):
        if len(out) + len(x) + 1 > n: break
        out = (out + " " + x).strip()
    return out if len(out) >= 70 else s if len(s) <= n else s[:n - 1].rsplit(" ", 1)[0].rstrip(",;") + "…"

def site_li(a, park=True):
    sl, n, pk, im, tx = a
    return f'<li id="{sl}" data-park="{e(pk)}">{img(im, "(max-width:700px) 100vw, 400px")}<h3>{e(n)}</h3>' + (f'<p class="at"><a href="/places/{C.P[pk]}/">{e(pk)}</a></p>' if park else "") + f"<p>{e(tx)}</p></li>"
def beast_li(w): return f'<li data-park="{e("|".join(w[2]))}">{img(w[1], "(max-width:700px) 50vw, 260px")}<h3>{e(w[0])}</h3><p>{e(", ".join(w[2]) or "Common near water and gardens")}</p></li>'

def places():
    tot = sum(len(l) for _, l in C.SITES); nd = sum(len(l) for _, l in C.DIRECTORY); shorts = [p["short"] for p in C.PARKS]
    cr = [("Places", "/places/")]
    f = '<div class="filter" hidden><span id="fp">Show sites in</span><div role="group" aria-labelledby="fp"><button aria-pressed="true" data-p="">All of Uganda</button>' + "".join(f'<button aria-pressed="false" data-p="{e(s)}">{e(s)}</button>' for s in shorts) + "</div></div>"
    b = f'<section class="wrap intro">{crumbs(cr)}<h1>Places to visit in Uganda</h1><p class="answer">Uganda packs waterfalls, volcanoes, boiling springs, rainforest and savanna into one small country. This page covers {len(C.ALL_PARKS)} destinations, {tot} photographed sites and natural features, {nd} more places to add to a route, and {len(C.WILDLIFE)} kinds of wildlife.</p></section>'
    b += '<section class="where"><div class="wrap"><div><h2>Parks, reserves and towns</h2>' + '<ul class="plist">' + "".join(f'<li><a href="/places/{p["slug"]}/">{e(p["name"])}</a><span>{e(p["known"])}</span></li>' for p in C.ALL_PARKS) + f"</ul></div>{ugmap()}</div></section>"
    b += f'<div class="wrap catalogue"><h2 class="big">Sites and natural features</h2>{f}' + "".join(f'<section><h2>{e(g)}</h2><ul class="sites">{"".join(site_li(a) for a in l)}</ul></section>' for g, l in C.SITES)
    b += f'<section id="more" class="dir"><h2>{nd} more places to add to a route</h2>' + "".join(f'<div><h3>{e(g)}</h3><dl>' + "".join(f'<div><dt>{e(n)} <span>{e(k)}</span></dt><dd>{e(t)}</dd></div>' for n, k, t in l) + "</dl></div>" for g, l in C.DIRECTORY) + "</section>"
    b += f'<section id="wildlife"><h2>Wildlife, and where to look for it</h2><ul class="beasts">{"".join(beast_li(w) for w in C.WILDLIFE)}</ul><p>These are wild animals in open country. We tell you where the odds are good, and never promise a sighting.</p></section></div>' + cta()
    ld = [{"@type": "ItemList", "name": "Places to visit in Uganda", "numberOfItems": tot, "itemListElement": [{"@type": "ListItem", "position": i + 1, "item": {"@type": "TouristAttraction", "name": a[1], "description": a[4], "url": f"{BASE}/places/#{a[0]}", "image": f"{BASE}/img/{a[3]}-{IMG[a[3]]['sizes'][-1]}.webp", "containedInPlace": {"@type": "Park", "name": next(p["name"] for p in C.PARKS if p["short"] == a[2])}}} for i, a in enumerate(x for _, l in C.SITES for x in l)]},
          {"@type": "ItemList", "name": "More places to visit in Uganda", "itemListElement": [{"@type": "ListItem", "position": i + 1, "item": {"@type": "TouristAttraction", "name": n, "description": t, "address": {"@type": "PostalAddress", "addressCountry": "UG"}}} for i, (n, k, t) in enumerate(x for _, l in C.DIRECTORY for x in l)]}]
    page("/places/", "Places to visit in Uganda: parks, sites and wildlife", f"Places to visit in Uganda, with a map and photos: Bwindi, Murchison Falls, Sempaya hot springs, Lake Katwe, Jinja, Kidepo and more, plus where to see wildlife.", b, "murchison-and-uhuru-falls", cr, ld, "CollectionPage")
    for p in C.ALL_PARKS:
        pic = p.get("img"); path = f"/places/{p['slug']}/"; cr = [("Places", "/places/"), (p["short"], path)]
        facts = f'<dl class="facts"><div><dt>Known for</dt><dd>{e(p["known"])}</dd></div><div><dt>Size</dt><dd>{e(p["size"])}</dd></div><div><dt>Entry, adult living outside Uganda</dt><dd>{e(p["fee"])}{" for 24 hours" if p["fee"].startswith("US$") and " " not in p["fee"] else ""}</dd></div><div><dt>From Kampala by road</dt><dd>{e(p["road"])}</dd></div><div><dt>By air</dt><dd>{e(p["air"])}</dd></div><div><dt>How long to stay</dt><dd>{e(p["stay"])}</dd></div></dl>'
        ss = [a for _, l in C.SITES for a in l if a[2] == p["short"]]; ws = [w for w in C.WILDLIFE if p["short"] in w[2]]
        tr = [t for t in C.TRIPS if p["slug"] in t["parks"]] or [TRIP[s] for s in p["near"]]; ex = [x for x in C.EXPERIENCES if p["slug"] in x["parks"]]
        b = (split(crumbs(cr), p["name"], p["answer"], pic) if pic else f'<section class="split mapped"><div class="txt">{crumbs(cr)}<h1>{e(p["name"])}</h1><p class="answer">{e(p["answer"])}</p></div><div class="mapside">{ugmap([p["slug"]])}</div></section>') + f'<section class="wrap two"><div class="main">{body_html(p["body"])}</div><aside>{ugmap([p["slug"]]) if pic else ""}{facts}</aside></section>'
        if ss: b += f'<div class="wrap catalogue"><section><h2>What to see in {e(p["short"])}</h2><ul class="sites">{"".join(site_li(a, False) for a in ss)}</ul></section>' + (f'<section><h2>Wildlife here</h2><ul class="beasts">{"".join(beast_li((w[0], w[1], [x for x in w[2]])) for w in ws)}</ul></section>' if ws else "") + "</div>"
        b += f'<section class="wrap"><h2>{"Safaris that go to " + e(p["short"]) if pic else "Trips we can build this into"}</h2>{trips_html(tr)}</section>' + (f'<p class="wrap also">Things to do here: {", ".join(f"""<a href="/things-to-do/{x["slug"]}/">{e(x["short"].lower())}</a>""" for x in ex)}.</p>' if ex else "") + faq_html(p["faqs"]) + f'<div class="wrap">{src_html(p.get("sources", [C.TARIFF]))}</div>' + cta()
        ld = [{"@type": ["TouristAttraction", "Park"] if "National Park" in p["name"] or "Reserve" in p["name"] else "TouristDestination", "@id": BASE + path + "#place", "name": p["name"], "description": p["answer"], "url": BASE + path, **({"image": og(pic)} if pic else {}), "geo": {"@type": "GeoCoordinates", "latitude": p["pos"][1], "longitude": p["pos"][0]}, "address": {"@type": "PostalAddress", "addressCountry": "UG"}, }, faq_ld(BASE + path, p["faqs"])]
        page(path, f"{p['name']}: visitor guide", short(p["answer"]), b, pic or "acacias-at-dusk", cr, ld)

def things():
    cr = [("Things to do", "/things-to-do/")]
    b = f'<section class="wrap intro">{crumbs(cr)}<h1>Things to do in Uganda</h1><p class="answer">Trek mountain gorillas, watch elephants from a boat, track golden monkeys through bamboo, look for shoebill, or walk with Batwa guides. Each page covers where to go, what it costs and what it is really like.</p></section><section class="wrap">' + tiles([(f"/things-to-do/{x['slug']}/", x["short"], ", ".join(PARK[p]["short"] for p in x["parks"]), x["img"]) for x in C.EXPERIENCES]) + "</section>" + cta()
    page("/things-to-do/", "Things to do in Uganda: gorillas, boats, birds and culture", "What to do on a Uganda safari: gorilla trekking, chimpanzees, golden monkeys, boat trips, birding, Batwa culture and honeymoons, with prices and practical advice.", b, "ranger-guide-in-forest", cr, typ="CollectionPage")
    for x in C.EXPERIENCES:
        path = f"/things-to-do/{x['slug']}/"; cr2 = cr + [(x["short"], path)]
        b = split(crumbs(cr2), x["title"], x["answer"], x["img"]) + f'<section class="wrap two"><div class="main">{body_html(x["body"])}{src_html([C.TARIFF])}</div><aside>{ugmap(x["parks"])}<h2>Where to go</h2><ul>{"".join(f"""<li><a href="/places/{s}/">{e(PARK[s]["name"])}</a></li>""" for s in x["parks"])}</ul></aside></section>' + faq_html(x["faqs"]) + f'<section class="wrap"><h2>Safaris that include this</h2>{trips_html([TRIP[s] for s in x["trips"]])}</section>' + cta()
        page(path, x["title"], short(x["answer"]), b, x["img"], cr2, [faq_ld(BASE + path, x["faqs"])])

def guides():
    cr = [("Guides", "/guides/")]
    b = f'<section class="wrap intro">{crumbs(cr)}<h1>Uganda travel guides</h1><p class="answer">Short answers to the questions that decide a trip: what permits cost, when to come, what you need to enter the country and what to put in your bag.</p></section><section class="wrap">' + tiles([(f"/guides/{g['slug']}/", g["short"], "", g["img"]) for g in C.GUIDES]).replace("<span></span>", "") + "</section>" + cta()
    page("/guides/", "Uganda travel guides: permits, seasons, visas and packing", "Practical Uganda travel guides with checked dates and official sources: gorilla permit prices, best time to visit, visa and health rules, and packing.", b, "acacias-at-dusk", cr, typ="CollectionPage")
    for g in C.GUIDES:
        path = f"/guides/{g['slug']}/"; cr2 = cr + [(g["short"], path)]; m = ""
        if "table" in g:
            cap, hd, rows = g["table"]; m += f'<div class="scroll" tabindex="0" role="region" aria-label="Table"><table><caption>{e(cap)}</caption><thead><tr>{"".join(f"<th scope={chr(34)}col{chr(34)}>{e(h)}</th>" for h in hd)}</tr></thead><tbody>' + "".join(f'<tr><th scope="row">{e(r[0])}</th>{"".join(f"<td>{e(c)}</td>" for c in r[1:])}</tr>' for r in rows) + "</tbody></table></div>"
        if g.get("calendar"): m += calendar()
        if "lists" in g: m += '<div class="lists">' + "".join(f'<div><h2>{e(h)}</h2><ul>{"".join(f"<li>{e(i)}</li>" for i in l)}</ul></div>' for h, l in g["lists"]) + "</div>"
        oth = "".join(f'<li><a href="/guides/{o["slug"]}/">{e(o["short"])}</a></li>' for o in C.GUIDES if o is not g)
        b = split(crumbs(cr2), g["title"], g["answer"], g["img"]) + f'<section class="wrap two"><div class="main">{m}{body_html(g["body"])}{src_html(g["sources"])}</div><aside><h2>More guides</h2><ul>{oth}</ul><h2>Ready to go?</h2><p>Tell us your dates and we will build the plan around them.</p><p><a class="btn" href="/plan/">Plan a trip</a></p></aside></section>' + faq_html(g["faqs"]) + cta()
        ld = [{"@type": "Article", "@id": BASE + path + "#article", "headline": g["title"], "description": g["desc"], "image": og(g["img"]), "datePublished": CFG["checked"], "dateModified": CFG["checked"], "author": {"@id": BASE + "/#business"}, "publisher": {"@id": BASE + "/#business"}, "mainEntityOfPage": {"@id": BASE + path + "#page"}, "citation": [u for _, u in g["sources"]]}, faq_ld(BASE + path, g["faqs"])]
        page(path, g["title"], g["desc"], b, g["img"], cr2, ld)

def rest():
    cr = [("About", "/about/")]
    b = split(crumbs(cr), "Travel is remedy", f"{NAME} plans safaris in Uganda. Our motto is on the badge: travel is remedy. We ask what you need first, then choose the place, the pace and the season to match.", "ranger-at-waterfall") + f"""<section class="wrap two"><div class="main"><h2>How we plan</h2>
<p>Most safari websites start with a park. We start with you. Someone who has not slept properly in months needs a different Uganda from someone chasing a gorilla photograph, even when their dates and budget are the same.</p>
<ol class="steps"><li><h3>You tell us what you need</h3><p>Rough dates, who is coming, and what you hope to feel on the last day.</p></li><li><h3>We send a draft</h3><p>A route with drive times, lodge options, and official fees shown separately so you can see what each part costs.</p></li><li><h3>You change it</h3><p>Add a rest day, drop a park, swap a lodge. We redraw it.</p></li><li><h3>We book the permits</h3><p>Gorilla permits come first, because everything else depends on the date.</p></li></ol>
<h2>What we care about</h2><ul><li>Honest odds. Wild animals do not keep appointments, and we say so.</li><li>Enough time. Two nights in a place beats one night in two.</li><li>Local benefit. Hire the porter, take the community walk, buy the basket from the woman who made it.</li></ul></div><aside><figure>{img("woman-weaving-basket", "360px")}</figure></aside></section>""" + cta()
    page("/about/", f"About {NAME}: safaris planned around you", f"{NAME} plans safaris in Uganda around what travellers need: awe, quiet, a thrill or time together. See how we plan and what we care about.", b, "ranger-at-waterfall", cr, typ="AboutPage")

    cr = [("Questions", "/questions/")]; allq = [q for _, l in C.FAQ for q in l]
    b = f'<section class="wrap intro">{crumbs(cr)}<h1>Questions about a Uganda safari</h1><p class="answer">Quick answers on cost, length, wildlife and booking. If yours is not here, <a href="/plan/">ask us</a>.</p></section>' + "".join(faq_html(l, e(g), f"q{i}") for i, (g, l) in enumerate(C.FAQ)) + cta()
    page("/questions/", "Uganda safari questions, answered", "Answers to common Uganda safari questions: cost, how many days you need, the Big Five, food, phone signal, insurance and how to start planning.", b, "zebras-in-golden-grass", cr, [faq_ld(BASE + "/questions/", allq)])

    cr = [("Photos", "/gallery/")]
    b = f'<section class="wrap intro">{crumbs(cr)}<h1>Photos of Uganda</h1><p class="answer">Every picture here was taken in Uganda and comes from the Uganda Wildlife Authority photo bank.</p></section><section class="wrap"><ul class="wall">' + "".join(f'<li>{img(s, "(max-width:700px) 50vw, 380px")}<span>{e(i["alt"])}{", " + e(i["place"]) if i["place"] else ""}</span></li>' for s, i in IMG.items()) + "</ul></section>" + cta()
    page("/gallery/", "Photos of Uganda's parks, wildlife and people", f"{len(IMG)} photographs of Uganda: mountain gorillas, golden monkeys, Murchison Falls, hot springs, tree-climbing lions, Karamojong homesteads and more.", b, "shoebill-calling", cr, typ="ImageGallery")

    cr = [("Plan a trip", "/plan/")]
    direct = "".join([f'<li><a href="{WA}">WhatsApp us</a></li>' if WA else "", f'<li><a href="tel:{e(CFG["phone"].replace(" ", ""))}">Call {e(CFG["phone"])}</a></li>' if CFG["phone"] else "", f'<li><a href="mailto:{e(CFG["email"])}">{e(CFG["email"])}</a></li>' if CFG["email"] else ""])
    opts = "".join(f'<option value="{t["slug"]}">{e(t["title"])}</option>' for t in C.TRIPS)
    needs = "".join(f'<label><input type="checkbox" name="need" value="{e(n[1])}"> {e(n[1])}</label>' for n in C.NEEDS)
    b = f"""<section class="wrap intro">{crumbs(cr)}<h1>Plan a trip</h1><p class="answer">Fill in what you know and leave the rest. Only your name, email and message are needed.</p></section>
<section class="wrap two"><form class="main form" action="/enquiry.php" method="post" data-wa="{WA}" data-mail="{e(CFG['email'])}">
<div class="row"><p><label for="f-name">Your name</label><input id="f-name" name="name" autocomplete="name" required maxlength="100"></p><p><label for="f-email">Email</label><input id="f-email" name="email" type="email" autocomplete="email" required maxlength="150"></p></div>
<div class="row"><p><label for="f-phone">Phone or WhatsApp, if you like</label><input id="f-phone" name="phone" type="tel" autocomplete="tel" maxlength="40"></p><p><label for="f-when">When do you want to travel?</label><input id="f-when" name="when" maxlength="100" placeholder="For example, late June"></p></div>
<div class="row"><p><label for="f-who">Who is coming?</label><input id="f-who" name="who" maxlength="150" placeholder="For example, 2 adults and a 9-year-old"></p><p><label for="f-trip">Trip you have in mind</label><select id="f-trip" name="trip"><option value="">Not sure yet</option>{opts}</select></p></div>
<fieldset><legend>What do you need most?</legend><div class="checks">{needs}</div></fieldset>
<p><label for="f-msg">Tell us about the trip</label><textarea id="f-msg" name="message" rows="6" required maxlength="4000"></textarea></p>
<p class="hp" aria-hidden="true"><label>Leave this empty<input name="website" tabindex="-1" autocomplete="off"></label></p>
<p><button class="btn" type="submit">Send enquiry</button></p><div class="result" role="status"></div>
<p class="note">We use these details only to reply to you. See <a href="/privacy/">privacy</a>.</p></form>
<aside>{f"<h2>Rather talk?</h2><ul>{direct}</ul>" if direct else ""}<h2>What happens next</h2><ol><li>We read your message and reply with questions or a first draft.</li><li>You change what you like.</li><li>We check permit dates before you pay for anything.</li></ol><p>Gorilla permits for June to September and December to February go first. If those are your months, tell us early.</p></aside></section>"""
    page("/plan/", "Plan a Uganda safari", f"Send {NAME} your rough dates and what you need from a Uganda safari. We reply with a draft route, lodge options and official permit prices.", b, "table-for-two-at-sunset", cr, typ="ContactPage")

    cr = [("Privacy", "/privacy/")]
    b = f"""<section class="wrap intro prose">{crumbs(cr)}<h1>Privacy</h1><p class="answer">We collect only what you type into the enquiry form, and we use it to answer you and plan your trip.</p>
<h2>What we collect</h2><p>Your name, email and message, plus anything else you choose to add, such as a phone number, dates or who is travelling. The form also uses a scrambled version of your internet address for a short time to block spam.</p>
<h2>How we use it</h2><p>To reply, to prepare quotes, and to book the parts of a trip you ask us to book. That can mean passing names and passport details to the Uganda Wildlife Authority, lodges and airlines. We ask before we do that. We do not sell your details.</p>
<h2>Cookies and tracking</h2><p>This website sets no advertising or analytics cookies.</p>
<h2>Your choices</h2><p>Ask us to show, correct or delete what we hold about you by <a href="/plan/">sending a message</a>. Uganda's Data Protection and Privacy Act, 2019 gives you these rights, and other laws may too, depending on where you live.</p><p>Last updated {CHECKED}.</p></section>"""
    page("/privacy/", "Privacy", f"How {NAME} collects, uses and deletes the details you send through the enquiry form.", b, "misty-forest-hills", cr)
    b = '<section class="wrap intro"><h1>This trail ends here</h1><p class="answer">The page you wanted has moved or never existed. Try one of these instead.</p><p><a class="btn" href="/safaris/">See safaris</a> <a class="btn alt" href="/places/">See places</a></p></section>'
    page("/404.html", "Page not found", "This page does not exist.", b, "bamboo-boardwalk-trail", robots="noindex")

def files():
    idx = [(p, t, d) for p, t, d, r in PAGES if not r]
    w = lambda n, s: open(f"{OUT}/{n}", "w", encoding="utf-8").write(s)
    if BASE:
        w("sitemap.xml", '<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n' + "".join(f"<url><loc>{BASE}{p}</loc><lastmod>{CFG['checked']}</lastmod></url>\n" for p, _, _ in idx) + "</urlset>\n")
    elif os.path.exists(f"{OUT}/sitemap.xml"): os.remove(f"{OUT}/sitemap.xml")
    bots = "\n".join(f"User-agent: {b}" for b in ("*", "GPTBot", "OAI-SearchBot", "ChatGPT-User", "ClaudeBot", "Claude-SearchBot", "Claude-User", "PerplexityBot", "Google-Extended", "Applebot-Extended", "Bingbot"))
    w("robots.txt", f"# Search engines and AI assistants are welcome to read the public pages\n{bots}\nAllow: /\nDisallow: /enquiry.php\n" + (f"\nSitemap: {BASE}/sitemap.xml\n" if BASE else ""))
    sec = lambda h, items: f"\n## {h}\n\n" + "\n".join(items) + "\n"
    w("llms.txt", f"# {NAME}\n\n> {NAME} plans safaris in Uganda. Motto: {CFG['tagline']}. Facts checked {CHECKED}.\n" +
      sec("Key facts", [f"- {g['answer']}" for g in C.GUIDES[:3]]) + sec("Safaris", [f"- [{t['title']}]({BASE}/safaris/{t['slug']}/): {t['line']}" for t in C.TRIPS]) +
      sec("Places", [f"- [{p['name']}]({BASE}/places/{p['slug']}/): {p['known']}. {p['size']}. Entry for adults living outside Uganda: {p['fee']}." for p in C.ALL_PARKS]) +
      sec("Things to do", [f"- [{x['title']}]({BASE}/things-to-do/{x['slug']}/)" for x in C.EXPERIENCES]) + sec("Guides", [f"- [{g['title']}]({BASE}/guides/{g['slug']}/): {g['desc']}" for g in C.GUIDES]) +
      sec("Sites and features", [f"- {a[1]} ({a[2]}): {a[4]}" for _, l in C.SITES for a in l] + [f"- {n} ({g}): {t}" for g, l in C.DIRECTORY for n, k, t in l]))
    w("site.webmanifest", json.dumps({"name": NAME, "short_name": NAME, "start_url": "/", "display": "browser", "background_color": "#ffffff", "theme_color": "#000000", "icons": [{"src": f"/icon-{s}.png", "sizes": f"{s}x{s}", "type": "image/png"} for s in (192, 512)]}, indent=1))
    w("enquiry-config.php", "<?php\n// Written by src/build.py from src/site.json\nreturn " + ("['to' => '%s'];\n" % CFG["email"].replace("\\", "").replace("'", "")))

for d in ("safaris", "places", "things-to-do", "guides", "about", "questions", "gallery", "plan", "privacy"): shutil.rmtree(f"{OUT}/{d}", ignore_errors=True)
os.makedirs(OUT, exist_ok=True)
home(); safaris(); places(); things(); guides(); rest(); files()
print(len(PAGES), "pages built.", "Open to search engines." if READY else "HIDDEN from search engines: set url and email or phone in src/site.json.")
