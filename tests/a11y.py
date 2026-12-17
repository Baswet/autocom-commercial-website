"""axe-core WCAG 2.1 AA audit of key pages. Usage: python3 tests/a11y.py [base] [path/to/axe.min.js]"""
import json, os, sys
from playwright.sync_api import sync_playwright
BASE = sys.argv[1] if len(sys.argv) > 1 else "http://127.0.0.1:8000"
AXE = open(sys.argv[2] if len(sys.argv) > 2 else "/tmp/axe/package/axe.min.js").read()
PAGES = ["/", "/shop", "/category/laptops", "/product/hp-elitebook-folio-laptop", "/contact", "/quote", "/about", "/privacy", "/admin/login"]
out = {}
with sync_playwright() as p:
    b = p.chromium.launch(executable_path=os.environ.get("CHROME_PATH", "/usr/bin/google-chrome"), args=["--no-sandbox"])
    for vw in (1440, 390):
        ctx = b.new_context(viewport={"width": vw, "height": 900}, bypass_csp=True)  # CSP correctly blocks injected scripts
        pg = ctx.new_page()
        for u in PAGES:
            pg.goto(BASE + u, wait_until="networkidle")
            pg.add_script_tag(content=AXE)
            r = pg.evaluate("async () => (await axe.run(document, {runOnly: {type: 'tag', values: ['wcag2a','wcag2aa','wcag21a','wcag21aa']}})).violations.map(v => ({id: v.id, impact: v.impact, n: v.nodes.length, sample: v.nodes[0].target.join(' ')}))")
            out[f"{vw} {u}"] = r
        ctx.close()
    b.close()
total = sum(len(v) for v in out.values())
for k, v in out.items():
    for x in v:
        print(k, x)
print(f"{total} violation groups across {len(out)} page/viewport combinations")
