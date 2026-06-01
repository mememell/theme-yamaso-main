<?php
// 山装向け CPT・ヘルパー
require_once get_template_directory() . '/inc/yamaso-post-types.php';
require_once get_template_directory() . '/inc/yamaso-helpers.php';
// カスタム投稿タイプの読み込み
require_once get_template_directory() . '/inc/custom-post.php';
require_once get_template_directory() . '/inc/jobs-compat.php';
// カスタムフィールドの読み込み（ACF ローカルフィールド）
require_once get_template_directory() . '/inc/custom-field.php';
require_once get_template_directory() . '/inc/jobs-routing.php';
require_once get_template_directory() . '/inc/jobs-seo.php';
require_once get_template_directory() . '/inc/jobs-sitemap.php';
require_once get_template_directory() . '/inc/jobs-schema.php';
require_once get_template_directory() . '/inc/jobs-related.php';
require_once get_template_directory() . '/inc/jobs-favorites.php';
require_once get_template_directory() . '/inc/archive-search.php';
// 募集要項カスタムフィールド（自作・ACF不使用）
// require_once get_template_directory() . '/inc/oridinal-field/recruitment-requirements.php';
// Philosophy スライダー画像カスタムフィールド（自作・ACF不使用）
// require_once get_template_directory() . '/inc/oridinal-field/philosophy-slider-images.php';
// スタイル・スクリプトの読み込み
require_once get_template_directory() . '/inc/enqueue.php';
// 投稿タイプ関連
require_once get_template_directory() . '/inc/post-types.php';
// 画像関連設定
require_once get_template_directory() . '/inc/images.php';
// コンテンツ処理
require_once get_template_directory() . '/inc/content.php';
// テーマ基本設定
require_once get_template_directory() . '/inc/theme-setup.php';
// Contact Form 7関連
require_once get_template_directory() . '/inc/contact-form.php';
// プライバシーポリシー ポップアップ
require_once get_template_directory() . '/inc/privacy-popup.php';
// // ページャー関数
require_once get_template_directory() . '/inc/pagination.php';
// ブロック登録
require_once get_template_directory() . '/inc/blocks.php';
// 求人詳細ショートコード（CTA 等）
require_once get_template_directory() . '/inc/recruit-snippets.php';
// SSP（SEO SIMPLE PACK）向け title / description 上書き
require_once get_template_directory() . '/inc/ssp-seo.php';