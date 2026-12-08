<?php get_header(); ?>

<main class="main">
  <section class="error">
    <div class="error__inner">
        <h2 class="error__title">
          お探しのページは、 <br>見つかりませんでした。
        </h2>
        <p class="error__text">
          誰かが食べてしまったのかもしれません。<br>
          代わりに、<br>
          こちらのケーキはどうですか？
        </p>
          <img
            class="error__img"
            src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/errorCake.svg"
            alt=""
            width="600"
            height="600"
          />
                <a class="c-btn c-btn--center" href="<?php echo esc_url( home_url( '/foods/' ) ); ?>">もっとケーキを見る→</a>
        <?php get_template_part( 'template-parts/btn-back' ); ?>
    </div>
  </section>
</main>

<?php get_footer(); ?>
