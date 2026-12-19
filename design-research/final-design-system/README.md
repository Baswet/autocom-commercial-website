# AutoCom design language v6 — component guide

One calm base, many bold campaign worlds. Shopping surfaces (cards, filters, cart, checkout) stay on
white and brand blue so prices and buttons read instantly; campaigns get their own colour, type and
motion so the marketplace feels alive. Files: `public/assets/css/experience.css` (v5 tokens/chrome) and
`public/assets/css/v6.css` (this guide). Effects are opt-in classes; every animation stops under
`prefers-reduced-motion`.

## Tokens
| Token | Value | Use |
|---|---|---|
| `--brand` / `--accent` | #0b4ea2 / #16b8d4 | Base brand, links, section rails |
| `--act` | #ff7a1a | Add to cart, Search, checkout actions |
| `--hot` | #ff3d5a | Price drops, flash sales |
| `--ink-900` | #0b1020 | Dark panels, active tabs |
| `--cyan` `--violet` `--magenta` | neon trio | Gaming / futuristic worlds only |
| `--metal` | silver gradient | Premium brand frames |
| Radii | 8 / 12 / 20 / 28px | inputs / cards / panels / campaigns |
| Section gap | `--sec-gap` 20px | between homepage sections |

Type: Inter (self-hosted). Headings 900 weight with −0.02em tracking; prices use tabular numerals.
Section headings carry a gradient side rail with a glowing marker — **no numbering** anywhere.

## Product card families (`views/partials/product-card.php`, `style` parameter)
| Style | Look | Used for |
|---|---|---|
| `std` | White card, hover glow | Default grids and rails |
| `float` | Photo lifts above a gradient card | Homepage Hot Picks |
| `tech` | Dark violet surface, white photo plate, neon edge | Gaming rails, gaming category grids |
| `retail` | Red top stripe, bold price, wiggling drop badge | Flash Sales, Today's deals |
| `minimal` | Hairline border, no shadow | Computers rail, Explore tabs |
| `editorial` | Oversized outline brand word behind the photo | Audio rail |
| `wide` | Horizontal row with gradient outline | Recommended for you, list view |
| `campaign` | Ribbon with the promotion's name | Weekly deals |
| `.grid-asym` | Bento spans (2×2 hero, wide row) | New & noteworthy |

Deal display is centralised in `deal_info()` (app/helpers.php): a price drop appears only when staff set
AutoCom's own price below the previous price recorded on an approved, running promotion. Demo promotions
(titled `[Demo]`) are labelled "Demo deal" and are ignored when `APP_ENV=production`.

## Campaign templates (`views/partials/campaign.php`, data in `app/Banners/campaigns.php`)
| Template | Composition | Placement |
|---|---|---|
| `cinematic` | Products emerging from a dark dotted field with breathing glow | Gaming page, Consoles category |
| `trails` | Cut-outs over a blue→violet gradient with travelling light streaks | Homepage, Phones category |
| `split` | Two-tone halves with products straddling a seam | Homepage |
| `bigtype` | Giant word behind a cut-out | Gaming page, Gaming department |
| `float` | Rotated, bobbing cut-outs with price tags and ground shadows | Homepage, Accessories |
| `cover` | Magazine masthead, framed product, cover-line links | Homepage, Computing |
| `angle` | Diagonal wedge, cut corners, italic caps | Gaming page, Controllers |
| `road` | Dusk sky and moving road lines; device + product minis | Homepage, Car Electronics |
| `room` | Original CSS room illustration with pulsing hotspots → categories | Homepage, Smart home |
| `wall` | TV on a teal wall with screen glow and console | Homepage, Monitors & TVs |
| `wave` | Photo in a circular glass frame with expanding sound rings | Homepage, Audio |
| `glass` | Frosted pane over drifting colour blobs | Streaming devices category |

Plus the v4 banner library (`views/partials/ad.php`): 6 hero styles, seasonal panels, strips, 12 category
adverts and product adverts — 20+ distinct structures in total, never the same layout twice on a page.

## Advertising placements
| Placement | Component | Rule |
|---|---|---|
| Hero side stack | `.hero-side` | Real services only (WhatsApp, repairs, deals) |
| Rail + side campaign | `.rail-with-side` (left or `.rws-right`) | Department advert beside its products |
| Mini promo trio | `.mini-promos` | Asymmetric corners; scrolls on mobile |
| Ticker strip | `.ticker` | Real store messages; pauses on hover |
| Sticky skyscraper | `.ad-rail` (listing sidebar) | Desktop only; matches the department |
| Grid insert | `.grid-insert` (after the 8th product) | Only when a page has 12+ products |
| Department campaign | campaign above category results | Clean first page only |
| Product pages | one product advert below carousels | Never above the buy box |

## Edges, surfaces & effects
`.fx-edge` travelling light border · `.fx-outline` gradient outline · `.fx-metal` metallic frame ·
`.fx-corners` viewfinder brackets · `.fx-cut` clipped corners · `.fx-glass` frosted glass ·
`.fx-sweep` light sweep · `.pat-dots` / `.pat-grid` textures · `.shadow-ground` floating shadow ·
`.sep-wave` / `.sep-angle` section transitions · `.sec-tab` floating header tab · `[data-reveal]` scroll reveal.
Use at most one travelling-light element per screen.

## Marketplace sections (homepage order)
Hero + side stack → USPs → Flash Sales (timed promotion only) → ticker → categories → mini promos →
Hot Picks with side campaign → Price drops board + Today's deals → Spotlight → phones campaign + rail →
split banner → computers rail with side campaign → magazine cover → Gaming Zone → departments →
New & noteworthy (bento) → TV wall + rail → audio wave + rail → car road + rail → smart-home room →
value grid → accessories float → Recommended for you (from this session's views) → Weekly deals (open
promotion only) → brand spotlight → brand wall → Explore more tabs → recently viewed → editorial.

## Honest-labelling decisions
- No "Best sellers", "Top rated" or "Customer favourites": AutoCom has no sales or rating data. Used "Hot
  Picks" (staff selection), "New & noteworthy", "Recommended for you" (based on the shopper's own views).
- Sort label "Recommended" instead of "Popularity".
- Flash Sales/Weekly Deals/Price drops appear only with approved promotions; countdowns use the
  promotion's real end date. The preview build shows labelled demo deals (`php bin/seed-demo-deals.php`,
  undo with `--undo`); the seeder refuses to run in production.

## Adding things
- **New campaign:** add an entry to `app/Banners/campaigns.php` choosing a `tpl`; reference products by slug
  (their live price is shown) and cut-outs only for the exact product or a category link.
- **New card family:** add a `.cs-<name>` block in v6.css and pass `'card' => '<name>'` to the rail partial
  or `'style' => '<name>'` to the product-card partial.
