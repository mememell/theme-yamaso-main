<?php
if (!defined('ABSPATH')) {
    exit;
}
/*
Template Name: お問い合わせ 送信完了
*/
?>
<?php get_header(); ?>
<?php
yamaso_page_start(array(
    'class' => 'page-contact-complete',
    'title' => 'お問い合わせ 送信完了',
    'lead' => 'MVP: 送信完了画面実装予定',
));
?>
<?php the_content(); ?>
<p class="page-contact-complete__back">
    <a href="<?php echo esc_url(yamaso_url()); ?>">トップページへ戻る</a>
</p>
<?php
yamaso_page_end(array(
    'class' => 'page-contact-complete',
));
?>
<?php get_footer(); ?>
