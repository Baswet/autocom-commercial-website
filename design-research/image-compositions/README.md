# Image compositions

9 blueprints.

### Circular frame

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/217932069464812957/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Circles soften a grid of rectangles. |
| Layout structure | Square image inside a circle mask. |
| Image placement | object-fit cover. |
| Colour treatment | Tinted ring. |
| Typography | — |
| Background | — |
| Border & edges | border-radius 50%. |
| Hover / animation | Ring grows. |
| Responsive behaviour | Same. |
| AutoCom placement | Category circles, brand spot. |
| Adaptation for AutoCom | — |
| Implementation status | Implemented |

### Offset image stack

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/829858668880391607/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Two or three photos offset like prints gives depth. |
| Layout structure | Stacked cards translated ±12px and rotated. |
| Image placement | Product photos. |
| Colour treatment | White frames. |
| Typography | — |
| Background | Tint. |
| Border & edges | Frame border. |
| Hover / animation | Fan out on hover. |
| Responsive behaviour | Less offset. |
| AutoCom placement | Collage banner; editorial section. |
| Adaptation for AutoCom | — |
| Implementation status | Not built — planned with the collage template |

### Diagonal arrangement

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/734931232946328079/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Products on a diagonal line create movement. |
| Layout structure | Three products stepping up a diagonal. |
| Image placement | Cut-outs. |
| Colour treatment | — |
| Typography | — |
| Background | — |
| Border & edges | — |
| Hover / animation | — |
| Responsive behaviour | Straight row on mobile. |
| AutoCom placement | Float banner. |
| Adaptation for AutoCom | — |
| Implementation status | Implemented — .cb-float |

### Glass-framed product

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/1094022934509521608/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Product inside a frosted pane looks like a display case. |
| Layout structure | Glass card around image. |
| Image placement | Photo. |
| Colour treatment | — |
| Typography | — |
| Background | Gradient. |
| Border & edges | Glass border. |
| Hover / animation | — |
| Responsive behaviour | — |
| AutoCom placement | Spotlight small tiles. |
| Adaptation for AutoCom | — |
| Implementation status | Implemented — .spot-grid .tile |

### Breakout image

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/1090926709802905325/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Product extending beyond the card edge feels 3D. |
| Layout structure | Image translateY(-24px) above card top. |
| Image placement | Cut-out with shadow. |
| Colour treatment | — |
| Typography | — |
| Background | — |
| Border & edges | Card has top padding for overlap. |
| Hover / animation | Rises on hover. |
| Responsive behaviour | Less overlap. |
| AutoCom placement | Float cards; category ads. |
| Adaptation for AutoCom | Only cut-outs (transparent PNG/WebP). |
| Implementation status | Implemented — .cs-float, .ad-cat |

### Gradient-backed product

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/396246467237079669/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Colour behind a product adds energy while keeping it clear. |
| Layout structure | Radial gradient disc behind the photo. |
| Image placement | Photo centred. |
| Colour treatment | Department colour. |
| Typography | — |
| Background | Radial. |
| Border & edges | — |
| Hover / animation | — |
| Responsive behaviour | — |
| AutoCom placement | Tiles; feature tiles. |
| Adaptation for AutoCom | — |
| Implementation status | Implemented — .tile-media::before |

### Dark-background product

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/893331276096259770/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Dark plates for gaming gear. |
| Layout structure | Photo on white inner plate inside dark card (accuracy kept). |
| Image placement | — |
| Colour treatment | — |
| Typography | — |
| Background | — |
| Border & edges | — |
| Hover / animation | — |
| Responsive behaviour | — |
| AutoCom placement | Gaming cards. |
| Adaptation for AutoCom | White inner plate so non-cut-out photos still look clean. |
| Implementation status | Implemented — .cs-tech |

### Full-bleed shop photography

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/1082693566762069480/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | Real environment photo builds trust. |
| Layout structure | Half-width cover photo. |
| Image placement | AutoCom's own shop photo. |
| Colour treatment | — |
| Typography | — |
| Background | — |
| Border & edges | — |
| Hover / animation | — |
| Responsive behaviour | Stacks. |
| AutoCom placement | Editorial about section. |
| Adaptation for AutoCom | Uses AutoCom's counter photo. |
| Implementation status | Implemented — .edit |

### Soft shadow ground

| Field | Blueprint |
|---|---|
| Original inspiration / source | <https://www.pinterest.com/pin/1063342162017641849/> |
| Visual capture | Viewed in Chrome during research (19 Dec 2026); not copied into the repo — open the source link. |
| Why it works | An elliptical shadow under a floating product grounds it. |
| Layout structure | ::after ellipse under image. |
| Image placement | — |
| Colour treatment | rgba(0,0,0,.18). |
| Typography | — |
| Background | — |
| Border & edges | — |
| Hover / animation | Shadow shrinks as product rises. |
| Responsive behaviour | — |
| AutoCom placement | Float cards, banners. |
| Adaptation for AutoCom | — |
| Implementation status | Implemented — .shadow-ground |
