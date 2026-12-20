import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
Alpine.start();

// ---------------------------------------------------------------- Graphiques
// Chaque <canvas data-chart='{...}'> décrit son graphique : type, labels, values, colors.
Chart.defaults.font.family = '"Public Sans", ui-sans-serif, system-ui, sans-serif';
Chart.defaults.font.size = 12;
Chart.defaults.color = '#64748b';

const formatMontant = (v) =>
    new Intl.NumberFormat('fr-MA', { maximumFractionDigits: 0 }).format(v) + ' MAD';

function construire(canvas) {
    const cfg = JSON.parse(canvas.dataset.chart);

    if (cfg.type === 'doughnut') {
        return new Chart(canvas, {
            type: 'doughnut',
            data: {
                labels: cfg.labels,
                datasets: [{ data: cfg.values, backgroundColor: cfg.colors, borderWidth: 3, borderColor: '#ffffff', hoverOffset: 4 }],
            },
            options: {
                cutout: '68%',
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
            },
        });
    }

    // Barres (coûts, types d'intervention)
    const horizontal = cfg.horizontal === true;
    return new Chart(canvas, {
        type: 'bar',
        data: {
            labels: cfg.labels,
            datasets: [{
                data: cfg.values,
                backgroundColor: cfg.color || '#2358af',
                borderRadius: 6,
                maxBarThickness: 38,
            }],
        },
        options: {
            indexAxis: horizontal ? 'y' : 'x',
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (ctx) => (cfg.money ? formatMontant(ctx.parsed[horizontal ? 'x' : 'y']) : ctx.parsed[horizontal ? 'x' : 'y'] + ' intervention(s)'),
                    },
                },
            },
            scales: {
                x: { grid: { display: horizontal, color: '#eef1f5' }, border: { display: false }, ticks: { precision: 0 } },
                y: { grid: { display: !horizontal, color: '#eef1f5' }, border: { display: false }, beginAtZero: true, ticks: { precision: 0 } },
            },
        },
    });
}

document.querySelectorAll('canvas[data-chart]').forEach(construire);
