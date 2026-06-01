<?php
if (!defined('ABSPATH')) {
    exit;
}

$techno_part = wp_parse_args(
    isset($args) && is_array($args) ? $args : array(),
    array(
        'all_area' => false,
        'work_selected' => array(),
    )
);

$techno_work_area_labels = function_exists('techno_recruit_acf_work_area_choices')
    ? techno_recruit_acf_work_area_choices()
    : array();

$techno_work_areas = array(
    'kyushu-okinawa' => 'work-area-kyushu-okinawa',
    'chugoku' => 'work-area-chugoku',
    'hokuriku-koshinetsu' => 'work-area-hokuriku-koshinetsu',
    'hokkaido-tohoku' => 'work-area-hokkaido-tohoku',
    'shikoku' => 'work-area-shikoku',
    'kansai' => 'work-area-kansai',
    'tokai' => 'work-area-tokai',
    'kanto' => 'work-area-kanto',
);
?>
<fieldset class="search-condition__area">
    <div class="search-condition__area-head">
        <legend class="search-condition__label search-condition__label--select">勤務地から探す</legend>
        <label class="search-condition__all-area">
            <input type="checkbox" name="all_area" value="1" <?php checked($techno_part['all_area']); ?>>
            <span>全ての勤務地から探す</span>
        </label>
    </div>
    <div class="search-condition__area-grid">
        <?php foreach ($techno_work_areas as $techno_slug => $techno_input_id) : ?>
            <?php $techno_area_label = $techno_work_area_labels[$techno_slug] ?? $techno_slug; ?>
            <label for="<?php echo esc_attr($techno_input_id); ?>">
                <input id="<?php echo esc_attr($techno_input_id); ?>" type="checkbox" name="work_area[]"
                    value="<?php echo esc_attr($techno_slug); ?>"
                    data-area-label="<?php echo esc_attr($techno_area_label); ?>"
                    <?php checked(in_array($techno_slug, $techno_part['work_selected'], true)); ?>>
                <span class="screen-reader-text"><?php echo esc_html($techno_area_label); ?></span>
            </label>
        <?php endforeach; ?>
    </div>
</fieldset>
