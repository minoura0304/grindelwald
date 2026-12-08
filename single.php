<?php get_header(); ?>

<main>
  <section class="info-single">
    <div class="info-single__inner">
      <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        <?php
          $text = get_post_meta( get_the_ID(), '_info_text', true );
          $imgs = get_post_meta( get_the_ID(), '_info_imgs', true );
          $imgs = is_array( $imgs ) ? array_filter( $imgs ) : array();
          $img_count = count( $imgs );
        ?>
        <article class="info-single__article">
          <time class="info-single__date" datetime="<?php echo get_the_date( 'Y-m-d' ); ?>">
            <?php echo get_the_date( 'Y/m/d' ); ?>
          </time>
          <h1 class="info-single__title"><?php the_title(); ?></h1>

          <?php if ( $img_count > 0 ) : ?>
            <div class="info-single__gallery <?php echo $img_count === 1 ? 'is-single' : 'is-multi'; ?>">
              <?php foreach ( $imgs as $img_id ) : ?>
                <figure class="info-single__img">
                  <?php echo wp_get_attachment_image( $img_id, 'large' ); ?>
                </figure>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <?php if ( $text ) : ?>
            <div class="info-single__content">
              <?php echo nl2br( esc_html( $text ) ); ?>
            </div>
          <?php endif; ?>
        </article>
      <?php endwhile; endif; ?>

<?php get_template_part( 'template-parts/btn-back' ); ?>
    </div>
  </section>
</main>

<?php get_footer(); ?>
