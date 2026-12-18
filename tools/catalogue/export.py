"""Export categories.py + products.py (+ images.json) to database/seed/catalogue.json for bin/seed-catalogue.php."""
import json, sys
from pathlib import Path
here = Path(__file__).parent
sys.path.insert(0, str(here))
from categories import DEPARTMENTS
from products import P
from products_more import P2
from find_images import slugify
from descriptions import describe
imgs = json.load(open(here / 'images.json', encoding='utf-8')) if (here / 'images.json').exists() else {}
prods = []
seen = set()
for name, brand, model, sub, short, specs, kw, feat, new, _q in P + P2:
    s = slugify(name)
    mk = 'm:' + ''.join(ch for ch in (brand + model).lower() if ch.isalnum())
    if s in seen or mk in seen:
        continue
    seen.update((s, mk))
    prods.append({'slug': s, 'name': name, 'brand': brand, 'model': model, 'category': sub, 'short': short,
                  'specs': '\n'.join(x.strip() for x in specs.split(' | ') if x.strip()), 'keywords': kw,
                  'featured': int(feat), 'new': int(new), 'image': imgs.get(s),
                  'description': describe(name, brand, model, sub, short, specs)})
deps = [{**d, 'children': [{'slug': c[0], 'name': c[1], 'description': c[2]} for c in d['children']]} for d in DEPARTMENTS]
out = Path(__file__).resolve().parents[2] / 'database/seed/catalogue.json'
json.dump({'departments': deps, 'products': prods}, open(out, 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
subs = {c['slug'] for d in deps for c in d['children']} | {d['slug'] for d in deps}
bad = [p['slug'] for p in prods if p['category'] not in subs]
print(len(deps), 'departments,', len(prods), 'products,', sum(1 for p in prods if p['image']), 'with photos; bad categories:', bad)
icons = {d['icon'] for d in DEPARTMENTS}
print('icons', icons)
