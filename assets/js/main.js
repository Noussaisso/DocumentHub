document.addEventListener('DOMContentLoaded', () => {

    const menuToggle =
        document.getElementById(
            'mobileMenuToggle'
        );

    const navMenu =
        document.getElementById(
            'navMenu'
        );


    if (menuToggle && navMenu) {

        menuToggle.addEventListener(
            'click',
            () => {

                navMenu.classList.toggle(
                    'open'
                );

            }
        );


        navMenu
            .querySelectorAll('a')
            .forEach(link => {

                link.addEventListener(
                    'click',
                    () => {

                        navMenu.classList.remove(
                            'open'
                        );

                    }
                );

            });

    }


    /*
     * Navbar shadow while scrolling
     */

    const header =
        document.querySelector(
            '.site-header'
        );


    if (header) {

        const updateHeader =
            () => {

                if (window.scrollY > 10) {

                    header.style.boxShadow =
                        '0 10px 30px rgba(15,23,42,.06)';

                } else {

                    header.style.boxShadow =
                        'none';

                }

            };


        window.addEventListener(
            'scroll',
            updateHeader,
            { passive: true }
        );

        updateHeader();

    }


    /*
     * Simple reveal animation
     */

    const revealElements =
        document.querySelectorAll(
            '.category-card, .template-card, .latest-card, .stat-card'
        );


    if ('IntersectionObserver' in window) {

        const observer =
            new IntersectionObserver(
                entries => {

                    entries.forEach(entry => {

                        if (
                            entry.isIntersecting
                        ) {

                            entry.target.classList.add(
                                'is-visible'
                            );

                            observer.unobserve(
                                entry.target
                            );

                        }

                    });

                },
                {
                    threshold: 0.08
                }
            );


        revealElements.forEach(
            element => {

                element.classList.add(
                    'reveal'
                );

                observer.observe(
                    element
                );

            }
        );

    }


    /*
     * Prevent double submission
     */

    document
        .querySelectorAll('form')
        .forEach(form => {

            form.addEventListener(
                'submit',
                () => {

                    const button =
                        form.querySelector(
                            'button[type="submit"]'
                        );

                    if (!button) {
                        return;
                    }

                    button.dataset.originalText =
                        button.innerHTML;

                    button.disabled = true;

                    button.innerHTML =
                        'Processing...';

                }
            );

        });

});
document.addEventListener('DOMContentLoaded', function () {

    const templateSearch =
        document.getElementById('templateSearch');

    const searchResults =
        document.getElementById('searchResults');

    if (!templateSearch || !searchResults) {
        return;
    }

    const cards =
        searchResults.querySelectorAll(
            '.search-template-card'
        );

    templateSearch.addEventListener('input', function () {

        const value =
            templateSearch.value
                .trim()
                .toLowerCase();

        cards.forEach(function (card) {

            const title =
                card.dataset.title || '';

            const description =
                card.dataset.description || '';

            const category =
                card.dataset.category || '';

            const matches =
                value === '' ||
                title.includes(value) ||
                description.includes(value) ||
                category.includes(value);

            card.style.display =
                matches ? '' : 'none';

        });

    });

});