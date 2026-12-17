"""Find openly licensed photo candidates for each catalogue product.

Sources: Wikimedia Commons API and the Openverse API (aggregates Flickr and other CC
collections). Only licences that allow commercial reuse are kept:
CC0, Public Domain / PDM, CC BY, CC BY-SA. NC and ND licences are rejected.

Writes tools/catalogue/candidates.json: {slug: [candidate, ...]} for manual review.
Usage: python tools/catalogue/find_images.py [--only slug1,slug2] [--query-override slug=query]
"""
import json, re, sys, time, html
from pathlib import Path
import requests

sys.path.insert(0, str(Path(__file__).parent))
from products import P  # noqa: E402

UA = {"User-Agent": "CatalogueImageResearch/1.0 (open-licence product photo research; contact via project owner)"}
OUT = Path(__file__).parent / "candidates.json"
OK_LIC = re.compile(r"^(cc0|public domain|pdm|cc by(-sa)?( \d\.\d)?( [a-z]+)?|cc-by(-sa)?-\d\.\d.*)$", re.I)


def slugify(t):
    return re.sub(r"[^a-z0-9]+", "-", t.lower()).strip("-")


def strip(s):
    return html.unescape(re.sub(r"<[^>]+>", "", s or "")).strip()


def get(url, params):
    for attempt in range(6):
        r = requests.get(url, headers=UA, timeout=30, params=params)
        if r.status_code == 429 or r.status_code >= 500:
            time.sleep(10 * (attempt + 1))
            continue
        return r
    raise RuntimeError("rate limited: " + url)


def commons(q, limit=8):
    r = get("https://commons.wikimedia.org/w/api.php", {
        "action": "query", "generator": "search", "gsrsearch": f"{q} filetype:bitmap", "gsrnamespace": 6,
        "gsrlimit": limit, "prop": "imageinfo", "iiprop": "url|size|extmetadata|mime", "iiurlwidth": 1600,
        "iiextmetadatafilter": "LicenseShortName|Artist|UsageTerms|LicenseUrl", "format": "json"})
    out = []
    for p in (r.json().get("query", {}).get("pages", {}) or {}).values():
        ii = p["imageinfo"][0]
        m = ii.get("extmetadata", {})
        lic = strip(m.get("LicenseShortName", {}).get("value", ""))
        if not OK_LIC.match(lic) or ii.get("mime") not in ("image/jpeg", "image/png", "image/webp"):
            continue
        if min(ii["width"], ii["height"]) < 450:
            continue
        out.append({"src": "commons", "title": p["title"], "w": ii["width"], "h": ii["height"], "license": lic,
                    "license_url": strip(m.get("LicenseUrl", {}).get("value", "")),
                    "artist": strip(m.get("Artist", {}).get("value", ""))[:120],
                    "url": ii.get("thumburl") or ii["url"], "page": ii["descriptionurl"], "idx": p.get("index", 99)})
    return sorted(out, key=lambda c: c["idx"])


def openverse(q, limit=8):
    try:
        r = get("https://api.openverse.org/v1/images/", {
            "q": q, "license_type": "commercial", "page_size": limit, "mature": "false"})
        res = r.json().get("results", [])
    except Exception as ex:  # rate limits etc.
        print("  openverse error", ex)
        return []
    out = []
    for i in res:
        lic = (i.get("license") or "").lower()
        if lic not in ("by", "by-sa", "cc0", "pdm"):
            continue
        w, h = i.get("width") or 0, i.get("height") or 0
        if w and h and min(w, h) < 450:
            continue
        out.append({"src": "openverse:" + (i.get("source") or ""), "title": i.get("title") or "", "w": w, "h": h,
                    "license": ("CC " + lic.upper() + " " + (i.get("license_version") or "")).strip() if lic not in ("cc0", "pdm") else lic.upper(),
                    "license_url": i.get("license_url") or "", "artist": (i.get("creator") or "")[:120],
                    "url": i.get("url"), "page": i.get("foreign_landing_url")})
    return out


def main():
    only = set()
    overrides = {}
    for a in sys.argv[1:]:
        if a.startswith("--only="):
            only = set(a.split("=", 1)[1].split(","))
        elif a.startswith("--q="):
            s, q = a[4:].split(":", 1)
            overrides[s] = q
    data = json.loads(OUT.read_text("utf-8")) if OUT.exists() else {}
    for row in P:
        slug = slugify(row[0])
        if only and slug not in only:
            continue
        if not only and slug in data:
            continue
        q = overrides.get(slug, row[9])
        c = commons(q)
        if len(c) < 3:
            c += openverse(q)
        data[slug] = {"query": q, "c": c[:10]}
        print(f"{slug}: {len(c)}")
        OUT.write_text(json.dumps(data, indent=1, ensure_ascii=False), "utf-8")
        time.sleep(2)


if __name__ == "__main__":
    main()
