<?php
if (!defined('ABSPATH')) {
    exit;
}
/*
Template Name: 会社案内
*/
?>
<?php get_header(); ?>
<?php
yamaso_page_start(array(
    'class' => 'page-company',
    'title' => '会社案内',
    'lead' => 'MVP: 会社概要・沿革セクション実装予定',
));
?>
<?php the_content(); ?>
<?php
yamaso_page_end(array(
    'class' => 'page-company',
));
?>
<?php get_footer(); ?>
