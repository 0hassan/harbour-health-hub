# Harbour Health Hub — Test Run Notes

**Date:** 2026-12-06 · **Commit:** `752338c` (main, includes develop optimisations) · **Browser:** Chrome 158 (DevTools emulation)
**Plan used:** [TESTING.md](../TESTING.md) + [docs/test-plan.md](../docs/test-plan.md)

Screenshots are in [screenshots/](screenshots/). File names start with the test ID they evidence.

---

## 1. Local setup used

No PHP or MySQL on this Mac, so the stack ran in Docker instead of XAMPP/MAMP. No repo files changed apart from `config.php`, which is gitignored.

```bash
# config: same as config.example.php but DB_HOST = 'hhh-db'
sed "s/'localhost'/'hhh-db'/" config.example.php > config.php

docker network create hhh-net
docker run -d --name hhh-db --network hhh-net -e MYSQL_ALLOW_EMPTY_PASSWORD=yes \
  -v "$PWD/schema.sql:/docker-entrypoint-initdb.d/schema.sql:ro" mysql:8
docker run -d --name hhh-web --network hhh-net -p 8080:80 \
  -v "$PWD:/var/www/html/harbour-health-hub" php:8.3-apache \
  sh -c "docker-php-ext-install pdo_mysql && apache2-foreground"
```

The site is then at **http://localhost:8080/harbour-health-hub/**. The repo is mounted at `/harbour-health-hub/` because the header hardcodes that path.

Teardown: `docker rm -f hhh-web hhh-db && docker network rm hhh-net`

---

## 2. Test plan results

| ID | Test | Result | Evidence / actual |
|----|------|--------|-------------------|
| T01 | Homepage loads | **PASS** | Hero, nav and cards all render. `T01-T13-home-desktop-1280.png` |
| T02 | Nav links work | **PASS** | All 5 pages load (HTTP 200). All footer `#anchor` links resolve. The breadcrumb "Home" link is broken (see F7). `T02-*.png` |
| T03 | Slot API returns data | **PASS** | `GET api/slots.php?date=2026-12-07&service=Yoga+Class` returns 200 with `{"slots":[{"id":10,…,"available":12}]}` |
| T04 | Slot picker shows slots | **PASS** | "7:00 AM — 12 spaces" button appears. `T04-slot-picker-yoga.png` |
| T05 | Booking submits | **PASS** (with bug) | "Booking confirmed! Reference: HHH-1". DB row created, capacity 12 → 11. The slot is then wrongly shown as "Booked" (see F3). `T05-booking-success.png` |
| T06 | Booking: empty fields | **PASS** | All 4 required-field errors show. `T06-booking-empty-validation.png` |
| T07 | Booking: invalid email | **PASS** | `notanemail` → "Please enter a valid email address." `T07-booking-invalid-email.png` |
| T08 | Contact submits | **PASS** (with bug) | Success message shows, but the apostrophe is mangled: "Thank you, Liam O&#039;Brien!" (see F5). `T08-contact-success-apostrophe-bug.png` |
| T09 | Contact: empty form | **PASS** | All 4 errors show (name, email, subject, message). `T09-contact-empty-validation.png` |
| T10 | API rejects past date | **PASS** | `date=2020-01-01` → 400 "Date must be today or in the future." Dates more than 90 days out → 400 as well. |
| T11 | Mobile 375px | **PASS** | Burger visible, single column, `scrollWidth == 375` (no overflow) on home and booking. The develop-branch `.grid-2` fix works. `T11-*.png` |
| T12 | Tablet 768px | **PASS** | Service cards in 2 columns, nav collapsed to burger. `T12-home-tablet-768.png` |
| T13 | Desktop 1280px | **PASS** | 3-column grids, sticky nav. `T01-T13-home-desktop-1280.png` |
| T14 | Chrome, no console errors | **FAIL (minor)** | Everything works, but every page logs `404 /favicon.ico` (see F13). Lighthouse Best Practices: 96. |
| T15 | Firefox | **NOT TESTED** | Firefox isn't installed on this machine. Run manually. |
| T16 | Keyboard through booking form | **PASS** | Tab order: service → date → Check → slots → fields → submit. Every element shows a visible focus ring. `T16-keyboard-focus-*.png` |
| T17 | Mobile nav toggle | **PASS** | Opens and closes. `aria-expanded` toggles false → true → false. Esc closes it and returns focus to the burger. `T17-mobile-nav-open.png` |
| T18 | Skip link | **FAIL** | The link appears on first Tab, but activating it doesn't move focus. The next Tab goes to the logo (see F2). `T18-skip-link-visible.png`, `T18-BUG-skip-link-focus-goes-to-logo.png` |
| T19 | Teal contrast | **PASS** | Recalculated: #2A7F7F on white = **4.73:1** (the plan says 4.63) |
| T20 | Navy contrast | **PASS** | Recalculated: #1A3A5C on white = **11.64:1** (the plan says 8.52) |

**Totals (20 tests):** 17 pass (2 of them with a bug found along the way) · 2 fail · 1 not tested.

Lighthouse (booking.php, desktop): Accessibility **99** · Best Practices **96** · SEO **100**

---

## 3. Findings (most severe first)

### High

**F1. Non-string JSON fields crash the API and leak the server path**
`POST api/book.php` with `{"first_name":["x"], …}` causes `Fatal error: Uncaught TypeError: clean(): Argument #1 must be of type string, array given … /var/www/html/harbour-health-hub/api/book.php:25`. The response is HTML with **HTTP 200**, not JSON. `api/contact.php` crashes the same way (confirmed with `{"name":["x"],…}`).
*Fix:* reject non-strings (`if (!is_string($input[$f]))` → 422). Turn `display_errors` off outside dev.

**F2. Skip link doesn't skip (T18)**
[js/main.js](../js/main.js) smooth-scroll calls `preventDefault()` on every `a[href^="#"]`, and `<main id="main-content">` has no `tabindex`. Focus stays on the skip link and the next Tab lands on the logo.
*Fix:* add `tabindex="-1"` to `<main>` and call `target.focus({preventScroll:true})` after `scrollIntoView` (or leave `.skip-link` out of the smooth-scroll handler).

**F3. Group-class slot shows "Booked" after one booking**
After booking Yoga 7:00 AM (capacity 12), [js/booking.js](../js/booking.js) disables the button and labels it "Booked". The API still reports 11 places left. Other users on the page can't pick the slot until they press Check Availability again.
*Fix:* after a successful booking, re-run `checkSlots()`, or decrement the count and disable only when it reaches 0.

**F4. Realistic long input gives a generic 500 "try again"**
Phone `+61 412 345 678 ext. 1234 (work)` (31 characters, the column is `VARCHAR(20)`) → HTTP 500 "Booking failed. Please try again." Retrying can never work. Names over 60 characters and emails over 120 fail the same way, because strict SQL mode rejects them. `BUG-long-phone-generic-error.png`
*Fix:* add `maxlength` on the inputs and length checks in PHP that return a 422 with a clear message.

### Medium

**F5. Text is HTML-encoded on input, so apostrophes break**
`clean()` runs `htmlspecialchars` before saving. "Liam O'Brien" is stored as `O&#039;Brien` in `contacts.name`, and the success message shows it literally (the JS uses `textContent`). Bookings store names the same way. `T08-contact-success-apostrophe-bug.png`
*Fix:* store raw text (prepared statements already prevent SQL injection) and escape only when printing to HTML.

**F6. `<main>` is never closed**
[includes/header.php](../includes/header.php) opens `<main>`, but nothing closes it, so the footer (`contentinfo`) sits inside `main` in the accessibility tree.
*Fix:* add `</main>` at the top of [includes/footer.php](../includes/footer.php).

**F7. Breadcrumb "Home" goes to the server root**
`<a href="/">Home</a>` in booking, about, services and contact goes to `http://localhost/`, not the site.
*Fix:* `href="/harbour-health-hub/"`.

**F8. Repo internals are publicly readable if copied into htdocs**
TESTING.md says to copy the whole folder into htdocs. With that setup, `/.git/config`, `/schema.sql`, `/TESTING.md` and `/docs/` all return 200 (`.git/config` reveals the GitHub remote).
*Fix:* deploy without `.git` and the docs, or add an `.htaccess` that denies them.

**F9. Impossible dates aren't rejected**
`date=2027-02-31` returns 200 with empty slots. `date=2026-02-31` returns the misleading "Date must be today or in the future", because `strtotime` rolls it over to 3 March.
*Fix:* validate with `DateTime::createFromFormat('Y-m-d', …)` plus `checkdate()`.

### Low (accessibility and UX)

- **F10. Slot buttons lose their button role.** `role="listitem"` on the `<button>` makes screen readers announce a list item, and `aria-pressed` is ignored. Put the role on a wrapper element instead.
- **F11. Error text is always announced.** `aria-describedby` points at error `<span>`s that always contain text, so a screen reader reads "Please enter your first name." on every focus. Keep the spans empty until an error happens.
- **F12. Contact form errors aren't linked to their fields.** The develop branch added `aria-describedby` to the booking form but not the contact form.
- **F13. No favicon.** `/favicon.ico` 404s on every page, which fails T14 and Lighthouse's "errors-in-console" check.
- **F14. Headings skip a level.** Booking goes from `h1` straight to `h3` (Lighthouse heading-order).
- **F15. Logo accessible name doesn't match visible text.** `aria-label="Harbour Health Hub home"` doesn't include the visible "HH" (Lighthouse label-content-name-mismatch).
- **F16. Burger button is too small.** It's 36×28px, but the About page promises 44×44px minimum touch targets.
- **F17. Confirmation email promise.** The booking page says "We'll send a confirmation to your email address", but no code sends email.
- **F18. Dates use UTC instead of Sydney time.** The JS `min` date uses `toISOString()` (UTC), and PHP and MySQL also run in UTC. In Sydney before 10–11am the date picker allows yesterday, and the "today" check is wrong. Use `date_default_timezone_set('Australia/Sydney')` and a local date in JS.
- **F19. Wellness Green contrast is overstated.** README and CSS claim #3A8A3A is 5.14:1, but it's **4.31:1**, which fails AA for text. It's only used for the ✓ tick icons (non-text, needs 3:1), so it's fine in practice, but fix the documented figure or darken it (e.g. `#2d7a2d` = 5.4:1).
- **F20. No duplicate-booking guard, CSRF token or rate limit.** The same email can book the same slot repeatedly. That's acceptable for coursework, but worth knowing.

### Cosmetic

- About page: the "Our Mission" and "Our Accessibility Commitment" headings sit directly on their paragraphs with no spacing.
- At 768px the membership cards stack in one column, and the third testimonial sits alone on its row.

---

## 4. Not covered

- **T15 Firefox:** not installed. Run manually.
- Real screen-reader pass (VoiceOver/NVDA): only the accessibility tree was inspected.
- Real phones: Chrome's device emulation only.

---
---

# RETEST — after merging `origin/develop` into `main`

**Date:** 2026-12-06 · **Local commit:** `19db613` (merge of `origin/develop` @ `e828d6f`, which includes `e24586c` "Fix: skip link, API hardening, …") · DB reset to a fresh seed before the retest.
Screenshots: [screenshots/retest/](screenshots/retest/)

> **Remote merge not done:** the GitHub account in use has **READ** access to `0hassan/harbour-health-hub`, so the merge is local only and has not been pushed. The repo owner needs to merge, or grant write access.
>
> **Apache note:** `.htaccess` only works with `AllowOverride All` and `mod_rewrite`. XAMPP and MAMP have both on by default, and I enabled them in the test container to match.

## R1. Test plan results (TESTING.md / docs/test-plan.md)

| ID | Before | After | Notes |
|----|--------|-------|-------|
| T01 Homepage | PASS | **PASS** | `retest/T01-T13-home-desktop-1280.png` |
| T02 Nav links | PASS | **PASS** | Breadcrumb Home now goes to `/harbour-health-hub/` |
| T03 Slot API | PASS | **PASS** | 200, `slots[]` with Yoga 7:00 AM, 12 available |
| T04 Slot picker | PASS | **PASS** | `retest/T04-slot-picker-yoga.png` |
| T05 Booking submits | PASS (bug) | **PASS (new display bug)** | HHH-2 created. The slot button then shows **"7:00 AM12 spaces"**: layout broken, count not decremented. `retest/T05-booking-success-slot-count-not-updated.png`. Capacity-1 slots correctly show "Fully Booked" (`retest/T05-capacity-1-fully-booked.png`) |
| T06 Empty booking form | PASS | **PASS** | 4 errors shown |
| T07 Invalid email | PASS | **PASS** | |
| T08 Contact submits | PASS (bug) | **PASS (bug remains)** | Still shows "Thank you, Liam O&#039;Brien!". The DB now stores `O'Brien` correctly. `retest/T08-contact-success-apostrophe-STILL-BROKEN.png` |
| T09 Empty contact form | PASS | **PASS** | 4 errors shown |
| T10 Past date | PASS | **PASS** | 400 |
| T11 Mobile 375 | PASS | **PASS** | No overflow, single column |
| T12 Tablet 768 | PASS | **PASS** | 2-column grid, burger menu |
| T13 Desktop 1280 | PASS | **PASS** | |
| T14 Chrome console | **FAIL** | **PASS** ✅ | No console errors (favicon added). Lighthouse Best Practices 96 → **100** |
| T15 Firefox | NOT TESTED | **NOT TESTED** | Firefox isn't installed |
| T16 Keyboard | PASS | **PASS** | Focus rings visible |
| T17 Burger toggle | PASS | **PASS** | `aria-expanded` toggles, Esc closes |
| T18 Skip link | **FAIL** | **PASS** ✅ | Enter → `#main-content`; the next Tab lands on the breadcrumb inside `<main>`, past the nav. `retest/T18-*.png` |
| T19 / T20 Contrast | PASS | **PASS** | |

**Totals (20 tests): 19 pass · 0 fail · 1 not tested** (before: 17 pass · 2 fail · 1 not tested). Every test-plan failure is now fixed, but T05 and T08 still have the visible bugs described above.

Lighthouse: booking.php A11y 99 / BP 100 / SEO 100 · home A11y 96 / BP 100 / SEO 100

## R2. Findings scorecard (F1–F20 from the first run)

**Fixed 5 · Partly fixed 4 · Documented only 1 · Not fixed 10**

| # | Finding | Status | Evidence |
|---|---------|--------|----------|
| F1 | Array input → PHP fatal + path leak | ⚠️ **Partial** | `first_name`, `last_name`, `phone`, `name`, `subject` and `message` now return 422. An **array in `email` still crashes both APIs**: `trim(): Argument #1 must be of type string, array given … api/book.php:52` / `api/contact.php:45`, HTTP 200 |
| F2 | Skip link broken | ✅ **Fixed** | T18 passes |
| F3 | Group slot shows "Booked" after one booking | ⚠️ **Partial / regression** | No longer locks the slot, but [js/booking.js](../js/booking.js) regex looks for `/\d+ spots? left/` while the button says "12 spaces". Nothing matches, and `b.textContent = …` wipes the `<strong>`/`<br>` markup, so it shows "7:00 AM12 spaces". The `aria-label` stays "12 spaces available" |
| F4 | Over-long input → 500 "try again" | ⚠️ **Partial** | Phone fixed (422 + clear message, `retest/F4-long-phone-clear-error.png`). Names over 60 characters still get a 500 "Booking failed". A contact **subject over 200 characters gives an uncaught PDOException** fatal with the file path (contact.php has no try/catch). Email over 120 not checked |
| F5 | Apostrophe HTML-encoded | ⚠️ **Partial** | Storage fixed (DB: `Liam O'Brien`). The display is still wrong: `api/contact.php` runs `htmlspecialchars($name)` into JSON, and the JS shows it with `textContent`. The encoding should be removed from the JSON message |
| F6 | `<main>` never closed | ✅ **Fixed** | Footer is outside `main` in the a11y tree |
| F7 | Breadcrumb → `/` | ✅ **Fixed** | All 4 pages |
| F8 | `.git` / `schema.sql` public | ✅ **Fixed** (needs AllowOverride) | `.git/config`, `.git/HEAD`, `schema.sql`, `config.php` and `.htaccess` → 403. `TESTING.md`, `README.md` and `docs/` still return 200 (low risk) |
| F9 | Impossible dates accepted | ❌ Not fixed | `2027-02-31` → 200 |
| F10 | Slot `role="listitem"` on button | ❌ Not fixed | |
| F11 | `aria-describedby` reads error text early | ❌ Not fixed | |
| F12 | Contact errors not linked to fields | ❌ Not fixed | |
| F13 | Favicon 404 | ✅ **Fixed** | `favicon.svg` added + `<link rel="icon">` |
| F14 | Heading order h1 → h3 | ❌ Not fixed | Lighthouse still flags it |
| F15 | Logo label mismatch | ❌ Not fixed | Lighthouse still flags it |
| F16 | Burger 36×28px | ❌ Not fixed | |
| F17 | "We'll email you" with no email sent | ❌ Not fixed | |
| F18 | Date/timezone in UTC | ❌ Not fixed | |
| F19 | Green contrast overstated | 📝 Documented | Note added to test-plan.md. The CSS comment and README still say 5.14:1 |
| F20 | No duplicate-booking / CSRF / rate limit | ❌ Not fixed | Out of scope |

## R3. New issues found in the retest

- **F21. Active nav link contrast fails AA.** Lighthouse: `.navbar__links a.active`, #2A7F7F on #E8F4F4 = **4.2:1** (needs 4.5:1). Affects Home, Services, About and Contact. This was already there before the merge; it showed up because this time I also audited the home page.
- **F22. Contact subject over 200 characters → uncaught PDOException** that leaks the file path (see F4).
- **F23. `notes` array is silently dropped.** `sanitise()` returns `''`, so the booking succeeds with empty notes. This is acceptable, just inconsistent with the other fields, which return 422.

## R4. The updated docs/test-plan.md overstates two fixes

The develop branch's [docs/test-plan.md](../docs/test-plan.md) says these are fixed:
- *"Apostrophes … shown mangled in success messages"*: storage is fixed, but **the success message is still mangled** (T08 screenshot).
- *"Group class … only disables button when count reaches 0"*: true, but **the count never updates and the button text breaks** (T05 screenshot).
- *"API crashed … when array passed for string fields"*: still crashes for `email`.

Correct these entries before submitting them as C.M3 evidence.

### Smallest fixes for what's left
1. **F1:** add `'email'` to both `is_string` loops.
2. **F3:** replace the regex block with `b.querySelector('small').textContent = remaining + ' space' + (remaining === 1 ? '' : 's');` and update the `aria-label` the same way.
3. **F5:** drop `$safeName`/`htmlspecialchars` from the JSON message in `api/contact.php` (the JS already uses `textContent`).
4. **F4/F22:** add `mb_strlen` checks for first/last name (60), email (120) and subject (200), plus matching `maxlength` attributes.

---
---

# RETEST 2 — after fixing the 4 remaining gaps (uncommitted, working tree on `main`)

**Date:** 2026-12-06 · DB reset to a fresh seed · Screenshots: [screenshots/retest-2/](screenshots/retest-2/) · API checks: [api-checks.sh](api-checks.sh)

## Changes made (5 files, +47 / −21)

| Gap | File(s) | Change |
|-----|---------|--------|
| F1: array in `email` crashes the APIs | `api/book.php`, `api/contact.php` | Added `email` to the existing `is_string` checks, so the API returns 422 "Invalid value for: email" |
| F4/F22: over-long input → 500 or uncaught PDOException | `api/book.php`, `api/contact.php`, `booking.php`, `contact.php` | One limits loop per API, matching the DB columns (book: first/last 60, email 120, phone 20 · contact: name 120, email 120, phone 20, subject 200, message 5000), returning 422 "X is too long (max N characters)". Matching `maxlength` attributes added to the inputs |
| F5: success message shows `O&#039;Brien` | `api/contact.php` | Removed `htmlspecialchars` from the JSON message. The page renders it with `textContent`, so it stays XSS-safe, and `strip_tags` still runs on input |
| F3: button showed "7:00 AM12 spaces" after booking | `js/booking.js` | Updates only the `<small>` count and the `aria-label`. Sets `aria-pressed="false"`. The "Fully Booked" state gets a matching `aria-label` |

## Results

**API checks: 16/16 pass** (`bash test-results/api-checks.sh`). Run against the code before these fixes, the same script reports **10 failures**, which confirms the checks catch the bugs.

| Check | Result | Evidence |
|-------|--------|----------|
| F1: array `email` → book / contact | ✅ 422 / 422 | api-checks.sh |
| F4: first name 61, last name 61, email 121, phone 31 (book) | ✅ 422 each, clear message | api-checks.sh |
| F4/F22: name 121, subject 201, message 5001 (contact) | ✅ 422 each, no fatal error | api-checks.sh |
| Exactly-max lengths (60-char name, 20-char phone) | ✅ 200, booking created | api-checks.sh |
| F5: "Liam O'Brien" in UI and DB | ✅ "Thank you, Liam O'Brien!" · DB `Liam O'Brien` | `retest-2/T08-contact-success-apostrophe-fixed.png` |
| F3: Yoga (cap 12) after 1 booking | ✅ "7:00 AM / 11 spaces", aria-label "11 spaces available" | `retest-2/T05-booking-success-11-spaces.png` |
| F3: Physio (cap 1) after booking | ✅ "Fully Booked", disabled, aria-label "9:30 AM — fully booked" | `retest-2/T05-capacity-1-fully-booked.png` |
| T05, T06, T07, T08, T09 regression | ✅ PASS | HHH-1, HHH-2 created · 4 / 1 / 4 errors shown |
| T14 console | ✅ no errors | |

Not re-run: T11–T13 and T16–T18. None of the files they depend on changed apart from `maxlength` attributes. They were last verified in Retest 1.

## Updated scorecard

**Fixed 9 · Documented 1 · Not fixed 10** (was 5 fixed / 4 partial)

Still open (all low severity): F9 impossible dates, F10–F12 ARIA details, F14 heading order, F15 logo label, F16 burger size, F17 email promise, F18 timezone, F20 rate limiting, F21 active-nav contrast 4.2:1.

**Test plan: 19 pass · 0 fail · 1 not tested (T15 Firefox).** T05 and T08 now pass without the display bugs.

---

## Login module (added 2026-12-10)

Staff login added: `login.php`, `admin.php` (dashboard), `logout.php`, `includes/auth.php`, a `users` table and a seed account in `schema.sql`, and a **Staff Login** link in the footer.

- Passwords are stored as bcrypt hashes (`password_hash` / `password_verify`).
- The session ID is regenerated on login, and the session cookie is HttpOnly with SameSite=Lax.
- The login and logout forms carry a CSRF token. Logout is POST-only.
- Every value on the dashboard is escaped with `htmlspecialchars`, and the page is sent with `Cache-Control: no-store`.
- Known limit: there is no lockout after repeated failed logins.

| # | Test | Expected | Result |
|---|------|----------|--------|
| L01 | Open `login.php` | Form with email + password | PASS ([screenshot](screenshots/login/L01-login-page.png)) |
| L02 | Wrong password | "Incorrect email or password.", email kept | PASS ([screenshot](screenshots/login/L02-wrong-password.png)) |
| L03 | Correct login | Redirect to dashboard listing bookings + enquiries | PASS ([screenshot](screenshots/login/L03-dashboard.png)) |
| L04 | Open `admin.php` logged out | Redirect to login | PASS |
| L05 | Log Out, then open `admin.php` | Redirect to login | PASS |
| L06 | Post the login form without a CSRF token | Rejected ("session expired") | PASS |
| L07 | Stored `O'Brien` on the dashboard | Shown as O'Brien (escaped in HTML) | PASS |

`api-checks.sh` now runs 24 checks (8 of them for login). All 24 pass on a fresh Docker database.

**Fix during testing:** a 60-character name pushed the Membership and Status columns off-screen. Table cells now wrap long text.
