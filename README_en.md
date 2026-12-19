# Twenty Twenty-Five for Typecho

A faithful Typecho 1.2+ port of WordPress default theme **Twenty Twenty-Five**.

[简体中文](./README.md) | **English**

> [!NOTE]
> Generated with AI assistance (Antigravity). Please test in a staging environment before deploying to production.

![Typecho](https://img.shields.io/badge/Typecho-1.2%2B-333333?style=flat-square)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=flat-square)
![Version](https://img.shields.io/badge/Version-1.0.2-111111?style=flat-square)
![License](https://img.shields.io/badge/License-GPL--2.0--or--later-blue?style=flat-square)

![Preview](./screenshot.png)

## Features

- **Authentic Design System**: Replicates the `645px` reading width, `1340px` wide container, fluid typography, and all 9 official style variations (with optional auto dark mode).
- **Bundled Assets**: Ships locally with `Manrope` and `Fira Code` WOFF2 fonts and the CC0 404 illustration — no external CDN required.
- **Flexible Layouts**: 3 blog layouts (`list`, `text`, `photo`) and 2 header styles (`default`, `large`).
- **Built-in Essentials**: Smart `cover` image extraction (safe on protected posts), auto-generated `1200×630` OG share images for coverless posts (`?tt5_og=`, PNG via GD + CJK font or SVG fallback), native zero-dependency image Lightbox, Gravatar mirror presets, Open Graph / JSON-LD metadata, and native `@view-transition` + prefetch seamless navigation.
- **Post Formats**: Supports `postFormat` (`standard`, `link`, `quote`, `aside`) cards on the blog feed without needing full-length posts.
- **Enhanced Comments**: Nested `@username` reply indicators, double-submit protection, and optional zero-reload AJAX submission.
- **Custom Page Templates**: Includes `page-no-title.php`, `page-archives.php`, and `page-links.php`.

## Installation

Requirements: Typecho 1.2+, PHP 7.4+.

1. Download the archive from [Releases](https://github.com/Yunyue-769/typecho-theme-twentytwentyfive/releases) and extract it to `usr/themes/twentytwentyfive/`, or clone:
   ```bash
   cd /path/to/typecho/usr/themes
   git clone https://github.com/Yunyue-769/typecho-theme-twentytwentyfive.git twentytwentyfive
   ```
2. Activate **Twenty Twenty-Five** in **Console → Appearance**.

## Usage

- **Settings**: Configure style variation, layout, header style, Gravatar mirror, and SEO under **Appearance → Settings**.
- **Custom Fields**:
  - `postFormat` / `linkUrl`: Choose post format (`standard` / `link` / `quote` / `aside`) and optional target URL for link posts.
  - `cover`: Image URL for featured image, or `none` to hide it.
  - `links`: For `page-links.php`, one entry per line: `Name|URL|Description|AvatarURL` (falls back to `Links_Plugin` when empty).
- **Page Templates**: Select `无标题页面`, `归档页面`, or `友情链接` in the page editor sidebar.

## License

Code is licensed under [GPL-2.0-or-later](./LICENSE); bundled fonts under SIL OFL 1.1; 404 image is CC0 Public Domain.
