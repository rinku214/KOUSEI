<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex" />

    <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/2.1.1/model-viewer.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/ja.js"></script>

    <title>鋼誠</title>

    <?php wp_head() ?>
</head>
<div class="l-header__overlay" id="js-overlay"></div>
<header class="l-header">
    <div class="l-header__inner">
        <a class="l-header__logo" href=" <?php echo home_url(); ?>">鋼誠</a>

        <nav class="l-header__nav" id="js-drawer-target">
            <ul class="l-header__list" id="js-header__list">
                <li class="l-header__item <?php if (is_front_page()) echo 'is-active'; ?>"><a href="<?php echo home_url(); ?>">ホーム</a></li>
                <li class="l-header__item <?php if (is_page('Craftsmanship')) echo 'is-active'; ?>"><a href="<?php echo home_url('Craftsmanship'); ?>">匠の技</a></li>
                <li class="l-header__item <?php if (is_page('Made-to-order')) echo 'is-active'; ?>"><a href="<?php echo home_url('Made-to-order'); ?>">オーダーメイド</a></li>
                <li class="l-header__item <?php if (is_page('Products')) echo 'is-active'; ?>"><a href="<?php echo home_url('Products'); ?>">商品一覧</a></li>
                <li class="l-header__item <?php if (is_page('Store-Access')) echo 'is-active'; ?>"><a href="<?php echo home_url('Store-Access'); ?>">店舗・アクセス</a></li>
            </ul>
            <button aria-label="カートを開く" class="l-header__cart l-header__cart-pc">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M7.99969 21.9993C8.55198 21.9993 8.99969 21.5516 8.99969 20.9993C8.99969 20.447 8.55198 19.9993 7.99969 19.9993C7.44741 19.9993 6.99969 20.447 6.99969 20.9993C6.99969 21.5516 7.44741 21.9993 7.99969 21.9993Z" stroke="#currentcolor" stroke-width="1.99992" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M18.9993 21.9993C19.5516 21.9993 19.9993 21.5516 19.9993 20.9993C19.9993 20.447 19.5516 19.9993 18.9993 19.9993C18.447 19.9993 17.9993 20.447 17.9993 20.9993C17.9993 21.5516 18.447 21.9993 18.9993 21.9993Z" stroke="#currentcolor" stroke-width="1.99992" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M2.04999 2.05005H4.04999L6.70999 14.47C6.80757 14.9249 7.06066 15.3315 7.4257 15.6199C7.79074 15.9083 8.24489 16.0604 8.70999 16.05H18.49C18.9452 16.0493 19.3865 15.8933 19.741 15.6079C20.0956 15.3224 20.3421 14.9246 20.44 14.48L22.09 7.05005H5.11999" stroke="#currentcolor" stroke-width="1.99992" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
        </nav>

        <div class="l-header__buttons">
            <button aria-label="カートを開く" class="l-header__cart">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M7.99969 21.9993C8.55198 21.9993 8.99969 21.5516 8.99969 20.9993C8.99969 20.447 8.55198 19.9993 7.99969 19.9993C7.44741 19.9993 6.99969 20.447 6.99969 20.9993C6.99969 21.5516 7.44741 21.9993 7.99969 21.9993Z" stroke="#currentcolor" stroke-width="1.99992" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M18.9993 21.9993C19.5516 21.9993 19.9993 21.5516 19.9993 20.9993C19.9993 20.447 19.5516 19.9993 18.9993 19.9993C18.447 19.9993 17.9993 20.447 17.9993 20.9993C17.9993 21.5516 18.447 21.9993 18.9993 21.9993Z" stroke="#currentcolor" stroke-width="1.99992" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M2.04999 2.05005H4.04999L6.70999 14.47C6.80757 14.9249 7.06066 15.3315 7.4257 15.6199C7.79074 15.9083 8.24489 16.0604 8.70999 16.05H18.49C18.9452 16.0493 19.3865 15.8933 19.741 15.6079C20.0956 15.3224 20.3421 14.9246 20.44 14.48L22.09 7.05005H5.11999" stroke="#currentcolor" stroke-width="1.99992" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>

            <button
                class="l-header__drawer-icon"
                id="js-drawer-icon"
                aria-controls="header__nav"
                aria-expanded="false"
                aria-label="メニューを開く">

                <span class="l-header__drawer-line"></span>
                <span class="l-header__drawer-line"></span>
                <span class="l-header__drawer-line"></span>
            </button>
        </div>

        <nav class="l-header__cart-drawer" id="js-header-cart">
            <div class="l-header__cart-head">
                <h2>カート</h2>
                <div class="l-header__cart-line" id="js-cart-close-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M18 6L6 18" stroke="#B0B0B0" stroke-width="1.99992" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M6 6L18 18" stroke="#B0B0B0" stroke-width="1.99992" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
            </div>
            <ul class="l-header__cart-lists">
                <li class="l-header__cart-list"></li>
            </ul>
        </nav>

    </div>
</header>

<body>