<?php

/**
 * 類似求人（同一都道府県）
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * 同一都道府県の求人を取得（最大 $limit 件）
 *
 * @return WP_Post[]
 */
function techno_jobs_get_similar_jobs(int $post_id, int $limit = 4): array
{
    $post_id = (int) $post_id;
    $limit = max(1, $limit);
    if ($post_id <= 0) {
        return array();
    }

    $terms = function_exists('techno_get_recruit_taxonomy_terms')
        ? techno_get_recruit_taxonomy_terms($post_id, 'recruit_prefecture')
        : array();
    if ($terms === array()) {
        return array();
    }

    $term_ids = array();
    foreach ($terms as $term) {
        if ($term instanceof WP_Term) {
            $term_ids[] = (int) $term->term_id;
        }
    }
    if ($term_ids === array()) {
        return array();
    }

    $query = new WP_Query(array(
        'post_type' => techno_jobs_post_type(),
        'post_status' => 'publish',
        'posts_per_page' => $limit,
        'post__not_in' => array($post_id),
        'orderby' => 'date',
        'order' => 'DESC',
        'no_found_rows' => true,
        'tax_query' => array(
            array(
                'taxonomy' => 'recruit_prefecture',
                'field' => 'term_id',
                'terms' => $term_ids,
                'operator' => 'IN',
            ),
        ),
    ));

    $posts = array();
    foreach ($query->posts as $found) {
        if ($found instanceof WP_Post) {
            $posts[] = $found;
        }
    }
    wp_reset_postdata();

    return $posts;
}
