<?php
if (!defined('ABSPATH')) {
    exit;
}
/*
Template Name: よくある質問
*/
?>
<?php get_header(); ?>
<?php
yamaso_page_start(array(
    'class' => 'page-faq',
    'title' => 'よくある質問',
    'lead' => 'MVP: FAQ セクション実装予定',
));
?>

<div class="page-faq__content-inner">
    <div class="page-faq__links">
        <div class="page-faq__link tab" data-tab="purchase">
            <p>購入について</p>
        </div>
        <div class="page-faq__link tab" data-tab="construction">
            <p>施工について</p>
        </div>
        <div class="page-faq__link tab" data-tab="glue">
            <p>接着剤について</p>
        </div>
    </div>

    <!-- 購入について -->
    <div class="page-faq__wrapper panel active" id="purchase">
        <h3 class="page-faq__wrapper-title">購入について</h3>
            <details class="page-faq__item open">
                <summary class="page-faq__q">
                    <p>特注品の対応はできますか？</p>
                    <span class="page-faq__icon"></span>
                </summary>
                <p class="page-faq__a">
                    商品や材質や大きさなどにもよりますので一度問い合わせ願います。
                </p>
            </details>
            <details class="page-faq__item open">
                <summary class="page-faq__q">
                    <p>特注品の対応はできますか？</p>
                    <span class="page-faq__icon"></span>
                </summary>
                <p class="page-faq__a">
                    商品や材質や大きさなどにもよりますので一度問い合わせ願います。
                </p>
            </details>
    </div>

    <!-- 施工について -->
    <div class="page-faq__wrapper panel" id="construction">
        <h3 class="page-faq__wrapper-title">施工について</h3>
            <details class="page-faq__item open">
                <summary class="page-faq__q">
                    <p>施工手順を教えてください。</p>
                    <span class="page-faq__icon"></span>
                </summary>
                <p class="page-faq__a">
                    施工手順を教えてください。施工手順を教えてください。施工手順を教えてください。施工手順を教えてください。
                </p>
            </details>
    </div>

    <!-- 接着剤について -->
    <div class="page-faq__wrapper panel" id="glue">
        <h3 class="page-faq__wrapper-title">接着剤について</h3>
            <details class="page-faq__item open">
                <summary class="page-faq__q">
                    <p>塩ビ管と接着する場合はどの接着剤を使用すれば良いのですか？</p>
                    <span class="page-faq__icon"></span>
                </summary>
                <p class="page-faq__a">
                    塩ビ管と接着する場合はどの接着剤を使用すれば良いのですか？塩ビ管と接着する場合はどの接着剤を使用すれば良いのですか？塩ビ管と接着する場合はどの接着剤を使用すれば良いのですか？塩ビ管と接着する場合はどの接着剤を使用すれば良いのですか？塩ビ管と接着する場合はどの接着剤を使用すれば良いのですか？  
                </p>
            </details>
    </div>
</div>

<?php
yamaso_page_end(array(
    'class' => 'page-faq',
));
?>



<?php get_footer(); ?> 