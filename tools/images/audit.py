"""Image audit for the AutoCom storefront.

Measures every image the storefront shows (own product photos, similar-model photos, category photos,
banner cut-outs) and classifies it as keep / refine / replace / missing / verify.
With --refine it also improves the 'refine' similar-model photos in public/assets/types (tracked in Git,
so originals stay recoverable): trims uneven borders, re-pads to a square on the photo's own background
colour, applies a gentle auto-contrast and sharpen, and re-saves both the large and -sm versions.

Run:  python tools/images/audit.py [--refine]
Writes design-research/image-audit/README.md and audit.csv
"""
import csv, sqlite3, sys
from collections import Counter
from pathlib import Path
import numpy as np
from PIL import Image, ImageFilter, ImageOps

ROOT = Path(__file__).resolve().parents[2]
PUB = ROOT / "public"
OUT = ROOT / "design-research" / "image-audit"
db = sqlite3.connect(ROOT / "storage/db/autocom.sqlite")

def measure(path: Path):
    im = Image.open(path)
    w, h = im.size
    g = np.asarray(im.convert("L").resize((min(w, 600), int(h * min(w, 600) / w))), dtype=np.float32)
    lap = g[1:-1, 1:-1] * 4 - g[:-2, 1:-1] - g[2:, 1:-1] - g[1:-1, :-2] - g[1:-1, 2:]
    sharp = float(lap.var())
    border = np.concatenate([g[0], g[-1], g[:, 0], g[:, -1]])
    bg_white = float((border > 235).mean())
    contrast = float(g.std())
    alpha = im.mode in ("RGBA", "LA") and np.asarray(im.split()[-1]).min() < 250
    return dict(w=w, h=h, sharp=round(sharp, 1), white_bg=round(bg_white, 2), contrast=round(contrast, 1), alpha=bool(alpha))

def classify(m, uses, kind):
    notes = []
    if min(m["w"], m["h"]) < 300:
        notes.append("low resolution")
    if m["sharp"] < 60:
        notes.append("soft / blurry")
    ratio = m["w"] / m["h"]
    if kind != "banner" and not 0.75 <= ratio <= 1.34:
        notes.append(f"aspect {ratio:.2f}")
    if m["contrast"] < 35 and not m["alpha"]:
        notes.append("flat contrast")
    if kind == "similar" and uses > 6:
        notes.append(f"shared by {uses} products")
    if "low resolution" in notes or ("soft / blurry" in notes and m["sharp"] < 25):
        return "replace", notes
    if kind == "similar":
        return ("refine" if any(n.startswith(("aspect", "flat")) for n in notes) else "verify"), notes + ["similar model — caption shown on PDP"]
    if any(n.startswith(("aspect", "flat", "soft")) for n in notes):
        return "refine", notes
    return "keep", notes

def refine(path: Path):
    im = Image.open(path).convert("RGB")
    arr = np.asarray(im)
    bg = np.median(np.concatenate([arr[0], arr[-1], arr[:, 0], arr[:, -1]]), axis=0)
    diff = np.abs(arr.astype(int) - bg).sum(axis=2) > 40
    ys, xs = np.where(diff)
    if len(xs):
        pad = int(0.04 * max(im.size))
        box = (max(xs.min() - pad, 0), max(ys.min() - pad, 0), min(xs.max() + pad, im.width), min(ys.max() + pad, im.height))
        im = im.crop(box)
    side = max(im.size)
    canvas = Image.new("RGB", (side, side), tuple(int(c) for c in bg))
    canvas.paste(im, ((side - im.width) // 2, (side - im.height) // 2))
    canvas = ImageOps.autocontrast(canvas, cutoff=1).filter(ImageFilter.UnsharpMask(radius=1.2, percent=60, threshold=3))
    big = canvas.resize((800, 800), Image.LANCZOS) if side > 800 else canvas
    big.save(path, quality=88, optimize=True)
    sm = path.with_name(path.stem + "-sm" + path.suffix)
    if sm.exists():
        big.resize((400, 400), Image.LANCZOS).save(sm, quality=85, optimize=True)

def main():
    do_refine = "--refine" in sys.argv
    rows = []
    uses = Counter(r[0] for r in db.execute("SELECT rep_image FROM products WHERE rep_image IS NOT NULL AND status='published'"))
    for rep, n in uses.items():
        large = PUB / rep.replace("-sm.jpg", ".jpg")
        if large.exists():
            m = measure(large)
            c, notes = classify(m, n, "similar")
            rows.append(dict(file=str(large.relative_to(PUB)), kind="similar-model photo", uses=n, cls=c, notes="; ".join(notes), **m))
    for (p,) in db.execute("SELECT path_large FROM product_images"):
        f = PUB / p
        if f.exists():
            m = measure(f); c, notes = classify(m, 1, "own")
            rows.append(dict(file=p, kind="own product photo", uses=1, cls=c, notes="; ".join(notes), **m))
        else:
            rows.append(dict(file=p, kind="own product photo", uses=1, cls="missing", notes="file not found", w=0, h=0, sharp=0, white_bg=0, contrast=0, alpha=False))
    for f in sorted((PUB / "assets/banners").rglob("*.webp")):
        m = measure(f); c, notes = classify(m, 1, "banner")
        rows.append(dict(file=str(f.relative_to(PUB)), kind="banner asset", uses=1, cls=c, notes="; ".join(notes), **m))
    for (name, slug) in db.execute("SELECT p.name, p.slug FROM products p WHERE p.status='published' AND p.rep_image IS NULL AND NOT EXISTS (SELECT 1 FROM product_images i WHERE i.product_id=p.id)"):
        rows.append(dict(file=slug, kind="product without photo", uses=0, cls="missing", notes=name, w=0, h=0, sharp=0, white_bg=0, contrast=0, alpha=False))

    refined = []
    if do_refine:
        for r in rows:
            if r["cls"] == "refine" and r["kind"] == "similar-model photo":
                refine(PUB / r["file"])
                refined.append(r["file"])
                r["notes"] += "; REFINED (trim, square, contrast, sharpen)"

    OUT.mkdir(parents=True, exist_ok=True)
    with open(OUT / "audit.csv", "w", newline="", encoding="utf-8") as fh:
        wr = csv.DictWriter(fh, fieldnames=list(rows[0].keys()))
        wr.writeheader(); wr.writerows(rows)
    count = Counter(r["cls"] for r in rows)
    md = ["# Image audit", "", f"Audited {len(rows)} images / gaps on 19 Dec 2026 with `tools/images/audit.py`.", "",
          "| Class | Count | Meaning |", "|---|---|---|",
          f"| keep | {count['keep']} | Sharp, well framed — used as is |",
          f"| refine | {count['refine']} | Worth keeping; cropped, squared and corrected |",
          f"| replace | {count['replace']} | Too small or blurry — needs a better, accurately matched photo |",
          f"| missing | {count['missing']} | No photo or file not found |",
          f"| verify | {count['verify']} | Similar-model photos: clear, but not the exact model (captioned on the product page) |", "",
          f"Refined this run: {len(refined)} files." if do_refine else "Run with --refine to apply refinements.", "",
          "## Replace / missing", ""]
    md += [f"- `{r['file']}` — {r['kind']}: {r['notes']}" for r in rows if r["cls"] in ("replace", "missing")]
    md += ["", "## Refine", ""] + [f"- `{r['file']}` — {r['notes']}" for r in rows if r["cls"] == "refine"]
    md += ["", "Full measurements (size, sharpness, white-background share, contrast) are in `audit.csv`."]
    (OUT / "README.md").write_text("\n".join(md) + "\n", encoding="utf-8", newline="\n")
    print(dict(count), "refined", len(refined))

if __name__ == "__main__":
    main()
