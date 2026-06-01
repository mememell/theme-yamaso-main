<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * コラム用ボタンブロックのレンダリング
 */
function techno_render_column_button_block($attributes)
{
    $text = isset($attributes['text']) ? trim((string) $attributes['text']) : '';
    $url = isset($attributes['url']) ? trim((string) $attributes['url']) : '';
    $open_in_new_tab = !empty($attributes['openInNewTab']);

    if ($text === '' || $url === '') {
        return '';
    }

    $icon_html = '<svg xmlns="http://www.w3.org/2000/svg" width="45" height="8" viewBox="0 0 45 8" fill="none"><path d="M0 6.90527L43 6.90527L34 0.405272" stroke="white" /></svg>';
    $target = $open_in_new_tab ? ' target="_blank" rel="noopener noreferrer"' : '';

    return sprintf(
        '<div class="single-column__editor-button"><a href="%1$s" class="c-btn single-column__content-body-btn"%2$s><span class="c-btn__text">%3$s</span><span class="c-btn__icon">%4$s</span></a></div>',
        esc_url($url),
        $target,
        esc_html($text),
        $icon_html
    );
}

/**
 * コラム用ボタンブロック登録
 */
function techno_register_column_button_block()
{
    if (!function_exists('register_block_type')) {
        return;
    }

    wp_register_script(
        'techno-column-button-block-editor',
        get_template_directory_uri() . '/assets/js/column-button-block.js',
        array('wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n'),
        filemtime(get_template_directory() . '/assets/js/column-button-block.js')
    );

    register_block_type('techno/column-button', array(
        'editor_script' => 'techno-column-button-block-editor',
        'render_callback' => 'techno_render_column_button_block',
        'attributes' => array(
            'text' => array(
                'type' => 'string',
                'default' => '',
            ),
            'url' => array(
                'type' => 'string',
                'default' => '',
            ),
            'openInNewTab' => array(
                'type' => 'boolean',
                'default' => false,
            ),
        ),
    ));
}
add_action('init', 'techno_register_column_button_block');
