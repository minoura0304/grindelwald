// モバイルナビゲーション
const hamburger = document.querySelector('.nav-hamburger');
const mobileNav = document.querySelector('.nav-mobile');

function setMobileMenuOpen(isOpen) {
  if (!hamburger || !mobileNav) return;

  hamburger.classList.toggle('is-active', isOpen);
  hamburger.setAttribute('aria-expanded', String(isOpen));
  hamburger.setAttribute(
    'aria-label',
    isOpen ? 'メニューを閉じる' : 'メニューを開く',
  );
  mobileNav.classList.toggle('is-open', isOpen);
  mobileNav.setAttribute('aria-hidden', String(!isOpen));
}

if (hamburger && mobileNav) {
  hamburger.addEventListener('click', () => {
    setMobileMenuOpen(!mobileNav.classList.contains('is-open'));
  });

  document.addEventListener('click', (event) => {
    if (
      mobileNav.classList.contains('is-open') &&
      !mobileNav.contains(event.target) &&
      !hamburger.contains(event.target)
    ) {
      setMobileMenuOpen(false);
    }
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && mobileNav.classList.contains('is-open')) {
      setMobileMenuOpen(false);
      hamburger.focus();
    }
  });

  mobileNav.querySelectorAll('.nav-mobile__link').forEach((link) => {
    link.addEventListener('click', () => setMobileMenuOpen(false));
  });
}

// スクロールに合わせてヘッダーとトップへ戻るボタンを更新
const header = document.querySelector('.header');
const footer = document.querySelector('.footer');
const topButton = document.querySelector('.c-top-btn');
let scrollUpdateQueued = false;

function updateScrollUI() {
  if (scrollUpdateQueued) return;

  scrollUpdateQueued = true;
  requestAnimationFrame(() => {
    scrollUpdateQueued = false;

    const footerTop = footer?.getBoundingClientRect().top ?? Infinity;
    const viewportHeight = window.innerHeight;
    const isSinglePost = document.body.classList.contains('single-post');

    if (header && footer) {
      const shouldHideHeader = !isSinglePost && footerTop < viewportHeight;
      header.classList.toggle('is-hidden', shouldHideHeader);

      if (shouldHideHeader && mobileNav?.classList.contains('is-open')) {
        setMobileMenuOpen(false);
      }
    }

    if (topButton) {
      const shouldShow = window.scrollY > 100 && footerTop > viewportHeight;
      topButton.classList.toggle('is-active', shouldShow);
    }
  });
}

window.addEventListener('scroll', updateScrollUI, { passive: true });
window.addEventListener('resize', updateScrollUI);
updateScrollUI();

if (topButton) {
  topButton.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
}

// 画面外にある装飾・スライドのアニメーションは一時停止
const animatedElements = document.querySelectorAll(
  '.mainvisual__slider-item, .birthday__deco, .c-card__slide, .instagram__gallery-slide',
);

if ('IntersectionObserver' in window) {
  const animationObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach(({ target, isIntersecting }) => {
        target.classList.toggle('is-paused', !isIntersecting);
      });
    },
    { rootMargin: '100px 0px' },
  );

  animatedElements.forEach((element) => animationObserver.observe(element));
}
