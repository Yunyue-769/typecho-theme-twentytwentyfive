# Twenty Twenty-Five for Typecho

A faithful port of the WordPress 6.7 default theme **Twenty Twenty-Five** for **Typecho 1.2+**, bringing its minimalist editorial design system, fluid typography, spacing rhythm, 9 official style variations, and multi-layout blog templates to Typecho.

[简体中文](./README.md) | **English**

> [!NOTE]
> **AI-Generated Notice**: This theme's PHP templates, stylesheets, interactive scripts, and documentation were generated with AI assistance (Antigravity) and verified via static syntax auditing and browser preview inspection. Please test it in your own Typecho 1.2+ environment before deploying to a production site.

![Typecho](https://img.shields.io/badge/Typecho-1.2%2B-333333?style=flat-square)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=flat-square)
![Version](https://img.shields.io/badge/Version-1.0.1-111111?style=flat-square)
![License](https://img.shields.io/badge/License-GPL--2.0--or--later-blue?style=flat-square)

![Twenty Twenty-Five for Typecho Preview](./screenshot.png)

## Key Features

- **Faithful `theme.json` Design System**: Replicates the `645px` constrained reading column, `1340px` wide container, `clamp()` fluid typography scale, and responsive spacing presets (`20`–`80`) from WordPress Twenty Twenty-Five.
- **Bundled Variable Fonts (No External CDN)**: Ships locally with `Manrope` (`200–800`) and `Fira Code` (`300–700`) in WOFF2 format, paired with crisp CJK fallback stacks.
- **9 Official Style Variations**: One-click switching across `Default`, `Evening`, `Noon`, `Dusk`, `Afternoon`, `Twilight`, `Morning`, `Sunrise`, and `Midnight`, plus optional auto dark mode (`Default` → `Evening` via `prefers-color-scheme: dark`).
- **3 Official Blog Layouts**:
  - **List (`list`)**: Classic single-column editorial feed with `3:2` featured images, titles, excerpts/read-more, and muted dates.
  - **Text-only (`text`)**: Ultra-clean hairline rows pairing post titles and dates across the wide container.
  - **Photo Blog (`photo`)**: Responsive 3-column (`1:1`) square gallery grid with an editorial typographic fallback card when a post has no cover image.
- **2 Header Styles & Lightweight Interactions**: Switch between the standard single-row header and the bordered **Large Title** header (`header-large-title`), complete with an accessible fullscreen mobile navigation drawer, collapsible pill search bar, and auto-wrapped scrollable article tables.
- **Smart Featured Image Resolution**: Reads the per-post/page `cover` custom field (or `none` to hide), optionally auto-extracts the first content image or image attachment, and suppresses cover leakage on password-protected posts.
- **Gravatar Mirror Support**: Built-in `Cravatar`, `WeAvatar`, `Geekzu`, `Loli`, and custom Gravatar prefix options for fast, reliable avatar loading.
- **SEO & Social Cards**: Automatically outputs Open Graph (`og:title`, `og:description`, `og:image`, etc.), Twitter Card, `canonical`, and JSON-LD (`BlogPosting` / `WebSite`) structured data.
- **Enhanced Comment UX**: Nested `@username` reply badges, active reply indicator pill, double-submit protection, and optional zero-reload AJAX comment submission.
- **Complete Typecho Template Coverage**: Includes index, single post (with `written-by` meta, pill-shaped tags, previous/next navigation, threaded comments, and "More posts"), pages, archives/search, the iconic 2-column 404 page, and 3 custom page templates (`page-no-title.php`, `page-archives.php`, and `page-links.php`).
- **Automated Releases**: Includes `.github/workflows/release.yml` to package a clean theme `.zip` and publish GitHub Releases automatically on `v*` tags.

## Style Variations

All 9 presets match the official Twenty Twenty-Five color palettes and typographic pairings:

| Slug | Name | Base (`bg`) | Contrast (`fg`) | Visual & Typography Character |
| :--- | :--- | :--- | :--- | :--- |
| `default` | **Default** | `#FFFFFF` | `#111111` | Crisp white canvas, Manrope body & headings |
| `evening` | **Evening** | `#1B1B1B` | `#F0F0F0` | Deep charcoal dark mode with soft `#CBCBCB` body text |
| `noon` | **Noon** | `#F8F7F5` | `#191919` | Warm ivory paper with serif reading body & Manrope headings |
| `dusk` | **Dusk** | `#E2E2E2` | `#3B3B3B` | Cool light gray with `Fira Code` body & serif headings |
| `afternoon` | **Afternoon** | `#DAE7BD` | `#516028` | Sage green editorial palette with serif headings |
| `twilight` | **Twilight** | `#131313` | `#FFFFFF` | High-contrast pure dark mode with serif headings |
| `morning` | **Morning** | `#DFDCD7` | `#191919` | Warm stone academic tone with serif headings |
| `sunrise` | **Sunrise** | `#330616` | `#FFFFFF` | Deep burgundy editorial look with `#DB9AB1` muted accents & serif prose |
| `midnight` | **Midnight** | `#4433A6` | `#79F3B1` | Deep violet canvas, neon mint text, `#372696` code blocks & square buttons |

## Requirements

- **Typecho**: `1.2` or higher
- **PHP**: `7.4` or higher (compatible with PHP `8.x`)

## Installation

### Method 1: Download & Upload
1. Download or clone this repository and ensure the theme folder is named `twentytwentyfive`.
2. Upload `twentytwentyfive/` to your Typecho installation's `usr/themes/` directory.
3. Log in to the Typecho Admin Dashboard, go to **Console → Appearance**, and activate **Twenty Twenty-Five**.

### Method 2: Git Clone
```bash
cd /path/to/typecho/usr/themes
git clone https://github.com/Yunyue-769/typecho-theme-twentytwentyfive.git twentytwentyfive
```

Then activate **Twenty Twenty-Five** in **Console → Appearance** and customize it under **Appearance → Settings**.

## Theme Settings (`Appearance → Settings`)

| Option Key | Type | Default | Description |
| :--- | :--- | :--- | :--- |
| `styleVariation` | Select | `default` | Choose from the 9 official color & typography style variations |
| `autoDarkMode` | Radio | `0` | Auto-switch `default` to `evening` when OS dark mode is active (`1` = on, `0` = off) |
| `blogLayout` | Radio | `list` | Index & archive post layout: `list`, `text`, or `photo` |
| `headerStyle` | Radio | `default` | Header layout: `default` (single-row) or `large` (Large Title with bottom border) |
| `blogHeading` | Text | `Blog` | Main `<h1>` heading above the homepage post loop (leave blank to hide) |
| `postDisplayMode` | Radio | `excerpt` | Standard `list` body mode: `excerpt` (~180 chars) or `more` (full / `<!--more-->` split) |
| `logoUrl` | Text | `""` | Optional site logo image URL (`http(s)://` or `/`-prefixed path) |
| `showHeaderSearch` | Radio | `1` | Toggle the collapsible pill search button in the header (`1` = show, `0` = hide) |
| `autoExtractCover` | Radio | `1` | Auto-extract first post image or attachment when `cover` field is empty (`1` = on, `0` = off) |
| `footerNavLinks` | Textarea | `""` | Custom footer links (`Label\|URL`, one per line); auto-populates categories & RSS when empty |
| `icpCode` | Text | `""` | Optional ICP filing number or extra copyright text in the footer |
| `customCss` | Textarea | `""` | Custom CSS injected into `<head>` (without `<style>` tags) |
| `gravatarMirror` | Select | `default` | Comment avatar mirror (`default`, `cravatar`, `weavatar`, `geekzu`, `loli`, `custom`) |
| `gravatarCustomUrl` | Text | `""` | Custom Gravatar mirror prefix used when `gravatarMirror` is `custom` |
| `enableSeoMeta` | Radio | `1` | Output Open Graph, Twitter Card & JSON-LD metadata (`1` = on, `0` = off) |
| `defaultOgImage` | Text | `""` | Fallback `og:image` URL for homepage or posts without a cover image |
| `enableAjaxComments` | Radio | `1` | Enable zero-reload AJAX comment submission (`1` = on, `0` = off) |

## Custom Fields & Page Templates

### Per-Post / Per-Page Custom Field
- **`cover`**: Enter an image URL (`http://`, `https://`, or `/...`) to set a custom featured image. Leave blank to fall back to auto-extraction (if enabled), or enter `none` to explicitly hide the cover image on that entry.
- **`links`**: Used by the Friend Links template (`page-links.php`). One entry per line in `Name|URL|Description|AvatarURL` format (description and avatar URL are optional).

### Custom Page Templates
When creating or editing a standalone Page in Typecho, choose a template in the sidebar:
- **无标题页面 (`page-no-title.php`)**: Renders page content cleanly without the top `<h1>` title (mirrors WordPress `page-no-title`).
- **归档页面 (`page-archives.php`)**: Displays category chips, popular tag pills (up to 40), and all published posts grouped chronologically by year in hairline rows.
- **友情链接 (`page-links.php`)**: Renders minimalist friend link cards from the `links` custom field (or falls back to `Links_Plugin::output()` when installed and `links` is empty).

## Directory Structure

```text
twentytwentyfive/
├── .github/
│   └── workflows/
│       └── release.yml
├── assets/
│   ├── fonts/
│   │   ├── fira-code/
│   │   │   └── FiraCode-VariableFont_wght.woff2
│   │   └── manrope/
│   │       └── Manrope-VariableFont_wght.woff2
│   ├── images/
│   │   └── 404-image.webp
│   └── js/
│       └── main.js
├── components/
│   ├── more-posts.php
│   ├── post-loop.php
│   └── search-form.php
├── 404.php
├── archive.php
├── comments.php
├── footer.php
├── functions.php
├── header.php
├── index.php
├── LICENSE
├── page-archives.php
├── page-links.php
├── page-no-title.php
├── page.php
├── post.php
├── README.md
├── README_en.md
├── screenshot.png
└── style.css
```

## Credits & License

- **Theme Code**: Ported from [WordPress Twenty Twenty-Five](https://wordpress.org/themes/twentytwentyfive/) and licensed under the [GNU General Public License v2 or later](./LICENSE).
- **Fonts**:
  - **Manrope** — SIL Open Font License 1.1
  - **Fira Code** — SIL Open Font License 1.1
- **404 Illustration**: *Small totara tree on ridge above Long Point, Porirua Harbour* by Leslie Adkin — CC0 1.0 Public Domain.
