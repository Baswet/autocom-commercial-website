# Implementation Plan

| Phase | Scope | Status |
|---|---|---|
| 1 Inspect & plan | Environment check, business research, discovery docs, architecture | Done |
| 2 Design system & homepage | Tokens, components, header/nav/search, hero carousel, categories, new arrivals, offers, location panel, footer | Done |
| 3 Storefront | Shop listing, filters, search, sort, pagination, category pages, product detail + gallery, related, WhatsApp, quote list, contact/enquiry, about, privacy, sitemap, robots, structured data | Done |
| 4 Administration | Login/logout, dashboard, products CRUD + images, categories, hero slides, promotions, enquiries (status/notes/filter/CSV), business info with verification flags, SEO fields, audit log, password change | Done |
| 5 Security & quality | Automated HTTP test suite (functional + security), responsive screenshots, accessibility checks | Done — see TEST_REPORT.md |
| 6 Documentation & Git | README, SECURITY, DEPLOYMENT, ROLLBACK, registers, research reports, secret scan, local commits | Done locally; GitHub push pending (no GitHub auth in session) |
| 7 Owner review | Local preview + OWNER_CONFIRMATION_REQUIRED.md | Awaiting owner |

## Route map
Public: `/`, `/shop`, `/category/{slug}`, `/new-arrivals`, `/offers`, `/product/{slug}`, `/quote`, `/contact`, `/about`, `/privacy`, `/sitemap.xml`, `/robots.txt`

Admin (owner only): `/admin/login`, `/admin`, `/admin/products[...]`, `/admin/categories[...]`, `/admin/hero[...]`, `/admin/promotions[...]`, `/admin/enquiries[...]`, `/admin/settings`, `/admin/audit`, `/admin/account`

## Data model
`users`, `categories`, `products`, `product_images`, `hero_slides`, `promotions`, `promotion_products`, `enquiries`, `enquiry_items`, `enquiry_notes`, `settings`, `audit_log`, `rate_limits`, `migrations`
