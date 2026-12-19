<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php
$headerStyle = tt5_get_header_style($this->options);
$logoUrl = tt5_safe_url($this->options->logoUrl ?? '');
$showHeaderSearch = !isset($this->options->showHeaderSearch) || (string)$this->options->showHeaderSearch !== '0';
$enableSeoMeta = !isset($this->options->enableSeoMeta) || (string)$this->options->enableSeoMeta !== '0';
$enableSmoothNav = !isset($this->options->enableSmoothNav) || (string)$this->options->enableSmoothNav !== '0';
$customCss = tt5_render_custom_css($this->options->customCss ?? '');
\Widget\Contents\Page\Rows::alloc()->to($tt5Pages);
$tt5NavPages = [];
while ($tt5Pages->next()) {
    $tt5NavPages[] = [
        'title'     => (string)$tt5Pages->title,
        'slug'      => (string)$tt5Pages->slug,
        'permalink' => (string)$tt5Pages->permalink,
    ];
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="<?php $this->options->charset(); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php $this->archiveTitle([
            'category' => _t('分类 %s 下的文章'),
            'search'   => _t('包含关键字 %s 的文章'),
            'tag'      => _t('标签 %s 下的文章'),
            'author'   => _t('%s 发布的文章'),
            'date'     => _t('%s 的归档')
        ], '', ' - '); ?><?php $this->options->title(); ?></title>
    <script>(function(){try{var s=localStorage.getItem('tt5-color-scheme');if(s==='dark'||s==='light'){document.documentElement.setAttribute('data-tt5-scheme',s);}}catch(e){}})();</script>
    <link rel="stylesheet" href="<?php echo tt5_escape(tt5_asset_url('style.css', $this->options)); ?>">
    <?php if ($enableSeoMeta): ?>
        <?php $this->header('social=0'); ?>
        <?php tt5_render_seo_meta($this, $this->options); ?>
    <?php else: ?>
        <?php $this->header(); ?>
    <?php endif; ?>
    <?php if ($customCss !== ''): ?>
        <style id="tt5-custom-css"><?php echo $customCss; ?></style>
    <?php endif; ?>
    <?php if ($enableSmoothNav): ?>
        <style>@view-transition{navigation:auto;}</style>
        <script type="speculationrules">
        {
          "prefetch": [
            {
              "where": {
                "and": [
                  { "href_matches": "/*" },
                  { "not": { "href_matches": "/admin/*" } },
                  { "not": { "href_matches": "/*/admin/*" } },
                  { "not": { "href_matches": "/action/*" } },
                  { "not": { "href_matches": "/*/action/*" } },
                  { "not": { "href_matches": "/feed*" } },
                  { "not": { "href_matches": "/*/feed*" } },
                  { "not": { "selector_matches": "[download], [target=_blank], [data-no-prefetch]" } }
                ]
              },
              "eagerness": "moderate"
            }
          ]
        }
        </script>
    <?php endif; ?>
</head>
<body class="<?php echo tt5_escape(tt5_get_body_classes($this, $this->options)); ?>">
<a class="skip-link screen-reader-text" href="#tt5-main"><?php _e('跳至正文'); ?></a>

<div class="tt5-site-shell">
    <header class="tt5-header tt5-header--<?php echo tt5_escape($headerStyle); ?>" role="banner">
        <div class="tt5-alignwide tt5-header__inner">
            <div class="tt5-brand">
                <?php if ($logoUrl !== ''): ?>
                    <a class="tt5-site-logo" href="<?php $this->options->siteUrl(); ?>" aria-label="<?php $this->options->title(); ?>">
                        <img src="<?php echo tt5_escape($logoUrl); ?>" alt="<?php $this->options->title(); ?>">
                    </a>
                <?php endif; ?>
                <p class="tt5-site-title">
                    <a href="<?php $this->options->siteUrl(); ?>" rel="home"><?php $this->options->title(); ?></a>
                </p>
            </div>

            <div class="tt5-header__controls">
                <nav class="tt5-nav" aria-label="<?php _e('主导航'); ?>">
                    <ul class="tt5-nav__list">
                        <li>
                            <a class="tt5-nav__link<?php if ($this->is('index')): ?> is-active<?php endif; ?>"
                               href="<?php $this->options->siteUrl(); ?>"><?php _e('首页'); ?></a>
                        </li>
                        <?php foreach ($tt5NavPages as $navPage): ?>
                            <li>
                                <a class="tt5-nav__link<?php if ($this->is('page', $navPage['slug'])): ?> is-active<?php endif; ?>"
                                   href="<?php echo tt5_escape($navPage['permalink']); ?>"><?php echo tt5_escape($navPage['title']); ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </nav>

                <button type="button"
                        class="tt5-icon-btn tt5-theme-toggle"
                        data-tt5-theme-toggle
                        aria-label="<?php _e('切换深色/浅色模式'); ?>">
                    <svg class="tt5-theme-toggle__moon" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                    </svg>
                    <svg class="tt5-theme-toggle__sun" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="4"></circle>
                        <line x1="12" y1="2" x2="12" y2="4"></line>
                        <line x1="12" y1="20" x2="12" y2="22"></line>
                        <line x1="4.93" y1="4.93" x2="6.34" y2="6.34"></line>
                        <line x1="17.66" y1="17.66" x2="19.07" y2="19.07"></line>
                        <line x1="2" y1="12" x2="4" y2="12"></line>
                        <line x1="20" y1="12" x2="22" y2="12"></line>
                        <line x1="4.93" y1="19.07" x2="6.34" y2="17.66"></line>
                        <line x1="17.66" y1="6.34" x2="19.07" y2="4.93"></line>
                    </svg>
                </button>

                <?php if ($showHeaderSearch): ?>
                    <button type="button"
                            class="tt5-icon-btn"
                            data-tt5-search-toggle
                            aria-expanded="false"
                            aria-controls="tt5-header-search"
                            aria-label="<?php _e('展开搜索框'); ?>">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </button>
                <?php endif; ?>

                <button type="button"
                        class="tt5-icon-btn tt5-menu-toggle"
                        data-tt5-nav-open
                        aria-expanded="false"
                        aria-controls="tt5-mobile-drawer"
                        aria-label="<?php _e('打开导航菜单'); ?>">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <line x1="4" y1="7" x2="20" y2="7"></line>
                        <line x1="4" y1="12" x2="20" y2="12"></line>
                        <line x1="4" y1="17" x2="20" y2="17"></line>
                    </svg>
                </button>
            </div>
        </div>

        <?php if ($showHeaderSearch): ?>
            <div id="tt5-header-search" class="tt5-alignwide tt5-header-search" aria-hidden="true">
                <div class="tt5-header-search__box">
                    <?php
                    $tt5SearchId = 'tt5-header-search-input';
                    include __DIR__ . '/components/search-form.php';
                    ?>
                </div>
            </div>
        <?php endif; ?>
    </header>

    <div id="tt5-mobile-drawer" class="tt5-mobile-drawer" role="dialog" aria-modal="true" aria-hidden="true" aria-label="<?php _e('移动端导航菜单'); ?>">
        <div class="tt5-mobile-drawer__top">
            <button type="button" class="tt5-icon-btn" data-tt5-nav-close aria-label="<?php _e('关闭导航菜单'); ?>">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
        <nav aria-label="<?php _e('移动端主导航'); ?>">
            <ul class="tt5-mobile-drawer__list">
                <li>
                    <a<?php if ($this->is('index')): ?> class="is-active"<?php endif; ?> href="<?php $this->options->siteUrl(); ?>"><?php _e('首页'); ?></a>
                </li>
                <?php foreach ($tt5NavPages as $navPage): ?>
                    <li>
                        <a<?php if ($this->is('page', $navPage['slug'])): ?> class="is-active"<?php endif; ?>
                           href="<?php echo tt5_escape($navPage['permalink']); ?>"><?php echo tt5_escape($navPage['title']); ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
        <div class="tt5-mobile-drawer__search">
            <?php
            $tt5SearchId = 'tt5-mobile-search-input';
            include __DIR__ . '/components/search-form.php';
            ?>
        </div>
    </div>

    <main id="tt5-main" class="tt5-main" role="main">
