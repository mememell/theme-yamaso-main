<?php
// スラッグの日本語禁止
function auto_post_slug($slug, $post_ID, $post_status, $post_type)
{
  if (preg_match('/(%[0-9a-f]{2})+/', $slug)) {
    $slug = utf8_uri_encode($post_type) . '-' . $post_ID;
  }
  return $slug;
}
add_filter('wp_unique_post_slug', 'auto_post_slug', 10, 4);

//デフォルト投稿関係
function post_has_archive($args, $post_type)
{
  if ('post' == $post_type) {
    $args['rewrite'] = true;
    $args['has_archive'] = 'news';
    $args['label'] = 'ニュース';
  }
  if (function_exists('techno_jobs_post_type') && $post_type === techno_jobs_post_type()) {
    $args['rewrite'] = true;
    $args['has_archive'] = function_exists('techno_jobs_public_slug')
      ? techno_jobs_public_slug()
      : 'job';
    $args['label'] = '求人';
  }
  if ('column' == $post_type) {
    $args['rewrite'] = true;
    $args['has_archive'] = 'column';
    $args['label'] = 'ブログ / コラム';
  }
  return $args;
}
add_filter('register_post_type_args', 'post_has_archive', 10, 2);

// 投稿タイプ "post" に抜粋を有効化
add_post_type_support('post', 'excerpt');
