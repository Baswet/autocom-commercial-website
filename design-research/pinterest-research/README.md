# Marketplace & page structure

10 blueprints.

### Bento storefront grid

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/247909154485706654/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Mixes one large hero tile with smaller category and product tiles so the first screen feels full without one dominant grid. |
| Layout structure | CSS grid, 4 columns; hero spans 2x2, side tiles 1x1, a wide tile spans 2x1. |
| Image placement | Isolated product photos anchored bottom-right of each tile, overflowing the padding slightly. |
| Colour treatment | White base, one saturated accent per tile (red, blue, mint). |
| Typography | Heavy 800-900 headings, small uppercase kicker above. |
| Background | Flat tints per tile. |
| Border & edges | 20px radius, no border, soft shadow. |
| Hover / animation | Tile lifts 3px and image scales 1.04 on hover. |
| Responsive behaviour | 2 columns at 900px, single column under 560px with hero first. |
| AutoCom placement | Homepage 'Shop the departments' bento. |
| Adaptation for AutoCom | Tiles link to real departments with AutoCom's own category photos or product cut-outs. |
| Implementation status | Implemented — department advert grid (.ad-cats-grid, 'Explore Our Departments') with mixed tile tones |

### Blue-white electronics storefront

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/1126462925578360240/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Clean blue/white palette keeps dense product information readable. |
| Layout structure | Hero row with side promos, category chips row, then product rails. |
| Image placement | Products on white, centred, contain-fit. |
| Colour treatment | Brand blue #0b4ea2 with white and pale-blue tints. |
| Typography | Inter 700 headings, 14px body. |
| Background | #f2f3f6 page, white cards. |
| Border & edges | 12px radius cards. |
| Hover / animation | Minimal; hover shadow. |
| Responsive behaviour | Rails become swipeable. |
| AutoCom placement | Global page shell. |
| Adaptation for AutoCom | Already AutoCom's base palette; keep as the calm layer between bold campaigns. |
| Implementation status | Implemented — store.css + experience.css tokens |

### Computer store hero with side stack

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/1102537552562992625/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Main campaign plus stacked smaller promos uses the full first-screen width. |
| Layout structure | Grid 1fr 260px; side column three equal promo cards. |
| Image placement | Large product cut-out in the hero; icons in side cards. |
| Colour treatment | Each side card its own gradient. |
| Typography | Short 2-4 word card titles. |
| Background | Gradients. |
| Border & edges | 12px radius. |
| Hover / animation | Light sweep across one side card. |
| Responsive behaviour | Side cards move under the hero in a 3-up row, then stack. |
| AutoCom placement | Homepage hero row. |
| Adaptation for AutoCom | Side cards: WhatsApp ordering, repairs, deals — real services only. |
| Implementation status | Implemented — .hero-row / .hero-side |

### Smart-life storefront with category circles

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/217932069464812957/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Round category images read as 'tap to browse' and add rhythm after the hero. |
| Layout structure | Horizontal row of circles with labels; scrolls on mobile. |
| Image placement | Product photo cropped inside a circle with a tinted ring. |
| Colour treatment | Soft mint panel behind. |
| Typography | 13px semibold labels. |
| Background | Tinted panel. |
| Border & edges | Circular frames with 3px ring on hover. |
| Hover / animation | Ring colour change and slight zoom. |
| Responsive behaviour | Horizontal scroll with snap. |
| AutoCom placement | Homepage quick categories; gaming categories. |
| Adaptation for AutoCom | Uses AutoCom department images; no item counts. |
| Implementation status | Implemented — .circles |

### Jumia flash-sales strip

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.jumia.co.ke/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Red header bar with timer instantly signals limited deals. |
| Layout structure | Full-width red header with title, timer, See All; product carousel below. |
| Image placement | Square product images on white cards. |
| Colour treatment | Red #e0233a header, white cards, orange discount chips. |
| Typography | Bold title, monospace-ish timer digits. |
| Background | Red header, white body. |
| Border & edges | Square top corners on the strip, rounded cards. |
| Hover / animation | Timer ticks each second. |
| Responsive behaviour | Carousel swipes; timer wraps under title. |
| AutoCom placement | Homepage Flash Sales; /deals. |
| Adaptation for AutoCom | Timer only shows when an approved promotion has an end date; otherwise the section shows without a timer or not at all. |
| Implementation status | Implemented — .flash in home.php |

### Jumia category landing with top-deals rail

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.jumia.co.ke/laptops/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Puts the most attractive products above filters, so the page never opens on a plain grid. |
| Layout structure | Breadcrumb, tinted rail, then filter sidebar + grid. |
| Image placement | Standard cards. |
| Colour treatment | Tinted rail background. |
| Typography | 'Top picks | Laptops' style title. |
| Background | Rail tint. |
| Border & edges | Rounded rail panel. |
| Hover / animation | Carousel. |
| Responsive behaviour | Rail swipes. |
| AutoCom placement | Category pages. |
| Adaptation for AutoCom | 'Top picks' rather than 'Best sellers' because AutoCom has no sales ranking. |
| Implementation status | Implemented — listing.php topPicks |

### Jumia PDP delivery & returns box

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.jumia.co.ke/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Answers 'how do I get it' next to the buy button. |
| Layout structure | Side box with location selects and rows for pickup, door delivery, returns, warranty. |
| Image placement | Line icons. |
| Colour treatment | Neutral with green 'free' chip. |
| Typography | Small 13px rows. |
| Background | White. |
| Border & edges | Card with dividers. |
| Hover / animation | Select changes the delivery text. |
| Responsive behaviour | Moves below the buy box. |
| AutoCom placement | Product pages. |
| Adaptation for AutoCom | Fees agreed on the order call; no invented dates. |
| Implementation status | Implemented — #delivery panel |

### Dark product-launch site

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/893331276096259770/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Black canvas with one warm accent makes products glow. |
| Layout structure | Full-bleed dark band, oversized headline left, product right. |
| Image placement | Product emerging from darkness with rim light. |
| Colour treatment | #070b1a base, orange accent. |
| Typography | Display 900 weight, tight tracking. |
| Background | Radial glow behind product. |
| Border & edges | None — full bleed. |
| Hover / animation | Slow glow pulse (disabled for reduced motion). |
| Responsive behaviour | Product above text on mobile. |
| AutoCom placement | Homepage Spotlight; cinematic banner. |
| Adaptation for AutoCom | Uses real featured products with their own photos. |
| Implementation status | Implemented — .spot, .cb-cinematic |

### Green-black fintech landing

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/935482153865056813/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Grid-line pattern + neon green gives a technical, precise feel. |
| Layout structure | Centered headline over a faint grid. |
| Image placement | UI cards floating. |
| Colour treatment | Black with lime accent. |
| Typography | Large centred headline. |
| Background | 1px grid pattern at 6% opacity. |
| Border & edges | Thin lime outlines. |
| Hover / animation | None needed. |
| Responsive behaviour | Grid pattern scales. |
| AutoCom placement | Section backgrounds. |
| Adaptation for AutoCom | Grid pattern behind the homepage 'Explore more' tabs. |
| Implementation status | Implemented — .pat-grid on .explore |

### Futuristic phone with light trails

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/1119003838692091027/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Blue/purple rim light around a phone suggests speed and premium hardware. |
| Layout structure | Centred device with light streaks behind. |
| Image placement | Phone cut-out at an angle. |
| Colour treatment | Blue-violet gradient. |
| Typography | Minimal. |
| Background | Light-trail streaks (CSS gradients). |
| Border & edges | — |
| Hover / animation | Streaks drift slowly. |
| Responsive behaviour | Scales with container. |
| AutoCom placement | Smartphone campaign banner. |
| Adaptation for AutoCom | Built with CSS streaks behind AutoCom's iPhone cut-outs. |
| Implementation status | Implemented — .cb-trails |
