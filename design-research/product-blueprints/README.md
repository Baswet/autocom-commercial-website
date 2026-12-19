# Product cards & product presentation

11 blueprints.

### Floating premium card

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/1063342162017641849/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Product photo appears to hover above its card, which feels premium. |
| Layout structure | Card with image area that overlaps the top edge by 16px. |
| Image placement | Contain-fit photo with drop-shadow filter, offset upward. |
| Colour treatment | White card on pale tint. |
| Typography | Name 600, price 800. |
| Background | Subtle radial highlight behind the photo. |
| Border & edges | 18px radius, no border. |
| Hover / animation | Image rises 6px on hover, shadow grows. |
| Responsive behaviour | Overlap reduced to 8px on mobile. |
| AutoCom placement | Card family A — 'float' (homepage Hot Picks). |
| Adaptation for AutoCom | Works with white-background product photos. |
| Implementation status | Implemented — .cs-float |

### Dark tech glow card

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/926052742129752155/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Dark surface with a glowing edge makes gaming and high-end gear feel energetic. |
| Layout structure | Standard card proportions. |
| Image placement | Photo on a white inner plate so the product stays accurate. |
| Colour treatment | #120a2e surface, violet/cyan glow. |
| Typography | White text, cyan price. |
| Background | Radial violet glow. |
| Border & edges | 1px violet border; glow on hover. |
| Hover / animation | Border glow intensifies. |
| Responsive behaviour | Same. |
| AutoCom placement | Card family B/J — 'tech' and 'dark' (gaming, consoles). |
| Adaptation for AutoCom | Used inside the Gaming Zone and gaming rails. |
| Implementation status | Implemented — .cs-tech |

### Colourful retail deal card

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/753438212706932779/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Bright discount badge and bold price make offers obvious. |
| Layout structure | Badge top-left, price block with old price and saving. |
| Image placement | Square photo. |
| Colour treatment | Orange/red badge, black price. |
| Typography | Price 900 weight. |
| Background | White. |
| Border & edges | 12px radius, coloured top stripe. |
| Hover / animation | Badge wiggles once on hover (off for reduced motion). |
| Responsive behaviour | Same. |
| AutoCom placement | Card family C — 'retail' (Flash Sales, Price Drops). |
| Adaptation for AutoCom | Badge and old price only when a real previous price exists. |
| Implementation status | Implemented — .cs-retail |

### Minimal product card

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/1106478202224734197/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Lots of air and thin lines let the photography speak. |
| Layout structure | Image, name, price; no badges. |
| Image placement | Large photo on #f7f7f8. |
| Colour treatment | Monochrome. |
| Typography | Light 500 name. |
| Background | Off-white. |
| Border & edges | 1px #ececf0 border, 10px radius. |
| Hover / animation | Border darkens. |
| Responsive behaviour | Same. |
| AutoCom placement | Card family D — 'minimal' (Apple/premium brand rails). |
| Adaptation for AutoCom | Used for 'More from this brand'. |
| Implementation status | Implemented — .cs-minimal |

### Editorial product card

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/1082693566762916156/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Big image with oversized brand word behind feels like a magazine. |
| Layout structure | Tall card; brand word as background text. |
| Image placement | Photo overlaps the background word. |
| Colour treatment | Cream/sand tones. |
| Typography | Brand in 64px outline text. |
| Background | Sand. |
| Border & edges | 0 radius top, 24px bottom. |
| Hover / animation | Background word slides 8px. |
| Responsive behaviour | Word size scales with clamp(). |
| AutoCom placement | Card family E — 'editorial' (editorial campaign section). |
| Adaptation for AutoCom | Brand word from product brand. |
| Implementation status | Implemented — .cs-editorial |

### Feature product with supporting tiles

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.behance.net/gallery/258818805/TonixTech-online-store> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | One hero product and small siblings create hierarchy. |
| Layout structure | 2x2 big tile + four small tiles. |
| Image placement | Large photo, smaller thumbnails. |
| Colour treatment | Dark section, white tiles. |
| Typography | Large product name. |
| Background | Dark gradient. |
| Border & edges | Animated gradient border on the big tile. |
| Hover / animation | Border light travels. |
| Responsive behaviour | Stacks. |
| AutoCom placement | Card family F (Spotlight, Gaming Zone). |
| Adaptation for AutoCom | Products from featured/gaming sets. |
| Implementation status | Implemented — tile.php lg + .spot |

### Wide horizontal card

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.behance.net/gallery/240115999/DJ-Audio-Tech-Electronic-Store-UI-UX-App-Web-Design> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Horizontal cards fit more text and work as list results. |
| Layout structure | Image left 120px, details right, add button end. |
| Image placement | Square thumb. |
| Colour treatment | White. |
| Typography | Name 2 lines, price large. |
| Background | White. |
| Border & edges | 12px radius. |
| Hover / animation | Hover tint. |
| Responsive behaviour | Full width on mobile. |
| AutoCom placement | Card family G — 'wide' (Recommended for you, list view in search). |
| Adaptation for AutoCom | List/grid toggle on listing pages. |
| Implementation status | Implemented — .cs-wide, list toggle |

### Asymmetric bento product grid

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/1102537552562992625/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Mixed tile sizes break the monotony of equal grids. |
| Layout structure | Grid with every 5th card spanning 2 columns. |
| Image placement | Wide tiles show the photo larger with copy beside it. |
| Colour treatment | Alternating tints. |
| Typography | Same as base card. |
| Background | Tints. |
| Border & edges | Mixed radii. |
| Hover / animation | Hover lift. |
| Responsive behaviour | Spans reset on mobile. |
| AutoCom placement | Card family H — 'asym' (Trending collection). |
| Adaptation for AutoCom | CSS nth-child spans; no change to product data. |
| Implementation status | Implemented — .grid-asym (homepage 'New & noteworthy') |

### Campaign offer card

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/645562927877363485/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Offer text and timer inside the card connect it to the campaign. |
| Layout structure | Card with offer ribbon and campaign name. |
| Image placement | Square photo. |
| Colour treatment | Campaign colour ribbon. |
| Typography | Ribbon uppercase. |
| Background | White. |
| Border & edges | Ribbon folds over the edge. |
| Hover / animation | — |
| Responsive behaviour | Same. |
| AutoCom placement | Card family I — 'campaign' (promotion pages). |
| Adaptation for AutoCom | Ribbon text is the approved promotion title. |
| Implementation status | Implemented — .cs-campaign |

### Hover alternate view

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.behance.net/gallery/258670447/Smart-Watch-E-Commerce-Product-Design> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Second photo on hover shows another angle without leaving the grid. |
| Layout structure | Two stacked images in the media box. |
| Image placement | Second image fades in. |
| Colour treatment | — |
| Typography | — |
| Background | — |
| Border & edges | — |
| Hover / animation | Crossfade 250ms. |
| Responsive behaviour | Disabled on touch. |
| AutoCom placement | All card families when a product has 2+ own photos. |
| Adaptation for AutoCom | Uses real second product image only. |
| Implementation status | Implemented — .card-p-alt |

### PDP floating gallery

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/1063342162017641849/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Large photo on a soft gradient plate with thumbnails rail feels premium. |
| Layout structure | Thumb rail + stage. |
| Image placement | Contain-fit, zoom on hover. |
| Colour treatment | Pale gradient plate. |
| Typography | — |
| Background | Radial gradient. |
| Border & edges | Corner brackets on the stage. |
| Hover / animation | Zoom follows the cursor. |
| Responsive behaviour | Thumbs become a row. |
| AutoCom placement | Product pages. |
| Adaptation for AutoCom | Hover zoom + click lightbox already exist; plate and brackets added. |
| Implementation status | Implemented — .pdp3-gallery |
