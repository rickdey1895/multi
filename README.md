# 🛍️ Digmarket — Laravel eCommerce Platform (AliExpress-inspired)

**Digmarket** is a starter multi-vendor eCommerce platform scaffold built for **Laravel 11**.
Brand colors: **Blue: #0052CC** and **Yellow: #FFD60A**.

## Included (starter)
- Laravel-ready folder structure (placeholder files)
- Blade templates: home, category, product, cart, checkout
- Admin and Vendor dashboard placeholder views
- TailwindCSS (configured) + Vite setup files
- Example routes: `web.php`, `admin.php`, `vendor.php`
- `.env.example` stub
- `README.md` (this file)
- Placeholder assets (logo, favicon)
- Basic `package.json`, `composer.json` placeholders

## Quick start (developer)
1. Move the files into a fresh Laravel project (or use these as a starter):
   - Replace `composer.json` and run `composer install`
   - Run `npm install && npm run dev` (Vite)
2. Copy `.env.example` → `.env` and configure DB and keys.
3. Run migrations and seeders as needed.
4. Start server: `php artisan serve`

## Structure (top-level)
```
Digmarket/
├─ app/
├─ routes/
│  ├─ web.php
│  ├─ admin.php
│  └─ vendor.php
├─ resources/
│  ├─ views/
│  │  ├─ layouts/app.blade.php
│  │  ├─ home.blade.php
│  │  ├─ product.blade.php
│  │  ├─ cart.blade.php
│  │  ├─ checkout.blade.php
│  │  ├─ admin/dashboard.blade.php
│  │  └─ vendor/dashboard.blade.php
│  ├─ css/app.css
│  └─ js/app.js
├─ tailwind.config.js
├─ vite.config.js
├─ package.json
├─ composer.json
└─ .env.example
```

## Branding
Primary Blue: `#0052CC`  
Accent Yellow: `#FFD60A`

---

If you want, I can:
- Add example controllers, migrations, and seeders.
- Wire up Laravel Breeze auth scaffolding.
- Create a working demo (with SQLite DB) so `php artisan serve` boots a tiny demo.

Tell me which extra pieces you want next, or download the zip included with this message.
