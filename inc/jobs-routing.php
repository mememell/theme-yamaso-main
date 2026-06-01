<?php

/**
 * 求人一覧の静的 URL（/job/{segment}/{term}/）ルーティング
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * URL セグメント => タクソノミー slug
 *
 * @return array<string, string>
 */
function techno_jobs_list_segment_map(): array
{
    return array(
        'prefecture' => 'recruit_prefecture',
        'feature' => 'recruit_feature',
        'job-type' => 'recruit_job_type',
        'salary-band' => 'recruit_salary_band',
        'employment' => 'recruit_employment',
        'skill' => 'recruit_skill',
    );
}

/**
 * URL セグメントからタクソノミー slug を取得
 */
function techno_jobs_taxonomy_for_segment(string $segment): ?string
{
    $map = techno_jobs_list_segment_map();

    return $map[$segment] ?? null;
}

/**
 * タクソノミー slug から URL セグメントを取得
 */
function techno_jobs_segment_for_taxonomy(string $taxonomy): ?string
{
    foreach (techno_jobs_list_segment_map() as $segment => $tax) {
        if ($tax === $taxonomy) {
            return $segment;
        }
    }

    return null;
}

/**
 * find 用・1 軸条件の静的一覧 URL
 */
function techno_jobs_term_list_url(string $taxonomy, string $term_slug): string
{
    $segment = techno_jobs_segment_for_taxonomy($taxonomy);
    $term_slug = sanitize_title($term_slug);
    if ($segment === null || $term_slug === '') {
        return techno_jobs_archive_base_url();
    }

    return user_trailingslashit(home_url('/' . techno_jobs_public_slug() . '/' . $segment . '/' . $term_slug));
}

/**
 * 求人に紐づく都道府県で絞った一覧 URL（未設定時は求人検索トップ）
 */
function techno_jobs_prefecture_list_url_for_post(int $post_id): string
{
    $terms = function_exists('techno_get_recruit_taxonomy_terms')
        ? techno_get_recruit_taxonomy_terms($post_id, 'recruit_prefecture')
        : array();

    if ($terms !== array()) {
        $term = $terms[0];
        if ($term instanceof WP_Term && function_exists('techno_jobs_term_list_url')) {
            return techno_jobs_term_list_url('recruit_prefecture', $term->slug);
        }
    }

    return techno_jobs_archive_base_url();
}

/**
 * 現在リクエストが静的一覧かどうかを解決
 *
 * @return array{segment: string, taxonomy: string, term: WP_Term, label: string}|array{invalid: true}|null
 */
function techno_jobs_resolve_list_context(): ?array
{
    $segment = (string) get_query_var('jobs_list_segment');
    $term_slug = (string) get_query_var('jobs_list_term');
    if ($segment === '' || $term_slug === '') {
        return null;
    }

    $taxonomy = techno_jobs_taxonomy_for_segment($segment);
    if ($taxonomy === null) {
        return array('invalid' => true);
    }

    $term = get_term_by('slug', sanitize_title($term_slug), $taxonomy);
    if (!$term instanceof WP_Term) {
        return array('invalid' => true);
    }

    return array(
        'segment' => $segment,
        'taxonomy' => $taxonomy,
        'term' => $term,
        'label' => $term->name,
    );
}

/**
 * 静的一覧用 rewrite ルールを登録
 */
function techno_jobs_register_list_rewrite_rules(): void
{
    $segments = implode('|', array_keys(techno_jobs_list_segment_map()));
    $slug = preg_quote(techno_jobs_public_slug(), '/');

    add_rewrite_rule(
        '^' . $slug . '/(' . $segments . ')/([^/]+)/?$',
        'index.php?post_type=' . techno_jobs_post_type() . '&jobs_list_segment=$matches[1]&jobs_list_term=$matches[2]',
        'top'
    );
}
add_action('init', 'techno_jobs_register_list_rewrite_rules', 11);

/**
 * クエリ変数を登録
 *
 * @param string[] $vars
 * @return string[]
 */
function techno_jobs_register_list_query_vars(array $vars): array
{
    $vars[] = 'jobs_list_segment';
    $vars[] = 'jobs_list_term';

    return $vars;
}
add_filter('query_vars', 'techno_jobs_register_list_query_vars');

/**
 * 静的一覧リクエストを求人アーカイブとして解釈
 */
function techno_jobs_parse_static_list_query(WP_Query $query): void
{
    if (is_admin() || !$query->is_main_query()) {
        return;
    }

    $segment = $query->get('jobs_list_segment');
    $term_slug = $query->get('jobs_list_term');
    if ($segment === '' || $segment === false || $term_slug === '' || $term_slug === false) {
        return;
    }

    $query->set('post_type', techno_jobs_post_type());
    $query->is_home = false;
    $query->is_archive = true;
    $query->is_post_type_archive = true;
}
add_action('parse_query', 'techno_jobs_parse_static_list_query', 5);

/**
 * 静的一覧のメインクエリに tax_query を適用
 */
function techno_jobs_static_list_pre_get_posts(WP_Query $query): void
{
    if (is_admin() || !$query->is_main_query()) {
        return;
    }

    $context = techno_jobs_resolve_list_context();
    if ($context === null || !empty($context['invalid'])) {
        return;
    }

    if (!$query->is_post_type_archive(techno_jobs_post_type())) {
        return;
    }

    $query->set('posts_per_page', 6);
    $query->set('tax_query', array(
        array(
            'taxonomy' => $context['taxonomy'],
            'field' => 'slug',
            'terms' => array($context['term']->slug),
            'operator' => 'IN',
        ),
    ));
}
add_action('pre_get_posts', 'techno_jobs_static_list_pre_get_posts', 9);

/**
 * 不正なセグメント・タームは 404
 */
function techno_jobs_static_list_maybe_404(): void
{
    $segment = get_query_var('jobs_list_segment');
    if ($segment === '' || $segment === false) {
        return;
    }

    $context = techno_jobs_resolve_list_context();
    if ($context !== null && empty($context['invalid'])) {
        return;
    }

    global $wp_query;
    $wp_query->set_404();
    status_header(404);
    nocache_headers();
}
add_action('template_redirect', 'techno_jobs_static_list_maybe_404', 1);

/**
 * rewrite ルール追加後の初回フラッシュ
 */
function techno_jobs_maybe_flush_list_rewrite_rules(): void
{
    $version = 'job-list-rewrite-2026-05-20';
    if (get_option('techno_jobs_list_rewrite_version') === $version) {
        return;
    }

    flush_rewrite_rules(false);
    update_option('techno_jobs_list_rewrite_version', $version);
    delete_option('techno_jobs_list_rewrite_flushed');
}
add_action('init', 'techno_jobs_maybe_flush_list_rewrite_rules', 99);
