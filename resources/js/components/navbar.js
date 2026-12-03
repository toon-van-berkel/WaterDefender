/**
 * Make the homepage navbar transparent at the top
 * and solid when the user scrolls down.
 */
function updateNavbar() {
    document.documentElement.classList.toggle('nav-at-top', window.scrollY <= 24);
}

window.addEventListener('scroll', updateNavbar, {
    passive: true,
});

window.addEventListener('pageshow', updateNavbar);

updateNavbar();
