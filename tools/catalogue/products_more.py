"""Second catalogue batch (Dec 2026), kept as plain text in more_a.txt / more_b.txt.
Line format: name ~ brand ~ model ~ category ~ short ~ specs (| separated) ~ keywords ~ flags (f featured, n new)."""
from pathlib import Path

P2 = []
for f in ('more_a.txt', 'more_b.txt', 'more_c.txt'):
    for line in (Path(__file__).parent / f).read_text(encoding='utf-8').splitlines():
        if not line.strip() or line.startswith('#'):
            continue
        parts = [x.strip() for x in line.split(' ~ ')]
        parts += [''] * (8 - len(parts))
        name, brand, model, sub, short, specs, kw, flags = parts[:8]
        P2.append((name, brand, model, sub, short, specs, kw, int('f' in flags), int('n' in flags), f'{brand} {model}'))
