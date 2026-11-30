document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const mobileToggle = document.getElementById('sidebar-toggle');
    const desktopToggle = document.getElementById('desktop-sidebar-toggle');
    const STORAGE_KEY = 'antam.admin.sidebarMinimized';

    // 1. Mobile Offcanvas Sidebar + Backdrop Overlay
    let overlay = document.querySelector('.sidebar-overlay');
    if (!overlay && sidebar) {
        overlay = document.createElement('div');
        overlay.className = 'sidebar-overlay';
        overlay.setAttribute('aria-hidden', 'true');
        document.body.appendChild(overlay);
    }

    const setMobileSidebar = (open) => {
        if (!sidebar || !overlay) return;
        sidebar.classList.toggle('show', open);
        overlay.classList.toggle('show', open);
        if (mobileToggle) {
            mobileToggle.setAttribute('aria-expanded', String(open));
        }
        document.body.classList.toggle('adm-nav-open', open);
    };

    if (mobileToggle && sidebar) {
        mobileToggle.addEventListener('click', (event) => {
            event.stopPropagation();
            setMobileSidebar(!sidebar.classList.contains('show'));
        });

        overlay.addEventListener('click', () => setMobileSidebar(false));

        sidebar.addEventListener('click', (event) => {
            if (window.innerWidth <= 1200 && event.target.closest('a.sidebar-menu-link')) {
                setMobileSidebar(false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && sidebar.classList.contains('show')) {
                setMobileSidebar(false);
                mobileToggle.focus();
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 1200 && sidebar.classList.contains('show')) {
                setMobileSidebar(false);
            }
        });
    }

    // 2. Desktop Sidebar Minimize (persisted in localStorage)
    const syncDesktopIcon = (minimized) => {
        if (!desktopToggle) return;
        const icon = desktopToggle.querySelector('i');
        if (icon) {
            icon.className = minimized ? 'bi bi-chevron-bar-right' : 'bi bi-chevron-bar-left';
        }
        desktopToggle.setAttribute('aria-pressed', String(minimized));
    };

    if (desktopToggle) {
        try {
            if (localStorage.getItem(STORAGE_KEY) === '1') {
                document.body.classList.add('sidebar-minimized');
                syncDesktopIcon(true);
            }
        } catch {
            // Ignore storage errors
        }

        desktopToggle.addEventListener('click', () => {
            const minimized = document.body.classList.toggle('sidebar-minimized');
            syncDesktopIcon(minimized);
            try {
                localStorage.setItem(STORAGE_KEY, minimized ? '1' : '0');
            } catch {
                // Ignore storage errors
            }
            window.setTimeout(() => {
                window.dispatchEvent(new Event('resize'));
            }, 300);
        });
    }

    // 3. Flash Alert Close & Auto-dismiss (~5s)
    document.querySelectorAll('.alert-custom').forEach((alertEl) => {
        const closeBtn = alertEl.querySelector('.alert-custom-close');
        const dismiss = () => {
            alertEl.classList.add('adm-alert-leaving');
            window.setTimeout(() => alertEl.remove(), 220);
        };

        if (closeBtn) {
            closeBtn.addEventListener('click', dismiss);
        }

        if (alertEl.hasAttribute('data-auto-dismiss')) {
            window.setTimeout(dismiss, 5000);
        }
    });

    // 4. Double-submit guard for non-AJAX forms
    document.addEventListener('submit', (event) => {
        if (event.defaultPrevented) return;
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.matches('[data-admin-submit-guard]')) return;

        const submitBtn = form.querySelector('button[type="submit"]:not([disabled])');
        if (!submitBtn) return;

        submitBtn.disabled = true;
        if (!submitBtn.querySelector('.spinner-border')) {
            const spinner = document.createElement('span');
            spinner.className = 'spinner-border spinner-border-sm me-1';
            spinner.setAttribute('role', 'status');
            spinner.setAttribute('aria-hidden', 'true');
            submitBtn.prepend(spinner);
        }
    });
});
