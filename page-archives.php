<?php
/**
 * 归档页面
 *
 * @package custom
 */
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');
?>

<article class="tt5-alignwide tt5-single-article">
    <h1 class="tt5-single-title"><?php $this->title(); ?></h1>

    <?php if (trim((string)$this->content) !== ''): ?>
        <div class="tt5-entry-content">
            <?php tt5_render_content($this, null, true); ?>
        </div>
    <?php endif; ?>

    <section class="tt5-archives-section" aria-label="<?php _e('文章分类'); ?>">
        <h2><?php _e('分类'); ?></h2>
        <ul class="tt5-chip-list">
            <?php \Widget\Metas\Category\Rows::alloc()->to($cats); ?>
            <?php while ($cats->next()): ?>
                <li>
                    <a href="<?php $cats->permalink(); ?>"><?php $cats->name(); ?> (<?php $cats->count(); ?>)</a>
                </li>
            <?php endwhile; ?>
        </ul>
    </section>

    <?php \Widget\Metas\Tag\Cloud::alloc('sort=count&desc=1&limit=40')->to($tags); ?>
    <?php if ($tags->have()): ?>
        <section class="tt5-archives-section" aria-label="<?php _e('热门标签'); ?>">
            <h2><?php _e('标签'); ?></h2>
            <ul class="tt5-chip-list">
                <?php while ($tags->next()): ?>
                    <li>
                        <a href="<?php $tags->permalink(); ?>"><?php $tags->name(); ?> (<?php $tags->count(); ?>)</a>
                    </li>
                <?php endwhile; ?>
            </ul>
        </section>
    <?php endif; ?>

    <section class="tt5-archives-section" aria-label="<?php _e('按年份归档'); ?>">
        <h2><?php _e('全部文章'); ?></h2>
        <?php
        \Widget\Contents\Post\Recent::alloc('pageSize=10000')->to($archivePosts);
        $currentYear = null;
        if ($archivePosts->have()):
            while ($archivePosts->next()):
                $year = date('Y', (int)$archivePosts->created);
                if ($year !== $currentYear):
                    if ($currentYear !== null) {
                        echo '</div>';
                    }
                    $currentYear = $year;
                    echo '<h3 class="tt5-archives-year">' . tt5_escape($year) . '</h3>';
                    echo '<div class="tt5-text-loop">';
                endif;
        ?>
                <article class="tt5-text-row">
                    <h4 class="tt5-text-row__title">
                        <a href="<?php $archivePosts->permalink(); ?>"><?php $archivePosts->title(); ?></a>
                    </h4>
                    <div class="tt5-text-row__date">
                        <time datetime="<?php $archivePosts->date('c'); ?>"><?php $archivePosts->date('m-d'); ?></time>
                    </div>
                </article>
        <?php
            endwhile;
            if ($currentYear !== null) {
                echo '</div>';
            }
        else:
        ?>
            <p class="tt5-no-results"><?php _e('暂无已发布的文章。'); ?></p>
        <?php endif; ?>
    </section>
</article>

<?php $this->need('footer.php'); ?>
