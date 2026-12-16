document.querySelector("#lang_en a").addEventListener('click', () => {
    switchToLang('en');
});
document.querySelector("#lang_fr a").addEventListener('click', () => {
    switchToLang('fr');
});

if (navigator.language.startsWith("fr")) {
    const langFr = document.querySelector("#lang_fr");
    langFr.querySelector("a").click();
}

function switchToLang(lang) {
    const langFr = document.querySelector("#lang_fr");
    const langEn = document.querySelector("#lang_en");

    if (lang === "fr") {
        langFr.classList.add("is-active");
        langEn.classList.remove("is-active");
    } else {
        langFr.classList.remove("is-active");
        langEn.classList.add("is-active");
    }

    const langEnBox = document.querySelector("#lang_en_box");
    const langFrBox = document.querySelector("#lang_fr_box");
    if (lang === "fr") {
        langFrBox.classList.remove("is-hidden");
        langEnBox.classList.add("is-hidden");
    } else {
        langFrBox.classList.add("is-hidden");
        langEnBox.classList.remove("is-hidden");
    }
}
