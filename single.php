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
            'class' => 'news-single',
            'title' => get_the_title(),
        ));
        ?>
        <time class="news-single__date" datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>">
            <?php echo esc_html(get_the_date('Y.m.d')); ?>
        </time>
        <div class="news-single__body">
            <?php the_content(); ?>
        </div>
        <?php
        yamaso_page_end(array(
            'class' => 'news-single',
        ));
        ?>
    <?php endwhile; ?>
<?php endif; ?>
<?php get_footer(); ?>
