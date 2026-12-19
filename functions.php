<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;

/**
 * Twenty Twenty-Five for Typecho
 * Theme configuration, custom fields, helper functions, and threaded comments.
 */

if (!function_exists('themeConfig')) {
    /**
     * Register theme configuration options in Typecho admin.
     *
     * @param \Typecho\Widget\Helper\Form $form
     * @return void
     */
    function themeConfig($form)
    {
        $styleVariation = new \Typecho\Widget\Helper\Form\Element\Select(
            'styleVariation',
            [
                'default'   => _t('Default（默认白底）'),
                'evening'   => _t('Evening（深炭黑）'),
                'noon'      => _t('Noon（暖象牙）'),
                'dusk'      => _t('Dusk（冷浅灰）'),
                'afternoon' => _t('Afternoon（鼠尾草绿）'),
                'twilight'  => _t('Twilight（纯黑）'),
                'morning'   => _t('Morning（暖石灰）'),
                'sunrise'   => _t('Sunrise（酒红）'),
                'midnight'  => _t('Midnight（深紫薄荷）'),
            ],
            'default',
            _t('配色风格'),
            null
        );
        $form->addInput($styleVariation);

        $autoDarkMode = new \Typecho\Widget\Helper\Form\Element\Radio(
            'autoDarkMode',
            [
                '0' => _t('关闭'),
                '1' => _t('开启（Default 下跟随系统深色）'),
            ],
            '0',
            _t('自动深色模式'),
            null
        );
        $form->addInput($autoDarkMode);

        $blogLayout = new \Typecho\Widget\Helper\Form\Element\Radio(
            'blogLayout',
            [
                'list'  => _t('标准列表'),
                'text'  => _t('极简文字'),
                'photo' => _t('三栏画廊'),
            ],
            'list',
            _t('文章列表样式'),
            null
        );
        $form->addInput($blogLayout);

        $headerStyle = new \Typecho\Widget\Helper\Form\Element\Radio(
            'headerStyle',
            [
                'default' => _t('标准页眉'),
                'large'   => _t('大标题页眉'),
            ],
            'default',
            _t('页眉样式'),
            null
        );
        $form->addInput($headerStyle);

        $blogHeading = new \Typecho\Widget\Helper\Form\Element\Text(
            'blogHeading',
            null,
            'Blog',
            _t('首页主标题'),
            _t('留空则隐藏')
        );
        $form->addInput($blogHeading);

        $postDisplayMode = new \Typecho\Widget\Helper\Form\Element\Radio(
            'postDisplayMode',
            [
                'excerpt' => _t('自动摘要'),
                'more'    => _t('全文 / <!--more-->'),
            ],
            'excerpt',
            _t('列表正文展示'),
            null
        );
        $form->addInput($postDisplayMode);

        $logoUrl = new \Typecho\Widget\Helper\Form\Element\Text(
            'logoUrl',
            null,
            '',
            _t('站点 LOGO 地址'),
            null
        );
        $form->addInput($logoUrl->addRule('url', _t('请填写合法的 URL')));

        $showHeaderSearch = new \Typecho\Widget\Helper\Form\Element\Radio(
            'showHeaderSearch',
            [
                '1' => _t('显示'),
                '0' => _t('隐藏'),
            ],
            '1',
            _t('页眉搜索按钮'),
            null
        );
        $form->addInput($showHeaderSearch);

        $autoExtractCover = new \Typecho\Widget\Helper\Form\Element\Radio(
            'autoExtractCover',
            [
                '1' => _t('开启'),
                '0' => _t('仅读取 cover 字段'),
            ],
            '1',
            _t('自动提取封面图'),
            null
        );
        $form->addInput($autoExtractCover);

        $footerNavLinks = new \Typecho\Widget\Helper\Form\Element\Textarea(
            'footerNavLinks',
            null,
            '',
            _t('页脚链接'),
            _t('每行一条：标题|URL，留空显示默认分类与 RSS')
        );
        $form->addInput($footerNavLinks);

        $icpCode = new \Typecho\Widget\Helper\Form\Element\Text(
            'icpCode',
            null,
            '',
            _t('备案号 / 版权补充'),
            null
        );
        $form->addInput($icpCode);

        $customCss = new \Typecho\Widget\Helper\Form\Element\Textarea(
            'customCss',
            null,
            '',
            _t('自定义 CSS'),
            _t('无需 &lt;style&gt; 标签')
        );
        $form->addInput($customCss);

        $gravatarMirror = new \Typecho\Widget\Helper\Form\Element\Select(
            'gravatarMirror',
            [
                'default'  => _t('系统默认'),
                'cravatar' => _t('Cravatar'),
                'weavatar' => _t('WeAvatar'),
                'geekzu'   => _t('极客族'),
                'loli'     => _t('Loli'),
                'custom'   => _t('自定义前缀'),
            ],
            'default',
            _t('Gravatar 镜像'),
            null
        );
        $form->addInput($gravatarMirror);

        $gravatarCustomUrl = new \Typecho\Widget\Helper\Form\Element\Text(
            'gravatarCustomUrl',
            null,
            '',
            _t('自定义镜像前缀'),
            _t('选择“自定义前缀”时生效，如 https://cravatar.cn/avatar/')
        );
        $form->addInput($gravatarCustomUrl->addRule('url', _t('请填写合法的 URL')));

        $enableSeoMeta = new \Typecho\Widget\Helper\Form\Element\Radio(
            'enableSeoMeta',
            [
                '1' => _t('开启'),
                '0' => _t('关闭'),
            ],
            '1',
            _t('SEO 与社交卡片'),
            null
        );
        $form->addInput($enableSeoMeta);

        $defaultOgImage = new \Typecho\Widget\Helper\Form\Element\Text(
            'defaultOgImage',
            null,
            '',
            _t('默认分享封面 (og:image)'),
            null
        );
        $form->addInput($defaultOgImage->addRule('url', _t('请填写合法的 URL')));

        $enableAutoOgImage = new \Typecho\Widget\Helper\Form\Element\Radio(
            'enableAutoOgImage',
            [
                '1' => _t('开启'),
                '0' => _t('关闭'),
            ],
            '1',
            _t('无封面自动生成分享图'),
            _t('无封面且未设默认图时生效（有 GD + 中文字体输出 PNG，否则输出 SVG）')
        );
        $form->addInput($enableAutoOgImage);

        $enableAjaxComments = new \Typecho\Widget\Helper\Form\Element\Radio(
            'enableAjaxComments',
            [
                '1' => _t('开启'),
                '0' => _t('关闭'),
            ],
            '1',
            _t('AJAX 无刷新评论'),
            null
        );
        $form->addInput($enableAjaxComments);

        $enableSmoothNav = new \Typecho\Widget\Helper\Form\Element\Radio(
            'enableSmoothNav',
            [
                '1' => _t('开启'),
                '0' => _t('关闭'),
            ],
            '1',
            _t('无缝切页过渡'),
            null
        );
        $form->addInput($enableSmoothNav);

        $enableLightbox = new \Typecho\Widget\Helper\Form\Element\Radio(
            'enableLightbox',
            [
                '1' => _t('开启'),
                '0' => _t('关闭'),
            ],
            '1',
            _t('图片灯箱'),
            null
        );
        $form->addInput($enableLightbox);
    }
}

if (!function_exists('themeFields')) {
    /**
     * Register per-post and per-page custom fields.
     *
     * @param \Typecho\Widget\Helper\Layout $layout
     * @return void
     */
    function themeFields($layout)
    {
        $postFormat = new \Typecho\Widget\Helper\Form\Element\Select(
            'postFormat',
            [
                'standard' => _t('标准文章 (Standard)'),
                'link'     => _t('收藏链接 (Link)'),
                'quote'    => _t('短句摘录 (Quote)'),
                'aside'    => _t('随手记 (Aside)'),
            ],
            'standard',
            _t('文章形式'),
            _t('仅文章生效，控制首页卡片样式')
        );
        $layout->addItem($postFormat);

        $linkUrl = new \Typecho\Widget\Helper\Form\Element\Text(
            'linkUrl',
            null,
            null,
            _t('收藏链接地址'),
            _t('仅“收藏链接”生效，留空自动取正文首链')
        );
        $layout->addItem($linkUrl);

        $cover = new \Typecho\Widget\Helper\Form\Element\Text(
            'cover',
            null,
            null,
            _t('特色图片'),
            _t('图片 URL，填 none 禁用')
        );
        $layout->addItem($cover);

        $links = new \Typecho\Widget\Helper\Form\Element\Textarea(
            'links',
            null,
            null,
            _t('友情链接'),
            _t('每行一条：名称|链接|简介|头像URL（后两项可省）')
        );
        $layout->addItem($links);
    }
}

if (!function_exists('tt5_escape')) {
    /**
     * Escape text safely for HTML output.
     *
     * @param string|null $str
     * @return string
     */
    function tt5_escape(?string $str): string
    {
        return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('tt5_safe_url')) {
    /**
     * Validate and sanitize a URL (allows http://, https://, or root-relative / paths).
     *
     * @param string|null $url
     * @return string
     */
    function tt5_safe_url(?string $url): string
    {
        $url = trim((string)$url);
        if ($url === '') {
            return '';
        }

        if (strpos($url, '//') === 0) {
            return '';
        }

        if (strpos($url, '/') === 0 || preg_match('#^https?://#i', $url)) {
            if (preg_match('/[\x00-\x1F\x7F"\'<>`]/', $url)) {
                return '';
            }
            return $url;
        }

        return '';
    }
}

if (!function_exists('tt5_get_options')) {
    /**
     * Resolve Typecho global options widget safely from outside Widget class scope.
     *
     * @param object|null $options
     * @return \Widget\Options
     */
    function tt5_get_options($options = null)
    {
        if (is_object($options)) {
            return $options;
        }
        return \Widget\Options::alloc();
    }
}

if (!function_exists('tt5_asset_url')) {
    /**
     * Build a theme asset URL with an automatic filemtime cache-busting query parameter.
     *
     * @param string $relativePath
     * @param object|null $options
     * @return string
     */
    function tt5_asset_url(string $relativePath, $options = null): string
    {
        $options = tt5_get_options($options);
        $cleanRel = ltrim($relativePath, '/');
        ob_start();
        $options->themeUrl($cleanRel);
        $url = trim((string)ob_get_clean());

        $filePath = __DIR__ . '/' . str_replace('/', DIRECTORY_SEPARATOR, $cleanRel);
        if (@is_file($filePath)) {
            $mtime = @filemtime($filePath);
            if (is_int($mtime) && $mtime > 0) {
                $sep = strpos($url, '?') !== false ? '&' : '?';
                $url .= $sep . 'v=' . $mtime;
            }
        }

        return $url;
    }
}

if (!function_exists('tt5_get_style_variation')) {
    /**
     * Return a validated Twenty Twenty-Five style variation slug.
     *
     * @param object $options
     * @return string
     */
    function tt5_get_style_variation($options): string
    {
        $allowed = [
            'default',
            'evening',
            'noon',
            'dusk',
            'afternoon',
            'twilight',
            'morning',
            'sunrise',
            'midnight',
        ];
        $val = isset($options->styleVariation) ? (string)$options->styleVariation : 'default';
        return in_array($val, $allowed, true) ? $val : 'default';
    }
}

if (!function_exists('tt5_get_blog_layout')) {
    /**
     * Return a validated blog layout slug ('list', 'text', or 'photo').
     *
     * @param object $options
     * @return string
     */
    function tt5_get_blog_layout($options): string
    {
        $allowed = ['list', 'text', 'photo'];
        $val = isset($options->blogLayout) ? (string)$options->blogLayout : 'list';
        return in_array($val, $allowed, true) ? $val : 'list';
    }
}

if (!function_exists('tt5_get_header_style')) {
    /**
     * Return a validated header style slug ('default' or 'large').
     *
     * @param object $options
     * @return string
     */
    function tt5_get_header_style($options): string
    {
        $val = isset($options->headerStyle) ? (string)$options->headerStyle : 'default';
        return $val === 'large' ? 'large' : 'default';
    }
}

if (!function_exists('tt5_get_body_classes')) {
    /**
     * Build body class string reflecting style variation, layout, header, and template context.
     *
     * @param \Widget\Archive $archive
     * @param object|null $options
     * @return string
     */
    function tt5_get_body_classes($archive, $options = null): string
    {
        $options = tt5_get_options($options);
        $variation = tt5_get_style_variation($options);
        $layout = tt5_get_blog_layout($options);
        $headerStyle = tt5_get_header_style($options);

        $classes = [
            'tt5-body',
            'tt5-style-' . $variation,
            'tt5-layout-' . $layout,
            'tt5-header-' . $headerStyle,
        ];

        if ($variation === 'default' && isset($options->autoDarkMode) && (string)$options->autoDarkMode === '1') {
            $classes[] = 'tt5-auto-dark';
        }

        if (!isset($options->enableSmoothNav) || (string)$options->enableSmoothNav !== '0') {
            $classes[] = 'tt5-smooth-nav';
        }

        if (!isset($options->enableLightbox) || (string)$options->enableLightbox !== '0') {
            $classes[] = 'tt5-lightbox-enabled';
        }

        if ($archive->is('index')) {
            $classes[] = 'tt5-is-home';
        } elseif ($archive->is('post')) {
            $classes[] = 'tt5-is-single';
        } elseif ($archive->is('page')) {
            $classes[] = 'tt5-is-page';
        } elseif ($archive->is('search')) {
            $classes[] = 'tt5-is-search';
        } elseif ($archive->is('archive')) {
            $classes[] = 'tt5-is-archive';
        }

        if (http_response_code() === 404) {
            $classes[] = 'tt5-is-404';
        }

        return implode(' ', $classes);
    }
}

if (!function_exists('tt5_get_cover')) {
    /**
     * Resolve featured cover image URL for a post or page.
     * Returns empty string for password-protected entries or when disabled.
     *
     * @param \Widget\Archive $archive
     * @param object $options
     * @return string
     */
    function tt5_get_cover($archive, $options = null): string
    {
        $options = tt5_get_options($options);

        if ($archive->hidden) {
            return '';
        }

        $fields = $archive->fields;
        if ($fields && $fields->cover !== null) {
            $fieldCover = trim((string)$fields->cover);
            if ($fieldCover !== '') {
                if (strtolower($fieldCover) === 'none') {
                    return '';
                }
                $safeField = tt5_safe_url($fieldCover);
                if ($safeField !== '') {
                    return $safeField;
                }
            }
        }

        $autoExtract = !isset($options->autoExtractCover) || (string)$options->autoExtractCover !== '0';
        if (!$autoExtract) {
            return '';
        }

        $content = (string)$archive->content;
        if ($content !== '' && preg_match('/<img[^>]+src\s*=\s*(["\'])(.*?)\1/is', $content, $match)) {
            $candidate = html_entity_decode($match[2], ENT_QUOTES, 'UTF-8');
            $safeImg = tt5_safe_url($candidate);
            if ($safeImg !== '') {
                return $safeImg;
            }
        }

        try {
            $attach = $archive->attachments(1);
            if ($attach && $attach->have()) {
                while ($attach->next()) {
                    $attachment = $attach->attachment;
                    if ($attachment && !empty($attachment->isImage) && !empty($attachment->url)) {
                        $safeAttach = tt5_safe_url((string)$attachment->url);
                        if ($safeAttach !== '') {
                            return $safeAttach;
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            // Ignore attachment lookup issues gracefully
        }

        return '';
    }
}

if (!function_exists('tt5_get_post_format')) {
    /**
     * Resolve validated post format slug ('standard', 'link', 'quote', or 'aside').
     *
     * @param \Widget\Archive $archive
     * @return string
     */
    function tt5_get_post_format($archive): string
    {
        $allowed = ['standard', 'link', 'quote', 'aside'];
        $fields = $archive->fields;
        $val = ($fields && $fields->postFormat !== null) ? strtolower(trim((string)$fields->postFormat)) : 'standard';
        return in_array($val, $allowed, true) ? $val : 'standard';
    }
}

if (!function_exists('tt5_get_post_format_label')) {
    /**
     * Return Chinese display label for a non-standard post format.
     *
     * @param string $format
     * @return string
     */
    function tt5_get_post_format_label(string $format): string
    {
        $labels = [
            'link'  => _t('收藏链接'),
            'quote' => _t('短句摘录'),
            'aside' => _t('随手记'),
        ];
        return $labels[$format] ?? '';
    }
}

if (!function_exists('tt5_get_format_link')) {
    /**
     * Resolve target URL for a 'link' post format (custom field linkUrl or first body anchor).
     * Returns empty string on password-protected posts.
     *
     * @param \Widget\Archive $archive
     * @return string
     */
    function tt5_get_format_link($archive): string
    {
        if ($archive->hidden) {
            return '';
        }

        $fields = $archive->fields;
        if ($fields && $fields->linkUrl !== null) {
            $safeField = tt5_safe_url((string)$fields->linkUrl);
            if ($safeField !== '') {
                return $safeField;
            }
        }

        $content = (string)$archive->content;
        if ($content !== '' && preg_match('/<a[^>]+href\s*=\s*(["\'])(.*?)\1/is', $content, $match)) {
            $candidate = html_entity_decode($match[2], ENT_QUOTES, 'UTF-8');
            $safeHref = tt5_safe_url($candidate);
            if ($safeHref !== '') {
                return $safeHref;
            }
        }

        return '';
    }
}

if (!function_exists('tt5_parse_footer_links')) {
    /**
     * Parse custom footer navigation lines ("Label|URL") into sanitized link items.
     *
     * @param string|null $raw
     * @return array<int, array{label: string, url: string}>
     */
    function tt5_parse_footer_links(?string $raw): array
    {
        $raw = trim((string)$raw);
        if ($raw === '') {
            return [];
        }

        $items = [];
        $lines = preg_split('/\r\n|\r|\n/', $raw);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || strpos($line, '|') === false) {
                continue;
            }
            [$label, $url] = array_pad(explode('|', $line, 2), 2, '');
            $label = trim($label);
            $safeUrl = tt5_safe_url($url);
            if ($label !== '' && $safeUrl !== '') {
                $items[] = [
                    'label' => $label,
                    'url'   => $safeUrl,
                ];
            }
        }

        return $items;
    }
}

if (!function_exists('tt5_render_custom_css')) {
    /**
     * Sanitize custom CSS to prevent closing style tag injection.
     *
     * @param string|null $css
     * @return string
     */
    function tt5_render_custom_css(?string $css): string
    {
        $css = trim((string)$css);
        if ($css === '') {
            return '';
        }
        return (string)preg_replace('#</\s*style#i', '', $css);
    }
}

if (!function_exists('tt5_get_gravatar_prefix')) {
    /**
     * Resolve configured Gravatar mirror base URL (or empty string for system default).
     *
     * @param object $options
     * @return string
     */
    function tt5_get_gravatar_prefix($options): string
    {
        $mirror = isset($options->gravatarMirror) ? (string)$options->gravatarMirror : 'default';
        $map = [
            'cravatar' => 'https://cravatar.cn/avatar/',
            'weavatar' => 'https://weavatar.com/avatar/',
            'geekzu'   => 'https://sdn.geekzu.org/avatar/',
            'loli'     => 'https://gravatar.loli.net/avatar/',
        ];

        if (isset($map[$mirror])) {
            return $map[$mirror];
        }

        if ($mirror === 'custom') {
            $custom = tt5_safe_url($options->gravatarCustomUrl ?? '');
            if ($custom !== '' && preg_match('#^https?://#i', $custom)) {
                return rtrim($custom, '/') . '/';
            }
        }

        return '';
    }
}

if (!function_exists('tt5_render_comment_avatar')) {
    /**
     * Render comment author avatar using the configured Gravatar mirror or Typecho default.
     *
     * @param \Widget\Comments\Archive $comments
     * @param \Typecho\Config $options
     * @return void
     */
    function tt5_render_comment_avatar($comments, $options): void
    {
        $size = (int)($options->avatarSize ?? 50);
        $defaultAvatar = $options->defaultAvatar ?? null;
        $highRes = (bool)($options->avatarHighRes ?? true);
        $siteOptions = tt5_get_options();
        $prefix = tt5_get_gravatar_prefix($siteOptions);

        if ($prefix === '') {
            $comments->gravatar($size, $defaultAvatar, $highRes);
            return;
        }

        if (empty($siteOptions->commentsAvatar) || 'comment' !== $comments->type) {
            return;
        }

        $mail = trim((string)$comments->mail);
        $hash = $mail !== '' ? md5(strtolower($mail)) : '';
        $rating = isset($siteOptions->commentsAvatarRating) ? (string)$siteOptions->commentsAvatarRating : '';

        $buildUrl = static function (int $s) use ($prefix, $hash, $rating, $defaultAvatar): string {
            $params = ['s' => $s];
            if ($rating !== '') {
                $params['r'] = $rating;
            }
            if ($defaultAvatar !== null && $defaultAvatar !== '') {
                $params['d'] = (string)$defaultAvatar;
            }
            return $prefix . $hash . '?' . http_build_query($params);
        };

        $src = $buildUrl($size);
        $srcset = '';
        if ($highRes) {
            $srcset = ' srcset="' . tt5_escape($buildUrl($size * 2)) . ' 2x, ' . tt5_escape($buildUrl($size * 3)) . ' 3x"';
        }

        echo '<img class="avatar" src="' . tt5_escape($src) . '"' . $srcset
            . ' alt="' . tt5_escape((string)$comments->author) . '" width="' . $size . '" height="' . $size
            . '" loading="lazy" decoding="async">';
    }
}

if (!function_exists('tt5_clean_text')) {
    /**
     * Strip HTML tags, collapse whitespace, and truncate text for meta descriptions.
     *
     * @param string|null $text
     * @param int $limit
     * @return string
     */
    function tt5_clean_text(?string $text, int $limit = 160): string
    {
        $clean = trim((string)preg_replace('/\s+/u', ' ', strip_tags((string)$text)));
        if ($clean === '') {
            return '';
        }
        if (function_exists('mb_strlen') && function_exists('mb_substr')) {
            if (mb_strlen($clean, 'UTF-8') > $limit) {
                return rtrim(mb_substr($clean, 0, $limit, 'UTF-8')) . '...';
            }
            return $clean;
        }
        if (strlen($clean) > $limit) {
            return rtrim(substr($clean, 0, $limit)) . '...';
        }
        return $clean;
    }
}

if (!function_exists('themeInit')) {
    /**
     * Handle dynamic social share image requests (?tt5_og=<cid>|home) via Typecho's entry point.
     *
     * @param \Widget\Archive $archive
     * @return void
     */
    function themeInit($archive)
    {
        if (isset($_GET['tt5_og']) && is_scalar($_GET['tt5_og'])) {
            tt5_serve_og_image((string)$_GET['tt5_og']);
        }
    }
}

if (!function_exists('tt5_get_og_palette')) {
    /**
     * Return colors matching the active Twenty Twenty-Five style variation for OG share images.
     *
     * @param object|null $options
     * @return array{bg: string, fg: string, muted: string, accent1: string, accent2: string, accent3: string, surface: string}
     */
    function tt5_get_og_palette($options = null): array
    {
        $options = tt5_get_options($options);
        $variation = tt5_get_style_variation($options);
        $palettes = [
            'default'   => ['bg' => '#FFFFFF', 'fg' => '#111111', 'muted' => '#686868', 'accent1' => '#FFEE58', 'accent2' => '#F6CFF4', 'accent3' => '#503AA8', 'surface' => '#FBFAF3'],
            'evening'   => ['bg' => '#1B1B1B', 'fg' => '#F0F0F0', 'muted' => '#CBCBCB', 'accent1' => '#786D0A', 'accent2' => '#442369', 'accent3' => '#D1D0EA', 'surface' => '#353535'],
            'noon'      => ['bg' => '#F8F7F5', 'fg' => '#191919', 'muted' => '#5F5F5F', 'accent1' => '#FFFFFF', 'accent2' => '#F5B684', 'accent3' => '#191919', 'surface' => '#F1EEE9'],
            'dusk'      => ['bg' => '#E2E2E2', 'fg' => '#3B3B3B', 'muted' => '#5F5F5F', 'accent1' => '#F5EDFF', 'accent2' => '#650DD4', 'accent3' => '#191919', 'surface' => '#DBDBDB'],
            'afternoon' => ['bg' => '#DAE7BD', 'fg' => '#303D10', 'muted' => '#516028', 'accent1' => '#C7F642', 'accent2' => '#EBF6D3', 'accent3' => '#516028', 'surface' => '#EBF6D3'],
            'twilight'  => ['bg' => '#131313', 'fg' => '#FFFFFF', 'muted' => '#CBCBCB', 'accent1' => '#4B52FF', 'accent2' => '#FF7A5C', 'accent3' => '#FFFFFF', 'surface' => '#252525'],
            'morning'   => ['bg' => '#DFDCD7', 'fg' => '#191919', 'muted' => '#5F5F5F', 'accent1' => '#7A9BDB', 'accent2' => '#F7E6FF', 'accent3' => '#182949', 'surface' => '#D7D3CC'],
            'sunrise'   => ['bg' => '#330616', 'fg' => '#FFFFFF', 'muted' => '#DB9AB1', 'accent1' => '#F0FDA6', 'accent2' => '#DB9AB1', 'accent3' => '#C1E4E7', 'surface' => '#4A1628'],
            'midnight'  => ['bg' => '#4433A6', 'fg' => '#79F3B1', 'muted' => '#79F3B1', 'accent1' => '#5644BC', 'accent2' => '#372696', 'accent3' => '#E8B7FF', 'surface' => '#372696'],
        ];
        return $palettes[$variation] ?? $palettes['default'];
    }
}

if (!function_exists('tt5_build_og_url')) {
    /**
     * Build the dynamic OG share image URL compatible with rewrite and non-rewrite Typecho setups.
     *
     * @param string $target 'home' or numeric post/page cid
     * @param object|null $options
     * @return string
     */
    function tt5_build_og_url(string $target, $options = null): string
    {
        $options = tt5_get_options($options);
        $index = (string)$options->index;
        if ($index === '') {
            $index = (string)$options->siteUrl;
        }
        $base = rtrim($index, '/');
        if (!preg_match('/\.php$/i', $base) && strpos($base, '?') === false) {
            $base .= '/';
        }
        $sep = strpos($base, '?') !== false ? '&' : '?';
        return $base . $sep . 'tt5_og=' . rawurlencode($target);
    }
}

if (!function_exists('tt5_xml_escape')) {
    /**
     * Escape text safely for XML/SVG output.
     *
     * @param string $text
     * @return string
     */
    function tt5_xml_escape(string $text): string
    {
        return htmlspecialchars($text, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('tt5_wrap_og_text')) {
    /**
     * Wrap CJK and Latin text evenly by visual width for 1200x630 share cards.
     *
     * @param string $text
     * @param int $maxUnits
     * @param int $maxLines
     * @return array<int, string>
     */
    function tt5_wrap_og_text(string $text, int $maxUnits = 28, int $maxLines = 3): array
    {
        $clean = trim((string)preg_replace('/\s+/u', ' ', $text));
        if ($clean === '') {
            return [];
        }

        $chars = preg_split('//u', $clean, -1, PREG_SPLIT_NO_EMPTY);
        if (!is_array($chars)) {
            return [$clean];
        }

        $lines = [];
        $current = '';
        $units = 0;
        $truncated = false;
        $total = count($chars);

        for ($i = 0; $i < $total; $i++) {
            $ch = $chars[$i];
            $w = preg_match('/[\x{1100}-\x{11FF}\x{2E80}-\x{A4CF}\x{AC00}-\x{D7AF}\x{F900}-\x{FAFF}\x{FE10}-\x{FE6F}\x{FF00}-\x{FF60}\x{FFE0}-\x{FFE6}]/u', $ch) ? 2 : 1;

            if ($units + $w > $maxUnits && $current !== '') {
                if (count($lines) + 1 >= $maxLines) {
                    $truncated = true;
                    break;
                }

                // Prefer breaking at the last space for Latin phrases.
                if ($w === 1 && $ch !== ' ') {
                    $lastSpace = strrpos($current, ' ');
                    if ($lastSpace !== false && $lastSpace > 0) {
                        $lines[] = rtrim(substr($current, 0, $lastSpace));
                        $current = ltrim(substr($current, $lastSpace + 1)) . $ch;
                        $units = 0;
                        $rest = preg_split('//u', $current, -1, PREG_SPLIT_NO_EMPTY);
                        if (is_array($rest)) {
                            foreach ($rest as $rc) {
                                $units += preg_match('/[\x{1100}-\x{11FF}\x{2E80}-\x{A4CF}\x{AC00}-\x{D7AF}\x{F900}-\x{FAFF}\x{FE10}-\x{FE6F}\x{FF00}-\x{FF60}\x{FFE0}-\x{FFE6}]/u', $rc) ? 2 : 1;
                            }
                        }
                        continue;
                    }
                }

                $lines[] = rtrim($current);
                $current = ($ch === ' ') ? '' : $ch;
                $units = ($ch === ' ') ? 0 : $w;
                continue;
            }

            if ($current === '' && $ch === ' ') {
                continue;
            }
            $current .= $ch;
            $units += $w;
        }

        if ($current !== '') {
            if ($truncated) {
                $lineChars = preg_split('//u', rtrim($current), -1, PREG_SPLIT_NO_EMPTY);
                if (is_array($lineChars) && count($lineChars) > 1) {
                    array_pop($lineChars);
                    $current = rtrim(implode('', $lineChars));
                }
                $current .= '…';
            }
            $lines[] = rtrim($current);
        } elseif ($truncated && !empty($lines)) {
            $lines[count($lines) - 1] = rtrim($lines[count($lines) - 1]) . '…';
        }

        return $lines;
    }
}

if (!function_exists('tt5_find_og_font')) {
    /**
     * Locate a local CJK-capable TTF/OTF/TTC font for GD PNG rendering.
     *
     * @return string
     */
    function tt5_find_og_font(): string
    {
        $candidates = [
            __DIR__ . '/assets/fonts/og-font.ttf',
            __DIR__ . '/assets/fonts/og-font.otf',
            __DIR__ . '/assets/fonts/og-font.ttc',
            '/usr/share/fonts/opentype/noto/NotoSansCJK-Bold.ttc',
            '/usr/share/fonts/opentype/noto/NotoSansCJK-Regular.ttc',
            '/usr/share/fonts/noto-cjk/NotoSansCJK-Bold.ttc',
            '/usr/share/fonts/noto-cjk/NotoSansCJK-Regular.ttc',
            '/usr/share/fonts/truetype/noto/NotoSansCJK-Regular.ttc',
            '/usr/share/fonts/truetype/wqy/wqy-zenhei.ttc',
            '/usr/share/fonts/truetype/wqy/wqy-microhei.ttc',
            '/usr/share/fonts/wqy-zenhei/wqy-zenhei.ttc',
            '/usr/share/fonts/wqy-microhei/wqy-microhei.ttc',
            '/usr/share/fonts/truetype/droid/DroidSansFallbackFull.ttf',
            '/usr/share/fonts/truetype/arphic/uming.ttc',
            'C:\\Windows\\Fonts\\msyhbd.ttc',
            'C:\\Windows\\Fonts\\msyh.ttc',
            'C:\\Windows\\Fonts\\simhei.ttf',
        ];

        foreach ($candidates as $path) {
            if (@is_file($path) && @is_readable($path)) {
                return $path;
            }
        }

        return '';
    }
}

if (!function_exists('tt5_render_og_svg')) {
    /**
     * Build a 1200x630 minimalist Twenty Twenty-Five SVG share card.
     *
     * @param array<string, mixed> $data
     * @param array<string, string> $palette
     * @return string
     */
    function tt5_render_og_svg(array $data, array $palette): string
    {
        $titleLines = tt5_wrap_og_text((string)$data['title'], 28, 3);
        $siteName = (string)$data['site'];
        $subtitle = (string)$data['subtitle'];
        $meta = (string)$data['meta'];
        $domain = (string)$data['domain'];

        $titleCount = count($titleLines);
        $fontSize = $titleCount <= 1 ? 68 : ($titleCount === 2 ? 58 : 50);
        $lineHeight = $titleCount <= 1 ? 82 : ($titleCount === 2 ? 76 : 66);
        $startY = $titleCount === 1 ? 305 : ($titleCount === 2 ? 268 : 236);

        $titleSvg = '';
        foreach ($titleLines as $idx => $line) {
            $y = $startY + ($idx * $lineHeight);
            $titleSvg .= '<text x="84" y="' . $y . '" font-size="' . $fontSize . '" font-weight="600" fill="' . tt5_xml_escape($palette['fg']) . '">' . tt5_xml_escape($line) . '</text>' . "\n";
        }

        $subtitleSvg = '';
        if ($subtitle !== '') {
            $subLines = tt5_wrap_og_text($subtitle, 44, 2);
            $subStartY = $startY + ($titleCount * $lineHeight) + 22;
            foreach ($subLines as $idx => $line) {
                $y = $subStartY + ($idx * 38);
                $subtitleSvg .= '<text x="84" y="' . $y . '" font-size="26" font-weight="400" fill="' . tt5_xml_escape($palette['muted']) . '">' . tt5_xml_escape($line) . '</text>' . "\n";
            }
        }

        $footerLeft = $meta !== '' ? $meta : $domain;
        $footerRight = ($meta !== '' && $domain !== '') ? $domain : '';

        return '<' . '?xml version="1.0" encoding="UTF-8"?' . '>' . "\n"
            . '<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="630" viewBox="0 0 1200 630" role="img" aria-label="' . tt5_xml_escape((string)$data['title']) . '">' . "\n"
            . '  <style>text{font-family:\'Manrope\',\'PingFang SC\',\'Hiragino Sans GB\',\'Noto Sans CJK SC\',\'Microsoft YaHei\',sans-serif;}</style>' . "\n"
            . '  <rect width="1200" height="630" fill="' . tt5_xml_escape($palette['bg']) . '"/>' . "\n"
            . '  <circle cx="1030" cy="180" r="195" fill="' . tt5_xml_escape($palette['accent1']) . '" opacity="0.55"/>' . "\n"
            . '  <circle cx="945" cy="465" r="145" fill="' . tt5_xml_escape($palette['accent2']) . '" opacity="0.5"/>' . "\n"
            . '  <rect x="84" y="84" width="44" height="4" fill="' . tt5_xml_escape($palette['accent3']) . '"/>' . "\n"
            . '  <text x="142" y="96" font-size="26" font-weight="600" fill="' . tt5_xml_escape($palette['fg']) . '">' . tt5_xml_escape($siteName) . '</text>' . "\n"
            . '  ' . $titleSvg
            . '  ' . $subtitleSvg
            . '  <line x1="84" y1="532" x2="1116" y2="532" stroke="' . tt5_xml_escape($palette['muted']) . '" stroke-opacity="0.3" stroke-width="1"/>' . "\n"
            . '  <text x="84" y="572" font-size="22" font-weight="400" fill="' . tt5_xml_escape($palette['muted']) . '">' . tt5_xml_escape($footerLeft) . '</text>' . "\n"
            . ($footerRight !== ''
                ? '  <text x="1116" y="572" font-size="22" font-weight="400" text-anchor="end" fill="' . tt5_xml_escape($palette['muted']) . '">' . tt5_xml_escape($footerRight) . '</text>' . "\n"
                : '')
            . '</svg>' . "\n";
    }
}

if (!function_exists('tt5_hex_to_rgb')) {
    /**
     * Convert a #RRGGBB hex color into [r, g, b].
     *
     * @param string $hex
     * @return array{0: int, 1: int, 2: int}
     */
    function tt5_hex_to_rgb(string $hex): array
    {
        $h = ltrim(trim($hex), '#');
        if (strlen($h) !== 6) {
            return [17, 17, 17];
        }
        return [hexdec(substr($h, 0, 2)), hexdec(substr($h, 2, 2)), hexdec(substr($h, 4, 2))];
    }
}

if (!function_exists('tt5_render_og_png')) {
    /**
     * Render a 1200x630 PNG share card using GD and a local CJK TTF/OTF/TTC font.
     * Returns raw PNG bytes or null if GD fails to render.
     *
     * @param array<string, mixed> $data
     * @param array<string, string> $palette
     * @param string $fontPath
     * @return string|null
     */
    function tt5_render_og_png(array $data, array $palette, string $fontPath): ?string
    {
        if (!extension_loaded('gd') || !function_exists('imagecreatetruecolor') || !function_exists('imagettftext')) {
            return null;
        }

        try {
            $im = @imagecreatetruecolor(1200, 630);
            if (!$im) {
                return null;
            }
            imagealphablending($im, true);
            imagesavealpha($im, false);

            $alloc = static function (string $hex, int $alpha = 0) use ($im): int {
                [$r, $g, $b] = tt5_hex_to_rgb($hex);
                return (int)imagecolorallocatealpha($im, $r, $g, $b, $alpha);
            };

            $bg = $alloc($palette['bg']);
            $fg = $alloc($palette['fg']);
            $muted = $alloc($palette['muted']);
            $mutedLine = $alloc($palette['muted'], 90);
            $accent1 = $alloc($palette['accent1'], 57);
            $accent2 = $alloc($palette['accent2'], 64);
            $accent3 = $alloc($palette['accent3']);

            imagefilledrectangle($im, 0, 0, 1200, 630, $bg);
            imagefilledellipse($im, 1030, 180, 390, 390, $accent1);
            imagefilledellipse($im, 945, 465, 290, 290, $accent2);
            imagefilledrectangle($im, 84, 84, 128, 88, $accent3);

            imagettftext($im, 20, 0, 142, 95, $fg, $fontPath, (string)$data['site']);

            $titleLines = tt5_wrap_og_text((string)$data['title'], 28, 3);
            $titleCount = count($titleLines);
            $fontSize = $titleCount <= 1 ? 48 : ($titleCount === 2 ? 42 : 36);
            $lineHeight = $titleCount <= 1 ? 74 : ($titleCount === 2 ? 68 : 60);
            $startY = $titleCount === 1 ? 305 : ($titleCount === 2 ? 268 : 238);

            foreach ($titleLines as $idx => $line) {
                $ok = @imagettftext($im, $fontSize, 0, 84, $startY + ($idx * $lineHeight), $fg, $fontPath, $line);
                if ($ok === false) {
                    imagedestroy($im);
                    return null;
                }
            }

            $subtitle = (string)$data['subtitle'];
            if ($subtitle !== '') {
                $subLines = tt5_wrap_og_text($subtitle, 44, 2);
                $subStartY = $startY + ($titleCount * $lineHeight) + 20;
                foreach ($subLines as $idx => $line) {
                    imagettftext($im, 19, 0, 84, $subStartY + ($idx * 36), $muted, $fontPath, $line);
                }
            }

            imageline($im, 84, 532, 1116, 532, $mutedLine);

            $meta = (string)$data['meta'];
            $domain = (string)$data['domain'];
            $footerLeft = $meta !== '' ? $meta : $domain;
            $footerRight = ($meta !== '' && $domain !== '') ? $domain : '';

            if ($footerLeft !== '') {
                imagettftext($im, 16, 0, 84, 572, $muted, $fontPath, $footerLeft);
            }
            if ($footerRight !== '') {
                $bbox = imagettfbbox(16, 0, $fontPath, $footerRight);
                $textWidth = is_array($bbox) ? abs($bbox[2] - $bbox[0]) : 0;
                imagettftext($im, 16, 0, max(84, 1116 - $textWidth), 572, $muted, $fontPath, $footerRight);
            }

            ob_start();
            imagepng($im, null, 6);
            $bytes = (string)ob_get_clean();
            imagedestroy($im);

            return $bytes !== '' ? $bytes : null;
        } catch (\Throwable $e) {
            if (ob_get_level() > 0) {
                @ob_end_clean();
            }
            return null;
        }
    }
}

if (!function_exists('tt5_serve_og_image')) {
    /**
     * Validate request target and stream a cached 1200x630 PNG (or SVG fallback) share card.
     *
     * @param string $rawTarget
     * @return void
     */
    function tt5_serve_og_image(string $rawTarget): void
    {
        while (ob_get_level() > 0) {
            @ob_end_clean();
        }

        $options = tt5_get_options();
        if (isset($options->enableAutoOgImage) && (string)$options->enableAutoOgImage === '0') {
            http_response_code(404);
            header('Content-Type: text/plain; charset=utf-8');
            echo 'Not Found';
            exit;
        }

        $siteTitle = (string)$options->title;
        $siteDesc = tt5_clean_text((string)$options->description, 90);
        $domain = (string)parse_url((string)$options->siteUrl, PHP_URL_HOST);

        if ($rawTarget === 'home') {
            $data = [
                'title'    => $siteTitle,
                'site'     => $domain !== '' ? $domain : 'Twenty Twenty-Five',
                'subtitle' => $siteDesc,
                'meta'     => '',
                'domain'   => $domain,
            ];
        } elseif (preg_match('/^\d+$/', $rawTarget)) {
            $cid = (int)$rawTarget;
            try {
                $db = \Typecho\Db::get();
                $row = $db->fetchRow(
                    $db->select('cid', 'title', 'created', 'type', 'status', 'password')
                        ->from('table.contents')
                        ->where('cid = ?', $cid)
                        ->limit(1)
                );
            } catch (\Throwable $e) {
                $row = null;
            }

            if (
                !$row
                || (string)$row['status'] !== 'publish'
                || !in_array((string)$row['type'], ['post', 'page'], true)
                || !empty($row['password'])
            ) {
                http_response_code(404);
                header('Content-Type: text/plain; charset=utf-8');
                echo 'Not Found';
                exit;
            }

            $data = [
                'title'    => (string)$row['title'],
                'site'     => $siteTitle,
                'subtitle' => '',
                'meta'     => date('Y-m-d', (int)$row['created']),
                'domain'   => $domain,
            ];
        } else {
            http_response_code(400);
            header('Content-Type: text/plain; charset=utf-8');
            echo 'Bad Request';
            exit;
        }

        $palette = tt5_get_og_palette($options);
        $forceSvg = isset($_GET['format']) && strtolower((string)$_GET['format']) === 'svg';
        $fontPath = $forceSvg ? '' : tt5_find_og_font();
        $mode = $fontPath !== '' ? 'png' : 'svg';

        $etag = '"' . md5(json_encode([$data, $palette, $mode, $fontPath])) . '"';
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: public, max-age=86400');
        header('ETag: ' . $etag);

        if (isset($_SERVER['HTTP_IF_NONE_MATCH']) && trim((string)$_SERVER['HTTP_IF_NONE_MATCH']) === $etag) {
            http_response_code(304);
            exit;
        }

        if ($fontPath !== '') {
            $png = tt5_render_og_png($data, $palette, $fontPath);
            if ($png !== null) {
                header('Content-Type: image/png');
                echo $png;
                exit;
            }
        }

        header('Content-Type: image/svg+xml; charset=utf-8');
        header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'");
        echo tt5_render_og_svg($data, $palette);
        exit;
    }
}

if (!function_exists('tt5_render_seo_meta')) {
    /**
     * Output Open Graph, Twitter Card, fallback canonical, and JSON-LD metadata.
     *
     * @param \Widget\Archive $archive
     * @return void
     */
    function tt5_render_seo_meta($archive, $options = null): void
    {
        $options = tt5_get_options($options);
        $siteTitle = (string)$options->title;
        $siteDesc = tt5_clean_text((string)$options->description, 160);
        $isSingle = $archive->is('single');
        $isPost = $archive->is('post');
        $isIndex = $archive->is('index');
        $archiveTitle = method_exists($archive, 'getArchiveTitle') ? trim((string)$archive->getArchiveTitle()) : '';
        $archiveUrl = method_exists($archive, 'getArchiveUrl') ? trim((string)$archive->getArchiveUrl()) : '';

        $title = $isSingle
            ? (string)$archive->title
            : ($archiveTitle !== '' ? $archiveTitle . ' - ' . $siteTitle : $siteTitle);

        if ($isSingle && !$archive->hidden) {
            $desc = tt5_clean_text((string)$archive->excerpt, 160);
            if ($desc === '') {
                $desc = $siteDesc;
            }
        } elseif (($archive->is('category') || $archive->is('tag')) && trim((string)$archive->getDescription()) !== '') {
            $desc = tt5_clean_text((string)$archive->getDescription(), 160);
        } else {
            $desc = $siteDesc;
        }

        if ($isSingle) {
            $url = (string)$archive->permalink;
        } elseif ($isIndex) {
            $url = (string)$options->siteUrl;
        } else {
            $url = $archiveUrl !== '' ? $archiveUrl : (string)$options->siteUrl;
        }

        $image = '';
        $isAutoOgImage = false;
        if ($isSingle) {
            $image = tt5_get_cover($archive, $options);
        }
        if ($image === '') {
            $image = tt5_safe_url($options->defaultOgImage ?? '');
        }
        $enableAutoOg = !isset($options->enableAutoOgImage) || (string)$options->enableAutoOgImage !== '0';
        if ($image === '' && $enableAutoOg && !($isSingle && $archive->hidden)) {
            if ($isSingle && (int)$archive->cid > 0) {
                $image = tt5_build_og_url((string)(int)$archive->cid, $options);
                $isAutoOgImage = true;
            } elseif ($isIndex) {
                $image = tt5_build_og_url('home', $options);
                $isAutoOgImage = true;
            }
        }
        if ($image === '') {
            $image = tt5_safe_url($options->logoUrl ?? '');
        }
        if ($image !== '' && strpos($image, '/') === 0) {
            $image = rtrim((string)$options->siteUrl, '/') . $image;
        }

        $ogType = $isPost ? 'article' : 'website';
        $cardType = $image !== '' ? 'summary_large_image' : 'summary';

        // Typecho outputs <link rel="canonical"> automatically only for single && !index
        if (!($isSingle && !$isIndex) && $url !== '') {
            echo '<link rel="canonical" href="' . tt5_escape($url) . '">' . "\n";
        }

        echo '<meta property="og:type" content="' . tt5_escape($ogType) . '">' . "\n";
        echo '<meta property="og:locale" content="zh_CN">' . "\n";
        echo '<meta property="og:site_name" content="' . tt5_escape($siteTitle) . '">' . "\n";
        echo '<meta property="og:title" content="' . tt5_escape($title) . '">' . "\n";
        if ($desc !== '') {
            echo '<meta property="og:description" content="' . tt5_escape($desc) . '">' . "\n";
        }
        if ($url !== '') {
            echo '<meta property="og:url" content="' . tt5_escape($url) . '">' . "\n";
        }
        if ($image !== '') {
            echo '<meta property="og:image" content="' . tt5_escape($image) . '">' . "\n";
            if ($isAutoOgImage) {
                echo '<meta property="og:image:width" content="1200">' . "\n";
                echo '<meta property="og:image:height" content="630">' . "\n";
            }
        }

        $author = $archive->author;
        $authorName = ($author && $author->screenName) ? (string)$author->screenName : '';
        $modified = $archive->modified;

        if ($isPost) {
            echo '<meta property="article:published_time" content="' . date('c', (int)$archive->created) . '">' . "\n";
            if ($modified) {
                echo '<meta property="article:modified_time" content="' . date('c', (int)$modified) . '">' . "\n";
            }
            if ($authorName !== '') {
                echo '<meta property="article:author" content="' . tt5_escape($authorName) . '">' . "\n";
            }
        }

        echo '<meta name="twitter:card" content="' . tt5_escape($cardType) . '">' . "\n";
        echo '<meta name="twitter:title" content="' . tt5_escape($title) . '">' . "\n";
        if ($desc !== '') {
            echo '<meta name="twitter:description" content="' . tt5_escape($desc) . '">' . "\n";
        }
        if ($image !== '') {
            echo '<meta name="twitter:image" content="' . tt5_escape($image) . '">' . "\n";
        }

        $jsonLd = null;
        if ($isPost) {
            $jsonLd = [
                '@context'         => 'https://schema.org',
                '@type'            => 'BlogPosting',
                'headline'         => $title,
                'url'              => $url,
                'datePublished'    => date('c', (int)$archive->created),
                'dateModified'     => date('c', (int)($modified ?: $archive->created)),
                'mainEntityOfPage' => [
                    '@type' => 'WebPage',
                    '@id'   => $url,
                ],
                'publisher'        => [
                    '@type' => 'Organization',
                    'name'  => $siteTitle,
                ],
            ];
            if ($desc !== '') {
                $jsonLd['description'] = $desc;
            }
            if ($image !== '') {
                $jsonLd['image'] = [$image];
            }
            if ($authorName !== '') {
                $jsonLd['author'] = [
                    '@type' => 'Person',
                    'name'  => $authorName,
                ];
            }
        } elseif ($isIndex) {
            $jsonLd = [
                '@context' => 'https://schema.org',
                '@type'    => 'WebSite',
                'name'     => $siteTitle,
                'url'      => (string)$options->siteUrl,
            ];
            if ($desc !== '') {
                $jsonLd['description'] = $desc;
            }
        }

        if ($jsonLd !== null) {
            $encoded = json_encode(
                $jsonLd,
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP
            );
            if ($encoded !== false) {
                echo '<script type="application/ld+json">' . $encoded . '</script>' . "\n";
            }
        }
    }
}

if (!function_exists('tt5_parse_friend_links')) {
    /**
     * Parse friend link lines ("Name|URL|Description|AvatarURL") into sanitized items.
     *
     * @param string|null $raw
     * @return array<int, array{name: string, url: string, desc: string, avatar: string}>
     */
    function tt5_parse_friend_links(?string $raw): array
    {
        $raw = trim((string)$raw);
        if ($raw === '') {
            return [];
        }

        $items = [];
        $lines = preg_split('/\r\n|\r|\n/', $raw);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || strpos($line, '|') === false) {
                continue;
            }
            [$name, $url, $desc, $avatar] = array_pad(explode('|', $line, 4), 4, '');
            $name = trim($name);
            $safeUrl = tt5_safe_url($url);
            if ($name === '' || $safeUrl === '') {
                continue;
            }
            $items[] = [
                'name'   => $name,
                'url'    => $safeUrl,
                'desc'   => trim($desc),
                'avatar' => tt5_safe_url($avatar),
            ];
        }

        return $items;
    }
}

if (!function_exists('tt5_first_char')) {
    /**
     * Return first character for link card monogram badge.
     *
     * @param string $text
     * @return string
     */
    function tt5_first_char(string $text): string
    {
        $text = trim($text);
        if ($text === '') {
            return '?';
        }
        $ch = function_exists('mb_substr') ? mb_substr($text, 0, 1, 'UTF-8') : substr($text, 0, 1);
        return function_exists('mb_strtoupper') ? mb_strtoupper($ch, 'UTF-8') : strtoupper($ch);
    }
}

if (!function_exists('tt5_enhance_images')) {
    /**
     * Inject native lazy-loading and async decoding attributes onto rendered HTML images.
     *
     * @param string $html
     * @param bool $skipFirst
     * @return string
     */
    function tt5_enhance_images(string $html, bool $skipFirst = false): string
    {
        if ($html === '' || stripos($html, '<img') === false) {
            return $html;
        }

        $imgIndex = 0;
        $result = preg_replace_callback(
            '/<img\b[^>]*>/is',
            static function (array $match) use (&$imgIndex, $skipFirst): string {
                $tag = $match[0];
                $isEmoji = (bool)preg_match('/\bclass\s*=\s*(["\'])[^"\']*\bemoji\b[^"\']*\1/i', $tag);
                $hasLoading = (bool)preg_match('/\bloading\s*=/i', $tag);
                $hasDecoding = (bool)preg_match('/\bdecoding\s*=/i', $tag);

                $attrs = '';
                if (!$isEmoji) {
                    if (!$hasLoading && (!$skipFirst || $imgIndex > 0)) {
                        $attrs .= ' loading="lazy"';
                    }
                    $imgIndex++;
                }
                if (!$hasDecoding) {
                    $attrs .= ' decoding="async"';
                }

                if ($attrs === '') {
                    return $tag;
                }

                $selfClosing = substr($tag, -2) === '/>';
                $head = rtrim(substr($tag, 0, $selfClosing ? -2 : -1));
                return $head . $attrs . ($selfClosing ? ' />' : '>');
            },
            $html
        );

        return $result !== null ? $result : $html;
    }
}

if (!function_exists('tt5_render_content')) {
    /**
     * Output Typecho entry content with image lazy-loading attributes injected.
     *
     * @param \Widget\Archive $archive
     * @param string|null $more
     * @param bool $skipFirstImage
     * @return void
     */
    function tt5_render_content($archive, ?string $more = null, bool $skipFirstImage = false): void
    {
        ob_start();
        if ($more !== null) {
            $archive->content($more);
        } else {
            $archive->content();
        }
        $html = (string)ob_get_clean();
        echo tt5_enhance_images($html, $skipFirstImage);
    }
}

if (!function_exists('tt5_get_reading_stats')) {
    /**
     * Estimate bilingual (CJK + Latin) word count and reading duration in minutes.
     * Returns zeros for password-protected entries.
     *
     * @param \Widget\Archive $archive
     * @return array{words: int, minutes: int}
     */
    function tt5_get_reading_stats($archive): array
    {
        if ($archive->hidden) {
            return ['words' => 0, 'minutes' => 0];
        }

        $html = (string)$archive->content;
        if ($html === '') {
            return ['words' => 0, 'minutes' => 0];
        }

        $cleaned = (string)preg_replace('#<(script|style)\b[^>]*>.*?</\1>#is', ' ', $html);
        $text = html_entity_decode(strip_tags($cleaned), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $cjkPattern = '/[\x{4E00}-\x{9FFF}\x{3400}-\x{4DBF}\x{F900}-\x{FAFF}\x{3040}-\x{30FF}\x{AC00}-\x{D7AF}]/u';
        $cjkCount = (int)preg_match_all($cjkPattern, $text);
        $latinText = (string)preg_replace($cjkPattern, ' ', $text);
        $latinCount = (int)preg_match_all('/[A-Za-z0-9]+(?:[\'’_-][A-Za-z0-9]+)*/u', $latinText);

        $words = $cjkCount + $latinCount;
        if ($words <= 0) {
            return ['words' => 0, 'minutes' => 0];
        }

        $minutes = max(1, (int)ceil(($cjkCount / 350) + ($latinCount / 200)));
        return [
            'words'   => $words,
            'minutes' => $minutes,
        ];
    }
}

if (!function_exists('tt5_comment_author_map')) {
    /**
     * Store or look up comment author name by comment coid for @reply badges.
     *
     * @param int $coid
     * @param string|null $author
     * @return string|null
     */
    function tt5_comment_author_map(int $coid, ?string $author = null): ?string
    {
        static $map = [];
        if ($coid <= 0) {
            return null;
        }
        if ($author !== null) {
            $map[$coid] = $author;
            return $author;
        }
        if (array_key_exists($coid, $map)) {
            return $map[$coid];
        }
        try {
            $db = \Typecho\Db::get();
            $row = $db->fetchRow(
                $db->select('author')->from('table.comments')->where('coid = ?', $coid)->limit(1)
            );
            $map[$coid] = ($row && !empty($row['author'])) ? (string)$row['author'] : null;
        } catch (\Throwable $e) {
            $map[$coid] = null;
        }
        return $map[$coid];
    }
}

if (!function_exists('threadedComments')) {
    /**
     * Typecho threaded comments callback matching Twenty Twenty-Five's comment layout.
     *
     * @param \Widget\Comments\Archive $comments
     * @param \Typecho\Config $options
     * @return void
     */
    function threadedComments($comments, $options)
    {
        $coid = (int)$comments->coid;
        $authorName = (string)$comments->author;
        tt5_comment_author_map($coid, $authorName);

        $parentId = (int)($comments->parent ?? 0);
        $parentAuthor = $parentId > 0 ? tt5_comment_author_map($parentId) : null;

        $commentClass = 'tt5-comment';
        if ($comments->authorId) {
            if ($comments->authorId == $comments->ownerId) {
                $commentClass .= ' comment-by-author';
            } else {
                $commentClass .= ' comment-by-user';
            }
        }
        if ($comments->levels > 0) {
            $commentClass .= ' comment-child';
        } else {
            $commentClass .= ' comment-parent';
        }
        ?>
        <li itemscope itemtype="http://schema.org/UserComments" id="<?php $comments->theId(); ?>" class="<?php echo $commentClass; ?>" data-comment-author="<?php echo tt5_escape($authorName); ?>">
            <div class="tt5-comment__inner">
                <div class="tt5-comment__avatar" itemprop="image">
                    <?php tt5_render_comment_avatar($comments, $options); ?>
                </div>
                <div class="tt5-comment__body">
                    <div class="tt5-comment__meta">
                        <div class="tt5-comment__date">
                            <a href="<?php $comments->permalink(); ?>">
                                <time itemprop="commentTime" datetime="<?php $comments->date('c'); ?>"><?php $comments->date($options->dateFormat); ?></time>
                            </a>
                        </div>
                        <div class="tt5-comment__author" itemprop="creator" itemscope itemtype="http://schema.org/Person">
                            <cite class="fn" itemprop="name"><?php $comments->author(); ?></cite>
                            <?php if ($comments->authorId && $comments->authorId == $comments->ownerId): ?>
                                <span class="tt5-comment__badge"><?php _e('作者'); ?></span>
                            <?php endif; ?>
                            <?php if ('approved' !== $comments->status): ?>
                                <em class="tt5-comment__moderation"><?php _e('您的评论正在等待审核'); ?></em>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if ($parentAuthor !== null && $parentAuthor !== ''): ?>
                        <div class="tt5-comment__reply-to">
                            <a href="#comment-<?php echo $parentId; ?>">@<?php echo tt5_escape($parentAuthor); ?></a>
                        </div>
                    <?php endif; ?>
                    <div class="tt5-comment__content" itemprop="commentText">
                        <?php $comments->content(); ?>
                    </div>
                    <div class="tt5-comment__actions">
                        <span class="comment-reply"><?php $comments->reply($options->replyWord ?? _t('回复')); ?></span>
                    </div>
                </div>
            </div>
            <?php if ($comments->children): ?>
                <div class="tt5-comment__children">
                    <?php $comments->threadedComments(); ?>
                </div>
            <?php endif; ?>
        </li>
        <?php
    }
}
