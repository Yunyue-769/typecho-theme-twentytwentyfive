<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php
$this->need('header.php');
$cover = tt5_get_cover($this, $this->options);
$postFormat = $this->hidden ? 'standard' : tt5_get_post_format($this);
$formatLabel = tt5_get_post_format_label($postFormat);
$formatLink = ($postFormat === 'link') ? tt5_get_format_link($this) : '';
$readingStats = tt5_get_reading_stats($this);
?>

<article class="tt5-constrained tt5-single-article" itemscope itemtype="http://schema.org/BlogPosting">
    <h1 class="tt5-single-title" itemprop="name headline"><?php $this->title(); ?></h1>

    <?php if ($cover !== ''): ?>
        <figure class="tt5-single-cover">
            <img src="<?php echo tt5_escape($cover); ?>" alt="<?php echo tt5_escape($this->title); ?>" decoding="async">
        </figure>
    <?php endif; ?>

    <div class="tt5-written-by">
        <?php if ($formatLabel !== ''): ?>
            <span class="tt5-format-badge"><?php echo tt5_escape($formatLabel); ?></span>
        <?php endif; ?>
        <span><?php _e('由'); ?></span>
        <a itemprop="author" href="<?php $this->author->permalink(); ?>" rel="author"><?php $this->author(); ?></a>
        <?php $tt5Categories = $this->categories; ?>
        <?php if (!empty($tt5Categories)): ?>
            <span><?php _e('发布于'); ?></span>
            <span><?php $this->category('、'); ?></span>
        <?php endif; ?>
        <span aria-hidden="true">&middot;</span>
        <time datetime="<?php $this->date('c'); ?>" itemprop="datePublished"><?php $this->date(); ?></time>
        <?php if ($readingStats['words'] > 0): ?>
            <span aria-hidden="true">&middot;</span>
            <span class="tt5-reading-stats"><?php echo tt5_escape(sprintf(_t('约 %s 字 · %d 分钟读完'), number_format($readingStats['words']), $readingStats['minutes'])); ?></span>
        <?php endif; ?>
    </div>

    <?php if ($formatLink !== ''): ?>
        <div class="tt5-format-card tt5-format-card--link tt5-format-card--inline">
            <span class="tt5-format-badge"><?php _e('收藏链接'); ?></span>
            <a class="tt5-format-card__ext" href="<?php echo tt5_escape($formatLink); ?>" target="_blank" rel="noopener noreferrer"><?php echo tt5_escape($formatLink); ?> ↗</a>
        </div>
    <?php endif; ?>

    <div class="tt5-entry-content" itemprop="articleBody">
        <?php tt5_render_content($this, null, $cover === ''); ?>
    </div>

    <?php $tt5Tags = $this->tags; ?>
    <?php if (!empty($tt5Tags)): ?>
        <div class="tt5-post-tags" itemprop="keywords" aria-label="<?php _e('文章标签'); ?>">
            <?php $this->tags('', true, ''); ?>
        </div>
    <?php endif; ?>
</article>

<div class="tt5-alignwide tt5-post-nav-wrap">
    <nav class="tt5-post-nav" aria-label="<?php _e('文章导航'); ?>">
        <div class="tt5-post-nav__prev"><?php $this->thePrev('← %s', ''); ?></div>
        <div class="tt5-post-nav__next"><?php $this->theNext('%s →', ''); ?></div>
    </nav>
</div>

<div class="tt5-constrained">
    <?php $this->need('comments.php'); ?>
</div>

<?php $this->need('components/more-posts.php'); ?>

<?php $this->need('footer.php'); ?>
