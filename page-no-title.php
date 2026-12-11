<?php
/**
 * 无标题页面
 *
 * @package custom
 */
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');
?>

<article class="tt5-constrained tt5-single-article" itemscope itemtype="http://schema.org/Article">
    <div class="tt5-entry-content" itemprop="articleBody">
        <?php tt5_render_content($this, null, true); ?>
    </div>
</article>

<?php if ($this->allow('comment') || $this->commentsNum > 0): ?>
    <div class="tt5-constrained">
        <?php $this->need('comments.php'); ?>
    </div>
<?php endif; ?>

<?php $this->need('footer.php'); ?>
