# Starter Theme

A block theme (Site Editor ready) built with **Vue 3**, **Tailwind CSS 4**, **TypeScript**, **Vite** and **ACF / Secure Custom Fields (SCF)** blocks. Plugins are managed with Composer and WPackagist.

The server renders the page with PHP and block markup. Vue is used for the interactive parts ("islands") only.

## Contents

1. [Requirements](#requirements)
2. [First-time setup](#first-time-setup)
3. [Daily workflow](#daily-workflow)
4. [Scripts reference](#scripts-reference)
5. [Project structure](#project-structure)
6. [Creating blocks](#creating-blocks)
7. [Using blocks](#using-blocks)
8. [Design tokens and Tailwind](#design-tokens-and-tailwind)
9. [Plugins](#plugins)
10. [Linting and formatting](#linting-and-formatting)
11. [Building and deploying](#building-and-deploying)
12. [Troubleshooting](#troubleshooting)

---

## Requirements

| Tool          | Version   | Notes                                              |
| ------------- | --------- | -------------------------------------------------- |
| WordPress     | 6.7+      |                                                    |
| PHP           | 8.1+      | Needs `zip`, `openssl`, `curl`, `mbstring` loaded  |
| Node.js       | 20.19+    | See `.nvmrc`                                       |
| Composer      | 2.x       | Installs plugins from WPackagist                   |
| ACF or SCF    | 6+        | Installed through Composer (Secure Custom Fields)  |

Local development is done with [LocalWP](https://localwp.com). Run Composer and WP-CLI from Local's **site shell** (right-click the site, then **Open site shell**).

## First-time setup

All commands are run from the theme folder (`wp-content/themes/<theme>`) unless stated otherwise.

1. **Set the environment type.** Add this to `wp-config.php`, above the "That's all, stop editing" line. Hot reload only works when it is `local`:

   ```php
   define( 'WP_ENVIRONMENT_TYPE', 'local' );
   ```

2. **Install the plugins.** `composer.json` lives in the WordPress root. The npm script runs it from there:

   ```bash
   npm run plugins:install
   ```

3. **Install the front-end dependencies:**

   ```bash
   npm install
   ```

4. **Activate the theme and plugins** in wp-admin, or with WP-CLI:

   ```bash
   wp theme activate <theme>
   wp plugin activate secure-custom-fields wordpress-seo wp-mail-smtp
   ```

5. **Start the dev server:**

   ```bash
   npm run dev
   ```

   Open the site. CSS and JS now load from `localhost:5173` with hot reload.

## Daily workflow

```bash
npm run dev        # build + hot reload while you work
npm run check      # before committing: types + lint + format check
npm run build      # production build (when testing the built output)
```

How hot reload works: `npm run dev` writes a `hot` file in the theme folder. PHP (`inc/Core/Vite.php`) sees it and loads assets from the Vite server instead of `dist/`. When you stop the server the file is removed and the theme falls back to `dist/`. If the site shows broken assets after a crash, delete `hot` by hand.

## Scripts reference

### npm scripts (run in the theme folder)

| Script                                 | What it does                                                                 |
| -------------------------------------- | ---------------------------------------------------------------------------- |
| `npm run dev`                          | Vite dev server with hot reload                                              |
| `npm run build`                        | Type-checks (`vue-tsc`), then builds to `dist/` with a manifest              |
| `npm run preview`                      | Serves the production build locally                                          |
| `npm run typecheck`                    | TypeScript and Vue type check only                                           |
| `npm run lint`                         | ESLint on TypeScript, Vue and config files                                   |
| `npm run lint:fix`                     | ESLint with auto-fix                                                         |
| `npm run format`                       | Prettier, writes changes                                                     |
| `npm run format:check`                 | Prettier, check only (use in CI)                                             |
| `npm run check`                        | `typecheck` + `lint` + `format:check`                                        |
| `npm run lint:php`                     | PHP_CodeSniffer (WordPress standards) from the WordPress root                |
| `npm run lint:php:fix`                 | Auto-fix PHP style issues with `phpcbf`                                      |
| `npm run make:block -- <name> [--vue]` | Generates a new ACF block (and optionally a Vue component)                   |
| `npm run plugins:install`              | Installs everything in `composer.lock` (root)                                |
| `npm run plugins:add -- <package>`     | Adds a plugin, e.g. `wpackagist-plugin/query-monitor`                        |
| `npm run plugins:update`               | Updates all plugins (add a package name to update one)                       |
| `npm run plugins:remove -- <package>`  | Removes a plugin                                                             |
| `npm run plugins:outdated`             | Lists plugins with newer versions                                            |

### Composer scripts (run in the WordPress root)

| Script                       | What it does                                    |
| ---------------------------- | ----------------------------------------------- |
| `composer lint:php`          | `phpcs` using `phpcs.xml.dist`                  |
| `composer lint:php:fix`      | `phpcbf`                                        |

### Useful WP-CLI commands

```bash
wp plugin list                    # installed plugins and their status
wp plugin activate <slug>
wp cache flush
wp rewrite flush
wp search-replace "https://old.com" "https://site.local" --all-tables --skip-columns=guid
```

## Project structure

```
wp-content/
├── mu-plugins/              Site-specific must-use plugins (tracked in git)
├── plugins/                 Managed by Composer (git-ignored)
└── themes/<theme>/
    ├── theme.json           Design tokens and editor settings
    ├── style.css            Theme header only
    ├── functions.php        Bootstrap (autoloader + Theme::boot())
    ├── templates/           Block templates (index, page, single, 404)
    ├── parts/               Template parts (header, footer)
    ├── patterns/            PHP block patterns
    ├── blocks/<name>/       ACF/SCF blocks: block.json + render.php
    ├── acf-json/            ACF field groups (synced automatically)
    ├── inc/
    │   ├── Core/            Setup, Blocks, Acf, Vite helper, View loader
    │   ├── Admin/           wp-admin only: settings page, editor assets, notices
    │   └── Frontend/        Public site only: assets, <head> clean-up
    ├── views/
    │   ├── admin/           PHP views for wp-admin screens
    │   └── frontend/        PHP views for the public site
    ├── src/
    │   ├── frontend/        Public entry + Vue components
    │   ├── admin/           wp-admin entry + Vue components
    │   ├── editor/          Block editor canvas entry
    │   ├── shared/          Island loader, global types
    │   └── styles/app.css   Tailwind + tokens mapped from theme.json
    ├── scripts/             Node helper scripts (block generator)
    └── dist/                Build output (git-ignored)
```

**Admin and public code never load together.** `Theme::boot()` loads `Admin\*` classes when `is_admin()` is true and `Frontend\*` classes otherwise. `Core\*` always loads.

To add a PHP module, create a class that implements `Starter\Core\Module` in `inc/Admin/`, `inc/Frontend/` or `inc/Core/`, then add it to the list in `inc/Theme.php`.

---

## Creating blocks

Blocks here are **ACF / SCF blocks**. Each block is a folder in `blocks/` with a `block.json` and a `render.php`. The theme registers every folder automatically, so no PHP needs editing.

### Option A: static block (PHP only)

For content with no client-side behaviour: heroes, cards, feature lists.

1. **Generate it:**

   ```bash
   npm run make:block -- feature-list
   ```

   This creates `blocks/feature-list/block.json` and `blocks/feature-list/render.php`.

2. **Create the fields.** In wp-admin go to **Custom Fields > Field Groups > Add New**:
   - Add your fields (the generated template expects a text field named `heading`).
   - Under **Location Rules**, choose **Block** is equal to **Feature List**.
   - Save. The group is written to `acf-json/` automatically. Commit that file.

3. **Edit `render.php`** to output your markup. Use Tailwind classes directly:

   ```php
   <section <?php echo get_block_wrapper_attributes( array( 'class' => 'my-12' ) ); ?>>
   	<h2 class="text-3xl font-bold text-ink"><?php echo esc_html( get_field( 'heading' ) ); ?></h2>
   </section>
   ```

4. Reload the editor. The block appears in the inserter under the category set in `block.json`.

### Option B: interactive block (Vue island)

For tabs, accordions, filters, carousels, forms with live validation.

1. **Generate it with a Vue component:**

   ```bash
   npm run make:block -- pricing-toggle --vue
   ```

   This also creates `src/frontend/components/PricingToggle.vue`.

2. Create the field group as in Option A (location: **Block** is equal to **Pricing Toggle**).

3. **Pass data from PHP to Vue** through `data-props`. The generated `render.php` already does this:

   ```php
   <div data-vue="PricingToggle" data-props="<?php echo esc_attr( wp_json_encode( array( 'heading' => $heading ) ) ); ?>">
   	<h2><?php echo esc_html( $heading ); ?></h2><!-- fallback -->
   </div>
   ```

4. **Receive the props in the component:**

   ```vue
   <script setup lang="ts">
   defineProps<{ heading: string }>();
   </script>

   <template>
     <h2 class="text-3xl font-bold">{{ heading }}</h2>
   </template>
   ```

How islands work:
- The component name in `data-vue` must match the `.vue` filename (`PricingToggle.vue`).
- The HTML inside the div is the fallback. It shows with no JavaScript, in the editor preview and until Vue loads. Vue replaces it when it mounts.
- Each component is its own lazy chunk, so a page only downloads the components it uses.
- Sanitise anything you send to Vue (`wp_kses_post`, `esc_html`, `wp_strip_all_tags`). `v-html` is allowed only for content already sanitised in PHP.
- Admin screens use the same pattern with components in `src/admin/components/`.
- The FAQ block (`blocks/faq`) is a complete working example.

### Block checklist

- [ ] Block folder name is kebab-case and `name` in `block.json` is `acf/<folder-name>`
- [ ] Field group saved with location **Block is equal to** your block
- [ ] `acf-json/` change committed
- [ ] All output escaped in `render.php`
- [ ] Empty state handled (`$is_preview` shows a hint in the editor)
- [ ] `npm run check` passes

### Block patterns

A pattern is a reusable arrangement of blocks. Add a PHP file to `patterns/`:

```php
<?php
/**
 * Title: Call to action
 * Slug: starter/cta
 * Categories: starter
 */
?>
<!-- wp:group {"className":"bg-primary text-surface py-16","layout":{"type":"constrained"}} -->
<div class="wp-block-group bg-primary text-surface py-16">
	<!-- wp:heading -->
	<h2 class="wp-block-heading">Ready to start?</h2>
	<!-- /wp:heading -->
</div>
<!-- /wp:group -->
```

Tip: build the layout in the editor, switch to the **Code editor** (Ctrl/Cmd+Shift+Alt+M), and copy the markup into the pattern file.

## Using blocks

- **In pages and posts:** click the **+** inserter, search for the block title (for example "FAQ") and fill in its fields in the sidebar or on the block.
- **In templates and template parts:** open **Appearance > Editor > Templates** (or **Patterns**), select a template, click the **+** and insert the block. Changes are saved to the database. To keep them in code, export the template and copy its markup into `templates/*.html` or `parts/*.html`.
- **Patterns:** open the inserter, choose the **Patterns** tab and pick the **Starter** category.
- **Styling in the editor:** `src/editor` loads the same Tailwind CSS into the editor canvas, so blocks look the same while editing as on the site. Vue islands show their PHP fallback markup in the editor preview.

## Design tokens and Tailwind

`theme.json` is the single source of truth for colours, fonts and sizes. `src/styles/app.css` maps those WordPress variables to Tailwind, so `bg-primary`, `text-ink` and `font-sans` match what the Site Editor shows.

Add a colour in two steps:

1. Add it to `settings.color.palette` in `theme.json`:

   ```json
   { "slug": "accent", "name": "Accent", "color": "#f97316" }
   ```

2. Map it in `src/styles/app.css` under `@theme inline`:

   ```css
   --color-accent: var(--wp--preset--color--accent);
   ```

   Now `bg-accent`, `text-accent` and `border-accent` work.

Notes:
- Tailwind's Preflight is **not** loaded, so WordPress core and `theme.json` element styles keep working. To enable it, add `@import "tailwindcss/preflight.css" layer(base);` to `app.css`.
- Tailwind scans `.php`, `.html` and `.vue` files automatically, so classes in `render.php`, templates and patterns are picked up.
- In wp-admin, Tailwind is prefixed (`tw:flex`, `tw:p-4`) so it doesn't clash with WordPress admin styles.

## Plugins

Plugins are declared in `composer.json` in the WordPress root and installed from [WPackagist](https://wpackagist.org) into `wp-content/plugins`.

```bash
npm run plugins:add -- wpackagist-plugin/query-monitor
npm run plugins:update
npm run plugins:update -- wpackagist-plugin/wordpress-seo
npm run plugins:remove -- wpackagist-plugin/query-monitor
npm run plugins:outdated
```

- Package names are `wpackagist-plugin/<wordpress.org-slug>`.
- Commit `composer.lock`. Installed plugins and `vendor/` are git-ignored.
- Composer only installs plugins. Activate them in wp-admin or with `wp plugin activate <slug>`.
- On production, run `composer install --no-dev` and set `define( 'DISALLOW_FILE_MODS', true );` so plugins aren't updated from wp-admin.
- Premium plugins (ACF Pro and similar) aren't on WPackagist. Use a private Composer repository.
- `mu-plugins/` is tracked in git, since it holds site-specific code.

## Linting and formatting

| Tool                     | Covers                                 | Config                         |
| ------------------------ | -------------------------------------- | ------------------------------ |
| `vue-tsc`                | TypeScript and Vue types               | `tsconfig.json`                |
| ESLint                   | `.ts`, `.vue`, `.js`, `.mjs`           | `eslint.config.js`             |
| Prettier                 | `src/`, `scripts/`, root config files  | `.prettierrc.json`             |
| PHP_CodeSniffer (WPCS)   | PHP in the theme and `mu-plugins`      | `phpcs.xml.dist` (WP root)     |

Run everything before you commit:

```bash
npm run check          # types, ESLint, Prettier
npm run lint:php       # PHP coding standards
```

Prettier deliberately does not touch `templates/`, `parts/`, `patterns/`, `blocks/` or `theme.json`. Those contain WordPress block markup, where reformatting can change behaviour.

Editor tips: install the ESLint, Prettier, Vue (Official) and Tailwind CSS IntelliSense extensions in VS Code.

## Building and deploying

1. `npm ci && npm run build` produces `dist/` (JS, CSS and `.vite/manifest.json`).
2. `composer install --no-dev --optimize-autoloader` installs plugins.
3. Deploy the repo with `dist/` included. `dist/` is git-ignored, so build it in CI or on the server. If you deploy by pulling the repo on the server with no build step, remove `dist/` from `.gitignore` and commit it.
4. On production don't set `WP_ENVIRONMENT_TYPE` to `local`. The theme then always loads `dist/`, even if a stray `hot` file exists.

Suggested CI steps:

```bash
npm ci
npm run check
npm run build
composer install --no-dev --optimize-autoloader   # in the WordPress root
```

## Troubleshooting

| Problem                                                         | Fix                                                                                       |
| --------------------------------------------------------------- | ----------------------------------------------------------------------------------------- |
| Admin notice "Theme assets are not built"                       | Run `npm install && npm run build`, or start `npm run dev`                                |
| Page loads with no styles in dev                                | Confirm `WP_ENVIRONMENT_TYPE` is `local` and `npm run dev` is running                     |
| Page broken after the dev server crashed                        | Delete the `hot` file in the theme folder                                                 |
| New Tailwind class does nothing                                 | Check the colour or token is mapped in `app.css`, and the file is not git-ignored         |
| Block missing from the inserter                                 | Check `block.json` is valid JSON and ACF/SCF is active                                    |
| Block shows no fields                                           | Field group location must be **Block is equal to** this block                             |
| `composer install`: zip or openssl extension missing            | Enable `extension=zip` and `extension=openssl` in the `php.ini` Composer uses (`php --ini`) |
| Composer asks for a GitHub token                                | Create a token with no scopes, then `composer config --global github-oauth.github.com <token>` |
| Composer output mentions `svn` not found                        | Secondary error. Fix the earlier `Failed to download ... from dist` line instead          |
| `wp db import`: Unknown database 'local'                        | Run WP-CLI from Local's site shell, with the site started                                 |
| PHP startup warnings about extensions in Local                  | Update the Visual C++ Redistributable, or switch the site to PHP 8.3 in Local             |

## License

GPL-2.0-or-later