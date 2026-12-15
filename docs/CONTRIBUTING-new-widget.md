# Adding or changing a DDL widget

This is the checklist for building a new widget, or changing one, so it comes out on brand the first time. The live site is the source of truth: run the manifest and the checks before you start.

## Before you start

1. Check the live roster: Elementor, `elementor-get-schema action=list category=ddl`. Do not hardcode a widget count anywhere.
2. Read the latest `widgets-manifest.json` attached to the newest GitHub release. It lists every widget, control, type and default.
3. Copy `docs/new-widget-template.php.txt` to `ddl-elementor-widgets/widgets/ddl-<name>.php` and rename the class.
4. Register it in the `$map` in `ddl-elementor-widgets.php`.

## Rules every widget follows

| Rule | How |
|---|---|
| No placeholder copy | Every text and textarea control defaults to empty. Use `ddl_text_control()` so the example shows as a grey hint only. |
| No placeholder items | Every repeater has `'default' => []`. |
| No statistics, ratings or "satisfaction" text | `ddl_badge_controls()` is off and empty by default. A statistic must be true and evidenced (Australian Consumer Law and ACNC governance standards). DDL is a new charity with proposed programs: never imply results that have not happened. |
| Brand colours only | Use `ddl_colour_control( $id, $label, $role )` with a role from `DDL_Tokens::COLOUR`. Never a typed hex. |
| Pastel backgrounds | Section backgrounds default to warm cream, soft white or sky mist. Only one solid dark block per page (`ddl-cta-dark` or `ddl-dark-cards`). |
| Headings | New widgets use `ddl_heading_style()`: 1.8rem (28.8px, the kit's global Headings size), weight 700, 'Poppins'. One heading colour per background, no rotation: `DDL_Tokens::HEADING_ON_LIGHT` (navy `#042F46`) on white, cream, sky mist and pale sky, `DDL_Tokens::HEADING_ON_DARK` (white) on navy, deep teal and other dark backgrounds. Never black, teal, sunshine or orange. |
| Body font | Open Sans, set in the Elementor kit. Do not set a font family in a widget. Poppins (headings) ships with the plugin. |
| Columns | `ddl_columns_controls()` gives desktop, tablet and mobile with the usual ids. |
| Buttons | Standard pair: "Find Support" (`DDL_Tokens::SUPPORT_URL`) and "Get Involved" (`DDL_Tokens::INVOLVED_URL`); "Donate" (`DDL_Tokens::DONATE_URL`) uses the sunshine button with navy text. Button text defaults empty; no `#` links. |
| Constants | Organisation name, ABN, the standard links, and phone and email (blank until confirmed) come from `DDL_Tokens`. |
| Guard empty output | Wrap every heading, paragraph, badge and button in an `if` so empty fields print nothing. |
| Mobile | Every grid has tablet and mobile columns; padding has mobile values. |

## Changing an existing widget's defaults

Elementor does not save a value that equals the default. A live page that never touched a field is relying on its default, so changing the default changes that page.

1. Record the change (see `tools/default-changes.json` for the format).
2. Before releasing, pin every live instance: save the old default into each instance that relies on it.
3. Check the affected pages look identical, then release.

## A worked example

`ddl-faq` (widget `widgets/ddl-faq.php`, markup and CSS in `includes/class-ddl-faq-renderer.php`) shows the pattern: a thin widget class that collects settings, and a renderer class that prints the markup and prints its CSS once per page with brand tokens, so the widget and anything else that needs the same look share one source. Use it as the model for new components.

## Checks

* `python3 tools/check_widgets.py` runs on every pull request and every release. It fails on new off brand colour defaults, placeholder text, placeholder items, `#` links and banned statistics. Existing exceptions are in `tools/check-allowlist.txt`; remove lines as widgets are cleaned up.
* After releasing: Elementor, Tools, Regenerate CSS; purge any page cache or CDN the site uses.

## Things that are deliberately not widget code

Site chrome (header, footer, mega menus, mobile header) needs explicit approval before any change. The `ddp-*` component CSS ships with the plugin in `assets/ddl-widgets.css`, so it works on any theme.
