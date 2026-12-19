# Image audit

Audited 267 images / gaps on 19 Dec 2026 with `tools/images/audit.py`.

| Class | Count | Meaning |
|---|---|---|
| keep | 38 | Sharp, well framed — used as is |
| refine | 22 | Worth keeping; cropped, squared and corrected |
| replace | 1 | Too small or blurry — needs a better, accurately matched photo |
| missing | 5 | No photo or file not found |
| verify | 201 | Similar-model photos: clear, but not the exact model (captioned on the product page) |

Refined this run: 7 files.

## Replace / missing

- `uploads/products/ebd039e8687ac8a624c2cd71-lg.webp` — own product photo: soft / blurry; aspect 0.67; flat contrast
- `tp-link-tapo-h100-smart-hub-with-t110-contact-sensor` — product without photo: TP-Link Tapo H100 Smart Hub with T110 Contact Sensor
- `sonoff-basicr2-wi-fi-smart-switch` — product without photo: Sonoff BASICR2 Wi-Fi Smart Switch
- `aqara-motion-sensor-p1` — product without photo: Aqara Motion Sensor P1
- `xiaomi-mi-temperature-and-humidity-monitor-2` — product without photo: Xiaomi Mi Temperature and Humidity Monitor 2
- `aqara-door-and-window-sensor` — product without photo: Aqara Door and Window Sensor

## Refine

- `assets\types\smart-plugs-lighting-rep1-1.jpg` — flat contrast; similar model — caption shown on PDP; REFINED (trim, square, contrast, sharpen)
- `assets\types\surge-protection-rep0-1.jpg` — soft / blurry; flat contrast; similar model — caption shown on PDP; REFINED (trim, square, contrast, sharpen)
- `assets\types\speakers-soundbars-rep1-7.jpg` — flat contrast; similar model — caption shown on PDP; REFINED (trim, square, contrast, sharpen)
- `assets\types\cables-racks-rep0-3.jpg` — flat contrast; similar model — caption shown on PDP; REFINED (trim, square, contrast, sharpen)
- `assets\types\outdoor-wireless-rep4-0.jpg` — flat contrast; similar model — caption shown on PDP; REFINED (trim, square, contrast, sharpen)
- `assets\types\processors-rep4-6.jpg` — flat contrast; similar model — caption shown on PDP; REFINED (trim, square, contrast, sharpen)
- `assets\types\outdoor-wireless-rep4-1.jpg` — flat contrast; similar model — caption shown on PDP; REFINED (trim, square, contrast, sharpen)
- `uploads/products/8fbac6e16f534eb06897f59d-lg.webp` — aspect 1.86
- `uploads/products/578925127c7b5eca44e3c55d-lg.webp` — aspect 1.52
- `uploads/products/0f8d1564a18df4fcd2222b16-lg.webp` — aspect 0.75
- `uploads/products/d8d7b19af8a5b02127b03945-lg.webp` — aspect 0.58
- `uploads/products/84cec569cf7ae89e68224c6f-lg.webp` — aspect 1.78
- `uploads/products/e52a955c5899021823d00296-lg.webp` — aspect 2.22
- `uploads/products/f11ad487f3d95648933ee609-lg.webp` — soft / blurry; flat contrast
- `uploads/products/b0f8da567ff05da32c6505ce-lg.webp` — aspect 1.79
- `uploads/products/2b7ca7e51d487cee451926ae-lg.webp` — aspect 1.50
- `uploads/products/333dcec03356774425fcf946-lg.webp` — aspect 0.50
- `uploads/products/ffe917da39331817ffe555d1-lg.webp` — aspect 1.50; flat contrast
- `uploads/products/ffe3076d35fe3eb129ae7c8e-lg.webp` — aspect 1.50
- `uploads/products/d5942534febbd4e8444a9542-lg.webp` — aspect 1.50
- `uploads/products/2ea8db3ae4e8dcf7b45bbb5f-lg.webp` — aspect 1.74
- `uploads/products/319ac3aa319af636b6c1f6b3-lg.webp` — aspect 0.71

Full measurements (size, sharpness, white-background share, contrast) are in `audit.csv`.
