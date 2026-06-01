<?php
if (! defined('ABSPATH')) {
    exit;
}

$column_archive = get_post_type_archive_link('column');
if (! $column_archive) {
    $column_archive = home_url('/column/');
}

$categories = get_terms(array(
    'taxonomy'   => 'column_category',
    'hide_empty' => false,
));

if (is_wp_error($categories) || $categories === false) {
    $categories = array();
}

/** タームアーカイブでは get_queried_object_id() が term_id（_column.scss の a.is-active と一致させる） */
$active_term_id = is_tax('column_category') ? (int) get_queried_object_id() : 0;

$is_all_current = is_post_type_archive('column')
    || (is_singular('column') && ! is_tax('column_category'));
?>
<div class="sub-column__categories">
    <ul>
        <li>
            <a href="<?php echo esc_url($column_archive); ?>"
                <?php echo $is_all_current ? ' class="is-active"' : ''; ?>><span>すべて</span></a>
        </li>
        <?php foreach ($categories as $category) : ?>
            <?php
            $is_term_current = $active_term_id > 0
                && (int) $category->term_id === $active_term_id;
            $term_link = get_term_link($category);
            if (is_wp_error($term_link)) {
                continue;
            }
            ?>
        <li>
            <a href="<?php echo esc_url($term_link); ?>"
                <?php echo $is_term_current ? ' class="is-active"' : ''; ?>><span><?php echo esc_html($category->name); ?></span></a>
        </li>
        <?php endforeach; ?>
    </ul>
</div>
