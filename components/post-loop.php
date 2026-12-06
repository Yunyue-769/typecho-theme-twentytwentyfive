<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php
$layout = tt5_get_blog_layout($this->options);
$displayMode = isset($this->options->postDisplayMode) ? (string)$this->options->postDisplayMode : 'excerpt';
?>

<?php if ($this->have()): ?>
    <?php if ($layout === 'text'): ?>
        <div class="tt5-alignwide tt5-text-loop">
            <?php while ($this->next()): ?>
                <article class="tt5-text-row" itemscope itemtype="http://schema.org/BlogPosting">
                    <h2 class="tt5-text-row__title" itemprop="name headline">
                        <a itemprop="url" href="<?php $this->permalink(); ?>"><?php $this->title(); ?></a>
                    </h2>
                    <div class="tt5-text-row__date">
                        <a href="<?php $this->permalink(); ?>">
                            <time datetime="<?php $this->date('c'); ?>" itemprop="datePublished"><?php $this->date(); ?></time>
                        </a>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
    <?php elseif ($layout === 'photo'): ?>
        <div class="tt5-alignwide tt5-photo-grid">
            <?php while ($this->next()): ?>
                <?php $cover = tt5_get_cover($this, $this->options); ?>
                <article class="tt5-photo-card" itemscope itemtype="http://schema.org/BlogPosting">
                    <a class="tt5-photo-card__link" href="<?php $this->permalink(); ?>" aria-label="<?php echo tt5_escape($this->title); ?>">
                        <?php if ($cover !== ''): ?>
                            <img class="tt5-photo-card__img" src="<?php echo tt5_escape($cover); ?>" alt="<?php echo tt5_escape($this->title); ?>" loading="lazy">
                        <?php else: ?>
                            <div class="tt5-photo-card__fallback">
                                <span class="tt5-photo-card__fallback-title" itemprop="name headline"><?php $this->title(); ?></span>
                                <span class="tt5-photo-card__fallback-date"><time datetime="<?php $this->date('c'); ?>" itemprop="datePublished"><?php $this->date(); ?></time></span>
                            </div>
                        <?php endif; ?>
                    </a>
                </article>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="tt5-post-list">
            <?php while ($this->next()): ?>
                <?php $cover = tt5_get_cover($this, $this->options); ?>
                <article class="tt5-constrained tt5-post-list__item" itemscope itemtype="http://schema.org/BlogPosting">
                    <?php if ($cover !== ''): ?>
                        <figure class="tt5-post-cover">
                            <a href="<?php $this->permalink(); ?>" tabindex="-1">
                                <img src="<?php echo tt5_escape($cover); ?>" alt="<?php echo tt5_escape($this->title); ?>" loading="lazy">
                            </a>
                        </figure>
                    <?php endif; ?>

                    <h2 class="tt5-post-list__title" itemprop="name headline">
                        <a itemprop="url" href="<?php $this->permalink(); ?>"><?php $this->title(); ?></a>
                    </h2>

                    <div class="tt5-post-list__excerpt" itemprop="articleBody">
                        <?php if (!empty($this->hidden)): ?>
                            <?php $this->content(); ?>
                        <?php elseif ($displayMode === 'more'): ?>
                            <?php $this->content(_t('阅读剩余部分')); ?>
                        <?php else: ?>
                            <p><?php $this->excerpt(180, '...'); ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="tt5-post-date">
                        <a href="<?php $this->permalink(); ?>">
                            <time datetime="<?php $this->date('c'); ?>" itemprop="datePublished"><?php $this->date(); ?></time>
                        </a>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>

    <nav class="tt5-alignwide tt5-pagination" aria-label="<?php _e('文章分页'); ?>">
        <?php $this->pageNav('← ' . _t('上一页'), _t('下一页') . ' →', 2, '...'); ?>
    </nav>
<?php else: ?>
    <div class="tt5-constrained tt5-no-results">
        <p><?php _e('抱歉，没有找到相关内容。请尝试使用其他关键词搜索。'); ?></p>
    </div>
<?php endif; ?>
