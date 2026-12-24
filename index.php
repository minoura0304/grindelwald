<?php get_header(); ?>
    <main class="main">
      <section class="mainvisual">
        <div class="mainvisual__inner">
          <h1 class="mainvisual__lead">
            <img
              class="mainvisual__lead-img"
              src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/copy.svg"
              alt="いつものおやつに、お腹いっぱいのしあわせを"
              width="212"
              height="150"
            />
          </h1>
                  </div>
          <div class="mainvisual__slider">
            <ul class="mainvisual__slider-list">
              <li class="mainvisual__slider-item">
                <img
                  class="mainvisual__slider-img"
                  src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/outside_store.webp"
                  alt="赤いテント屋根と木製看板が目印の洋菓子店グリンデルワルトの外観"
                  width="919"
                  height="614"
                  fetchpriority="high"
                  decoding="async"
                />
              </li>
              <li class="mainvisual__slider-item">
                <img
                  class="mainvisual__slider-img"
                  src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/cakes.webp"
                  alt="ショートケーキやモンブラン、ロールケーキなどが並ぶ店内のショーケース"
                  width="919"
                  height="614"
                  fetchpriority="low"
                  decoding="async"
                />
              </li>
              <li class="mainvisual__slider-item">
                <img
                  class="mainvisual__slider-img"
                  src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/inside_store.webp"
                  alt="木の温もりを感じる落ち着いた雰囲気の喫茶・イートインスペース"
                  width="919"
                  height="614"
                  fetchpriority="low"
                  decoding="async"
                />
              </li>
            </ul>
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
            loading="lazy"
            decoding="async"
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
            'no_found_rows'  => true,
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
                      <?php the_post_thumbnail( 'food-card', array( 'class' => 'c-card__img', 'sizes' => '(max-width: 767px) 100vw, (max-width: 1199px) 50vw, 593px' ) ); ?>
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
                      <?php the_post_thumbnail( 'food-card', array( 'class' => 'c-card__img', 'sizes' => '(max-width: 767px) 100vw, (max-width: 1199px) 50vw, 593px' ) ); ?>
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

        <?php
        $limited_link = get_term_link( 'limited', 'food_cat' );
        if ( ! is_wp_error( $limited_link ) ) :
        ?>
          <a class="c-btn c-btn--center" href="<?php echo esc_url( $limited_link ); ?>">期間限定商品を見る→</a>
        <?php endif; ?>
      </article>
      <article class="c-card">
        <h3 class="c-card__title">定番の味</h3>
        <?php
          $regular_query = new WP_Query( array(
            'post_type'      => 'food',
            'posts_per_page' => 6,
            'no_found_rows'  => true,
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
                      <?php the_post_thumbnail( 'food-card', array( 'class' => 'c-card__img', 'sizes' => '(max-width: 767px) 100vw, (max-width: 1199px) 50vw, 593px' ) ); ?>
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
                      <?php the_post_thumbnail( 'food-card', array( 'class' => 'c-card__img', 'sizes' => '(max-width: 767px) 100vw, (max-width: 1199px) 50vw, 593px' ) ); ?>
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

        <?php
        $regular_link = get_term_link( 'regular', 'food_cat' );
        if ( ! is_wp_error( $regular_link ) ) :
        ?>
          <a class="c-btn c-btn--center" href="<?php echo esc_url( $regular_link ); ?>">定番商品を見る→</a>
        <?php endif; ?>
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
        loading="lazy"
        decoding="async"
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
                >にお願い<br class="u-pc-only"/>いたします。
              </p>
            </div>
            <a class="c-btn c-btn--birthday" href="<?php echo esc_url( home_url( '/birthday/' ) ); ?>">ご予約について→</a>
          </div>
          <img
            class="c-human-img birthday__human-img"
            src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/boy.webp"
            alt=""
            width="800"
            height="600"
            loading="lazy"
            decoding="async"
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
              src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram_Glyph_Gradient_480.svg"
              alt=""
              width="150"
              height="150"
              loading="lazy"
              decoding="async"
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
                loading="lazy"
                decoding="async"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram02.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
                loading="lazy"
                decoding="async"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram03.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
                loading="lazy"
                decoding="async"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram04.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
                loading="lazy"
                decoding="async"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram05.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
                loading="lazy"
                decoding="async"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram06.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
                loading="lazy"
                decoding="async"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram07.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
                loading="lazy"
                decoding="async"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram08.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
                loading="lazy"
                decoding="async"
              />
            </div>

            <div class="instagram__gallery-set">
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram01.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
                loading="lazy"
                decoding="async"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram02.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
                loading="lazy"
                decoding="async"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram03.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
                loading="lazy"
                decoding="async"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram04.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
                loading="lazy"
                decoding="async"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram05.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
                loading="lazy"
                decoding="async"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram06.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
                loading="lazy"
                decoding="async"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram07.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
                loading="lazy"
                decoding="async"
              />
              <img
                class="instagram__gallery-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram/instagram08.webp"
                alt="インスタグラム画像"
                width="200"
                height="200"
                loading="lazy"
                decoding="async"
              />
            </div>
          </div>
        </div>
      </section>
<?php get_template_part( 'template-parts/section-information' ); ?>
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
<?php get_template_part('template-parts/btn-top'); ?>    </main>

<?php get_footer(); ?>
