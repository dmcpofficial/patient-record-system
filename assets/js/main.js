(() => {
    'use strict';

    // Mobile navigation drawer toggle
    const menuToggle = document.getElementById('menu-toggle');
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');

    if (menuToggle && sidebar && backdrop) {
        const setSidebarOpen = (open) => {
            sidebar.classList.toggle('open', open);
            backdrop.classList.toggle('open', open);
            menuToggle.setAttribute('aria-expanded', String(open));
        };

        menuToggle.addEventListener('click', () => {
            setSidebarOpen(!sidebar.classList.contains('open'));
        });

        backdrop.addEventListener('click', () => setSidebarOpen(false));

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && sidebar.classList.contains('open')) {
                setSidebarOpen(false);
            }
        });
    }

    // Dismissible flash alerts
    document.querySelectorAll('.alert-close').forEach((button) => {
        button.addEventListener('click', () => {
            const alertEl = button.closest('.alert');
            if (alertEl) {
                alertEl.remove();
            }
        });
    });

    // Confirmation guard for destructive POST forms
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.getAttribute('data-confirm');
            if (message && !window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    // Live dashboard statistics polling
    const countPatients = document.getElementById('count-patients');
    if (countPatients) {
        const countAdmitted = document.getElementById('count-admitted');
        const countDischarged = document.getElementById('count-discharged');
        const countDoctors = document.getElementById('count-doctors');
        const countActive = document.getElementById('count-active');
        const syncBadge = document.getElementById('stats-sync-status');

        const refreshStats = async () => {
            try {
                const response = await fetch('../actions/get_stats.php', {
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json' },
                });

                if (response.status === 401) {
                    window.location.href = '../index.php';
                    return;
                }

                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }

                const data = await response.json();
                countPatients.textContent = String(data.patients ?? 0);
                if (countAdmitted) countAdmitted.textContent = String(data.admitted ?? 0);
                if (countDischarged) countDischarged.textContent = String(data.discharged ?? 0);
                if (countDoctors) countDoctors.textContent = String(data.doctors ?? 0);
                if (countActive) countActive.textContent = String(data.active_doctors ?? 0);

                if (syncBadge) {
                    const timeStr = new Date().toLocaleTimeString([], {
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                    });
                    syncBadge.textContent = `Synced ${timeStr}`;
                }
            } catch (error) {
                if (syncBadge) {
                    syncBadge.textContent = 'Sync paused';
                }
                console.warn('Unable to refresh dashboard stats:', error);
            }
        };

        window.setInterval(refreshStats, 10000);
        refreshStats();
    }
})();
