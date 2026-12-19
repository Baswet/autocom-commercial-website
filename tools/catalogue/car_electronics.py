"""Adds the Car Electronics department to the catalogue (19 Dec 2026).

- Square web copies of openly licensed Wikimedia Commons photos (picked after visual review) go to
  public/assets/types and are appended to rep_images.json + IMAGE_SOURCE_REGISTER.csv.
  Pool order puts the exact-model photos first, so the round-robin in seed-catalogue gives the
  UGREEN 30W charger and the NOCO GB40 their own model's photo.
- Department, sub-categories and 16 products are appended to database/seed/catalogue.json.
- Display prices are AutoCom estimates from comparable Kenyan listings (estimates.json), like v4.

Usage: python tools/catalogue/car_electronics.py SCRATCH_DIR   (folders car-cands, car-cands2 inside it)
"""
import csv, datetime, json, pathlib, re, sys
from PIL import Image

ROOT = pathlib.Path(__file__).resolve().parents[2]
TYPES = ROOT / "public/assets/types"
SCR = pathlib.Path(sys.argv[1])
TODAY = datetime.date.today().isoformat()

PICKS = {  # category -> [(folder, file)] in pool order
    "dash-cams": [("car-cands", "dash-cams-0.jpg"), ("car-cands", "dash-cams-2.jpg"), ("car-cands", "dash-cams-1.jpg"), ("car-cands", "dash-cams-3.jpg")],
    "car-chargers-mounts": [("car-cands2", "car-chargers-mounts-7.jpg"), ("car-cands2", "car-chargers-mounts-5.jpg"), ("car-cands2", "car-chargers-mounts-0.jpg"), ("car-cands2", "car-chargers-mounts-4.jpg")],
    "car-audio": [("car-cands", "car-audio-0.jpg"), ("car-cands", "car-audio-4.jpg")],
    "jump-starters-inflators": [("car-cands2", "jump-starters-inflators-3.jpg"), ("car-cands2", "jump-starters-inflators-2.jpg"), ("car-cands2", "jump-starters-inflators-8.jpg"), ("car-cands2", "jump-starters-inflators-8.jpg")],
}

DEPT = {
    "slug": "car-electronics", "name": "Car Electronics", "icon": "car",
    "description": "Dash cams, car chargers and mounts, car stereos, jump starters and tyre inflators.",
    "filters": ["Resolution", "Connectivity", "Power", "Type"],
    "children": [
        {"slug": "dash-cams", "name": "Dash Cams", "description": "Front and dual dash cameras for recording the road."},
        {"slug": "car-chargers-mounts", "name": "Car Chargers & Mounts", "description": "Fast car chargers, phone holders and wireless charging mounts."},
        {"slug": "car-audio", "name": "Car Stereos", "description": "Car stereo receivers with Bluetooth and USB."},
        {"slug": "jump-starters-inflators", "name": "Jump Starters & Inflators", "description": "Portable jump starters and tyre inflators for the road."},
    ],
}

# slug, name, brand, model, category, short, specs, keywords, price
P = [
 ("ugreen-30w-usb-c-usb-a-car-charger", "UGREEN 30W USB-C + USB-A Car Charger", "UGREEN", "25845", "car-chargers-mounts",
  "Compact dual-port car charger with 30W USB-C fast charging.", "Power: 30W total\nPorts: 1 × USB-C (PD), 1 × USB-A\nType: Car charger\nInput: 12–24V car socket", "car charger usb c fast charging ugreen", 1999),
 ("anker-powerdrive-speed-plus-2-car-charger", "Anker PowerDrive Speed+ 2 Car Charger", "Anker", "PowerDrive Speed+ 2", "car-chargers-mounts",
  "Two-port Anker car charger for phones and tablets.", "Power: 39W total\nPorts: 1 × USB-C, 1 × USB-A\nType: Car charger", "anker car charger usb", 2799),
 ("baseus-metal-age-2-gravity-car-mount", "Baseus Metal Age 2 Gravity Car Mount", "Baseus", "Metal Age 2", "car-chargers-mounts",
  "Air-vent phone holder that grips automatically by gravity.", "Type: Phone holder (air vent)\nCompatibility: Phones 4.7–6.7 inch\nMaterial: Aluminium alloy", "phone holder car mount baseus", 1799),
 ("baseus-big-energy-wireless-car-charger-mount", "Baseus Big Energy Wireless Car Charger Mount", "Baseus", "Big Energy", "car-chargers-mounts",
  "Wireless charging phone mount with a built-in car charger.", "Power: 15W wireless\nType: Wireless charging mount\nConnectivity: Qi wireless\nMounting: Air vent or dashboard", "wireless car charger mount qi", 4999),
 ("70mai-dash-cam-a500s", "70mai Dash Cam A500S", "70mai", "A500S", "dash-cams",
  "2.7K dash cam with built-in GPS and driver assistance alerts.", "Resolution: 2.7K (2592 × 1944)\nDisplay: 2-inch IPS\nConnectivity: Wi-Fi, GPS\nStorage: microSD up to 128GB", "dash cam dashcam 70mai car camera", 13999),
 ("70mai-dash-cam-4k-a810", "70mai Dash Cam 4K A810", "70mai", "A810", "dash-cams",
  "4K HDR dash cam with Sony STARVIS 2 sensor and night vision.", "Resolution: 4K (3840 × 2160)\nSensor: Sony STARVIS 2 IMX678\nConnectivity: Wi-Fi, GPS\nDisplay: 3.2-inch IPS", "4k dash cam 70mai night vision", 26999),
 ("xiaomi-mi-dash-cam-2", "Xiaomi Mi Dash Cam 2", "Xiaomi", "Mi Dash Cam 2", "dash-cams",
  "2K dash cam with a 3-inch screen and voice control.", "Resolution: 2K (2560 × 1440)\nDisplay: 3-inch\nConnectivity: Wi-Fi\nField of view: 140°", "xiaomi dash cam car recorder", 9499),
 ("garmin-dash-cam-mini-2", "Garmin Dash Cam Mini 2", "Garmin", "Dash Cam Mini 2", "dash-cams",
  "Tiny 1080p dash cam with voice control that hides behind the mirror.", "Resolution: 1080p\nField of view: 140°\nConnectivity: Wi-Fi, Bluetooth\nType: Mini dash cam", "garmin dash cam mini", 21999),
 ("pioneer-mvh-s325bt-digital-media-receiver", "Pioneer MVH-S325BT Digital Media Receiver", "Pioneer", "MVH-S325BT", "car-audio",
  "Single-DIN car stereo with Bluetooth, USB and Spotify control.", "Type: Single-DIN receiver\nConnectivity: Bluetooth, USB, AUX\nPower: 50W × 4\nRadio: FM/AM", "pioneer car stereo radio bluetooth", 11999),
 ("sony-dsx-a416bt-car-receiver", "Sony DSX-A416BT Car Receiver", "Sony", "DSX-A416BT", "car-audio",
  "Mechless car receiver with dual Bluetooth and Extra Bass.", "Type: Single-DIN receiver\nConnectivity: Bluetooth, USB, NFC\nPower: 55W × 4\nRadio: FM/AM", "sony car radio receiver", 12999),
 ("jbl-club-6520-car-speakers", "JBL Club 6520 6.5-inch Car Speakers", "JBL", "Club 6520", "car-audio",
  "Pair of 6.5-inch two-way car speakers with clear, punchy sound.", "Type: 2-way coaxial speakers (pair)\nSize: 6.5-inch\nPower: 180W peak\nSensitivity: 93 dB", "jbl car speakers 6.5", 9999),
 ("baseus-t-typed-s-09-bluetooth-fm-transmitter", "Baseus T-Typed S-09 Bluetooth FM Transmitter", "Baseus", "S-09", "car-audio",
  "Plays phone music through the car radio and charges two phones.", "Type: FM transmitter\nConnectivity: Bluetooth 5.0\nPorts: 2 × USB-A charging\nPower: 3.4A total", "fm transmitter bluetooth car", 1799),
 ("noco-boost-plus-gb40-jump-starter", "NOCO Boost Plus GB40 1000A Jump Starter", "NOCO", "GB40", "jump-starters-inflators",
  "Compact 1000A lithium jump starter for petrol engines up to 6 litres.", "Power: 1000A peak\nType: Lithium jump starter\nCompatibility: Petrol up to 6.0L, diesel up to 3.0L\nPorts: USB charging out", "noco jump starter battery booster", 22999),
 ("baseus-super-energy-air-car-jump-starter", "Baseus Super Energy Air Car Jump Starter", "Baseus", "Super Energy Air", "jump-starters-inflators",
  "Slim 10,000mAh jump starter that doubles as a power bank.", "Power: 1000A peak\nCapacity: 10,000mAh\nType: Jump starter / power bank\nPorts: USB-C, USB-A", "baseus jump starter power bank", 9499),
 ("xiaomi-mi-portable-electric-air-compressor-1s", "Xiaomi Mi Portable Electric Air Compressor 1S", "Xiaomi", "1S", "jump-starters-inflators",
  "Pocket tyre inflator with a digital pressure gauge and auto stop.", "Type: Tyre inflator\nPressure: up to 150 psi\nBattery: 2,000mAh rechargeable\nDisplay: Digital pressure gauge", "tyre inflator xiaomi air pump", 6999),
 ("baseus-super-mini-inflator-pump", "Baseus Super Mini Inflator Pump", "Baseus", "Super Mini", "jump-starters-inflators",
  "Cordless mini inflator for car, bike and ball tyres.", "Type: Tyre inflator\nPressure: up to 150 psi\nBattery: 2,400mAh\nNozzles: Car, bike, ball", "baseus inflator tyre pump", 5999),
]

# No licensed photos of car speakers or FM transmitters were found, so these are not listed.
DROPPED = {"jbl-club-6520-car-speakers", "baseus-t-typed-s-09-bluetooth-fm-transmitter"}
P = [x for x in P if x[0] not in DROPPED]

def square(im, size):
    im = im.convert("RGB"); w, h = im.size
    if w > h * 1.25:
        nw = int(h * 1.25); im = im.crop(((w - nw) // 2, 0, (w - nw) // 2 + nw, h))
    elif h > w * 1.25:
        nh = int(w * 1.25); im = im.crop((0, (h - nh) // 2, w, (h - nh) // 2 + nh))
    im.thumbnail((size, size), Image.LANCZOS)
    bg = Image.new("RGB", (size, size), "white"); bg.paste(im, ((size - im.width) // 2, (size - im.height) // 2))
    return bg

def main():
    pools = json.loads((ROOT / "database/seed/rep_images.json").read_text(encoding="utf-8"))
    reg_rows = []
    for cat, picks in PICKS.items():
        pools[cat] = []
        for folder, fname in picks:
            meta = json.loads((SCR / folder / "meta.json").read_text(encoding="utf-8"))[fname]
            n = re.sub(r"\D", "", fname.rsplit("-", 1)[-1])
            base = f"{cat}-car-{n}"
            im = Image.open(SCR / folder / fname)
            square(im, 900).save(TYPES / f"{base}.jpg", quality=84, optimize=True, progressive=True)
            square(im, 400).save(TYPES / f"{base}-sm.jpg", quality=82, optimize=True, progressive=True)
            artist = re.sub(r"\s+", " ", meta.get("artist") or "").strip() or "unknown author"
            credit = f"{artist} / {meta['licence']} via Wikimedia Commons"
            pools[cat].append({"small": f"assets/types/{base}-sm.jpg", "credit": credit, "page": meta.get("page")})
            reg_rows.append([f"public/assets/types/{base}.jpg", 900, 900, "Wikimedia Commons", meta.get("page"), artist, meta["licence"],
                             "Yes", "Yes", "yes", f"Product photo for {cat} listings", "Downloaded via Commons API thumbnail; padded to square", TODAY, (meta.get("title") or "")[:150]])
    (ROOT / "database/seed/rep_images.json").write_text(json.dumps(pools, indent=1, ensure_ascii=False), encoding="utf-8")
    regf = ROOT / "IMAGE_SOURCE_REGISTER.csv"
    have = regf.read_text(encoding="utf-8")
    with open(regf, "a", newline="", encoding="utf-8") as fh:
        w = csv.writer(fh)
        for r in reg_rows:
            if r[0] not in have:
                w.writerow(r)

    cat_path = ROOT / "database/seed/catalogue.json"
    data = json.loads(cat_path.read_text(encoding="utf-8"))
    data["departments"] = [d for d in data["departments"] if d["slug"] != DEPT["slug"]] + [DEPT]
    data["products"] = [p for p in data["products"] if p["slug"] not in {x[0] for x in P}]
    est_path = ROOT / "database/seed/estimates.json"
    est = json.loads(est_path.read_text(encoding="utf-8"))
    for slug, name, brand, model, cat, short, specs, kw, price in P:
        lines = [l.split(": ", 1) for l in specs.split("\n")]
        glance = "; ".join(f"{k.lower()}: {v}" for k, v in lines)
        desc = (f"{short}\n\nAt a glance — {glance}.\n\n"
                "When you order, AutoCom calls you to confirm the configuration and colour, then you collect from our Nakuru shop or have it delivered. Nothing is charged online.")
        data["products"].append({"slug": slug, "name": name, "brand": brand, "model": model, "category": cat, "short": short,
                                 "specs": specs, "keywords": kw, "featured": 1 if slug in ("70mai-dash-cam-a500s", "noco-boost-plus-gb40-jump-starter") else 0,
                                 "new": 1, "image": None, "description": desc})
        est[slug] = {"price": price, "source": "AutoCom estimate (comparable products)", "date": TODAY}
    cat_path.write_text(json.dumps(data, indent=1, ensure_ascii=False), encoding="utf-8")
    est_path.write_text(json.dumps(est, indent=1, ensure_ascii=False), encoding="utf-8")
    print(len(P), "products,", sum(len(v) for k, v in pools.items() if k in PICKS), "photos")

if __name__ == "__main__":
    main()
