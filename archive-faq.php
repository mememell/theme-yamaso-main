<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<?php get_header(); ?>
<?php
yamaso_archive_start(array(
    'class' => 'faq-archive',
    'title' => 'よくある質問',
));
?>
<?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>
        <article <?php post_class('faq-archive__item'); ?>>
            <h2 class="faq-archive__question"><?php the_title(); ?></h2>
            <div class="faq-archive__answer"><?php the_content(); ?></div>
        </article>
    <?php endwhile; ?>
<?php else : ?>
    <p class="faq-archive__empty">よくある質問はありません。</p>
<?php endif; ?>
<?php
yamaso_archive_end(array(
    'class' => 'faq-archive',
));
?>
<?php get_footer(); ?>
