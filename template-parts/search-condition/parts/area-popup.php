<?php
if (!defined('ABSPATH')) {
    exit;
}

$techno_part = wp_parse_args(
    isset($args) && is_array($args) ? $args : array(),
    array(
        'popup_id' => 'search-area-popup',
        'title' => '勤務地を選択する',
        'pref_choices' => array(),
        'pref_selected' => array(),
        'region_groups' => array(),
    )
);

if ($techno_part['region_groups'] === array() && function_exists('techno_recruit_find_prefecture_region_groups')) {
    $techno_part['region_groups'] = techno_recruit_find_prefecture_region_groups();
}

$techno_default_region = array_key_first($techno_part['region_groups']);
if ($techno_default_region === null) {
    $techno_default_region = '';
}

foreach ($techno_part['region_groups'] as $techno_region_label => $techno_region_prefs) {
    foreach (array_keys($techno_region_prefs) as $techno_pref_slug) {
        if (in_array($techno_pref_slug, $techno_part['pref_selected'], true)) {
            $techno_default_region = $techno_region_label;
            break 2;
        }
    }
}
?>
<div id="<?php echo esc_attr($techno_part['popup_id']); ?>" class="search-condition__area-popup" role="dialog"
    aria-modal="true" aria-labelledby="<?php echo esc_attr($techno_part['popup_id']); ?>-title" aria-hidden="true">
    <div class="search-condition__area-popup-head">
        <p id="<?php echo esc_attr($techno_part['popup_id']); ?>-title" class="search-condition__area-popup-title">
            <?php echo esc_html($techno_part['title']); ?>
        </p>
        <button type="button" class="search-condition__area-popup-close" aria-label="勤務地選択を閉じる">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/common/icon-close.webp'); ?>"
                alt="" width="24" height="24" aria-hidden="true" decoding="async">
        </button>
    </div>
    <div class="search-condition__area-popup-body">
        <ul class="search-condition__region-list" role="tablist" aria-label="地方区分">
            <?php foreach ($techno_part['region_groups'] as $techno_region_label => $_techno_region_prefs) : ?>
                <?php
                $techno_is_active_region = ($techno_region_label === $techno_default_region);
                ?>
                <li>
                    <button type="button" class="search-condition__region-btn<?php echo $techno_is_active_region ? ' is-active' : ''; ?>"
                        role="tab"
                        aria-selected="<?php echo $techno_is_active_region ? 'true' : 'false'; ?>"
                        data-region="<?php echo esc_attr($techno_region_label); ?>">
                        <?php echo esc_html($techno_region_label); ?>
                    </button>
                </li>
            <?php endforeach; ?>
        </ul>
        <div class="search-condition__pref-list" role="tabpanel"
            aria-label="<?php echo esc_attr($techno_default_region !== '' ? $techno_default_region . 'の都道府県' : '都道府県'); ?>">
            <?php foreach ($techno_part['region_groups'] as $techno_region_label => $techno_region_prefs) : ?>
                <?php foreach ($techno_region_prefs as $techno_pref_slug => $techno_pref_label) : ?>
                    <?php
                    $techno_is_visible = ($techno_region_label === $techno_default_region);
                    ?>
                    <label class="search-condition__pref-item<?php echo $techno_is_visible ? '' : ' is-hidden'; ?>"
                        data-region="<?php echo esc_attr($techno_region_label); ?>">
                        <input type="checkbox" name="prefecture[]" value="<?php echo esc_attr($techno_pref_slug); ?>"
                            <?php checked(in_array($techno_pref_slug, $techno_part['pref_selected'], true)); ?>>
                        <span><?php echo esc_html($techno_pref_label); ?></span>
                    </label>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </div>
    </div>

    <?php
    get_template_part('template-parts/search-condition/parts/actions', null, array(
        'submit_text' => '求人を検索する',
    ));
    ?>
</div>
