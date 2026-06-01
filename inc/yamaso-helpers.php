<?php

/**
 * 山装 Web サイト向けヘルパー
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * 主要 URL を返す
 */
function yamaso_url(string $path = ''): string
{
    return home_url('/' . ltrim($path, '/'));
}

/**
 * MVP 用サブページの共通ラッパー（開始）
 *
 * @param array{
 *   class?: string,
 *   title?: string,
 *   heading?: string,
 *   lead?: string
 * } $args
 */
function yamaso_page_start(array $args = array()): void
{
    $class = $args['class'] ?? 'sub-page';
    $title = $args['title'] ?? get_the_title();
    $heading = $args['heading'] ?? $title;

    echo '<main class="' . esc_attr($class) . '">';
    get_template_part('template-parts/breadnav');
    echo '<div class="' . esc_attr($class) . '__inner">';
    echo '<h1 class="' . esc_attr($class) . '__title">' . esc_html($heading) . '</h1>';

    if (!empty($args['lead'])) {
        echo '<p class="' . esc_attr($class) . '__lead">' . esc_html($args['lead']) . '</p>';
    }

    echo '<div class="' . esc_attr($class) . '__content">';
}

/**
 * MVP 用サブページの共通ラッパー（終了）
 *
 * @param array{class?: string} $args
 */
function yamaso_page_end(array $args = array()): void
{
    $class = $args['class'] ?? 'sub-page';

    echo '</div><!-- .' . esc_attr($class) . '__content -->';
    echo '</div><!-- .' . esc_attr($class) . '__inner -->';
    echo '</main>';
}

/**
 * アーカイブページの共通ラッパー（開始）
 *
 * @param array{
 *   class?: string,
 *   title?: string,
 *   lead?: string
 * } $args
 */
function yamaso_archive_start(array $args = array()): void
{
    $class = $args['class'] ?? 'archive-page';
    $title = $args['title'] ?? post_type_archive_title('', false);

    echo '<main class="' . esc_attr($class) . '">';
    get_template_part('template-parts/breadnav');
    echo '<div class="' . esc_attr($class) . '__inner">';
    echo '<h1 class="' . esc_attr($class) . '__title">' . esc_html($title) . '</h1>';

    if (!empty($args['lead'])) {
        echo '<p class="' . esc_attr($class) . '__lead">' . esc_html($args['lead']) . '</p>';
    }

    echo '<div class="' . esc_attr($class) . '__list">';
}

/**
 * アーカイブページの共通ラッパー（終了）
 *
 * @param array{class?: string} $args
 */
function yamaso_archive_end(array $args = array()): void
{
    $class = $args['class'] ?? 'archive-page';

    echo '</div><!-- .' . esc_attr($class) . '__list -->';
    get_template_part('template-parts/pagenation');
    echo '</div><!-- .' . esc_attr($class) . '__inner -->';
    echo '</main>';
}
