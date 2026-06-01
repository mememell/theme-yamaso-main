<?php
if (!defined('ABSPATH')) {
    exit;
}
/*
Template Name: 出荷証明書 確認
*/
?>
<?php get_header(); ?>
<?php
yamaso_page_start(array(
    'class' => 'page-document02-confirm',
    'title' => '出荷証明書 確認',
    'lead' => 'MVP: 確認画面実装予定',
));
?>
<?php the_content(); ?>
<?php
yamaso_page_end(array(
    'class' => 'page-document02-confirm',
));
?>
<?php get_footer(); ?>
