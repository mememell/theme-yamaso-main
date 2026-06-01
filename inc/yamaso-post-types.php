<?php

/**
 * 山装 Web サイト向けカスタム投稿タイプ
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * 製品案内 CPT
 */
function yamaso_product_post_type(): string
{
    return 'product';
}

/**
 * カタログ・取扱説明書 CPT
 */
function yamaso_catalog_post_type(): string
{
    return 'catalog';
}

/**
 * 採用情報・社員の声 CPT
 */
function yamaso_recruit_post_type(): string
{
    return 'recruit';
}

/**
 * よくある質問 CPT
 */
function yamaso_faq_post_type(): string
{
    return 'faq';
}

/**
 * 山装向け CPT を登録
 */
function yamaso_register_post_types(): void
{
    register_post_type(yamaso_product_post_type(), array(
        'labels' => array(
            'name' => '製品案内',
            'singular_name' => '製品案内',
            'add_new_item' => '製品を追加',
            'edit_item' => '製品を編集',
            'view_item' => '製品を表示',
            'search_items' => '製品を検索',
            'not_found' => '製品はありません',
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'product'),
        'menu_position' => 5,
        'menu_icon' => 'dashicons-cart',
        'supports' => array('title', 'thumbnail', 'editor', 'excerpt'),
        'show_in_rest' => true,
    ));

    register_post_type(yamaso_catalog_post_type(), array(
        'labels' => array(
            'name' => 'カタログ・取扱説明書',
            'singular_name' => 'カタログ',
            'add_new_item' => 'カタログを追加',
            'edit_item' => 'カタログを編集',
            'not_found' => 'カタログはありません',
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'catalog'),
        'menu_position' => 6,
        'menu_icon' => 'dashicons-book',
        'supports' => array('title', 'thumbnail', 'editor'),
        'show_in_rest' => true,
    ));

    register_post_type(yamaso_recruit_post_type(), array(
        'labels' => array(
            'name' => '採用・社員の声',
            'singular_name' => '社員の声',
            'add_new_item' => '社員の声を追加',
            'edit_item' => '社員の声を編集',
            'not_found' => '採用コンテンツはありません',
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'recruit'),
        'menu_position' => 7,
        'menu_icon' => 'dashicons-groups',
        'supports' => array('title', 'thumbnail', 'editor', 'excerpt'),
        'show_in_rest' => true,
    ));

    register_post_type(yamaso_faq_post_type(), array(
        'labels' => array(
            'name' => 'よくある質問',
            'singular_name' => 'FAQ',
            'add_new_item' => 'FAQ を追加',
            'edit_item' => 'FAQ を編集',
            'not_found' => 'FAQ はありません',
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array(
            'slug' => 'contact/faq',
            'with_front' => false,
        ),
        'menu_position' => 8,
        'menu_icon' => 'dashicons-editor-help',
        'supports' => array('title', 'editor'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'yamaso_register_post_types');

/**
 * パーマリンク slug 変更時にリライトルールを再生成
 */
function yamaso_maybe_flush_rewrite_rules(): void
{
    $version = 'yamaso-cpt-2026-05-30';
    if (get_option('yamaso_rewrite_version') === $version) {
        return;
    }

    flush_rewrite_rules(false);
    update_option('yamaso_rewrite_version', $version);
}
add_action('init', 'yamaso_maybe_flush_rewrite_rules', 99);
