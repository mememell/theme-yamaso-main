<?php
if (! defined('ABSPATH')) {
    exit;
}

$techno_after_flow_steps = array(
    '入社',
    '導入・基礎研修',
    'ものつくり研修',
    '職場見学',
    '配属先決定',
    '引越先決定',
    '引越',
    '配属・業務開始',
);

if (isset($args['steps']) && is_array($args['steps']) && $args['steps'] !== array()) {
    $techno_after_flow_steps = array_values(array_filter(array_map('strval', $args['steps'])));
}

$techno_heading = isset($args['heading']) && $args['heading'] !== ''
    ? (string) $args['heading']
    : '入社後の流れ';
?>
<div class="single-recruit__content-wrap">
    <p class="single-recruit__h2-heading"><span><?php echo esc_html($techno_heading); ?></span></p>
    <div class="single-recruit__content-after-flow">
        <ul class="single-recruit__content-after-flow-list">
            <?php foreach ($techno_after_flow_steps as $techno_step) : ?>
            <li class="single-recruit__content-after-flow-item">
                <p class="single-recruit__content-after-flow-title"><?php echo esc_html($techno_step); ?></p>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>
