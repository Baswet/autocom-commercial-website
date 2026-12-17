"""AutoCom marketplace category tree.

Top-level departments with their subcategories. Existing AutoCom categories are kept
(same slug) and attached to a department so no existing data or URL is lost:
  laptops, desktops-workstations -> computing; tft-led-screens -> monitors-displays;
  printers, point-of-sale -> printers-office; tablets -> phones-tablets;
  networking, cctv-security, ups-power, accessories-peripherals stay top-level departments.

Each entry: slug, name, icon, description, filters (spec keys offered as filters), children.
Children: (slug, name, description)
"""

DEPARTMENTS = [
    {
        "slug": "computing", "name": "Computing", "icon": "laptop",
        "description": "Laptops, desktops, all-in-ones, mini PCs, servers and laptop accessories.",
        "filters": ["Processor", "Memory", "Storage", "Display", "Operating system", "Graphics"],
        "children": [
            ("laptops", "Laptops", "Everyday and student laptops from HP, Dell, Lenovo, ASUS, Acer and more."),
            ("business-laptops", "Business Laptops", "EliteBook, Latitude, ThinkPad and ProBook laptops for work."),
            ("macbooks", "MacBooks & Apple", "MacBook Air, Mac mini and iMac."),
            ("chromebooks", "Chromebooks", "ChromeOS laptops for school and simple everyday use."),
            ("desktops-workstations", "Desktops & Workstations", "Office towers, small-form-factor desktops and workstations."),
            ("all-in-one-mini-pcs", "All-in-One & Mini PCs", "Space-saving all-in-one computers, tiny PCs and single-board computers."),
            ("servers", "Servers & NAS", "Tower servers and network-attached storage for small businesses."),
            ("laptop-accessories", "Laptop Accessories", "Chargers, docking stations, stands and bags."),
        ],
    },
    {
        "slug": "gaming", "name": "Gaming", "icon": "gamepad",
        "description": "Consoles, gaming laptops and PCs, monitors, keyboards, mice, headsets, VR and streaming gear.",
        "filters": ["Platform", "Connectivity", "Processor", "Graphics", "Display", "Storage"],
        "children": [
            ("consoles", "Consoles", "PlayStation, Xbox and Nintendo consoles."),
            ("controllers-console-accessories", "Controllers & Console Accessories", "DualSense, Xbox and Nintendo controllers and remote players."),
            ("gaming-laptops", "Gaming Laptops", "RTX-powered gaming laptops from ASUS, Lenovo, MSI, Acer, HP and Alienware."),
            ("gaming-desktops", "Gaming Desktops", "Ready-built gaming towers."),
            ("gaming-monitors", "Gaming Monitors", "High-refresh-rate monitors for PC and console."),
            ("gaming-keyboards", "Gaming Keyboards", "Mechanical and RGB gaming keyboards."),
            ("gaming-mice", "Gaming Mice", "Wired and wireless gaming mice."),
            ("gaming-headsets", "Gaming Headsets", "Headsets for PC, PlayStation, Xbox and Switch."),
            ("gaming-chairs", "Gaming Chairs", "Gaming chairs for long sessions."),
            ("streaming-capture", "Streaming & Capture", "Capture cards, stream controllers, microphones and webcams for creators."),
            ("vr-headsets", "VR Headsets", "Virtual and mixed reality headsets."),
        ],
    },
    {
        "slug": "phones-tablets", "name": "Phones & Tablets", "icon": "phone-device",
        "description": "Smartphones, iPhones, feature phones, tablets, smartwatches and mobile accessories.",
        "filters": ["Storage", "Memory", "Display", "Main camera", "Battery", "Operating system"],
        "children": [
            ("smartphones", "Android Smartphones", "Samsung, Tecno, Infinix, Xiaomi and Google phones."),
            ("iphones", "iPhones", "Apple iPhone models."),
            ("feature-phones", "Feature Phones", "Simple, long-lasting button phones."),
            ("tablets", "Tablets", "iPad, Samsung Galaxy Tab and Android tablets."),
            ("smartwatches-wearables", "Smartwatches & Wearables", "Smartwatches and fitness watches."),
            ("earbuds-audio", "Earbuds", "True wireless earbuds."),
            ("mobile-accessories", "Chargers & Power Banks", "Phone chargers and power banks."),
        ],
    },
    {
        "slug": "components-storage", "name": "Components & Storage", "icon": "chip",
        "description": "Processors, motherboards, graphics cards, memory, SSDs, hard drives, power supplies, cases, cooling and external storage.",
        "filters": ["Interface", "Capacity", "Socket", "Memory", "Form factor"],
        "children": [
            ("processors", "Processors", "AMD Ryzen and Intel Core desktop processors."),
            ("motherboards", "Motherboards", "AM4, AM5 and LGA1700 motherboards."),
            ("graphics-cards", "Graphics Cards", "NVIDIA GeForce RTX and AMD Radeon graphics cards."),
            ("memory-ram", "Memory (RAM)", "DDR4 and DDR5 desktop and laptop memory."),
            ("internal-ssds", "Internal SSDs", "NVMe and SATA solid-state drives."),
            ("hard-drives", "Hard Drives", "Desktop and surveillance hard drives."),
            ("power-supplies", "Power Supplies", "ATX power supplies."),
            ("pc-cases-cooling", "PC Cases & Cooling", "Cases, CPU coolers and fans."),
            ("external-storage", "External Storage", "Portable drives, flash drives and memory cards."),
        ],
    },
    {
        "slug": "networking", "name": "Networking", "icon": "wifi",
        "description": "Wi-Fi routers, mesh systems, switches, access points, 4G routers, outdoor links, cabling and racks from TP-Link, Ubiquiti, MikroTik and Cisco.",
        "filters": ["Wi-Fi standard", "Ports", "Speed", "PoE", "Type"],
        "children": [
            ("wifi-routers", "Wi-Fi Routers", "Home and office wireless routers."),
            ("mesh-wifi", "Mesh Wi-Fi", "Whole-home mesh Wi-Fi systems."),
            ("network-switches", "Network Switches", "Unmanaged, smart and managed switches."),
            ("access-points", "Access Points", "Ceiling and wall Wi-Fi access points."),
            ("4g-5g-routers", "4G/5G Routers", "SIM-card routers for mobile broadband."),
            ("outdoor-wireless", "Outdoor Wireless", "Point-to-point and CPE radios."),
            ("cables-racks", "Cabling, Racks & Tools", "Cat6 cable, patch panels and network cabinets."),
        ],
    },
    {
        "slug": "printers-office", "name": "Printers & Office", "icon": "printer",
        "description": "Laser and ink tank printers, multifunction printers, scanners, ink and toner, paper, POS and barcode equipment.",
        "filters": ["Print technology", "Functions", "Connectivity", "Print speed"],
        "children": [
            ("printers", "Printers", "Laser, inkjet and ink tank printers."),
            ("scanners", "Scanners", "Flatbed and document scanners."),
            ("ink-toner-paper", "Ink, Toner & Paper", "Ink bottles, toner cartridges and printing paper."),
            ("point-of-sale", "Point of Sale", "Receipt printers, label printers and barcode scanners."),
        ],
    },
    {
        "slug": "monitors-displays", "name": "Monitors & TVs", "icon": "desktop",
        "description": "Office and 4K monitors, portable monitors, smart TVs, projectors and screens.",
        "filters": ["Screen size", "Resolution", "Refresh rate", "Panel"],
        "children": [
            ("tft-led-screens", "Monitors", "Office, design and 4K monitors."),
            ("portable-monitors", "Portable Monitors", "USB-C portable monitors."),
            ("televisions", "Smart TVs", "4K and Full HD smart televisions."),
            ("projectors", "Projectors & Screens", "Projectors and projector screens."),
        ],
    },
    {
        "slug": "audio-entertainment", "name": "Audio & Video", "icon": "headphones",
        "description": "Headphones, Bluetooth speakers, soundbars, microphones, webcams and streaming devices.",
        "filters": ["Connectivity", "Battery", "Type"],
        "children": [
            ("headphones", "Headphones", "Over-ear and on-ear headphones."),
            ("speakers-soundbars", "Speakers & Soundbars", "Bluetooth speakers, party speakers and soundbars."),
            ("microphones", "Microphones", "USB, vocal and lavalier microphones."),
            ("webcams", "Webcams", "Webcams for meetings and streaming."),
            ("streaming-devices", "Streaming Devices", "TV boxes and media streamers."),
        ],
    },
    {
        "slug": "ups-power", "name": "Power & UPS", "icon": "bolt",
        "description": "UPS units, surge protection, portable power stations and solar accessories.",
        "filters": ["Capacity", "Output", "Type"],
        "children": [
            ("ups", "UPS", "Uninterruptible power supplies for computers and networks."),
            ("surge-protection", "Surge Protection & Extensions", "Surge protectors and power extensions."),
            ("power-stations-solar", "Power Stations & Solar", "Portable power stations and solar panels."),
        ],
    },
    {
        "slug": "cctv-security", "name": "CCTV & Security", "icon": "eye",
        "description": "Analogue and IP CCTV cameras, DVRs, NVRs, Wi-Fi cameras, doorbells, access control and alarms.",
        "filters": ["Resolution", "Type", "Channels", "Connectivity"],
        "children": [
            ("cctv-cameras", "CCTV Cameras", "Turbo HD and IP cameras."),
            ("dvr-nvr", "DVR & NVR Recorders", "Recorders for analogue and IP cameras."),
            ("wifi-cameras-doorbells", "Wi-Fi Cameras & Doorbells", "Plug-in Wi-Fi cameras and video doorbells."),
            ("access-control-alarms", "Access Control & Alarms", "Biometric terminals and alarm kits."),
        ],
    },
    {
        "slug": "smart-home", "name": "Smart Home", "icon": "home",
        "description": "Smart speakers and displays, smart plugs, bulbs, switches and sensors.",
        "filters": ["Connectivity", "Works with"],
        "children": [
            ("smart-speakers-displays", "Smart Speakers & Displays", "Voice assistants and smart displays."),
            ("smart-plugs-lighting", "Smart Plugs & Lighting", "Wi-Fi plugs, bulbs and switches."),
            ("smart-sensors", "Sensors & Automation", "Contact sensors, hubs and automation."),
        ],
    },
    {
        "slug": "cameras-photography", "name": "Cameras & Drones", "icon": "camera",
        "description": "Mirrorless and DSLR cameras, action cameras, drones, lenses, gimbals, tripods and lighting.",
        "filters": ["Sensor", "Video", "Mount"],
        "children": [
            ("digital-cameras", "Mirrorless & DSLR", "Mirrorless and DSLR cameras."),
            ("action-cameras-drones", "Action Cameras & Drones", "GoPro, DJI action cameras and drones."),
            ("lenses", "Lenses", "Camera lenses."),
            ("tripods-gimbals-lighting", "Tripods, Gimbals & Lighting", "Support and lighting for photo and video."),
        ],
    },
    {
        "slug": "software", "name": "Software", "icon": "disc",
        "description": "Genuine Windows, Microsoft 365 and Office licences and security software.",
        "filters": ["Licence", "Devices"],
        "children": [
            ("operating-systems", "Operating Systems", "Genuine Windows licences."),
            ("office-productivity", "Office & Productivity", "Microsoft 365 and Office."),
            ("security-software", "Antivirus & Security", "Internet security suites."),
        ],
    },
    {
        "slug": "accessories-peripherals", "name": "Accessories", "icon": "mouse",
        "description": "Keyboards, mice, combos, USB hubs, cables and adapters.",
        "filters": ["Connectivity", "Type"],
        "children": [
            ("keyboards-mice", "Keyboards & Mice", "Wired and wireless keyboards, mice and combos."),
            ("cables-adapters-hubs", "Cables, Hubs & Adapters", "HDMI cables, USB-C hubs and adapters."),
        ],
    },
]
