import.meta.glob([
    '../images/**',
    '../fonts/**',
]);

window.addEventListener('scroll', () => {
    const header = document.getElementById('mainHeader');

    if (window.scrollY > 50) {
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
    }
});

const btnLike = document.getElementById("btn-like");
const btnRedaction = document.getElementById("btn-redaction");

const sectionLike = document.getElementById("section-like");
const sectionRedaction = document.getElementById("section-redaction");

const titleLike = document.getElementById("title-like");
const titleRedaction = document.getElementById("title-redaction");

if (
    btnLike &&
    btnRedaction &&
    sectionLike &&
    sectionRedaction &&
    titleLike &&
    titleRedaction
) {

    // état initial
    sectionLike.style.display = "none";
    titleLike.style.display = "none";

    btnLike.addEventListener("click", () => {
        sectionLike.style.display = "grid";
        titleLike.style.display = "block";

        sectionRedaction.style.display = "none";
        titleRedaction.style.display = "none";

        btnLike.classList.add("active");
        btnRedaction.classList.remove("active");
    });

    btnRedaction.addEventListener("click", () => {
        sectionRedaction.style.display = "grid";
        titleRedaction.style.display = "block";

        sectionLike.style.display = "none";
        titleLike.style.display = "none";

        btnRedaction.classList.add("active");
        btnLike.classList.remove("active");
    });
}

const arrow = document.querySelector("svg");
const articleSection = document.getElementById('article-section');

arrow.addEventListener("click", () => {
    articleSection.scrollIntoView({
        behavior: 'smooth',
        block: 'center'
    });
})
