"""Research indicative Kenyan market prices from retailers' public WooCommerce Store APIs.

Writes database/seed/prices.json and PRICE_RESEARCH.csv. A price is only kept when the
retailer's listing name contains every distinctive token of the product's model, is not
refurbished/used, and is not an accessory for that product.
"""
import csv, json, re, statistics, sys, time, urllib.parse, urllib.request, datetime, pathlib

ROOT = pathlib.Path(__file__).resolve().parents[2]
CAT = json.loads((ROOT / 'database/seed/catalogue.json').read_text(encoding='utf-8'))
STORES = {
    'Phone Place Kenya': 'https://phoneplacekenya.com',
    'Elix Computers': 'https://elixcomputers.co.ke',
    'Gadgets Leo': 'https://gadgetsleo.com',
}
UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36'
TODAY = datetime.date.today().isoformat()
BAD = re.compile(r'\b(refurb\w*|renewed|used|ex[- ]?uk|pre[- ]?owned|second ?hand|open ?box|case|cover|protector|skin|sleeve|sticker|bag|pouch|replacement|compatible|for)\b', re.I)
STOP = {'the', 'and', 'with', 'inch', 'laptop', 'console', 'wireless', 'model', 'new', 'desktop', 'pc', 'smartphone', 'phone', 'tablet', 'monitor', 'printer', 'router', 'camera', 'kit', 'sff', 'small', 'form', 'factor'}
VARIANT = ['digital', 'pro', 'edge', 'max', 'plus', 'ultra', 'mini', 'lite', 'oled', 'slim', 'fe', 'neo', 'air', 'disc', 'portal', '5g', 'mk2', 'v2', 'se']


def norm(s):
    s = s.lower().replace('-', ' ').replace('/', ' ').replace('+', ' plus ')
    return re.sub(r'[^a-z0-9. ]', ' ', s)


def tokens(p):
    base = norm(f"{p.get('model') or ''}")
    t = [w for w in base.split() if w and w not in STOP]
    if not t:
        t = [w for w in norm(p['name']).split() if w not in STOP][:3]
    brand = norm(p.get('brand') or '').split()
    return brand[:1], t


def get(url):
    req = urllib.request.Request(url, headers={'User-Agent': UA, 'Accept': 'application/json'})
    with urllib.request.urlopen(req, timeout=25) as r:
        return json.loads(r.read().decode('utf-8'))


def search(store, q):
    url = f"{STORES[store]}/wp-json/wc/store/v1/products?search={urllib.parse.quote(q)}&per_page=20"
    try:
        return get(url)
    except Exception as e:  # noqa: BLE001
        print('  !', store, e, file=sys.stderr)
        return []


def matches(p, item):
    name = norm(item.get('name', ''))
    words = set(name.split())
    brand, model = tokens(p)
    own_bad = BAD.search(p['name'])  # the product itself may be a bag/cover
    if not own_bad and BAD.search(item.get('name', '')):
        return False
    if brand and brand[0] not in words and brand[0] not in name:
        # brand often omitted for Apple/Sony consoles; allow if model is very specific
        if len(model) < 2:
            return False
    for t in model:
        if t not in words and not (len(t) > 3 and t in name):
            return False
    own = set(norm(p['name'] + ' ' + (p.get('model') or '')).split())
    for v in VARIANT:
        if v in words and v not in own:
            return False
    return True


def price_of(item):
    pr = item.get('prices') or {}
    try:
        v = int(pr.get('price') or 0) / (10 ** int(pr.get('currency_minor_unit') or 0))
    except ValueError:
        return None
    return v if v > 0 else None


def main():
    out, rows = {}, []
    for i, p in enumerate(CAT['products']):
        brand, model = tokens(p)
        queries = [f"{p.get('brand') or ''} {p.get('model') or ''}".strip(), (p.get('model') or '').strip()]
        found = []
        for store in STORES:
            seen = []
            for q in dict.fromkeys(x for x in queries if x):
                res = search(store, q)
                time.sleep(0.6)
                seen += res
                if res:
                    break
            for it in seen:
                if matches(p, it) and price_of(it):
                    found.append((store, price_of(it), it.get('name'), it.get('permalink'), bool(it.get('is_in_stock'))))
        per_store = {}
        for f in found:
            if f[0] not in per_store or f[1] < per_store[f[0]][1]:
                per_store[f[0]] = f
        prices = [f[1] for f in per_store.values()]
        if prices:
            lo = min(prices)
            conf = 'high' if len(prices) >= 2 and max(prices) <= lo * 1.2 else 'medium'
            best = min(per_store.values(), key=lambda f: f[1])
            out[p['slug']] = {'price': round(lo), 'source': best[0], 'url': best[3], 'listing': best[2], 'date': TODAY,
                              'confidence': conf, 'sources': len(prices), 'median': round(statistics.median(prices))}
            for f in per_store.values():
                rows.append([p['name'], p.get('model'), round(f[1]), f[0], f[3], f[2], TODAY, conf])
        else:
            rows.append([p['name'], p.get('model'), '', '', '', '', TODAY, 'not found'])
        print(f"{i+1:3}/{len(CAT['products'])} {p['slug'][:45]:45} {out.get(p['slug'], {}).get('price', '-')}", flush=True)
    (ROOT / 'database/seed/prices.json').write_text(json.dumps(out, indent=1, ensure_ascii=False), encoding='utf-8')
    with open(ROOT / 'PRICE_RESEARCH.csv', 'w', newline='', encoding='utf-8') as fh:
        w = csv.writer(fh)
        w.writerow(['Product', 'Model', 'Researched price (KES)', 'Source', 'Source URL', 'Source listing name', 'Research date', 'Confidence'])
        w.writerows(rows)
    print('priced', len(out), 'of', len(CAT['products']))


if __name__ == '__main__':
    main()
