# rm-manager

Production-oriented starter for buildings, flats, tenants, billing, payments, dashboard KPIs, and WhatsApp bill reminders. Built for **Hostinger shared hosting** (PHP + MySQL) and local development (SQLite or MySQL).

## Requirements

- PHP 8.2+
- Composer
- Node 18+ (for Vite / Tailwind assets)
- MySQL on production; SQLite optional locally

## Setup

```bash
cp .env.example .env
composer install
php artisan key:generate
```

**Local SQLite (default in `.env.example`):** ensure `DB_CONNECTION=sqlite` and the file `database/database.sqlite` exists (empty file is fine).

```bash
php artisan migrate
php artisan db:seed
npm install
npm run dev
```

In another terminal:

```bash
php artisan serve
```

**MySQL (e.g. Hostinger):** set `DB_CONNECTION=mysql` and `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, then `php artisan migrate --force` and seed if desired.

### Demo logins (after seed)

- Admin: `admin@rentalpro.com` / `Admin@123`
- Manager: `manager@rentalpro.com` / `Manager@123`

## Production build (Hostinger)

1. Upload the project; point the domain **document root** to `public/`.
2. Set `.env` with MySQL credentials, `APP_DEBUG=false`, `APP_URL=https://your-domain`.
3. On your machine or CI: `npm ci && npm run build`, commit `public/build`, **or** run `npm run build` on the server if Node is available.
4. Run:

   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan config:cache
   php artisan route:cache
   php artisan migrate --force
   ```

5. Cron (hPanel): every minute run  
   `php /home/USER/domains/YOURDOMAIN/public_html/artisan schedule:run`  
   (adjust path). This runs the monthly bill command on the 1st at 06:00 server time.

## API (Sanctum)

Base URL: `/api`. Login:

```http
POST /api/auth/login
Content-Type: application/json

{"email":"admin@rentalpro.com","password":"Admin@123","device_name":"postman"}
```

Use `Authorization: Bearer <token>` on subsequent requests.

Main endpoints:

- `GET /api/auth/me`
- `GET|POST|PUT|DELETE /api/buildings`, `/api/flats`, `/api/tenants`, `/api/bills`, `/api/payments`
- `POST /api/bills/generate-monthly` — body: `year`, `month`, optional `due_day`, `electricity`, `maintenance`, `late_fee`
- `GET /api/dashboard`
- `POST /api/notifications/bill` — `{ "bill_id": 1 }`

Query filters: `buildingId`, `tenantId`, `status` (bills), `buildingId`/`status` (flats), `q` (tenants), `billId` (payments).

## WhatsApp

- `WHATSAPP_PROVIDER=mock` logs reminders only.
- `WHATSAPP_PROVIDER=twilio` with `TWILIO_*` in `.env` sends via Twilio WhatsApp API.

## License

MIT
