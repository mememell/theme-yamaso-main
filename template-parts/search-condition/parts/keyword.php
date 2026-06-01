<?php
if (!defined('ABSPATH')) {
    exit;
}

$techno_part = wp_parse_args(
    isset($args) && is_array($args) ? $args : array(),
    array(
        'param' => '',
        'value' => '',
        'label' => 'フリーワード検索',
        'placeholder' => '',
        'input_id' => 'search-keyword',
    )
);

if ($techno_part['param'] === '') {
    return;
}
?>
<div class="search-condition__group">
    <label class="search-condition__label search-condition__label--keyword"
        for="<?php echo esc_attr($techno_part['input_id']); ?>"><?php echo esc_html($techno_part['label']); ?></label>
    <div class="search-condition__field">
        <input id="<?php echo esc_attr($techno_part['input_id']); ?>"
            name="<?php echo esc_attr($techno_part['param']); ?>" type="search"
            placeholder="<?php echo esc_attr($techno_part['placeholder']); ?>"
            value="<?php echo esc_attr($techno_part['value']); ?>">
    </div>
</div>
