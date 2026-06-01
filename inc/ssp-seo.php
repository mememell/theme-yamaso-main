<?php

/**
 * SEO SIMPLE PACK（SSP）向け title / description の上書き
 *
 * 文言の変更は各 techno_ssp_seo_*_config() の配列を編集してください。
 *
 * プレースホルダ（求人詳細・コラム詳細のみ置換）:
 * - {post_title} … 投稿タイトル
 * - {post_excerpt} … 抜粋（未入力時は本文から要約）
 * - {職種名} … recruit_job_type（techno_get_recruit_facet_labels）
 * - {勤務地} … 都道府県または広域（techno_get_recruit_location_display）
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * 404 用 SEO 文言（運用時はここを編集）
 *
 * @return array{title: string, description: string}
 */
function techno_ssp_seo_404_config(): array
{
    return array(
        'title' => 'ページが見つかりません｜株式会社ワールドインテック テクノ',
        'description' => 'お探しのページは見つかりませんでした。URLをご確認いただくか、TOPページから目的のページをお探しください。',
    );
}

/**
 * コラム一覧用 SEO 文言（運用時はここを編集）
 *
 * @return array{title: string, description: string}
 */
function techno_ssp_seo_column_config(): array
{
    return array(
        'title' => 'エンジニア転職・キャリア情報コラム｜機械・ハードウェア｜株式会社ワールドインテック テクノ',
        'description' => '未経験から機械エンジニア・ハードウェアエンジニアを目指す方へ。転職ノウハウやキャリア形成、業界情報をわかりやすく解説。株式会社ワールドインテック テクノが役立つ情報を発信しています。',
    );
}

/**
 * コラム詳細用 SEO 文言（運用時はここを編集）
 *
 * @return array{title: string, description: string}
 */
function techno_ssp_seo_column_single_config(): array
{
    return array(
        'title' => '{post_title}｜エンジニア転職・キャリア情報｜株式会社ワールドインテック テクノ',
        'description' => '{post_excerpt}',
    );
}

/**
 * 求人一覧用 SEO 文言（運用時はここを編集）
 *
 * @return array{title: string, description: string}
 */
function techno_ssp_seo_job_config(): array
{
    return array(
        'title' => 'エンジニア求人一覧｜機械・ハードウェア・未経験歓迎｜株式会社ワールドインテック テクノ',
        'description' => '未経験から機械エンジニア・ハードウェアエンジニアを目指せる求人を掲載。正社員案件を中心に、勤務地・年収・こだわり条件で検索可能。株式会社ワールドインテック テクノが安定したキャリア形成をサポートします。',
    );
}

/**
 * 求人詳細用 SEO 文言（運用時はここを編集）
 *
 * @return array{title: string, description: string}
 */
function techno_ssp_seo_job_single_config(): array
{
    return array(
        'title' => '{post_title}｜株式会社ワールドインテック テクノ',
        'description' => '{職種名}の求人情報。研修制度やサポート体制も充実。勤務地は{勤務地}。株式会社ワールドインテック テクノで安定したエンジニアキャリアをスタートできます。',
    );
}

/**
 * meta 用に抜粋テキストを取得（未入力時は本文から短く要約）
 */
function techno_ssp_seo_get_plain_excerpt(int $post_id): string
{
    $raw = (string) get_post_field('post_excerpt', $post_id);
    $plain = wp_strip_all_tags($raw);
    if ($plain !== '') {
        return $plain;
    }

    $content = (string) get_post_field('post_content', $post_id);
    $content = wp_strip_all_tags(strip_shortcodes($content));

    return $content !== '' ? wp_trim_words($content, 40, '…') : '';
}

/**
 * SSP プレースホルダ用の置換マップ（求人はタクソノミー／表示ヘルパーから取得）
 *
 * @return array<string, string>
 */
function techno_ssp_seo_build_placeholder_map(int $post_id): array
{
    $job_type = '';
    if (function_exists('techno_get_recruit_facet_labels')) {
        $job_type = (string) techno_get_recruit_facet_labels($post_id, 'recruit_job_type', 'job-type');
    }

    $location = '';
    if (function_exists('techno_get_recruit_location_display')) {
        $location = (string) techno_get_recruit_location_display($post_id);
    }

    return array(
        '{post_title}' => (string) get_the_title($post_id),
        '{post_excerpt}' => techno_ssp_seo_get_plain_excerpt($post_id),
        '{職種名}' => $job_type,
        '{勤務地}' => $location,
    );
}

/**
 * @param array{title: string, description: string} $config
 * @return array{title: string, description: string}
 */
function techno_ssp_seo_apply_config_placeholders(array $config, int $post_id): array
{
    $map = techno_ssp_seo_build_placeholder_map($post_id);

    return array(
        'title' => strtr($config['title'], $map),
        'description' => strtr($config['description'], $map),
    );
}

/**
 * SSP で上書きする title / description を返す（該当ページ以外は null）
 *
 * @return array{title: string, description: string}|null
 */
function techno_ssp_seo_resolve_context_config(): ?array
{
    if (is_404()) {
        return techno_ssp_seo_404_config();
    }

    if (is_singular('column')) {
        $post_id = (int) get_queried_object_id();
        if ($post_id > 0) {
            return techno_ssp_seo_apply_config_placeholders(techno_ssp_seo_column_single_config(), $post_id);
        }

        return null;
    }

    if (is_post_type_archive('column')) {
        return techno_ssp_seo_column_config();
    }

    $job_post_type = function_exists('techno_jobs_post_type') ? techno_jobs_post_type() : 'job';

    if (is_singular($job_post_type)) {
        $post_id = (int) get_queried_object_id();
        if ($post_id > 0) {
            return techno_ssp_seo_apply_config_placeholders(techno_ssp_seo_job_single_config(), $post_id);
        }

        return null;
    }

    if (is_post_type_archive($job_post_type)) {
        return techno_ssp_seo_job_config();
    }

    return null;
}

/**
 * @param string $ssp_title SSP が出力しようとしている title
 */
function techno_ssp_seo_filter_title(string $ssp_title): string
{
    $config = techno_ssp_seo_resolve_context_config();

    return $config !== null ? (string) $config['title'] : $ssp_title;
}

/**
 * @param string $ssp_description SSP が出力しようとしている description
 */
function techno_ssp_seo_filter_description(string $ssp_description): string
{
    $config = techno_ssp_seo_resolve_context_config();

    return $config !== null ? (string) $config['description'] : $ssp_description;
}

add_filter('ssp_output_title', 'techno_ssp_seo_filter_title');
add_filter('ssp_output_description', 'techno_ssp_seo_filter_description');
add_filter('ssp_output_og_title', 'techno_ssp_seo_filter_title');
add_filter('ssp_output_og_description', 'techno_ssp_seo_filter_description');
