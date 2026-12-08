    <footer class="footer">
      <div class="footer__inner">
        <div class="footer__menu">
          <div class="footer__left">
            <h2 class="footer__lead">
              いつものおやつに<br />お腹いっぱいのしあわせを。
            </h2>
            <div class="footer__logo">
              <a class="footer__logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>"
                ><img
                  class="footer__logo-img"
                  src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/logo_color.svg"
                  alt="grindelwald"
                  width="300"
                  height="78"
              /></a>
            </div>
            <div class="footer__contact">
              <h3 class="footer__contact-title">ご予約・お問い合わせ</h3>
              <a class="footer__contact-tel" href="tel:0574652413"
                >0574-65-2413</a
              >
              <p class="footer__contact-hours">
                営業時間 10:00〜18:00<br />定休日 火曜日（振替あり）
              </p>
            </div>
            <a
              class="footer__link"
              href="https://www.instagram.com/grindelwald2563?utm_source=ig_web_button_share_sheet&xtok=ZDNlZDc0MzIxNw=="
              target="_blank"
              ><img
                class="footer__link-img"
                src="<?php echo esc_url( get_template_directory_uri() ); ?>/image/Instagram_Glyph_Black.svg"
                alt="インスタグラム"
                target="_blank"
                width="150"
                height="150"
            /></a>
          </div>
          <ul class="footer-nav">
            <li class="footer-nav__item">
              <a class="footer-nav__link" href="<?php echo esc_url( home_url( '/' ) ); ?>">ホーム</a>
            </li>
            <li class="footer-nav__item">
              <a class="footer-nav__link" href="<?php echo esc_url( home_url( '/foods/' ) ); ?>">ケーキ・お菓子</a>
            </li>
            <li class="footer-nav__item">
              <a class="footer-nav__link" href="<?php echo esc_url( home_url( '/birthday/' ) ); ?>"
                >おたんじょうびケーキ</a
              >
            </li>
            <li class="footer-nav__item">
              <a class="footer-nav__link" href="<?php echo esc_url( home_url( '/access/' ) ); ?>">店舗案内</a>
            </li>
          </ul>
        </div>
        <p class="footer__copyright">
          <small>@2026grindelwald All Rights Reserved.</small>
        </p>
      </div>
    </footer>
    <?php wp_footer(); ?>
  </body>
</html>
