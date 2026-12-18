"""Pick candidate photos that clearly show the exact product model (strict token match).
Writes selected.json {slug: candidate}. Anything not matched gets an illustrative tile instead."""
import json, re, sys
from pathlib import Path
sys.path.insert(0, str(Path(__file__).parent))
from products import P
from products_more import P2
P = P + P2
from find_images import slugify

GENERIC = {'laptop','gaming','wireless','edition','the','and','with','inch','pro','plus','mini','max','ultra','series','new','gen','bundle','console','controller','camera','monitor','router','printer','smart','speaker'}
def norm(s): return re.sub(r'[^a-z0-9]+', ' ', s.lower())
d = json.load(open(Path(__file__).parent / 'candidates.json', encoding='utf-8'))
sel = {}
for row in P:
    name, brand, model = row[0], row[1], row[2]
    slug = slugify(name)
    cands = (d.get(slug) or {}).get('c', [])
    toks = [t for t in norm(model or name).split() if t not in GENERIC]
    need = [t for t in toks if re.search(r'\d', t)] or [t for t in toks if len(t) >= 4]
    fam = [t for t in norm(name).split() if len(t) >= 4 and t not in GENERIC and not re.search(r'\d', t)]
    best = None
    for c in cands:
        t = ' ' + norm(c['title'] + ' ' + c['page'].rsplit('/', 1)[-1]) + ' '
        joined = t.replace(' ', '')
        if not need or not all((' ' + x + ' ') in t or x in joined for x in need):
            continue
        if fam and not any(f in t for f in fam[:3]):
            continue
        if any(w in t for w in ('teardown', 'disassembl', 'broken', 'motherboard of', 'logo', 'box art')):
            continue
        best = c
        break
    if best:
        sel[slug] = best
json.dump(sel, open(Path(__file__).parent / 'selected.json', 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
print(len(sel), 'matched of', len(P))
for k, c in sel.items():
    print(f"{k[:44]:44} <- {c['title'][:70]} [{c['license']}]")
