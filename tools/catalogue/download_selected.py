"""Download reviewed photos to assets/images/catalogue/ and append IMAGE_SOURCE_REGISTER rows."""
import json, csv, time, sys, datetime, re
from pathlib import Path
import requests
ROOT = Path(__file__).resolve().parents[2]
REJECT = set(sys.argv[1].split(','))
sel = json.load(open(Path(__file__).parent / 'selected.json', encoding='utf-8'))
out = ROOT / 'assets/images/catalogue'; out.mkdir(parents=True, exist_ok=True)
UA = {'User-Agent': 'AutoComCatalogueBot/1.0 (image licence research; contact via site owner)'}
rows, ok = [], {}
for slug, c in sel.items():
    if slug in REJECT:
        continue
    dest = out / f'{slug}.jpg'
    url = c['url'].split('?')[0]
    size = 1280 if c['w'] >= 1280 else 960 if c['w'] >= 960 else None
    m = re.match(r'https://(?:thumb|upload)\.wikimedia\.org/wikipedia/commons/thumb/(.+?)/\d+px-([^?]+)', url)
    o = re.match(r'https://upload\.wikimedia\.org/wikipedia/commons/(\w/\w\w)/([^/?]+)$', url)
    if m and size:
        url = f"https://upload.wikimedia.org/wikipedia/commons/thumb/{m.group(1)}/{size}px-{m.group(2)}"
    elif o and size:
        name = o.group(2)
        suffix = '.jpg' if name.lower().endswith(('.tif', '.tiff')) else ''
        url = f"https://upload.wikimedia.org/wikipedia/commons/thumb/{o.group(1)}/{name}/{size}px-{name}{suffix}"
    if not dest.exists():
        for attempt in range(3):
            r = requests.get(url, headers=UA, timeout=60)
            if r.status_code == 429 or r.status_code >= 500:
                time.sleep(5 * (attempt + 1)); continue
            break
        if r.status_code != 200 or not r.headers.get('content-type', '').startswith('image/'):
            print('FAIL', slug, r.status_code); continue
        dest.write_bytes(r.content)
        time.sleep(1.5)
    artist = re.sub(r'\s+', ' ', c.get('artist') or 'Unknown').strip()
    credit = f"{artist} / {c['license']} via {'Wikimedia Commons' if 'wikimedia' in c['page'] or 'commons' in c['page'] else 'Openverse'}"
    ok[slug] = {'file': f'assets/images/catalogue/{slug}.jpg', 'credit': credit, 'page': c['page'], 'license': c['license'], 'title': c['title']}
    rows.append([ok[slug]['file'], c['w'], c['h'], 'Wikimedia Commons' if 'wikimedia' in c['page'] else 'Openverse', c['page'], artist, c['license'] + (' ' + c.get('license_url', '') if c.get('license_url') else ''),
                 'Yes' if 'BY' in c['license'].upper() else 'No', 'Yes', 'yes', f'Product photo: {slug}', 'Downloaded via API (reviewed: exact model match)', datetime.date.today().isoformat(), c['title'][:120]])
json.dump(ok, open(Path(__file__).parent / 'images.json', 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
reg = ROOT / 'IMAGE_SOURCE_REGISTER.csv'
existing = reg.read_text(encoding='utf-8')
with open(reg, 'a', encoding='utf-8', newline='') as f:
    w = csv.writer(f)
    for r in rows:
        if r[0] not in existing:
            w.writerow(r)
print(len(ok), 'images ready')
