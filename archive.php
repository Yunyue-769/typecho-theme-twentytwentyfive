<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php
$this->need('header.php');
$layout = tt5_get_blog_layout($this->options);
$headingContainer = ($layout === 'list') ? 'tt5-constrained' : 'tt5-alignwide';
$termDesc = ($this->is('category') || $this->is('tag')) ? trim((string)$this->getDescription()) : '';
?>

<div class="<?php echo $headingContainer; ?> tt5-page-heading">
    <h1><?php $this->archiveTitle([
            'category' => _t('分类：%s'),
            'search'   => _t('搜索结果：%s'),
            'tag'      => _t('标签：%s'),
            'author'   => _t('作者：%s'),
            'date'     => _t('归档：%s')
        ], '', ''); ?></h1>

    <?php if ($termDesc !== ''): ?>
        <div class="tt5-archive-description">
            <p><?php echo tt5_escape($termDesc); ?></p>
        </div>
    <?php endif; ?>

    <?php if ($this->is('search')): ?>
        <div class="tt5-search-header">
            <?php
            $tt5SearchId = 'tt5-archive-search-input';
            include __DIR__ . '/components/search-form.php';
            ?>
        </div>
    <?php endif; ?>
</div>

<?php $this->need('components/post-loop.php'); ?>

<?php if ($this->is('search')): ?>
    <?php $this->need('components/more-posts.php'); ?>
<?php endif; ?>

<?php $this->need('footer.php'); ?>
