# DDL Elementor Widgets

Custom Elementor widget plugin for **Diversity Dreams Limited (DDL)**, a NSW registered charity (ABN 23 688 629 156), for the website at diversitydreams.org.au. 38 widgets in the **DDL Widgets** panel category; see `ddl-elementor-widgets/ddl-elementor-widgets.php` for the current version.

The plugin is a rebrand of the GHCA Elementor widgets (OzConnections/ghca-elementor-widgets): the same layouts, controls and behaviour, with DDL names (`ddl-*` widgets, `ddp-*` CSS classes), DDL colours and fonts, and DDL wording in the defaults. It is built to be edited through the Novamira connector the same way as the GHCA site, with the **DDL Website Builder** Claude plugin (in OzConnections/ghca-claude-plugins) holding the brand, SEO and content rules.

## Brand

Colours come from the master logo file (DD Logo, Adobe Illustrator, CMYK swatches). Full rules are in `ddl-elementor-widgets/includes/class-ddl-tokens.php`.

| Role | Hex | Use |
|---|---|---|
| Navy | `#042F46` | Headings on light backgrounds, dark buttons, the one dark block per page, hero gradient |
| Deep teal | `#1C768C` | Primary buttons, links, icons, badge text (passes WCAG AA on white and every pastel) |
| Brand teal | `#269EBB` | Icons, borders, decorative fills. Never white text on it (3.1:1) |
| Sunshine | `#FCB615` | Highlights on dark, Donate button with navy text (7.9:1) |
| Orange | `#F58520` | Star and small decorative accents only. Never text or text background |
| Sky | `#8DCBE8` | Decorative dots, tags on dark backgrounds |
| Warm cream | `#FFF8E8` | Section band |
| Soft white | `#F7FBFD` | Section band, cards |
| Sky mist | `#EAF6FB` | Section band, nav card strips |
| Pale sky | `#CFE8F5` | Badges, soft panels (navy text on it) |
| Pale sunshine | `#FEF1D2` | FAQ band only |
| Text | `#333333` | Body copy |

Headings use **Poppins** (the logo wordmark font), bundled with the plugin under the SIL Open Font License, so no visitor data goes to a font service. Body copy uses **Open Sans**, set in the Elementor kit.

Logos (colour and white, stacked and horizontal, with and without the "Empowering Communities" tagline) are in `ddl-elementor-widgets/assets/logos/`. The footer and mobile menu fall back to them when no logo is picked.

## Folder layout

| Folder in this repo | Where it lives on the server |
|---|---|
| `ddl-elementor-widgets/` | `wp-content/plugins/ddl-elementor-widgets/` |

Unlike the GHCA site, nothing needs copying by hand: the `ddp-*` design system CSS (`assets/ddl-widgets.css`), the Poppins font, the content sync helper and the editor colour preview all ship inside the plugin.

## Set up a new site

1. Install Elementor, then upload `ddl-elementor-widgets.zip` from the latest GitHub release (Plugins, Add New, Upload Plugin) and activate it.
2. Elementor, Site Settings, Global Colours: set Primary `#1C768C`, Secondary `#042F46`, Text `#333333`, Accent `#FCB615`, and add custom colours Warm cream `#FFF8E8`, Soft white `#F7FBFD`, Sky mist `#EAF6FB`, Pale sky `#CFE8F5`, Pale sunshine `#FEF1D2`, Brand teal `#269EBB`.
3. Global Fonts: Primary and Secondary headings Poppins 700; Text Open Sans 400.
4. If the theme has a transparent header that overlaps the first section, add `define( 'DDL_HEADER_OFFSET', 130 );` (the header height in px) to `wp-config.php`.
5. Tools, DDL icons, **Import DDL icons**: adds the 92 DDL brand icons to the media library (see Notes).
6. Connect the site to Novamira so Claude can build pages with the DDL Website Builder plugin.

## Notes

* **Widgets:** base class `ddl-elementor-widgets/widgets/class-ddl-widget-base.php`. It resolves Elementor global colours on the server.
* **Content sync:** `includes/class-ddl-content-sync.php` keeps post content in step when Elementor data is changed outside the editor (for example by the Novamira connector). Turn off with `define( 'DDL_CONTENT_SYNC', false );`.
* **Editor preview:** `includes/class-ddl-global-preview.php` refreshes DDL widgets live in the editor when a global colour is applied or removed.
* **Icons:** `assets/icons/` holds the 92 DDL brand icons (the GHCA icon set recoloured: navy `#042F46`, deep teal `#1C768C`, Sunshine `#FCB615`, warm cream `#FFF8E8`). `includes/class-ddl-icons.php` adds Tools, DDL icons, which copies them into the media library once, titled `DDL icon: <name>` with post meta `_ddl_icon`. Pick them in any widget icon with Upload SVG. Running it again adds new icons and refreshes changed files in place, without duplicates. The icons keep their own colours, so widget icon colour controls do not change them.
* **FAQ:** the DDL FAQ widget (`ddl-faq`) has five layouts. The GHCA "FAQ compat" layer, which restyled old GHCA theme accordions, was left out because the DDL site has no such pages.
* **Placeholders, not facts:** phone and email are blank in `DDL_Tokens` until DDL confirms a public contact channel. Widgets hide phone output while it is blank. Never put a made up number in.
* **Charity rules:** DDL is not DGR endorsed, so gifts are not tax deductible. `tools/check_widgets.py` fails on wording that says they are, on GHCA leftovers (NDIS Registered, the GHCA phone number) and on unverifiable statistics.
* The version must change on every release so browsers and caches pick up changes. After deploying, regenerate Elementor CSS (Elementor, Tools, Regenerate CSS) and purge any page cache or CDN.

## Updates from GitHub

The plugin updates itself from this private repo through the normal WordPress Plugins page (`includes/class-ddl-updater.php`; no third party libraries).

### One time setup per site

1. Create a GitHub fine grained token: resource owner OzConnections, only this repository, Contents read only.
2. Add it to that site's `wp-config.php`, above the "stop editing" line:
   `define( 'DDL_WIDGETS_GITHUB_TOKEN', 'github_pat_...' );`
3. If the repository lives somewhere other than `cornekips/ddl-elementor-widgets`, also add `define( 'DDL_WIDGETS_REPO', 'owner/repo' );`.

### Releasing a new version

GitHub, Actions, **Release plugin**, **Run workflow**. Leave the version box blank to add 1 to the last number, or type a version such as `1.1.0`. The workflow runs the Elementor smoke test, bumps both version numbers on `main`, checks PHP syntax and the brand rules, zips the plugin folder and publishes the release with `ddl-elementor-widgets.zip` and `widgets-manifest.json` attached.

Then, in WordPress, Plugins, click "Check for updates" under DDL Elementor Widgets, then "Update now", and regenerate Elementor CSS.

### Building or changing a widget

See `docs/CONTRIBUTING-new-widget.md`. Pull requests run `tools/check_widgets.py`, which fails on off brand colour defaults, placeholder text and items, `#` links, banned wording and fabricated statistics.

Forked from ghca-elementor-widgets 1.1.41 on 15 December 2026.
