# WP Theme Starter

WordPress starter theme with Vite, Tailwind CSS, TypeScript and Alpine.js.

## Start development

Install dependencies:

```bash
pnpm install
```

Add this constant to the local `wp-config.php` so the theme loads CSS and JavaScript from the Vite development server instead of `assets/build/`:

```php
define("WP_THEME_STARTER_VITE_DEV_SERVER", true);
```

Start Vite and open the WordPress site:

```bash
pnpm dev
```

Edit files here:

- PHP markup: `template-parts/` and theme PHP files
- Styles: `src/styles/main.css`
- Scripts: `src/scripts/main.ts`

## Build

```bash
pnpm build
```

This checks TypeScript, builds production CSS and JavaScript, and creates the ready-to-use WordPress theme at:

```text
release/wp-theme-starter/
```

All working source files remain in the project root. The complete production theme that can be installed or deployed is generated in the `release/` directory.

## How it works

WordPress always renders the PHP templates.

During development, `pnpm dev` starts Vite on `http://localhost:5173`. The constant in `wp-config.php` tells the theme to load `src/scripts/main.ts` from that server. The script imports `src/styles/main.css`, so Vite sends both JavaScript and styles directly to the browser and updates them with hot reload.

For production, remove `WP_THEME_STARTER_VITE_DEV_SERVER` and run `pnpm build`. Vite compiles the assets into `assets/build/`, and WordPress loads the generated CSS and JavaScript through the Vite manifest. The ready-to-use theme is placed in `release/wp-theme-starter/`.

For ACF Flexible Content, the layout name must match its partial filename:

```text
media_split → template-parts/flexible/media_split.php
```
