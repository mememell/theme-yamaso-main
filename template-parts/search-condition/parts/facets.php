<?php
if (!defined('ABSPATH')) {
    exit;
}

$techno_part = wp_parse_args(
    isset($args) && is_array($args) ? $args : array(),
    array(
        'facet_rows' => array(),
        'facet_selected' => array(),
        'is_open' => false,
        'summary_label' => 'こだわり条件から探す',
    )
);

if ($techno_part['facet_rows'] === array()) {
    return;
}
?>
<details class="search-condition__detail" <?php echo $techno_part['is_open'] ? 'open' : ''; ?>>
    <summary class="search-condition__detail-summary">
        <span><?php echo esc_html($techno_part['summary_label']); ?></span>
    </summary>
    <div class="search-condition__detail-body">
        <?php foreach ($techno_part['facet_rows'] as $techno_facet_param => $techno_facet_row) : ?>
            <?php
            $techno_facet_taxonomy = $techno_facet_row['taxonomy'];
            $techno_facet_terms = function_exists('techno_recruit_search_facet_terms')
                ? techno_recruit_search_facet_terms($techno_facet_taxonomy)
                : array();
            if ($techno_facet_terms === array()) {
                continue;
            }
            $techno_facet_slugs = $techno_part['facet_selected'][$techno_facet_param] ?? array();
            if (!is_array($techno_facet_slugs)) {
                $techno_facet_slugs = $techno_facet_slugs === '' || $techno_facet_slugs === 'all'
                    ? array()
                    : array((string) $techno_facet_slugs);
            }
            $techno_facet_is_all = $techno_facet_slugs === array();
            ?>
            <div class="search-condition__detail-row">
                <p class="search-condition__detail-label"><?php echo esc_html($techno_facet_row['label']); ?></p>
                <div class="search-condition__detail-chips" data-search-condition-facet="<?php echo esc_attr($techno_facet_param); ?>">
                    <label>
                        <input type="checkbox" class="search-condition__facet-all" value="all"
                            <?php checked($techno_facet_is_all); ?>
                            aria-label="<?php echo esc_attr($techno_facet_row['label'] . '：すべて'); ?>">
                        <span>すべて</span>
                    </label>
                    <?php foreach ($techno_facet_terms as $techno_facet_term) : ?>
                        <label>
                            <input type="checkbox" name="<?php echo esc_attr($techno_facet_param); ?>[]"
                                value="<?php echo esc_attr($techno_facet_term->slug); ?>"
                                class="search-condition__facet-term"
                                <?php checked(in_array($techno_facet_term->slug, $techno_facet_slugs, true)); ?>>
                            <span><?php echo esc_html($techno_facet_term->name); ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</details>
