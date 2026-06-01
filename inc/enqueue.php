<?php

/**
 * テーマ内ファイルの更新日時をバージョンに使う（キャッシュ bust）
 */
function techno_theme_file_version(string $theme_relative_path): string
{
    $path = get_theme_file_path($theme_relative_path);

    return file_exists($path) ? (string) filemtime($path) : '1.0.0';
}

function mytheme_enqueue_styles()
{
    // Splide CSSの読み込み
    wp_enqueue_style('splide-css', 'https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css');

    wp_enqueue_style('fv-css', get_theme_file_uri('/assets/css/fv.css'), array(), techno_theme_file_version('/assets/css/fv.css'));
    wp_enqueue_style('css', get_theme_file_uri('/assets/css/style.css'), array(), techno_theme_file_version('/assets/css/style.css'));


    // jQueryの読み込み
    wp_deregister_script('jquery');
    wp_enqueue_script('jquery', 'https://code.jquery.com/jquery-3.7.1.min.js', array(), '3.7.1', true);

    // GSAPの読み込み
    wp_enqueue_script('gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', array(), '3.12.5', true);

    // GSAPプラグインの読み込み
    wp_enqueue_script('gsap-scrollto', 'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollToPlugin.min.js', array('gsap'), '3.12.5', true);
    wp_enqueue_script('gsap-scrolltrigger', 'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js', array('gsap'), '3.12.5', true);

    // Splide JSの読み込み
    wp_enqueue_script('splide-js', 'https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js', array(), '4.1.4', true);
    wp_enqueue_script('splide-extension-auto-scroll', 'https://cdn.jsdelivr.net/npm/@splidejs/splide-extension-auto-scroll@0.5.3/dist/js/splide-extension-auto-scroll.min.js', array('splide-js'), '0.5.3', true);

    wp_enqueue_script('line-animation', get_theme_file_uri('/assets/js/animation.js'), array('gsap', 'gsap-scrolltrigger'), techno_theme_file_version('/assets/js/animation.js'), true);

    // カスタムスクリプトの読み込み
    wp_enqueue_script('custom-script', get_theme_file_uri('/assets/js/script.js'), array('jquery', 'gsap', 'gsap-scrollto', 'gsap-scrolltrigger', 'splide-js'), techno_theme_file_version('/assets/js/script.js'), true);

    if (!is_page('contact')) {
        wp_enqueue_script('recruit-script', get_theme_file_uri('/assets/js/recruit.js'), array(), techno_theme_file_version('/assets/js/recruit.js'), true);

        if (function_exists('techno_jobs_keep_list_url')) {
            wp_localize_script('recruit-script', 'technoJobsKeep', array(
                'baseUrl' => techno_jobs_keep_list_url(),
                'listParam' => techno_jobs_keep_list_param(),
                'idParam' => techno_jobs_keep_id_param(),
                'archivePath' => wp_parse_url(techno_jobs_archive_base_url(), PHP_URL_PATH) ?: '/job/',
            ));
        }
    }

    if (function_exists('techno_jobs_post_type') && is_post_type_archive(techno_jobs_post_type())) {
        wp_enqueue_script('search-condition', get_theme_file_uri('/assets/js/search-condition.js'), array(), techno_theme_file_version('/assets/js/search-condition.js'), true);
    }



    // People ページ用: インタビュー Read More でモーダル開閉
    /*   if (is_page('people') || is_page_template('page-people.php')) {
        $people_modal_path = get_theme_file_path('/assets/js/people-modal.js');
        $people_modal_version = file_exists($people_modal_path) ? filemtime($people_modal_path) : '1.0.0';
        wp_enqueue_script('people-modal', get_theme_file_uri('/assets/js/people-modal.js'), array(), $people_modal_version, true);
    } */
}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_styles');