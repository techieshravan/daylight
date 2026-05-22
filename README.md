# Daylight WordPress Theme

A WordPress theme for [shravan.dev](https://shravan.dev). Frontend assets are built with [Vite](https://vitejs.dev/) via [`@kucrut/vite-for-wp`](https://github.com/kucrut/vite-for-wp), and the local WordPress environment is provided by [`@wordpress/env`](https://developer.wordpress.org/block-editor/reference-guides/packages/packages-env/) (Docker).

## Prerequisites

You only need these installed once on the machine:

- **Node.js** ≥ 18 and **npm** (for Vite + `@wordpress/env`)
- **Docker Desktop** — must be **running** before you start `wp-env`. `@wordpress/env` spins up WordPress + MySQL in containers.
- **Git**

## First-time setup

```bash
git clone https://github.com/techieshravan/daylight.git
cd daylight
npm install
```

## Running locally

You need two things running in parallel: the WordPress container and the Vite dev server.

**Terminal 1 — start WordPress** (make sure Docker Desktop is running first):

```bash
npm run wp:start
```

This boots WordPress 6.5 with the `daylight` theme mounted from this repo. It will be available at:

- Site: <http://localhost:8888>
- Admin: <http://localhost:8888/wp-admin> (default user `admin`, password `password`)

First run takes a few minutes while Docker pulls images.

**Terminal 2 — start Vite** (serves JS/CSS with HMR):

```bash
npm run dev
```

Vite writes a dev manifest into [wp-content/themes/daylight/build/](wp-content/themes/daylight/build/) and [inc/vite.php](wp-content/themes/daylight/inc/vite.php) (loaded from [functions.php](wp-content/themes/daylight/functions.php)) tells WordPress to enqueue the dev server during development and the built files in production.

Open <http://localhost:8888> — edits in [src/](src/) hot-reload.

## Building for production

```bash
npm run build
```

Outputs to [wp-content/themes/daylight/build/](wp-content/themes/daylight/build/). Commit the built assets if your deploy target serves the theme directly from the repo; otherwise, run the build as part of your deploy pipeline.

## Stopping / resetting

```bash
npm run wp:stop          # stop the containers (keeps data)
npx wp-env destroy       # nuke containers + DB (start fresh next time)
npx wp-env clean         # reset just the WordPress install
```

## Project structure

```
.
├── .wp-env.json                       # wp-env config (WP version + theme path)
├── vite.config.mjs                    # Vite entry: src/main.js -> theme/build/
├── package.json                       # scripts: dev, build, wp:start, wp:stop
├── src/
│   ├── main.js                        # Vite entry — imports CSS + JS
│   ├── js/script.js                   # theme JS (theme toggle, etc.)
│   └── styles/
│       ├── main.css                   # imports reset/tokens/base/layout/components
│       ├── reset.css
│       ├── tokens.css                 # CSS custom properties (colors, spacing)
│       ├── base.css
│       ├── layout.css
│       ├── utilities.css
│       └── components/                # buttons, code, forms, navigation, tables
└── wp-content/themes/daylight/
    ├── functions.php                  # theme setup + Vite enqueue
    ├── header.php / footer.php
    ├── front-page.php / index.php / single.php / page-*.php
    ├── inc/vite.php                   # @kucrut/vite-for-wp loader helper
    ├── images/
    └── build/                         # Vite output (do not edit by hand)
```

## Continuing work later

When you come back to this project:

1. **Start Docker Desktop.**
2. From the repo root:
   ```bash
   npm run wp:start    # boot WordPress
   npm run dev         # start Vite dev server (separate terminal)
   ```
3. Check the current branch — the redesign is on `redesign`:
   ```bash
   git status
   git checkout redesign
   ```
4. If `npm install` hasn't been run on this machine, or `package.json` changed since the last pull, run `npm install` first.

### Where things live (for the redesign in progress)

- **Styles** — the SCSS pipeline was removed; styling now lives in plain CSS under [src/styles/](src/styles/). Design tokens (colors, type scale, spacing) are CSS variables in [src/styles/tokens.css](src/styles/tokens.css), with a `[data-theme="dark"]` block for dark mode.
- **Dark mode toggle** — initial theme is set inline at the top of [header.php](wp-content/themes/daylight/header.php) (reads `localStorage.theme`), and the toggle button is wired up in [src/js/script.js](src/js/script.js).
- **Homepage layout** — [front-page.php](wp-content/themes/daylight/front-page.php).
- **Asset enqueue** — `daylight_enqueue_vite()` in [functions.php](wp-content/themes/daylight/functions.php) hands off to [inc/vite.php](wp-content/themes/daylight/inc/vite.php), which switches between Vite dev server and built assets automatically.

### Common gotchas

- **Port 8888 already in use** — stop other local web servers, or set `WP_ENV_PORT` (see `wp-env` docs).
- **Docker not running** — `wp:start` fails with a daemon error; start Docker Desktop and retry.
- **Styles look unstyled** — check that `npm run dev` is running, or that `npm run build` has been run (so `build/manifest.json` exists).
- **Changes to `functions.php` not showing** — WordPress doesn't cache PHP, but your browser might cache assets; hard-reload.
