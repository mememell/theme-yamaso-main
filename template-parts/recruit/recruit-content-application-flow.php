<?php
if (! defined('ABSPATH')) {
    exit;
}

$techno_heading = isset($args['heading']) && $args['heading'] !== ''
    ? (string) $args['heading']
    : '応募までの流れ';
$techno_apply_url = isset($args['apply_url']) && $args['apply_url'] !== ''
    ? (string) $args['apply_url']
    : (function_exists('techno_contact_url_with_inquiry')
        ? techno_contact_url_with_inquiry('apply')
        : home_url('/contact'));
$techno_btn_image = get_template_directory_uri() . '/assets/images/recruit/single-recruit-btn.webp';
?>
<div class="single-recruit__content-wrap">
    <p class="single-recruit__h2-heading"><span><?php echo esc_html($techno_heading); ?></span></p>
    <ul class="single-recruit__content-cards">
        <li class="single-recruit__content-card">
            <div class="single-recruit__content-card-header">
                <span class="single-recruit__content-card-number">1</span>
                <p class="single-recruit__content-card-title">応募</p>
            </div>
            <p class="single-recruit__content-card-description">応募フォームに必要事項を入力後送信</p>
            <a href="<?php echo esc_url($techno_apply_url); ?>" class="single-recruit__content-card-btn">
                <span class="single-recruit__content-card-btn-text">
                    Web応募は<br class="pc-only" aria-hidden="true">
                    24時間<br class="tab-br" aria-hidden="true">受付中！
                </span>
                <span class="single-recruit__content-card-btn-icon">
                    <img src="<?php echo esc_url($techno_btn_image); ?>" alt="" width="24" height="auto"
                        loading="lazy" decoding="async">
                </span>
            </a>
        </li>
        <li class="single-recruit__content-card">
            <div class="single-recruit__content-card-header">
                <span class="single-recruit__content-card-number">2</span>
                <p class="single-recruit__content-card-title">面接予約</p>
            </div>
            <p class="single-recruit__content-card-description">応募後、担当者よりご案内。平日18時以降や土日祝の予約可能！</p>
        </li>
        <li class="single-recruit__content-card">
            <div class="single-recruit__content-card-header">
                <span class="single-recruit__content-card-number">3</span>
                <p class="single-recruit__content-card-title">Web面接</p>
            </div>
            <p class="single-recruit__content-card-description">専用URLから面接参加。アプリのDLは不要！</p>
        </li>
        <li class="single-recruit__content-card">
            <div class="single-recruit__content-card-header">
                <span class="single-recruit__content-card-number">4</span>
                <p class="single-recruit__content-card-title">内定</p>
            </div>
            <p class="single-recruit__content-card-description">
                担当者より内定のご連絡。勤務開始日を決定→研修→お仕事スタート</p>
        </li>
    </ul>
</div>
