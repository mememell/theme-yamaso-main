<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<?php get_header(); ?>
<?php
yamaso_archive_start(array(
    'class' => 'recruit-archive',
    'title' => '採用情報',
    'lead' => '社員の声',
));
?>
<?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>
        <article <?php post_class('recruit-archive__item'); ?>>
            <a href="<?php the_permalink(); ?>" class="recruit-archive__link">
                <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('medium', array('class' => 'recruit-archive__thumb')); ?>
                <?php endif; ?>
                <h2 class="recruit-archive__heading"><?php the_title(); ?></h2>
            </a>
        </article>
    <?php endwhile; ?>
<?php else : ?>
    <p class="recruit-archive__empty">採用コンテンツはありません。</p>
<?php endif; ?>
<?php
yamaso_archive_end(array(
    'class' => 'recruit-archive',
));
?>
<?php get_footer(); ?>
