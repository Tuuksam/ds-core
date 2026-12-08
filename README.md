# ds-core

WordPress plugin: layout, color and text system (CSS tokens + classes) for Elementor V4 sites.
Version 2026.12.29.

- **Install:** download `ds-core.zip` from the [latest release](../../releases/latest) and upload it in WordPress (Plugins > Add New > Upload).
- **Style:** one-click looks (Bold, Soft, Editorial, Compact) and single choices for buttons, spacing, width, text, shadows and motion, with a live preview.
- **Brand:** Settings > Design System (primary color, optional accent/dark color, fonts, corner sizes, custom CSS).
- **Updates:** WordPress shows "update available" when a newer release is published here. Turn off with `define( 'DS_CORE_DISABLE_UPDATES', true );` in `wp-config.php`.
- The plugin only outputs CSS and registers class names in the Elementor class picker. It does not change your content, and the site keeps working without it receiving updates.

## Settings (Settings > Design System)

- **Brand:** colors, fonts (pick any Google font from a list; the files are downloaded once to your own server, visitors never connect to Google), corner sizes, per-site custom CSS.
- **Advanced tokens:** override any token (spacing, font sizes, widths, radii, shadows, colors). Empty = default.
- **Source & export:** read all generated CSS, download it as one file (`design-system.css`) to run a site without the plugin.

See [CLASSES.md](CLASSES.md) for every class, grouped, with usage notes.

This repository contains only the built plugin. MIT licensed: use, modify and hand over freely.
