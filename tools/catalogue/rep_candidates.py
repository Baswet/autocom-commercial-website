"""Collect openly licensed photos of each PRODUCT TYPE (not exact models) from Wikimedia Commons.

Used where no licensed photo of the exact model exists: the storefront then shows a genuine
photo of the same kind of product, captioned on the product page as a similar model.

Usage: python rep_candidates.py OUTDIR
Writes OUTDIR/<cat>-<n>.jpg, OUTDIR/meta.json and OUTDIR/sheet-<cat>.jpg (for manual review).
"""
import json, re, sys, time, urllib.parse, urllib.request, pathlib
from PIL import Image, ImageDraw

UA = 'AutoComCatalogue/1.0 (product-type photo licence research)'
OK = re.compile(r'^(cc0|public domain|pd|cc by(-sa)? ?\d|cc-by(-sa)?-\d)', re.I)
BAD = re.compile(r'(logo|diagram|screenshot|chart|map|box art|teardown|disassembl|inside|internals|circuit|pcb|x-ray|museum|exhibit|ad\b|advert|poster|svg)', re.I)

TOPICS = {
    'dash-cams': ['dashcam car camera', 'dashboard camera windshield'],
    'car-chargers-mounts': ['smartphone holder in car', 'car charger USB', 'phone mount dashboard'],
    'car-audio': ['car stereo head unit', 'car audio radio receiver', 'FM transmitter car'],
    'jump-starters-inflators': ['jump starter', 'tire inflator', 'portable air compressor tyre'],
    'laptops': ['laptop computer on desk', 'notebook computer open'],
    'business-laptops': ['ThinkPad laptop', 'HP EliteBook'],
    'macbooks': ['MacBook Air', 'MacBook Pro'],
    'chromebooks': ['Chromebook laptop'],
    'desktops-workstations': ['desktop computer tower case', 'workstation computer'],
    'all-in-one-mini-pcs': ['all-in-one desktop computer', 'mini PC'],
    'servers': ['tower server computer', 'rack server'],
    'laptop-accessories': ['laptop backpack', 'laptop charger adapter', 'docking station laptop'],
    'consoles': ['video game console', 'PlayStation console', 'Xbox console'],
    'controllers-console-accessories': ['game controller gamepad'],
    'gaming-laptops': ['gaming laptop'],
    'gaming-desktops': ['gaming PC RGB'],
    'gaming-monitors': ['gaming monitor'],
    'gaming-keyboards': ['mechanical keyboard RGB'],
    'gaming-mice': ['gaming mouse'],
    'gaming-headsets': ['gaming headset'],
    'gaming-chairs': ['gaming chair', 'racing style office chair'],
    'streaming-capture': ['Elgato Stream Deck', 'USB condenser microphone', 'capture card HDMI', 'streaming setup microphone camera'],
    'vr-headsets': ['virtual reality headset'],
    'smartphones': ['Android smartphone', 'Samsung Galaxy smartphone'],
    'iphones': ['iPhone'],
    'feature-phones': ['Nokia mobile phone keypad'],
    'tablets': ['tablet computer', 'Android tablet'],
    'smartwatches-wearables': ['smartwatch', 'fitness tracker band'],
    'earbuds-audio': ['wireless earbuds'],
    'mobile-accessories': ['power bank', 'USB phone charger'],
    'processors': ['Intel Core i7 processor', 'AMD Ryzen processor', 'Intel Core i5 CPU', 'CPU processor chip'],
    'motherboards': ['computer motherboard'],
    'graphics-cards': ['GeForce RTX graphics card', 'Radeon graphics card', 'Nvidia GeForce video card', 'graphics card GPU'],
    'memory-ram': ['RAM memory module DDR4'],
    'internal-ssds': ['solid-state drive SSD', 'M.2 NVMe SSD'],
    'hard-drives': ['hard disk drive'],
    'power-supplies': ['ATX power supply unit'],
    'pc-cases-cooling': ['computer case tower glass', 'CPU cooler heatsink fan'],
    'external-storage': ['USB flash drive', 'external hard drive portable'],
    'wifi-routers': ['wireless router antennas'],
    'mesh-wifi': ['mesh wifi router'],
    'network-switches': ['network switch ethernet ports'],
    'access-points': ['UniFi access point', 'wireless access point', 'wireless access point ceiling'],
    '4g-5g-routers': ['LTE router', 'mobile hotspot MiFi'],
    'outdoor-wireless': ['Ubiquiti NanoStation', 'Ubiquiti airMAX', 'outdoor wireless antenna Ubiquiti'],
    'cables-racks': ['ethernet cable', 'network rack cabinet'],
    'printers': ['laser printer', 'inkjet printer'],
    'scanners': ['image scanner flatbed', 'document scanner'],
    'ink-toner-paper': ['toner cartridge', 'ink cartridges printer'],
    'point-of-sale': ['receipt printer', 'barcode scanner handheld'],
    'tft-led-screens': ['computer monitor LCD'],
    'portable-monitors': ['portable monitor laptop'],
    'televisions': ['LED television', 'smart TV'],
    'projectors': ['video projector'],
    'headphones': ['headphones over-ear'],
    'speakers-soundbars': ['bluetooth speaker portable', 'soundbar'],
    'microphones': ['USB microphone', 'lavalier microphone'],
    'webcams': ['webcam'],
    'streaming-devices': ['Chromecast', 'streaming media player TV'],
    'ups': ['uninterruptible power supply UPS'],
    'surge-protection': ['power strip surge protector'],
    'power-stations-solar': ['portable power station'],
    'cctv-cameras': ['CCTV camera', 'security camera dome'],
    'dvr-nvr': ['digital video recorder CCTV', 'network video recorder'],
    'wifi-cameras-doorbells': ['video doorbell', 'home security camera indoor'],
    'access-control-alarms': ['fingerprint reader access control', 'keypad door access'],
    'smart-speakers-displays': ['smart speaker', 'Amazon Echo'],
    'smart-plugs-lighting': ['smart plug', 'smart light bulb'],
    'smart-sensors': ['Aqara sensor', 'Xiaomi Mi temperature humidity sensor', 'Zigbee door sensor', 'smart home hub'],
    'digital-cameras': ['DSLR camera', 'mirrorless camera'],
    'action-cameras-drones': ['GoPro action camera', 'quadcopter drone DJI'],
    'lenses': ['camera lens'],
    'tripods-gimbals-lighting': ['camera tripod', 'ring light'],
    'operating-systems': ['Windows laptop screen'],
    'office-productivity': ['Microsoft Office software box', 'software box retail', 'office work laptop spreadsheet'],
    'security-software': ['antivirus software box', 'software box retail', 'computer security laptop'],
    'keyboards-mice': ['computer keyboard and mouse', 'computer mouse'],
    'cables-adapters-hubs': ['USB hub', 'HDMI cable'],
}


def api(params):
    for i in range(6):
        try:
            url = 'https://commons.wikimedia.org/w/api.php?' + urllib.parse.urlencode({**params, 'format': 'json'})
            with urllib.request.urlopen(urllib.request.Request(url, headers={'User-Agent': UA}), timeout=30) as r:
                d = json.loads(r.read())
            if 'error' not in d:
                return d
        except Exception:  # noqa: BLE001
            pass
        time.sleep(5 + 5 * i)
    return {}


def fetch(url, dest):
    for i in range(3):
        try:
            with urllib.request.urlopen(urllib.request.Request(url, headers={'User-Agent': UA}), timeout=40) as r:
                dest.write_bytes(r.read())
            return True
        except Exception:  # noqa: BLE001
            time.sleep(3 + i * 4)
    return False


def main():
    out = pathlib.Path(sys.argv[1]); out.mkdir(parents=True, exist_ok=True)
    mj = out / 'meta.json'
    meta = json.loads(mj.read_text(encoding='utf-8')) if mj.exists() else {}
    only = set(sys.argv[2:])
    for cat, queries in TOPICS.items():
        if only and cat not in only:
            continue
        if not only and any(k.startswith(cat + '-') for k in meta):
            continue
        picks, seen = [], set()
        for q in queries:
            d = api({'action': 'query', 'generator': 'search', 'gsrsearch': q + ' filetype:bitmap', 'gsrnamespace': 6,
                     'gsrlimit': 40, 'prop': 'imageinfo', 'iiprop': 'url|size|extmetadata|mime', 'iiurlwidth': 960})
            pages = sorted((d.get('query') or {}).get('pages', {}).values(), key=lambda p: p.get('index', 0))
            n_q = 0
            for p in pages:
                ii = (p.get('imageinfo') or [{}])[0]
                em = ii.get('extmetadata', {})
                lic = re.sub('<[^>]+>', '', (em.get('LicenseShortName') or {}).get('value', '')).strip()
                if ii.get('mime') != 'image/jpeg' or not OK.match(lic) or BAD.search(p['title']) or p['title'] in seen:
                    continue
                if min(ii.get('width', 0), ii.get('height', 0)) < 700:
                    continue
                seen.add(p['title'])
                picks.append((p['title'], ii, lic, re.sub('<[^>]+>', '', (em.get('Artist') or {}).get('value', '')).strip()))
                n_q += 1
                if n_q >= (12 // len(queries)) + 1:
                    break
        tiles = []
        for n, (title, ii, lic, artist) in enumerate(picks[:9]):
            f = out / f'{cat}-{n}.jpg'
            if fetch(ii['thumburl'], f):
                meta[f.name] = {'title': title, 'page': ii['descriptionurl'], 'licence': lic, 'artist': artist[:120]}
                tiles.append(f)
            time.sleep(0.5)
        if tiles:
            sheet = Image.new('RGB', (6 * 220, 2 * 190), 'white')
            for i, f in enumerate(tiles):
                im = Image.open(f).convert('RGB'); im.thumbnail((214, 165))
                sheet.paste(im, ((i % 6) * 220 + 3, (i // 6) * 190 + 3))
                ImageDraw.Draw(sheet).text(((i % 6) * 220 + 6, (i // 6) * 190 + 172), f.name, fill='red')
            sheet.save(out / f'sheet-{cat}.jpg', quality=70)
        mj.write_text(json.dumps(meta, indent=1), encoding='utf-8')
        print(cat, len(tiles), flush=True)


if __name__ == '__main__':
    main()
