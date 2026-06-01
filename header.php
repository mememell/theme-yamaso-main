<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="format-detection" content="telephone=no">


    <link rel="canonical" href="<?php echo home_url(); ?>">
    <!-- favicon -->
    <link rel="icon" href="<?php echo get_template_directory_uri(); ?>/assets/images/favicon.ico" type="image/x-icon">
    <?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>
    <div class="header-top">
        <a href="<?php echo home_url(); ?>" class="header-top__logo">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/midori-group.webp" alt="midori group"
                width="66" height="40">
        </a>
    </div>
    <header class="header">
        <div class="header__inner">
            <div class="header__logo">
                <a href="<?php echo home_url(); ?>">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/logo.webp" alt="YAMASO"
                        width="243" height="51">
                </a>
            </div>
            <?php if (!is_page('contact')): ?>
            <button class="menu-button" aria-label="メニューを開く" aria-expanded="false">
                <span class="menu-icon">
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </button>
            <nav class="header__nav">
                <ul class="header__nav-list">
                    <li class="header__nav-item">
                        <a href="<?php echo home_url('/column'); ?>">
                            お知らせ
                        </a>
                    </li>
                    <li class="header__nav-item">
                        <a href="<?php echo home_url('/column'); ?>">
                            製品案内
                        </a>
                        <ul class="header__nav-submenu">
                            <li class="header__nav-submenu-item">
                                <a href="<?php echo home_url('/work/#job-descriptions'); ?>">職種紹介</a>
                            </li>
                            <li class="header__nav-submenu-item">
                                <a href="<?php echo home_url('/work/#daily-workflow'); ?>">1日の流れ</a>
                            </li>
                            <li class="header__nav-submenu-item">
                                <a href="<?php echo home_url('/work/#career-progression'); ?>">キャリアパス</a>
                            </li>
                        </ul>
                    </li>
                    <li class="header__nav-item">
                        <a href="<?php echo home_url('/column'); ?>">
                            カタログ・取扱説明書
                        </a>
                    </li>
                    <li class="header__nav-item">
                        <a href="<?php echo home_url('/column'); ?>">
                            各種種類
                        </a>
                        <ul class="header__nav-submenu">
                            <li class="header__nav-submenu-item">
                                <a href="<?php echo home_url('/work/#job-descriptions'); ?>">職種紹介</a>
                            </li>
                            <li class="header__nav-submenu-item">
                                <a href="<?php echo home_url('/work/#daily-workflow'); ?>">1日の流れ</a>
                            </li>
                            <li class="header__nav-submenu-item">
                                <a href="<?php echo home_url('/work/#career-progression'); ?>">キャリアパス</a>
                            </li>
                        </ul>
                    </li>
                    <li class="header__nav-item">
                        <a href="<?php echo home_url('/column'); ?>">
                            会社案内
                        </a>
                    </li>
                    <li class="header__nav-item">
                        <a href="<?php echo home_url('/column'); ?>">
                            採用情報
                        </a>
                    </li>
                </ul>
            </nav>
            <div class="header__btn-wrap">
                <a href="<?php echo home_url('/contact'); ?>" class="header__btn header__btn--contact">
                    <span class="header__btn-icon">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/icon-email.webp" alt="カタログ請求 お問い合わせ" width="42" height="33">
                    </span>
                    <span class="header__btn-text">カタログ請求<br>お問い合わせ</span>
                </a>
                <a href="<?php echo home_url('/contact'); ?>" class="header__btn header__btn--shop">
                    <span class="header__btn-icon">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/icon-shop.webp" alt="ONLINE SHOP" width="40" height="40">
                    </span>
                    <span class="header__btn-text">ONLINE SHOP</span>
                </a>
            </div>
            <?php endif; ?>
        </div>
    </header>
    <?php if (!is_page('contact')): ?>
    <div class="overlay" aria-hidden="true"></div>
    <nav class="header__nav-sp" aria-hidden="true">
        <div class="header__nav-sp-inner">
            <ul class="header__nav-list">
                <li class="header__nav-item">
                    <a href="<?php echo home_url('/column'); ?>">
                        コラム

                    </a>
                </li>
                <li class="header__nav-item">
                    <a
                        href="<?php echo esc_url(function_exists('techno_jobs_archive_base_url') ? techno_jobs_archive_base_url() : home_url('/job/')); ?>">
                        仕事を探す
                    </a>
                </li>
                <li class="header__nav-item">
                    <a href="<?php echo home_url('/privacy-policy'); ?>">
                        プライバシーポリシー
                    </a>
                </li>
            </ul>
            <a href="<?php echo esc_url(function_exists('techno_jobs_keep_list_url') ? techno_jobs_keep_list_url() : home_url('/job/')); ?>"
                class="header__favorite c-favorite" data-jobs-keep-link>
                <span class=" header__favorite-icon c-favorite__icon">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/icon-star.webp"
                        alt="お気に入り" width="32" height="32">
                </span>
                <span class="header__favorite-text c-favorite__text">キープ中</span>

            </a>
            <a href="<?php echo home_url('/contact'); ?>" class="header__btn c-btn">
                <span class="header__btn-text c-btn__text">お問い合わせ</span>
                <span class="header__btn-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="45" height="8" viewBox="0 0 45 8" fill="none">
                        <path d="M0 6.90527L43 6.90527L34 0.405272" stroke="white" />
                    </svg>
                </span>
            </a>
        </div>
        <div class="header__nav-sp-close">
            <button class="header__nav-sp-close-button" aria-label="メニューを閉じる" aria-expanded="false">
                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 26 26" fill="none">
                    <path d="M24.5 1.5L1.5 24.5M1.5 1.5L24.5 24.5" stroke="url(#paint0_linear_2222_728)"
                        stroke-width="3" stroke-linecap="round" />
                    <defs>
                        <linearGradient id="paint0_linear_2222_728" x1="1.5" y1="13" x2="24.5" y2="13"
                            gradientUnits="userSpaceOnUse">
                            <stop stop-color="#00BCDD" />
                            <stop offset="1" stop-color="#00336E" />
                        </linearGradient>
                    </defs>
                </svg>
            </button>
        </div>

    </nav>
    <?php endif; ?>
    <div class="floating fixed">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="floating__link">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/line-bunner.webp" alt="公式ラインを登録"
                width="40" height="40">
        </a>
    </div>