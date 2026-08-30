/* =============================================================
   PERSONAL PORTFOLIO - JAVASCRIPT
============================================================= */

/* -------------------------------------------------------------
   1. SCROLL REVEAL ANIMATION
   Elements with the "reveal" class fade in when they enter the screen.
------------------------------------------------------------- */
const revealElements = document.querySelectorAll('.reveal');

if ('IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.15
    });

    revealElements.forEach((element) => revealObserver.observe(element));
} else {
    // Old browsers: just show everything
    revealElements.forEach((element) => element.classList.add('visible'));
}

/* -------------------------------------------------------------
   2. ACTIVE NAV LINK (scroll spy)
   Highlights the menu item for the section currently on screen.
------------------------------------------------------------- */
const navLinks = document.querySelectorAll('#navbarNav .nav-link');

if ('IntersectionObserver' in window) {
    // Map every section id to its matching nav link
    const navLinkMap = {};
    navLinks.forEach((link) => {
        const id = link.getAttribute('href').split('#')[1];
        if (id) navLinkMap[id] = link;
    });

    const spyObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                // Clear the active state from every link
                navLinks.forEach((link) => {
                    link.classList.remove('active');
                    link.removeAttribute('aria-current');
                });
                // Activate the link for the section now on screen
                const link = navLinkMap[entry.target.id];
                if (link) {
                    link.classList.add('active');
                    link.setAttribute('aria-current', 'page');
                }
            }
        });
    }, {
        // Section is "active" when it crosses the middle of the screen
        rootMargin: '-40% 0px -55% 0px'
    });

    document.querySelectorAll('section[id]').forEach((section) => spyObserver.observe(section));
}

/* -------------------------------------------------------------
   3. CLOSE THE MOBILE MENU AFTER CLICKING A LINK
   Bootstrap keeps the menu open on small screens; this closes it.
------------------------------------------------------------- */

navLinks.forEach((link) => {
    link.addEventListener('click', () => {
        const navCollapse = document.querySelector('#navbarNav');
        if (navCollapse.classList.contains('show')) {
            bootstrap.Collapse.getOrCreateInstance(navCollapse).hide();
        }
    });
});