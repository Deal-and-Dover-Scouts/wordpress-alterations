# wordpress-alterations

Customisations for the Deal & Dover Scouts website (https://dealdoverscouts.org.uk).

## Contents

```
skillsforlife-child/
├── functions.php
├── style.css
└── img/logo-explorers.svg
```

`skillsforlife-child` is a WordPress child theme of **Skills for Life**
(parent folder `skillsforlife`). The folder name must stay
`skillsforlife-child` to match the live theme.

Keeping our changes in a child theme means the parent can be updated
without losing them.

## What the child theme does

### `functions.php`

1. **Loads the parent stylesheet.** The parent enqueues
   `get_stylesheet_uri()`, which in a child theme is the child's own
   `style.css`, so the parent's real CSS is loaded here.
2. **WP Store Locator marker paths.** Points the admin marker picker and
   the front-end marker images at the parent theme's `/wpsl-markers/`
   folder.
3. **Natural sort for Scout Group shortcodes.** Sorts group names as
   "1st, 2nd ... 10th, 11th", not alphabetically, across the SFL
   shortcodes (`group_list`, `sectionlist`, `groupsections`, etc.).
4. **`[scout_group_count]` shortcode.** Outputs the number of Scout
   Group entries, for use inside a sentence.

### `style.css` and `img/logo-explorers.svg`

Keeps the modern lowercase "explorers" logo, and its dark teal
(`#00425E`) badge colour, on the Scout Group lists. Skills for Life 7.0.32
bundles the Store Locator extension with an older uppercase logo on blue,
so this overrides it. The logo is a copy of the file from the old
standalone plugin, so nothing depends on that plugin being installed.
The overrides use `!important` because the theme's
`inc/wpsl/sfl_wpsl.css` loads after the child stylesheet.

## History: what was removed and why

The theme was updated from **7.0.15 to 7.0.32** in December 2026. This
made two pieces of earlier child theme code unnecessary:

- **Leaflet / OpenStreetMap map swap** (`js/wpsl-leaflet.js`,
  `css/wpsl-leaflet.css`, plus the hooks in `functions.php`). WP Store
  Locator 3 supports OpenStreetMap itself. WPSL → Settings → API → Map
  service is set to **OpenStreetMap (Leaflet)**.
- **Customizer fatal-error fix.** The parent registered some settings
  with `'sanitize_callback' => 'sanitize_text'`, which isn't a real
  function and caused a fatal error on PHP 8. This is fixed in 7.0.32.

Also at the same time, the standalone plugin **Skills for Life extensions
for Store Locator** (1.21) was deactivated, not deleted. Theme 7.0.32
bundles version 1.25 of the same features. An active standalone plugin
takes precedence over the bundled version, so it has to stay deactivated.

## Deploying

Deploy by hand:

1. Take a Backuply backup.
2. Zip the `skillsforlife-child` folder.
3. In wp-admin go to **Appearance → Themes → Add New → Upload Theme**,
   upload the zip and choose **Replace current with uploaded**.
4. Clear the SpeedyCache cache and hard-refresh `/groups/`.

## After updating the parent theme

Check these, because our code depends on the parent staying the same:

- **Explorers badge override.** It targets class names in the bundled
  extension (`.sfl_wpsl_has_explorers`, `.sfl_wpsl_logo`,
  `.sfl_wpsl_sections_list.logo`, `.sfl_wpsl_section_contentdivlogo`).
  Check `/groups/` still looks right.
- **Marker paths.** The parent must still ship a `/wpsl-markers/` folder.
- **Natural sort and `[scout_group_count]`.** These depend on the
  parent's Scout Group shortcodes and the `wpsl_stores` post type.
- **Parent stylesheet.** If a future parent enqueues its own `style.css`
  correctly for child themes, item 1 will load it twice. It's harmless,
  but can then be removed.
