# Fashion Store — Digbly CMS Template

An editorial, image-led storefront template for a fashion apparel shop, built on [Digbly CMS](https://github.com/digbly/cms) with Laravel 12, Blade, Alpine.js, Tailwind CSS 4 and the [digbly/ecommerce](https://github.com/digbly/ecommerce-module) module.

## Features

- Homepage assembled from admin-editable blocks: split hero, category tiles, new arrivals rail, lookbook mosaic, sale edit, brand story, street film and journal.
- Catalogue with category, size, colour, line, price, sale and stock filters plus sorting.
- Product page with stacked gallery, colour swatches, size buttons, help links, reviews and related pieces.
- Cart drawer and cart page, promo codes, guest checkout, order confirmation.
- Journal (blog) with categories, comments and sidebar widgets; static pages; search; 403/404/419/500/503 pages.
- English (default) and Vietnamese, with `/vi` prefixed URLs.

## Installation

```bash
git clone git@github.com:digbly/fashion-store.git
cd fashion-store

composer setup                   # dependencies, .env, app key, Passport keys, migrate
php artisan db:seed              # demo user test@example.com / password
php artisan demo:seed            # demo catalogue, pages, menus and photographs
php artisan storage:link
pnpm install && pnpm run build

php artisan serve
```

Set `APP_URL` in `.env` to the address you serve from, so that media URLs resolve. The admin panel is at `/admin`; create an administrator with `php artisan make:user --super-admin`.

`demo:seed` can be run again at any time. It restores the demo catalogue, pages and menus, and keeps customizer values that already exist.

## Editing the storefront

| What | Where in the admin |
| --- | --- |
| Homepage blocks, their headings and texts per language | Customize → Home Page |
| Hero, lookbook, film and story media and links | Customize → Homepage hero / Lookbook, film & story |
| Contact details, default delivery country, social links | Customize → Store contact / Social links |
| Header menu, announcement bar, service strip, footer columns, product help links | Appearance → Menus (one location each) |
| Blog sidebar | Customize → Widgets |
| Products, categories, coupons, orders, shipping, payments, reviews | Shop (ecommerce module) |

Interface strings live in `resources/lang/{en,vi}/frontend.php`.

## Demo images

Photographs are CC0 and the homepage video is CC BY 3.0 (attribution required); every source, author and licence is listed in [database/data/fashion-store/images/SOURCES.md](database/data/fashion-store/images/SOURCES.md). All names, prices and contact details in the demo are fictitious.

## Testing

```bash
php artisan test
vendor/bin/pint --test
pnpm run build
```

## License

Based on Digbly CMS and released under the Common Public Attribution License 1.0 (CPAL-1.0). See [LICENSE](LICENSE).
