"""Find freely licensed Wikimedia Commons photos for banners/category tiles and build a contact sheet.

Usage: python -I commons_candidates.py OUTDIR "topic|search terms" ...
Writes OUTDIR/<topic>-<n>.jpg (960px thumbs), OUTDIR/candidates.json and OUTDIR/sheet-<topic>.jpg.
"""
import json, re, sys, time, urllib.parse, urllib.request, pathlib
from PIL import Image, ImageDraw

UA = 'AutoComCatalogue/1.0 (image licence research)'
OK = re.compile(r'^(cc0|public domain|pd|cc by(-sa)? ?\d|cc-by(-sa)?-\d)', re.I)


def api(params):
    for i in range(6):
        d = _api(params)
        if 'error' not in d:
            return d
        time.sleep(5 + 5 * i)
    return d


def _api(params):
    url = 'https://commons.wikimedia.org/w/api.php?' + urllib.parse.urlencode({**params, 'format': 'json'})
    req = urllib.request.Request(url, headers={'User-Agent': UA})
    with urllib.request.urlopen(req, timeout=30) as r:
        return json.loads(r.read())


def fetch(url, dest):
    for i in range(3):
        try:
            req = urllib.request.Request(url, headers={'User-Agent': UA})
            with urllib.request.urlopen(req, timeout=40) as r:
                dest.write_bytes(r.read())
            return True
        except Exception:  # noqa: BLE001
            time.sleep(3 + i * 4)
    return False


def main():
    out = pathlib.Path(sys.argv[1]); out.mkdir(parents=True, exist_ok=True)
    cj = out / 'candidates.json'
    meta = json.loads(cj.read_text(encoding='utf-8')) if cj.exists() else {}
    for arg in sys.argv[2:]:
        topic, terms = arg.split('|', 1)
        d = api({'action': 'query', 'generator': 'search', 'gsrsearch': terms, 'gsrnamespace': 6,
                 'gsrlimit': 30, 'prop': 'imageinfo', 'iiprop': 'url|size|extmetadata|mime', 'iiurlwidth': 960})
        pages = sorted((d.get('query') or {}).get('pages', {}).values(), key=lambda p: p.get('index', 0))
        picks = []
        for p in pages:
            ii = (p.get('imageinfo') or [{}])[0]
            em = ii.get('extmetadata', {})
            lic = (em.get('LicenseShortName') or {}).get('value', '')
            if ii.get('mime') != 'image/jpeg' or not OK.match(lic.strip()):
                continue
            if ii.get('width', 0) < 1400 or ii['width'] < ii['height'] * 1.2:
                continue
            picks.append((p['title'], ii, lic, re.sub('<[^>]+>', '', (em.get('Artist') or {}).get('value', '')).strip()))
            if len(picks) == 8:
                break
        tiles = []
        for n, (title, ii, lic, artist) in enumerate(picks):
            f = out / f'{topic}-{n}.jpg'
            if fetch(ii['thumburl'], f):
                meta[f.name] = {'title': title, 'page': ii['descriptionurl'], 'licence': lic, 'artist': artist[:120],
                                'width': ii['width'], 'height': ii['height'], 'thumb': ii['thumburl']}
                tiles.append(f)
            time.sleep(2.5)
        if tiles:
            sheet = Image.new('RGB', (4 * 320, 2 * 220), 'white')
            for i, f in enumerate(tiles):
                im = Image.open(f).convert('RGB'); im.thumbnail((316, 200))
                sheet.paste(im, ((i % 4) * 320 + 2, (i // 4) * 220 + 2))
                ImageDraw.Draw(sheet).text(((i % 4) * 320 + 6, (i // 4) * 220 + 204), f.name, fill='black')
            sheet.save(out / f'sheet-{topic}.jpg', quality=80)
        print(topic, len(picks), 'found', len(tiles), 'downloaded', flush=True)
    (out / 'candidates.json').write_text(json.dumps(meta, indent=1), encoding='utf-8')


if __name__ == '__main__':
    main()
