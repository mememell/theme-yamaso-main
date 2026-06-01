<?php
/**
 * 求人検索（タクソノミー・キーワード）のテスト用ダミー投稿を作成します。
 *
 * 実行例（プロジェクトルート wp-techno で。wp-cli は常駐しないため run を使う）:
 *   docker compose run --rm wpcli wp eval-file wp-content/themes/witc-tec/inc/cli/seed-recruit-search-fixtures.php --path=/var/www/html
 *   （または） bash wp-content/themes/witc-tec/inc/cli/run-seed-recruit-search-fixtures.sh
 *
 * 再実行時は `_techno_search_fixture` 付きの求人を削除してから同じ内容を作り直します。
 */

if (!function_exists('wp_insert_post')) {
    return;
}

/**
 * @param array<string, string|string[]> $slugs_by_taxonomy
 */
function techno_cli_seed_set_terms(int $post_id, array $slugs_by_taxonomy): void
{
    foreach ($slugs_by_taxonomy as $taxonomy => $slugs) {
        if (!taxonomy_exists($taxonomy)) {
            continue;
        }
        $slugs = is_array($slugs) ? $slugs : array($slugs);
        $term_ids = array();
        foreach ($slugs as $slug) {
            $slug = sanitize_title((string) $slug);
            if ($slug === '') {
                continue;
            }
            $term = get_term_by('slug', $slug, $taxonomy);
            if ($term && !is_wp_error($term)) {
                $term_ids[] = (int) $term->term_id;
            }
        }
        $term_ids = array_values(array_unique(array_filter($term_ids)));
        if ($term_ids !== array()) {
            wp_set_object_terms($post_id, $term_ids, $taxonomy, false);
        }
    }
}

function techno_cli_seed_delete_fixtures(): int
{
    $query = new WP_Query(array(
        'post_type' => function_exists('techno_jobs_post_type') ? techno_jobs_post_type() : 'job',
        'post_status' => 'any',
        'posts_per_page' => -1,
        'fields' => 'ids',
        'meta_key' => '_techno_search_fixture',
        'meta_value' => '1',
        'no_found_rows' => true,
    ));

    $n = 0;
    foreach ($query->posts as $post_id) {
        if (wp_delete_post((int) $post_id, true)) {
            $n++;
        }
    }
    wp_reset_postdata();

    return $n;
}

function techno_cli_seed_create_post(array $args): ?int
{
    $defaults = array(
        'title' => '',
        'content' => '',
        'excerpt' => '',
        'terms' => array(),
        'meta' => array(),
    );
    $args = wp_parse_args($args, $defaults);

    $post_id = wp_insert_post(array(
        'post_title' => $args['title'],
        'post_content' => $args['content'],
        'post_excerpt' => $args['excerpt'],
        'post_status' => 'publish',
        'post_type' => function_exists('techno_jobs_post_type') ? techno_jobs_post_type() : 'job',
        'meta_input' => array_merge(
            array('_techno_search_fixture' => '1'),
            $args['meta']
        ),
    ), true);

    if (is_wp_error($post_id)) {
        if (defined('WP_CLI') && WP_CLI) {
            WP_CLI::warning($post_id->get_error_message());
        }
        return null;
    }

    techno_cli_seed_set_terms((int) $post_id, $args['terms']);

    return (int) $post_id;
}

$removed = techno_cli_seed_delete_fixtures();

$fixtures = array(
    array(
        'title' => '[検索テスト] 東京本社 製造ライン（正社員・カテゴリ1一式）',
        'content' => '工場での組立・検査業務。未経験者研修あり。',
        'excerpt' => '首都圏エリアの製造求人です。',
        'meta' => array(
            'recruit_employment_type' => '正社員',
            'recruit_description' => '工場内でのモノづくり。チームワーク重視。',
            'recruit_salary' => '年収400万円〜550万円',
            'recruit_work_location' => "東京都港区\n最寄駅より徒歩8分",
            'recruit_job_number' => 'TST-TOKYO-01',
        ),
        'terms' => array(
            'recruit_tab' => 'new-recruit',
            'recruit_feature' => 'category1',
            'recruit_job_type' => 'category1',
            'recruit_salary_band' => 'category1',
            'recruit_employment' => 'fulltime',
            'recruit_skill' => 'category1',
            'recruit_work_area' => 'kanto',
            'recruit_prefecture' => 'tokyo',
        ),
    ),
    array(
        'title' => '[検索テスト] 大阪物流センター（契約社員・関西・カテゴリ2）',
        'content' => '倉庫管理・ピッキング梱包。',
        'meta' => array(
            'recruit_employment_type' => '契約社員',
            'recruit_description' => '倉庫内軽作業。シフト制。',
            'recruit_salary' => '時給1250円〜',
            'recruit_work_location' => "大阪府大阪市\n物流センター",
            'recruit_job_number' => 'TST-OSAKA-02',
        ),
        'terms' => array(
            'recruit_tab' => 'recommended-recruit',
            'recruit_feature' => 'category2',
            'recruit_job_type' => 'category2',
            'recruit_salary_band' => 'category2',
            'recruit_employment' => 'contract',
            'recruit_skill' => 'category2',
            'recruit_work_area' => 'kansai',
            'recruit_prefecture' => 'osaka',
        ),
    ),
    array(
        'title' => '[検索テスト] 福岡営業サポート（未経験歓迎・九州・カテゴリ3）',
        'content' => '電話・データ入力を中心としたサポート業務。',
        'meta' => array(
            'recruit_employment_type' => '正社員',
            'recruit_salary' => '月給22万円〜',
            'recruit_work_location' => "福岡県福岡市博多区",
            'recruit_job_number' => 'TST-FUKUOKA-03',
        ),
        'terms' => array(
            'recruit_tab' => 'no-experience-recruit',
            'recruit_feature' => 'category3',
            'recruit_job_type' => 'category3',
            'recruit_salary_band' => 'category3',
            'recruit_employment' => 'fulltime',
            'recruit_skill' => 'category3',
            'recruit_work_area' => 'kyushu-okinawa',
            'recruit_prefecture' => 'fukuoka',
        ),
    ),
    array(
        'title' => '[検索テスト] 北海道工場メンテナンス（東北北海道エリア・カテゴリ1）',
        'content' => '設備保全と現場サポート。',
        'meta' => array(
            'recruit_employment_type' => '正社員',
            'recruit_work_location' => "北海道苫小牧市\n工場敷地内",
            'recruit_job_number' => 'TST-HKD-04',
        ),
        'terms' => array(
            'recruit_tab' => 'new-recruit',
            'recruit_feature' => 'category1',
            'recruit_job_type' => 'category1',
            'recruit_salary_band' => 'category1',
            'recruit_employment' => 'fulltime',
            'recruit_skill' => 'category1',
            'recruit_work_area' => 'hokkaido-tohoku',
            'recruit_prefecture' => 'hokkaido',
        ),
    ),
    array(
        'title' => '[検索テスト] 愛知県名古屋 品質管理（東海・職種カテゴリ2）',
        'content' => '製造ラインの品質チェック業務。',
        'meta' => array(
            'recruit_employment_type' => '正社員',
            'recruit_work_location' => "愛知県名古屋市",
            'recruit_job_number' => 'TST-AICHI-05',
        ),
        'terms' => array(
            'recruit_tab' => 'new-recruit',
            'recruit_feature' => 'category2',
            'recruit_job_type' => 'category2',
            'recruit_salary_band' => 'category2',
            'recruit_employment' => 'fulltime',
            'recruit_skill' => 'category2',
            'recruit_work_area' => 'tokai',
            'recruit_prefecture' => 'aichi',
        ),
    ),
    array(
        'title' => '[検索テスト] キーワード向け 工場夜勤スタッフ（神奈川・関東）',
        'content' => '工場の夜間監視とライン立ち合い。製造現場の安全管理。',
        'meta' => array(
            'recruit_employment_type' => '契約社員',
            'recruit_description' => '工場内の夜勤専従。交代勤務。',
            'recruit_work_location' => "神奈川県横浜市",
            'recruit_job_number' => 'TST-KNG-06',
        ),
        'terms' => array(
            'recruit_tab' => 'new-recruit',
            'recruit_feature' => 'category1',
            'recruit_job_type' => 'category1',
            'recruit_salary_band' => 'category1',
            'recruit_employment' => 'contract',
            'recruit_skill' => 'category1',
            'recruit_work_area' => 'kanto',
            'recruit_prefecture' => 'kanagawa',
        ),
    ),
    array(
        'title' => '[検索テスト] 広島県 倉庫管理オペレーター（中国地方）',
        'content' => '入出荷データをもとに倉庫管理オペレーターとして棚卸し・発送準備を担当。',
        'meta' => array(
            'recruit_employment_type' => '正社員',
            'recruit_description' => '倉庫管理オペレーターとしてフォークリフト資格取得支援あり。',
            'recruit_work_location' => "広島県広島市",
            'recruit_job_number' => 'TST-HIR-07',
        ),
        'terms' => array(
            'recruit_tab' => 'recommended-recruit',
            'recruit_feature' => 'category2',
            'recruit_job_type' => 'category2',
            'recruit_salary_band' => 'category2',
            'recruit_employment' => 'fulltime',
            'recruit_skill' => 'category2',
            'recruit_work_area' => 'chugoku',
            'recruit_prefecture' => 'hiroshima',
        ),
    ),
    array(
        'title' => '[検索テスト] 徳島県 事務アシスタント（四国・雇用カテゴリ3）',
        'content' => '庶務・データ入力。',
        'meta' => array(
            'recruit_employment_type' => 'アルバイト',
            'recruit_work_location' => "徳島県徳島市",
            'recruit_job_number' => 'TST-TOK-08',
        ),
        'terms' => array(
            'recruit_tab' => 'new-recruit',
            'recruit_feature' => 'category3',
            'recruit_job_type' => 'category3',
            'recruit_salary_band' => 'category3',
            'recruit_employment' => 'category3',
            'recruit_skill' => 'category3',
            'recruit_work_area' => 'shikoku',
            'recruit_prefecture' => 'tokushima',
        ),
    ),
    array(
        'title' => '[検索テスト] 新潟県 冬期イベントスタッフ（北陸甲信越）',
        'content' => '期間限定のイベント設営サポート。',
        'meta' => array(
            'recruit_employment_type' => '契約社員',
            'recruit_work_location' => "新潟県新潟市",
            'recruit_job_number' => 'TST-NII-09',
        ),
        'terms' => array(
            'recruit_tab' => 'no-experience-recruit',
            'recruit_feature' => 'category1',
            'recruit_job_type' => 'category3',
            'recruit_salary_band' => 'category2',
            'recruit_employment' => 'contract',
            'recruit_skill' => 'category1',
            'recruit_work_area' => 'hokuriku-koshinetsu',
            'recruit_prefecture' => 'niigata',
        ),
    ),
    array(
        'title' => '[検索テスト] 宮城県仙台 コールセンター（東北・複合キーワード用）',
        'content' => 'お客様対応と受発注。コミュニケーションスキルが活きます。',
        'meta' => array(
            'recruit_employment_type' => '正社員',
            'recruit_description' => '正社員登用制度あり。安定した職場環境。',
            'recruit_work_location' => "宮城県仙台市",
            'recruit_job_number' => 'TST-MYG-10',
        ),
        'terms' => array(
            'recruit_tab' => 'new-recruit',
            'recruit_feature' => 'category2',
            'recruit_job_type' => 'category1',
            'recruit_salary_band' => 'category1',
            'recruit_employment' => 'fulltime',
            'recruit_skill' => 'category2',
            'recruit_work_area' => 'hokkaido-tohoku',
            'recruit_prefecture' => 'miyagi',
        ),
    ),
);

$created = 0;
foreach ($fixtures as $row) {
    $id = techno_cli_seed_create_post($row);
    if ($id) {
        $created++;
    }
}

if (defined('WP_CLI') && WP_CLI) {
    WP_CLI::success(sprintf(
        '検索テスト用求人: 削除 %d 件 / 新規 %d 件（タイトル先頭 [検索テスト]）',
        $removed,
        $created
    ));
}
