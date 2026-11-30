document.addEventListener('DOMContentLoaded', () => {
    const chartEl = document.getElementById('daily-sales-chart');
    if (!chartEl || typeof ApexCharts === 'undefined') return;

    let labels = [];
    let values = [];
    try {
        labels = JSON.parse(chartEl.dataset.labels || '[]');
        values = JSON.parse(chartEl.dataset.values || '[]');
    } catch {
        return;
    }

    if (!Array.isArray(labels) || !labels.length) return;

    const styles = getComputedStyle(document.documentElement);
    const forestMedium = styles.getPropertyValue('--brand-forest-medium').trim() || '#072F1F';
    const lime = styles.getPropertyValue('--brand-lime').trim() || '#B4F105';
    const muted = styles.getPropertyValue('--text-muted-green').trim() || '#6C7E75';
    const borderLight = styles.getPropertyValue('--border-light').trim() || '#E9EFEF';

    const maxVal = Math.max(...values, 0);
    const barColors = values.map((v) => (maxVal > 0 && v === maxVal ? forestMedium : lime));

    const options = {
        series: [
            {
                name: 'Sản phẩm bán',
                data: values,
            },
        ],
        chart: {
            type: 'bar',
            height: 260,
            toolbar: { show: false },
            zoom: { enabled: false },
            fontFamily: 'Plus Jakarta Sans, sans-serif',
        },
        colors: barColors,
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '46%',
                borderRadius: 8,
                borderRadiusApplication: 'end',
                distributed: true,
            },
        },
        dataLabels: {
            enabled: false,
        },
        legend: {
            show: false,
        },
        grid: {
            borderColor: borderLight,
            strokeDashArray: 4,
            yaxis: { lines: { show: true } },
            xaxis: { lines: { show: false } },
            padding: { top: 8, right: 8, bottom: 0, left: 8 },
        },
        xaxis: {
            categories: labels,
            labels: {
                style: {
                    colors: muted,
                    fontSize: '12px',
                    fontWeight: 600,
                },
            },
            axisBorder: { show: false },
            axisTicks: { show: false },
        },
        yaxis: {
            min: 0,
            forceNiceScale: true,
            labels: {
                style: {
                    colors: muted,
                    fontSize: '12px',
                    fontWeight: 500,
                },
                formatter: (val) => Math.round(val).toLocaleString('vi-VN'),
            },
        },
        tooltip: {
            theme: 'dark',
            y: {
                formatter: (val) => `${Number(val).toLocaleString('vi-VN')} sản phẩm`,
            },
        },
    };

    const chart = new ApexCharts(chartEl, options);
    chart.render();
});
