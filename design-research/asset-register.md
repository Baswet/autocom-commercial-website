# Asset register

The authoritative register is **`IMAGE_SOURCE_REGISTER.csv`** in the project root: one row per photo with
source, original URL, creator, licence, attribution requirement and capture method. Banner photo credits
are also in `app/Banners/credits.php` and shown publicly on `/image-credits`; product photo credits show on
each product page.

## Added on 19 Dec 2026
| File | Source | Licence | Used for |
|---|---|---|---|
| `public/assets/types/dash-cams-car-{0,1,2,3}.jpg` | Wikimedia Commons (Danielrayyan09; Schekinov A. V.) | CC BY 4.0 / CC BY-SA 4.0 | Dash cam listings (similar model, captioned) |
| `public/assets/types/car-chargers-mounts-car-{7,5,0,4}.jpg` | Wikimedia Commons (Qurren; Donald Trung; Shixart1985) | CC BY-SA 4.0 / CC BY 2.0 | Charger & mount listings — `-7` is the exact UGREEN 30W model |
| `public/assets/types/car-audio-car-{0,4}.jpg` | Wikimedia Commons (Sobinsiril; Raimond Spekking) | CC0 / CC BY-SA 4.0 | Car stereo listings |
| `public/assets/types/jump-starters-inflators-car-{3,2,8}.jpg` | Wikimedia Commons (Tony Webster; TaurusEmerald) | CC BY 2.0 / CC BY-SA 4.0 | Jump starter & inflator listings — `-3` is the exact NOCO GB40 |
| `public/assets/banners/cut/switch-oled.webp` | Cut-out of the Switch OLED product photo (PantheraLeo1359531, Commons) | CC BY 4.0 | Split campaign |
| `public/assets/banners/cut/ugreen-car-charger.webp` | Cut-out of Qurren's UGREEN photo (Commons) | CC BY-SA 4.0 | Road and float campaigns |

## Refined in place (tracked in Git; originals recoverable)
Seven similar-model photos in `public/assets/types/` were trimmed, squared, contrast-corrected and
sharpened by `tools/images/audit.py --refine` (list in `image-audit/README.md`).

## Not used
- Pinterest/Behance images: viewed for research only, never downloaded or reused.
- No image-generation tools were available in this environment; all new campaign artwork is built from
  HTML/CSS compositions (gradients, light trails, a CSS-drawn room) around licensed product photos,
  with every text kept as editable HTML.
- Products without a licensed photo of their type were not added (car speakers, FM transmitters).
