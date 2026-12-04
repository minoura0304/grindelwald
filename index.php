<?php get_header(); ?>
    <main class="main">
      <section class="mainvisual">
        <div class="mainvisual__inner">
          <h1 class="mainvisual__lead">
            <img
              class="mainvisual__lead-img"
              src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/copy.svg"
              alt="いつものおやつにお腹いっぱいのしあわせを"
              width="212"
              height="150"
            />
          </h1>
          <div class="mainvisual__slider">
            <ul class="mainvisual__slider-list">
              <li class="mainvisual__slider-item">
                <img
                  class="mainvisual__slider-img"
                  src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/outside_store.webp"
                  alt="グリンデルワルト外観"
                  width="919"
                  height="614"
                />
              </li>
              <li class="mainvisual__slider-item">
                <img
                  class="mainvisual__slider-img"
                  src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/cakes.webp"
                  alt="ケーキ一覧"
                  width="919"
                  height="614"
                />
              </li>
              <li class="mainvisual__slider-item">
                <img
                  class="mainvisual__slider-img"
                  src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/inside_store.webp"
                  alt="喫茶イートイン"
                  width="919"
                  height="614"
                />
              </li>
            </ul>
          </div>
        </div>
      </section>
      <section class="about">
        <div class="about__inner">
          <div class="about__body">
            <h2 class="about__lead">いつもの日にも、<br />特別な日にも。</h2>
            <p class="about__text">
              誰もが安心する味を、<br />みんなが笑顔になれる味を<br />お届けします。
            </p>
          </div>
          <img
            class="c-human-img"
            src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/grandmother.webp"
            alt=""
            width="800"
            height="600"
          />
        </div>
      </section>

<section class="menu">
  <div class="menu__inner">
    <h2 class="menu__title">ケーキ・お菓子</h2>
    <div class="menu__cards">
      <article class="c-card">
        <h3 class="c-card__title">期間限定の味</h3>
        <?php
          $limited_query = new WP_Query( array(
            'post_type'      => 'food',
            'posts_per_page' => 6,
            'tax_query'      => array(
              array(
                'taxonomy' => 'food_cat',
                'field'    => 'slug',
                'terms'    => 'limited',
              ),
            ),
          ) );
        ?>
        <?php if ( $limited_query->have_posts() ) : ?>
          <?php
            $count = $limited_query->post_count;
            $total = ( $count >= 2 ) ? ( $count + 1 ) : 1;
            $duration = $count * 5.0;
          ?>
          <div class="c-card__slider">
            <ul class="c-card__slide"
                style="--total: <?php echo esc_attr( $total ); ?>; <?php echo ( $count >= 2 ) ? 'animation: cardSlideLim_' . $count . ' ' . $duration . 's infinite ease-in-out;' : 'animation: none;'; ?>">
              <?php while ( $limited_query->have_posts() ) : $limited_query->the_post(); ?>
                <li class="c-card__item">
                  <a class="c-card__link" href="<?php the_permalink(); ?>">
                    <?php if ( has_post_thumbnail() ) : ?>
                      <?php the_post_thumbnail( 'medium_large', array( 'class' => 'c-card__img' ) ); ?>
                    <?php else : ?>
                      <img class="c-card__img" src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/logo_color.svg" alt="<?php the_title_attribute(); ?>" />
                    <?php endif; ?>
                    <p class="c-card__name"><?php the_title(); ?></p>
                  </a>
                </li>
              <?php endwhile; ?>

              <?php if ( $count >= 2 ) : $limited_query->rewind_posts(); $limited_query->the_post(); ?>
                <li class="c-card__item">
                  <a class="c-card__link" href="<?php the_permalink(); ?>">
                    <?php if ( has_post_thumbnail() ) : ?>
                      <?php the_post_thumbnail( 'medium_large', array( 'class' => 'c-card__img' ) ); ?>
                    <?php else : ?>
                      <img class="c-card__img" src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/logo_color.svg" alt="<?php the_title_attribute(); ?>" />
                    <?php endif; ?>
                    <p class="c-card__name"><?php the_title(); ?></p>
                  </a>
                </li>
              <?php endif; ?>
            </ul>
          </div>

          <?php if ( $count >= 2 ) : ?>
            <style>
              @keyframes cardSlideLim_<?php echo $count; ?> {
                <?php
                  $step = 100 / $count;
                  for ( $i = 0; $i < $count; $i++ ) {
                    $s = round( $i * $step, 2 );
                    $h = round( ( $i + 0.72 ) * $step, 2 );
                    $x = round( -100 * ( $i / $total ), 2 );
                    echo "{$s}%, {$h}% { transform: translateX({$x}%); }\n";
                  }
                  $end_x = round( -100 * ( $count / $total ), 2 );
                  echo "100% { transform: translateX({$end_x}%); }\n";
                ?>
              }
            </style>
          <?php endif; ?>
        <?php else : ?>
          <div class="c-card__slider">
            <p class="c-card__name">現在、期間限定商品は準備中です。</p>
          </div>
        <?php endif; wp_reset_postdata(); ?>

        <a class="c-btn c-btn--center" href="<?php echo esc_url( home_url( '/food_cat/limited/' ) ); ?>">期間限定商品を見る→</a>
      </article>
      <article class="c-card">
        <h3 class="c-card__title">定番の味</h3>
        <?php
          $regular_query = new WP_Query( array(
            'post_type'      => 'food',
            'posts_per_page' => 6,
            'tax_query'      => array(
              array(
                'taxonomy' => 'food_cat',
                'field'    => 'slug',
                'terms'    => 'regular',
              ),
            ),
          ) );
        ?>
        <?php if ( $regular_query->have_posts() ) : ?>
          <?php
            $count_reg = $regular_query->post_count;
            $total_reg = ( $count_reg >= 2 ) ? ( $count_reg + 1 ) : 1;
            $duration_reg = $count_reg * 5.0;
          ?>
          <div class="c-card__slider">
            <ul class="c-card__slide"
                style="--total: <?php echo esc_attr( $total_reg ); ?>; <?php echo ( $count_reg >= 2 ) ? 'animation: cardSlideReg_' . $count_reg . ' ' . $duration_reg . 's infinite ease-in-out;' : 'animation: none;'; ?>">
              <?php while ( $regular_query->have_posts() ) : $regular_query->the_post(); ?>
                <li class="c-card__item">
                  <a class="c-card__link" href="<?php the_permalink(); ?>">
                    <?php if ( has_post_thumbnail() ) : ?>
                      <?php the_post_thumbnail( 'medium_large', array( 'class' => 'c-card__img' ) ); ?>
                    <?php else : ?>
                      <img class="c-card__img" src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/logo_color.svg" alt="<?php the_title_attribute(); ?>" />
                    <?php endif; ?>
                    <p class="c-card__name"><?php the_title(); ?></p>
                  </a>
                </li>
              <?php endwhile; ?>

              <?php if ( $count_reg >= 2 ) : $regular_query->rewind_posts(); $regular_query->the_post(); ?>
                <li class="c-card__item">
                  <a class="c-card__link" href="<?php the_permalink(); ?>">
                    <?php if ( has_post_thumbnail() ) : ?>
                      <?php the_post_thumbnail( 'medium_large', array( 'class' => 'c-card__img' ) ); ?>
                    <?php else : ?>
                      <img class="c-card__img" src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/logo_color.svg" alt="<?php the_title_attribute(); ?>" />
                    <?php endif; ?>
                    <p class="c-card__name"><?php the_title(); ?></p>
                  </a>
                </li>
              <?php endif; ?>
            </ul>
          </div>

          <?php if ( $count_reg >= 2 ) : ?>
            <style>
              @keyframes cardSlideReg_<?php echo $count_reg; ?> {
                <?php
                  $step_reg = 100 / $count_reg;
                  for ( $i = 0; $i < $count_reg; $i++ ) {
                    $s = round( $i * $step_reg, 2 );
                    $h = round( ( $i + 0.72 ) * $step_reg, 2 );
                    $x = round( -100 * ( $i / $total_reg ), 2 );
                    echo "{$s}%, {$h}% { transform: translateX({$x}%); }\n";
                  }
                  $end_x = round( -100 * ( $count_reg / $total_reg ), 2 );
                  echo "100% { transform: translateX({$end_x}%); }\n";
                ?>
              }
            </style>
          <?php endif; ?>
        <?php else : ?>
          <div class="c-card__slider">
            <p class="c-card__name">現在、定番商品は準備中です。</p>
          </div>
        <?php endif; wp_reset_postdata(); ?>

        <a class="c-btn c-btn--center" href="<?php echo esc_url( home_url( '/food_cat/regular/' ) ); ?>">定番商品を見る→</a>
      </article>
    </div>
    <div class="menu__inside">
      <div class="menu__inside-body">
        <h3 class="menu__inside-lead">店内でも<br />召し上がれます。</h3>
        <p class="menu__inside-text">
          お席をご用意しておりますので、<br />
          お気軽にご利用ください。
        </p>
      </div>
      <img
        class="c-human-img menu__inside-img"
        src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/woman.webp"
        alt=""
        width="800"
        height="600"
      />
    </div>
  </div>
</section>
      <section class="birthday">
        <img
          class="birthday__deco"
          src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/cake.svg"
          alt=""
          width="151"
          height="150"
        />
        <div class="birthday__inner">
          <h2 class="birthday__title">おたんじょうびケーキ</h2>
          <div class="birthday__body">
            <h3 class="birthday__lead">
              笑顔が集まる<br />お祝いのテーブルに。
            </h3>
            <div class="birthday__text-group">
              <p class="birthday__text">
                特別な日のケーキはグリンデルワルトで。<br />一つ一つ、心を込めて手作りいたします。
              </p>
              <p class="birthday__text">
                ご予約は店頭またはお電話にて､ <wbr /><span
                  class="birthday__highlight"
                  >前日まで</span
                >にお願いいたします。
              </p>
            </div>
            <a class="c-btn" href="<?php echo esc_url( home_url( '/birthday/' ) ); ?>">ご予約について→</a>
          </div>
          <img
            class="c-human-img birthday__human-img"
            src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/boy.webp"
            alt=""
            width="800"
            height="600"
          />
        </div>
      </section>
      <section class="instagram">
        <div class="instagram__inner">
          <h2 class="instagram__title">Instagram</h2>
          <p class="instagram__text">最新情報発信中！</p>
          <a
            class="instagram__link"
            href="https://www.instagram.com/grindelwald2563/"
            target="_blank"
          >
            <img
              class="instagram__icon"
              src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram_Glyph_Gradient.svg"
              alt=""
              width="150"
              height="150"
            />
            <p class="instagram__id">＠grindelwald2563</p>
          </a>
        </div>
        <div class="instagram__gallery">
          <div class="instagram__gallery-slide">
            <div class="instagram__gallery-set">
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram01.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram02.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram03.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram04.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram05.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram06.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram07.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram08.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
              />
            </div>

            <div class="instagram__gallery-set">
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram01.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram02.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram03.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram04.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram05.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram06.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram07.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram08.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
              />
            </div>
          </div>
        </div>
      </section>

      <section class="information">
        <div class="information__inner">
          <h2 class="information__title">新着情報</h2>
          <dl class="information__list">
            <div class="information__row">
              <dt class="information__date">2026/10/20</dt>
              <dd class="information__text">
                10月のカレンダーを公開しました。
              </dd>
            </div>
            <div class="information__row">
              <dt class="information__date">2026/11/20</dt>
              <dd class="information__text">
                11月のカレンダーを公開しました。
              </dd>
            </div>
          </dl>
        </div>
      </section>

      <section class="access">
        <div class="access__inner">
          <img
            class="access__logo"
            src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/logo.svg"
            alt="グリンデルワルト"
            width="232"
            height="150"
          />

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
                  (喫茶・イートイン <br />〜16:30)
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
              width="123"
              height="150"
            />
          </div>
        </div>
      </section>
      <button class="c-top-btn" type="button">
        <span class="c-top-btn__icon">↑</span>
        <span class="c-top-btn__text">トップへ戻る</span>
      </button>
    </main>
<?php get_footer(); ?>
