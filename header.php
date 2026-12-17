<!doctype html>
<html lang="ja">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>グリンデルワルト</title>
    <meta
      name="description"
      content="岐阜県可児市の洋菓子店グリンデルワルト。定番ケーキや季節限定商品、お誕生日ケーキ、喫茶・イートインをご案内します。"
    />
  <link rel="preload" href="<?php echo esc_url( get_template_directory_uri() ); ?>/font/KiwiMaru-Medium.woff2" as="font" type="font/woff2" crossorigin>
          <?php wp_head(); ?>
  </head>
<body <?php body_class(); ?>>
      <header class="header">
      <div class="header__inner">
        <div class="header__logo">
          <a class="header__logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
            <img
              class="header__logo-img"
              src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/logo_color.svg"
              alt="グリンデルワルト"
              width="300"
              height="78"
            />
          </a>
        </div>
        <nav class="nav-pc" aria-label="メインナビゲーション">
          <ul class="nav-pc__list">
            <li class="nav-pc__item">
              <a class="nav-pc__link" href="<?php echo esc_url( home_url( '/' ) ); ?>">ホーム</a>
            </li>
            <li class="nav-pc__item">
              <a class="nav-pc__link" href="<?php echo esc_url( home_url( '/foods/' ) ); ?>">ケーキ・お菓子</a>
            </li>
            <li class="nav-pc__item">
              <a class="nav-pc__link" href="<?php echo esc_url( home_url( '/birthday/' ) ); ?>"
                >おたんじょうびケーキ</a
              >
            </li>
            <li class="nav-pc__item">
              <a class="nav-pc__link" href="<?php echo esc_url( home_url( '/access/' ) ); ?>">店舗案内</a>
            </li>
          </ul>
        </nav>

        <button
          class="nav-hamburger"
          type="button"
          aria-label="メニューを開く"
          aria-controls="mobile-navigation"
          aria-expanded="false"
        >
          <span class="nav-hamburger__line"></span>
          <span class="nav-hamburger__line"></span>
          <span class="nav-hamburger__line"></span>
        </button>
      </div>
      <nav
        class="nav-mobile"
        id="mobile-navigation"
        aria-label="モバイルナビゲーション"
        aria-hidden="true"
      >
        <ul class="nav-mobile__list">
          <li class="nav-mobile__item">
              <a class="nav-mobile__link" href="<?php echo esc_url( home_url( '/foods/' ) ); ?>">ケーキ・お菓子</a>
          </li>
          <li class="nav-mobile__item">
              <a class="nav-mobile__link" href="<?php echo esc_url( home_url( '/birthday/' ) ); ?>"
                >おたんじょうびケーキ</a
            >
          </li>
          <li class="nav-mobile__item">
              <a class="nav-mobile__link" href="<?php echo esc_url( home_url( '/access/' ) ); ?>">店舗案内</a>
          </li>
        </ul>
        <div class="nav-mobile__info">
          <p class="nav-mobile__hours">営業時間 10:00〜18:00</p>
          <a class="nav-mobile__tel" href="tel:0574652413">Tel.0574-65-2413</a>
          <a
            class="nav-mobile__shop-link"
            href="<?php echo esc_url( home_url( '/' ) ); ?>"
            aria-label="トップページへ"
          >
            <img
              class="nav-mobile__shop"
              src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/logo.svg"
              alt="グリンデルワルト"
              width="232"
              height="150"
            />
          </a>
        </div>
      </nav>
    </header>
