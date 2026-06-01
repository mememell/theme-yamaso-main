<?php

if (!defined('ABSPATH')) {
    exit;
}

//日付変更
add_filter('wpcf7_support_html5_fallback', '__return_true');

//Contact Form 7の自動整形を無効化
add_filter('wpcf7_autop_or_not', '__return_false');

/**
 * お問い合わせ項目の事前選択用 GET パラメータ名
 */
function techno_contact_inquiry_query_param(): string
{
    return 'job-inquiry';
}

/**
 * GET パラメータ値 => CF7 チェックボックスの value
 *
 * @return array<string, string>
 */
function techno_contact_inquiry_cf7_map(): array
{
    return array(
        'apply' => '応募する',
        'consult' => 'まずは相談する',
        'other' => 'その他',
    );
}

/**
 * 求人コンテキスト用 GET パラメータ名（CF7 の [hidden job_id] / [hidden job_title] と一致）
 */
function techno_contact_job_id_query_param(): string
{
    return 'job_id';
}

function techno_contact_job_title_query_param(): string
{
    return 'job_title';
}

/**
 * お問い合わせページ URL（お問い合わせ項目を事前選択）
 *
 * @param array<string, string> $extra_query job_id / job_title など
 */
function techno_contact_url_with_inquiry(string $type, string $contact_path = '/contact', array $extra_query = array()): string
{
    $map = techno_contact_inquiry_cf7_map();
    $base = home_url($contact_path);
    if (!isset($map[$type])) {
        return $base;
    }

    $query = array_merge(
        array(techno_contact_inquiry_query_param() => $type),
        techno_contact_sanitize_job_query_args($extra_query)
    );

    return add_query_arg($query, $base);
}

/**
 * お問い合わせに渡す求人ID（ACF: recruit_job_number / 案件番号）
 */
function techno_contact_get_recruit_job_id(int $post_id): string
{
    if ($post_id <= 0 || !function_exists('techno_get_recruit_field')) {
        return '';
    }

    return (string) techno_get_recruit_field($post_id, 'recruit_job_number', '');
}

/**
 * 求人詳細からのお問い合わせ URL
 */
function techno_contact_url_for_recruit_job(string $type, int $post_id): string
{
    $extra = array();
    if ($post_id > 0) {
        $job_id = techno_contact_get_recruit_job_id($post_id);
        if ($job_id !== '') {
            $extra[techno_contact_job_id_query_param()] = $job_id;
        }

        $title = get_the_title($post_id);
        if ($title !== '') {
            $extra[techno_contact_job_title_query_param()] = $title;
        }
    }

    return techno_contact_url_with_inquiry($type, '/contact', $extra);
}

/**
 * @param array<string, mixed> $args
 * @return array<string, string>
 */
function techno_contact_sanitize_job_query_args(array $args): array
{
    $out = array();
    $id_key = techno_contact_job_id_query_param();
    $title_key = techno_contact_job_title_query_param();

    if (isset($args[$id_key]) && (string) $args[$id_key] !== '') {
        $out[$id_key] = sanitize_text_field((string) $args[$id_key]);
    }

    if (isset($args[$title_key]) && (string) $args[$title_key] !== '') {
        $out[$title_key] = sanitize_text_field((string) $args[$title_key]);
    }

    return $out;
}

/**
 * @return array{job_id: string, job_title: string}
 */
function techno_contact_get_job_prefill_from_request(): array
{
    $id_key = techno_contact_job_id_query_param();
    $title_key = techno_contact_job_title_query_param();
    $out = array(
        'job_id' => '',
        'job_title' => '',
    );

    if (isset($_GET[$id_key])) {
        $out['job_id'] = sanitize_text_field(wp_unslash((string) $_GET[$id_key]));
    }

    if (isset($_GET[$title_key])) {
        $out['job_title'] = sanitize_text_field(wp_unslash((string) $_GET[$title_key]));
    }

    return $out;
}

/**
 * お問い合わせフォームのチェックボックス初期値
 *
 * @return string[]
 */
function techno_contact_get_inquiry_prefill_values(): array
{
    $param = techno_contact_inquiry_query_param();
    if (!isset($_GET[$param])) {
        return array();
    }

    $key = sanitize_key(wp_unslash((string) $_GET[$param]));
    $map = techno_contact_inquiry_cf7_map();
    if (!isset($map[$key])) {
        return array();
    }

    return array($map[$key]);
}

/**
 * サンクスページで応募フローか（GET job-inquiry=apply）
 */
function techno_thanks_is_apply_inquiry(): bool
{
    $param = techno_contact_inquiry_query_param();
    if (!isset($_GET[$param])) {
        return false;
    }

    return sanitize_key(wp_unslash((string) $_GET[$param])) === 'apply';
}

/**
 * サンクスページの見出し・本文用ラベル（お問い合わせ / ご応募）
 */
function techno_thanks_inquiry_label(): string
{
    return techno_thanks_is_apply_inquiry() ? 'ご応募' : 'お問い合わせ';
}

/**
 * お問い合わせ項目チェックボックスの事前選択スクリプト
 */
function techno_contact_enqueue_inquiry_script(): void
{
    if (!is_page('contact') && !is_page_template('page-contact.php')) {
        return;
    }

    $path = get_theme_file_path('/assets/js/contact-inquiry.js');
    $version = file_exists($path) ? (string) filemtime($path) : '1.0.0';
    wp_enqueue_script(
        'techno-contact-inquiry',
        get_theme_file_uri('/assets/js/contact-inquiry.js'),
        array(),
        $version,
        true
    );

    $techno_job_prefill = techno_contact_get_job_prefill_from_request();
    $techno_inquiry_map = techno_contact_inquiry_cf7_map();
    wp_localize_script('techno-contact-inquiry', 'technoContactInquiry', array(
        'param' => techno_contact_inquiry_query_param(),
        'map' => $techno_inquiry_map,
        'values' => techno_contact_get_inquiry_prefill_values(),
        'jobIdParam' => techno_contact_job_id_query_param(),
        'jobTitleParam' => techno_contact_job_title_query_param(),
        'jobId' => $techno_job_prefill['job_id'],
        'jobTitle' => $techno_job_prefill['job_title'],
        'thanksUrl' => home_url('/thanks'),
        'applyInquiryKey' => 'apply',
        'applyCheckboxValue' => $techno_inquiry_map['apply'] ?? '応募する',
    ));
}
add_action('wp_enqueue_scripts', 'techno_contact_enqueue_inquiry_script');

