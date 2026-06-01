<?php

/**
 * 求人一覧の SEO（title / description / noindex / h1 文脈）
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * 検索軸（次元）の数をカウント（静的一覧は 1 軸）
 */
function techno_jobs_search_dimension_count(): int
{
    if (function_exists('techno_jobs_resolve_list_context')) {
        $static = techno_jobs_resolve_list_context();
        if ($static !== null && empty($static['invalid'])) {
            return 1;
        }
    }

    $count = 0;

    if (function_exists('techno_recruit_search_get_string') && function_exists('techno_recruit_search_keyword_param')) {
        if (techno_recruit_search_get_string(techno_recruit_search_keyword_param()) !== '') {
            $count++;
        }
    }

    if (empty($_GET['all_area'])) {
        if (function_exists('techno_recruit_search_get_slug_array')) {
            if (techno_recruit_search_get_slug_array('work_area') !== array()) {
                $count++;
            }
            if (techno_recruit_search_get_slug_array('prefecture') !== array()) {
                $count++;
            }
        }
    }

    if (function_exists('techno_recruit_search_facet_param_map') && function_exists('techno_recruit_search_get_facet_slug_array')) {
        foreach (techno_recruit_search_facet_param_map() as $param => $_taxonomy) {
            if (techno_recruit_search_get_facet_slug_array($param) !== array()) {
                $count++;
            }
        }
    }

    return $count;
}

/**
 * 4 軸以上の検索結果は noindex
 */
function techno_jobs_should_noindex(): bool
{
    if (!is_post_type_archive(techno_jobs_post_type())) {
        return false;
    }

    return techno_jobs_search_dimension_count() >= 4;
}

/**
 * GET 検索の表示ラベル配列を組み立て
 *
 * @return string[]
 */
function techno_jobs_build_search_label_parts(): array
{
    $parts = array();

    if (function_exists('techno_recruit_search_get_string') && function_exists('techno_recruit_search_keyword_param')) {
        $keyword = techno_recruit_search_get_string(techno_recruit_search_keyword_param());
        if ($keyword !== '') {
            $parts[] = $keyword;
        }
    }

    if (empty($_GET['all_area']) && function_exists('techno_recruit_search_get_slug_array')) {
        foreach (techno_recruit_search_get_slug_array('work_area') as $slug) {
            $term = get_term_by('slug', $slug, 'recruit_work_area');
            if ($term instanceof WP_Term) {
                $parts[] = $term->name;
            }
        }
        foreach (techno_recruit_search_get_slug_array('prefecture') as $slug) {
            $term = get_term_by('slug', $slug, 'recruit_prefecture');
            if ($term instanceof WP_Term) {
                $parts[] = $term->name;
            }
        }
    }

    if (function_exists('techno_recruit_search_facet_param_map') && function_exists('techno_recruit_search_get_facet_slug_array')) {
        foreach (techno_recruit_search_facet_param_map() as $param => $taxonomy) {
            foreach (techno_recruit_search_get_facet_slug_array($param) as $slug) {
                $term = get_term_by('slug', $slug, $taxonomy);
                if ($term instanceof WP_Term) {
                    $parts[] = $term->name;
                }
            }
        }
    }

    return $parts;
}

/**
 * 求人一覧の見出し・title・description 文脈
 *
 * @return array{h1: string, title: string, description: string, noindex: bool}
 */
function techno_jobs_archive_heading_context(): array
{
    $site_name = get_bloginfo('name');

    if (function_exists('techno_jobs_is_keep_list_view') && techno_jobs_is_keep_list_view()) {
        $h1 = 'キープ中の求人';

        return array(
            'h1' => $h1,
            'title' => $h1 . '｜' . $site_name,
            'description' => 'キープした求人情報の一覧です。',
            'noindex' => true,
        );
    }

    if (function_exists('techno_jobs_resolve_list_context')) {
        $static = techno_jobs_resolve_list_context();
        if ($static !== null && empty($static['invalid'])) {
            $h1 = $static['label'] . 'の求人一覧';

            return array(
                'h1' => $h1,
                'title' => $h1 . '｜' . $site_name,
                'description' => $static['label'] . 'の求人情報を掲載しています。',
                'noindex' => false,
            );
        }
    }

    if (techno_jobs_should_noindex()) {
        return array(
            'h1' => '求人検索結果',
            'title' => '求人検索結果｜' . $site_name,
            'description' => '',
            'noindex' => true,
        );
    }

    $parts = techno_jobs_build_search_label_parts();
    if ($parts === array()) {
        return array(
            'h1' => '求人一覧',
            'title' => '求人一覧｜' . $site_name,
            'description' => '求人情報の一覧です。',
            'noindex' => false,
        );
    }

    $joined = implode(' × ', $parts);
    $h1 = $joined . 'の求人';

    return array(
        'h1' => $h1,
        'title' => $h1 . '｜' . $site_name,
        'description' => $joined . 'の条件に合う求人情報です。',
        'noindex' => false,
    );
}

/**
 * @param array<string, bool|string> $robots
 * @return array<string, bool|string>
 */
function techno_jobs_wp_robots(array $robots): array
{
    if (techno_jobs_should_noindex()) {
        $robots['noindex'] = true;
        $robots['follow'] = true;
    }

    return $robots;
}
add_filter('wp_robots', 'techno_jobs_wp_robots');

/**
 * @param array<string, string> $title
 * @return array<string, string>
 */
function techno_jobs_document_title_parts(array $title): array
{
    if (!is_post_type_archive(techno_jobs_post_type())) {
        return $title;
    }

    $context = techno_jobs_archive_heading_context();
    $segments = explode('｜', $context['title'], 2);
    $title['title'] = $segments[0];
    if (isset($segments[1]) && $segments[1] !== '') {
        $title['site'] = $segments[1];
    }

    return $title;
}
add_filter('document_title_parts', 'techno_jobs_document_title_parts');

/**
 * meta description を出力
 */
function techno_jobs_output_meta_description(): void
{
    if (!is_post_type_archive(techno_jobs_post_type())) {
        return;
    }

    $context = techno_jobs_archive_heading_context();
    if ($context['description'] === '' || $context['noindex']) {
        return;
    }

    echo '<meta name="description" content="' . esc_attr($context['description']) . '">' . "\n";
}
add_action('wp_head', 'techno_jobs_output_meta_description', 1);

/**
 * 求人関連ページのパンくずで CPT アーカイブ名（求人）を「求人検索」に差し替える
 *
 * @param string           $title
 * @param array<int,mixed> $type
 * @param int|null         $id
 * @return string
 */
function techno_jobs_bcn_breadcrumb_title(string $title, $type, $id): string
{
    if (!function_exists('techno_jobs_post_type') || !is_array($type)) {
        return $title;
    }

    $job_type = techno_jobs_post_type();
    $is_job_archive_crumb = in_array('post-' . $job_type . '-archive', $type, true);
    $is_job_root_crumb = in_array($job_type . '-root', $type, true);

    if ($is_job_archive_crumb || $is_job_root_crumb) {
        return '求人検索';
    }

    return $title;
}
add_filter('bcn_breadcrumb_title', 'techno_jobs_bcn_breadcrumb_title', 10, 3);

/**
 * 職種ファセットの GET パラメータ名
 */
function techno_jobs_breadcrumb_job_type_param(): string
{
    return 'job-facet-job-type';
}

/**
 * 現在の求人検索 URL（静的一覧・GET 検索）
 */
function techno_jobs_current_job_search_url(): string
{
    if (function_exists('techno_jobs_resolve_list_context')) {
        $static = techno_jobs_resolve_list_context();
        if ($static !== null && empty($static['invalid'])) {
            return techno_jobs_term_list_url($static['taxonomy'], $static['term']->slug);
        }
    }

    $base = function_exists('techno_jobs_archive_base_url')
        ? techno_jobs_archive_base_url()
        : home_url('/job/');
    $args = function_exists('techno_recruit_archived_search_pagination_args')
        ? techno_recruit_archived_search_pagination_args()
        : array();

    if ($args === array()) {
        return $base;
    }

    return add_query_arg($args, $base);
}

/**
 * 累積した検索クエリからパンくず用 URL を組み立てる（可能なら静的一覧 URL）
 *
 * @param array<string, mixed> $cumulative
 */
function techno_jobs_breadcrumb_url_for_search_state(array $cumulative): string
{
    $base = function_exists('techno_jobs_archive_base_url')
        ? techno_jobs_archive_base_url()
        : home_url('/job/');

    if ($cumulative === array()) {
        return $base;
    }

    $job_type_param = techno_jobs_breadcrumb_job_type_param();
    $has_work_area = !empty($cumulative['work_area']);
    $has_prefecture = !empty($cumulative['prefecture']);
    $has_location = $has_work_area || $has_prefecture;
    $has_job_type = !empty($cumulative[$job_type_param]);

    if (
        !$has_job_type
        && !$has_work_area
        && $has_prefecture
        && is_array($cumulative['prefecture'])
        && count($cumulative['prefecture']) === 1
        && function_exists('techno_jobs_term_list_url')
    ) {
        return techno_jobs_term_list_url('recruit_prefecture', (string) $cumulative['prefecture'][0]);
    }

    if (
        !$has_location
        && $has_job_type
        && is_array($cumulative[$job_type_param])
        && count($cumulative[$job_type_param]) === 1
        && function_exists('techno_jobs_term_list_url')
    ) {
        return techno_jobs_term_list_url('recruit_job_type', (string) $cumulative[$job_type_param][0]);
    }

    return add_query_arg($cumulative, $base);
}

/**
 * 勤務地・職種のパンくず項目（表示順: 勤務地 → 職種）
 *
 * @return array<int, array{title: string, url: string}>
 */
function techno_jobs_collect_breadcrumb_search_items(): array
{
    if (function_exists('techno_jobs_resolve_list_context')) {
        $static = techno_jobs_resolve_list_context();
        if ($static !== null && empty($static['invalid'])) {
            return array(
                array(
                    'title' => $static['label'],
                    'url' => techno_jobs_term_list_url($static['taxonomy'], $static['term']->slug),
                ),
            );
        }
    }

    if (
        !function_exists('techno_recruit_search_get_slug_array')
        || !function_exists('techno_recruit_search_get_facet_slug_array')
    ) {
        return array();
    }

    $items = array();
    $cumulative = array();
    $job_type_param = techno_jobs_breadcrumb_job_type_param();

    if (empty($_GET['all_area'])) {
        foreach (techno_recruit_search_get_slug_array('work_area') as $slug) {
            $term = get_term_by('slug', $slug, 'recruit_work_area');
            if (!$term instanceof WP_Term) {
                continue;
            }
            $cumulative['work_area'] = array_merge($cumulative['work_area'] ?? array(), array($slug));
            $items[] = array(
                'title' => $term->name,
                'url' => techno_jobs_breadcrumb_url_for_search_state($cumulative),
            );
        }

        foreach (techno_recruit_search_get_slug_array('prefecture') as $slug) {
            $term = get_term_by('slug', $slug, 'recruit_prefecture');
            if (!$term instanceof WP_Term) {
                continue;
            }
            $cumulative['prefecture'] = array_merge($cumulative['prefecture'] ?? array(), array($slug));
            $items[] = array(
                'title' => $term->name,
                'url' => techno_jobs_breadcrumb_url_for_search_state($cumulative),
            );
        }
    }

    foreach (techno_recruit_search_get_facet_slug_array($job_type_param) as $slug) {
        $term = get_term_by('slug', $slug, 'recruit_job_type');
        if (!$term instanceof WP_Term) {
            continue;
        }
        $cumulative[$job_type_param] = array_merge($cumulative[$job_type_param] ?? array(), array($slug));
        $items[] = array(
            'title' => $term->name,
            'url' => techno_jobs_breadcrumb_url_for_search_state($cumulative),
        );
    }

    return $items;
}

/**
 * Breadcrumb NavXT 用の検索条件パンくずを生成
 *
 * @param object             $trail  bcn_breadcrumb_trail
 * @param array<int, string> $types
 * @return object bcn_breadcrumb
 */
function techno_jobs_bcn_make_search_crumb($trail, string $title, string $url, array $types, bool $linked)
{
    $post_type = techno_jobs_post_type();
    $template = $linked
        ? ($trail->opt['Hpost_' . $post_type . '_template'] ?? bcn_breadcrumb::get_default_template())
        : ($trail->opt['Hpost_' . $post_type . '_template_no_anchor'] ?? bcn_breadcrumb::default_template_no_anchor);

    return new bcn_breadcrumb($title, $template, $types, $url, null, $linked);
}

/**
 * 求人検索一覧のパンくずに勤務地・職種を挿入（例: 求人検索 > 千葉 > 〇〇エンジニア）
 *
 * @param object $trail bcn_breadcrumb_trail
 */
function techno_jobs_bcn_after_fill($trail): void
{
    if (!($trail instanceof bcn_breadcrumb_trail) || !function_exists('techno_jobs_post_type') || !is_post_type_archive(techno_jobs_post_type())) {
        return;
    }

    if (function_exists('techno_jobs_is_keep_list_view') && techno_jobs_is_keep_list_view()) {
        return;
    }

    $search_items = techno_jobs_collect_breadcrumb_search_items();
    if ($search_items === array()) {
        return;
    }

    $post_type = techno_jobs_post_type();
    $archive_key = null;

    foreach ($trail->breadcrumbs as $key => $crumb) {
        if (!$crumb instanceof bcn_breadcrumb) {
            continue;
        }

        $types = $crumb->get_types();
        if (
            in_array('post-' . $post_type . '-archive', $types, true)
            || in_array($post_type . '-root', $types, true)
        ) {
            $archive_key = $key;
            break;
        }
    }

    if ($archive_key === null) {
        return;
    }

    $archive_url = function_exists('techno_jobs_archive_base_url')
        ? techno_jobs_archive_base_url()
        : home_url('/job/');
    $archive_template = $trail->opt['Hpost_' . $post_type . '_template'] ?? bcn_breadcrumb::get_default_template();
    $trail->breadcrumbs[$archive_key] = new bcn_breadcrumb(
        '求人検索',
        $archive_template,
        array('archive', 'post-' . $post_type . '-archive'),
        $archive_url,
        null,
        true
    );

    $insert_key = min(array_keys($trail->breadcrumbs)) - 1;
    $current_url = techno_jobs_current_job_search_url();
    $last_index = count($search_items) - 1;

    foreach ($search_items as $index => $item) {
        $is_last = ($index === $last_index);
        $types = array('techno-jobs-search-crumb');
        if ($is_last) {
            $types[] = 'current-item';
        }

        $trail->breadcrumbs[$insert_key] = techno_jobs_bcn_make_search_crumb(
            $trail,
            $item['title'],
            $is_last ? $current_url : $item['url'],
            $types,
            !$is_last
        );
        $insert_key--;
    }
}

if (class_exists('bcn_breadcrumb_trail') && class_exists('bcn_breadcrumb')) {
    add_action('bcn_after_fill', 'techno_jobs_bcn_after_fill');
}
