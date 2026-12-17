<section class="information">
  <div class="information__inner">
    <h2 class="information__title">新着情報</h2>
    <?php
    $info_query = new WP_Query( array(
      'post_type'      => 'post',
      'posts_per_page' => 3,
      'no_found_rows'  => true,
      'orderby'        => 'date',
      'order'          => 'DESC',
    ) );
    ?>
    <?php if ( $info_query->have_posts() ) : ?>
      <dl class="information__list">
        <?php while ( $info_query->have_posts() ) : $info_query->the_post(); ?>
          <div class="information__row">
            <dt class="information__date"><?php echo get_the_date( 'Y/m/d' ); ?></dt>
            <dd class="information__text">
              <a class="information__link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </dd>
          </div>
        <?php endwhile; wp_reset_postdata(); ?>
      </dl>
    <?php else : ?>
      <p class="information__text">現在お知らせはありません。</p>
    <?php endif; ?>
  </div>
</section>
