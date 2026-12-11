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
        if ($isSingle) {
            $image = tt5_get_cover($archive, $options);
        }
        if ($image === '') {
            $image = tt5_safe_url($options->defaultOgImage ?? '');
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
