<?php

/**
 * アーカイブ検索（求人・コラム）共通ヘルパー
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * アーカイブ検索の GET パラメータ（文字列・単一）
 */
function techno_archive_search_get_string(string $key, string $default = ''): string
{
    if (!isset($_GET[$key])) {
        return $default;
    }

    return sanitize_text_field(wp_unslash($_GET[$key]));
}

/**
 * 求人アーカイブの GET パラメータ（文字列・単一）
 */
function techno_recruit_search_get_string(string $key, string $default = ''): string
{
    return techno_archive_search_get_string($key, $default);
}

/**
 * フリーワードを空白区切りのトークンに分割（半角・全角スペース対応）
 *
 * @return string[]
 */
function techno_archive_search_parse_keyword_tokens(string $keyword): array
{
    $keyword = trim($keyword);
    if ($keyword === '') {
        return array();
    }

    $parts = preg_split('/[\s\x{3000}　]+/u', $keyword, -1, PREG_SPLIT_NO_EMPTY);
    if (!is_array($parts) || $parts === array()) {
        return array($keyword);
    }

    $tokens = array();
    foreach ($parts as $part) {
        $part = trim((string) $part);
        if ($part !== '') {
            $tokens[] = $part;
        }
    }

    return array_values(array_unique($tokens));
}

/**
 * コラムアーカイブのフリーワード GET パラメータ名（GTM 等の URL 計測用）
 */
function techno_column_search_keyword_param(): string
{
    return 'column-free-keyword';
}

/**
 * コラムアーカイブのページネーション用検索クエリ
 *
 * @return array<string, mixed>
 */
function techno_column_archived_search_pagination_args(): array
{
    $args = array();

    $keyword = techno_archive_search_get_string(techno_column_search_keyword_param());
    if ($keyword !== '') {
        $args[techno_column_search_keyword_param()] = $keyword;
    }

    return $args;
}

/**
 * コラムアーカイブのメインクエリに検索条件をマージする
 */
function techno_column_archive_pre_get_posts(WP_Query $query): void
{
    if (is_admin() || !$query->is_main_query() || !$query->is_post_type_archive('column')) {
        return;
    }

    $query->set('posts_per_page', 10);

    $keyword = techno_archive_search_get_string(techno_column_search_keyword_param());
    if ($keyword !== '') {
        $query->set('s', $keyword);
    }
}
add_action('pre_get_posts', 'techno_column_archive_pre_get_posts', 11);
