"""Cut products out of photos shot on a plain light background (flood fill from the border).
Usage: python cutout.py OUTDIR file1.jpg file2.jpg ...  -> OUTDIR/<name>.png + sheet.jpg (on dark, for review).
Photos whose border is not a fairly uniform plain colour are skipped (reported)."""
import sys, pathlib
from PIL import Image, ImageDraw, ImageFilter, ImageChops
import numpy as np
from collections import deque

out = pathlib.Path(sys.argv[1]); out.mkdir(parents=True, exist_ok=True)
done = []
for f in sys.argv[2:]:
    im = Image.open(f).convert('RGB'); im.thumbnail((1400, 1400))
    a = np.asarray(im).astype(np.int16); h, w, _ = a.shape
    border = np.concatenate([a[0], a[-1], a[:, 0], a[:, -1]])
    med = np.median(border, axis=0)
    spread = np.mean(np.abs(border - med).sum(axis=1) < 60)
    if spread < 0.80:
        print('skip (busy background)', pathlib.Path(f).name, round(float(spread), 2)); continue
    dist = np.abs(a - med).sum(axis=2)
    bg = np.zeros((h, w), bool); q = deque()
    for x in range(w):
        for y in (0, h - 1):
            if dist[y, x] < 70 and not bg[y, x]: bg[y, x] = True; q.append((y, x))
    for y in range(h):
        for x in (0, w - 1):
            if dist[y, x] < 70 and not bg[y, x]: bg[y, x] = True; q.append((y, x))
    while q:
        y, x = q.popleft()
        for dy, dx in ((1, 0), (-1, 0), (0, 1), (0, -1)):
            ny, nx = y + dy, x + dx
            if 0 <= ny < h and 0 <= nx < w and not bg[ny, nx] and dist[ny, nx] < 70:
                bg[ny, nx] = True; q.append((ny, nx))
    fg = ~bg
    if fg.mean() < 0.06 or fg.mean() > 0.92:
        print('skip (mask failed)', pathlib.Path(f).name, round(float(fg.mean()), 2)); continue
    mask = Image.fromarray((fg * 255).astype('uint8')).filter(ImageFilter.MinFilter(3)).filter(ImageFilter.GaussianBlur(1.2))
    rgba = im.copy(); rgba.putalpha(mask)
    rgba = rgba.crop(mask.getbbox())
    p = out / (pathlib.Path(f).stem + '.png'); rgba.save(p, optimize=True); done.append(p)
    print('ok', p.name, rgba.size)
if done:
    cols = 6; rows = (len(done) + cols - 1) // cols
    sheet = Image.new('RGB', (cols * 230, rows * 250), (24, 28, 48)); d = ImageDraw.Draw(sheet)
    for i, p in enumerate(done):
        t = Image.open(p); t.thumbnail((210, 210))
        sheet.paste(t, ((i % cols) * 230 + 10, (i // cols) * 250 + 10), t)
        d.text(((i % cols) * 230 + 10, (i // cols) * 250 + 228), p.stem[:34], fill=(255, 200, 80))
    sheet.save(out / 'sheet.jpg', quality=80)
