"""Turn reviewed product-type photo picks into square web images + database/seed/rep_images.json.

picks file lines: "<folder> <category> <n> <n> ..." where folder holds <category>-<n>.jpg and meta.json
(Openverse picks use names like ov3, giving <category>-ov3.jpg).
Usage: python build_rep_pool.py SCRATCH_DIR picks.txt
"""
import csv, datetime, json, pathlib, re, sys
from PIL import Image

ROOT = pathlib.Path(__file__).resolve().parents[2]
OUT = ROOT / 'public/assets/types'
OUT.mkdir(parents=True, exist_ok=True)
scratch = pathlib.Path(sys.argv[1])
pool, reg = {}, []
today = datetime.date.today().isoformat()


def square(im, size):
    im = im.convert('RGB')
    w, h = im.size
    # Mild centre crop towards square (keeps the subject), then pad the rest with white.
    if w > h * 1.25:
        nw = int(h * 1.25); im = im.crop(((w - nw) // 2, 0, (w - nw) // 2 + nw, h))
    elif h > w * 1.25:
        nh = int(w * 1.25); im = im.crop((0, (h - nh) // 2, w, (h - nh) // 2 + nh))
    im.thumbnail((size, size), Image.LANCZOS)
    bg = Image.new('RGB', (size, size), 'white')
    bg.paste(im, ((size - im.width) // 2, (size - im.height) // 2))
    return bg


for line in open(sys.argv[2], encoding='utf-8'):
    parts = line.split()
    if len(parts) < 3:
        continue
    folder, cat, picks = parts[0], parts[1], parts[2:]
    meta = json.loads((scratch / folder / 'meta.json').read_text(encoding='utf-8'))
    for n in picks:
        src = scratch / folder / f'{cat}-{n}.jpg'
        m = meta.get(src.name)
        if not src.exists() or not m:
            print('missing', src); continue
        im = Image.open(src)
        base = f'{cat}-{folder}-{n}'
        square(im, 900).save(OUT / f'{base}.jpg', quality=84, optimize=True, progressive=True)
        square(im, 400).save(OUT / f'{base}-sm.jpg', quality=82, optimize=True, progressive=True)
        artist = re.sub(r'\s+', ' ', m.get('artist') or '').strip() or 'unknown author'
        source = 'Wikimedia Commons' if 'wikimedia' in (m.get('page') or '') else 'Openverse / ' + (re.sub(r'^https?://(www\.)?([^/]+).*', r'\2', m.get('page') or '') or 'CC source')
        credit = f"{artist} / {m['licence']} via {source}"
        pool.setdefault(cat, []).append({'small': f'assets/types/{base}-sm.jpg', 'credit': credit, 'page': m.get('page')})
        reg.append([f'public/assets/types/{base}.jpg', 900, 900, source, m.get('page'), artist, m['licence'], 'Yes', 'Yes', 'yes',
                    f'Similar-model photo for {cat} listings without an exact-model photo', 'Downloaded via API thumbnail; padded to square', today,
                    (m.get('title') or '')[:150]])

# Software licences: show the software running on a device (PDP caption says it is a digital licence).
# Gaming headsets: Commons has no clean gaming-headset product shot, so use over-ear headphone photos.
pool['gaming-headsets'] = list(pool.get('headphones', []))
for soft in ('office-productivity', 'security-software'):
    pool.setdefault(soft, list(pool.get('operating-systems', [])))
(ROOT / 'database/seed/rep_images.json').write_text(json.dumps(pool, indent=1, ensure_ascii=False), encoding='utf-8')
regf = ROOT / 'IMAGE_SOURCE_REGISTER.csv'
existing = regf.read_text(encoding='utf-8')
with open(regf, 'a', newline='', encoding='utf-8') as fh:
    w = csv.writer(fh)
    for r in reg:
        if r[0] not in existing:
            w.writerow(r)
print(len(pool), 'categories,', sum(len(v) for v in pool.values()), 'photos')
