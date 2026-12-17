# Starter Theme

Block theme (Site Editor ready) with Vue 3 islands, Tailwind CSS 4, TypeScript, Vite and ACF / SCF blocks.

**Requires:** WordPress 6.7+, PHP 8.1+, Node 20.19+ (see `.nvmrc`), ACF 6+ or Secure Custom Fields.

## Quick start

```bash
npm install
npm run dev      # Vite dev server + HMR (only used when WP_ENVIRONMENT_TYPE is "local")
npm run build    # production build into /dist
npm run typecheck
```

Set `define( 'WP_ENVIRONMENT_TYPE', 'local' );` in `wp-config.php` (wp-env, LocalWP and DDEV usually do this).
`npm run dev` writes a `hot` file; PHP detects it and loads assets from `localhost:5173`.
Stop the server and the file is removed, so the site falls back to `/dist`.

## Structure

```
templates/ parts/ patterns/ theme.json   Block theme (HTML templates, design tokens)
blocks/<name>/                           block.json + render.php (ACF/SCF blocks)
acf-json/                                ACF field groups (auto-synced)
inc/Core/                                Setup, Blocks, Acf, Vite helper, View loader
inc/Admin/                               wp-admin only: settings page, editor assets, notices
inc/Frontend/                            Front-end only: assets, <head> clean-up
views/admin/  views/frontend/            PHP view partials
src/frontend/                            Public entry + Vue components
src/admin/                               wp-admin entry + Vue components (Tailwind prefixed `tw:`)
src/editor/                              Block editor canvas entry
src/shared/                              Island loader, global types
src/styles/app.css                       Tailwind + tokens mapped from theme.json
```

## Conventions

- **Tokens live in theme.json.** `app.css` maps them to Tailwind (`bg-primary`, `text-ink`, ...). Add a colour in theme.json, then add one line to `@theme` in `app.css`.
- **Vue islands.** Render `<div data-vue="ComponentName" data-props="...json...">fallback</div>` in PHP and create `src/frontend/components/ComponentName.vue`. Same in admin with `src/admin/components/`.
- **New block:** copy `blocks/faq`, change the name in `block.json`, edit the field group in the ACF UI (it saves to `acf-json/`).
- **Admin vs front end** PHP never loads together: `Theme::boot()` picks by `is_admin()`.
- Commit `dist/` or build it in CI; it is git-ignored by default.
