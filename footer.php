<?php
if (! defined('ABSPATH')) exit;
/*
Template Name: フッター
*/
?>
<footer class="footer">
    <div class="footer__inner">
        <div class="footer__logo">
            <a href="<?php echo home_url('/'); ?>">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/footer-logo.webp"
                    alt="WORLD INTEC" width="247" height="52">
            </a>
        </div><!-- /ロゴ -->
        <div class="footer__contacts <?php if (is_page('contact')): ?>hidden<?php endif; ?>">
            <?php if (!is_page('contact')): ?>
            <a href="<?php echo esc_url(function_exists('techno_jobs_keep_list_url') ? techno_jobs_keep_list_url() : home_url('/job/')); ?>"
                class="footer__contact-favorite c-favorite" data-jobs-keep-link>
                <span class=" footer__contact-favorite-icon c-favorite__icon">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/icon-star.webp"
                        alt="お気に入り" width="32" height="32">
                </span>
                <span class="footer__contact-favorite-text c-favorite__text">キープ中</span>
            </a>
            <div class="c-btn--column">
                <a href="<?php echo esc_url(function_exists('techno_contact_url_with_inquiry') ? techno_contact_url_with_inquiry('consult') : home_url('/contact')); ?>"
                    class="footer__contact-btn c-btn c-btn--inverse">
                    <span class="footer__contact-text c-btn__text">相談する</span>
                    <span class="footer__contact-icon c-btn__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="45" height="8" viewBox="0 0 45 8" fill="none">
                            <path d="M0 6.90527L43 6.90527L34 0.405272" stroke="#00336E" />
                        </svg>
                    </span>
                </a>
                <a href="<?php echo esc_url(function_exists('techno_contact_url_with_inquiry') ? techno_contact_url_with_inquiry('apply') : home_url('/contact')); ?>"
                    class="footer__contact-btn c-btn">
                    <span class="footer__contact-text c-btn__text">応募する</span>
                    <span class="footer__contact-icon c-btn__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="45" height="8" viewBox="0 0 45 8" fill="none">
                            <path d="M0 6.90527L43 6.90527L34 0.405272" stroke="white" />
                        </svg>
                    </span>
                </a>
            </div><!-- / -->
            <?php endif; ?>
        </div>
        <!-- /お問い合わせ -->
        <div class="footer__info">
            <!-- <a href="" class="footer__info-link">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/icon-mail.webp" alt=""
                    width="20" height="20">
                <span class="footer__info-text">info@XXX.com</span>
            </a> -->
            <address class="footer__info-address">
                株式会社ワールドインテック　テクノ事業部<br>
                所在地：【本社】〒812-0011　<br class="sp-only">福岡県福岡市博多区博多駅前2-1-1 <br class="sp-only">福岡朝日ビル6F
            </address>
        </div><!-- /情報 -->
        <?php if (!is_page('contact')): ?>
        <div class="footer__navs">
            <ul class="footer__nav-list">
                <li class="footer__nav-item">
                    <a href="<?php echo home_url('/column'); ?>">
                        コラム

                    </a>
                </li>
                <li class="footer__nav-item">
                    <a
                        href="<?php echo esc_url(function_exists('techno_jobs_archive_base_url') ? techno_jobs_archive_base_url() : home_url('/job/')); ?>">
                        仕事を探す
                    </a>
                </li>
                <li class="footer__nav-item">
                    <a href="<?php echo home_url('/privacy'); ?>">
                        プライバシーポリシー
                    </a>
                </li>
            </ul>
        </div><!-- /ナビゲーション -->
        <?php endif; ?>
    </div>
    <p class="footer__copy">
        <small>© WORLD INTEC Co.,Ltd.</small>
    </p><!-- /テキスト -->
    </div>


</footer>
<?php wp_footer(); ?>

</body>

</html>