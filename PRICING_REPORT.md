# AutoCom pricing research — updated 18 Dec 2026

**What these prices are:** indicative Kenyan market prices, not AutoCom's selling prices. The site labels each one "Indicative market price" and names the retailer and the date it was researched. AutoCom confirms its own price and stock by phone before an order goes ahead. There are no invented discounts, old prices or stock claims.

## Method
- Sources: the public product feeds (WooCommerce Store API) of eight Kenyan retailers: Avechi, Gadgets Leo, Dukatech, Phone Place Kenya, Laptops Kenya, Elix Computers, CCTV Kenya and Printers Kenya. Jumia blocks automated access, so it was not used. Phone Place Kenya began refusing automated requests partway through the 18 Dec run; it was not retried.
- Each catalogue product was searched as "brand model", falling back to the model alone.
- A listing counted as a match only if:
  - every model word appears in it;
  - it is not used, refurbished, a case or other accessory, or "for" another device;
  - it has no variant word (Pro, Max, Ultra, Digital, 5G…) that our product name lacks;
  - it names no other catalogue brand, is not a game/bundle/accessory, and any stated storage capacity agrees.
- The lowest matching price per store was taken.
- Confidence:
  - high: two or more stores within 20% of each other;
  - medium: a single store.
- Every match was then checked by hand. 22 were rejected (wrong variant, accessory, bundle or doubtful price); they are marked in `PRICE_RESEARCH.csv` and listed with reasons in `tools/catalogue/price_rejects.json`.
- Tool: `tools/catalogue/research_prices.py` (it can be re-run). Raw results: `database/seed/prices.json`.

## Result (18 Dec 2026)
| | Products |
|---|---|
| Catalogue products researched | 534 |
| Shown with an indicative price | 145 (30 high, 115 medium confidence) |
| Matches rejected on review | 22 |
| Still "Price on request" | 389 |

Sources of the 145 prices: Avechi 64, Gadgets Leo 25, Dukatech 20, Phone Place Kenya 16, Laptops Kenya 15, Elix Computers 5.

Generic-brand items (cables, tools, racks) are not priced: there is no specific model to match fairly.

## Updating prices
- Admin → Products → edit. Set **Price** to AutoCom's own confirmed price; that always overrides the indicative price.
- Or edit the "Indicative market price" fields: price, source, link and date.
- The seed refreshes or withdraws only prices it wrote itself. Once a product is saved in the admin, the seed never changes its price again.

## Update — 18 Dec 2026: every product priced (demonstration prices)

On the owner's instruction every published product now shows a KSh price and no estimate label.

* 145 products keep their researched retailer price (`database/seed/prices.json`, evidence in `PRICE_RESEARCH.csv`).
* 397 products (389 catalogue + 8 shop items) carry an **AutoCom estimate from comparable products**
  (`tools/catalogue/estimates.tsv` → `database/seed/estimates.json`). Each is stored with
  `market_price_source = 'AutoCom estimate (comparable products)'`, visible to staff in the admin only.
* These are demonstration prices for the frontend stage. They must be confirmed by AutoCom before they are
  treated as final selling prices. A price saved by staff in the admin is never overwritten by the seed.
* No previous prices or discounts were created.
