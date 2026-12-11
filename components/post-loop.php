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
        <?php $photoIndex = 0; ?>
        <div class="tt5-alignwide tt5-photo-grid">
            <?php while ($this->next()): ?>
                <?php $cover = tt5_get_cover($this, $this->options); ?>
                <article class="tt5-photo-card" itemscope itemtype="http://schema.org/BlogPosting">
                    <a class="tt5-photo-card__link" href="<?php $this->permalink(); ?>" aria-label="<?php echo tt5_escape($this->title); ?>">
                        <?php if ($cover !== ''): ?>
                            <img class="tt5-photo-card__img" src="<?php echo tt5_escape($cover); ?>" alt="<?php echo tt5_escape($this->title); ?>"<?php if ($photoIndex >= 3): ?> loading="lazy"<?php endif; ?> decoding="async">
                        <?php else: ?>
                            <div class="tt5-photo-card__fallback">
                                <span class="tt5-photo-card__fallback-title" itemprop="name headline"><?php $this->title(); ?></span>
                                <span class="tt5-photo-card__fallback-date"><time datetime="<?php $this->date('c'); ?>" itemprop="datePublished"><?php $this->date(); ?></time></span>
                            </div>
                        <?php endif; ?>
                    </a>
                </article>
                <?php $photoIndex++; ?>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <?php $listIndex = 0; ?>
        <div class="tt5-post-list">
            <?php while ($this->next()): ?>
                <?php $format = $this->hidden ? 'standard' : tt5_get_post_format($this); ?>
                <?php if ($format === 'link'): ?>
                    <?php $linkTarget = tt5_get_format_link($this); ?>
                    <article class="tt5-constrained tt5-post-list__item tt5-post-list__item--format" itemscope itemtype="http://schema.org/BlogPosting">
                        <div class="tt5-format-card tt5-format-card--link">
                            <div class="tt5-format-card__head">
                                <span class="tt5-format-badge"><?php _e('收藏链接'); ?></span>
                                <a class="tt5-format-card__date" href="<?php $this->permalink(); ?>">
                                    <time datetime="<?php $this->date('c'); ?>" itemprop="datePublished"><?php $this->date(); ?></time>
                                </a>
                            </div>
                            <h2 class="tt5-format-card__title" itemprop="name headline">
                                <?php if ($linkTarget !== ''): ?>
                                    <a itemprop="url" href="<?php echo tt5_escape($linkTarget); ?>" target="_blank" rel="noopener noreferrer"><?php $this->title(); ?></a>
                                <?php else: ?>
                                    <a itemprop="url" href="<?php $this->permalink(); ?>"><?php $this->title(); ?></a>
                                <?php endif; ?>
                            </h2>
                            <div class="tt5-format-card__excerpt" itemprop="articleBody">
                                <p><?php $this->excerpt(140, '...'); ?></p>
                            </div>
                            <div class="tt5-format-card__foot">
                                <?php if ($linkTarget !== ''): ?>
                                    <a class="tt5-format-card__ext" href="<?php echo tt5_escape($linkTarget); ?>" target="_blank" rel="noopener noreferrer"><?php echo tt5_escape($linkTarget); ?> ↗</a>
                                <?php endif; ?>
                                <a class="tt5-format-card__detail" href="<?php $this->permalink(); ?>"><?php _e('详情与评论'); ?> &rarr;</a>
                            </div>
                        </div>
                    </article>
                <?php elseif ($format === 'quote'): ?>
                    <article class="tt5-constrained tt5-post-list__item tt5-post-list__item--format" itemscope itemtype="http://schema.org/BlogPosting">
                        <div class="tt5-format-card tt5-format-card--quote">
                            <div class="tt5-format-card__head">
                                <span class="tt5-format-badge"><?php _e('短句摘录'); ?></span>
                                <a class="tt5-format-card__date" href="<?php $this->permalink(); ?>">
                                    <time datetime="<?php $this->date('c'); ?>" itemprop="datePublished"><?php $this->date(); ?></time>
                                </a>
                            </div>
                            <div class="tt5-format-quote__body" itemprop="articleBody">
                                <?php tt5_render_content($this, _t('阅读全文'), $listIndex === 0); ?>
                            </div>
                            <div class="tt5-format-card__foot">
                                <a class="tt5-format-quote__cite" itemprop="url" href="<?php $this->permalink(); ?>">&mdash; <?php $this->title(); ?></a>
                            </div>
                        </div>
                    </article>
                <?php elseif ($format === 'aside'): ?>
                    <article class="tt5-constrained tt5-post-list__item tt5-post-list__item--format" itemscope itemtype="http://schema.org/BlogPosting">
                        <div class="tt5-format-card tt5-format-card--aside">
                            <div class="tt5-format-card__head">
                                <span class="tt5-format-badge"><?php _e('随手记'); ?></span>
                                <a class="tt5-format-card__date" href="<?php $this->permalink(); ?>">
                                    <time datetime="<?php $this->date('c'); ?>" itemprop="datePublished"><?php $this->date(); ?></time>
                                </a>
                            </div>
                            <div class="tt5-entry-content tt5-format-aside__body" itemprop="articleBody">
                                <?php tt5_render_content($this, _t('阅读全文'), $listIndex === 0); ?>
                            </div>
                            <div class="tt5-format-card__foot">
                                <a class="tt5-format-card__detail" itemprop="url" href="<?php $this->permalink(); ?>"><?php $this->title(); ?> &rarr;</a>
                            </div>
                        </div>
                    </article>
                <?php else: ?>
                    <?php $cover = tt5_get_cover($this, $this->options); ?>
                    <article class="tt5-constrained tt5-post-list__item" itemscope itemtype="http://schema.org/BlogPosting">
                        <?php if ($cover !== ''): ?>
                            <figure class="tt5-post-cover">
                                <a href="<?php $this->permalink(); ?>" tabindex="-1">
                                    <img src="<?php echo tt5_escape($cover); ?>" alt="<?php echo tt5_escape($this->title); ?>"<?php if ($listIndex > 0): ?> loading="lazy"<?php endif; ?> decoding="async">
                                </a>
                            </figure>
                        <?php endif; ?>

                        <h2 class="tt5-post-list__title" itemprop="name headline">
                            <a itemprop="url" href="<?php $this->permalink(); ?>"><?php $this->title(); ?></a>
                        </h2>

                        <div class="tt5-post-list__excerpt" itemprop="articleBody">
                            <?php if ($this->hidden): ?>
                                <?php tt5_render_content($this, null, $listIndex === 0 && $cover === ''); ?>
                            <?php elseif ($displayMode === 'more'): ?>
                                <?php tt5_render_content($this, _t('阅读剩余部分'), $listIndex === 0 && $cover === ''); ?>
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
                <?php endif; ?>
                <?php $listIndex++; ?>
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
