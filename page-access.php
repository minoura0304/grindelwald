<?php get_header(); ?>

    <main class="main">
      <section class="access access--page">
        <div class="access__inner">
          <h1 class="access__title">店舗案内</h1>
          <img
            class="access__intro"
            src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/access-intro.svg"
            alt="赤いテント屋根と木製看板が目印の洋菓子店グリンデルワルトの外観"          />
          <div class="access__panel">
            <dl class="access__list">
              <div class="access__row">
                <dt class="access__name">店名</dt>
                <dd class="access__value">グリンデルワルト</dd>
              </div>

              <div class="access__row">
                <dt class="access__name">住所</dt>
                <dd class="access__value">
                  岐阜県可児市長洞256-3<br />
                  <a
                    class="access__link"
                    href="https://maps.app.goo.gl/gXuMHvZYLwBGnFuf8"
                    target="_blank"
                    >Googleマップで見る</a
                  >
                </dd>
              </div>

              <div class="access__row">
                <dt class="access__name">アクセス</dt>
                <dd class="access__value">西可児駅から車で5分</dd>
              </div>

              <div class="access__row">
                <dt class="access__name">Tel</dt>
                <dd class="access__value">
                  <a class="access__tel" href="tel:0574652413">0574-65-2413</a>
                </dd>
              </div>

              <div class="access__row">
                <dt class="access__name">営業時間</dt>
                <dd class="access__value">
                  10:00〜18:00<br />
                  (喫茶・イートイン 〜16:30)
                </dd>
              </div>

              <div class="access__row">
                <dt class="access__name">定休日</dt>
                <dd class="access__value">火曜日（振替あり）</dd>
              </div>

              <div class="access__row">
                <dt class="access__name">駐車場</dt>
                <dd class="access__value">あり</dd>
              </div>

              <div class="access__row">
                <dt class="access__name">支払い方法</dt>
                <dd class="access__value">現金のみ</dd>
              </div>
            </dl>
            <img
              class="access__map"
              src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/map.svg"
              alt="グリンデルワルト周辺の地図"
            />
          </div>
        </div>
      </section>

<?php get_template_part( 'template-parts/section-information' ); ?>
<?php get_template_part('template-parts/btn-top'); ?>    </main>
<?php get_footer(); ?>
