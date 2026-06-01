<?php
if (!defined('ABSPATH')) {
    exit;
}
/*
Template Name: 出荷証明書
*/
?>
<?php get_header(); ?>
<?php
yamaso_page_start(array(
    'class' => 'page-document02',
    'title' => '出荷証明書',
    'lead' => 'MVP: フォーム実装予定（製品登録システム連携 ※）',
));
?>
<?php the_content(); ?>
<?php
yamaso_page_end(array(
    'class' => 'page-document02',
));
?>
<?php get_footer(); ?>
