<?php

/**
 * 求人一覧の静的 URL を XML サイトマップに登録
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * インデックス対象の静的一覧 URL を列挙
 *
 * @return array<int, array{loc: string, lastmod?: string}>
 */
function techno_jobs_sitemap_list_urls(): array
{
    if (!function_exists('techno_jobs_list_segment_map') || !function_exists('techno_jobs_term_list_url')) {
        return array();
    }

    $urls = array();

    foreach (techno_jobs_list_segment_map() as $_segment => $taxonomy) {
        $terms = get_terms(array(
            'taxonomy' => $taxonomy,
            'hide_empty' => false,
        ));
        if (is_wp_error($terms) || !is_array($terms)) {
            continue;
        }

        foreach ($terms as $term) {
            if (!$term instanceof WP_Term) {
                continue;
            }
            $urls[] = array(
                'loc' => techno_jobs_term_list_url($taxonomy, $term->slug),
            );
        }
    }

    return $urls;
}

/**
 * 求人一覧静的 URL 用サイトマッププロバイダ
 */
class Techno_Jobs_List_Sitemaps_Provider extends WP_Sitemaps_Provider
{
    public function __construct()
    {
        $this->name = 'jobs-lists';
        $this->object_type = 'jobs-list';
    }

    public function get_url_list($page_num, $object_subtype = ''): array
    {
        $entries = array();
        $page_num = max(1, (int) $page_num);

        if ($page_num > 1) {
            return $entries;
        }

        foreach (techno_jobs_sitemap_list_urls() as $item) {
            $entries[] = array(
                'loc' => $item['loc'],
            );
        }

        return $entries;
    }

    public function get_max_num_pages($object_subtype = ''): int
    {
        return techno_jobs_sitemap_list_urls() === array() ? 0 : 1;
    }

    public function get_object_subtypes(): array
    {
        return array();
    }
}

/**
 * カスタムプロバイダを登録
 */
function techno_jobs_register_list_sitemap_provider(): void
{
    if (!function_exists('wp_register_sitemap_provider')) {
        return;
    }

    wp_register_sitemap_provider('jobs-lists', new Techno_Jobs_List_Sitemaps_Provider());
}
add_action('wp_sitemaps_init', 'techno_jobs_register_list_sitemap_provider');
