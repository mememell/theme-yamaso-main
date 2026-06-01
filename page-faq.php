<?php
if (!defined('ABSPATH')) {
    exit;
}
/*
Template Name: よくある質問
*/
?>
<?php get_header(); ?>
<?php
yamaso_page_start(array(
    'class' => 'page-faq',
    'title' => 'よくある質問',
    'lead' => 'MVP: FAQ セクション実装予定',
));
?>
<?php the_content(); ?>
<?php
yamaso_page_end(array(
    'class' => 'page-faq',
));
?>



<?php get_footer(); ?>