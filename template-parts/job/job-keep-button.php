<?php
if (!defined('ABSPATH')) {
    exit;
}

$techno_part = wp_parse_args(
    isset($args) && is_array($args) ? $args : array(),
    array(
        'post_id' => 0,
        'layout' => 'sidebar',
    )
);

$techno_post_id = (int) $techno_part['post_id'];
if ($techno_post_id <= 0) {
    return;
}

$techno_is_sp_floating = $techno_part['layout'] === 'sp-floating';
$techno_btn_class = 'jobs-keep-btn single-recruit__btn--keep';
if (!$techno_is_sp_floating) {
    $techno_btn_class .= ' c-btn archive-recruit__btn--keep';
}

$techno_star_icon = $techno_is_sp_floating
    ? get_template_directory_uri() . '/assets/images/common/icon-star-white.webp'
    : get_template_directory_uri() . '/assets/images/common/icon-star.webp';
?>
<button type="button"
    class="<?php echo esc_attr($techno_btn_class); ?>"
    data-post-id="<?php echo esc_attr((string) $techno_post_id); ?>"
    aria-label="お気に入り登録"
    aria-pressed="false">
    <?php if ($techno_is_sp_floating) : ?>
        <span class="single-recruit__buttons-icon jobs-keep-btn__icon" aria-hidden="true">
            <img src="<?php echo esc_url($techno_star_icon); ?>"
                alt="" width="24" height="24" loading="lazy" decoding="async">
        </span>
        <span class="jobs-keep-btn__text">キープ<br aria-hidden="true">する</span>
    <?php else : ?>
        <span class="c-btn__icon archive-recruit__btn-icon jobs-keep-btn__icon" aria-hidden="true">
            <img src="<?php echo esc_url($techno_star_icon); ?>"
                alt="" width="24" height="24" loading="lazy" decoding="async">
        </span>
        <span class="jobs-keep-btn__text">キープする</span>
    <?php endif; ?>
</button>
