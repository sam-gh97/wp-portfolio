# Portfolio Theme

A custom classic WordPress theme for my portfolio, deployed as a static site (Simply Static to Cloudflare Pages).

## Tech stack

- **WordPress** classic theme, PHP with Composer PSR-4 autoloading (`Boilerplate\` namespace in `app/`)
- **Advanced Custom Fields Pro** with field groups versioned in `acf-json/`
- **Tailwind CSS 4** with the Typography plugin
- **Vite 7** for bundling, with a manifest and full page reload on PHP changes in dev
- **Lucide** icons

## Highlights

- **Structured theme code:** post types, taxonomies, models and services (menus, media, search, security, option pages) are separate classes under `app/`, rather than one large `functions.php`.
- **Custom post type and taxonomy:** a Project post type with a Skill taxonomy, plus an archive template and project card partial.
- **ACF blocks:** Project List, Text Section, registered through a `BlockRegistrar` service. Field groups are in `acf-json/`.
- **View transitions:** CSS `@view-transition` for smooth page-to-page navigation, with reduced-motion handling.
- **Speculation rules:** WordPress's speculation rules are set to eager prerendering for fast navigation.

## Local setup

Requirements: PHP, Composer, Node.js, and a local WordPress install.

```bash
composer install   # autoloader (the theme stops without it)
composer dump-autoload
npm install
npm run dev        # Vite dev server with HMR
npm run build      # production build to dist/
```

Activate the theme in WordPress. Run `npm run build` before deploying, because the theme reads asset paths from the Vite manifest in `dist/`, which isn't committed.
