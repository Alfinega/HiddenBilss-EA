"""Export chosen photo-bank files to responsive WebP and write src/images.json.
Usage: python3 tools/images.py <photo-bank-folder>   (the originals are not in the repo)"""
import json, os, sys
from PIL import Image, ImageOps
HERE = os.path.dirname(os.path.abspath(__file__)); ROOT = os.path.dirname(HERE)
picks = json.load(open(f"{HERE}/picks.json")); out = {}
for slug, (file, alt, place) in picks.items():
    im = ImageOps.exif_transpose(Image.open(os.path.join(sys.argv[1], file))).convert("RGB")
    w, h = im.size; sizes = [s for s in (400, 720) if s < w] + [w]
    for s in sizes:
        r = im if s == w else im.resize((s, round(h * s / w)), Image.LANCZOS)
        r.save(f"{ROOT}/public/img/{slug}-{s}.webp", quality=78 if s < w else 80, method=5)
    out[slug] = {"w": w, "h": h, "sizes": sizes, "alt": alt, "place": place, "source": file}
json.dump(out, open(f"{ROOT}/src/images.json", "w"), indent=1, ensure_ascii=False)
print(len(out), "photos")
