<?php
if (! defined('ABSPATH')) {
    exit;
}

$techno_consult_url = isset($args['consult_url']) && $args['consult_url'] !== ''
    ? $args['consult_url']
    : (function_exists('techno_contact_url_with_inquiry')
        ? techno_contact_url_with_inquiry('consult')
        : home_url('/contact'));
$techno_apply_url = isset($args['apply_url']) && $args['apply_url'] !== ''
    ? $args['apply_url']
    : (function_exists('techno_contact_url_with_inquiry')
        ? techno_contact_url_with_inquiry('apply')
        : home_url('/contact'));
?>
<div class="single-recruit__content-wrap">
    <div class="single-recruit__cta">
        <div class="single-recruit__cta-inner">
            <p class="cta__content-text single-recruit__cta-text">気になった方は<br class="pc-only" aria-hidden="true">まずはお気軽にご応募ください</p>
            <div class="single-recruit__cta-buttons">
                <div class="single-recruit__buttons-phone single-recruit__buttons--column c-buttons--column">
                    <p class="c-buttons-text-asirai single-recruit__cta-buttons-text">｢まずは話だけ｣でもOK</p>
                    <a href="<?php echo esc_url($techno_consult_url); ?>" class="c-btn c-btn--inverse">
                        <span class="single-recruit__buttons-text c-btn__text">相談する</span>
                        <span class="single-recruit__buttons-icon c-btn__icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="45" height="8" viewBox="0 0 45 8" fill="none">
                                <path d="M0 6.90527L43 6.90527L34 0.405272" stroke="white" />
                            </svg>
                        </span>
                    </a>
                </div>
                <div class="single-recruit__buttons--column c-buttons--column">
                    <p class="c-buttons-text-asirai single-recruit__cta-buttons-text">30秒でエントリー完了</p>
                    <a href="<?php echo esc_url($techno_apply_url); ?>" class="c-btn single-recruit__btn--contact">
                        <span class="single-recruit__buttons-text c-btn__text">応募する</span>
                        <span class="single-recruit__buttons-icon c-btn__icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="45" height="8" viewBox="0 0 45 8" fill="none">
                                <path d="M0 6.90527L43 6.90527L34 0.405272" stroke="white" />
                            </svg>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>