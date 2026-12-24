<?php get_header(); ?>

<main class="main">
  <section class="menu menu--foods">
    <div class="menu__inner">
      <h1 class="menu__title">ケーキ・お菓子</h1>
      <div class="menu__cards">

        <?php
        $food_sections = array(
          array(
            'title'    => '期間限定の味',
            'slug'     => 'limited',
            'btn'      => '期間限定商品を見る→',
            'order'    => 'DESC',
            'anim_key' => 'Lim',
            'empty'    => '現在、期間限定商品は準備中です。',
          ),
          array(
            'title'    => '定番の味',
            'slug'     => 'regular',
            'btn'      => '定番商品を見る→',
            'order'    => 'ASC',
            'anim_key' => 'Reg',
            'empty'    => '現在、定番商品は準備中です。',
          ),
        );

        foreach ( $food_sections as $section ) :
          $food_query = new WP_Query( array(
            'post_type'      => 'food',
            'posts_per_page' => 6,
            'no_found_rows'  => true,
            'orderby'        => 'date',
            'order'          => $section['order'],
            'tax_query'      => array(
              array(
                'taxonomy' => 'food_cat',
                'field'    => 'slug',
                'terms'    => $section['slug'],
              ),
            ),
            // 売り切れ（_food_sold_out = 1）を除外
            'meta_query'     => array(
              'relation' => 'OR',
              array(
                'key'     => '_food_sold_out',
                'value'   => '1',
                'compare' => '!=',
              ),
              array(
                'key'     => '_food_sold_out',
                'compare' => 'NOT EXISTS',
              ),
            ),
          ) );
        ?>
          <article class="c-card">
            <h3 class="c-card__title"><?php echo esc_html( $section['title'] ); ?></h3>

            <?php if ( $food_query->have_posts() ) : ?>
              <?php
                $count    = $food_query->post_count;
                $total    = ( $count >= 2 ) ? ( $count + 1 ) : 1;
                $duration = $count * 5.0;
                $anim_name = 'cardSlide' . $section['anim_key'] . '_' . $count;
              ?>
              <div class="c-card__slider">
                <ul class="c-card__slide"
                    style="--total: <?php echo esc_attr( $total ); ?>; <?php echo ( $count >= 2 ) ? 'animation: ' . esc_attr( $anim_name ) . ' ' . esc_attr( $duration ) . 's infinite ease-in-out;' : 'animation: none;'; ?>">
                  <?php while ( $food_query->have_posts() ) : $food_query->the_post(); ?>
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

                  <?php if ( $count >= 2 ) : $food_query->rewind_posts(); $food_query->the_post(); ?>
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
                  @keyframes <?php echo esc_html( $anim_name ); ?> {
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
                <p class="c-card__name"><?php echo esc_html( $section['empty'] ); ?></p>
              </div>
            <?php endif; wp_reset_postdata(); ?>

            <?php
            $term_link = get_term_link( $section['slug'], 'food_cat' );
            if ( ! is_wp_error( $term_link ) ) :
            ?>
              <a class="c-btn c-btn--center" href="<?php echo esc_url( $term_link ); ?>">
                <?php echo esc_html( $section['btn'] ); ?>
              </a>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>

      </div>
      <?php get_template_part( 'template-parts/btn-back' ); ?>
    </div>
  </section>
  <?php get_template_part( 'template-parts/btn-top' ); ?>
</main>

<?php get_footer(); ?>
