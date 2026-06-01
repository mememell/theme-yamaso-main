<?php

/**
 * jobs 投稿タイプ移行後の後方互換エイリアス
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('techno_recruit_public_slug')) {
    /** @deprecated techno_jobs_public_slug を使用 */
    function techno_recruit_public_slug(): string
    {
        return techno_jobs_public_slug();
    }
}

if (!function_exists('techno_recruit_archive_base_url')) {
    /** @deprecated techno_jobs_archive_base_url を使用 */
    function techno_recruit_archive_base_url(): string
    {
        return techno_jobs_archive_base_url();
    }
}

if (!function_exists('techno_recruit_post_type')) {
    /** @deprecated techno_jobs_post_type を使用 */
    function techno_recruit_post_type(): string
    {
        return techno_jobs_post_type();
    }
}

if (!function_exists('techno_recruit_find_archive_url')) {
    /** @deprecated techno_jobs_find_archive_url を使用 */
    function techno_recruit_find_archive_url(array $query_args = []): string
    {
        return techno_jobs_find_archive_url($query_args);
    }
}
