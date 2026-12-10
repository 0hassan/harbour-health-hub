# Setup — Harbour Health Hub (run it locally)

A PHP 8 + MySQL 8 website. Pick **one** option below. Option A is the quickest if you have Docker; Option B is for XAMPP / MAMP / Laragon.

> **Important:** the site must be served at **`/harbour-health-hub/`** (links and CSS are hard-coded to that path). Keep the folder name exactly `harbour-health-hub`.

## What's in the project

| File | Purpose |
|------|---------|
| `config.php` | Database settings (our "env" file). Defaults: host `localhost`, database `harbour_health_hub`, user `root`, password blank. Environment variables `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` override them. |
| `schema.sql` | Creates the `harbour_health_hub` database, its 4 tables (`slots`, `bookings`, `contacts`, `users`), sample booking slots and the staff login |
| `docker-compose.yml`, `Dockerfile` | One-command setup (Option A) |
| `docs/test-plan.md`, `TESTING.md` | Test plan (T01–T20) and testing guide |
| `test-results/` | Test notes, screenshots, and `api-checks.sh` (API regression checks) |

---

## Option A — Docker (recommended, any OS)

Needs [Docker Desktop](https://www.docker.com/products/docker-desktop/) running.

```bash
cd harbour-health-hub
docker compose up -d --build
```

Wait about 30 seconds for MySQL to start and import `schema.sql`, then open:

**http://localhost:8080/harbour-health-hub/**

| Setting | Value |
|---------|-------|
| Website | http://localhost:8080/harbour-health-hub/ |
| DB host (from the web container) | `db` |
| DB host (from your machine, e.g. TablePlus/Workbench) | `127.0.0.1`, port `3307` |
| Database | `harbour_health_hub` |
| User / password | `root` / `root` |

Useful commands:

```bash
docker compose logs -f db        # watch MySQL start / import
docker compose down              # stop
docker compose down -v           # stop AND delete the database (fresh import on next up)
```

If port 8080 or 3307 is already in use, change the left-hand number in `docker-compose.yml` (e.g. `"8081:80"`).

---

## Option B — XAMPP / MAMP / Laragon

1. **Copy the folder** into your web root, keeping the name `harbour-health-hub`:
   - XAMPP (Windows): `C:\xampp\htdocs\harbour-health-hub`
   - XAMPP (Mac): `/Applications/XAMPP/htdocs/harbour-health-hub`
   - MAMP: `/Applications/MAMP/htdocs/harbour-health-hub`
   - Laragon: `C:\laragon\www\harbour-health-hub`
2. **Start Apache and MySQL** from the control panel.
3. **Import the database:** open http://localhost/phpmyadmin → **Import** → choose `schema.sql` → **Go**.
   Or in a terminal: `mysql -u root -p < schema.sql`
4. **Check `config.php`.** It already works for XAMPP and Laragon (user `root`, blank password).
   For **MAMP**: change the password default to `'root'`, and in MAMP → Settings → Ports click **"Set Web & MySQL ports to 80 & 3306"** (the app connects on MySQL's standard port 3306).
5. Open **http://localhost/harbour-health-hub/**

---

## Check it works

1. Home page loads with styling and the favicon.
2. **Book a Session** → choose **Yoga Class** → pick **tomorrow's date** → **Check Availability**: a 7:00 AM slot with 12 spaces appears.
3. Book it: you get a reference like `HHH-1`, and the slot shows 11 spaces.
4. Optional API checks (needs bash + curl; Git Bash works on Windows):
   ```bash
   bash test-results/api-checks.sh http://localhost:8080/harbour-health-hub   # Docker
   bash test-results/api-checks.sh http://localhost/harbour-health-hub        # XAMPP
   ```
   All 24 should print `PASS` on a freshly imported database.

## Staff login

| | |
|---|---|
| Login page | `/harbour-health-hub/login.php` (also linked as **Staff Login** in the footer) |
| Email | `admin@harbourhealthhub.com.au` |
| Password | `Admin123!` |

After logging in you land on the **Staff Dashboard** (`admin.php`), which lists bookings and contact enquiries. **Log Out** is at the top right. Opening `admin.php` while logged out sends you to the login page.

To change the password, make a new hash and update the row:

```bash
php -r "echo password_hash('NewPassword', PASSWORD_DEFAULT);"            # XAMPP: C:\xampp\php\php.exe
docker compose exec web php -r "echo password_hash('NewPassword', PASSWORD_DEFAULT);"   # Docker
```
```sql
UPDATE users SET password_hash = '<paste hash>' WHERE email = 'admin@harbourhealthhub.com.au';
```

## Troubleshooting

| Problem | Fix |
|---------|-----|
| Login says "Incorrect email or password" with the right details | The database was imported before the login was added. Re-import `schema.sql`, or run only its `users` section. |
| "Database connection failed." | MySQL isn't running, or the details in `config.php` are wrong. With Docker, wait for `docker compose logs db` to show "ready for connections". |
| No slots found for any date | Sample slots are created **relative to the day you import** (the next 1–7 days only). Re-import `schema.sql` (Docker: `docker compose down -v && docker compose up -d`). |
| Page has no styling / links 404 | The site isn't at `/harbour-health-hub/`. Check the folder name and the URL. |
| 403 on `config.php` or `.sql` | Expected: `.htaccess` blocks those files on purpose. |

## For an AI assistant (Claude Code etc.) setting this up

Prefer Option A: run `docker compose up -d --build` in this folder, wait for MySQL ("ready for connections" in `docker compose logs db`), then verify that `curl -s "http://localhost:8080/harbour-health-hub/api/slots.php?date=$(date -v+1d +%F 2>/dev/null || date -d tomorrow +%F)&service=Yoga+Class"` returns JSON with `"slots":[{`. Don't rename the folder or change the `/harbour-health-hub/` paths. `config.php` reads `DB_*` environment variables, so no file edits are needed for Docker.
