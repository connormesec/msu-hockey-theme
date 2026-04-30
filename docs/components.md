# Theme Components Reference

Quick reference for all custom components in the Divi child theme.

---

## Hero Banner

**Type:** Shortcode
**Shortcode:** `[mn_hero]`
**Where to use:** Paste into a Divi **Code Module** on any page.
**Admin:** WP Admin > Hero Banners

### How it works
- Create banners under **Hero Banners** in the admin.
- Mark one as **Default Banner** — this shows when no scheduled banner is active.
- For time-limited banners (tryouts, camps), set **Start/End Dates**. The scheduled banner automatically takes over between those dates, then reverts to the default.

### Options (per banner)
| Field | Description |
|-------|-------------|
| Pre-Title | Small gold text above the title (e.g. "ACHA Division II") |
| Title Line 1 / Line 2 | Large white heading, each line on its own row |
| Accent Word | Displayed in gold below the title lines |
| Subtitle | Smaller text below the title |
| Button 1 & 2 | Text + URL for up to two CTA buttons |
| Background Image | Optional. If empty, shows maroon + diagonal stripe pattern. Images that don't fill the banner get an ambient blur behind them. |
| Red Overlay | Checkbox. Adds maroon striped overlay on top of the background image for better text contrast. |

### Scheduling rules
- Only one banner can be the default.
- If multiple scheduled banners overlap, the most recent start date wins.

---

## Page Hero

**Type:** Shortcode
**Shortcode:** `[mn_page_hero]`
**Where to use:** Paste into a Divi **Code Module** at the top of any page.

### How it works
- Renders a full-width maroon striped banner with breadcrumbs and a large page title.
- Breadcrumbs auto-build from the WordPress page hierarchy: `Home › Parent › Current Page`.
- For custom post types (`pp_game_summary`, `pp_insta_post`, etc.), breadcrumbs include the post type archive: `Home › Game Recaps › Post Title`.
- Current page name displays in gold; ancestor links are white.
- Ghost text (large faded title) appears in the top-right background.
- Optional background image sits behind the stripe overlay.

### Attributes
| Attribute | Default | Description |
|-----------|---------|-------------|
| `title` | auto (current page title) | Override the displayed title and last breadcrumb |
| `bg` | none | Background image URL — displayed underneath the stripe overlay |
| `home_label` | `Home` | Label for the first breadcrumb |
| `home_url` | `/` | URL for the home breadcrumb link |

### Examples
```
[mn_page_hero]
[mn_page_hero title="2025-26 Schedule"]
[mn_page_hero bg="https://your-site.com/wp-content/uploads/arena.jpg"]
[mn_page_hero bg="https://your-site.com/wp-content/uploads/arena.jpg" title="About Us"]
```

### Responsive behavior
- **Tablet (980px):** Ghost text hidden, title shrinks to 36px.
- **Phone (480px):** Title shrinks to 28px, tighter padding.

---

## Scores Strip

**Type:** Automatic (hook-based)
**Hook:** `et_before_main_content` at priority 2
**Where it appears:** Every page, directly below the header.
**Requires:** Puck Press plugin active with at least one schedule.

### How it works
- Auto-detects the main Puck Press schedule (`is_main = 1`), falls back to the first schedule.
- Shows **3 recent game results + next upcoming game**.
- If there is **no upcoming game**, shows **4 recent results** instead.
- If there are **no games at all**, displays "No games scheduled yet".
- If Puck Press is deactivated, the strip silently disappears.

### Changing the schedule ID
Add this to `functions.php` (below the require_once lines):
```php
add_filter( 'mn_scores_schedule_id', function() { return 2; } );
```

---

## Header

**Type:** Automatic (hook-based)
**Hook:** `et_before_main_content` at priority 1
**Where it appears:** Every page, at the top.

### Structure
- **Top bar** — team name + social links
- **Sticky nav** — logo, wp_nav_menu ("Main Nav"), sliding ink underline, Donate button
- **Hamburger** — mobile toggle (handled by `js/mobile-nav.js`)

### Changing nav items
Edit the **Main Nav** menu in WP Admin > Appearance > Menus.

---

## Footer

**Type:** Automatic (hook-based)
**Hook:** `et_after_main_content`
**Where it appears:** Every page, at the bottom.

---

## Quick Links

**Type:** Shortcode
**Shortcode:** `[mn_quick_links]` wrapper + `[mn_quick_link]` items
**Where to use:** Paste into a Divi **Code Module**.

### Usage
```
[mn_quick_links]
[mn_quick_link image="https://your-site.com/wp-content/uploads/photo.jpg" url="/roster/" subtitle="Explore" label="Team Roster"]
[mn_quick_link image="https://your-site.com/wp-content/uploads/photo.jpg" url="/schedule/" subtitle="View" label="Game Schedule"]
[mn_quick_link image="https://your-site.com/wp-content/uploads/photo.jpg" url="/prospects/" subtitle="Discover" label="Prospects"]
[mn_quick_link image="https://your-site.com/wp-content/uploads/photo.jpg" url="/recruitment/" subtitle="Join Us" label="Recruitment"]
[/mn_quick_links]
```

### Attributes (per item)
| Attribute | Description |
|-----------|-------------|
| `image` | Full URL to an image in the media library |
| `url` | Link destination |
| `label` | Large white text (e.g. "Team Roster") |
| `subtitle` | Small gold text above the label (e.g. "Explore") |

Use as many or as few items as needed — the grid auto-adjusts. Responsive: 4 columns → 2 on tablet → 1 on phone.

---

## Latest News

**Type:** Shortcode
**Shortcode:** `[mn_latest_news]`
**Where to use:** Paste into a Divi **Code Module**.
**Requires:** Puck Press plugin (uses `pp_insta_post` and `pp_game_summary` post types).

### How it works
- Queries the most recent published posts from Instagram and Game Recap post types, merged by date.
- Renders a card with maroon header, "Latest News" title, and "All News →" link to `/blog/`.
- Each item shows: date, type label (Instagram / Game Recap), title, 30-word excerpt, and "Read More →" link.
- If no posts exist, the card doesn't render.

### Attributes
| Attribute | Default | Description |
|-----------|---------|-------------|
| `count` | `3` | Number of posts to show |

### Example
```
[mn_latest_news]
[mn_latest_news count="5"]
```

### Card CSS classes (reusable)
The card shell uses shared `.mn-card` classes that can be reused by future sidebar components:
- `.mn-card` — outer container
- `.mn-card-header` — maroon header bar
- `.mn-card-header-title` — white title text
- `.mn-card-header-link` — gold link on the right
- `.mn-card-body` — content area

---

## Roster

**Type:** Shortcode
**Shortcode:** `[mn_roster]`
**Where to use:** Paste into a Divi **Code Module** on the roster page.
**Requires:** Puck Press plugin with at least one roster and player data.

### How it works
- Auto-detects the main Puck Press roster (`is_main = 1`), falls back to the first roster.
- Pulls all players from the roster's display table and merges stats from the skater/goalie stats tables (5 queries total, no N+1).
- Groups players by position: **Forwards** (C, LW, RW, F), **Defensemen** (D, LD, RD), **Goaltenders** (G), and a catch-all **Skaters** group for players with no recognized position.
- Skaters sorted by points DESC, goalies by games played DESC.
- HTML output is cached for 5 minutes. Roster ID is cached for 1 hour.
- Filter JS is only loaded on pages that use this shortcode.

### Attributes
| Attribute | Default | Description |
|-----------|---------|-------------|
| `id` | auto-detect | Roster ID override. If omitted, uses the main roster. |

### Example
```
[mn_roster]
[mn_roster id="2"]
```

### Position groups & stat columns
| Group | Positions included | Stat columns |
|-------|--------------------|--------------|
| Forwards | C, LW, RW, F | GP, G, A |
| Defensemen | D, LD, RD | GP, G, A |
| Goaltenders | G | GP, GAA, SV% |
| Skaters | empty/unknown pos | GP, G, A |

The "Skaters" group and its filter button only appear when there are players without a recognized position.

### Filter bar
JavaScript-powered position filter (no page reload). Buttons: All Players, Forwards, Defensemen, Goaltenders, and Skaters (if applicable). Shows/hides position groups on click.

### Player row details
Each row shows: jersey number, player name, detail line (`pos · height / weight · year`), hometown, and 3 stat columns. Players without stats show `--`.

### Responsive behavior
- **Tablet (980px):** Hometown and last stat column hidden. 4-column grid.
- **Phone (480px):** Only jersey number, name, and GP remain. 3-column grid.

---

## Breadcrumbs

**Type:** Shortcode
**Shortcode:** `[mn_breadcrumbs]`
**Where to use:** Paste into a Divi **Code Module**.

Builds a breadcrumb trail from the WordPress page hierarchy.

---

## Loading Screen

**Type:** Automatic (hook-based)
**Hook:** `wp_body_open`
**Where it appears:** Every page, as a full-page overlay on initial load.

---

## File Map

| File | Purpose |
|------|---------|
| `functions.php` | Entry point, loads all modules from `inc/` |
| `inc/enqueue.php` | Registers fonts, CSS, and JS |
| `inc/header.php` | Custom header |
| `inc/scores-strip.php` | Scores strip |
| `inc/page-hero.php` | `[mn_page_hero]` shortcode |
| `inc/hero.php` | Hero CPT + `[mn_hero]` shortcode |
| `inc/quick-links.php` | `[mn_quick_links]` + `[mn_quick_link]` shortcodes |
| `inc/latest-news.php` | `[mn_latest_news]` shortcode |
| `inc/roster.php` | `[mn_roster]` shortcode |
| `inc/footer.php` | Custom footer |
| `inc/breadcrumbs.php` | `[mn_breadcrumbs]` shortcode |
| `inc/loader.php` | Loading screen |
| `style.css` | CSS custom properties only |
| `css/reset.css` | Divi overrides |
| `css/typography.css` | Fonts & headings |
| `css/header.css` | Header & nav styles |
| `css/scores-strip.css` | Scores strip styles |
| `css/page-hero.css` | Page hero banner styles |
| `css/hero.css` | Hero banner styles |
| `css/quick-links.css` | Quick links grid styles |
| `css/cards.css` | Shared card + news item styles |
| `css/roster.css` | Roster page styles |
| `css/footer.css` | Footer styles |
| `css/responsive.css` | All media queries (loaded last) |
| `js/mobile-nav.js` | Mobile hamburger behavior |
| `js/roster-filter.js` | Roster position filter (loaded only on roster page) |
