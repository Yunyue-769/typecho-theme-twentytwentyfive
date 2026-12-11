<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php $this->need('header.php'); ?>

<section class="tt5-alignwide tt5-404" aria-label="<?php _e('页面未找到'); ?>">
    <div class="tt5-404__grid">
        <figure class="tt5-404__media">
            <img src="<?php $this->options->themeUrl('assets/images/404-image.webp'); ?>"
                 alt="<?php _e('山脊上的桃柘罗汉松'); ?>"
                 decoding="async">
        </figure>

        <div class="tt5-404__content">
            <h1><?php _e('页面未找到'); ?></h1>
            <p><?php _e('您查找的页面可能已被移除、更名或暂时不可用。请尝试使用下方搜索框查找站内内容。'); ?></p>
            <?php
            $tt5SearchId = 'tt5-404-search-input';
            include __DIR__ . '/components/search-form.php';
            ?>
        </div>
    </div>
</section>

<?php $this->need('footer.php'); ?>
