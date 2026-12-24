<?php get_header(); ?>

<main class="main">
  <section class="food-single">
    <div class="food-single__inner">
      <?php while ( have_posts() ) : the_post(); ?>
        <?php
          // 1. まずタクソノミー「food_price」から価格を取得
          $price_terms = get_the_terms( get_the_ID(), 'food_price' );
          $price       = ( ! empty( $price_terms ) && ! is_wp_error( $price_terms ) ) ? $price_terms[0]->name : '';

          // 2. もしタクソノミーが空なら、古いカスタムフィールド「_food_price」から取得
          if ( $price === '' ) {
            $price = get_post_meta( get_the_ID(), '_food_price', true );
          }

          $desc  = get_post_meta( get_the_ID(), '_food_desc', true );
          $terms = get_the_terms( get_the_ID(), 'food_cat' );
        ?>

        <article class="food-single__card">
          <?php if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>
            <p class="food-single__category">
              <?php echo esc_html( $terms[0]->name ); ?>
            </p>
          <?php endif; ?>

          <h1 class="food-single__title"><?php the_title(); ?></h1>

          <?php if ( has_post_thumbnail() ) : ?>
            <div class="food-single__img-wrap">
              <?php the_post_thumbnail( 'large', array( 'class' => 'food-single__img' ) ); ?>
            </div>
          <?php endif; ?>

          <?php if ( $price !== '' ) : ?>
            <p class="food-single__price">
              <?php echo esc_html( number_format( (int) $price ) ); ?>円<span class="food-single__tax">（税込）</span>
            </p>
          <?php endif; ?>

          <?php if ( $desc !== '' ) : ?>
            <div class="food-single__desc">
              <?php echo nl2br( esc_html( $desc ) ); ?>
            </div>
          <?php endif; ?>

          <div class="food-single__btn">
            <?php if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>
              <a class="c-btn c-btn--center" href="<?php echo esc_url( get_term_link( $terms[0] ) ); ?>">
                ← <?php echo esc_html( $terms[0]->name ); ?>一覧へ戻る
              </a>
            <?php else : ?>
              <a class="c-btn c-btn--center" href="<?php echo esc_url( home_url( '/foods/' ) ); ?>">
                ← ケーキ・お菓子一覧へ戻る
              </a>
            <?php endif; ?>
          </div>
        </article>

      <?php endwhile; ?>

    </div>
  </section>
</main>

<?php get_footer(); ?>
