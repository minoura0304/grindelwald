// ナビ表示
const hamburger = document.querySelector('.nav-hamburger');
const mobileNav = document.querySelector('.nav-mobile');

hamburger.addEventListener('click', () => {
    hamburger.classList.toggle('active');
    mobileNav.classList.toggle('open');
});
document.body.addEventListener('click', (e) => {
    if (e.target.tagName === 'BODY') {

        if (mobileNav.classList.contains('open')) {
            hamburger.classList.remove('active');
            mobileNav.classList.remove('open');
        }

    }
});

// ヘッダー非表示
const header = document.querySelector('.header');
const footer = document.querySelector('.footer');

window.addEventListener('scroll', () => {
    const footerPosition = footer.getBoundingClientRect().top;
    const windowHeight = window.innerHeight / 2;

    if (footerPosition < windowHeight) {
        header.classList.add('hide');
    } else {
        header.classList.remove('hide');
    }
});

// トップへ戻るボタン
const button = document.querySelector('.top');

button.addEventListener('click', () => {
    window.scroll({
        top: 0,
        behavior: "smooth"
    });
});

window.addEventListener('scroll', () => {
    const scrollY = window.scrollY;
    const footerPosition = footer.getBoundingClientRect().top;
    const windowHeight = window.innerHeight;

    if (window.scrollY > 100 && footerPosition > windowHeight) {
        button.classList.add('is-active');
    } else {
        button.classList.remove('is-active');
    }
});
