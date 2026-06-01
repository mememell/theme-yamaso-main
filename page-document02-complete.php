<?php
if (!defined('ABSPATH')) {
    exit;
}
/*
Template Name: 出荷証明書 送信完了
*/
?>
<?php get_header(); ?>
<?php
yamaso_page_start(array(
    'class' => 'page-document02-complete',
    'title' => '出荷証明書 送信完了',
    'lead' => 'MVP: 送信完了画面実装予定',
));
?>
<?php the_content(); ?>
<?php
yamaso_page_end(array(
    'class' => 'page-document02-complete',
));
?>
<?php get_footer(); ?>
