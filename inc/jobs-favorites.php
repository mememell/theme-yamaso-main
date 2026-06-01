<?php

/**
 * キープ求人（localStorage + 一覧クエリ）
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * キープ一覧表示フラグの GET パラメータ名
 */
function techno_jobs_keep_list_param(): string
{
    return 'job-keep';
}

/**
 * キープ求人 ID 配列の GET パラメータ名
 */
function techno_jobs_keep_id_param(): string
{
    return 'keep_id';
}

/**
 * キープ一覧表示中か
 */
function techno_jobs_is_keep_list_view(): bool
{
    return techno_recruit_search_get_string(techno_jobs_keep_list_param()) === '1';
}

/**
 * GET からキープ ID の生値を収集（keep_id[] / keep_id[0] / 重複 keep_id= に対応）
 *
 * @return string[]
 */
function techno_jobs_collect_keep_id_request_values(): array
{
    $param = techno_jobs_keep_id_param();
    $values = array();

    foreach (array($param . '[]', $param) as $key) {
        if (!isset($_GET[$key])) {
            continue;
        }
        $raw = wp_unslash($_GET[$key]);
        if (is_array($raw)) {
            foreach ($raw as $item) {
                $values[] = (string) $item;
            }
        } elseif ((string) $raw !== '') {
            $values[] = (string) $raw;
        }
    }

    foreach ($_GET as $key => $raw) {
        if (!is_string($key) || !preg_match('/^' . preg_quote($param, '/') . '\[\d+]$/', $key)) {
            continue;
        }
        $raw = wp_unslash($raw);
        if (is_array($raw)) {
            foreach ($raw as $item) {
                $values[] = (string) $item;
            }
        } elseif ((string) $raw !== '') {
            $values[] = (string) $raw;
        }
    }

    // 旧形式 keep_id=16&keep_id=41（$_GET では最後の1件しか残らない）
    if (isset($_SERVER['QUERY_STRING']) && is_string($_SERVER['QUERY_STRING']) && $_SERVER['QUERY_STRING'] !== '') {
        if (preg_match_all('/(?:^|&)' . preg_quote($param, '/') . '(?:\[\])?=([^&]*)/', $_SERVER['QUERY_STRING'], $matches)) {
            foreach ($matches[1] as $item) {
                $values[] = rawurldecode((string) $item);
            }
        }
    }

    return $values;
}

/**
 * リクエストからキープ求人 ID を取得（公開済み jobs のみ）
 *
 * @return int[]
 */
function techno_jobs_get_keep_ids_from_request(): array
{
    $ids = array();
    foreach (techno_jobs_collect_keep_id_request_values() as $item) {
        $id = (int) $item;
        if ($id <= 0) {
            continue;
        }
        $post = get_post($id);
        if (!$post instanceof WP_Post || $post->post_type !== techno_jobs_post_type() || $post->post_status !== 'publish') {
            continue;
        }
        $ids[] = $id;
    }

    return array_values(array_unique($ids));
}

/**
 * キープ求人一覧 URL
 *
 * @param int[] $post_ids
 */
function techno_jobs_keep_list_url(array $post_ids = array()): string
{
    $base = techno_jobs_archive_base_url();
    $args = array(
        techno_jobs_keep_list_param() => '1',
    );

    $id_param = techno_jobs_keep_id_param() . '[]';
    foreach ($post_ids as $id) {
        $id = (int) $id;
        if ($id > 0) {
            $args[$id_param][] = $id;
        }
    }

    return add_query_arg($args, $base);
}

/**
 * キープ一覧のメインクエリを絞り込む
 */
function techno_jobs_keep_list_pre_get_posts(WP_Query $query): void
{
    if (is_admin() || !$query->is_main_query() || !$query->is_post_type_archive(techno_jobs_post_type())) {
        return;
    }

    if (!techno_jobs_is_keep_list_view()) {
        return;
    }

    $keep_ids = techno_jobs_get_keep_ids_from_request();
    if ($keep_ids === array()) {
        $query->set('post__in', array(0));

        return;
    }

    $query->set('post__in', $keep_ids);
    $query->set('orderby', 'post__in');
    $query->set('posts_per_page', count($keep_ids));
}
add_action('pre_get_posts', 'techno_jobs_keep_list_pre_get_posts', 8);
