# Twenty Twenty-Five for Typecho

在 **Typecho 1.2+** 上忠实复刻 WordPress 6.7 默认主题 **Twenty Twenty-Five（2025）**，完整保留原版极简主义出版级设计系统、流体排版、留白节奏、9 套官方配色变体与多种博客模板，并针对中文混排与 Typecho 原生特性深度适配。

**简体中文** | [English](./README_en.md)

> [!NOTE]
> **AI 辅助生成声明**：本主题的 PHP 模板、样式表、交互脚本及说明文档均由 AI（Antigravity）辅助生成并经过静态语法审计与浏览器预览验证。建议在正式站点启用前，先在你的 Typecho 1.2+ 测试环境中核验各项功能与显示效果。

![Typecho](https://img.shields.io/badge/Typecho-1.2%2B-333333?style=flat-square)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=flat-square)
![Version](https://img.shields.io/badge/Version-1.0.1-111111?style=flat-square)
![License](https://img.shields.io/badge/License-GPL--2.0--or--later-blue?style=flat-square)

![Twenty Twenty-Five for Typecho 主题预览](./screenshot.png)

## 主要特性

- **原汁原味的设计系统**：1:1 复刻 `theme.json`（v3）中的 `645px` 正文阅读栏宽、`1340px` 宽幅容器、`clamp()` 流式字号尺度与阶梯式响应式留白（`20`–`80`）。
- **内置原版可变字体（无需外部 CDN）**：主题本地随附 `Manrope`（`200–800`）与 `Fira Code`（`300–700`）WOFF2 字体，并搭配完善的中文无衬线/衬线字体回退栈。
- **9 套官方风格变体**：在后台一键切换 `Default`、`Evening`、`Noon`、`Dusk`、`Afternoon`、`Twilight`、`Morning`、`Sunrise`、`Midnight`，并支持在 `Default` 模式下自动跟随系统深色模式切换至 `Evening`。
- **3 种官方博客布局**：
  - **标准单栏博客 (`list`)**：经典单栏阅读流，展示 `3:2` 特色图片、文章标题、摘要/全文截断与淡雅发布日期。
  - **纯文字极简列表 (`text`)**：宽幅细线分隔列表，左标题右日期，专注高频阅读与目录浏览。
  - **三栏摄影画廊 (`photo`)**：自适应三栏 `1:1` 方形图文网格，无封面文章自动回退为极简排版卡片。
- **2 种页眉样式与轻量交互**：支持标准单行页眉与带底部细线的**大标题页眉**（`header-large-title`），内置无障碍移动端全屏导航抽屉、可折叠胶囊搜索栏以及正文宽表格自动横向滚动包裹。
- **智能特色图片解析**：优先读取文章/页面自定义字段 `cover`（填写 `none` 可禁用封面），可选自动提取正文首图或图片附件，并对加密文章自动屏蔽封面防止内容泄露。
- **Gravatar 头像镜像源**：内置 Cravatar、WeAvatar、极客族、Loli 镜像与自定义前缀选项，大幅改善国内访客评论头像加载速度。
- **SEO 与社交分享卡片**：自动输出 Open Graph（`og:title`、`og:description`、`og:image` 等）、Twitter Card、`canonical` 及 JSON-LD（`BlogPosting` / `WebSite`）结构化数据。
- **评论交互增强**：支持嵌套评论 `@用户名` 回复徽章、回复状态胶囊提示、防重复提交锁定以及可选 AJAX 无刷新提交评论。
- **完整 Typecho 模板覆盖**：涵盖首页、文章详情页（含作者/分类/时间信息栏、胶囊标签、上下篇导航、嵌套评论与“更多文章”区块）、独立页面、分类/标签/搜索归档页、经典双栏 404 页面，以及 `page-no-title.php`（无标题页面）、`page-archives.php`（全站归档页）与 `page-links.php`（友情链接页）三个自定义页面模板。
- **自动化打包发布**：仓库内置 GitHub Actions（`.github/workflows/release.yml`），推送 `v*` 标签即可自动构建纯净主题压缩包并发布 Release。

## 官方风格变体一览

9 套预设完整还原 WordPress Twenty Twenty-Five 的官方调色板与字体搭配：

| 标识 | 风格名称 | 背景色 (`base`) | 前景色 (`contrast`) | 视觉与排版风格 |
| :--- | :--- | :--- | :--- | :--- |
| `default` | **Default（默认白底）** | `#FFFFFF` | `#111111` | 纯净白底，Manrope 现代几何无衬线排版 |
| `evening` | **Evening（深炭黑底）** | `#1B1B1B` | `#F0F0F0` | 柔和暗夜模式，搭配 `#CBCBCB` 正文色降低视觉疲劳 |
| `noon` | **Noon（暖象牙白）** | `#F8F7F5` | `#191919` | 暖调纸感，衬线体正文搭配 Manrope 标题 |
| `dusk` | **Dusk（冷浅灰）** | `#E2E2E2` | `#3B3B3B` | 冷灰基调，`Fira Code` 等宽正文搭配衬线标题 |
| `afternoon` | **Afternoon（鼠尾草绿）** | `#DAE7BD` | `#516028` | 复古自然报刊感，橄榄绿配色搭配衬线标题 |
| `twilight` | **Twilight（纯黑高对比）** | `#131313` | `#FFFFFF` | 高对比纯黑夜幕配色搭配衬线标题 |
| `morning` | **Morning（暖石灰）** | `#DFDCD7` | `#191919` | 沉稳学院石灰色调搭配衬线标题 |
| `sunrise` | **Sunrise（勃艮第酒红）** | `#330616` | `#FFFFFF` | 典雅深酒红编辑部风格，搭配 `#DB9AB1` 柔粉点缀与衬线排版 |
| `midnight` | **Midnight（深紫罗兰）** | `#4433A6` | `#79F3B1` | 深紫背景、霓虹薄荷绿前景、`#372696` 代码块与方正直角按钮 |

## 环境要求

- **Typecho**：`1.2` 及以上版本
- **PHP**：`7.4` 及以上版本（兼容 PHP `8.x`）

## 安装方法

### 方式一：下载后上传
1. 下载或克隆本仓库，确保主题文件夹名称为 `twentytwentyfive`。
2. 将 `twentytwentyfive/` 文件夹上传至 Typecho 站点的 `usr/themes/` 目录。
3. 登录 Typecho 后台，进入 **控制台 → 外观**，启用 **Twenty Twenty-Five** 主题。

### 方式二：Git 克隆安装
```bash
cd /path/to/typecho/usr/themes
git clone https://github.com/Yunyue-769/typecho-theme-twentytwentyfive.git twentytwentyfive
```

启用主题后，前往 **外观 → 设置外观** 即可按需调整各项配置。

## 主题设置说明（外观 → 设置外观）

| 设置键名 | 控件类型 | 默认值 | 说明 |
| :--- | :--- | :--- | :--- |
| `styleVariation` | 下拉选择 | `default` | 切换 9 套官方配色与字体风格变体 |
| `autoDarkMode` | 单选 | `0` | 仅在 `default` 风格下跟随系统深色模式自动切换为 `evening`（`1` 开启，`0` 关闭） |
| `blogLayout` | 单选 | `list` | 首页与归档页列表布局：`list`（单栏）、`text`（纯文字列表）、`photo`（三栏画廊） |
| `headerStyle` | 单选 | `default` | 页眉样式：`default`（标准单行导航）或 `large`（大标题 + 底部分割线） |
| `blogHeading` | 文本 | `Blog` | 首页文章列表上方的主标题 `<h1>`，留空则隐藏 |
| `postDisplayMode` | 单选 | `excerpt` | 标准列表正文模式：`excerpt`（约 180 字摘要）或 `more`（全文 / `<!--more-->` 截断） |
| `logoUrl` | 文本 | `""` | 可选站点 LOGO 图片 URL（支持 `http(s)://` 或 `/` 开头路径） |
| `showHeaderSearch` | 单选 | `1` | 是否在页眉右侧显示可展开的搜索按钮（`1` 显示，`0` 隐藏） |
| `autoExtractCover` | 单选 | `1` | 当 `cover` 字段为空时是否自动提取正文首图或附件图片（`1` 开启，`0` 关闭） |
| `footerNavLinks` | 多行文本 | `""` | 页脚自定义链接，每行一条 `链接文字\|链接地址`；留空则自动展示分类、RSS 与后台入口 |
| `icpCode` | 文本 | `""` | 可选页脚备案号或补充版权文字 |
| `customCss` | 多行文本 | `""` | 注入 `<head>` 的自定义 CSS 代码（无需填写 `<style>` 标签） |
| `gravatarMirror` | 下拉选择 | `default` | 评论头像镜像源：`default` / `cravatar` / `weavatar` / `geekzu` / `loli` / `custom` |
| `gravatarCustomUrl` | 文本 | `""` | 选择自定义镜像时生效的 Gravatar 前缀地址 |
| `enableSeoMeta` | 单选 | `1` | 是否输出 Open Graph、Twitter Card 与 JSON-LD（`1` 开启，`0` 关闭） |
| `defaultOgImage` | 文本 | `""` | 首页或无封面文章分享时的默认 `og:image` 封面地址 |
| `enableAjaxComments` | 单选 | `1` | 是否开启评论 AJAX 无刷新提交（`1` 开启，`0` 关闭） |

## 自定义字段与页面模板

### 文章 / 页面自定义字段
- **`cover`**：填入图片 URL（`http://`、`https://` 或 `/` 开头）作为特色封面图片；留空则按主题设置自动提取首图；填写 `none` 可强制隐藏该文章或页面的封面。
- **`links`**：仅在选择“友情链接”模板时生效。每行一条，格式：`名称|链接|简介|头像URL`（简介与头像 URL 可省略）。

### 自定义页面模板
在 Typecho 后台新建或编辑独立页面时，可在右侧选择以下自定义模板：
- **无标题页面 (`page-no-title.php`)**：隐藏顶部 `<h1>` 页面标题，适合纯展示型单页或自定义排版页。
- **归档页面 (`page-archives.php`)**：自动汇总全站分类胶囊、热门标签云（最多 40 个）以及按年份分组的全部已发布文章列表。
- **友情链接 (`page-links.php`)**：极简网格卡片展示友链（优先读取页面自定义字段 `links`，留空且安装 `Links` 插件时自动回退调用 `Links_Plugin::output()`）。

## 目录结构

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

## 致谢与许可协议

- **主题代码**：移植自 [WordPress Twenty Twenty-Five](https://wordpress.org/themes/twentytwentyfive/)，遵循 [GNU General Public License v2 or later](./LICENSE) 开源协议。
- **内置字体**：
  - **Manrope** — SIL Open Font License 1.1
  - **Fira Code** — SIL Open Font License 1.1
- **404 配图**：*Small totara tree on ridge above Long Point, Porirua Harbour*（Leslie Adkin 摄）— CC0 1.0 公有领域资源。
