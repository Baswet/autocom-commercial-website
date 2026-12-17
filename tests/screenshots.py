"""Responsive screenshots + basic layout checks (horizontal overflow, broken images, console errors).

Usage: python3 tests/screenshots.py [base_url] [out_dir]
Requires: pip install playwright; a Chrome/Chromium binary (CHROME_PATH env or /usr/bin/google-chrome).
"""
import json, os, sys
from playwright.sync_api import sync_playwright

BASE = sys.argv[1] if len(sys.argv) > 1 else "http://127.0.0.1:8000"
OUT = sys.argv[2] if len(sys.argv) > 2 else "tests/output/screens"
os.makedirs(OUT, exist_ok=True)
PAGES = ["/", "/shop", "/category/laptops", "/product/hp-elitebook-folio-laptop", "/contact", "/quote", "/about", "/offers", "/nope"]
VIEWPORTS = {"desktop": (1440, 900), "tablet": (820, 1180), "mobile": (390, 844), "mobile320": (320, 640)}
results = []
with sync_playwright() as p:
    browser = p.chromium.launch(executable_path=os.environ.get("CHROME_PATH", "/usr/bin/google-chrome"), args=["--no-sandbox"])
    for vname, (w, h) in VIEWPORTS.items():
        ctx = browser.new_context(viewport={"width": w, "height": h}, device_scale_factor=1)
        page = ctx.new_page()
        errors = []
        page.on("console", lambda m: errors.append(m.text) if m.type == "error" else None)
        page.on("pageerror", lambda e: errors.append(str(e)))
        for path in PAGES:
            errors.clear()
            page.goto(BASE + path, wait_until="networkidle")
            page.evaluate("() => { document.querySelectorAll('img[loading=lazy]').forEach(i => i.loading = 'eager'); }")
            page.wait_for_timeout(300)
            overflow = page.evaluate("() => document.documentElement.scrollWidth - window.innerWidth")
            broken = page.evaluate("() => [...document.images].filter(i => i.complete && i.naturalWidth === 0).map(i => i.src)")
            name = (path.strip("/").replace("/", "_") or "home")
            if vname in ("desktop", "mobile"):
                page.screenshot(path=f"{OUT}/{vname}_{name}.png", full_page=True)
            results.append({"viewport": vname, "path": path, "overflow_px": overflow, "broken_images": broken, "console_errors": list(errors)})
        ctx.close()
    browser.close()
bad = [r for r in results if r["overflow_px"] > 0 or r["broken_images"] or r["console_errors"]]
json.dump(results, open(f"{OUT}/report.json", "w"), indent=1)
print(f"{len(results)} checks, {len(bad)} with problems")
for r in bad:
    print(r)
