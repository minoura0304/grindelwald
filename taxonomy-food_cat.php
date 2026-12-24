<?php get_header(); ?>

<main class="main">
  <section class="food">
    <div class="food__inner">
      <h1 class="food__title"><?php single_term_title(); ?></h1>
      <p class="food__text">※表示価格は税込です。</p>

      <?php if ( have_posts() ) : ?>
        <div class="food__posts">
          <?php while ( have_posts() ) : the_post(); ?>
            <?php
              // 1. まずタクソノミー「food_price」から価格を取得
              $price_terms = get_the_terms( get_the_ID(), 'food_price' );
              $price       = ( ! empty( $price_terms ) && ! is_wp_error( $price_terms ) ) ? $price_terms[0]->name : '';

              // 2. もしタクソノミーが空なら、古いカスタムフィールド「_food_price」から取得
              if ( $price === '' ) {
                $price = get_post_meta( get_the_ID(), '_food_price', true );
              }
            ?>
            <a class="c-post" href="<?php the_permalink(); ?>">
              <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'medium_large', array( 'class' => 'c-post__img' ) ); ?>
              <?php else : ?>
                <img class="c-post__img" src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/logo_color.svg" alt="<?php the_title_attribute(); ?>" />
              <?php endif; ?>

              <h3 class="c-post__title"><?php the_title(); ?></h3>

              <?php if ( $price !== '' ) : ?>
                <p class="c-post__price"><?php echo esc_html( number_format( (int) $price ) ); ?>円</p>
              <?php endif; ?>
            </a>
          <?php endwhile; ?>
        </div>

        <?php
        global $wp_query;

        $total_pages = $wp_query->max_num_pages;
        $paged       = max( 1, get_query_var( 'paged' ) );

        $pagination_links = paginate_links( array(
          'total'     => $total_pages,
          'current'   => $paged,
          'mid_size'  => 1,
          'prev_text' => '前へ',
          'next_text' => '次へ',
          'type'      => 'array',
        ) );
        ?>
        <nav class="food__pagination" aria-label="ページネーション">
          <ol class="food__pagination-list">
            <?php if ( ! empty( $pagination_links ) ) : ?>
              <?php if ( $paged <= 1 ) : ?>
                <li class="food__pagination-item">
                  <span class="food__pagination-link food__pagination-link--prev" style="opacity: 0.4; pointer-events: none;" aria-disabled="true">前へ</span>
                </li>
              <?php endif; ?>

              <?php foreach ( $pagination_links as $link ) : ?>
                <li class="food__pagination-item">
                  <?php
                  if ( strpos( $link, 'prev' ) !== false ) {
                    echo str_replace( 'prev page-numbers', 'food__pagination-link food__pagination-link--prev', $link );
                  } elseif ( strpos( $link, 'next' ) !== false ) {
                    echo str_replace( 'next page-numbers', 'food__pagination-link food__pagination-link--next', $link );
                  } elseif ( strpos( $link, 'current' ) !== false ) {
                    echo str_replace( 'page-numbers current', 'food__pagination-current', $link );
                  } else {
                    echo str_replace( 'page-numbers', 'food__pagination-link', $link );
                  }
                  ?>
                </li>
              <?php endforeach; ?>

              <?php if ( $paged >= $total_pages ) : ?>
                <li class="food__pagination-item">
                  <span class="food__pagination-link food__pagination-link--next" style="opacity: 0.4; pointer-events: none;" aria-disabled="true">次へ</span>
                </li>
              <?php endif; ?>
            <?php else : ?>
              <li class="food__pagination-item">
                <span class="food__pagination-link food__pagination-link--prev" style="opacity: 0.4; pointer-events: none;" aria-disabled="true">前へ</span>
              </li>
              <li class="food__pagination-item">
                <span class="food__pagination-current" aria-current="page">1</span>
              </li>
              <li class="food__pagination-item">
                <span class="food__pagination-link food__pagination-link--next" style="opacity: 0.4; pointer-events: none;" aria-disabled="true">次へ</span>
              </li>
            <?php endif; ?>
          </ol>
        </nav>

      <?php else : ?>
        <p style="text-align: center; margin-top: 40px;">現在、このカテゴリーの商品は登録されていません。</p>
      <?php endif; ?>
<div class="food__btn-group">
  <a class="c-btn c-btn--center" href="<?php echo esc_url( home_url( '/foods/' ) ); ?>">
    ← ケーキ・お菓子一覧へ
  </a>
</div>

    </div>
  </section>
</main>

<?php get_footer(); ?>
