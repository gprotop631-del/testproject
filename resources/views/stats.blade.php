<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Статистика посещений</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            color: #333;
        }
        .header {
            background: #fff;
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .header h1 { font-size: 20px; }
        .header a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 32px;
        }
        .metrics {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }
        .metric-card {
            background: #fff;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            text-align: center;
        }
        .metric-card .value {
            font-size: 32px;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 8px;
        }
        .metric-card .label {
            color: #777;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .charts {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
        }
        .chart-card {
            background: #fff;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .chart-card h3 {
            margin-bottom: 16px;
            font-size: 16px;
            color: #555;
        }
        @media (max-width: 900px) {
            .charts { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Статистика посещений</h1>
        <a href="{{ route('stats.logout') }}">Выйти</a>
    </div>
    <div class="container">
        <div class="metrics">
            <div class="metric-card">
                <div class="value" id="total-visits">0</div>
                <div class="label">Всего посещений</div>
            </div>
            <div class="metric-card">
                <div class="value" id="unique-ips">0</div>
                <div class="label">Уникальных IP</div>
            </div>
        </div>
        <div class="charts">
            <div class="chart-card">
                <h3>Уникальные посещения по часам (последние 7 дней)</h3>
                <canvas id="hourlyChart"></canvas>
            </div>
            <div class="chart-card">
                <h3>Посещения по городам</h3>
                <canvas id="cityChart"></canvas>
            </div>
        </div>
    </div>

    <script>
        async function loadStats() {
            try {
                const res = await fetch('/api/visit/stats');
                const data = await res.json();

                document.getElementById('total-visits').textContent = data.total || 0;
                document.getElementById('unique-ips').textContent = data.unique_ips || 0;

                const hourlyLabels = data.hourly.map(item => item.hour);
                const hourlyValues = data.hourly.map(item => item.unique_visits);

                new Chart(document.getElementById('hourlyChart'), {
                    type: 'bar',
                    data: {
                        labels: hourlyLabels,
                        datasets: [{
                            label: 'Уникальные посещения',
                            data: hourlyValues,
                            backgroundColor: 'rgba(102, 126, 234, 0.7)',
                            borderColor: 'rgba(102, 126, 234, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            x: { title: { display: true, text: 'Время (часы)' } },
                            y: { title: { display: true, text: 'Количество уникальных посещений' }, beginAtZero: true }
                        }
                    }
                });

                const cityLabels = data.cities.map(item => item.city);
                const cityValues = data.cities.map(item => item.count);
                const colors = [
                    '#667eea', '#764ba2', '#f093fb', '#f5576c',
                    '#4facfe', '#00f2fe', '#43e97b', '#38f9d7',
                    '#fa709a', '#fee140'
                ];

                new Chart(document.getElementById('cityChart'), {
                    type: 'pie',
                    data: {
                        labels: cityLabels,
                        datasets: [{
                            data: cityValues,
                            backgroundColor: colors
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { position: 'bottom' }
                        }
                    }
                });
            } catch (e) {
                console.error('Failed to load stats', e);
            }
        }

        loadStats();
    </script>
</body>
</html>
