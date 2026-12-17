# AutoCom pricing research — 17 Dec 2026

**What these prices are:** indicative Kenyan market prices, not AutoCom's selling prices. The site labels each one "Indicative market price" and names the retailer and the date it was researched. AutoCom confirms its own price and stock by phone before an order goes ahead. There are no invented discounts, old prices or stock claims.

## Method
- Sources: the public product feeds (WooCommerce Store API) of three Kenyan retailers: Gadgets Leo, Phone Place Kenya and Elix Computers. Jumia blocks automated access, so it was not used.
- Each catalogue product was searched as "brand model", falling back to the model alone.
- A listing counted as a match only if:
  - every model word appears in it;
  - it is not used, refurbished, a case or other accessory, or "for" another device;
  - it has no variant word (Pro, Max, Ultra, Digital, 5G…) that our product name lacks.
- The lowest matching price per store was taken.
- Confidence:
  - high: two or more stores within 20% of each other;
  - medium: a single store.
- Every match was then checked by hand. 10 were rejected; they are listed in `PRICE_RESEARCH.csv` with the reason.
- Tool: `tools/catalogue/research_prices.py` (it can be re-run). Raw results: `database/seed/prices.json`.

## Result
| | Products |
|---|---|
| Catalogue products researched | 248 |
| Shown with an indicative price | 46 (14 high, 32 medium confidence) |
| Matches rejected on review | 10 |
| Still "Price on request" | 202 |

Sources of the 46 prices used: Gadgets Leo 28, Phone Place Kenya 16, Elix Computers 2.

## Updating prices
- Admin → Products → edit. Set **Price** to AutoCom's own confirmed price; that always overrides the indicative price.
- Or edit the "Indicative market price" fields: price, source, link and date.
- The seed never overwrites a price that already exists.
