import Chart from 'chart.js/auto';

// Two colours checked for colour-blind readers:
// teal = personal (and the line chart), orange = business.
const TEAL = '#0a8fa3';
const ORANGE = '#f47230';
const TEXT = '#003755';
const charts = new WeakMap();

const euro = (value) =>
    '€' + Number(value).toLocaleString('en-GB', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

document.addEventListener('alpine:init', () => {
    Alpine.data('adminCharts', (data) => ({
        init() {
            const instances = [];
            charts.set(this.$el, instances);

            Chart.defaults.color = TEXT;
            Chart.defaults.font.family = 'Inter, ui-sans-serif, system-ui, sans-serif';

            // Chart 1: total per month, area filled under the line
            instances.push(
                new Chart(this.$refs.line, {
                    type: 'line',
                    data: {
                        labels: data.labels,
                        datasets: [
                            {
                                label: 'Total donated',
                                data: data.total,
                                borderColor: TEAL,
                                backgroundColor: TEAL + '33',
                                borderWidth: 2,
                                fill: true,
                                tension: 0.3,
                                pointRadius: 4,
                                pointHoverRadius: 6,
                                pointBackgroundColor: TEAL,
                            },
                        ],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: { display: false },
                            tooltip: { callbacks: { label: (ctx) => euro(ctx.parsed.y) } },
                        },
                        scales: {
                            y: { beginAtZero: true, ticks: { callback: (value) => euro(value) } },
                            x: { grid: { display: false } },
                        },
                    },
                }),
            );

            // Chart 2: months around the outside, personal vs business inside
            instances.push(
                new Chart(this.$refs.radar, {
                    type: 'radar',
                    data: {
                        labels: data.labels.map((label) => label.split(' ')[0]),
                        datasets: [
                            {
                                label: 'Personal',
                                data: data.personal,
                                borderColor: TEAL,
                                backgroundColor: TEAL + '33',
                                borderWidth: 2,
                                pointRadius: 3,
                                pointBackgroundColor: TEAL,
                            },
                            {
                                label: 'Business',
                                data: data.business,
                                borderColor: ORANGE,
                                backgroundColor: ORANGE + '33',
                                borderWidth: 2,
                                pointRadius: 3,
                                pointBackgroundColor: ORANGE,
                            },
                        ],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom' },
                            tooltip: {
                                callbacks: { label: (ctx) => `${ctx.dataset.label}: ${euro(ctx.parsed.r)}` },
                            },
                        },
                        scales: {
                            r: { beginAtZero: true, ticks: { display: false } },
                        },
                    },
                }),
            );
        },

        destroy() {
            charts.get(this.$el)?.forEach((chart) => chart.destroy());
            charts.delete(this.$el);
        },
    }));
});
