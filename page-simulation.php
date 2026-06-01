<?php
if (!defined('ABSPATH')) {
    exit;
}
/*
Template Name: 簡易シミュレーション
*/
?>
<?php get_header(); ?>
<?php
yamaso_page_start(array(
    'class' => 'page-simulation',
    'title' => '簡易シミュレーション',
    'lead' => 'MVP: 製品登録システム連携は後続フェーズ',
));
?>
<?php the_content(); ?>
<?php
yamaso_page_end(array(
    'class' => 'page-simulation',
));
?>
<?php get_footer(); ?>
