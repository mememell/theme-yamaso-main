<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<?php get_header(); ?>
<?php
yamaso_archive_start(array(
    'class' => 'catalog-archive',
    'title' => 'カタログ・取扱説明書',
));
?>
<?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>
        <article <?php post_class('catalog-archive__item'); ?>>
            <h2 class="catalog-archive__heading"><?php the_title(); ?></h2>
            <div class="catalog-archive__excerpt"><?php the_excerpt(); ?></div>
        </article>
    <?php endwhile; ?>
<?php else : ?>
    <p class="catalog-archive__empty">カタログはありません。</p>
<?php endif; ?>
<?php
yamaso_archive_end(array(
    'class' => 'catalog-archive',
));
?>
<?php get_footer(); ?>
