<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php
$this->comments()->to($comments);
$ajaxComments = !isset($this->options->enableAjaxComments) || (string)$this->options->enableAjaxComments !== '0';
?>
<section id="comments" class="tt5-comments" data-tt5-ajax-comments="<?php echo $ajaxComments ? '1' : '0'; ?>" aria-label="<?php _e('评论'); ?>">
    <h2 class="tt5-comments__heading"><?php _e('评论'); ?></h2>

    <div class="tt5-comments__body" data-tt5-comments-body>
        <?php if ($comments->have()): ?>
            <h3 class="tt5-comments__count">
                <?php $this->commentsNum(_t('暂无评论'), _t('1 条评论'), _t('%d 条评论')); ?>
            </h3>

            <?php $comments->listComments([
                'avatarSize'    => 50,
                'avatarHighRes' => true,
                'replyWord'     => _t('回复'),
            ]); ?>

            <nav class="tt5-comments-pagination" aria-label="<?php _e('评论分页'); ?>">
                <?php $comments->pageNav('← ' . _t('上一页'), _t('下一页') . ' →'); ?>
            </nav>
        <?php endif; ?>
    </div>

    <?php if ($this->allow('comment')): ?>
        <div id="<?php $this->respondId(); ?>" class="tt5-respond">
            <div class="tt5-cancel-reply">
                <span class="tt5-replying-to" data-tt5-replying-to hidden></span>
                <?php $comments->cancelReply(); ?>
            </div>

            <h3 id="response" class="tt5-respond__title"><?php _e('发表评论'); ?></h3>
            <form method="post" action="<?php $this->commentUrl(); ?>" id="comment-form" class="tt5-comment-form" role="form">
                <div class="tt5-comment-status" data-tt5-comment-status role="status" aria-live="polite" hidden></div>
                <?php if ($this->user->hasLogin()): ?>
                    <p>
                        <?php _e('当前登录身份'); ?>：
                        <a href="<?php $this->options->profileUrl(); ?>"><?php $this->user->screenName(); ?></a>
                        &middot;
                        <a href="<?php $this->options->logoutUrl(); ?>"><?php _e('退出'); ?></a>
                    </p>
                <?php else: ?>
                    <div class="tt5-comment-form__grid">
                        <div class="tt5-field">
                            <label for="author" class="required"><?php _e('称呼'); ?></label>
                            <input type="text" name="author" id="author" value="<?php $this->remember('author'); ?>" required>
                        </div>
                        <div class="tt5-field">
                            <label for="mail"<?php if ($this->options->commentsRequireMail): ?> class="required"<?php endif; ?>><?php _e('邮箱'); ?></label>
                            <input type="email" name="mail" id="mail" value="<?php $this->remember('mail'); ?>"<?php if ($this->options->commentsRequireMail): ?> required<?php endif; ?>>
                        </div>
                        <div class="tt5-field">
                            <label for="url"<?php if ($this->options->commentsRequireUrl): ?> class="required"<?php endif; ?>><?php _e('网站'); ?></label>
                            <input type="url" name="url" id="url" placeholder="https://" value="<?php $this->remember('url'); ?>"<?php if ($this->options->commentsRequireUrl): ?> required<?php endif; ?>>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="tt5-field">
                    <label for="textarea" class="required"><?php _e('评论内容'); ?></label>
                    <textarea rows="6" cols="50" name="text" id="textarea" required><?php $this->remember('text'); ?></textarea>
                </div>

                <div>
                    <button type="submit" class="tt5-btn"><?php _e('提交评论'); ?></button>
                </div>
            </form>
        </div>
    <?php else: ?>
        <p class="tt5-respond"><?php _e('本文评论已关闭。'); ?></p>
    <?php endif; ?>
</section>
