<?php

/**
 * ACF ローカルフィールドグループ（求人 CPT）
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * 求人用フィールド値を取得（ACF 未読込時は post_meta を参照）
 *
 * @param int    $post_id 投稿 ID
 * @param string $name    ACF の name（recruit_*）
 * @param mixed  $default 空のときの既定値
 */
function techno_get_recruit_field(int $post_id, string $name, $default = '')
{
    if (function_exists('get_field')) {
        $value = get_field($name, $post_id);
        if ($value !== null && $value !== '' && $value !== false) {
            return $value;
        }
        return $default;
    }

    $meta = get_post_meta($post_id, $name, true);
    return ($meta !== '' && $meta !== null) ? $meta : $default;
}

/**
 * 求人検索フォームの work_area[] と一致する広域エリア選択肢
 *
 * @return array<string, string>
 */
function techno_recruit_acf_work_area_choices(): array
{
    return array(
        'kyushu-okinawa' => '九州・沖縄',
        'chugoku' => '中国',
        'hokuriku-koshinetsu' => '北陸・甲信越',
        'hokkaido-tohoku' => '北海道・東北',
        'shikoku' => '四国',
        'kansai' => '関西',
        'tokai' => '東海',
        'kanto' => '関東',
    );
}

/**
 * 都道府県スラッグ（検索の prefecture[] と一致）
 *
 * @return array<string, string>
 */
function techno_recruit_acf_prefecture_choices(): array
{
    return array(
        'hokkaido' => '北海道',
        'aomori' => '青森県',
        'iwate' => '岩手県',
        'miyagi' => '宮城県',
        'akita' => '秋田県',
        'yamagata' => '山形県',
        'fukushima' => '福島県',
        'ibaraki' => '茨城県',
        'tochigi' => '栃木県',
        'gunma' => '群馬県',
        'saitama' => '埼玉県',
        'chiba' => '千葉県',
        'tokyo' => '東京都',
        'kanagawa' => '神奈川県',
        'niigata' => '新潟県',
        'toyama' => '富山県',
        'ishikawa' => '石川県',
        'fukui' => '福井県',
        'yamanashi' => '山梨県',
        'nagano' => '長野県',
        'gifu' => '岐阜県',
        'shizuoka' => '静岡県',
        'aichi' => '愛知県',
        'mie' => '三重県',
        'shiga' => '滋賀県',
        'kyoto' => '京都府',
        'osaka' => '大阪府',
        'hyogo' => '兵庫県',
        'nara' => '奈良県',
        'wakayama' => '和歌山県',
        'tottori' => '鳥取県',
        'shimane' => '島根県',
        'okayama' => '岡山県',
        'hiroshima' => '広島県',
        'yamaguchi' => '山口県',
        'tokushima' => '徳島県',
        'kagawa' => '香川県',
        'ehime' => '愛媛県',
        'kochi' => '高知県',
        'fukuoka' => '福岡県',
        'saga' => '佐賀県',
        'nagasaki' => '長崎県',
        'kumamoto' => '熊本県',
        'oita' => '大分県',
        'miyazaki' => '宮崎県',
        'kagoshima' => '鹿児島県',
        'okinawa' => '沖縄県',
    );
}

/**
 * 求人検索フォームの employment と一致する内部キー
 *
 * @return array<string, string>
 */
function techno_recruit_acf_employment_key_choices(): array
{
    return array(
        'contract' => '契約社員',
        'fulltime' => '正社員',
        'parttime' => 'アルバイト・パート',
    );
}

/**
 * こだわり条件の GET パラメータ名（公開タクソノミー slug と衝突しないよう別名）
 *
 * @return array<string, string> param => taxonomy
 */
function techno_recruit_search_facet_param_map(): array
{
    return array(
        'job-facet-feature' => 'recruit_feature',
        'job-facet-job-type' => 'recruit_job_type',
        'job-facet-salary-band' => 'recruit_salary_band',
        'job-facet-employment' => 'recruit_employment',
        'job-facet-skill' => 'recruit_skill',
    );
}

/**
 * 検索フォームのこだわり条件行定義
 *
 * @return array<string, array{label: string, taxonomy: string}>
 */
function techno_recruit_search_facet_rows(): array
{
    $rows = array();
    $labels = array(
        'recruit_feature' => 'こだわり条件',
        'recruit_job_type' => '仕事内容（職種）',
        'recruit_salary_band' => '初年度年収',
        'recruit_employment' => '雇用形態',
        'recruit_skill' => '経験・スキル',
    );

    foreach (techno_recruit_search_facet_param_map() as $param => $taxonomy) {
        $rows[$param] = array(
            'label' => $labels[$taxonomy] ?? $taxonomy,
            'taxonomy' => $taxonomy,
        );
    }

    return $rows;
}

/**
 * 検索フォーム用ターム一覧（名前昇順）
 *
 * @return WP_Term[]
 */
function techno_recruit_search_facet_terms(string $taxonomy): array
{
    if (!taxonomy_exists($taxonomy)) {
        return array();
    }

    $terms = get_terms(array(
        'taxonomy' => $taxonomy,
        'hide_empty' => false,
        'orderby' => 'name',
        'order' => 'ASC',
    ));
    if (is_wp_error($terms) || !is_array($terms)) {
        return array();
    }

    return array_values(array_filter($terms, static function ($term): bool {
        return $term instanceof WP_Term;
    }));
}

/**
 * find テンプレート用アコーディオン定義（GET パラメータ => 表示設定）
 *
 * @return array<string, array{summary: string, taxonomy: string}>
 */
function techno_recruit_find_facet_accordions(): array
{
    $summaries = array(
        'job-facet-feature' => 'こだわり条件からお仕事を探す',
        'job-facet-job-type' => '仕事内容（職種）からお仕事を探す',
        'job-facet-salary-band' => '初年度年収からお仕事を探す',
        'job-facet-employment' => '雇用形態からお仕事を探す',
        'job-facet-skill' => '経験・スキルからお仕事を探す',
    );
    $accordions = array();

    foreach (techno_recruit_search_facet_param_map() as $param => $taxonomy) {
        $accordions[$param] = array(
            'summary' => $summaries[$param] ?? (($taxonomy) . 'からお仕事を探す'),
            'taxonomy' => $taxonomy,
        );
    }

    return $accordions;
}

/**
 * find テンプレート用・勤務地の地方区分と都道府県スラッグ
 *
 * @return array<string, array<string, string>> 地方名 => [ スラッグ => 表示名 ]
 */
function techno_recruit_find_prefecture_region_groups(): array
{
    $choices = techno_recruit_acf_prefecture_choices();
    $pick = static function (array $slugs) use ($choices): array {
        $group = array();
        foreach ($slugs as $slug) {
            if (isset($choices[$slug])) {
                $group[$slug] = $choices[$slug];
            }
        }
        return $group;
    };

    return array(
        '北海道' => $pick(array('hokkaido')),
        '東北' => $pick(array('aomori', 'iwate', 'miyagi', 'akita', 'yamagata', 'fukushima')),
        '北関東・甲信' => $pick(array('ibaraki', 'tochigi', 'gunma', 'yamanashi', 'nagano')),
        '首都圏' => $pick(array('saitama', 'chiba', 'tokyo', 'kanagawa')),
        '北陸' => $pick(array('niigata', 'toyama', 'ishikawa', 'fukui')),
        '東海' => $pick(array('gifu', 'shizuoka', 'aichi', 'mie')),
        '関西' => $pick(array('shiga', 'kyoto', 'osaka', 'hyogo', 'nara', 'wakayama')),
        '中国' => $pick(array('tottori', 'shimane', 'okayama', 'hiroshima', 'yamaguchi')),
        '四国' => $pick(array('tokushima', 'kagawa', 'ehime', 'kochi')),
        '九州・沖縄' => $pick(array(
            'fukuoka',
            'saga',
            'nagasaki',
            'kumamoto',
            'oita',
            'miyazaki',
            'kagoshima',
            'okinawa',
        )),
    );
}

/**
 * find テンプレート用・求人アーカイブ検索 URL
 *
 * @param array<string, mixed> $query_args add_query_arg に渡すクエリ
 */
function techno_jobs_find_archive_url(array $query_args = []): string
{
    $base = function_exists('techno_jobs_archive_base_url')
        ? techno_jobs_archive_base_url()
        : get_post_type_archive_link(function_exists('techno_jobs_post_type') ? techno_jobs_post_type() : 'job');
    if (!$base) {
        $base = home_url('/job/');
    }
    if ($query_args === array()) {
        return $base;
    }

    return add_query_arg($query_args, $base);
}

/**
 * ACF ローカルグループ登録
 */
function techno_register_acf_recruit_field_group(): void
{
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_techno_recruit',
        'title' => '求人情報',
        'fields' => array(
            array(
                'key' => 'field_techno_recruit_description',
                'label' => 'リード文',
                'name' => 'recruit_description',
                'type' => 'textarea',
                'instructions' => 'カード内の説明文（空の場合は抜粋を使用）',
                'rows' => 4,
                'new_lines' => 'br',
            ),
            array(
                'key' => 'field_techno_recruit_tax_tag',
                'label' => '求人タグ（表示）',
                'name' => 'recruit_tax_bind_tag',
                'type' => 'taxonomy',
                'taxonomy' => 'recruit_tag',
                'field_type' => 'multi_select',
                'instructions' => 'カード・スライダーに表示するタグ。検索分類は下記の検索用タクソノミーを使用します。',
                'allow_null' => 1,
                'return_format' => 'id',
                'add_term' => 1,
                'load_terms' => 1,
                'save_terms' => 1,
            ),
            array(
                'key' => 'field_techno_recruit_salary',
                'label' => '給与',
                'name' => 'recruit_salary',
                'type' => 'text',
                'placeholder' => '時給1500円～',
            ),
            array(
                'key' => 'field_techno_recruit_job_number',
                'label' => '案件番号・仕事NO',
                'name' => 'recruit_job_number',
                'type' => 'text',
                'instructions' => '単一求人の管理番号（一覧・詳細で参照できます）',
                'placeholder' => '例）54644-00',
            ),
            array(
                'key' => 'field_techno_recruit_case_updated',
                'label' => '案件更新日（表示用）',
                'name' => 'recruit_case_updated',
                'type' => 'date_picker',
                'display_format' => 'Y年m月d日',
                'return_format' => 'Y-m-d',
                'first_day' => 1,
            ),
            array(
                'key' => 'field_techno_recruit_salary_example',
                'label' => '年収例（表示用）',
                'name' => 'recruit_salary_example',
                'type' => 'text',
                'instructions' => '詳細ページ上部「年収例」に表示します。',
                'placeholder' => '例）500〜800万円',
            ),
            array(
                'key' => 'field_techno_recruit_monthly_salary_example',
                'label' => '月収例（表示用）',
                'name' => 'recruit_monthly_salary_example',
                'type' => 'text',
                'instructions' => '詳細ページ上部の補足（月収例）に表示します。「月収例：」はテンプレート側で付けます。',
                'placeholder' => '例）41万～66万円',
            ),
            array(
                'key' => 'field_techno_recruit_company_display_name',
                'label' => '企業名（表示用）',
                'name' => 'recruit_company_display_name',
                'type' => 'text',
                'instructions' => 'サイドバー「企業情報」等で使用する場合に入力',
                'placeholder' => '株式会社ワールドインテック',
            ),
            array(
                'key' => 'field_techno_recruit_tax_work_area',
                'label' => '広域エリア',
                'name' => 'recruit_tax_bind_work_area',
                'type' => 'taxonomy',
                'taxonomy' => 'recruit_work_area',
                'field_type' => 'multi_select',
                'allow_null' => 1,
                'return_format' => 'id',
                'add_term' => 0,
                'load_terms' => 1,
                'save_terms' => 1,
            ),
            array(
                'key' => 'field_techno_recruit_tax_prefecture',
                'label' => '都道府県',
                'name' => 'recruit_tax_bind_prefecture',
                'type' => 'taxonomy',
                'taxonomy' => 'recruit_prefecture',
                'field_type' => 'multi_select',
                'allow_null' => 1,
                'return_format' => 'id',
                'add_term' => 0,
                'load_terms' => 1,
                'save_terms' => 1,
            ),
            array(
                'key' => 'field_techno_recruit_tax_feature',
                'label' => '検索用・こだわり条件',
                'name' => 'recruit_tax_bind_feature',
                'type' => 'taxonomy',
                'taxonomy' => 'recruit_feature',
                'field_type' => 'checkbox',
                'allow_null' => 1,
                'return_format' => 'id',
                'add_term' => 1,
                'load_terms' => 1,
                'save_terms' => 1,
            ),
            array(
                'key' => 'field_techno_recruit_tax_job_type',
                'label' => '検索用・職種',
                'name' => 'recruit_tax_bind_job_type',
                'type' => 'taxonomy',
                'taxonomy' => 'recruit_job_type',
                'field_type' => 'checkbox',
                'allow_null' => 1,
                'return_format' => 'id',
                'add_term' => 1,
                'load_terms' => 1,
                'save_terms' => 1,
            ),
            array(
                'key' => 'field_techno_recruit_tax_salary_band',
                'label' => '検索用・初年度年収区分',
                'name' => 'recruit_tax_bind_salary_band',
                'type' => 'taxonomy',
                'taxonomy' => 'recruit_salary_band',
                'field_type' => 'checkbox',
                'allow_null' => 1,
                'return_format' => 'id',
                'add_term' => 1,
                'load_terms' => 1,
                'save_terms' => 1,
            ),
            array(
                'key' => 'field_techno_recruit_tax_employment',
                'label' => '検索用・雇用形態',
                'name' => 'recruit_tax_bind_employment',
                'type' => 'taxonomy',
                'taxonomy' => 'recruit_employment',
                'field_type' => 'select',
                'allow_null' => 1,
                'return_format' => 'id',
                'add_term' => 0,
                'load_terms' => 1,
                'save_terms' => 1,
            ),
            array(
                'key' => 'field_techno_recruit_tax_skill',
                'label' => '検索用・経験・スキル',
                'name' => 'recruit_tax_bind_skill',
                'type' => 'taxonomy',
                'taxonomy' => 'recruit_skill',
                'field_type' => 'checkbox',
                'allow_null' => 1,
                'return_format' => 'id',
                'add_term' => 1,
                'load_terms' => 1,
                'save_terms' => 1,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => function_exists('techno_jobs_post_type') ? techno_jobs_post_type() : 'job',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'active' => true,
    ));
}
add_action('acf/init', 'techno_register_acf_recruit_field_group');

/**
 * フリーワード検索の GET パラメータ名（GTM 等の URL 計測用。WordPress 標準の s とは別）
 */
function techno_recruit_search_keyword_param(): string
{
    return 'job-free-keyword';
}

/**
 * 求人アーカイブの GET パラメータ（スラッグ配列・チェックボックス群）
 *
 * @return string[]
 */
function techno_recruit_search_get_slug_array(string $key): array
{
    if (!isset($_GET[$key])) {
        return array();
    }
    $raw = wp_unslash($_GET[$key]);
    if (!is_array($raw)) {
        $raw = array($raw);
    }
    $out = array();
    foreach ($raw as $item) {
        $item = sanitize_title((string) $item);
        if ($item !== '') {
            $out[] = $item;
        }
    }
    return array_values(array_unique($out));
}

/**
 * ページネーション URL に載せる検索クエリ（空・デフォルトは省略）
 *
 * @return array<string, mixed>
 */
function techno_recruit_archived_search_pagination_args(): array
{
    $args = array();

    $keyword = techno_recruit_search_get_string(techno_recruit_search_keyword_param());
    if ($keyword !== '') {
        $args[techno_recruit_search_keyword_param()] = $keyword;
    }

    if (!empty($_GET['all_area'])) {
        $args['all_area'] = '1';
    } else {
        $work = techno_recruit_search_get_slug_array('work_area');
        if ($work !== array()) {
            $args['work_area'] = $work;
        }

        $pref = techno_recruit_search_get_slug_array('prefecture');
        if ($pref !== array()) {
            $args['prefecture'] = $pref;
        }
    }

    foreach (techno_recruit_search_facet_param_map() as $param => $_taxonomy) {
        $slugs = techno_recruit_search_get_facet_slug_array($param);
        if ($slugs !== array()) {
            $args[$param] = $slugs;
        }
    }

    return $args;
}

/**
 * ファセット GET パラメータ（スラッグ配列・複数選択）
 *
 * @return string[]
 */
function techno_recruit_search_get_facet_slug_array(string $param): array
{
    if (!isset($_GET[$param])) {
        return array();
    }

    $raw = wp_unslash($_GET[$param]);
    if (!is_array($raw)) {
        $raw = array($raw);
    }

    $out = array();
    foreach ($raw as $item) {
        $item = sanitize_title((string) $item);
        if ($item !== '' && $item !== 'all') {
            $out[] = $item;
        }
    }

    return array_values(array_unique($out));
}

/**
 * 検索用タクソノミータームの表示名（DB → コード上マスタの順で解決）
 */
function techno_recruit_search_term_label(string $taxonomy, string $slug): string
{
    if ($slug === '') {
        return '';
    }

    $term = get_term_by('slug', $slug, $taxonomy);
    if ($term instanceof WP_Term && !is_wp_error($term)) {
        return $term->name;
    }

    if ($taxonomy === 'recruit_prefecture' && function_exists('techno_recruit_acf_prefecture_choices')) {
        $choices = techno_recruit_acf_prefecture_choices();
        return $choices[$slug] ?? '';
    }

    if ($taxonomy === 'recruit_work_area' && function_exists('techno_recruit_acf_work_area_choices')) {
        $choices = techno_recruit_acf_work_area_choices();
        return $choices[$slug] ?? '';
    }

    return '';
}

/**
 * エリア検索ボタンに表示する勤務地ラベル一覧（都道府県 → 広域エリアの順）
 *
 * @param string[] $work_slugs
 * @param string[] $pref_slugs
 * @return string[]
 */
function techno_recruit_search_area_summary_labels(array $work_slugs, array $pref_slugs, bool $all_area): array
{
    if ($all_area) {
        return array('すべての勤務地');
    }

    $labels = array();

    foreach ($pref_slugs as $slug) {
        $label = techno_recruit_search_term_label('recruit_prefecture', $slug);
        if ($label !== '') {
            $labels[] = $label;
        }
    }

    foreach ($work_slugs as $slug) {
        $label = techno_recruit_search_term_label('recruit_work_area', $slug);
        if ($label !== '') {
            $labels[] = $label;
        }
    }

    return $labels;
}

/**
 * エリアから探すボタンの表示文言
 *
 * @param string[] $work_slugs
 * @param string[] $pref_slugs
 * @return array{text: string, has_selection: bool}
 */
function techno_recruit_search_area_button_text(array $work_slugs, array $pref_slugs, bool $all_area): array
{
    $labels = techno_recruit_search_area_summary_labels($work_slugs, $pref_slugs, $all_area);
    if ($labels === array()) {
        return array(
            'text' => '選択する',
            'has_selection' => false,
        );
    }

    return array(
        'text' => implode('、', $labels),
        'has_selection' => true,
    );
}

/**
 * 求人フリーワード検索の対象 post_meta キー
 *
 * @return string[]
 */
function techno_recruit_keyword_search_meta_keys(): array
{
    return array(
        'recruit_description',
        'recruit_salary',
        'recruit_job_number',
        'recruit_salary_example',
        'recruit_monthly_salary_example',
        'recruit_company_display_name',
        'recruit_employment_type',
        'recruit_work_location',
    );
}

/**
 * 求人フリーワード検索の対象タクソノミー
 *
 * @return string[]
 */
function techno_recruit_keyword_search_taxonomies(): array
{
    return array(
        'recruit_tab',
        'recruit_feature',
        'recruit_job_type',
        'recruit_salary_band',
        'recruit_employment',
        'recruit_skill',
        'recruit_work_area',
        'recruit_prefecture',
        'recruit_tag',
    );
}

/**
 * 求人フリーワード：1トークン分の SQL 条件（タイトル・本文・meta・ターム名の部分一致 OR）
 */
function techno_recruit_keyword_search_token_sql(string $token, array $meta_keys, array $taxonomies): string
{
    global $wpdb;

    $like = '%' . $wpdb->esc_like($token) . '%';
    $conditions = array(
        $wpdb->prepare("{$wpdb->posts}.post_title LIKE %s", $like),
        $wpdb->prepare("{$wpdb->posts}.post_content LIKE %s", $like),
        $wpdb->prepare("{$wpdb->posts}.post_excerpt LIKE %s", $like),
    );

    if ($meta_keys !== array()) {
        $meta_placeholders = implode(', ', array_fill(0, count($meta_keys), '%s'));
        $conditions[] = $wpdb->prepare(
            "EXISTS (
                SELECT 1 FROM {$wpdb->postmeta} AS techno_kw_pm
                WHERE techno_kw_pm.post_id = {$wpdb->posts}.ID
                AND techno_kw_pm.meta_key IN ($meta_placeholders)
                AND techno_kw_pm.meta_value LIKE %s
            )",
            array_merge($meta_keys, array($like))
        );
    }

    if ($taxonomies !== array()) {
        $tax_placeholders = implode(', ', array_fill(0, count($taxonomies), '%s'));
        $conditions[] = $wpdb->prepare(
            "EXISTS (
                SELECT 1 FROM {$wpdb->term_relationships} AS techno_kw_tr
                INNER JOIN {$wpdb->term_taxonomy} AS techno_kw_tt
                    ON techno_kw_tr.term_taxonomy_id = techno_kw_tt.term_taxonomy_id
                INNER JOIN {$wpdb->terms} AS techno_kw_t
                    ON techno_kw_tt.term_id = techno_kw_t.term_id
                WHERE techno_kw_tr.object_id = {$wpdb->posts}.ID
                AND techno_kw_tt.taxonomy IN ($tax_placeholders)
                AND techno_kw_t.name LIKE %s
            )",
            array_merge($taxonomies, array($like))
        );
    }

    return '(' . implode(' OR ', $conditions) . ')';
}

/**
 * 求人アーカイブ：複数ワード部分一致（トークン間は AND）
 */
function techno_recruit_posts_where_keyword_search(string $where, WP_Query $query): string
{
    $keyword = $query->get('techno_recruit_keyword');
    if (!is_string($keyword) || $keyword === '' || !$query->is_main_query()) {
        return $where;
    }

    $jobs_type = function_exists('techno_jobs_post_type') ? techno_jobs_post_type() : 'job';
    $post_type = $query->get('post_type');
    $is_jobs_archive = $post_type === $jobs_type
        || (is_array($post_type) && in_array($jobs_type, $post_type, true));
    if (!$is_jobs_archive) {
        return $where;
    }

    if (!function_exists('techno_archive_search_parse_keyword_tokens')) {
        return $where;
    }

    $tokens = techno_archive_search_parse_keyword_tokens($keyword);
    if ($tokens === array()) {
        return $where;
    }

    $meta_keys = techno_recruit_keyword_search_meta_keys();
    $taxonomies = techno_recruit_keyword_search_taxonomies();
    $token_sql = array();
    foreach ($tokens as $token) {
        $token_sql[] = techno_recruit_keyword_search_token_sql($token, $meta_keys, $taxonomies);
    }

    if ($token_sql === array()) {
        return $where;
    }

    return $where . ' AND ' . implode(' AND ', $token_sql);
}
add_filter('posts_where', 'techno_recruit_posts_where_keyword_search', 10, 2);

/**
 * 同一タクソノミー内の複数タームを AND で絞り込む tax_query 句
 *
 * @param string   $taxonomy
 * @param string[] $slugs
 * @return array<int, array<string, mixed>>
 */
function techno_recruit_tax_query_clauses_and_terms(string $taxonomy, array $slugs): array
{
    $clauses = array();
    foreach ($slugs as $slug) {
        if (!term_exists($slug, $taxonomy)) {
            continue;
        }
        $clauses[] = array(
            'taxonomy' => $taxonomy,
            'field' => 'slug',
            'terms' => array($slug),
            'operator' => 'IN',
        );
    }
    return $clauses;
}

/**
 * 求人アーカイブのメインクエリに検索条件をマージする
 */
function techno_recruit_archive_pre_get_posts(WP_Query $query): void
{
    if (is_admin() || !$query->is_main_query() || !$query->is_post_type_archive(techno_jobs_post_type())) {
        return;
    }

    if (function_exists('techno_jobs_resolve_list_context')) {
        $techno_static_list = techno_jobs_resolve_list_context();
        if ($techno_static_list !== null && empty($techno_static_list['invalid'])) {
            return;
        }
    }

    if (function_exists('techno_jobs_is_keep_list_view') && techno_jobs_is_keep_list_view()) {
        return;
    }

    $query->set('posts_per_page', 6);

    $keyword = techno_recruit_search_get_string(techno_recruit_search_keyword_param());
    if ($keyword !== '') {
        $query->set('techno_recruit_keyword', $keyword);
    }

    $tax_query = array('relation' => 'AND');

    foreach (techno_recruit_search_facet_param_map() as $get_key => $taxonomy) {
        $slugs = techno_recruit_search_get_facet_slug_array($get_key);
        foreach (techno_recruit_tax_query_clauses_and_terms($taxonomy, $slugs) as $techno_clause) {
            $tax_query[] = $techno_clause;
        }
    }

    $skip_geo = !empty($_GET['all_area']);
    if (!$skip_geo) {
        $areas = techno_recruit_search_get_slug_array('work_area');
        if ($areas !== array()) {
            foreach (techno_recruit_tax_query_clauses_and_terms('recruit_work_area', $areas) as $techno_clause) {
                $tax_query[] = $techno_clause;
            }
        }

        $prefs = techno_recruit_search_get_slug_array('prefecture');
        if ($prefs !== array()) {
            foreach (techno_recruit_tax_query_clauses_and_terms('recruit_prefecture', $prefs) as $techno_clause) {
                $tax_query[] = $techno_clause;
            }
        }
    }

    $has_clauses = false;
    foreach ($tax_query as $key => $_clause) {
        if ($key !== 'relation') {
            $has_clauses = true;
            break;
        }
    }
    if ($has_clauses) {
        $query->set('tax_query', $tax_query);
    }
}
add_action('pre_get_posts', 'techno_recruit_archive_pre_get_posts');

/**
 * コラム用フィールド値を取得（ACF 未読込時は post_meta を参照）
 *
 * @param int    $post_id 投稿 ID
 * @param string $name    ACF の name（column_*）
 * @param mixed  $default 空のときの既定値
 */
function techno_get_column_field(int $post_id, string $name, $default = '')
{
    if (function_exists('get_field')) {
        $value = get_field($name, $post_id);
        if ($value !== null && $value !== '' && $value !== false) {
            return $value;
        }
        return $default;
    }

    $meta = get_post_meta($post_id, $name, true);
    return ($meta !== '' && $meta !== null) ? $meta : $default;
}

/**
 * ACF ローカルフィールドグループ（コラム CPT）
 */
function techno_register_acf_column_field_group(): void
{
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_techno_column',
        'title' => 'コラム設定',
        'fields' => array(
            array(
                'key' => 'field_techno_column_author_name',
                'label' => '著者名',
                'name' => 'column_author_name',
                'type' => 'text',
                'default_value' => '',
                'placeholder' => '山田 太郎',
            ),
            array(
                'key' => 'field_techno_column_author_bio',
                'label' => '著者略歴・経歴',
                'name' => 'column_author_bio',
                'type' => 'textarea',
                'rows' => 4,
                'new_lines' => 'br',
            ),
            array(
                'key' => 'field_techno_column_author_image',
                'label' => '著者画像',
                'name' => 'column_author_image',
                'type' => 'image',
                'return_format' => 'array',
                'preview_size' => 'medium',
                'library' => 'all',
                'mime_types' => 'jpg,jpeg,png,webp',
            ),
            array(
                'key' => 'field_techno_column_author_specialty',
                'label' => '専門分野',
                'name' => 'column_author_specialty',
                'type' => 'textarea',
                'rows' => 3,
                'new_lines' => 'br',
            ),
            array(
                'key' => 'field_techno_column_author_qualification',
                'label' => '資格（テキスト）',
                'name' => 'column_author_qualification',
                'type' => 'textarea',
                'rows' => 3,
                'new_lines' => 'br',
                'instructions' => '1つの文章として表示する場合に使用',
            ),
            array(
                'key' => 'field_techno_column_author_certifications',
                'label' => '資格（最大5件）',
                'name' => 'column_author_certifications',
                'type' => 'repeater',
                'layout' => 'table',
                'button_label' => '資格を追加',
                'min' => 0,
                'max' => 5,
                'sub_fields' => array(
                    array(
                        'key' => 'field_techno_column_author_certification_text',
                        'label' => '資格名',
                        'name' => 'text',
                        'type' => 'text',
                        'placeholder' => '国家資格など',
                    ),
                ),
            ),
            array(
                'key' => 'field_techno_column_sidebar_banner_image',
                'label' => 'サイドバーバナー画像',
                'name' => 'column_sidebar_banner_image',
                'type' => 'image',
                'return_format' => 'array',
                'preview_size' => 'medium',
                'library' => 'all',
                'mime_types' => 'jpg,jpeg,png,webp',
            ),
            array(
                'key' => 'field_techno_column_sidebar_banner_url',
                'label' => 'サイドバーバナーリンクURL',
                'name' => 'column_sidebar_banner_url',
                'type' => 'url',
                'placeholder' => 'https://example.com',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'column',
                ),
            ),
        ),
        'menu_order' => 1,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'active' => true,
    ));
}
add_action('acf/init', 'techno_register_acf_column_field_group');