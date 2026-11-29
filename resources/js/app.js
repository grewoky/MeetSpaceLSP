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