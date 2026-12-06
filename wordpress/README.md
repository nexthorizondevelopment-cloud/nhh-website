# NHH website code

The new Next Horizon Homes site is a WordPress block theme plus one site plugin.

| Folder | What it is |
|---|---|
| `themes/nhh-theme/` | The look: `theme.json` (colors, Inter, type scale, spacing), header and footer parts, page templates and the section patterns pages are built from. |
| `plugins/nhh-core/` | The content and behaviour: Projects, Home Plans (`/property/`) and ADU Plans (`/adu-pages/`), their fields (ACF Pro JSON in `acf-json/`), the project blocks (grid, filters, specs, gallery, video, inquiry form), the search-engine guard and structured data. |

Content types live in the plugin, so a future theme change never loses projects or plans.

## Requirements

- WordPress 6.6 or newer, PHP 8.1 or newer.
- Plugins: ACF Pro (editing project fields), Gravity Forms + Cloudflare Turnstile add-on (forms), Yoast SEO, Redirection, FluentSMTP, WP Rocket, UpdraftPlus.

## Installing on Rocket.net (temporary site)

1. Upload `themes/nhh-theme` to `wp-content/themes/` and `plugins/nhh-core` to `wp-content/plugins/` (SFTP or the deploy workflow once GitHub is set up).
2. Activate **NHH Core**, then **NHH Theme** (Appearance › Themes).
3. Settings › Permalinks: choose "Post name" and save.
4. Create a page "Home" from the pattern **NHH full pages › Home page**, and a page "Journal" with slug `blog`. In Settings › Reading set them as the home page and posts page.
5. The site sends `noindex` everywhere except a production copy on the real domain (see `plugins/nhh-core/includes/environment.php`).

## Adding a project

Projects › Add New: title, the story in the editor, featured image (the hero, at least 2880 px wide), then the Project details panel: summary, specs, gallery (drag to order; first photo shows full width), video, and the display switches. Tick Status, Type, Location and Style on the right.

## Project filters

`/projects/?status=completed&kind=renovation&area=mooresville` — Status, Type and Location filters are plain links and work without JavaScript. Filtered views are marked noindex; `/projects/` itself is indexed.

## Not built yet (Phase 4 continues)

- JobTread lead hand-off from Gravity Forms (needs the JobTread API key).
- Home Plans and ADU plan templates and their filters (`/custom-home-plans/`, `/accessory-dwelling-units/`).
- Service area, community, contact and ad landing page templates.
- Google Tag Manager, Bunny Stream library settings, deploy workflow.
