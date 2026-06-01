<?php
if (!defined('ABSPATH')) {
    exit;
}
/*
Template Name: 品質証明書・SDS ダウンロード
*/
?>
<?php get_header(); ?>
<?php
yamaso_page_start(array(
    'class' => 'page-document01-download',
    'title' => '品質証明書・SDS ダウンロード',
    'lead' => 'MVP: ダウンロード画面実装予定',
));
?>
<?php the_content(); ?>
<?php
yamaso_page_end(array(
    'class' => 'page-document01-download',
));
?>
<?php get_footer(); ?>
