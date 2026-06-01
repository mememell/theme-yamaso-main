<?php
if (! defined('ABSPATH')) {
    exit;
}

$techno_find_facets = function_exists('techno_recruit_find_facet_accordions')
    ? techno_recruit_find_facet_accordions()
    : array();

$techno_find_regions = function_exists('techno_recruit_find_prefecture_region_groups')
    ? techno_recruit_find_prefecture_region_groups()
    : array();

$techno_find_list_url = static function (string $taxonomy, string $term_slug = ''): string {
    if ($term_slug !== '' && function_exists('techno_jobs_term_list_url')) {
        return techno_jobs_term_list_url($taxonomy, $term_slug);
    }
    if (function_exists('techno_jobs_archive_base_url')) {
        return techno_jobs_archive_base_url();
    }

    return home_url('/job/');
};
?>

<section class="find">
    <div class="find__inner">
        <div class="find__conditions">
            <ul class="find__accordion-list">
                <?php foreach ($techno_find_facets as $techno_facet_param => $techno_facet_config) : ?>
                    <?php
                    $techno_facet_terms = function_exists('techno_recruit_search_facet_terms')
                        ? techno_recruit_search_facet_terms($techno_facet_config['taxonomy'])
                        : array();
                    ?>
                    <li class="find__accordion-item">
                        <details class="find__accordion">
                            <summary class="find__accordion-summary">
                                <span class="find__accordion-summary-text"><?php echo esc_html($techno_facet_config['summary']); ?></span>
                                <span class="find__accordion-summary-icon"></span>
                            </summary>
                            <ul class="find__links">
                                <li>
                                    <a href="<?php echo esc_url($techno_find_list_url($techno_facet_config['taxonomy'])); ?>" class="find__link">すべて</a>
                                </li>
                                <?php foreach ($techno_facet_terms as $techno_facet_term) : ?>
                                    <li>
                                        <a href="<?php echo esc_url($techno_find_list_url($techno_facet_config['taxonomy'], $techno_facet_term->slug)); ?>"
                                            class="find__link"><?php echo esc_html($techno_facet_term->name); ?></a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </details>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="find__locations">
            <details class="find__accordion">
                <summary class="find__accordion-summary">
                    <span class="find__accordion-summary-text">勤務地からお仕事を探す</span>
                    <span class="find__accordion-summary-icon"></span>
                </summary>
                <dl class="find__location-groups">
                    <?php foreach ($techno_find_regions as $techno_region_label => $techno_prefectures) : ?>
                        <?php if ($techno_prefectures === array()) {
                            continue;
                        } ?>
                        <div class="find__location-row">
                            <dt class="find__location-area"><?php echo esc_html($techno_region_label); ?></dt>
                            <dd class="find__location-links">
                                <?php foreach ($techno_prefectures as $techno_pref_slug => $techno_pref_label) : ?>
                                    <a href="<?php echo esc_url($techno_find_list_url('recruit_prefecture', $techno_pref_slug)); ?>"
                                        class="find__link"><?php echo esc_html($techno_pref_label); ?></a>
                                <?php endforeach; ?>
                            </dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            </details>
        </div>
    </div>
</section><!-- /.find -->
