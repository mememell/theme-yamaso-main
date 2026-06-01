<?php
//サムネイルサイズ
function setup_post_thumbnails()
{
  // すべての投稿タイプでアイキャッチ画像を有効化
  add_theme_support('post-thumbnails');
  add_image_size('post-detail', 620, 420, false);
}
add_action('after_setup_theme', 'setup_post_thumbnails');

//JPG画像の品質を１００％でアップロード
function img_uncompressed()
{
  return 100;
}
add_filter('jpeg_quality', 'img_uncompressed');

// デフォルトの画像サイズを無効にする
function disable_default_image_sizes($sizes)
{
  unset($sizes['thumbnail']);
  unset($sizes['medium']);
  unset($sizes['medium_large']);
  unset($sizes['large']);
  return $sizes;
}
add_filter('intermediate_image_sizes_advanced', 'disable_default_image_sizes');

