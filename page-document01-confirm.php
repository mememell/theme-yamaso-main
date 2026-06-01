<?php
if (!defined('ABSPATH')) {
    exit;
}
/*
Template Name: 品質証明書・SDS 確認
*/
?>
<?php get_header(); ?>
<?php
yamaso_page_start(array(
    'class' => 'page-document01-confirm',
    'title' => '品質証明書・SDS 確認',
    'lead' => 'MVP: 確認画面実装予定',
));
?>
<?php the_content(); ?>
<?php
yamaso_page_end(array(
    'class' => 'page-document01-confirm',
));
?>
<?php get_footer(); ?>
