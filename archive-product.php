<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<?php get_header(); ?>
<?php
yamaso_archive_start(array(
    'class' => 'product-archive',
    'title' => '製品案内',
));
?>
<?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>
        <article <?php post_class('product-archive__item'); ?>>
            <a href="<?php the_permalink(); ?>" class="product-archive__link">
                <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('medium', array('class' => 'product-archive__thumb')); ?>
                <?php endif; ?>
                <h2 class="product-archive__heading"><?php the_title(); ?></h2>
            </a>
        </article>
    <?php endwhile; ?>
<?php else : ?>
    <p class="product-archive__empty">製品情報はありません。</p>
<?php endif; ?>
<?php
yamaso_archive_end(array(
    'class' => 'product-archive',
));
?>
<?php get_footer(); ?>
