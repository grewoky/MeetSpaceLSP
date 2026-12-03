//
import 'bootstrap/dist/js/bootstrap.bundle.min.js';

const authShell = document.querySelector('[data-auth-mode]');

if (authShell) {
    const panels = authShell.querySelectorAll('[data-auth-panel]');

    const setAuthMode = (mode, url, addHistoryEntry = true) => {
        authShell.dataset.authMode = mode;
        const activePanel = [...panels].find((panel) => panel.dataset.authPanel === mode);
        const previouslyFocusedPanel = [...panels].find((panel) => panel.contains(document.activeElement));

        activePanel.classList.add('is-active');
        activePanel.removeAttribute('inert');
        activePanel.setAttribute('aria-hidden', 'false');

        if (previouslyFocusedPanel && previouslyFocusedPanel !== activePanel) {
            document.activeElement.blur();
        }

        panels.forEach((panel) => {
            const isActive = panel.dataset.authPanel === mode;

            panel.classList.toggle('is-active', isActive);
            panel.setAttribute('aria-hidden', String(!isActive));
            panel.toggleAttribute('inert', !isActive);
        });

        document.title = `${mode === 'register' ? 'Daftar Akun' : 'Login'} - MeetSpace`;

        if (addHistoryEntry) {
            window.history.pushState({ authMode: mode }, '', url);
        }

        window.requestAnimationFrame(() => {
            activePanel.querySelector('h1')?.focus({ preventScroll: true });
        });
    };

    authShell.addEventListener('click', (event) => {
        const switchLink = event.target.closest('[data-auth-switch]');

        if (!switchLink) {
            return;
        }

        event.preventDefault();
        setAuthMode(switchLink.dataset.authSwitch, switchLink.href);
    });

    window.addEventListener('popstate', () => {
        const mode = window.location.pathname.replace(/\/+$/, '').endsWith('/register') ? 'register' : 'login';

        setAuthMode(mode, window.location.pathname, false);
    });
}

const publicNavbar = document.querySelector('[data-public-navbar]');

if (publicNavbar) {
    const navigationLinks = [...publicNavbar.querySelectorAll('[data-public-nav-link]')];
    const navigationSections = navigationLinks
        .map((link) => document.querySelector(link.getAttribute('href')))
        .filter(Boolean);
    const navbarCollapse = publicNavbar.querySelector('#msPublicNavbar');
    const navbarToggler = publicNavbar.querySelector('.navbar-toggler');

    const setActiveNavigationLink = (hash) => {
        navigationLinks.forEach((link) => {
            const isActive = link.getAttribute('href') === hash;

            link.classList.toggle('active', isActive);

            if (isActive) {
                link.setAttribute('aria-current', 'location');
            } else {
                link.removeAttribute('aria-current');
            }
        });
    };

    navigationLinks.forEach((link) => {
        link.addEventListener('click', (event) => {
            const sectionHash = link.getAttribute('href');

            setActiveNavigationLink(sectionHash);

            if (
                !navbarCollapse?.classList.contains('show')
                || !window.matchMedia('(max-width: 991.98px)').matches
            ) {
                return;
            }

            event.preventDefault();

            navbarCollapse.addEventListener('hidden.bs.collapse', () => {
                if (window.location.hash !== sectionHash) {
                    window.history.pushState(null, '', sectionHash);
                }

                document.querySelector(sectionHash)?.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start',
                });
            }, { once: true });

            navbarToggler?.click();
        });
    });

    if ('IntersectionObserver' in window) {
        const sectionObserver = new IntersectionObserver((entries) => {
            const visibleSection = entries
                .filter((entry) => entry.isIntersecting)
                .sort((first, second) => first.boundingClientRect.top - second.boundingClientRect.top)[0]
                ?.target;

            if (visibleSection?.id) {
                setActiveNavigationLink(`#${visibleSection.id}`);
            }
        }, {
            rootMargin: '-25% 0px -65% 0px',
        });

        navigationSections.forEach((section) => sectionObserver.observe(section));
    }
}