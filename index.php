<?php
/**
 * 复刻 WordPress 默认主题 Twenty Twenty-Five（2025），支持 9 套官方配色与字体变体、3 种博客布局及完整 Typecho 特性。
 *
 * @package Twenty Twenty-Five
 * @author Typecho Port
 * @version 1.0.2
 * @link https://github.com/Yunyue-769/typecho-theme-twentytwentyfive
 */

if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');

$blogHeading = isset($this->options->blogHeading) ? trim((string)$this->options->blogHeading) : 'Blog';
$layout = tt5_get_blog_layout($this->options);
$headingContainer = ($layout === 'list') ? 'tt5-constrained' : 'tt5-alignwide';
?>

<?php if ($blogHeading !== ''): ?>
    <div class="<?php echo $headingContainer; ?> tt5-page-heading">
        <h1><?php echo tt5_escape($blogHeading); ?></h1>
    </div>
<?php endif; ?>

<?php $this->need('components/post-loop.php'); ?>

<?php $this->need('footer.php'); ?>
