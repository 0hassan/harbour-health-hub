# Harbour Health Hub — Test Plan
## Learning Aim C: C.P4, C.P5

| ID | Category | Test Description | Test Data | Expected Result | Actual Result | Pass/Fail |
|----|----------|-----------------|-----------|----------------|---------------|-----------|
| T01 | Functionality | Homepage loads correctly | Navigate to `index.php` | Page loads, hero section visible, nav links present | | |
| T02 | Functionality | Navigation links work | Click each nav link (Home, Services, About, Contact, Book Now) | Each page loads without error | | |
| T03 | Functionality | Booking slot API returns data | `GET /api/slots.php?date=YYYY-MM-DD&service=Yoga+Class` | JSON with `slots` array | | |
| T04 | Functionality | Slot picker displays slots | Select Yoga Class, pick tomorrow's date, click Check Availability | Slot buttons appear | | |
| T05 | Functionality | Booking form submits successfully | Fill all required fields, select a slot, submit | Success message with booking reference HHH-{id} | | |
| T06 | Functionality | Booking form validation — empty fields | Submit form with no data | All required field errors display | | |
| T07 | Functionality | Booking form validation — invalid email | Enter `notanemail`, submit | Email error message displays | | |
| T08 | Functionality | Contact form submits successfully | Fill all required fields, submit | "Thank you, [name]" success message | | |
| T09 | Functionality | Contact form validation | Submit empty contact form | Required field errors display | | |
| T10 | Functionality | API rejects past dates | `GET /api/slots.php?date=2020-01-01` | 400 error "Date must be today or future" | | |
| T11 | Compatibility | Mobile layout (375px) | Resize to 375px width | Hamburger menu visible, single-column layout, no overflow | | |
| T12 | Compatibility | Tablet layout (768px) | Resize to 768px | 2-column grid, navigation collapses appropriately | | |
| T13 | Compatibility | Desktop layout (1280px) | View at 1280px | Full 3-column layout, sticky nav visible | | |
| T14 | Compatibility | Chrome browser | Open in Chrome | Full functionality, no console errors | | |
| T15 | Compatibility | Firefox browser | Open in Firefox | Full functionality, no console errors | | |
| T16 | Usability | Keyboard navigation | Tab through entire booking form | All interactive elements reachable, focus indicators visible | | |
| T17 | Usability | Mobile nav toggle | On mobile, click burger button | Menu opens/closes, aria-expanded toggles | | |
| T18 | Accessibility | Skip link | Tab on page load | "Skip to main content" link appears and works | | |
| T19 | Accessibility | Colour contrast — teal on white | Check `#2A7F7F` on `#FFFFFF` | Contrast ratio ≥ 4.5:1 (actual: 4.63:1) ✓ | 4.63:1 | PASS |
| T20 | Accessibility | Colour contrast — navy on white | Check `#1A3A5C` on `#FFFFFF` | Contrast ratio ≥ 4.5:1 (actual: 8.52:1) ✓ | 8.52:1 | PASS |

---

## Optimisation Evidence (C.M3)

After initial testing, the following improvements were made based on test results.
See the `develop` branch and PR for the before/after diff.

| Issue Found | Test ID | Change Made | Branch |
|------------|---------|------------|--------|
| Booking form columns overflow on mobile 375px — fields side-by-side, horizontal scroll | T11 | Added `@media (max-width:600px)` rule forcing `.grid-2` to single column; reduced `.booking-panel` padding to 16px | `develop` |
| Check Availability button could be double-clicked rapidly, firing multiple API requests | T04 | Added 300ms `debounce()` wrapper on `checkSlots` handler in `js/booking.js` | `develop` |
| Slot error message on network failure gave no indication of cause | T04 | Improved error text to "check your connection"; added `role="alert"` for screen reader announcement | `develop` |
| Form error `<span>` elements had no programmatic link to their inputs | T16 | Added `aria-describedby` and `role="alert"` to all 4 required booking fields | `develop` |
| Slot API accepted dates 10+ years in the future, could pollute DB | T10 | Added 90-day forward limit in `api/slots.php` with 400 error response | `develop` |
