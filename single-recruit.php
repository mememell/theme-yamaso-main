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
            'class' => 'recruit-single',
            'title' => get_the_title(),
            'heading' => '社員の声',
        ));
        ?>
        <?php if (has_post_thumbnail()) : ?>
            <div class="recruit-single__thumb">
                <?php the_post_thumbnail('large'); ?>
            </div>
        <?php endif; ?>
        <div class="recruit-single__body">
            <?php the_content(); ?>
        </div>
        <?php
        yamaso_page_end(array(
            'class' => 'recruit-single',
        ));
        ?>
    <?php endwhile; ?>
<?php endif; ?>
<?php get_footer(); ?>
