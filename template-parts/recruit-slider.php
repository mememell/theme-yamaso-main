<?php

/**
 * 求人スライダー（タブ1本分）
 *
 * @var array $args get_template_part( ..., ..., $args ) の第3引数がそのまま入る
 * {
 *   @type string $term_slug       recruit_tab タームスラッグ
 *   @type string $slider_id       ルート要素 id（例: new-recruit-slider）
 *   @type string $aria_label      aria-label
 *   @type string $aria_labelledby aria-labelledby 参照 id
 *   @type bool   $hidden          初期非表示タブなら true
 * }
 */

if (!defined('ABSPATH')) {
    exit;
}


$defaults = array(
    'term_slug' => '',
    'slider_id' => '',
    'aria_label' => '',
    'aria_labelledby' => '',
    'hidden' => false,
);

// get_template_part の第3引数がそのまま $args で渡る（WP 5.5+）。誤って array( 'args' => … ) のときは展開する
if (isset($args['args']) && is_array($args['args'])) {
    $args = $args['args'];
}

$args = isset($args) && is_array($args) ? wp_parse_args($args, $defaults) : $defaults;

if ($args['term_slug'] === '' || $args['slider_id'] === '') {
    return;
}

$prefix = preg_replace('/-slider$/', '', $args['slider_id']);
$hidden_attr = !empty($args['hidden']) ? ' hidden' : '';

$query = new WP_Query(array(
    'post_type' => function_exists('techno_jobs_post_type') ? techno_jobs_post_type() : 'job',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'orderby' => 'date',
    'order' => 'DESC',
    'tax_query' => array(
        array(
            'taxonomy' => 'recruit_tab',
            'field' => 'slug',
            'terms' => $args['term_slug'],
        ),
    ),
));

$placeholder_image = get_template_directory_uri() . '/assets/images/common/no-image.webp';
$icon_html = '<svg xmlns="http://www.w3.org/2000/svg" width="45" height="8" viewBox="0 0 45 8" fill="none"><path d="M0 6.90527L43 6.90527L34 0.405272" stroke="white" /></svg>';
?>
<div class="job-offer__slider splide" role="tabpanel"
    aria-labelledby="<?php echo esc_attr($args['aria_labelledby']); ?>"
    aria-label="<?php echo esc_attr($args['aria_label']); ?>" id="<?php echo esc_attr($args['slider_id']); ?>"
    <?php echo $hidden_attr; ?>>
    <div class="splide__track">
        <ul class="splide__list">
            <?php if ($query->have_posts()) : ?>
                <?php
                while ($query->have_posts()) :
                    $query->the_post();
                    $post_id = get_the_ID();
                    $employment = function_exists('techno_get_recruit_employment_display')
                        ? techno_get_recruit_employment_display($post_id, '正社員')
                        : '正社員';
                    $description = techno_get_recruit_field($post_id, 'recruit_description', '');
                    $salary = techno_get_recruit_field($post_id, 'recruit_salary', '');
                    $location_display = function_exists('techno_get_recruit_location_display')
                        ? techno_get_recruit_location_display($post_id)
                        : '';
                    $thumb_url = get_the_post_thumbnail_url($post_id, 'medium_large');
                    if (!$thumb_url) {
                        $thumb_url = $placeholder_image;
                    }
                    $tags = function_exists('techno_get_recruit_tag_terms')
                        ? techno_get_recruit_tag_terms($post_id)
                        : array();
                ?>
                    <li class="splide__slide job-offer__slider-item">
                        <div class="job-offer__slider-item-image">
                            <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr(get_the_title()); ?>"
                                width="360" height="240" loading="lazy" decoding="async">
                            <span class="job-offer__slider-item-category"><?php echo esc_html($employment); ?></span>
                            <?php if (!is_front_page()): ?>
                                <button type="button" class="job-offer__slider-item-favorite-btn"
                                    data-post-id="<?php echo esc_attr($post_id); ?>" aria-label="お気に入り登録" aria-pressed="false">
                                    <span class="job-offer__slider-item-favorite-btn-img" aria-hidden="true"></span>
                                </button>
                            <?php endif; ?>
                        </div>
                        <div class="job-offer__slider-item-body">
                            <h2 class="job-offer__slider-item-title"><?php the_title(); ?></h2>
                            <p class="job-offer__slider-item-description">
                                <?php echo $description !== '' ? wp_kses_post($description) : esc_html(get_the_excerpt()); ?>
                            </p>
                            <?php if ($tags !== array()) : ?>
                                <div class="job-offer__slider-item-tags">
                                    <?php foreach ($tags as $term) : ?>
                                        <?php
                                        if (!$term instanceof WP_Term) {
                                            continue;
                                        }
                                        ?>
                                        <p><?php echo esc_html($term->name); ?></p>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            <?php if ($salary !== '' || $location_display !== '') : ?>
                                <dl class="job-offer__slider-item-meta">
                                    <?php if ($salary !== '') : ?>
                                        <div class="job-offer__slider-item-meta-item">
                                            <dt class="job-offer__slider-item-meta-item-label">給与</dt>
                                            <dd class="job-offer__slider-item-meta-item-value"><?php echo esc_html($salary); ?></dd>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($location_display !== '') : ?>
                                        <div class="job-offer__slider-item-meta-item">
                                            <dt class="job-offer__slider-item-meta-item-label">勤務地</dt>
                                            <dd class="job-offer__slider-item-meta-item-value">
                                                <?php echo esc_html($location_display); ?></dd>
                                        </div>
                                    <?php endif; ?>
                                </dl>
                            <?php endif; ?>
                            <div class="job-buttons">
                                <a href="<?php echo esc_url(get_the_permalink()); ?>"
                                    class="c-btn c-btn--inverse job-offer__slider-item-button">
                                    <span class="c-btn__text">詳細を見る</span>
                                </a>
                                <a href="<?php echo esc_url(function_exists('techno_contact_url_for_recruit_job') ? techno_contact_url_for_recruit_job('apply', $post_id) : home_url('/contact')); ?>"
                                    class="c-btn job-offer__slider-item-button">
                                    <span class="c-btn__text">応募する</span>
                                    <span class="c-btn__icon">
                                        <?php echo $icon_html; ?>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </li>
                <?php
                endwhile;
                wp_reset_postdata();
                ?>
            <?php else : ?>
                <li class="splide__slide job-offer__slider-item">
                    <div class="job-offer__slider-item-image">
                        <img src="<?php echo esc_url($placeholder_image); ?>" alt="" width="360" height="240" loading="lazy"
                            decoding="async">
                        <span class="job-offer__slider-item-category">カテゴリなし</span>
                    </div>
                    <div class="job-offer__slider-item-body">
                        <h2 class="job-offer__slider-item-title">準備中</h2>
                        <p class="job-offer__slider-item-description">このカテゴリの求人はまだありません。</p>
                    </div>
                </li>
                <li class="splide__slide job-offer__slider-item">
                    <div class="job-offer__slider-item-image">
                        <img src="<?php echo esc_url($placeholder_image); ?>" alt="" width="360" height="240" loading="lazy"
                            decoding="async">
                        <span class="job-offer__slider-item-category">カテゴリなし</span>
                    </div>
                    <div class="job-offer__slider-item-body">
                        <h2 class="job-offer__slider-item-title">準備中</h2>
                        <p class="job-offer__slider-item-description">このカテゴリの求人はまだありません。</p>
                    </div>
                </li>
                <li class="splide__slide job-offer__slider-item">
                    <div class="job-offer__slider-item-image">
                        <img src="<?php echo esc_url($placeholder_image); ?>" alt="" width="360" height="240" loading="lazy"
                            decoding="async">
                        <span class="job-offer__slider-item-category">カテゴリなし</span>
                    </div>
                    <div class="job-offer__slider-item-body">
                        <h2 class="job-offer__slider-item-title">準備中</h2>
                        <p class="job-offer__slider-item-description">このカテゴリの求人はまだありません。</p>
                    </div>
                </li>
            <?php endif; ?>
        </ul>
    </div>

    <div class="splide__meta job-offer__slider-meta">
        <ul class="splide__pagination job-offer__slider-pagination" id="<?php echo esc_attr($prefix); ?>-pagination">
        </ul>
        <div class="splide__arrows job-offer__slider-arrows" id="<?php echo esc_attr($prefix); ?>-arrows"></div>
    </div>

    <a href="<?php echo esc_url(function_exists('techno_jobs_archive_base_url') ? techno_jobs_archive_base_url() : home_url('/job/')); ?>"
        class="c-btn job-offer__btn">
        <span class="c-btn__text">他の仕事を探す</span>
        <span class="c-btn__icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="45" height="8" viewBox="0 0 45 8" fill="none">
                <path d="M0 6.90527L43 6.90527L34 0.405272" stroke="white" />
            </svg>
        </span>
    </a>
</div>