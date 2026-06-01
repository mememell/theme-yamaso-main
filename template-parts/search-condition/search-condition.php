<?php
if (!defined('ABSPATH')) {
    exit;
}

$techno_kw_param = function_exists('techno_recruit_search_keyword_param')
    ? techno_recruit_search_keyword_param()
    : 'job-free-keyword';
$techno_kw = function_exists('techno_archive_search_get_string')
    ? techno_archive_search_get_string($techno_kw_param)
    : '';

$techno_all_area = !empty($_GET['all_area']);

$techno_work_selected = function_exists('techno_recruit_search_get_slug_array')
    ? techno_recruit_search_get_slug_array('work_area')
    : array();

$techno_pref_selected = function_exists('techno_recruit_search_get_slug_array')
    ? techno_recruit_search_get_slug_array('prefecture')
    : array();

$techno_pref_choices = function_exists('techno_recruit_acf_prefecture_choices')
    ? techno_recruit_acf_prefecture_choices()
    : array();

$techno_facet_rows = function_exists('techno_recruit_search_facet_rows')
    ? techno_recruit_search_facet_rows()
    : array();

$techno_facet_selected = array();
foreach ($techno_facet_rows as $techno_facet_param => $_techno_facet_row) {
    $techno_facet_selected[$techno_facet_param] = function_exists('techno_recruit_search_get_facet_slug_array')
        ? techno_recruit_search_get_facet_slug_array($techno_facet_param)
        : array();
}

$techno_area_button = function_exists('techno_recruit_search_area_button_text')
    ? techno_recruit_search_area_button_text($techno_work_selected, $techno_pref_selected, $techno_all_area)
    : array(
        'text' => '選択する',
        'has_selection' => false,
    );

?>
<section class="search-condition archive-recruit__search" aria-labelledby="search-condition-title">
    <div class="search-condition__overlay" aria-hidden="true"></div>
    <div class="search-condition__inner">
        <p id="search-condition-title" class="screen-reader-text">求人検索</p>
        <form class="search-condition__form" action="<?php echo esc_url(function_exists('techno_jobs_archive_base_url') ? techno_jobs_archive_base_url() : home_url('/job/')); ?>" method="get">
            <div class="search-condition__top">
                <?php
                get_template_part('template-parts/search-condition/parts/keyword', null, array(
                    'param' => $techno_kw_param,
                    'value' => $techno_kw,
                    'label' => 'フリーワード検索',
                    'placeholder' => '例）工場 正社員',
                    'input_id' => 'search-keyword',
                ));
                get_template_part('template-parts/search-condition/parts/area-select', null, array(
                    'label' => 'エリアから探す',
                    'trigger_id' => 'search-area-popup-trigger',
                    'popup_id' => 'search-area-popup',
                    'button_text' => $techno_area_button['text'],
                    'has_selection' => $techno_area_button['has_selection'],
                ));
                ?>
            </div>

            <?php
            get_template_part('template-parts/search-condition/parts/area-popup', null, array(
                'popup_id' => 'search-area-popup',
                'pref_choices' => $techno_pref_choices,
                'pref_selected' => $techno_pref_selected,
            ));
            get_template_part('template-parts/search-condition/parts/work-area', null, array(
                'all_area' => $techno_all_area,
                'work_selected' => $techno_work_selected,
            ));
            get_template_part('template-parts/search-condition/parts/facets', null, array(
                'facet_rows' => $techno_facet_rows,
                'facet_selected' => $techno_facet_selected,
                'is_open' => false,
            ));
            get_template_part('template-parts/search-condition/parts/actions', null, array(
                'submit_text' => '求人を検索する',
            ));
            ?>
        </form>
    </div>
</section>
