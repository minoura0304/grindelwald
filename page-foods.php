<?php get_header(); ?>

    <main class="main">
      <section class="menu menu--foods">
        <div class="menu__inner">
          <h1 class="menu__title">ケーキ・お菓子</h1>
          <div class="menu__cards">
            <article class="c-card">
              <h3 class="c-card__title">期間限定の味</h3>
              <div class="c-card__slider">
                <ul class="c-card__slide">
                  <li class="c-card__item">
                    <a class="c-card__link" href="#">
                      <img
                        class="c-card__img"
                        src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/cake/pear.webp"
                        alt="まるごとラフランス"
                      />
                      <p class="c-card__name">まるごとラフランス</p>
                    </a>
                  </li>
                  <li class="c-card__item">
                    <a class="c-card__link" href="#">
                      <img
                        class="c-card__img"
                        src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/cake/helloween.webp"
                        alt="パンプキンタルト"
                      />
                      <p class="c-card__name">パンプキンタルト</p>
                    </a>
                  </li>
                  <li class="c-card__item">
                    <a class="c-card__link" href="#">
                      <img
                        class="c-card__img"
                        src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/cake/itiziku.webp"
                        alt="いちじくのおかし"
                      />
                      <p class="c-card__name">いちじくのおかし</p>
                    </a>
                  </li>
                  <li class="c-card__item">
                    <a class="c-card__link" href="#">
                      <img
                        class="c-card__img"
                        src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/cake/pear.webp"
                        alt="まるごとラフランス"
                      />
                      <p class="c-card__name">まるごとラフランス</p>
                    </a>
                  </li>
                </ul>
              </div>
<a class="c-btn c-btn--center" href="<?php echo esc_url( home_url( '/food_cat/limited/' ) ); ?>">期間限定商品を見る→</a>            </article>
            <article class="c-card">
              <h3 class="c-card__title">定番の味</h3>
              <div class="c-card__slider">
                <ul class="c-card__slide">
                  <li class="c-card__item">
                    <a class="c-card__link" href="#">
                      <img
                        class="c-card__img"
                        src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/cake/shortcake.webp"
                        alt="ショートケーキ"
                      />
                      <p class="c-card__name">ショートケーキ</p>
                    </a>
                  </li>
                  <li class="c-card__item">
                    <a class="c-card__link" href="#">
                      <img
                        class="c-card__img"
                        src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/cake/chocolate.webp"
                        alt="チョコショート"
                      />
                      <p class="c-card__name">チョコショート</p>
                    </a>
                  </li>
                  <li class="c-card__item">
                    <a class="c-card__link" href="#">
                      <img
                        class="c-card__img"
                        src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/cake/chestnut.webp"
                        alt="モンブラン"
                      />
                      <p class="c-card__name">モンブラン</p>
                    </a>
                  </li>
                  <li class="c-card__item">
                    <a class="c-card__link" href="#">
                      <img
                        class="c-card__img"
                        src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/cake/shortcake.webp"
                        alt="ショートケーキ"
                      />
                      <p class="c-card__name">ショートケーキ</p>
                    </a>
                  </li>
                </ul>
              </div>
<a class="c-btn c-btn--center" href="<?php echo esc_url( home_url( '/food_cat/regular/' ) ); ?>">定番商品を見る→</a>            </article>
          </div>
          <a class="c-btn c-btn--center" href="<?php echo esc_url( home_url( '/' ) ); ?>" onclick="if (document.referrer.indexOf(location.host) !== -1) { history.back(); return false; }">← 前のページへ戻る</a>

        </div>
      </section>
            <button class="c-top-btn" type="button">
        <span class="c-top-btn__icon">↑</span>
        <span class="c-top-btn__text">トップへ戻る</span>
      </button>
    </main>
<?php get_footer(); ?>
