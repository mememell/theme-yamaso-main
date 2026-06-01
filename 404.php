<?php
if (! defined('ABSPATH')) exit;
/*
 * 404ページ
 */
?>

<?php get_header(); ?>
<main>
    <div class="sub-head-bg"></div>
    <div class="page-404">
        <div class="page-404__inner">
            <h1 class="page-404__title">404 NOT FOUND</h1>
            <div class="page-404__content">
                <p class="page-404__text">
                    申し訳ございません。<br>
                    <span class="sp-only">&nbsp;</span>お客様がお探しのページが見つかりませんでした。 <br>
                    <span class="sp-only">&nbsp;</span>削除されたか、入力したURLが間違っている可能性があります。 <br>
                    <span class="sp-only">&nbsp;</span>お手数ですが、上部メニューバーから目的のページをお探し下さい。
                </p>
                <div class="page-404__button c-btn--hover">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="page-404__link">TOPページに戻る</a>
                </div>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>