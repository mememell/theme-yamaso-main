<?php
if (!defined('ABSPATH')) {
    exit;
}

$techno_part = wp_parse_args(
    isset($args) && is_array($args) ? $args : array(),
    array(
        'label' => 'エリアから探す',
        'trigger_id' => 'search-area-popup-trigger',
        'popup_id' => 'search-area-popup',
        'button_text' => '選択する',
        'has_selection' => false,
    )
);

$techno_select_btn_class = 'search-condition__select-btn';
if (!empty($techno_part['has_selection'])) {
    $techno_select_btn_class .= ' search-condition__select-btn--active';
}

$techno_select_aria_label = $techno_part['label'];
if (!empty($techno_part['has_selection'])) {
    $techno_select_aria_label .= '：' . $techno_part['button_text'];
}
?>
<div class="search-condition__group">
    <label class="search-condition__label search-condition__label--select"
        for="<?php echo esc_attr($techno_part['trigger_id']); ?>"><?php echo esc_html($techno_part['label']); ?></label>
    <div class="search-condition__field<?php echo !empty($techno_part['has_selection']) ? ' search-condition__field--area-active' : ''; ?>">
        <button type="button" id="<?php echo esc_attr($techno_part['trigger_id']); ?>"
            class="<?php echo esc_attr($techno_select_btn_class); ?>"
            aria-expanded="false" aria-controls="<?php echo esc_attr($techno_part['popup_id']); ?>"
            aria-haspopup="dialog"
            aria-label="<?php echo esc_attr($techno_select_aria_label); ?>"
            <?php if (!empty($techno_part['has_selection'])) : ?>
                title="<?php echo esc_attr($techno_part['button_text']); ?>"
            <?php endif; ?>><span class="search-condition__select-btn-text"><?php echo esc_html($techno_part['button_text']); ?></span></button>
    </div>
</div>
