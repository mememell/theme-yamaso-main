<?php
if (!defined('ABSPATH')) {
    exit;
}

$techno_part = wp_parse_args(
    isset($args) && is_array($args) ? $args : array(),
    array(
        'submit_text' => '検索する',
        'reset_text' => '条件を削除する',
        'show_reset' => true,
        'submit_modifier' => '',
    )
);

$techno_submit_class = 'search-condition__submit c-btn';
if ($techno_part['submit_modifier'] !== '') {
    $techno_submit_class .= ' ' . $techno_part['submit_modifier'];
}
?>
<div class="search-condition__actions">
    <button type="submit" class="<?php echo esc_attr($techno_submit_class); ?>">
        <span class="c-btn__text"><?php echo esc_html($techno_part['submit_text']); ?></span>
        <span class="c-btn__icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="45" height="8" viewBox="0 0 45 8" fill="none">
                <path d="M0 6.90527L43 6.90527L34 0.405272" stroke="white" />
            </svg>
        </span>
    </button>
    <?php if ($techno_part['show_reset']) : ?>
        <button type="button" class="search-condition__reset c-btn c-btn--inverse" data-search-condition-reset>
            <span class="c-btn__text"><?php echo esc_html($techno_part['reset_text']); ?></span>
        </button>
    <?php endif; ?>
</div>