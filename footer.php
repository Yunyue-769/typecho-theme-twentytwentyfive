<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php
$logoUrl = tt5_safe_url($this->options->logoUrl ?? '');
$customFooterLinks = tt5_parse_footer_links($this->options->footerNavLinks ?? '');
$icpCode = trim((string)($this->options->icpCode ?? ''));
?>
    </main><!-- #tt5-main -->

    <footer class="tt5-alignwide tt5-footer" role="contentinfo">
        <?php if ($logoUrl !== ''): ?>
            <div class="tt5-footer__logo">
                <a href="<?php $this->options->siteUrl(); ?>">
                    <img src="<?php echo tt5_escape($logoUrl); ?>" alt="<?php $this->options->title(); ?>">
                </a>
            </div>
        <?php endif; ?>

        <div class="tt5-footer__top">
            <div class="tt5-footer__brand">
                <h2 class="tt5-footer__title">
                    <a href="<?php $this->options->siteUrl(); ?>"><?php $this->options->title(); ?></a>
                </h2>
                <?php if (trim((string)$this->options->description) !== ''): ?>
                    <p class="tt5-footer__tagline"><?php $this->options->description(); ?></p>
                <?php endif; ?>
            </div>

            <div class="tt5-footer__columns">
                <?php if (!empty($customFooterLinks)): ?>
                    <?php
                    $splitSize = max(1, (int)ceil(count($customFooterLinks) / 2));
                    $footerColumns = array_chunk($customFooterLinks, $splitSize);
                    ?>
                    <?php foreach ($footerColumns as $columnLinks): ?>
                        <ul class="tt5-footer__nav">
                            <?php foreach ($columnLinks as $item): ?>
                                <li>
                                    <a href="<?php echo tt5_escape($item['url']); ?>"><?php echo tt5_escape($item['label']); ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endforeach; ?>
                <?php else: ?>
                    <ul class="tt5-footer__nav" aria-label="<?php _e('站点分类'); ?>">
                        <?php
                        \Widget\Metas\Category\Rows::alloc()->to($tt5Categories);
                        $catShown = 0;
                        while ($tt5Categories->next()):
                            if ($catShown >= 4) {
                                break;
                            }
                            $catShown++;
                        ?>
                            <li><a href="<?php $tt5Categories->permalink(); ?>"><?php $tt5Categories->name(); ?></a></li>
                        <?php endwhile; ?>
                        <?php if ($catShown === 0): ?>
                            <li><a href="<?php $this->options->siteUrl(); ?>"><?php _e('首页'); ?></a></li>
                        <?php endif; ?>
                    </ul>

                    <ul class="tt5-footer__nav" aria-label="<?php _e('站点订阅与管理'); ?>">
                        <li><a href="<?php $this->options->feedUrl(); ?>" data-no-prefetch><?php _e('文章 RSS'); ?></a></li>
                        <li><a href="<?php $this->options->commentsFeedUrl(); ?>" data-no-prefetch><?php _e('评论 RSS'); ?></a></li>
                        <?php if ($this->user->hasLogin()): ?>
                            <li><a href="<?php $this->options->adminUrl(); ?>" data-no-prefetch><?php _e('进入后台'); ?> (<?php $this->user->screenName(); ?>)</a></li>
                            <li><a href="<?php $this->options->logoutUrl(); ?>" data-no-prefetch><?php _e('退出登录'); ?></a></li>
                        <?php else: ?>
                            <li><a href="<?php $this->options->adminUrl('login.php'); ?>" data-no-prefetch><?php _e('登录后台'); ?></a></li>
                        <?php endif; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>

        <div class="tt5-footer__spacer" aria-hidden="true"></div>

        <div class="tt5-footer__bottom">
            <p class="has-small-font-size">
                &copy; <?php echo date('Y'); ?> <?php $this->options->title(); ?>
                <?php if ($icpCode !== ''): ?>
                    &middot; <?php echo tt5_escape($icpCode); ?>
                <?php endif; ?>
            </p>
            <p class="has-small-font-size">
                Twenty Twenty-Five &middot; <?php _e('由 <a href="https://typecho.org" target="_blank" rel="noopener noreferrer">Typecho</a> 强力驱动'); ?>
            </p>
        </div>
    </footer>
</div><!-- .tt5-site-shell -->

<script src="<?php echo tt5_escape(tt5_asset_url('assets/js/main.js', $this->options)); ?>"></script>
<?php $this->footer(); ?>
</body>
</html>
