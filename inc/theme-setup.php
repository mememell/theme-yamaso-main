<?php
//タイトルタグ挿入
function setup_my_theme()
{
  add_theme_support('title-tag');
  add_theme_support('editor-styles');
  add_editor_style('assets/css/editor.css');
}

add_action('after_setup_theme', 'setup_my_theme');

