<?php
if (! defined('ABSPATH')) exit;
/* 
Template Name: fv
*/
?>
<section class="cta">
    <div class="cta__inner">
        <div class="cta__content">
            <p class="cta__title">CONTACT</p>
            <p class="cta__content-text">まずはお気軽にご相談ください</p>
            <div class="cta__content-buttons-wrapper">
                <div class="c-buttons--column cta__content-buttons">
                    <p class="c-buttons-text-asirai">｢まずは話だけ｣でもOK</p>
                    <a href="<?php echo esc_url(function_exists('techno_contact_url_with_inquiry') ? techno_contact_url_with_inquiry('consult') : home_url('/contact')); ?>"
                        class="c-btn c-btn--inverse cta__content-btn">
                        <span class="c-btn__text">相談する</span>
                        <span class="c-btn__icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="45" height="8" viewBox="0 0 45 8" fill="none">
                                <path d="M0 6.90527L43 6.90527L34 0.405272" stroke="#00336E"></path>
                            </svg>
                        </span>
                    </a>
                </div><!-- / -->
                <div class="c-buttons--column cta__content-buttons">
                    <p class="c-buttons-text-asirai">30秒でエントリー完了</p>
                    <a href="<?php echo esc_url(function_exists('techno_contact_url_with_inquiry') ? techno_contact_url_with_inquiry('apply') : home_url('/contact')); ?>"
                        class="c-btn cta__content-btn">
                        <span class="c-btn__text">応募する</span>
                        <span class="c-btn__icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="45" height="8" viewBox="0 0 45 8" fill="none">
                                <path d="M0 6.90527L43 6.90527L34 0.405272" stroke="white" />
                            </svg>
                        </span>
                    </a>
                </div><!-- / -->
            </div><!-- / -->
        </div>
    </div>
</section>