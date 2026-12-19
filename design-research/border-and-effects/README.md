# Borders, edges & effects

11 blueprints.

### Travelling light border

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/1030339221004936359/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | A light moving around the edge draws attention to one element. |
| Layout structure | Conic-gradient pseudo-element masked to a 2px ring. |
| Image placement | — |
| Colour treatment | Cyan→violet→magenta→orange. |
| Typography | — |
| Background | — |
| Border & edges | 2px animated ring. |
| Hover / animation | Rotates every 8s; off for reduced motion. |
| Responsive behaviour | — |
| AutoCom placement | Spotlight big tile, Gaming Zone big tile, flash sale header. |
| Adaptation for AutoCom | Use once per screen. |
| Implementation status | Implemented — .fx-edge |

### Gradient outline card

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/4593038371292784704/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Static gradient border looks crafted. |
| Layout structure | background: padding-box/border-box gradient trick. |
| Image placement | — |
| Colour treatment | Brand gradient. |
| Typography | — |
| Background | — |
| Border & edges | 1.5px gradient. |
| Hover / animation | — |
| Responsive behaviour | — |
| AutoCom placement | Recommended-for-you wide cards. |
| Adaptation for AutoCom | — |
| Implementation status | Implemented — gradient outline on .reco-grid cards |

### Corner brackets

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/1117244620114617470/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Viewfinder corners frame content like a camera. |
| Layout structure | Four L-shapes via background gradients. |
| Image placement | — |
| Colour treatment | Accent. |
| Typography | — |
| Background | — |
| Border & edges | 14px brackets. |
| Hover / animation | Brackets extend on hover. |
| Responsive behaviour | — |
| AutoCom placement | PDP gallery, skyscraper rail. |
| Adaptation for AutoCom | — |
| Implementation status | Implemented — .fx-corners |

### Cut corner panel

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/979603356463029982/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Clipped corners feel technical/gaming. |
| Layout structure | clip-path polygon with 18px cuts. |
| Image placement | — |
| Colour treatment | — |
| Typography | — |
| Background | — |
| Border & edges | Cut top-right/bottom-left. |
| Hover / animation | — |
| Responsive behaviour | — |
| AutoCom placement | Gaming panels, angle banners. |
| Adaptation for AutoCom | — |
| Implementation status | Implemented — .fx-cut |

### Wave separator

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/450711875208051621/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Curved boundary softens the jump between sections. |
| Layout structure | Inline SVG wave at the bottom of a band. |
| Image placement | — |
| Colour treatment | Next section's colour. |
| Typography | — |
| Background | — |
| Border & edges | Curve. |
| Hover / animation | — |
| Responsive behaviour | Height scales. |
| AutoCom placement | Above the newsletter band (site-wide). |
| Adaptation for AutoCom | — |
| Implementation status | Implemented — .sep-wave in footer.php |

### Angled section edge

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/1107181889670838573/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Slanted edges add pace. |
| Layout structure | clip-path on full-bleed bands. |
| Image placement | — |
| Colour treatment | — |
| Typography | — |
| Background | — |
| Border & edges | 3° slant. |
| Hover / animation | — |
| Responsive behaviour | Smaller slant. |
| AutoCom placement | Homepage Gaming Zone band. |
| Adaptation for AutoCom | — |
| Implementation status | Implemented — .sep-angle on .gz |

### Floating section header tab

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/394979829808086362/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Header sitting on the panel edge looks like a folder tab. |
| Layout structure | Header translateY(-50%) over the panel's top border. |
| Image placement | — |
| Colour treatment | Accent pill. |
| Typography | Bold. |
| Background | — |
| Border & edges | Pill. |
| Hover / animation | — |
| Responsive behaviour | — |
| AutoCom placement | Value grid, recommended section. |
| Adaptation for AutoCom | — |
| Implementation status | Implemented — .sec-tab |

### Side accent rail

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/1114781714045691729/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Vertical coloured line + small label anchors a section. |
| Layout structure | 4px bar left of heading with glowing marker dot. |
| Image placement | — |
| Colour treatment | Section accent. |
| Typography | Kicker. |
| Background | — |
| Border & edges | — |
| Hover / animation | Marker pulse. |
| Responsive behaviour | — |
| AutoCom placement | Section headings site-wide. |
| Adaptation for AutoCom | No numbers (by request). |
| Implementation status | Implemented — .sec-head::before |

### Particle/dot field

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/4611052787969967168/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Fine dots add texture to dark bands. |
| Layout structure | radial-gradient dot pattern. |
| Image placement | — |
| Colour treatment | White 8%. |
| Typography | — |
| Background | Pattern. |
| Border & edges | — |
| Hover / animation | Slow drift. |
| Responsive behaviour | — |
| AutoCom placement | Gaming band, cinematic banner. |
| Adaptation for AutoCom | — |
| Implementation status | Implemented — .pat-dots |

### Metallic frame

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.behance.net/gallery/260035843/Premium-E-commerce-Banner-Design-Epik-Gadget> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Silver gradient border suits premium laptops. |
| Layout structure | Gradient border. |
| Image placement | — |
| Colour treatment | Silver greys. |
| Typography | — |
| Background | — |
| Border & edges | 2px metallic. |
| Hover / animation | Sheen moves on hover. |
| Responsive behaviour | — |
| AutoCom placement | Laptop showcase, brand spot. |
| Adaptation for AutoCom | — |
| Implementation status | Implemented — .fx-metal |

### Scroll reveal

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/926052742129752155/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Sections fading up as they enter feel alive. |
| Layout structure | IntersectionObserver adds .in class. |
| Image placement | — |
| Colour treatment | — |
| Typography | — |
| Background | — |
| Border & edges | — |
| Hover / animation | 12px rise + fade, 500ms; none with reduced motion. |
| Responsive behaviour | — |
| AutoCom placement | Homepage sections. |
| Adaptation for AutoCom | Content visible without JS. |
| Implementation status | Implemented — [data-reveal] |
