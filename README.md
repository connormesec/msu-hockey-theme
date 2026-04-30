# Club Hockey — Divi Child Theme

A dark-themed WordPress Divi child theme built for collegiate club hockey teams. Designed to work with [Puck Press](https://puckpress.com) for roster, schedule, stats, scores, and news automation.

## Requirements

- **WordPress** 6.0+
- **Divi Theme** (parent) v5.x by Elegant Themes
- **Puck Press** plugin — provides roster data, game schedules, stats, Instagram posts, and game recaps
- **Yoast SEO** (recommended) — Puck Press integrates player pages into the Yoast sitemap

## Quick Start

1. Install and activate the Divi parent theme
2. Install and activate the Puck Press plugin, configure your team
3. Upload this child theme and activate it
4. Edit `config.php` with your team's name, logo, colors, and social links
5. Set your brand colors in `style.css` (the `:root` CSS variables)
6. Create a WordPress menu named **"Main Nav"** and assign your pages
7. Flush permalinks: **Settings → Permalinks → Save**

## Configuration

All team-specific values live in `config.php`. No need to edit PHP templates directly.

```php
return array(
    'team_name'       => 'Club Hockey',
    'org_name'        => 'University',
    'mascot'          => 'Bears',
    'league'          => 'ACHA',
    'division'        => 'Division II',
    'conference'      => 'Midwest Conference',
    'logo_url'        => 'https://example.com/logo.png',
    'instagram_url'   => 'https://instagram.com/yourteam/',
    // ... see config.php for all options
);
```

## Brand Colors

Edit the CSS custom properties in `style.css` to match your team:

```css
:root {
    --primary:      #2a2d32;   /* Your primary team color */
    --primary-dark: #1a1c20;   /* Darker shade for hover states */
    --secondary:    #ffffff;   /* Your accent/secondary color */
    --on-primary:   #ffffff;   /* Text color on primary backgrounds */
    --on-secondary: #111214;   /* Text color on secondary backgrounds */
}
```

The dark theme surfaces (--bg, --surface, --text, etc.) generally don't need changing.

## Architecture

### PHP (`functions.php` → `inc/`)

`functions.php` loads the config and all feature modules from `inc/`:

| File | Purpose |
|------|---------|
| `config.php` | All team-specific settings (name, logo, URLs, slugs) |
| `inc/enqueue.php` | Enqueues Google Fonts, CSS files, and JS |
| `inc/header.php` | Custom dark header with top bar, sticky nav, ink underline, dropdowns |
| `inc/footer.php` | Custom footer with CTA band, brand block, nav columns |
| `inc/hero.php` | Custom post type `ch_hero` with scheduling and `[ch_hero]` shortcode |
| `inc/page-hero.php` | `[ch_page_hero]` shortcode — maroon striped banner with breadcrumbs |
| `inc/roster.php` | `[ch_roster]` shortcode — dynamic roster from Puck Press data |
| `inc/scores-strip.php` | `[ch_scores]` shortcode — live scores ticker |
| `inc/quick-links.php` | `[ch_quick_links]` shortcode — icon grid links |
| `inc/latest-news.php` | `[ch_latest_news]` shortcode — recent posts from Puck Press CPTs |
| `inc/breadcrumbs.php` | `[ch_breadcrumbs]` shortcode |
| `inc/loader.php` | Full-page loading screen with team logo |
| `inc/blog-post-types.php` | Includes Puck Press CPTs in Divi Blog module queries |

### CSS (`style.css` + `css/`)

`style.css` contains only the theme header and CSS custom properties. All styles live in `css/` and are enqueued via `inc/enqueue.php`:

| File | Purpose |
|------|---------|
| `css/reset.css` | Divi overrides, Blog module dark theme |
| `css/typography.css` | Fonts & headings (Barlow Condensed + Barlow) |
| `css/header.css` | Header, nav, hamburger, dropdowns |
| `css/hero.css` | Hero banner & buttons |
| `css/page-hero.css` | Page hero with breadcrumbs |
| `css/quick-links.css` | Quick links grid |
| `css/cards.css` | Shared card component |
| `css/scores-strip.css` | Scores ticker |
| `css/roster.css` | Roster table/grid |
| `css/footer.css` | Footer CTA & main footer |
| `css/responsive.css` | All media queries (980px tablet, 480px phone) |

### JavaScript

| File | Purpose |
|------|---------|
| `js/mobile-nav.js` | Hamburger menu toggle + ink underline |
| `js/roster-filter.js` | Roster position filter tabs |

### CSS Class Prefix

All custom classes use the `ch-` prefix (e.g., `ch-header`, `ch-roster-row`, `ch-ft-cta`).

## Shortcodes

| Shortcode | Description |
|-----------|-------------|
| `[ch_hero]` | Displays the active hero banner (managed via WP admin) |
| `[ch_page_hero]` | Page title banner with breadcrumbs. Accepts `title` and `bg` attributes |
| `[ch_roster]` | Full roster with stats, position filters, and player links |
| `[ch_scores]` | Horizontal scores ticker from Puck Press game data |
| `[ch_quick_links]` | Configurable grid of icon links |
| `[ch_latest_news]` | Recent Instagram posts and game recaps |
| `[ch_breadcrumbs]` | Breadcrumb trail |

## Puck Press Integration

The theme requires Puck Press for dynamic data. Puck Press handles:
- **Roster** — player data stored in custom DB tables, rendered by `[ch_roster]`
- **Player pages** — individual player URLs at `/player/{slug}/`, Yoast sitemap integration via `Puck_Press_Yoast_Sitemap`
- **Scores** — game data rendered by `[ch_scores]`
- **Instagram posts** (`pp_insta_post` CPT) — auto-imported from team Instagram
- **Game recaps** (`pp_game_summary` CPT) — auto-generated post-game summaries
- **Stats** — player statistics rendered by dedicated Puck Press shortcodes

The theme's `inc/blog-post-types.php` automatically includes Puck Press CPTs in all Divi Blog module queries.

## Adding Pages in Divi

Build pages using Divi Builder. For each section:
1. Add a Divi **Section** → **Row** → **Code Module**
2. Paste your HTML content into the Code Module
3. Set section background colors in Divi (use the CSS variable hex values from `style.css`)
4. The theme's CSS handles all typography and component styling

## Credits

Created by Connor Mesec.
