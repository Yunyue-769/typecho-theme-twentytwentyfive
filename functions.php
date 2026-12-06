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
                'default'   => _t('Default（默认白底 · Manrope）'),
                'evening'   => _t('Evening（深炭黑底 · 暗夜模式）'),
                'noon'      => _t('Noon（暖象牙白 · 衬线阅读）'),
                'dusk'      => _t('Dusk（冷浅灰 · Fira Code + 衬线标题）'),
                'afternoon' => _t('Afternoon（鼠尾草绿 · 复古报刊）'),
                'twilight'  => _t('Twilight（纯黑高对比 · 蓝橙点缀）'),
                'morning'   => _t('Morning（暖石灰 · 学院风）'),
                'sunrise'   => _t('Sunrise（勃艮第酒红 · 典雅编辑部）'),
                'midnight'  => _t('Midnight（深紫罗兰 · 霓虹薄荷绿）'),
            ],
            'default',
            _t('配色与字体风格变体 (Style Variation)'),
            _t('复刻 WordPress Twenty Twenty-Five 官方内置的 9 套配色与排版预设。')
        );
        $form->addInput($styleVariation);

        $autoDarkMode = new \Typecho\Widget\Helper\Form\Element\Radio(
            'autoDarkMode',
            [
                '0' => _t('关闭（始终使用所选风格）'),
                '1' => _t('开启（仅在 Default 风格下跟随系统深色模式切换为 Evening）'),
            ],
            '0',
            _t('自动深色模式'),
            _t('启用后，当访客操作系统处于深色模式且当前主题风格为 Default 时，自动应用 Evening 深色配色。')
        );
        $form->addInput($autoDarkMode);

        $blogLayout = new \Typecho\Widget\Helper\Form\Element\Radio(
            'blogLayout',
            [
                'list'  => _t('标准单栏博客 (List)'),
                'text'  => _t('纯文字极简列表 (Text-only)'),
                'photo' => _t('三栏摄影画廊 (Photo Blog)'),
            ],
            'list',
            _t('首页与归档文章列表样式'),
            _t('对应 Twenty Twenty-Five 的三种官方博客模板布局。')
        );
        $form->addInput($blogLayout);

        $headerStyle = new \Typecho\Widget\Helper\Form\Element\Radio(
            'headerStyle',
            [
                'default' => _t('标准页眉（简洁单行导航）'),
                'large'   => _t('大标题页眉（Large Title + 底部分割线）'),
            ],
            'default',
            _t('页眉布局样式'),
            _t('可在经典单行页眉与大号站点标题页眉之间切换。')
        );
        $form->addInput($headerStyle);

        $blogHeading = new \Typecho\Widget\Helper\Form\Element\Text(
            'blogHeading',
            null,
            'Blog',
            _t('首页顶部主标题'),
            _t('显示在首页文章列表上方的主标题（默认 "Blog"），留空则不显示。')
        );
        $form->addInput($blogHeading);

        $postDisplayMode = new \Typecho\Widget\Helper\Form\Element\Radio(
            'postDisplayMode',
            [
                'excerpt' => _t('自动摘要模式（约 180 字）'),
                'more'    => _t('全文 / <!--more--> 截断模式'),
            ],
            'excerpt',
            _t('标准列表文章内容展示方式'),
            _t('仅在“标准单栏博客”模式下生效。')
        );
        $form->addInput($postDisplayMode);

        $logoUrl = new \Typecho\Widget\Helper\Form\Element\Text(
            'logoUrl',
            null,
            '',
            _t('站点 LOGO 图片地址'),
            _t('可选，填入 http(s):// 或 / 开头的图片 URL，留空则显示纯文字站点标题。')
        );
        $form->addInput($logoUrl->addRule('url', _t('请填写一个合法的 URL 地址')));

        $showHeaderSearch = new \Typecho\Widget\Helper\Form\Element\Radio(
            'showHeaderSearch',
            [
                '1' => _t('显示'),
                '0' => _t('隐藏'),
            ],
            '1',
            _t('页眉搜索按钮'),
            _t('是否在顶部导航栏右侧显示可展开的胶囊搜索框触发按钮。')
        );
        $form->addInput($showHeaderSearch);

        $autoExtractCover = new \Typecho\Widget\Helper\Form\Element\Radio(
            'autoExtractCover',
            [
                '1' => _t('开启（优先读取文章 cover 字段，其次自动提取正文首图或附件图片）'),
                '0' => _t('仅使用文章自定义字段 cover'),
            ],
            '1',
            _t('自动提取文章特色图片'),
            _t('若不希望在正文中重复显示首图或不需要自动封面，可在此关闭。')
        );
        $form->addInput($autoExtractCover);

        $footerNavLinks = new \Typecho\Widget\Helper\Form\Element\Textarea(
            'footerNavLinks',
            null,
            '',
            _t('页脚自定义链接'),
            _t('每行一条，格式为：链接文字|链接地址（例如：关于|/about.html）。留空则自动显示站点分类、归档与订阅链接。')
        );
        $form->addInput($footerNavLinks);

        $icpCode = new \Typecho\Widget\Helper\Form\Element\Text(
            'icpCode',
            null,
            '',
            _t('页脚补充信息 / 备案号'),
            _t('可选，显示在页脚左下角版权声明旁。')
        );
        $form->addInput($icpCode);

        $customCss = new \Typecho\Widget\Helper\Form\Element\Textarea(
            'customCss',
            null,
            '',
            _t('自定义 CSS'),
            _t('可选，直接注入到页面 &lt;head&gt; 中的自定义样式代码，无需包含 &lt;style&gt; 标签。')
        );
        $form->addInput($customCss);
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
        $cover = new \Typecho\Widget\Helper\Form\Element\Text(
            'cover',
            null,
            null,
            _t('特色图片 (Featured Image)'),
            _t('输入封面图片 URL（http://、https:// 或 / 开头）。留空将按主题设置自动提取首图；填写 none 可强制隐藏本文封面。')
        );
        $layout->addItem($cover);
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
     * @return string
     */
    function tt5_get_body_classes($archive): string
    {
        $options = $archive->options;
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
    function tt5_get_cover($archive, $options): string
    {
        if (!empty($archive->hidden)) {
            return '';
        }

        if (isset($archive->fields) && isset($archive->fields->cover)) {
            $fieldCover = trim((string)$archive->fields->cover);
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
                    if (!empty($attach->attachment->isImage) && !empty($attach->attachment->url)) {
                        $safeAttach = tt5_safe_url((string)$attach->attachment->url);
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
        <li itemscope itemtype="http://schema.org/UserComments" id="<?php $comments->theId(); ?>" class="<?php echo $commentClass; ?>">
            <div class="tt5-comment__inner">
                <div class="tt5-comment__avatar" itemprop="image">
                    <?php $comments->gravatar(
                        (int)($options->avatarSize ?? 50),
                        $options->defaultAvatar ?? null,
                        (bool)($options->avatarHighRes ?? true)
                    ); ?>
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
