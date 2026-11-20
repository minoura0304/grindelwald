// ナビ表示
const hamburger = document.querySelector('.nav-hamburger');
const mobileNav = document.querySelector('.nav-mobile');

if (hamburger && mobileNav) {
    hamburger.addEventListener('click', () => {
        hamburger.classList.toggle('active');
        mobileNav.classList.toggle('open');
    });

    document.body.addEventListener('click', (e) => {
        if (e.target.tagName === 'BODY' && mobileNav.classList.contains('open')) {
            hamburger.classList.remove('active');
            mobileNav.classList.remove('open');
        }
    });
}

// スクロールに合わせてヘッダーとトップへ戻るボタンを更新
const header = document.querySelector('.header');
const footer = document.querySelector('.footer');
const button = document.querySelector('.top');
let scrollUpdateQueued = false;

function updateScrollUI() {
    if (scrollUpdateQueued) return;

    scrollUpdateQueued = true;
    requestAnimationFrame(() => {
        scrollUpdateQueued = false;

        const footerTop = footer?.getBoundingClientRect().top ?? Infinity;
        const viewportHeight = window.innerHeight;

        if (header && footer) {
            header.classList.toggle('hide', footerTop < viewportHeight);
        }

        if (button) {
            const shouldShow = window.scrollY > 100 && footerTop > viewportHeight;
            button.classList.toggle('is-active', shouldShow);
        }
    });
}

window.addEventListener('scroll', updateScrollUI, { passive: true });
window.addEventListener('resize', updateScrollUI);
updateScrollUI();

if (button) {
    button.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

// 画面外にある装飾・スライドのアニメーションは一時停止
const animatedElements = document.querySelectorAll(
    '.mainvisual__slider-item, .birthday__deco, .c-card__slide, .instagram__gallery-slide'
);

if ('IntersectionObserver' in window) {
    const animationObserver = new IntersectionObserver((entries) => {
        entries.forEach(({ target, isIntersecting }) => {
            target.classList.toggle('is-animation-paused', !isIntersecting);
        });
    }, { rootMargin: '100px 0px' });

    animatedElements.forEach((element) => animationObserver.observe(element));
}

// document.addEventListener("DOMContentLoaded", function () {
//     const targets = document.querySelectorAll('h1, h2, h3, h4, p, li, a, span, button');
//     const narrowBoth = /([ゃゅょぁぃぅぇぉっャュョァィゥェォッ])/g;
//     const narrowLeft = /([じし、。])/g;

//     targets.forEach(el => {
//         Array.from(el.childNodes).forEach(node => {
//             if (node.nodeType === 3 && node.nodeValue.trim() !== '') {
//                 let text = node.nodeValue;
//                 text = text.replace(narrowBoth, '<span style="margin-left:-0.1em;margin-right:-0.08em;">$1</span>');
//                 text = text.replace(narrowLeft, '<span style="margin-left:-0.08em;">$1</span>');

//                 const wrapper = document.createElement('span');
//                 wrapper.innerHTML = text;
//                 node.replaceWith(...wrapper.childNodes);
//             }
//         });
//     });
// });
