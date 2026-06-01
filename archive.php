<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<?php get_header(); ?>
<?php
yamaso_archive_start(array(
    'class' => 'news-archive',
    'title' => 'お知らせ',
));
?>
<?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>
        <article <?php post_class('news-archive__item'); ?>>
            <time class="news-archive__date" datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>">
                <?php echo esc_html(get_the_date('Y.m.d')); ?>
            </time>
            <h2 class="news-archive__heading">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </h2>
        </article>
    <?php endwhile; ?>
<?php else : ?>
    <p class="news-archive__empty">お知らせはありません。</p>
<?php endif; ?>
<?php
yamaso_archive_end(array(
    'class' => 'news-archive',
));
?>
<?php get_footer(); ?>
