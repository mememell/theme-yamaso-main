<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<?php get_header(); ?>
<?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>
        <?php
        yamaso_page_start(array(
            'class' => 'product-single',
            'title' => get_the_title(),
        ));
        ?>
        <?php if (has_post_thumbnail()) : ?>
            <div class="product-single__thumb">
                <?php the_post_thumbnail('large'); ?>
            </div>
        <?php endif; ?>
        <div class="product-single__body">
            <?php the_content(); ?>
        </div>
        <?php
        yamaso_page_end(array(
            'class' => 'product-single',
        ));
        ?>
    <?php endwhile; ?>
<?php endif; ?>
<?php get_footer(); ?>
