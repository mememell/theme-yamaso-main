<?php
if (!defined('ABSPATH')) {
    exit;
}

$documents = array(
    array(
        'label' => '品質証明書・SDS',
        'url' => yamaso_url('document01/'),
    ),
    array(
        'label' => '出荷証明書',
        'url' => yamaso_url('document02/'),
    ),
    array(
        'label' => '製品保証書発行依頼',
        'url' => yamaso_url('document03/'),
    ),
    array(
        'label' => '排水能力証明書発行依頼',
        'url' => yamaso_url('document04/'),
    ),
    array(
        'label' => 'カタログ・取扱説明書',
        'url' => yamaso_url('catalog/'),
    ),
    array(
        'label' => '簡易シミュレーション',
        'url' => yamaso_url('simulation/'),
    ),
);
?>
<section class="top-documents" id="documents">
    <div class="top-documents__inner">
        <h2 class="top-documents__title">各種書類</h2>
        <ul class="top-documents__list">
            <?php foreach ($documents as $document) : ?>
                <li class="top-documents__item">
                    <a class="top-documents__link" href="<?php echo esc_url($document['url']); ?>">
                        <?php echo esc_html($document['label']); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
