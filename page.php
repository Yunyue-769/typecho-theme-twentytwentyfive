<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php $this->need('header.php'); ?>
<?php $cover = tt5_get_cover($this, $this->options); ?>

<article class="tt5-constrained tt5-single-article" itemscope itemtype="http://schema.org/Article">
    <?php if ($cover !== ''): ?>
        <figure class="tt5-single-cover">
            <img src="<?php echo tt5_escape($cover); ?>" alt="<?php echo tt5_escape($this->title); ?>" decoding="async">
        </figure>
    <?php endif; ?>

    <h1 class="tt5-single-title" itemprop="name headline"><?php $this->title(); ?></h1>

    <div class="tt5-entry-content" itemprop="articleBody">
        <?php tt5_render_content($this, null, $cover === ''); ?>
    </div>
</article>

<?php if ($this->allow('comment') || $this->commentsNum > 0): ?>
    <div class="tt5-constrained">
        <?php $this->need('comments.php'); ?>
    </div>
<?php endif; ?>

<?php $this->need('footer.php'); ?>
