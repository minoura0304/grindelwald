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

// ナビ非表示
const header = document.querySelector(".header");
const footer = document.querySelector(".footer");

function updateHeader() {
    if (!header || !footer) return;

    const footerPosition = footer.getBoundingClientRect().top;
    header.classList.toggle("hide", footerPosition < window.innerHeight);
}

window.addEventListener("scroll", updateHeader);
window.addEventListener("resize", updateHeader);
updateHeader();

// トップへ戻るボタン
const button = document.querySelector('.top');

if (button) {
    button.addEventListener('click', () => {
        window.scroll({
            top: 0,
            behavior: "smooth"
        });
    });

    window.addEventListener('scroll', () => {
        const footerPosition = footer?.getBoundingClientRect().top ?? Infinity;
        const windowHeight = window.innerHeight;
        const showButton = window.scrollY > 100 && footerPosition > windowHeight;

        button.classList.toggle('is-active', showButton);
    });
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
