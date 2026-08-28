import Chart from 'chart.js/auto';

let revenueChartInstance = null;
let statusChartInstance = null;

function renderDashboardCharts(payload) {
    const invoices = payload.invoices || [];
    const payments = payload.payments || [];

    // Prefer server-prepared chart data if available
    const revenueLabels = payload.revenueLabels || null;
    const revenueData = payload.revenueData || null;
    const statusLabels = payload.statusLabels || ['Draft', 'Sent', 'Paid'];
    const statusData = payload.statusData || null;

    const isDark = document.documentElement.classList.contains('dark');
    const textColor = isDark ? '#94a3b8' : '#64748b';
    const gridColor = isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(0, 0, 0, 0.08)';

    // ========== 1. REVENUE CHART ==========
    const revCanvas = document.getElementById('revenue-chart');
    if (revCanvas) {
        let monthLabels = revenueLabels;
        let monthlyRevenueData = revenueData;

        // Fallback: compute from payments (same logic as your old code)
        if (!monthLabels || !monthlyRevenueData) {
            monthLabels = [];
            const monthKeys = [];
            const now = new Date();

            for (let i = 5; i >= 0; i--) {
                const d = new Date(now.getFullYear(), now.getMonth() - i, 1);
                const key = `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}`;
                monthKeys.push(key);
                monthLabels.push(d.toLocaleString('default', { month: 'short' }));
            }

            monthlyRevenueData = monthKeys.map((key) => {
                return payments
                    .filter((p) => {
                        const pDate = p.payment_date || p.date || '';
                        return String(pDate).startsWith(key);
                    })
                    .reduce((sum, p) => sum + (Number(p.amount) || 0), 0);
            });
        }

        if (revenueChartInstance) {
            revenueChartInstance.destroy();
            revenueChartInstance = null;
        }

        const ctxRev = revCanvas.getContext('2d');
        const gradient = ctxRev.createLinearGradient(0, 0, 0, 240);
        gradient.addColorStop(0, 'rgba(6, 182, 212, 0.85)');
        gradient.addColorStop(1, 'rgba(6, 182, 212, 0.15)');

        revenueChartInstance = new Chart(ctxRev, {
            type: 'bar',
            data: {
                labels: monthLabels,
                datasets: [{
                    label: 'Revenue Collected ($)',
                    data: monthlyRevenueData,
                    backgroundColor: gradient,
                    borderColor: '#06b6d4',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                    maxBarThickness: 38
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: isDark ? '#0f172a' : '#ffffff',
                        titleColor: isDark ? '#f8fafc' : '#0f172a',
                        bodyColor: '#06b6d4',
                        borderColor: isDark ? '#334155' : '#e2e8f0',
                        borderWidth: 1,
                        padding: 10,
                        callbacks: {
                            label: (context) => ` $${Number(context.raw || 0).toLocaleString()}`
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: textColor, font: { size: 11, weight: '600' } }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: gridColor },
                        ticks: {
                            color: textColor,
                            font: { size: 10, weight: '600' },
                            callback: (val) => '$' + val
                        }
                    }
                }
            }
        });
    }

    // ========== 2. STATUS DOUGHNUT ==========
    const statusCanvas = document.getElementById('status-chart');
    if (statusCanvas) {
        let finalStatusData = statusData;

        if (!finalStatusData) {
            const draftCount = invoices.filter(i => (i.status || '').toLowerCase() === 'draft').length;
            const sentCount  = invoices.filter(i => (i.status || '').toLowerCase() === 'sent').length;
            const paidCount  = invoices.filter(i => (i.status || '').toLowerCase() === 'paid').length;
            finalStatusData = [draftCount, sentCount, paidCount];
        }

        if (statusChartInstance) {
            statusChartInstance.destroy();
            statusChartInstance = null;
        }

        const ctxStatus = statusCanvas.getContext('2d');
        statusChartInstance = new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: statusLabels,
                datasets: [{
                    data: finalStatusData,
                    backgroundColor: ['#94a3b8', '#f59e0b', '#06b6d4'],
                    borderColor: isDark ? '#0f172a' : '#ffffff',
                    borderWidth: 3,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: textColor,
                            font: { size: 11, weight: '600' },
                            padding: 16,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        backgroundColor: isDark ? '#0f172a' : '#ffffff',
                        titleColor: isDark ? '#f8fafc' : '#0f172a',
                        bodyColor: isDark ? '#94a3b8' : '#334155',
                        borderColor: isDark ? '#334155' : '#e2e8f0',
                        borderWidth: 1,
                        padding: 10,
                        callbacks: {
                            label: (context) => {
                                const n = context.raw || 0;
                                return ` ${context.label}: ${n} invoice${n === 1 ? '' : 's'}`;
                            }
                        }
                    }
                }
            }
        });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    if (window.dashboardChartData) {
        renderDashboardCharts(window.dashboardChartData);
    }
});

// Re-render charts when theme toggles
const themeObserver = new MutationObserver(() => {
    if (window.dashboardChartData) {
        renderDashboardCharts(window.dashboardChartData);
    }
});

themeObserver.observe(document.documentElement, {
    attributes: true,
    attributeFilter: ['class'] // watches add/remove of "dark"
});