<?php
if (!defined('ABSPATH')) {
    exit;
}

$news_query = new WP_Query(array(
    'post_type' => 'post',
    'posts_per_page' => 3,
    'post_status' => 'publish',
));
?>
<section class="top-information" id="information">
    <div class="top-information__inner">
        <h2 class="top-information__title">お知らせ</h2>
        <?php if ($news_query->have_posts()) : ?>
            <ul class="top-information__list">
                <?php while ($news_query->have_posts()) : $news_query->the_post(); ?>
                    <li class="top-information__item">
                        <time class="top-information__date" datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>">
                            <?php echo esc_html(get_the_date('Y.m.d')); ?>
                        </time>
                        <a class="top-information__link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </li>
                <?php endwhile; ?>
            </ul>
        <?php else : ?>
            <p class="top-information__empty">お知らせはありません。</p>
        <?php endif; ?>
        <?php wp_reset_postdata(); ?>
        <p class="top-information__more">
            <a href="<?php echo esc_url(yamaso_url('news/')); ?>">一覧を見る</a>
        </p>
    </div>
</section>
