# Twenty Twenty-Five for Typecho

在 Typecho 1.2+ 上复刻 WordPress 默认主题 **Twenty Twenty-Five**。

**简体中文** | [English](./README_en.md)

> [!NOTE]
> 本主题及文档由 AI（Antigravity）辅助生成，启用前建议在测试环境核验。

![Typecho](https://img.shields.io/badge/Typecho-1.2%2B-333333?style=flat-square)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=flat-square)
![Version](https://img.shields.io/badge/Version-1.0.2-111111?style=flat-square)
![License](https://img.shields.io/badge/License-GPL--2.0--or--later-blue?style=flat-square)

![Preview](./screenshot.png)

## 特性

- **原版设计系统**：复刻 `645px` 正文栏宽、`1340px` 宽幅容器、流式字号与 9 套官方配色变体（支持跟随系统深色模式）。
- **本地可变字体**：内置 `Manrope` 与 `Fira Code` WOFF2 字体及 CC0 404 配图，无需外部 CDN。
- **多种布局**：支持标准单栏、极简文字、三栏摄影画廊 3 种列表样式，以及标准/大标题 2 种页眉。
- **实用功能**：支持 `cover` 特色图片（自动提取首图，加密文章自动屏蔽）、无封面自动生成 `1200×630` 分享图（`?tt5_og=`，有 GD + 中文字体输出 PNG，否则输出 SVG）、原生图片灯箱（Lightbox）、Gravatar 国内镜像、Open Graph / JSON-LD，以及 `@view-transition` + 悬停预加载无缝切页。
- **文章形式支持**：通过 `postFormat` 字段在首页呈现标准文章、收藏链接（`link`）、短句摘录（`quote`）与随手记（`aside`）卡片样式。
- **评论增强**：支持 `@被回复者` 提示、防连点与可选 AJAX 无刷新提交。
- **独立页面模板**：内置无标题页面（`page-no-title.php`）、归档页（`page-archives.php`）与友情链接（`page-links.php`）。

## 安装

环境要求：Typecho 1.2+、PHP 7.4+。

1. 从 [Releases](https://github.com/Yunyue-769/typecho-theme-twentytwentyfive/releases) 下载压缩包解压至 `usr/themes/twentytwentyfive/`，或执行：
   ```bash
   cd /path/to/typecho/usr/themes
   git clone https://github.com/Yunyue-769/typecho-theme-twentytwentyfive.git twentytwentyfive
   ```
2. 在 Typecho 后台 **控制台 → 外观** 启用主题。

## 使用说明

- **主题设置**：在 **外观 → 设置外观** 中调整配色风格、列表布局、页眉样式、Gravatar 镜像与 SEO 等选项。
- **自定义字段**：
  - `postFormat` / `linkUrl`：设置文章形式（`standard` / `link` / `quote` / `aside`）及收藏链接地址。
  - `cover`：填入图片 URL 设置封面，填 `none` 隐藏。
  - `links`：用于友链模板，每行一条 `名称|链接|简介|头像URL`（后两项可省，留空且安装 Links 插件时自动读取插件数据）。
- **页面模板**：新建独立页面时可在右侧选择「无标题页面」「归档页面」或「友情链接」。

## 许可

代码遵循 [GPL-2.0-or-later](./LICENSE)；内置字体遵循 SIL OFL 1.1；404 配图来自 CC0 公有领域。
