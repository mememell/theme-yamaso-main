<?php
/**
 * プライバシーポリシー ポップアップ（お問い合わせ CF7 等）
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * ポップアップ用マークアップをフッター直前に出力
 */
function techno_render_privacy_popup(): void
{
    if (!techno_should_render_privacy_popup()) {
        return;
    }
    get_template_part('template-parts/privacy/popup');
}
add_action('wp_footer', 'techno_render_privacy_popup', 5);

/**
 * ポップアップを読み込むページか
 */
function techno_should_render_privacy_popup(): bool
{
    return is_page('contact') || is_page_template('page-contact.php');
}

/**
 * プライバシーポリシー専用ページ URL か（ポップアップ化の対象リンク）
 */
function techno_is_privacy_policy_url(string $url): bool
{
    $url = trim($url);
    if ($url === '' || $url === '#') {
        return false;
    }

    // CF7 等の相対パス（/privacy-policy/）を絶対 URL に変換
    if (str_starts_with($url, '/') && !str_starts_with($url, '//')) {
        $url = home_url($url);
    }

    $path = wp_parse_url($url, PHP_URL_PATH);
    if (!is_string($path) || $path === '') {
        return false;
    }
    $path = untrailingslashit($path);
    $targets = array(
        untrailingslashit(wp_parse_url(home_url('/privacy-policy/'), PHP_URL_PATH) ?: ''),
        untrailingslashit(wp_parse_url(home_url('/privacy/'), PHP_URL_PATH) ?: ''),
    );

    return in_array($path, array_filter($targets), true);
}

/**
 * CF7 フォーム内のプライバシーポリシー a タグにポップアップ用クラスを付与（href はそのまま）
 */
function techno_cf7_privacy_popup_form_elements(string $html): string
{
    if (!techno_should_render_privacy_popup()) {
        return $html;
    }

    return (string) preg_replace_callback(
        '#<a\b([^>]*)>(.*?)</a>#isu',
        static function (array $matches): string {
            $attr_string = $matches[1];
            $label = $matches[2];

            if (!preg_match('/\bhref=(["\'])([^"\']*)\1/i', $attr_string, $href_match)) {
                return $matches[0];
            }

            $url = html_entity_decode($href_match[2], ENT_QUOTES, 'UTF-8');
            if (!techno_is_privacy_policy_url($url)) {
                return $matches[0];
            }

            if (str_contains($attr_string, 'js-privacy-popup-trigger')) {
                return $matches[0];
            }

            $class = 'privacy-popup__trigger js-privacy-popup-trigger';
            if (preg_match('/\bclass=(["\'])(.*?)\1/i', $attr_string, $class_match)) {
                $merged_class = esc_attr(trim($class_match[2] . ' ' . $class));
                $attr_string = (string) preg_replace(
                    '/\bclass=(["\'])(.*?)\1/i',
                    'class=$1' . $merged_class . '$1',
                    $attr_string,
                    1
                );
            } else {
                $attr_string .= ' class="' . esc_attr($class) . '"';
            }

            if (!str_contains($attr_string, 'data-privacy-popup-trigger')) {
                $attr_string .= ' data-privacy-popup-trigger';
            }

            return sprintf('<a%s>%s</a>', $attr_string, $label);
        },
        $html
    );
}
add_filter('wpcf7_form_elements', 'techno_cf7_privacy_popup_form_elements', 20);

/**
 * ポップアップ用スクリプト
 */
function techno_enqueue_privacy_popup_script(): void
{
    if (!techno_should_render_privacy_popup()) {
        return;
    }
    $path = get_theme_file_path('/assets/js/privacy-popup.js');
    $version = file_exists($path) ? (string) filemtime($path) : '1.0.0';
    wp_enqueue_script(
        'privacy-popup',
        get_theme_file_uri('/assets/js/privacy-popup.js'),
        array(),
        $version,
        true
    );
}
add_action('wp_enqueue_scripts', 'techno_enqueue_privacy_popup_script');
