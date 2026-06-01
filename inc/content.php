<?php
//the_content()の<p>タグ挿入禁止
function remove_wpautop_content_filter()
{
  remove_filter('the_content', 'wpautop');
}
add_action('init', 'remove_wpautop_content_filter');

remove_filter('the_excerpt', 'wpautop');

//記事抜粋表示文字数
function custom_excerpt_length($length)
{
  return 38; // 表示する単語数
}
add_filter('excerpt_length', 'custom_excerpt_length');

/**
 * コラム本文から目次データを生成し、見出しIDを補完したHTMLを返す
 *
 * @param string $content 投稿本文（フィルター適用前）
 * @return array{content_html:string,toc_items:array<int,array{id:string,text:string,level:int,number:string}>}
 */
function techno_build_column_toc_data($content)
{
  $content_html = apply_filters('the_content', $content);
  $toc_items = array();
  $heading_index = 0;
  $h2_index = 0;
  $h3_index = 0;

  $content_html = preg_replace_callback(
    '/<h([2-3])([^>]*)>(.*?)<\/h\1>/isu',
    static function ($matches) use (&$toc_items, &$heading_index, &$h2_index, &$h3_index) {
      $level = (int) $matches[1];
      $attributes = $matches[2];
      $heading_inner_html = $matches[3];
      $heading_text = trim(wp_strip_all_tags($heading_inner_html));
      $heading_id = '';
      $heading_number = '';

      if (preg_match('/\sid=(["\'])(.*?)\1/isu', $attributes, $id_match)) {
        $heading_id = trim($id_match[2]);
      }

      if ($heading_id === '') {
        $heading_index++;
        $heading_id = 'toc-' . $heading_index;
        $attributes .= ' id="' . esc_attr($heading_id) . '"';
      }

      if ($heading_text !== '') {
        if ($level === 2) {
          $h2_index++;
          $h3_index = 0;
          $heading_number = (string) $h2_index;
        } else {
          if ($h2_index === 0) {
            $h2_index = 1;
          }
          $h3_index++;
          $heading_number = $h2_index . '-' . $h3_index;
        }

        $toc_items[] = array(
          'id' => $heading_id,
          'text' => $heading_text,
          'level' => $level,
          'number' => $heading_number,
        );
      }

      return '<h' . $level . $attributes . '>' . $heading_inner_html . '</h' . $level . '>';
    },
    $content_html
  );

  if (!is_string($content_html)) {
    $content_html = '';
  }

  return array(
    'content_html' => $content_html,
    'toc_items' => $toc_items,
  );
}

