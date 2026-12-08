    <?php get_header(); ?>
    <main class="main">
      <section class="birthday-page">
        <div class="birthday-page__inner">
          <h1 class="birthday-page__title">おたんじょうびケーキ</h1>
          <div class="birthday-page__text-group">
            <p class="birthday-page__text">
              特別な日のケーキはグリンデルワルトで。<br />一つ一つ、心を込めて手作りいたします。
            </p>
            <p class="birthday-page__text">
              <span class="birthday-page__reservation-before"
                >ご予約は店頭またはお電話にて、</span
              ><wbr /><span class="birthday-page__reservation-after"
                ><span class="birthday-page__reservation-deadline">前日まで</span
                >にお願いいたします。</span
              >
            </p>
          </div>
          <img
            class="birthday-page__img"
            src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/birthdaycake.svg"
            alt=""
            width="600"
            height="600"
          />
          <p class=" birthday-page__caption">※写真は15cmのケーキです。</p>
          <dl class="birthday-page__panel">
            <div class="birthday-page__list">
              <h3 class="birthday-page__size">生クリーム</h3>
              <dt class="birthday-page__cm">15cm</dt>
              <dd class="birthday-page__price">3,672円</dd>
              <dt class="birthday-page__cm">18cm</dt>
              <dd class="birthday-page__price">4,212円</dd>
              <dt class="birthday-page__cm">21cm</dt>
              <dd class="birthday-page__price">4,860円</dd>
              <dt class="birthday-page__cm">24cm</dt>
              <dd class="birthday-page__price">7,236円</dd>
              <dt class="birthday-page__cm">27cm</dt>
              <dd class="birthday-page__price">9,396円</dd>
              <dt class="birthday-page__cm">30cm</dt>
              <dd class="birthday-page__price">11,556円</dd>
            </div>
            <div class="birthday-page__list">
              <h3 class="birthday-page__size">生チョコ</h3>
              <dt class="birthday-page__cm">15cm</dt>
              <dd class="birthday-page__price">3,888円</dd>
              <dt class="birthday-page__cm">18cm</dt>
              <dd class="birthday-page__price">4,428円</dd>
              <dt class="birthday-page__cm">21cm</dt>
              <dd class="birthday-page__price">5,076円</dd>
              <dt class="birthday-page__cm">24cm</dt>
              <dd class="birthday-page__price">7,560円</dd>
              <dt class="birthday-page__cm">27cm</dt>
              <dd class="birthday-page__price">9,828円</dd>
              <dt class="birthday-page__cm">30cm</dt>
              <dd class="birthday-page__price">11,988円</dd>
            </div>
          </dl>
          <p class="food__text">※表示価格は税込です。</p>
          <p class="birthday-page__text">※サイズはすべて直径です。</p>
        </div>
      </section>

      <section class="access access--birthday">
        <div class="access__inner">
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
                  <a href="tel:0574652413">0574-65-2413</a>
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
<?php get_template_part( 'template-parts/btn-back' ); ?>
        </div>
      </section>
<?php get_template_part('template-parts/btn-top'); ?>    </main>
    </main>
<?php get_footer(); ?>
