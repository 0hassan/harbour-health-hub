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

## API Endpoints

| Endpoint | Method | Description |
|----------|--------|-------------|
| `api/slots.php` | GET | Returns available slots for a date/service |
| `api/book.php` | POST | Submits a booking |
| `api/contact.php` | POST | Submits a contact enquiry |

## Setup

See **[TESTING.md](TESTING.md)** for full local setup instructions.

Quick start:
```bash
# 1. Clone
git clone https://github.com/0hassan/harbour-health-hub.git
cd harbour-health-hub

# 2. Drop folder in XAMPP htdocs
# cp -r . /path/to/xampp/htdocs/harbour-health-hub

# 3. Import database
mysql -u root -p < schema.sql

# 4. Configure
cp config.example.php config.php
# Edit config.php with your DB credentials

# 5. Visit
# http://localhost/harbour-health-hub/
```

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
