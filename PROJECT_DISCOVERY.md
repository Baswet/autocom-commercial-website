# Project Discovery — AutoCom Commercial Website

_Discovery date: 25 November 2026_

## 1. Environment inspected

| Item | Finding |
|---|---|
| Build workspace | Fresh Linux workspace; no existing AutoCom project, no Git repository. |
| Owner's computer (Windows, "manuuu") | No folder connected to the session. Top-level Desktop folders checked by name only: other projects exist (CampusHub, Germaine Institute website, etc.). **None were opened or modified.** No AutoCom folder was found. |
| PHP | 8.3.6 CLI with PDO (mysql, sqlite), GD (JPEG/PNG/WebP), fileinfo, intl, mbstring, sodium. |
| Database server | No MySQL/MariaDB server in the workspace. SQLite is available. |
| Node / Composer | Present but not required by the final app. |
| Browser for testing | Google Chrome (headless) + Python Playwright. |
| Hosting target | **Not yet confirmed.** Other projects on the owner's machine suggest ordinary cPanel-style PHP hosting is in use; architecture chosen to fit that (see TECHNICAL_DECISIONS.md). |
| GitHub | No GitHub authentication available in this session. |
| Design reference screenshot | **Not supplied.** Expected at `design-reference/autocom-homepage-reference.png`. Design follows the written brief; side-by-side visual comparison is pending. |

## 2. Business identity research

Searches run: "Autocom System Solutions Nakuru Highway Towers", "Autocom Nakuru computers", `"Autocom" "Highway Towers" Nakuru`.

| # | Claim | Source class | Status |
|---|---|---|---|
| 1 | Trading name "Autocom System Solutions" | Lead supplied in brief | **Unverified** — no first-party page found. |
| 2 | Located at Highway Towers, Nakuru | Lead supplied in brief | **Unverified** |
| 3 | First floor, rooms 110, 115 and 116, opposite Odeon Cinema | Third-party directory lead (per brief) | **Unverified** — not independently re-found. |
| 4 | Telephone +254 723 923 144 | Third-party listing lead (per brief) | **Unverified — not used anywhere in the app.** |
| 5 | Product range (computers, electronics, accessories) | Assumption | **Unverified** |

**Name-collision warning:** "Autocom Japan" (autocj.co.jp) is an unrelated Japanese used-car exporter that ships to Nakuru. Its accounts, logos and contact details must not be confused with AutoCom's. No social account or website has been attributed to AutoCom.

No first-party evidence (official website, verified social profile, business registration extract) was found. **All business details are therefore stored as unverified settings, which the application hides on the public site in production until the owner marks them verified in the admin panel.**

## 3. Conclusions

- This is a new build with no existing project to preserve.
- PHP + MySQL/MariaDB is the best fit for likely cPanel hosting; SQLite is used for local development and the automated tests.
- Everything public-facing about the business depends on owner confirmation — see OWNER_CONFIRMATION_REQUIRED.md.

## 4. Update — research and owner confirmation (25 Nov 2026, later the same day)
- Two AutoCom Facebook pages were found and reviewed in the owner's Chrome. The owner signed in themselves; nothing was posted or changed. Full findings are in `research/BUSINESS_RESEARCH_REPORT.md`.
- **The owner identified themselves** and confirmed: Rooms 110, 115 & 116; phones 0723 923 144 (WhatsApp) and 0707 310 311; hours Mon–Sat 8:30–6:30; official Facebook "Autocom computers Nakuru". They approved use of their Facebook photos.
- The phone lead +254 723 923 144 is AutoCom's, as confirmed by the owner and their own artwork, even though directories attribute it to the building.
- MariaDB 10.11 was installed in the workspace, so the production database path is now tested as well (TEST_REPORT.md).
