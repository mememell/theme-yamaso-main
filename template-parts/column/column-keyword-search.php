<?php
if (!defined('ABSPATH')) {
    exit;
}

$techno_kw_param = function_exists('techno_column_search_keyword_param')
    ? techno_column_search_keyword_param()
    : 'column-free-keyword';
$techno_kw = function_exists('techno_archive_search_get_string')
    ? techno_archive_search_get_string($techno_kw_param)
    : '';

$techno_column_archive_url = get_post_type_archive_link('column');
if (!$techno_column_archive_url) {
    $techno_column_archive_url = home_url('/column/');
}

$techno_icon_search = get_template_directory_uri() . '/assets/images/common/icon-search.webp';
?>
<section class="column-keyword-search archive-column__search" aria-labelledby="column-keyword-search-title">
    <div class="column-keyword-search__inner">
        <h2 id="column-keyword-search-title" class="screen-reader-text">コラム検索</h2>
        <form class="column-keyword-search__form" action="<?php echo esc_url($techno_column_archive_url); ?>" method="get"
            role="search">

            <div class="column-keyword-search__field">
                <input id="column-keyword-search-input" class="column-keyword-search__input" type="search"
                    name="<?php echo esc_attr($techno_kw_param); ?>" placeholder="例）転職 面接"
                    value="<?php echo esc_attr($techno_kw); ?>" autocomplete="off"
                    enterkeyhint="search">
                <button type="submit" class="column-keyword-search__icon-btn" aria-label="コラムを検索する">
                    <img src="<?php echo esc_url($techno_icon_search); ?>" alt="" width="24" height="24"
                        decoding="async" aria-hidden="true">
                </button>
            </div>
        </form>
    </div>
</section>
