<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php
$currentCid = $this->is('post') ? (int)$this->cid : 0;
\Widget\Contents\Post\Recent::alloc('pageSize=5')->to($recentPosts);
?>
<?php if ($recentPosts->have()): ?>
    <section class="tt5-alignwide tt5-more-posts" aria-label="<?php _e('更多文章'); ?>">
        <h2 class="tt5-more-posts__heading"><?php _e('更多文章'); ?></h2>
        <div class="tt5-text-loop">
            <?php
            $shown = 0;
            while ($recentPosts->next()):
                if ($currentCid > 0 && (int)$recentPosts->cid === $currentCid) {
                    continue;
                }
                if ($shown >= 4) {
                    break;
                }
                $shown++;
            ?>
                <article class="tt5-text-row">
                    <h3 class="tt5-text-row__title">
                        <a href="<?php $recentPosts->permalink(); ?>"><?php $recentPosts->title(); ?></a>
                    </h3>
                    <div class="tt5-text-row__date">
                        <a href="<?php $recentPosts->permalink(); ?>">
                            <time datetime="<?php $recentPosts->date('c'); ?>"><?php $recentPosts->date(); ?></time>
                        </a>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
    </section>
<?php endif; ?>
