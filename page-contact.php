<?php
if (!defined('ABSPATH')) {
    exit;
}
/*
Template Name: お問い合わせ
*/
?>
<?php get_header(); ?>
<?php
yamaso_page_start(array(
    'class' => 'page-contact',
    'title' => 'お問い合わせ',
));
?>
<?php the_content(); ?>
<p class="page-contact__faq-link">
    <a href="<?php echo esc_url(yamaso_url('contact/faq/')); ?>">よくある質問はこちら</a>
</p>
<?php
yamaso_page_end(array(
    'class' => 'page-contact',
));
?>
<?php get_footer(); ?>
