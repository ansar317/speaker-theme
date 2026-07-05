# NOTES.md

## Task 1 — Speaker Directory

**Finished:**
- `speaker` CPT registered with title + featured image support, visible in admin menu.
- Native meta box for Job Title / Organization (no ACF dependency), saved with nonce + capability checks.
- `front-page.php` queries speakers with `WP_Query`, renders a 3-column desktop / 1-column mobile grid.
- Missing portrait falls back to an initial-letter placeholder; empty Job Title/Organization fields are
  simply omitted from the card; zero speakers shows an empty-state message instead of a blank page.
- All CSS/JS loaded via `wp_enqueue_scripts`; all dynamic output escaped with `esc_html`/`esc_attr`/`esc_url`.
- All functions/hooks prefixed `sd_`.

**Would improve with more time:**
- Add pagination for large speaker counts instead of loading all with `posts_per_page => -1`.
- Add an options page to control the number of card columns instead of hard-coding the breakpoint.
- Write a couple of PHPUnit tests around `sd_get_speaker_grid_html()`.

---

## Task 2 — Filtering & Booking

**Architectural choices:**

- **admin-ajax.php vs REST API:** chose the classic `admin-ajax.php` pattern
  (`wp_ajax_*` / `wp_ajax_nopriv_*`) because it's the pattern most starter WordPress themes
  already assume, needs no extra route registration/permission callbacks, and is trivial to
  nonce-protect with `check_ajax_referer()`. A REST route (`register_rest_route`) would be the
  better choice if this needed to be consumed by non-WP clients or versioned publicly — noted as
  a possible refactor.

- **CPT vs custom table for bookings:** chose a custom post type (`sd_booking`) over a custom
  `$wpdb` table. Reasoning: bookings are low-volume, need no custom indexes/joins beyond what
  `WP_Query`/postmeta already give us, and a CPT gets a free, securely-escaped admin list screen
  (via `manage_{post_type}_posts_columns`) with almost no extra code. A custom table would pay off
  if booking volume became large enough that postmeta lookups got slow, or if we needed complex
  reporting queries.

**Security:**
- Both AJAX actions verify a nonce (`check_ajax_referer`) before doing anything.
- All incoming POST data sanitized (`sanitize_text_field`, `sanitize_email`, `absint`).
- Email is validated server-side with `is_email()` in addition to the `type="email"` HTML5 hint —
  the HTML5 attribute is not trusted on its own.
- Booking admin list output escaped with `esc_html`.

**Would improve with more time:**
- Rate-limit/booking-spam protection (e.g. honeypot field or a transient-based throttle per IP).
- Email confirmation to the visitor and a notification to an admin address on new bookings.
- Duplicate-booking detection (same visitor + same speaker).
