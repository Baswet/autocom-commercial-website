"""estimates.tsv (product name -> KSh) -> database/seed/estimates.json {slug: {...}}.
Estimates are realistic demonstration prices from comparable products, used only where no
retailer price was found. They are recorded internally (admin source field), never labelled on the storefront."""
import csv, json, datetime, pathlib
ROOT = pathlib.Path(__file__).resolve().parents[2]
cat = json.loads((ROOT / 'database/seed/catalogue.json').read_text(encoding='utf-8'))
by_name = {p['name']: p['slug'] for p in cat['products']}
# Shop stock items live outside catalogue.json; their slugs follow the same rule.
import re
slug = lambda n: by_name.get(n) or re.sub(r'-+', '-', re.sub(r'[^a-z0-9]+', '-', n.lower())).strip('-')
out = {}
for name, price in csv.reader(open(pathlib.Path(__file__).parent / 'estimates.tsv', encoding='utf-8'), delimiter='\t'):
    out[slug(name)] = {'price': int(price), 'source': 'AutoCom estimate (comparable products)', 'date': datetime.date.today().isoformat()}
(ROOT / 'database/seed/estimates.json').write_text(json.dumps(out, indent=1, ensure_ascii=False), encoding='utf-8')
print(len(out), 'estimates')
