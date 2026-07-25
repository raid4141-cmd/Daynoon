document.addEventListener('DOMContentLoaded', () => {
    initTheme();
    initLoader();
    initCommandPalette();
    initNotifications();
    initConfirm();
    initTabs();
    initCounters();
    initCharts();
    initPaymentForm();
    initTableSkeleton();
    initServiceWorker();
    initRipple();
});

function initTheme() {
    const html = document.documentElement;
    const toggle = document.getElementById('dark-mode-toggle');
    const stored = localStorage.getItem('theme');

    if (stored === 'dark' || (!stored && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        html.classList.add('dark');
    }

    toggle?.addEventListener('click', () => {
        html.classList.toggle('dark');
        localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
        document.querySelectorAll('[data-chart]').forEach((el) => drawChart(el));
    });
}

function initLoader() {
    const loader = document.getElementById('app-loader');
    if (!loader) return;

    requestAnimationFrame(() => {
        setTimeout(() => loader.classList.add('hidden-loader'), 280);
        setTimeout(() => loader.remove(), 900);
    });
}

function initCommandPalette() {
    const trigger = document.getElementById('command-trigger');
    const palette = document.getElementById('command-palette');
    const backdrop = document.getElementById('command-backdrop');
    const searchInput = document.getElementById('global-search');
    const searchResults = document.getElementById('search-results');
    let searchTimeout;

    const open = () => {
        palette?.classList.remove('hidden');
        backdrop?.classList.remove('hidden');
        searchInput?.focus();
    };

    const close = () => {
        palette?.classList.add('hidden');
        backdrop?.classList.add('hidden');
        searchResults && (searchResults.innerHTML = '');
        searchInput && (searchInput.value = '');
    };

    trigger?.addEventListener('click', open);
    backdrop?.addEventListener('click', close);

    document.addEventListener('keydown', (e) => {
        if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
            e.preventDefault();
            palette?.classList.contains('hidden') ? open() : close();
        }
        if (e.key === 'Escape') close();
    });

    searchInput?.addEventListener('input', (e) => {
        clearTimeout(searchTimeout);
        const q = e.target.value.trim();

        if (q.length < 2) {
            searchResults && (searchResults.innerHTML = '');
            return;
        }

        searchResults.innerHTML = '<div class="p-4 space-y-3"><div class="skeleton h-10"></div><div class="skeleton h-10"></div></div>';

        searchTimeout = setTimeout(async () => {
            try {
                const res = await fetch(`/search?q=${encodeURIComponent(q)}`);
                if (!res.ok) return;

                const data = await res.json();
                const typeLabels = { customer: 'عميل', contract: 'عقد', payment: 'دفعة', installment: 'قسط' };

                if (data.length === 0) {
                    searchResults.innerHTML = '<p class="p-6 text-center text-sm text-ink-400">لا توجد نتائج</p>';
                    return;
                }

                searchResults.innerHTML = data.map((item) => `
                    <a href="${item.url}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition-colors hover:bg-ink-100/80 dark:hover:bg-white/5">
                        <span class="rounded-lg bg-brand-500/10 px-2 py-1 text-[10px] font-bold uppercase text-brand-600 dark:text-brand-400">${typeLabels[item.type] || item.type}</span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">${item.label}</p>
                            <p class="truncate text-xs text-ink-400">${item.subtitle || ''}</p>
                        </div>
                    </a>
                `).join('');
            } catch {
                searchResults.innerHTML = '<p class="p-4 text-center text-sm text-ink-400">تعذر البحث</p>';
            }
        }, 280);
    });
}

function initTabs() {
    document.querySelectorAll('[data-tabs]').forEach((root) => {
        const buttons = root.querySelectorAll('[data-tab-btn]');
        const panels = root.querySelectorAll('[data-tab-panel]');

        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = btn.dataset.tabBtn;
                buttons.forEach((b) => {
                    b.classList.toggle('tab-btn-active', b.dataset.tabBtn === target);
                    b.classList.toggle('tab-btn-inactive', b.dataset.tabBtn !== target);
                });
                panels.forEach((p) => p.classList.toggle('hidden', p.dataset.tabPanel !== target));
            });
        });
    });
}

function initCounters() {
    const easeOut = (t) => 1 - Math.pow(1 - t, 3);

    document.querySelectorAll('[data-count]').forEach((el) => {
        const target = parseFloat(el.dataset.count);
        const decimals = parseInt(el.dataset.decimals || '0', 10);
        const prefix = el.dataset.prefix || '';
        const suffix = el.dataset.suffix || '';
        if (Number.isNaN(target)) return;

        const animate = () => {
            const duration = 1200;
            const start = performance.now();

            const tick = (now) => {
                const progress = Math.min((now - start) / duration, 1);
                const value = target * easeOut(progress);
                el.textContent = prefix + value.toLocaleString('ar-SA', {
                    minimumFractionDigits: decimals,
                    maximumFractionDigits: decimals,
                }) + suffix;
                if (progress < 1) requestAnimationFrame(tick);
            };

            requestAnimationFrame(tick);
        };

        new IntersectionObserver((entries, obs) => {
            if (entries[0].isIntersecting) {
                animate();
                obs.disconnect();
            }
        }, { threshold: 0.3 }).observe(el);
    });
}

function initCharts() {
    document.querySelectorAll('[data-chart]').forEach((el) => drawChart(el));
}

function drawChart(el) {
    const type = el.dataset.chart;
    const raw = el.dataset.values;
    if (!raw) return;

    let data;
    try { data = JSON.parse(raw); } catch { return; }

    const dpr = window.devicePixelRatio || 1;
    const rect = el.getBoundingClientRect();
    const w = rect.width || el.clientWidth || 400;
    const h = parseInt(el.dataset.height || '220', 10);

    el.width = w * dpr;
    el.height = h * dpr;
    el.style.width = `${w}px`;
    el.style.height = `${h}px`;

    const ctx = el.getContext('2d');
    ctx.scale(dpr, dpr);

    const isDark = document.documentElement.classList.contains('dark');
    const gridColor = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.05)';
    const textColor = isDark ? '#a1a1aa' : '#71717a';

    ctx.clearRect(0, 0, w, h);

    if (type === 'line') {
        drawLineChart(ctx, w, h, data, gridColor, textColor, isDark);
    } else if (type === 'donut') {
        drawDonutChart(ctx, w, h, data, isDark);
    }
}

function drawLineChart(ctx, w, h, data, gridColor, textColor, isDark) {
    const pad = { top: 20, right: 16, bottom: 36, left: 16 };
    const chartW = w - pad.left - pad.right;
    const chartH = h - pad.top - pad.bottom;
    const values = data.values || [];
    const labels = data.labels || [];
    const max = Math.max(...values, 1);

    for (let i = 0; i <= 4; i++) {
        const y = pad.top + (chartH / 4) * i;
        ctx.strokeStyle = gridColor;
        ctx.lineWidth = 1;
        ctx.beginPath();
        ctx.moveTo(pad.left, y);
        ctx.lineTo(w - pad.right, y);
        ctx.stroke();
    }

    const points = values.map((v, i) => ({
        x: pad.left + (chartW / Math.max(values.length - 1, 1)) * i,
        y: pad.top + chartH - (v / max) * chartH,
    }));

    const gradient = ctx.createLinearGradient(0, pad.top, 0, h);
    gradient.addColorStop(0, isDark ? 'rgba(139,92,246,0.35)' : 'rgba(139,92,246,0.25)');
    gradient.addColorStop(1, isDark ? 'rgba(139,92,246,0)' : 'rgba(139,92,246,0)');

    ctx.beginPath();
    ctx.moveTo(points[0].x, pad.top + chartH);
    points.forEach((p) => ctx.lineTo(p.x, p.y));
    ctx.lineTo(points[points.length - 1].x, pad.top + chartH);
    ctx.closePath();
    ctx.fillStyle = gradient;
    ctx.fill();

    ctx.beginPath();
    points.forEach((p, i) => i === 0 ? ctx.moveTo(p.x, p.y) : ctx.lineTo(p.x, p.y));
    ctx.strokeStyle = '#8b5cf6';
    ctx.lineWidth = 2.5;
    ctx.lineJoin = 'round';
    ctx.stroke();

    points.forEach((p) => {
        ctx.beginPath();
        ctx.arc(p.x, p.y, 4, 0, Math.PI * 2);
        ctx.fillStyle = isDark ? '#fafafa' : '#7c3aed';
        ctx.fill();
    });

    ctx.fillStyle = textColor;
    ctx.font = '11px Cairo, sans-serif';
    ctx.textAlign = 'center';
    labels.forEach((label, i) => {
        ctx.fillText(label, points[i].x, h - 10);
    });
}

function drawDonutChart(ctx, w, h, data, isDark) {
    const cx = w / 2;
    const cy = h / 2 - 8;
    const radius = Math.min(w, h) * 0.32;
    const inner = radius * 0.62;
    const items = data.items || [];
    const total = items.reduce((s, i) => s + i.value, 0) || 1;
    const colors = ['#8b5cf6', '#10b981', '#f59e0b', '#f43f5e', '#6366f1', '#06b6d4'];

    let angle = -Math.PI / 2;
    items.forEach((item, i) => {
        const slice = (item.value / total) * Math.PI * 2;
        ctx.beginPath();
        ctx.arc(cx, cy, radius, angle, angle + slice);
        ctx.arc(cx, cy, inner, angle + slice, angle, true);
        ctx.closePath();
        ctx.fillStyle = colors[i % colors.length];
        ctx.fill();
        angle += slice;
    });

    ctx.fillStyle = isDark ? '#fafafa' : '#18181b';
    ctx.font = 'bold 18px ui-monospace, monospace';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(total.toLocaleString('ar-SA'), cx, cy - 4);
    ctx.font = '11px Cairo, sans-serif';
    ctx.fillStyle = isDark ? '#a1a1aa' : '#71717a';
    ctx.fillText('إجمالي', cx, cy + 14);

    let legendY = h - 28;
    items.slice(0, 4).forEach((item, i) => {
        const x = 16 + (i % 2) * (w / 2);
        const y = legendY + Math.floor(i / 2) * 16;
        ctx.fillStyle = colors[i % colors.length];
        ctx.fillRect(x, y, 8, 8);
        ctx.fillStyle = isDark ? '#d4d4d8' : '#52525b';
        ctx.font = '10px Cairo, sans-serif';
        ctx.textAlign = 'right';
        ctx.fillText(`${item.label}`, w - 16, y + 8);
    });
}

function initRipple() {
    document.querySelectorAll('.btn-primary, .btn-secondary, .dock-item').forEach((btn) => {
        btn.addEventListener('click', function (e) {
            const rect = this.getBoundingClientRect();
            const ripple = document.createElement('span');
            const size = Math.max(rect.width, rect.height);
            ripple.style.cssText = `position:absolute;border-radius:50%;pointer-events:none;background:currentColor;opacity:0.15;transform:scale(0);animation:scale-in 0.5s forwards;width:${size}px;height:${size}px;left:${e.clientX - rect.left - size / 2}px;top:${e.clientY - rect.top - size / 2}px`;
            this.style.position = 'relative';
            this.style.overflow = 'hidden';
            this.appendChild(ripple);
            setTimeout(() => ripple.remove(), 500);
        });
    });
}

function initServiceWorker() {
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js').catch(() => {});
        });
    }
}

window.addEventListener('resize', () => {
    document.querySelectorAll('[data-chart]').forEach((el) => drawChart(el));
});

function showToast(message, type = 'success') {
    const stack = document.getElementById('toast-stack');
    if (!stack) return;

    const toast = document.createElement('div');
    toast.className = `toast toast-${type} animate-slide-up`;
    toast.innerHTML = `<span class="flex items-center gap-2"><svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>${message}</span>`;
    stack.appendChild(toast);
    setTimeout(() => { toast.classList.add('toast-out'); setTimeout(() => toast.remove(), 300); }, 3500);
}

function initNotifications() {
    const trigger = document.getElementById('notifications-trigger');
    const panel = document.getElementById('notifications-panel');
    const backdrop = document.getElementById('notifications-backdrop');
    const list = document.getElementById('notifications-list');
    const badge = document.getElementById('notifications-badge');
    const close = document.getElementById('notifications-close');

    const load = async () => {
        try {
            const res = await fetch('/notifications');
            if (!res.ok) return;
            const data = await res.json();
            badge?.classList.toggle('hidden', !data.unread);
            if (!list) return;
            if (!data.items.length) {
                list.innerHTML = '<p class="py-8 text-center text-sm text-ink-400">لا توجد إشعارات</p>';
                return;
            }
            list.innerHTML = data.items.map((item) => `
                <a href="${item.url}" class="block rounded-xl border border-ink-100/80 p-3 transition-colors hover:bg-brand-500/5 dark:border-white/5">
                    <p class="text-sm font-semibold">${item.title}</p>
                    <p class="mt-0.5 text-xs text-ink-400">${item.body}</p>
                </a>
            `).join('');
        } catch { /* ignore */ }
    };

    const open = () => { panel?.classList.remove('hidden'); backdrop?.classList.remove('hidden'); load(); };
    const shut = () => { panel?.classList.add('hidden'); backdrop?.classList.add('hidden'); };

    trigger?.addEventListener('click', open);
    close?.addEventListener('click', shut);
    backdrop?.addEventListener('click', shut);
    load();
}

function initConfirm() {
    const dialog = document.getElementById('confirm-dialog');
    const title = document.getElementById('confirm-title');
    const message = document.getElementById('confirm-message');
    const cancel = document.getElementById('confirm-cancel');
    const accept = document.getElementById('confirm-accept');
    let pendingForm = null;

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (form.dataset.confirmed === '1') return;
            e.preventDefault();
            pendingForm = form;
            title.textContent = form.dataset.confirmTitle || 'تأكيد الإجراء';
            message.textContent = form.dataset.confirm || 'هل أنت متأكد؟';
            dialog?.showModal();
        });
    });

    cancel?.addEventListener('click', () => { dialog?.close(); pendingForm = null; });
    accept?.addEventListener('click', () => {
        if (pendingForm) { pendingForm.dataset.confirmed = '1'; pendingForm.submit(); }
        dialog?.close();
    });
}

function initPaymentForm() {
    const contractSelect = document.getElementById('contract_id');
    const customerSelect = document.getElementById('customer_id');
    const installmentSelect = document.getElementById('installment_id');
    if (!contractSelect || !installmentSelect) return;

    contractSelect.addEventListener('change', async () => {
        const id = contractSelect.value;
        installmentSelect.innerHTML = '<option value="">— بدون ربط —</option>';
        if (!id) return;

        try {
            const res = await fetch(`/payments/contract/${id}/installments`);
            const data = await res.json();
            if (customerSelect && data.customer_id) customerSelect.value = data.customer_id;
            data.installments.forEach((i) => {
                const opt = document.createElement('option');
                opt.value = i.id;
                opt.textContent = i.label;
                installmentSelect.appendChild(opt);
            });
        } catch { /* ignore */ }
    });
}

function initTableSkeleton() {
    document.querySelectorAll('.data-table-wrap tbody').forEach((tbody) => {
        tbody.closest('a')?.addEventListener('click', () => {});
    });

    document.querySelectorAll('a[href]:not([target="_blank"])').forEach((link) => {
        if (link.hostname !== window.location.hostname) return;
        link.addEventListener('click', () => {
            const wrap = document.querySelector('.data-table-wrap');
            if (!wrap || !link.closest('.data-table-wrap')) return;
            wrap.classList.add('is-loading');
        });
    });
}

window.drawChart = drawChart;
window.showToast = showToast;
