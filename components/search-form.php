<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php
$searchId = isset($tt5SearchId) ? (string)$tt5SearchId : 'tt5-search-input';
$searchValue = $this->is('search') && method_exists($this, 'getArchiveTitle')
    ? tt5_escape((string)$this->getArchiveTitle())
    : '';
?>
<form class="tt5-search-form" method="post" action="<?php $this->options->siteUrl(); ?>" role="search">
    <label for="<?php echo tt5_escape($searchId); ?>" class="screen-reader-text"><?php _e('搜索'); ?></label>
    <input
        type="search"
        id="<?php echo tt5_escape($searchId); ?>"
        name="s"
        class="tt5-search-form__input"
        value="<?php echo $searchValue; ?>"
        placeholder="<?php _e('输入关键词...'); ?>"
        required
    >
    <button type="submit" class="tt5-search-form__submit"><?php _e('搜索'); ?></button>
</form>
