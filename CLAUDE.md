# Site project notes

## Stack
- WordPress block theme (Site Editor), local dev with LocalWP on Windows.
- Theme: `wp-content/themes/<your-theme>` using Vue 3 islands, Tailwind CSS 4,
  TypeScript, Vite 7, ACF/SCF blocks.
- Plugins are managed by Composer from WPackagist. `composer.json` is in the
  WordPress root. Never edit `wp-content/plugins/*` by hand.
- Git repo covers the whole site: `mu-plugins/` and the custom theme are tracked;
  plugins, uploads, core, `dist/` and `vendor/` are ignored.

## Commands (run in the theme folder)
- `npm run dev` Vite dev server with HMR (needs WP_ENVIRONMENT_TYPE=local)
- `npm run build` typecheck + production build to dist/
- `npm run check` typecheck + ESLint + Prettier check
- `npm run lint:php` PHPCS (WordPress standards, runs from WP root)
- `npm run make:block -- <name> [--vue]` scaffold a new ACF block
- `npm run plugins:add|update|remove|outdated -- <pkg>` wraps Composer in the WP root

## Architecture
- `inc/Core` always loads; `inc/Admin` only in wp-admin; `inc/Frontend` only on
  the public site. Modules implement `Starter\Core\Module` and are listed in
  `inc/Theme.php`.
- Views: `views/admin/`, `views/frontend/`. Source: `src/frontend`, `src/admin`,
  `src/editor`, `src/shared`.
- Blocks: `blocks/<name>/block.json` + `render.php`, auto-registered. Field groups
  live in `acf-json/` and must be committed.
- Vue islands: PHP renders `<div data-vue="Name" data-props="{json}">fallback</div>`;
  component is `src/frontend/components/Name.vue`.
- Products: `inc/Core/Products.php` registers the `product` post type and the
  `product_brand` (brand > range; breadcrumb/eyebrow first), `product_category` (mega menu columns), `product_industry` (parent = industry group)
  and `product_availability` (fixed: For Hire, For Sale, Supply & Install) taxonomies.
  Fields: `acf-json/group_starter_product_details.json`. Mega menu data: `Products::menu_columns()`.
- Product page blocks MUST be named `products-<name>` (folder `blocks/products-<name>`,
  block `acf/products-<name>`); they are auto-placed in the "Products" inserter category.
- Design tokens live in `theme.json`; `src/styles/app.css` maps them to Tailwind.
  Admin Tailwind is prefixed `tw:`.

## Rules
- Escape all output in PHP (esc_html, esc_attr, esc_url, wp_kses_post).
- Tailwind only sees complete class names written in files. Never build class
  names by string concatenation; use lookup arrays.
- Do not reformat `templates/`, `parts/`, `patterns/` or `theme.json` with Prettier.
- Run `npm run check` and `npm run lint:php` before finishing a task.

## Known environment issues
- Local's PHP 8.5 failed to load extensions (Visual C++ runtime mismatch).
  Composer needs zip, openssl, curl, mbstring loaded. Prefer PHP 8.3 in Local.
- Local does not set WP_ENVIRONMENT_TYPE; it must be defined in wp-config.php.

## In progress
- Building blocks one at a time. First: CTA Button (static ACF block with link,
  style, size, full-width fields). Next ideas: Hero, Card grid, Tabs (Vue).