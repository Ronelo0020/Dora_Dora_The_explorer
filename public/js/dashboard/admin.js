/* ═══════════════════════════════════════════════
   BMIS Dashboard Charts — Chart.js 3.9.1
   Synced with Design System Palette v2
   ═══════════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', function () {
    if (typeof DASHBOARD_DATA === 'undefined') return;

    /* ── Synced Design System Palette ── */
    const palette = ['#3b82f6','#0d9488','#6366f1','#e11d48','#d97706','#16a34a'];
    const paletteBg = ['#eff6ff','#f0fdfa','#eef2ff','#fff1f2','#fffbeb','#f0fdf4'];

    Chart.defaults.font.family = "'DM Sans', sans-serif";
    Chart.defaults.font.size = 11;
    Chart.defaults.color = '#9ca3af';
    Chart.defaults.animation = { duration: 1200, easing: 'easeOutQuart' };

    /* ── Gender Donut ── */
    const genderEl = document.getElementById('genderChart');
    if (genderEl && DASHBOARD_DATA.gender) {
        new Chart(genderEl, {
            type: 'doughnut',
            data: {
                labels: ['Male', 'Female'],
                datasets: [{
                    data: [DASHBOARD_DATA.gender.male, DASHBOARD_DATA.gender.female],
                    backgroundColor: ['#3b82f6', '#e11d48'],
                    hoverBackgroundColor: ['#2563eb', '#be123c'],
                    borderWidth: 0,
                    cutout: '74%',
                    spacing: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { backgroundColor: '#1f2937', cornerRadius: 8, padding: 10 } }
            }
        });
    }

    /* ── Purok Bar ── */
    const purokEl = document.getElementById('purokChart');
    if (purokEl && DASHBOARD_DATA.purokLabels) {
        new Chart(purokEl, {
            type: 'bar',
            data: {
                labels: DASHBOARD_DATA.purokLabels,
                datasets: [{
                    label: 'Residents',
                    data: DASHBOARD_DATA.purokValues,
                    backgroundColor: palette.slice(0, DASHBOARD_DATA.purokLabels.length),
                    borderRadius: 8,
                    maxBarThickness: 40,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { backgroundColor: '#1f2937', cornerRadius: 8, padding: 10 } },
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,.03)', drawBorder: false }, ticks: { stepSize: 1, color: '#9ca3af' } },
                    x: { grid: { display: false }, ticks: { color: '#6b7280' } }
                }
            }
        });
    }

    /* ── Civil Status Donut ── */
    const civilEl = document.getElementById('civilStatusChart');
    if (civilEl && DASHBOARD_DATA.civilLabels) {
        new Chart(civilEl, {
            type: 'doughnut',
            data: {
                labels: DASHBOARD_DATA.civilLabels,
                datasets: [{
                    data: DASHBOARD_DATA.civilValues,
                    backgroundColor: palette.slice(0, DASHBOARD_DATA.civilLabels.length),
                    borderWidth: 0,
                    cutout: '68%',
                    spacing: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { backgroundColor: '#1f2937', cornerRadius: 8, padding: 10 } }
            }
        });
    }

    /* ══════════════════════════════════════════════
       ANIMATED NUMBER COUNTERS — Count up from 0
       ══════════════════════════════════════════════ */
    const counters = document.querySelectorAll('.ds-stat-num, .ds-mini-num');
    const speed = 1200; // ms

    const animateCounter = (el) => {
        const target = parseInt(el.textContent.replace(/,/g, ''), 10);
        if (isNaN(target) || target === 0) return;
        el.textContent = '0';
        const startTime = performance.now();

        const update = (currentTime) => {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / speed, 1);
            // easeOutQuart
            const ease = 1 - Math.pow(1 - progress, 4);
            el.textContent = Math.round(target * ease).toLocaleString();
            if (progress < 1) requestAnimationFrame(update);
        };
        requestAnimationFrame(update);
    };

    // Use IntersectionObserver so they animate when scrolled into view
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(el => observer.observe(el));
});