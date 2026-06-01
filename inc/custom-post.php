<?php

/**
 * 求人カスタム投稿タイプ・タクソノミー（トップ求人タブ用）
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * 求人 CPT の投稿タイプ名（内部識別子）
 */
function techno_jobs_post_type(): string
{
    return 'job';
}

/**
 * 求人 CPT の公開 URL スラッグ（パーマリンク）
 */
function techno_jobs_public_slug(): string
{
    return 'job';
}

/**
 * 求人一覧アーカイブの URL（末尾スラッシュ付き）
 */
function techno_jobs_archive_base_url(): string
{
    $link = get_post_type_archive_link(techno_jobs_post_type());
    if (is_string($link) && $link !== '') {
        return $link;
    }

    return home_url('/' . techno_jobs_public_slug() . '/');
}

/**
 * 旧 post_type recruit の投稿を求人 CPT へ移行（1 回のみ）
 */
function techno_jobs_migrate_legacy_recruit_posts(): void
{
    if (get_option('techno_jobs_post_type_migrated') === '1') {
        return;
    }

    global $wpdb;
    $wpdb->update(
        $wpdb->posts,
        array('post_type' => techno_jobs_post_type()),
        array('post_type' => 'recruit'),
        array('%s'),
        array('%s')
    );

    update_option('techno_jobs_post_type_migrated', '1');
}
add_action('init', 'techno_jobs_migrate_legacy_recruit_posts', 4);

/**
 * post_type jobs を job へ移行（1 回のみ）
 */
function techno_jobs_migrate_post_type_jobs_to_job(): void
{
    if (get_option('techno_jobs_to_job_migrated') === '1') {
        return;
    }

    global $wpdb;
    $wpdb->update(
        $wpdb->posts,
        array('post_type' => 'job'),
        array('post_type' => 'jobs'),
        array('%s'),
        array('%s')
    );

    update_option('techno_jobs_to_job_migrated', '1');
}
add_action('init', 'techno_jobs_migrate_post_type_jobs_to_job', 5);

/**
 * 求人 CPT と関連タクソノミーを登録する
 */
function techno_register_jobs_cpt_and_taxonomy(): void
{
    $techno_jobs_post_type = techno_jobs_post_type();

    register_post_type($techno_jobs_post_type, array(
        'labels' => array(
            'name' => '求人',
            'singular_name' => '求人',
            'add_new' => '新規追加',
            'add_new_item' => '求人を追加',
            'edit_item' => '求人を編集',
            'new_item' => '新規求人',
            'view_item' => '求人を表示',
            'search_items' => '求人を検索',
            'not_found' => '求人情報はありません',
            'not_found_in_trash' => 'ゴミ箱に求人情報はありません',
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => techno_jobs_public_slug()),
        'menu_position' => 5,
        'menu_icon' => 'dashicons-businessperson',
        'supports' => array('title', 'thumbnail', 'editor', 'excerpt'),
        'show_in_rest' => true,
        'template' => function_exists('techno_recruit_block_editor_template')
            ? techno_recruit_block_editor_template()
            : array(),
        'template_lock' => false,
    ));

    $recruit_tax_shared = array(
        'public' => true,
        'hierarchical' => true,
        'show_admin_column' => true,
        'show_in_rest' => true,
        'show_ui' => true,
    );

    // ACF 求人情報メタボックス専用（標準メタボックス・ブロックエディタサイドバーは非表示＝保存競合防止）
    $recruit_tax_acf_only = array_merge($recruit_tax_shared, array(
        'meta_box_cb' => false,
        'show_in_rest' => false,
        'show_in_quick_edit' => false,
    ));

    register_taxonomy('recruit_tab', array($techno_jobs_post_type), array_merge($recruit_tax_shared, array(
        'labels' => array(
            'name' => '求人タブ',
            'singular_name' => '求人タブ',
            'search_items' => 'タブを検索',
            'all_items' => 'すべてのタブ',
            'edit_item' => 'タブを編集',
            'update_item' => 'タブを更新',
            'add_new_item' => '新規タブ',
            'new_item_name' => '新しいタブ名',
            'menu_name' => '求人タブ',
        ),
        'rewrite' => array('slug' => 'job-tab'),
    )));

    register_taxonomy('recruit_feature', array($techno_jobs_post_type), array_merge($recruit_tax_acf_only, array(
        'labels' => array(
            'name' => 'こだわり条件',
            'singular_name' => 'こだわり条件',
            'search_items' => 'こだわり条件を検索',
            'all_items' => 'すべてのこだわり条件',
            'edit_item' => 'こだわり条件を編集',
            'update_item' => 'こだわり条件を更新',
            'add_new_item' => 'こだわり条件を追加',
            'new_item_name' => '新しいこだわり条件',
            'menu_name' => 'こだわり条件',
        ),
        'rewrite' => array('slug' => 'job-feature'),
    )));

    register_taxonomy('recruit_job_type', array($techno_jobs_post_type), array_merge($recruit_tax_acf_only, array(
        'labels' => array(
            'name' => '職種',
            'singular_name' => '職種',
            'search_items' => '職種を検索',
            'all_items' => 'すべての職種',
            'edit_item' => '職種を編集',
            'update_item' => '職種を更新',
            'add_new_item' => '職種を追加',
            'new_item_name' => '新しい職種',
            'menu_name' => '職種',
        ),
        'rewrite' => array('slug' => 'job-job-type'),
    )));

    register_taxonomy('recruit_salary_band', array($techno_jobs_post_type), array_merge($recruit_tax_acf_only, array(
        'labels' => array(
            'name' => '初年度年収（区分）',
            'singular_name' => '初年度年収（区分）',
            'search_items' => '初年度年収区分を検索',
            'all_items' => 'すべての初年度年収区分',
            'edit_item' => '初年度年収区分を編集',
            'update_item' => '初年度年収区分を更新',
            'add_new_item' => '初年度年収区分を追加',
            'new_item_name' => '新しい初年度年収区分',
            'menu_name' => '初年度年収',
        ),
        'rewrite' => array('slug' => 'job-salary-band'),
    )));

    register_taxonomy('recruit_employment', array($techno_jobs_post_type), array_merge($recruit_tax_acf_only, array(
        'labels' => array(
            'name' => '雇用形態（検索）',
            'singular_name' => '雇用形態（検索）',
            'search_items' => '雇用形態を検索',
            'all_items' => 'すべての雇用形態',
            'edit_item' => '雇用形態を編集',
            'update_item' => '雇用形態を更新',
            'add_new_item' => '雇用形態を追加',
            'new_item_name' => '新しい雇用形態',
            'menu_name' => '雇用形態（検索）',
        ),
        'rewrite' => array('slug' => 'job-employment'),
    )));

    register_taxonomy('recruit_skill', array($techno_jobs_post_type), array_merge($recruit_tax_acf_only, array(
        'labels' => array(
            'name' => '経験・スキル',
            'singular_name' => '経験・スキル',
            'search_items' => '経験・スキルを検索',
            'all_items' => 'すべての経験・スキル',
            'edit_item' => '経験・スキルを編集',
            'update_item' => '経験・スキルを更新',
            'add_new_item' => '経験・スキルを追加',
            'new_item_name' => '新しい経験・スキル',
            'menu_name' => '経験・スキル',
        ),
        'rewrite' => array('slug' => 'job-skill'),
    )));

    register_taxonomy('recruit_work_area', array($techno_jobs_post_type), array_merge($recruit_tax_acf_only, array(
        'labels' => array(
            'name' => '勤務地・広域エリア',
            'singular_name' => '勤務地・広域エリア',
            'search_items' => '広域エリアを検索',
            'all_items' => 'すべての広域エリア',
            'edit_item' => '広域エリアを編集',
            'update_item' => '広域エリアを更新',
            'add_new_item' => '広域エリアを追加',
            'new_item_name' => '新しい広域エリア',
            'menu_name' => '勤務地・広域',
        ),
        'rewrite' => array('slug' => 'job-work-area'),
    )));

    register_taxonomy('recruit_prefecture', array($techno_jobs_post_type), array_merge($recruit_tax_acf_only, array(
        'labels' => array(
            'name' => '勤務地・都道府県',
            'singular_name' => '勤務地・都道府県',
            'search_items' => '都道府県を検索',
            'all_items' => 'すべての都道府県',
            'edit_item' => '都道府県を編集',
            'update_item' => '都道府県を更新',
            'add_new_item' => '都道府県を追加',
            'new_item_name' => '新しい都道府県',
            'menu_name' => '勤務地・県',
        ),
        'rewrite' => array('slug' => 'job-prefecture'),
    )));

    register_taxonomy('recruit_tag', array($techno_jobs_post_type), array_merge($recruit_tax_acf_only, array(
        'hierarchical' => false,
        'labels' => array(
            'name' => '求人タグ',
            'singular_name' => '求人タグ',
            'search_items' => '求人タグを検索',
            'all_items' => 'すべての求人タグ',
            'edit_item' => '求人タグを編集',
            'update_item' => '求人タグを更新',
            'add_new_item' => '求人タグを追加',
            'new_item_name' => '新しい求人タグ',
            'menu_name' => '求人タグ',
        ),
        'rewrite' => array('slug' => 'job-tag'),
    )));
}
add_action('init', 'techno_register_jobs_cpt_and_taxonomy');

/**
 * ACF「求人情報」からのみ編集するタクソノミー slug 一覧
 *
 * @return string[]
 */
function techno_recruit_acf_managed_taxonomies(): array
{
    return array(
        'recruit_tag',
        'recruit_work_area',
        'recruit_prefecture',
        'recruit_feature',
        'recruit_job_type',
        'recruit_salary_band',
        'recruit_employment',
        'recruit_skill',
    );
}

/**
 * ブロックエディタのタクソノミーパネル非表示（register 後の上書き漏れ対策）
 *
 * @param array<string, mixed> $args
 * @return array<string, mixed>
 */
function techno_recruit_filter_acf_managed_taxonomy_args(array $args, string $taxonomy): array
{
    if (!in_array($taxonomy, techno_recruit_acf_managed_taxonomies(), true)) {
        return $args;
    }

    $args['meta_box_cb'] = false;
    $args['show_in_rest'] = false;
    $args['show_in_quick_edit'] = false;

    return $args;
}
add_filter('register_taxonomy_args', 'techno_recruit_filter_acf_managed_taxonomy_args', 10, 2);

/**
 * @deprecated 後方互換。techno_register_jobs_cpt_and_taxonomy を使用してください。
 */
function techno_register_recruit_cpt_and_taxonomy(): void
{
    techno_register_jobs_cpt_and_taxonomy();
}

/**
 * 投稿に紐づくタクソノミータームを取得（名前昇順）
 *
 * @return WP_Term[]
 */
function techno_get_recruit_taxonomy_terms(int $post_id, string $taxonomy): array
{
    if (!taxonomy_exists($taxonomy)) {
        return array();
    }
    $terms = get_the_terms($post_id, $taxonomy);
    if (!is_array($terms) || is_wp_error($terms)) {
        return array();
    }
    usort($terms, static function ($a, $b) {
        return strcmp($a->name, $b->name);
    });
    return $terms;
}

/**
 * ターム名を区切り文字で連結（表示用）
 */
function techno_get_recruit_taxonomy_labels(int $post_id, string $taxonomy, string $separator = '、'): string
{
    $names = array_map(
        static function (WP_Term $term): string {
            return $term->name;
        },
        techno_get_recruit_taxonomy_terms($post_id, $taxonomy)
    );
    $names = array_values(array_filter($names, static function (string $name): bool {
        return $name !== '';
    }));
    return implode($separator, $names);
}

/**
 * 勤務地表示（都道府県 → なければ広域エリア）
 */
function techno_get_recruit_location_display(int $post_id): string
{
    $prefecture = techno_get_recruit_taxonomy_labels($post_id, 'recruit_prefecture');
    if ($prefecture !== '') {
        return $prefecture;
    }
    return techno_get_recruit_taxonomy_labels($post_id, 'recruit_work_area');
}

/**
 * 親タグスラッグ配下のタームのみ取得（末端タグのみ・名前昇順）
 *
 * @return WP_Term[]
 */
function techno_get_recruit_tag_terms_by_parent(int $post_id, string $parent_slug): array
{
    if (!taxonomy_exists('recruit_tag')) {
        return array();
    }
    $parent = get_term_by('slug', $parent_slug, 'recruit_tag');
    if (!$parent || is_wp_error($parent)) {
        return array();
    }
    $terms = get_the_terms($post_id, 'recruit_tag');
    if (!is_array($terms) || is_wp_error($terms)) {
        return array();
    }

    $parent_id = (int) $parent->term_id;
    $term_ids = array_map('intval', wp_list_pluck($terms, 'term_id'));
    $filtered = array();
    foreach ($terms as $term) {
        if (!$term instanceof WP_Term) {
            continue;
        }
        $ancestors = get_ancestors($term->term_id, 'recruit_tag', 'taxonomy');
        if (!in_array($parent_id, $ancestors, true) && (int) $term->parent !== $parent_id) {
            continue;
        }
        $children = get_term_children($term->term_id, 'recruit_tag');
        if (!is_wp_error($children) && $children !== array()) {
            $overlap = array_intersect(array_map('intval', $children), $term_ids);
            if ($overlap !== array()) {
                continue;
            }
        }
        $filtered[] = $term;
    }
    usort($filtered, static function ($a, $b) {
        return strcmp($a->name, $b->name);
    });
    return $filtered;
}

/**
 * 親タグ配下のターム名を連結
 */
function techno_get_recruit_tag_labels_by_parent(int $post_id, string $parent_slug, string $separator = '、'): string
{
    $names = array_map(
        static function (WP_Term $term): string {
            return $term->name;
        },
        techno_get_recruit_tag_terms_by_parent($post_id, $parent_slug)
    );
    return implode($separator, array_values(array_filter($names)));
}

/**
 * カード等のタグ表示用（こだわり条件 → 未設定時は求人タグ）
 *
 * @return WP_Term[]
 */
function techno_get_recruit_tag_terms(int $post_id): array
{
    $feature_terms = techno_get_recruit_taxonomy_terms($post_id, 'recruit_feature');
    if ($feature_terms !== array()) {
        return $feature_terms;
    }

    if (!taxonomy_exists('recruit_tag')) {
        return array();
    }
    $terms = get_the_terms($post_id, 'recruit_tag');
    if (!is_array($terms) || is_wp_error($terms)) {
        return array();
    }
    usort($terms, static function ($a, $b) {
        return strcmp($a->name, $b->name);
    });
    return $terms;
}

/**
 * 検索用タクソノミーの表示ラベル（旧 recruit_tag 親配下へのフォールバック付き）
 */
function techno_get_recruit_facet_labels(int $post_id, string $taxonomy, string $legacy_parent_slug = ''): string
{
    $labels = techno_get_recruit_taxonomy_labels($post_id, $taxonomy);
    if ($labels !== '') {
        return $labels;
    }
    if ($legacy_parent_slug !== '') {
        return techno_get_recruit_tag_labels_by_parent($post_id, $legacy_parent_slug);
    }
    return '';
}

/**
 * 雇用形態表示（検索用タクソノミー → 旧タグ → 未設定時は従来フィールド）
 */
function techno_get_recruit_employment_display(int $post_id, string $default = ''): string
{
    $from_taxonomy = techno_get_recruit_facet_labels($post_id, 'recruit_employment', 'employment-type');
    if ($from_taxonomy !== '') {
        return $from_taxonomy;
    }
    if (function_exists('techno_get_recruit_field')) {
        $legacy = techno_get_recruit_field($post_id, 'recruit_employment_type', '');
        if ($legacy !== '') {
            return (string) $legacy;
        }
    }
    return $default;
}

/**
 * 求人カードの年収表示用（recruit_salary_example のみ）
 *
 * @return array{prefix: string, highlight: string, suffix: string}|null 非表示時は null
 */
function techno_get_recruit_card_price_parts(int $post_id): ?array
{
    if (!function_exists('techno_get_recruit_field')) {
        return null;
    }

    $example = (string) techno_get_recruit_field($post_id, 'recruit_salary_example', '');
    if ($example === '') {
        return null;
    }

    return techno_parse_recruit_card_price_parts($example);
}

/**
 * 年収表示文字列をカード用パーツに分解（年収形式でない場合は null）
 *
 * @return array{prefix: string, highlight: string, suffix: string}|null
 */
function techno_parse_recruit_card_price_parts(string $raw): ?array
{
    $raw = trim(wp_strip_all_tags($raw));
    if ($raw === '') {
        return null;
    }

    if (preg_match('/^(?:年収\s*)?([0-9０-９][0-9０-９.,]*(?:[〜～\-－][0-9０-９][0-9０-９.,]*)?)\s*万円\s*$/u', $raw, $matches)) {
        return array(
            'prefix' => '年収',
            'highlight' => trim($matches[1]),
            'suffix' => '万円',
        );
    }

    if (preg_match('/^年収\s*([0-9０-９]+)\s*万円?\s*[〜～\-－]\s*([0-9０-９]+)\s*万円?\s*$/u', $raw, $matches)) {
        return array(
            'prefix' => '年収',
            'highlight' => $matches[1] . '〜' . $matches[2],
            'suffix' => '万円',
        );
    }

    return null;
}

/**
 * トップのタブ用タームを未登録なら作成する（data-target のスラッグと一致）
 */
function techno_recruit_seed_tab_terms(): void
{
    if (!taxonomy_exists('recruit_tab')) {
        return;
    }

    $terms = array(
        'new-recruit' => '新着求人',
        'recommended-recruit' => 'おすすめ求人',
        'no-experience-recruit' => '未経験歓迎求人',
    );

    foreach ($terms as $slug => $name) {
        if (!term_exists($slug, 'recruit_tab')) {
            wp_insert_term($name, 'recruit_tab', array('slug' => $slug));
        }
    }
}
add_action('init', 'techno_recruit_seed_tab_terms', 20);

/**
 * 求人検索・分類用タームを未登録なら作成する（スラッグは検索フォーム・ACF選択肢と一致）
 */
function techno_recruit_seed_search_taxonomy_terms(): void
{
    if (!function_exists('techno_recruit_acf_work_area_choices')
        || !function_exists('techno_recruit_acf_prefecture_choices')) {
        return;
    }

    foreach (techno_recruit_acf_work_area_choices() as $slug => $name) {
        if (!term_exists($slug, 'recruit_work_area')) {
            wp_insert_term($name, 'recruit_work_area', array('slug' => $slug));
            continue;
        }
        $techno_work_area_term = get_term_by('slug', $slug, 'recruit_work_area');
        if ($techno_work_area_term instanceof WP_Term && $techno_work_area_term->name !== $name) {
            wp_update_term((int) $techno_work_area_term->term_id, 'recruit_work_area', array('name' => $name));
        }
    }

    foreach (techno_recruit_acf_prefecture_choices() as $slug => $name) {
        if (!term_exists($slug, 'recruit_prefecture')) {
            wp_insert_term($name, 'recruit_prefecture', array('slug' => $slug));
        }
    }

    $features = array(
        'no-experience' => '未経験OK',
        'near-station' => '駅から近い',
        'training' => '研修あり',
    );
    foreach ($features as $slug => $name) {
        if (!term_exists($slug, 'recruit_feature')) {
            wp_insert_term($name, 'recruit_feature', array('slug' => $slug));
        }
    }
}
add_action('init', 'techno_recruit_seed_search_taxonomy_terms', 25);

/**
 * パーマリンク slug 変更時にリライトルールを再生成する
 */
function techno_recruit_maybe_flush_rewrite_rules(): void
{
    $version = 'job-post-type-2026-05-20';
    if (get_option('techno_recruit_rewrite_version') === $version) {
        return;
    }

    flush_rewrite_rules(false);
    update_option('techno_recruit_rewrite_version', $version);
}
add_action('init', 'techno_recruit_maybe_flush_rewrite_rules', 99);

/**
 * コラムカスタム投稿タイプを登録する
 */
function techno_register_column_cpt(): void
{
    register_post_type('column', array(
        'labels' => array(
            'name' => 'ブログ / コラム',
            'singular_name' => 'ブログ / コラム',
            'add_new' => '新規追加',
            'add_new_item' => 'ブログ / コラムを追加',
            'edit_item' => 'ブログ / コラムを編集',
            'new_item' => '新規コラム',
            'view_item' => 'ブログ / コラムを表示',
            'search_items' => 'コラムを検索',
            'not_found' => 'ブログ / コラムはありません',
            'not_found_in_trash' => 'ゴミ箱にコラムはありません',
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'column'),
        'menu_position' => 6,
        'menu_icon' => 'dashicons-welcome-write-blog',
        'supports' => array('title', 'thumbnail', 'editor', 'excerpt'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'techno_register_column_cpt');

/**
 * コラム用カテゴリタクソノミーを登録する
 */
function techno_register_column_taxonomy(): void
{
    register_taxonomy('column_category', array('column'), array(
        'labels' => array(
            'name' => 'コラムカテゴリ',
            'singular_name' => 'コラムカテゴリ',
            'search_items' => 'コラムカテゴリを検索',
            'all_items' => 'すべてのコラムカテゴリ',
            'edit_item' => 'コラムカテゴリを編集',
            'update_item' => 'コラムカテゴリを更新',
            'add_new_item' => 'コラムカテゴリを追加',
            'new_item_name' => '新しいコラムカテゴリ名',
            'menu_name' => 'コラムカテゴリ',
        ),
        'public' => true,
        'hierarchical' => true,
        'show_admin_column' => true,
        'show_in_rest' => true,
        'rewrite' => array('slug' => 'column-category'),
    ));
}
add_action('init', 'techno_register_column_taxonomy');