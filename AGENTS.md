# AGENTS.md

Guidance for Codex and other coding agents working in this repository.

The repo has two apps:

| Folder | What it is | Stack |
|---|---|---|
| `backend/` | ERP and marketplace API, built on Akaunting | Laravel 9 (PHP 8.0+), MySQL, Redis |
| `frontend/` | Customer marketplace and Vendor Hub web app | Nuxt 2 (Vue 2), Vuex, static SPA |
| `frontend/VendorHub-Marketplace/` | Standalone dashboard prototype | Vue 3, Vite |

---

## Backend: `backend/`

### Stack
- **Framework:** Laravel 9 on PHP `^8.0.2`. Required extensions: bcmath, ctype, curl, dom, fileinfo, gd, intl, json, mbstring, openssl, tokenizer, xml, zip.
- **Base product:** Akaunting 3 (accounting software). Akaunting packages are under `akaunting/laravel-*`.
- **Database:** MySQL 5.7 through Eloquent. `doctrine/dbal` handles schema changes.
- **Cache and queue:** Redis 7 in Docker. The default `.env` uses the `file` cache and the `sync` queue.
- **Auth:** Laravel Passport (OAuth2, bearer tokens used by the frontend) and Sanctum. Laratrust handles roles and permissions. `firebase/php-jwt` is also installed.
- **Admin UI:** Blade views, Livewire 2, Tailwind, Vue 2 components and Element UI, all built with Laravel Mix (`webpack.mix.js`).
- **Other key packages:** Elasticsearch 8, Maatwebsite Excel, DomPDF, Spatie Browsershot, Spatie Activitylog, Spatie Translatable, owen-it Auditing, Plank Mediable, S3 through Flysystem, Omnipay, PayTabs, Salla OAuth.
- **API docs:** Scribe (`knuckleswtf/scribe`).
- **Tests:** PHPUnit 9 and Paratest.

### Layout
- `app/`: core application code (namespace `App\`).
- `modules/`: feature modules (namespace `Modules\`), each with its own `module.json`, `Routes`, `Http`, `Models`, `Database` and `Resources`. Modules include:
  - `Marketplace`: the main module for this product.
  - `Inventory`, `Warehouse`, `Pos`, `SalesPurchaseOrders`, `Estimates`, `CreditDebitNotes`, `DoubleEntry`, `Payroll`, `Employees`, `Zatca` (Saudi e-invoicing), `Salla`, `Shopify`, `Woocommerce`, `PayTabs`, `PaypalStandard`, `OfflinePayments`, and others.
- `routes/`: route files `api.php`, `main-api.php`, `api-guest.php`, `operator-api.php`, `admin.php`, `superAdmin.php`, `portal.php`, `guest.php`, `web.php` and the `v2/` folder.
- `overrides/`: patched copies of vendor classes that replace the originals through PSR-4 autoload. They cover Livewire, Maatwebsite Excel, Illuminate Translation and View, Symfony Process, and laravel-module commands. Edit these files; never edit `vendor/`.
- `database/`: migrations, factories and seeds (namespace `Database\Seeds`).
- `resources/`: Blade views, language files, and JS/SCSS for Mix.
- `tests/`: `Feature/` and `Unit/` tests.

### Commands
```bash
composer install
cp env.example .env && php artisan key:generate
php artisan migrate
php artisan serve              # or: docker compose up (app on :81, MySQL on :3355, Redis on :8855)
npm install && npm run dev     # admin assets via Laravel Mix (npm run prod for production)
php artisan test               # or vendor/bin/phpunit
php artisan module:list        # list the Akaunting modules
```

### Conventions
- Put new features in the relevant module under `modules/<Name>/`, not in `app/`, unless the change is truly core.
- API responses use `marcin-orlowski/laravel-api-response-builder`. Match the response shape of the endpoints around your change.
- Most data is company-scoped. API URLs carry the company ID (`{base}/{companyID}/...`). Keep queries scoped to the company.
- Every schema change needs a migration. Never edit existing migrations that have already run.
- Write translatable text with `trans()` and add keys for both `en-GB` and `ar-SA` (the product supports right-to-left Arabic).

---

## Frontend: `frontend/`

### Stack
- **Framework:** Nuxt 2 (`^2.14.7`) on Vue 2, with `ssr: false` and `target: 'static'`. It builds a client-only single-page app.
- **State:** Vuex modules in `store/`, persisted with `vuex-persistedstate`.
- **HTTP:** Axios. The shared client is in `repositories/repository.js` and reads `VUE_APP_BASE_URL` from `.env` through `@nuxtjs/dotenv`. The bearer token, `companyID` and `lang` come from `localStorage`.
- **i18n:** `@nuxtjs/i18n` with `lang/en.js` and `lang/ar.js`. Plugins handle right-to-left direction (`direction-control.js`, `locale-restore.js`, `language-persist.js`).
- **UI libraries:** SCSS (Sass), the Molla ecommerce template, Swiper, vue-js-modal, vue-toastify, noUiSlider, Leaflet, vue2-google-maps, and Firebase for chat and messages.
- **Documents:** jsPDF, html2canvas, JsBarcode and qrcode for invoices and labels.

### Layout
- `pages/`: routes, including `shop/`, `product/`, `blog/`, `vendor-hub/`, `messages.vue` and `chat-vendor.vue`.
- `components/`: `elements/`, `partial/`, `silky/` and `vendor-hub/`.
- `layouts/`: `default`, `vendor-hub`, `auth`, `empty` and `error`.
- `middleware/`: `auth`, `vendor-auth`, `checkout-auth`, `locale-sync` and `route`.
- `store/`: cart, wishlist, orders, RFQ, and vendor modules (`vendorProducts`, `vendorInvoices`, `vendorPurchaseOrders` and others).
- `plugins/`: all are client-only (`ssr: false`).
- `static/` and `assets/`: static files and SCSS.

### Commands
```bash
npm install
npm run dev        # nuxt dev server
npm run build      # production build
npm run generate   # static output in dist/
```

### Conventions
- Because the app is client-only, `window` and `localStorage` are always available. Still guard them in code shared with plugins.
- Send API calls through `repositories/repository.js` and Vuex actions, not raw `axios` calls in components.
- Add every new UI string to both `lang/en.js` and `lang/ar.js`, and check that the layout still works right-to-left.
- Vendor screens go under `pages/vendor-hub/` and `components/vendor-hub/`, and use the `vendor-hub` layout and `vendor-auth` middleware.

---

## VendorHub prototype: `frontend/VendorHub-Marketplace/`
A separate Vue 3 and Vite app with its own `package.json`. It is not part of the Nuxt build.
```bash
npm install
npm run dev | build | lint | test | test:e2e   # Vite, ESLint, Vitest, Playwright
```

---

## General rules for agents
- Never commit `.env` files, tokens, API keys or passwords. Use `env.example` and `.env.example` for placeholders.
- Do not edit `backend/vendor/` or `node_modules/`.
- Keep changes small and scoped to one app unless the task needs an API change on both sides. If it does, update the backend endpoint and the frontend repository or store together.
- Run the relevant tests or build before you finish: `php artisan test` for the backend, and `npm run build` for the frontend.
