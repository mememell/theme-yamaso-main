<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="privacy-popup" data-privacy-popup>
    <div class="privacy-popup__overlay" aria-hidden="true"></div>
    <div id="privacy-popup-dialog" class="privacy-popup__dialog" role="dialog" aria-modal="true"
        aria-labelledby="privacy-popup-title" aria-hidden="true">
        <div class="privacy-popup__head">
            <p id="privacy-popup-title" class="privacy-popup__title">プライバシーポリシー</p>
            <button type="button" class="privacy-popup__close" data-privacy-popup-close
                aria-label="プライバシーポリシーを閉じる">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/common/icon-close.webp'); ?>"
                    alt="" width="24" height="24" aria-hidden="true" decoding="async">
            </button>
        </div>
        <div class="privacy-popup__body">
            <?php get_template_part('template-parts/privacy/content'); ?>
        </div>
    </div>
</div>
