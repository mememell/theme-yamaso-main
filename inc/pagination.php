<?php
//ページャー作成
function pagination($pages, $paged, $range = 1, $show_only = false, array $add_query_args = array())
{
  $pages = (int) $pages;
  // 該当0件など max_num_pages が 0 のときは何も出さない（1 !== 0 で誤表示しない）
  if ($pages < 1) {
    return;
  }

  $paged = $paged ?: 1;

  $merge_url = static function ($pagenum) use ($add_query_args) {
    $url = get_pagenum_link((int) $pagenum);
    if ($add_query_args !== array()) {
      $url = add_query_arg($add_query_args, $url);
    }
    return $url;
  };

  $uri        = get_template_directory_uri();
  $text_first = '<span class="pagenation-icon first"><img src="' . esc_url($uri . '/assets/images/column/pagination-last.webp') . '" alt="" width="24" height="24" decoding="async"></span>';
  $text_before = '<span class="pagenation-icon prev"><img src="' . esc_url($uri . '/assets/images/column/pagination-next.webp') . '" alt="" width="24" height="24" decoding="async"></span>';
  $text_next   = '<span class="pagenation-icon next"><img src="' . esc_url($uri . '/assets/images/column/pagination-next.webp') . '" alt="" width="24" height="24" decoding="async"></span>';
  $text_last   = '<span class="pagenation-icon last"><img src="' . esc_url($uri . '/assets/images/column/pagination-last.webp') . '" alt="" width="24" height="24" decoding="async"></span>';

  if ($show_only && $pages === 1) {
    echo '<div class="pagination"><span class="current pager">1</span></div>';
    return;
  }

  if ($pages === 1) {
    return;
  }

  if (1 !== $pages) {
    echo '<div class="pagination">';

    // « 最初へ
    if ($paged > 1) {
      echo '<a href="' . esc_url($merge_url(1)) . '" class="first" aria-label="最初のページへ">' . $text_first . '</a>';
    } else {
      echo '<span class="first is-disabled" aria-hidden="true">' . $text_first . '</span>';
    }

    // ‹ 前へ
    if ($paged > 1) {
      echo '<a href="' . esc_url($merge_url($paged - 1)) . '" class="prev" aria-label="前のページへ">' . $text_before . '</a>';
    } else {
      echo '<span class="prev is-disabled" aria-hidden="true">' . $text_before . '</span>';
    }

    // ページ番号（最大3つ）
    $start = max(1, min($paged - 1, $pages - 2));
    $end   = min($start + 2, $pages);
    for ($i = $start; $i <= $end; $i++) {
      if ($paged === $i) {
        echo '<span class="current pager" aria-current="page">' . esc_html((string) $i) . '</span>';
      } else {
        echo '<a href="' . esc_url($merge_url($i)) . '" class="pager">' . esc_html((string) $i) . '</a>';
      }
    }

    // › 次へ
    if ($paged < $pages) {
      echo '<a href="' . esc_url($merge_url($paged + 1)) . '" class="next" aria-label="次のページへ">' . $text_next . '</a>';
    } else {
      echo '<span class="next is-disabled" aria-hidden="true">' . $text_next . '</span>';
    }

    // » 最後へ（末尾ページ番号リンクは出さない）
    if ($paged < $pages) {
      echo '<a href="' . esc_url($merge_url($pages)) . '" class="last" aria-label="最後のページへ">' . $text_last . '</a>';
    } else {
      echo '<span class="last is-disabled" aria-hidden="true">' . $text_last . '</span>';
    }

    echo '</div>';
  }
}
