<?php
if (!defined('ABSPATH')) {
    exit;
}
/*
Template Name: 品質証明書・SDS
*/
?>
<?php get_header(); ?>
<?php
yamaso_page_start(array(
    'class' => 'page-document01',
    'title' => '品質証明書・SDS',
    'lead' => 'MVP: フォーム実装予定（製品登録システム連携 ※）',
));
?>
<?php the_content(); ?>
<?php
yamaso_page_end(array(
    'class' => 'page-document01',
));
?>
<?php get_footer(); ?>
