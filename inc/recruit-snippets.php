<?php
/**
 * 求人詳細用スニペット（応募までの流れ・入社後の流れ・CTA など）
 *
 * お客さん向け: ブロック追加から各ブロックを選ぶ（推奨）
 * - 求人CTA（相談・応募） → techno/recruit-cta
 * - 応募までの流れ → techno/recruit-application-flow
 * - 入社後の流れ → techno/recruit-after-flow
 */
if (! defined('ABSPATH')) {
    exit;
}

/**
 * 投稿本文に求人スニペット（ブロック／ショートコード）が含まれるか
 *
 * @param string|null $content post_content。未指定時は現在の投稿
 */
function techno_recruit_content_has_snippets(?string $content = null): bool
{
    if ($content === null) {
        $post_id = get_the_ID();
        if (! $post_id) {
            return false;
        }
        $content = (string) get_post_field('post_content', $post_id);
    }

    if ($content === '') {
        return false;
    }

    $markers = array(
        'techno/recruit-application-flow',
        'techno/recruit-after-flow',
        'techno/recruit-cta',
        'techno_recruit_application_flow',
        'techno_recruit_after_flow',
        'techno_recruit_cta',
    );

    foreach ($markers as $marker) {
        if (strpos($content, $marker) !== false) {
            return true;
        }
    }

    return false;
}

/**
 * 本文にスニペットが無い旧求人向けのフォールバック出力
 */
function techno_recruit_render_snippets_fallback(): void
{
    if (techno_recruit_content_has_snippets()) {
        return;
    }

    echo techno_render_recruit_content_application_flow();
    echo techno_render_recruit_content_after_flow();
    echo techno_render_recruit_content_cta();
}

/**
 * 新規求人のブロックテンプレート（並び替え・削除は自由）
 *
 * @return array<int, array<int, string>>
 */
function techno_recruit_block_editor_template(): array
{
    return array(
        array('techno/recruit-application-flow'),
        array('techno/recruit-after-flow'),
        array('techno/recruit-cta'),
    );
}

/**
 * 求人詳細 CTA ブロックを出力
 *
 * @param array<string, string>|string $atts consult_url, apply_url
 */
function techno_render_recruit_content_cta($atts = array()): string
{
    $atts = shortcode_atts(
        array(
            'consult_url' => '',
            'apply_url' => '',
        ),
        is_array($atts) ? $atts : array(),
        'techno_recruit_cta'
    );

    ob_start();
    get_template_part(
        'template-parts/recruit/recruit-content-cta',
        null,
        array(
            'consult_url' => $atts['consult_url'],
            'apply_url' => $atts['apply_url'],
        )
    );

    return (string) ob_get_clean();
}

/**
 * ショートコード [techno_recruit_cta]
 * ブロックエディタでは「ショートコード」ブロックに貼り付けて利用
 */
function techno_register_recruit_content_cta_shortcode(): void
{
    add_shortcode('techno_recruit_cta', 'techno_render_recruit_content_cta');
}

add_action('init', 'techno_register_recruit_content_cta_shortcode');

/**
 * ブロックエディタ用「求人CTA（相談・応募）」— 説明付きプレースホルダーを表示
 */
function techno_register_recruit_cta_block(): void
{
    if (! function_exists('register_block_type')) {
        return;
    }

    $script_path = get_theme_file_path('assets/js/recruit-cta-block.js');
    if (! is_readable($script_path)) {
        return;
    }

    wp_register_script(
        'techno-recruit-cta-block-editor',
        get_theme_file_uri('assets/js/recruit-cta-block.js'),
        array('wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n'),
        (string) filemtime($script_path)
    );

    register_block_type('techno/recruit-cta', array(
        'editor_script' => 'techno-recruit-cta-block-editor',
        'render_callback' => 'techno_render_recruit_content_cta',
    ));
}

add_action('init', 'techno_register_recruit_cta_block');

/**
 * 応募までの流れを出力
 */
function techno_render_recruit_content_application_flow($atts = array()): string
{
    ob_start();
    get_template_part(
        'template-parts/recruit/recruit-content-application-flow',
        null,
        is_array($atts) ? $atts : array()
    );

    return (string) ob_get_clean();
}

/**
 * ショートコード [techno_recruit_application_flow]
 */
function techno_register_recruit_application_flow_shortcode(): void
{
    add_shortcode('techno_recruit_application_flow', 'techno_render_recruit_content_application_flow');
}

add_action('init', 'techno_register_recruit_application_flow_shortcode');

/**
 * ブロックエディタ用「応募までの流れ」
 */
function techno_register_recruit_application_flow_block(): void
{
    if (! function_exists('register_block_type')) {
        return;
    }

    $script_path = get_theme_file_path('assets/js/recruit-application-flow-block.js');
    if (! is_readable($script_path)) {
        return;
    }

    wp_register_script(
        'techno-recruit-application-flow-block-editor',
        get_theme_file_uri('assets/js/recruit-application-flow-block.js'),
        array('wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n'),
        (string) filemtime($script_path)
    );

    register_block_type('techno/recruit-application-flow', array(
        'editor_script' => 'techno-recruit-application-flow-block-editor',
        'render_callback' => 'techno_render_recruit_content_application_flow',
    ));
}

add_action('init', 'techno_register_recruit_application_flow_block');

/**
 * 入社後の流れを出力
 */
function techno_render_recruit_content_after_flow($atts = array()): string
{
    ob_start();
    get_template_part('template-parts/recruit/recruit-content-after-flow', null, is_array($atts) ? $atts : array());

    return (string) ob_get_clean();
}

/**
 * ショートコード [techno_recruit_after_flow]
 */
function techno_register_recruit_after_flow_shortcode(): void
{
    add_shortcode('techno_recruit_after_flow', 'techno_render_recruit_content_after_flow');
}

add_action('init', 'techno_register_recruit_after_flow_shortcode');

/**
 * ブロックエディタ用「入社後の流れ」
 */
function techno_register_recruit_after_flow_block(): void
{
    if (! function_exists('register_block_type')) {
        return;
    }

    $script_path = get_theme_file_path('assets/js/recruit-after-flow-block.js');
    if (! is_readable($script_path)) {
        return;
    }

    wp_register_script(
        'techno-recruit-after-flow-block-editor',
        get_theme_file_uri('assets/js/recruit-after-flow-block.js'),
        array('wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n'),
        (string) filemtime($script_path)
    );

    register_block_type('techno/recruit-after-flow', array(
        'editor_script' => 'techno-recruit-after-flow-block-editor',
        'render_callback' => 'techno_render_recruit_content_after_flow',
    ));
}

add_action('init', 'techno_register_recruit_after_flow_block');

/**
 * ショートコードプレビュー用の補足ラベルHTML
 *
 * @param string $label
 * @param string $description
 */
function techno_recruit_snippet_editor_hint_html(string $label, string $description): string
{
    return '<p class="techno-recruit-snippet-shortcode-hint" role="note">'
        . '<strong>' . esc_html($label) . '</strong> — ' . esc_html($description)
        . '</p>';
}

/**
 * 管理画面のショートコードブロックプレビュー時に補足ラベルを付与
 *
 * @param string               $content
 * @param array<string, mixed> $block
 */
function techno_recruit_snippet_shortcode_editor_hints(string $content, array $block): string
{
    if (($block['blockName'] ?? '') !== 'core/shortcode') {
        return $content;
    }

    if (! (defined('REST_REQUEST') && REST_REQUEST)) {
        return $content;
    }

    $inner = (string) ($block['innerHTML'] ?? '');
    $hints = array(
        'techno_recruit_cta' => array(
            'label' => '求人CTA（相談・応募）',
            'description' => '公開ページでは相談・応募ボタンエリアが表示されます。',
        ),
        'techno_recruit_application_flow' => array(
            'label' => '応募までの流れ',
            'description' => '公開ページでは応募から内定までの4ステップとWeb応募ボタンが表示されます。',
        ),
        'techno_recruit_after_flow' => array(
            'label' => '入社後の流れ',
            'description' => '公開ページでは入社から配属・業務開始までのステップが表示されます。',
        ),
    );

    foreach ($hints as $tag => $meta) {
        if (strpos($inner, $tag) === false) {
            continue;
        }

        return techno_recruit_snippet_editor_hint_html($meta['label'], $meta['description']) . $content;
    }

    return $content;
}

add_filter('render_block', 'techno_recruit_snippet_shortcode_editor_hints', 10, 2);

/**
 * ブロック編集UI用スタイル（iframe 外のプレースホルダー）
 */
function techno_enqueue_recruit_snippet_block_editor_assets(): void
{
    $css_path = get_theme_file_path('assets/css/recruit-snippet-block-editor.css');
    if (! is_readable($css_path)) {
        return;
    }

    wp_enqueue_style(
        'techno-recruit-snippet-block-editor',
        get_theme_file_uri('assets/css/recruit-snippet-block-editor.css'),
        array('wp-edit-blocks'),
        (string) filemtime($css_path)
    );
}

add_action('enqueue_block_editor_assets', 'techno_enqueue_recruit_snippet_block_editor_assets');
