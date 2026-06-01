<?php
if (!defined('ABSPATH')) {
    exit;
}
/*
Template Name: お問い合わせ 確認
*/
?>
<?php get_header(); ?>
<?php
yamaso_page_start(array(
    'class' => 'page-contact-confirm',
    'title' => 'お問い合わせ 確認',
    'lead' => 'MVP: 確認画面実装予定',
));
?>
<?php the_content(); ?>
<?php
yamaso_page_end(array(
    'class' => 'page-contact-confirm',
));
?>
<?php get_footer(); ?>
