<?php get_header(); ?>

<main class="main">
  <section class="food">
    <div class="food__inner">
      <h1 class="food__title"><?php single_term_title(); ?></h1>
      <p class="c-note">※表示価格は税込です。</p>

      <?php if ( have_posts() ) : ?>
        <div class="food__posts">
          <?php while ( have_posts() ) : the_post(); ?>
            <?php
              // 管理画面で入力した値段（数字）を取得
              $price = get_post_meta( get_the_ID(), '_food_price', true );
            ?>
            <a class="c-post" href="<?php the_permalink(); ?>">
              <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'medium_large', array( 'class' => 'c-post__img' ) ); ?>
              <?php else : ?>
                <img class="c-post__img" src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/logo_color.svg" alt="<?php the_title_attribute(); ?>" />
              <?php endif; ?>

              <h3 class="c-post__title"><?php the_title(); ?></h3>

              <?php if ( $price !== '' ) : ?>
                <p class="c-post__price"><?php echo esc_html( number_format( (int)$price ) ); ?>円</p>
              <?php endif; ?>
            </a>
          <?php endwhile; ?>
        </div>

        <?php
          // 商品が増えて2ページ目以降ができた時に、既存デザインのままページネーションを自動出力
          $pagination_links = paginate_links( array(
            'prev_text' => '前へ',
            'next_text' => '次へ',
            'type'      => 'array',
          ) );
          if ( ! empty( $pagination_links ) ) :
        ?>
          <nav class="food__pagination" aria-label="ページネーション">
            <ol class="food__pagination-list">
              <?php foreach ( $pagination_links as $link ) : ?>
                <li class="food__pagination-item">
                  <?php
                    // WordPress標準のクラス名を既存CSSのクラス名に自動変換
                    $link = str_replace( 'page-numbers current', 'food__pagination-current', $link );
                    $link = str_replace( 'prev page-numbers', 'food__pagination-link food__pagination-link--prev', $link );
                    $link = str_replace( 'next page-numbers', 'food__pagination-link food__pagination-link--next', $link );
                    $link = str_replace( 'page-numbers', 'food__pagination-link', $link );
                    echo $link;
                  ?>
                </li>
              <?php endforeach; ?>
            </ol>
          </nav>
        <?php endif; ?>

      <?php else : ?>
        <p style="text-align: center; margin-top: 40px;">現在、このカテゴリーの商品は登録されていません。</p>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php get_footer(); ?>
