document.addEventListener('DOMContentLoaded', () => {
    const html = document.documentElement;
    const toggle = document.getElementById('dark-mode-toggle');
    const stored = localStorage.getItem('theme');

    if (stored === 'dark' || (!stored && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        html.classList.add('dark');
    }

    toggle?.addEventListener('click', () => {
        html.classList.toggle('dark');
        localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
    });

    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebar = document.getElementById('sidebar');
    const sidebarBackdrop = document.getElementById('sidebar-backdrop');

    const setSidebarOpen = (open) => {
        sidebar?.classList.toggle('translate-x-full', !open);
        sidebarBackdrop?.classList.toggle('hidden', !open);
        sidebarToggle?.setAttribute('aria-expanded', open ? 'true' : 'false');
        document.body.classList.toggle('overflow-hidden', open);
    };

    sidebarToggle?.addEventListener('click', () => {
        const isOpen = sidebar?.classList.contains('translate-x-full') === false;
        setSidebarOpen(!isOpen);
    });

    sidebarBackdrop?.addEventListener('click', () => setSidebarOpen(false));

    sidebar?.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            if (window.matchMedia('(max-width: 1023px)').matches) {
                setSidebarOpen(false);
            }
        });
    });

    const searchInput = document.getElementById('global-search');
    const searchResults = document.getElementById('search-results');
    let searchTimeout;

    searchInput?.addEventListener('input', (e) => {
        clearTimeout(searchTimeout);
        const q = e.target.value.trim();

        if (q.length < 2) {
            searchResults?.classList.add('hidden');
            return;
        }

        searchTimeout = setTimeout(async () => {
            try {
                const res = await fetch(`/search?q=${encodeURIComponent(q)}`);

                if (!res.ok) {
                    return;
                }

                const data = await res.json();

                if (!searchResults) {
                    return;
                }

                if (data.length === 0) {
                    searchResults.innerHTML = '<p class="p-3 text-sm text-gray-500">لا توجد نتائج</p>';
                } else {
                    const typeLabels = { customer: 'عميل', contract: 'عقد', payment: 'دفعة', installment: 'قسط' };
                    searchResults.innerHTML = data.map(item => `
                        <a href="${item.url}" class="block px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700">
                            <span class="text-xs text-primary-600">${typeLabels[item.type] || item.type}</span>
                            <p class="text-sm font-medium">${item.label}</p>
                            <p class="text-xs text-gray-500">${item.subtitle || ''}</p>
                        </a>
                    `).join('');
                }

                searchResults.classList.remove('hidden');
            } catch {
                // Offline or network error — ignore silently.
            }
        }, 300);
    });

    document.addEventListener('click', (e) => {
        if (!searchInput?.contains(e.target) && !searchResults?.contains(e.target)) {
            searchResults?.classList.add('hidden');
        }
    });

    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js').catch(() => {
                // Service worker registration is optional.
            });
        });
    }
});
