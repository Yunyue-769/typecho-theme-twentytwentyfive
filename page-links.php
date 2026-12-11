<?php
/**
 * 友情链接
 *
 * @package custom
 */
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');

$tt5Fields = $this->fields;
$rawLinks = ($tt5Fields && $tt5Fields->links !== null) ? (string)$tt5Fields->links : '';
$friendLinks = tt5_parse_friend_links($rawLinks);
?>

<article class="tt5-alignwide tt5-single-article" itemscope itemtype="http://schema.org/CollectionPage">
    <h1 class="tt5-single-title" itemprop="name headline"><?php $this->title(); ?></h1>

    <?php if (trim((string)$this->content) !== ''): ?>
        <div class="tt5-entry-content" itemprop="description">
            <?php tt5_render_content($this, null, true); ?>
        </div>
    <?php endif; ?>

    <section class="tt5-links-section" aria-label="<?php _e('友情链接列表'); ?>">
        <?php if (!empty($friendLinks)): ?>
            <div class="tt5-links-grid">
                <?php foreach ($friendLinks as $link): ?>
                    <a class="tt5-link-card"
                       href="<?php echo tt5_escape($link['url']); ?>"
                       target="_blank"
                       rel="noopener noreferrer">
                        <span class="tt5-link-card__media">
                            <?php if ($link['avatar'] !== ''): ?>
                                <img class="tt5-link-card__avatar"
                                     src="<?php echo tt5_escape($link['avatar']); ?>"
                                     alt="<?php echo tt5_escape($link['name']); ?>"
                                     loading="lazy"
                                     decoding="async">
                            <?php else: ?>
                                <span class="tt5-link-card__initial" aria-hidden="true"><?php echo tt5_escape(tt5_first_char($link['name'])); ?></span>
                            <?php endif; ?>
                        </span>
                        <span class="tt5-link-card__meta">
                            <span class="tt5-link-card__name"><?php echo tt5_escape($link['name']); ?></span>
                            <?php if ($link['desc'] !== ''): ?>
                                <span class="tt5-link-card__desc"><?php echo tt5_escape($link['desc']); ?></span>
                            <?php endif; ?>
                        </span>
                        <span class="tt5-link-card__arrow" aria-hidden="true">↗</span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php elseif (class_exists('Links_Plugin')): ?>
            <ul class="tt5-links-plugin-list">
                <?php \Links_Plugin::output(); ?>
            </ul>
        <?php else: ?>
            <p class="tt5-no-results"><?php _e('暂未添加友情链接，请在编辑页面时通过自定义字段 links 添加（格式：名称|链接|简介|头像URL）。'); ?></p>
        <?php endif; ?>
    </section>
</article>

<?php if ($this->allow('comment') || $this->commentsNum > 0): ?>
    <div class="tt5-constrained">
        <?php $this->need('comments.php'); ?>
    </div>
<?php endif; ?>

<?php $this->need('footer.php'); ?>
