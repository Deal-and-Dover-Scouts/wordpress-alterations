# AGENTS.md

Guidance for anyone (human or AI agent) working in this repo. Read
`README.md` first for what the code does and why.

## What this repo is

A single WordPress child theme, `skillsforlife-child/`, for the Deal &
Dover Scouts website. The parent theme is **Skills for Life**
(`skillsforlife`). The parent is not in this repo, and its code is not
ours to change. Put every customisation in the child theme.

## Ground rules

- **Never edit the parent theme.** It has its own updater and silently
  overwrites any change on the next update. Use hooks, filters and CSS
  overrides in the child theme instead.
- **Keep the folder name `skillsforlife-child`.** It must match the live
  theme slug and the `Template: skillsforlife` header in `style.css`.
- **Don't add credentials, API keys, application passwords, personal
  data or email addresses to this repo.** It is public. That includes
  commit messages, comments and the README.
- **Keep it small.** Only add code that isn't already covered by the
  parent theme, the Skills for Life Store Locator extension bundled in it,
  or WP Store Locator. Before adding anything, check the parent first. A
  fix may already be there. We removed two workarounds this way.
- **Match the existing style.** Comments explain *why* (the parent
  behaviour being worked around), not what the code does. Number new
  sections in `functions.php` and list them in its header comment.
- **GPL.** The theme (`skillsforlife-child/`) is GPL v2 or later, like the
  parent. See `skillsforlife-child/LICENSE`. The rest of the repo is MIT
  (see `LICENSE` at the root).

## Structure

```
skillsforlife-child/
├── LICENSE            GPL v2 (theme only)
├── functions.php      hooks, shortcodes, WPSL settings
├── style.css          theme header plus CSS overrides
└── img/               images referenced by style.css
```

Things that depend on the parent theme staying the same are listed in
the "After updating the parent theme" section of `README.md`. Check them
after every parent update.

## Gotchas

- **CSS specificity.** The parent's `inc/wpsl/sfl_wpsl.css` loads after
  the child's `style.css`, so overrides of those rules need `!important`.
- **Parent stylesheet.** The parent enqueues `get_stylesheet_uri()`,
  which in a child theme is the child's own `style.css`. Our `parent-style`
  enqueue in `functions.php` is what loads the parent's real CSS. Don't
  remove it unless you've checked the parent now does this itself.
- **Standalone SFL plugin.** The "Skills for Life extensions for Store
  Locator" plugin must stay *deactivated*. If it's active it takes
  precedence over the version bundled in the theme.
- **WP Store Locator map.** The map service is set to OpenStreetMap
  (Leaflet) in WPSL → Settings. No custom map code is needed or wanted.
- **Scout Group data isn't exposed over REST.** The `wpsl_stores` post
  type doesn't support custom fields, so its meta isn't visible in the
  WordPress REST API unless you expose it. Bulk edits need either a
  temporary `register_post_meta` block, or WPSL's paid import/export
  add-on. If you add a temporary block, remove it afterwards.

## Testing

There is no build step or test suite. Changes are checked on the live
site. After any change, check:

- `/groups/` (the locator map, markers and Explorers badges render).
- A single group page, for example `/groups/15th-dover-st-andrews/`.
- The Customizer opens without an error.
- A Scout Group edit screen in wp-admin (sections, meeting nights,
  necker, marker picker).

## Deploying

The WordPress REST API can't upload a theme zip, so deployment is manual:

1. Take a full Backuply backup (files and database).
2. Zip the `skillsforlife-child` folder, so the zip's top-level folder is
   `skillsforlife-child`.
3. In wp-admin go to **Appearance → Themes → Add New → Upload Theme**,
   upload it and choose **Replace current with uploaded**.
4. Clear the SpeedyCache cache and hard-refresh the pages above.

## Commits

- Short imperative subject line, with a body saying why if it isn't
  obvious.
- Don't add `Co-Authored-By` or tool attribution lines to commits.
- Don't rewrite published history unless something sensitive was pushed.
  If you do, force-push with `--force-with-lease`.
