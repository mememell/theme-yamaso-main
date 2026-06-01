<?php
if (! defined('ABSPATH')) exit;
/* 
Template Name: トップページ
*/
?>
<?php get_header(); ?>
<main class="front-page">
    <!-- メインビジュアル -->
    <?php get_template_part('template-parts/fv'); ?>
    <!-- お知らせ -->
    <?php get_template_part('template-parts/top/information'); ?>
    <!-- 製品案内 -->
    <?php get_template_part('template-parts/top/product'); ?>
    <!-- 各種書類 -->
    <?php get_template_part('template-parts/top/documents'); ?>
    <!-- 会社情報 -->
    <?php get_template_part('template-parts/top/about-us'); ?>
    <!-- お問い合わせ -->
    <?php get_template_part('template-parts/cta'); ?>

</main>
<?php get_footer(); ?>