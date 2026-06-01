<?php
if (!defined('ABSPATH')) {
    exit;
}

$techno_related_post_id = isset($args['post_id']) ? (int) $args['post_id'] : get_the_ID();
$techno_similar_jobs = function_exists('techno_jobs_get_similar_jobs')
    ? techno_jobs_get_similar_jobs($techno_related_post_id, 4)
    : array();

if ($techno_similar_jobs === array()) {
    return;
}

$techno_back_list_url = function_exists('techno_jobs_prefecture_list_url_for_post')
    ? techno_jobs_prefecture_list_url_for_post($techno_related_post_id)
    : (function_exists('techno_jobs_archive_base_url') ? techno_jobs_archive_base_url() : home_url('/job/'));
$techno_thumb_fallback = get_template_directory_uri() . '/assets/images/recruit-sample-01.webp';
?>

<div class="related-card">
    <div class="related-card__inner">
        <p class="related-card__title">関連する求人</p>
        <ul class="single-column__related-list single-recruit__related-list related-card__list">
            <?php foreach ($techno_similar_jobs as $techno_similar_post) : ?>
                <?php
                if (!$techno_similar_post instanceof WP_Post) {
                    continue;
                }
                $techno_similar_id = $techno_similar_post->ID;
                $techno_similar_thumb = get_the_post_thumbnail_url($techno_similar_id, 'medium');
                if (!$techno_similar_thumb) {
                    $techno_similar_thumb = $techno_thumb_fallback;
                }
                $techno_similar_employment = function_exists('techno_get_recruit_employment_display')
                    ? techno_get_recruit_employment_display($techno_similar_id, '正社員')
                    : '正社員';
                $techno_similar_description = techno_get_recruit_field($techno_similar_id, 'recruit_description', '');
                $techno_similar_salary = techno_get_recruit_field($techno_similar_id, 'recruit_salary', '');
                $techno_similar_location = function_exists('techno_get_recruit_location_display')
                    ? techno_get_recruit_location_display($techno_similar_id)
                    : '';
                $techno_similar_tags = function_exists('techno_get_recruit_tag_terms')
                    ? techno_get_recruit_tag_terms($techno_similar_id)
                    : array();

                ?>
                <li class="job-offer__slider-item">
                    <a href="<?php echo esc_url(get_the_permalink($techno_similar_id)); ?>">
                        <div class="job-offer__slider-item-image">
                            <img
                                src="<?php echo esc_url($techno_similar_thumb); ?>"
                                alt="<?php echo esc_attr(get_the_title($techno_similar_id)); ?>"
                                width="360"
                                height="240"
                                loading="lazy"
                                decoding="async">
                            <span class="job-offer__slider-item-category"><?php echo esc_html($techno_similar_employment); ?></span>
                            <?php if (!is_front_page()): ?>
                                <button type="button"
                                    class="job-offer__slider-item-favorite-btn"
                                    data-post-id="<?php echo esc_attr($techno_similar_id); ?>"
                                    aria-label="お気に入り登録"
                                    aria-pressed="false">
                                    <span class="job-offer__slider-item-favorite-btn-img" aria-hidden="true"></span>
                                </button>
                            <?php endif; ?>
                        </div>
                        <div class="job-offer__slider-item-body">
                            <h2 class="job-offer__slider-item-title"><?php echo esc_html(get_the_title($techno_similar_id)); ?></h2>
                            <p class="job-offer__slider-item-description"><?php echo $techno_similar_description !== '' ? wp_kses_post($techno_similar_description) : esc_html(get_the_excerpt($techno_similar_id)); ?></p>
                            <?php if ($techno_similar_tags !== array()) : ?>
                                <div class="job-offer__slider-item-tags">
                                    <?php foreach ($techno_similar_tags as $term) : ?>
                                        <?php
                                        if (!$term instanceof WP_Term) {
                                            continue;
                                        }
                                        ?>
                                        <p><?php echo esc_html($term->name); ?></p>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            <?php if ($techno_similar_salary !== '' || $techno_similar_location !== '') : ?>
                                <dl class="job-offer__slider-item-meta">
                                    <?php if ($techno_similar_salary !== '') : ?>
                                        <div class="job-offer__slider-item-meta-item">
                                            <dt class="job-offer__slider-item-meta-item-label">給与</dt>
                                            <dd class="job-offer__slider-item-meta-item-value"><?php echo esc_html($techno_similar_salary); ?></dd>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($techno_similar_location !== '') : ?>
                                        <div class="job-offer__slider-item-meta-item">
                                            <dt class="job-offer__slider-item-meta-item-label">勤務地</dt>
                                            <dd class="job-offer__slider-item-meta-item-value"><?php echo esc_html($techno_similar_location); ?></dd>
                                        </div>
                                    <?php endif; ?>
                                </dl>
                            <?php endif; ?>
                        </div>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        <a class="related-card__btn c-btn" href="<?php echo esc_url($techno_back_list_url); ?>">
            <span class="c-btn__text">求人一覧に戻る</span>
        </a>
    </div>
</div>