<?php
if (!defined('ABSPATH')) {
    exit;
}

$product_query = new WP_Query(array(
    'post_type' => function_exists('yamaso_product_post_type') ? yamaso_product_post_type() : 'product',
    'posts_per_page' => 3,
    'post_status' => 'publish',
));
?>
<section class="top-product" id="product">
    <div class="top-product__inner">
        <h2 class="top-product__title">製品案内</h2>
        <?php if ($product_query->have_posts()) : ?>
            <ul class="top-product__list">
                <?php while ($product_query->have_posts()) : $product_query->the_post(); ?>
                    <li class="top-product__item">
                        <a class="top-product__link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </li>
                <?php endwhile; ?>
            </ul>
        <?php else : ?>
            <p class="top-product__empty">製品情報はありません。</p>
        <?php endif; ?>
        <?php wp_reset_postdata(); ?>
        <p class="top-product__more">
            <a href="<?php echo esc_url(yamaso_url('product/')); ?>">一覧を見る</a>
        </p>
    </div>
</section>
