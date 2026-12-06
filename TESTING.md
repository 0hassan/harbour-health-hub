# Local Setup & Testing Guide
## Harbour Health Hub — BTEC Unit 6

This guide walks you through setting up the project locally and running the full test plan. Written for use with **Claude Code** on your desktop.

---

## Prerequisites

Install one of these local server stacks:

| Option | Download | Recommended? |
|--------|----------|-------------|
| Laragon (Windows) | https://laragon.org | ✅ Best for Windows |
| XAMPP (Windows/Mac) | https://www.apachefriends.org | ✅ Common choice |
| MAMP (Mac) | https://www.mamp.info | ✅ Mac users |

---

## Step 1 — Clone the Repository

Open a terminal (or ask Claude Code to run this):

```bash
git clone https://github.com/0hassan/harbour-health-hub.git
```

---

## Step 2 — Move to htdocs

**XAMPP (Windows):**
```bash
xcopy /E /I harbour-health-hub "C:\xampp\htdocs\harbour-health-hub"
```

**Laragon (Windows):**
```bash
xcopy /E /I harbour-health-hub "C:\laragon\www\harbour-health-hub"
```

**MAMP (Mac):**
```bash
cp -r harbour-health-hub /Applications/MAMP/htdocs/harbour-health-hub
```

---

## Step 3 — Create the Database

1. Open **phpMyAdmin** at `http://localhost/phpmyadmin`
2. Click **Import** in the top menu
3. Choose the file `schema.sql` from the project root
4. Click **Go**

This creates the `harbour_health_hub` database with all 3 tables and sample slot data.

**Or via terminal:**
```bash
mysql -u root -p < schema.sql
```

---

## Step 4 — Configure Database Credentials

```bash
cp config.example.php config.php
```

Open `config.php` and set your credentials:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'harbour_health_hub');
define('DB_USER', 'root');   // your MySQL username
define('DB_PASS', '');       // your MySQL password (blank for XAMPP default)
define('SITE_URL', 'http://localhost/harbour-health-hub');
```

> ⚠️ `config.php` is in `.gitignore` — it will never be committed.

---

## Step 5 — Start the Server

- **XAMPP:** Open XAMPP Control Panel → Start **Apache** and **MySQL**
- **Laragon:** Click the Laragon tray icon → Start All
- **MAMP:** Open MAMP → Start Servers

---

## Step 6 — Open the Website

Navigate to: **http://localhost/harbour-health-hub/**

You should see the Harbour Health Hub homepage.

---

## Step 7 — Run the Test Plan

Open `docs/test-plan.md` and work through each test case. Record your actual results and pass/fail in the table.

### Quick test sequence:

```
1. Homepage:  http://localhost/harbour-health-hub/
2. Services:  http://localhost/harbour-health-hub/services.php
3. About:     http://localhost/harbour-health-hub/about.php
4. Contact:   http://localhost/harbour-health-hub/contact.php
5. Booking:   http://localhost/harbour-health-hub/booking.php
6. Slot API:  http://localhost/harbour-health-hub/api/slots.php?date=TOMORROW&service=Yoga+Class
              (replace TOMORROW with e.g. 2026-12-07)
```

### Testing the booking flow (T04 → T05):
1. Go to booking.php
2. Select **Yoga Class** from the service dropdown
3. Pick any available date (tomorrow or later)
4. Click **Check Availability**
5. Click any displayed time slot button
6. Fill in your details
7. Click **Confirm Booking**
8. ✅ Expected: success message with booking reference `HHH-{number}`

### Testing form validation (T06, T07, T09):
1. Submit the booking form with no data → all error messages should appear
2. Enter `notanemail` as the email → email error should show
3. Submit contact form empty → all required errors should show

### Mobile/responsive testing (T11, T12, T13):
In Chrome DevTools (F12):
- Press Ctrl+Shift+M (or Cmd+Shift+M on Mac)
- Select **iPhone SE** (375px) → check hamburger menu, single column
- Select **iPad** (768px) → check 2-column layout
- Exit DevTools → check full desktop layout

### Keyboard navigation (T16):
1. Press Tab repeatedly from the top of any page
2. Every link, button and form field must receive a visible blue focus ring
3. The skip link should appear on first Tab press

---

## Step 8 — Claude Code Prompts for Optimisation

After running the test plan, use these prompts with **Claude Code** in your terminal to make the C.M3 optimisation changes:

```
# Fix any failing tests
"I ran the test plan for harbour-health-hub. Test T11 failed because 
the booking layout overflows on mobile. Fix the booking layout to be 
single column below 600px."

# Add error handling
"In api/slots.php, add a check that the date parameter is not more 
than 90 days in the future and return a 400 error if so."

# Accessibility improvements
"Check all form labels in booking.php have correct for/id pairs 
and add aria-describedby to link each field to its error message."
```

Then commit the optimisations to the `develop` branch:

```bash
git checkout -b develop
git add .
git commit -m "Optimise: fix mobile booking layout, improve form a11y, add slot date limit"
git push origin develop
```

This creates the PR for C.M3 evidence. Claude Code (in this chat or your terminal) will open the PR automatically.

---

## Troubleshooting

| Problem | Solution |
|---------|---------|
| Blank page | Check PHP errors: add `ini_set('display_errors',1);` to `config.php` |
| DB connection failed | Check `config.php` credentials, ensure MySQL is running |
| Slots return empty | Check the seed data was imported — open phpMyAdmin → `slots` table |
| `config.php` not found | Make sure you ran `cp config.example.php config.php` |
| 404 on API calls | Check XAMPP Apache is running, URL path matches |
