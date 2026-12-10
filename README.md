# Harbour Health Hub

BTEC International Level 3 IT — Unit 6: Website Development  
**Activity 4: Develop & Test** | Learning Aim C (C.P4, C.P5, C.M3)

A community wellness centre website built with PHP 8, MySQL and vanilla JS/CSS.

## Stack

| Layer | Technology |
|-------|-----------|
| Backend | PHP 8+ |
| Database | MySQL 8 |
| Frontend | HTML5, CSS3 (custom design system), Vanilla JS |
| Accessibility | WCAG 2.1 AA |

## Pages

| File | Purpose |
|------|---------|
| `index.php` | Home — hero, services overview, membership snapshot, testimonials |
| `services.php` | Full services list + membership comparison |
| `about.php` | Mission, values, team, accessibility statement |
| `booking.php` | AJAX slot picker + booking form |
| `contact.php` | Contact/enquiry form |
| `login.php` | Staff login (default: `admin@harbourhealthhub.com.au` / `Admin123!`) |
| `admin.php` | Staff dashboard: bookings and enquiries (login required) |
| `logout.php` | Ends the staff session (POST) |

## API Endpoints

| Endpoint | Method | Description |
|----------|--------|-------------|
| `api/slots.php` | GET | Returns available slots for a date/service |
| `api/book.php` | POST | Submits a booking |
| `api/contact.php` | POST | Submits a contact enquiry |

## Setup

See **[SETUP.md](SETUP.md)**: one command with Docker (`docker compose up -d --build` → http://localhost:8080/harbour-health-hub/), or XAMPP/MAMP/Laragon steps. Testing guide: [TESTING.md](TESTING.md).

## Colour Palette (WCAG 2.1 AA)

| Name | Hex | Contrast on White |
|------|-----|------------------|
| Harbour Teal | `#2A7F7F` | 4.63:1 ✓ |
| Deep Navy | `#1A3A5C` | 8.52:1 ✓ |
| Wellness Green | `#3A8A3A` | 5.14:1 ✓ |
| Charcoal | `#222222` | 16.1:1 ✓ |

## Branch Strategy

| Branch | Purpose |
|--------|---------|
| `main` | Initial build (before optimisation) |
| `develop` | Post-testing optimisations |
| PR: `develop → main` | C.M3 evidence — before/after diff |
