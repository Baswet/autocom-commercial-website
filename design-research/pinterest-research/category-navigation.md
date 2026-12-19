# Category & shortcut research — 19 Dec 2026 (homepage refinement)

Six Pinterest searches, 29 distinct references (viewed in Chrome, not downloaded).

| Search | References |
|---|---|
| ecommerce category grid ui compact tiles | /pin/1110067008189585666/, /pin/1026961521304597527/, /pin/989032768186397855/, /pin/518054763408490039/, /pin/742882901072885439/ |
| electronics store shop by category section design | /pin/1102537552562992625/, /pin/247909154485706654/, /pin/1052505375442004521/, /pin/1098456165404172596/ |
| category cards icons rounded web design marketplace | /pin/771452611196110313/, /pin/1083326885407240476/, /pin/702209766933901514/, /pin/842313936538414188/, /pin/1087197166316884109/, /pin/606086062360946116/ |
| minimalist category navigation electronics website icons | /pin/1001347298407954064/, /pin/1005287948047151662/, /pin/713257659729337839/ |
| shop by category horizontal cards image left ui | /pin/787778159807354056/, /pin/967851776192060655/, /pin/917608492812100998/, /pin/1092334084658658180/, /pin/702209766937235029/, /pin/646477721557772922/ |
| promo shortcut cards small banners ecommerce homepage | /pin/1002050985863003678/, /pin/1082693566762916156/, /pin/320670435980762495/, /pin/1099230221587911792/, /pin/1093952565738073681/ |

## Selected ideas → AutoCom implementation
| Blueprint | Source | What we took | Where |
|---|---|---|---|
| Pastel horizontal category tile | /pin/702209766933901514/ | Soft tinted tile, name beside a small image, no large photo | `.cat-tiles` (homepage) |
| Rounded card grid with icon well | /pin/1083326885407240476/ | Consistent 56px rounded-square image well, 1px border, light surface | `.cat-tile-img` |
| Minimal line icons | /pin/1001347298407954064/ | Clean outline icon when a department has no photo (Software, Car Electronics) | icon fallback |
| Compact storefront category row | /pin/1102537552562992625/ | Small product imagery, 5-across scanning on desktop | grid 5 columns |
| Split image promo tile | /pin/1002050985863003678/ | Text left, small image right on a coloured band | `.shortcuts` |
| Hover affordance | /pin/1110067008189585666/ | Border turns brand blue, tile lifts 2px, arrow slides in | hover states |

Result: Shop by Category from 664px to about 250px tall on desktop; the three shortcuts from 78px oversized
bars to compact 88px image-and-text tiles. AutoCom Edit and AutoCom Spotlight removed from the homepage.
