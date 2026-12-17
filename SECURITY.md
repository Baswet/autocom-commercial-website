# Security

## Controls implemented (and tested — see TEST_REPORT.md)
| Threat | Control | Where |
|---|---|---|
| SQL injection | PDO prepared statements everywhere; native prepares on MySQL; sort/order values whitelisted; LIKE wildcards escaped | `app/Core/DB.php`, repositories |
| XSS | All output escaped with `e()` (htmlspecialchars, ENT_QUOTES); JSON-LD encoded with `JSON_HEX_TAG`; strict CSP `script-src 'self'` with no inline scripts | views, `public/index.php` |
| CSRF | Per-session 256-bit token checked on **every** POST by the router (419 on failure); token rotated at login | `app/Core/Csrf.php`, `Router.php` |
| Passwords | Argon2id (bcrypt fallback); automatic rehash; 12-character minimum | `app/Core/Auth.php` |
| Brute force | 5 failures per IP+account and 20 per IP in 15 minutes; generic error messages (no account enumeration); constant-ish timing for unknown users | `Auth::attempt`, `RateLimiter` |
| Session security | HttpOnly, SameSite=Lax, Secure on HTTPS, strict mode, ID regenerated at login/logout/password change, 2-hour idle timeout, user-agent binding | `app/Core/Session.php` |
| Authorisation | `Auth::requireRole()` at the top of every admin action; role list ready for staff roles | admin controllers |
| Uploads | Extension allow-list, `finfo` MIME, `getimagesize` signature, 5 MB / 6000 px / 200 px limits, GD re-encode to WebP (strips payloads and EXIF), random filenames, originals stored outside the web root, `public/uploads/.htaccess` disables execution | `app/Core/ImageUploader.php` |
| Path traversal | Route params restricted to `[a-z0-9-]`; file deletion constrained to `realpath` inside `public/uploads` | `Router.php`, `ImageUploader::delete` |
| Open redirects | `redirect()` only accepts same-site paths starting with a single `/`; hero button links must be internal | `helpers.php`, `ContentController` |
| Clickjacking & sniffing | `X-Frame-Options: DENY`, `frame-ancestors 'none'`, `nosniff`, Referrer-Policy, Permissions-Policy, HSTS on HTTPS | `public/index.php`, `.htaccess` |
| Spam | Honeypot field, minimum fill time, 5 enquiries per IP per hour | `EnquiryController` |
| Error leakage | `display_errors=0` in production; generic error page; details only in `storage/logs` | `app/bootstrap.php` |
| CSV injection | Export cells starting with `= + - @` are prefixed with `'` | `EnquiryAdminController::export` |
| Privacy | IPs are stored only as keyed HMAC hashes; enquiries visible only to signed-in owner; export and enquiry viewing are audited | `ip_hash()`, `Audit` |
| Audit trail | Logins (success/failure/throttle), product changes incl. price/stock/status diffs, image uploads/deletes, settings, promotions, exports | `audit_log` table, Admin → Activity log |
| Secrets | `.env` ignored by Git; no credentials in code; `.env.example` only | `.gitignore` |

## Hosting-dependent controls (set up on the server)
- **HTTPS:** enable AutoSSL/Let's Encrypt, then uncomment the HTTPS redirect in `public/.htaccess`.
- **Document root:** point the domain at `public/`. If the host can't do that, see DEPLOYMENT.md §3; never expose `app/`, `storage/` or `.env`.
- **Uploads on Nginx/LiteSpeed:** deny script execution in `/uploads` (the `.htaccess` there is Apache-only).
- **Permissions:** files 644, directories 755, `.env` 600, and `storage/` writable by PHP only.
- **Backups:** run `bin/backup.sh` daily via cron to a private location (see ROLLBACK.md).
- **Proxy/CDN:** set `TRUSTED_PROXY_HEADER` only if behind a trusted proxy such as Cloudflare. Otherwise leave it empty.

## Residual risks
- A single owner account with no 2FA. Use a strong unique password and consider TOTP in a later release.
- Rate limits are per IP. Distributed spam could still get through, so add a CAPTCHA (e.g. Turnstile) if spam appears; that would need a CSP update.
- Sessions use PHP file storage, which is fine on single-server shared hosting.
- No automated malware scanning of hosting; rely on the host's tools.
- Facebook-derived images are owner-approved but low resolution; this is a quality issue, not a security one.

Nothing here makes the site "unhackable". Keep PHP updated, back up regularly and review the activity log.

## Reporting
Report suspected issues privately to the site owner (contact details in Admin → Business info). Do not open public GitHub issues for vulnerabilities.
