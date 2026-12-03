<?php
require 'config.php';

if (!user() || user()['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// Ең белсенді пайдаланушылар
$activeUsers = db()->query("
    SELECT
        u.name,
        COUNT(r.id) AS tests_count,
        ROUND(AVG(r.percentage), 1) AS average_score,
        MAX(r.percentage) AS best_score
    FROM users u
    JOIN test_results r ON r.user_id = u.id
    WHERE u.role = 'client'
    GROUP BY u.id, u.name
    ORDER BY tests_count DESC, average_score DESC
    LIMIT 10
")->fetchAll();

// Санаттар бойынша статистика
$categoryStats = db()->query("
    SELECT
        category_name,
        COUNT(*) AS tests_count,
        ROUND(AVG(percentage), 1) AS average_score
    FROM test_results
    GROUP BY category_name
    ORDER BY tests_count DESC
")->fetchAll();

// Соңғы 7 күннің статистикасы
$dailyStats = db()->query("
    SELECT
        DATE(created_at) AS test_date,
        COUNT(*) AS tests_count,
        ROUND(AVG(percentage), 1) AS average_score
    FROM test_results
    WHERE created_at >= CURDATE() - INTERVAL 6 DAY
    GROUP BY DATE(created_at)
    ORDER BY test_date ASC
")->fetchAll();

// Диаграммаларға арналған деректер
$userLabels = array_column($activeUsers, 'name');
$userCounts = array_map('intval', array_column($activeUsers, 'tests_count'));

$categoryLabels = array_column($categoryStats, 'category_name');
$categoryCounts = array_map('intval', array_column($categoryStats, 'tests_count'));

$dailyLabels = array_column($dailyStats, 'test_date');
$dailyCounts = array_map('intval', array_column($dailyStats, 'tests_count'));
$dailyAverages = array_map('floatval', array_column($dailyStats, 'average_score'));

require 'includes/header.php';
?>

<div class="heading">
    <small>ROADRULES ANALYTICS</small>
    <h1>📊 Жоба аналитикасы</h1>
    <p>Пайдаланушылар мен тест нәтижелерінің статистикасы.</p>
</div>

<!-- 1. Белсенді пайдаланушылар -->
<div class="panel">
    <h2>📊 Ең белсенді пайдаланушылар</h2>
    <canvas id="usersChart" height="100"></canvas>
</div>

<!-- 2. Санаттар -->
<div class="panel">
    <h2>🥧 Санаттар бойынша статистика</h2>
    <div style="max-width:450px;margin:auto;">
        <canvas id="categoryChart"></canvas>
    </div>
</div>

<!-- 3. Соңғы 7 күн -->
<div class="panel">
    <h2>📈 Соңғы 7 күннің статистикасы</h2>
    <canvas id="dailyChart" height="110"></canvas>
</div>

<!-- Белсенді пайдаланушылар кестесі -->
<div class="panel">
    <h2>Ең белсенді пайдаланушылар</h2>

    <div style="overflow-x:auto">
        <table style="width:100%;border-collapse:collapse">
            <tr>
                <th>Пайдаланушы</th>
                <th>Тест саны</th>
                <th>Орташа балл</th>
                <th>Үздік нәтиже</th>
            </tr>

            <?php foreach ($activeUsers as $u): ?>
            <tr>
                <td><?= e($u['name']) ?></td>
                <td><?= (int)$u['tests_count'] ?></td>
                <td><?= number_format((float)$u['average_score'],1) ?>%</td>
                <td><?= number_format((float)$u['best_score'],1) ?>%</td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<!-- Санаттар кестесі -->
<div class="panel">
    <h2>Санаттар бойынша статистика</h2>

    <div style="overflow-x:auto">
        <table style="width:100%;border-collapse:collapse">
            <tr>
                <th>Санат</th>
                <th>Тест саны</th>
                <th>Орташа нәтиже</th>
            </tr>

            <?php foreach ($categoryStats as $c): ?>
            <tr>
                <td><?= e($c['category_name']) ?></td>
                <td><?= (int)$c['tests_count'] ?></td>
                <td><?= number_format((float)$c['average_score'],1) ?>%</td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<!-- Күндер кестесі -->
<div class="panel">
    <h2>Соңғы 7 күннің статистикасы</h2>

    <div style="overflow-x:auto">
        <table style="width:100%;border-collapse:collapse">
            <tr>
                <th>Күні</th>
                <th>Тест саны</th>
                <th>Орташа нәтиже</th>
            </tr>

            <?php foreach ($dailyStats as $d): ?>
            <tr>
                <td><?= e($d['test_date']) ?></td>
                <td><?= (int)$d['tests_count'] ?></td>
                <td><?= number_format((float)$d['average_score'],1) ?>%</td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const userLabels = <?= json_encode($userLabels, JSON_UNESCAPED_UNICODE) ?>;
const userCounts = <?= json_encode($userCounts) ?>;

const categoryLabels = <?= json_encode($categoryLabels, JSON_UNESCAPED_UNICODE) ?>;
const categoryCounts = <?= json_encode($categoryCounts) ?>;

const dailyLabels = <?= json_encode($dailyLabels) ?>;
const dailyCounts = <?= json_encode($dailyCounts) ?>;
const dailyAverages = <?= json_encode($dailyAverages) ?>;

// 1. Пайдаланушылар диаграммасы
new Chart(document.getElementById('usersChart'), {
    type: 'bar',
    data: {
        labels: userLabels,
        datasets: [{
            label: 'Тест саны',
            data: userCounts,
            backgroundColor: '#0c6460',
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0
                }
            }
        }
    }
});

// 2. Санаттар диаграммасы
new Chart(document.getElementById('categoryChart'), {
    type: 'doughnut',
    data: {
        labels: categoryLabels,
        datasets: [{
            data: categoryCounts,
            backgroundColor: [
                '#0c6460',
                '#e77961',
                '#4b83c4',
                '#e8b44d',
                '#8b70bd',
                '#56a878'
            ],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// 3. Соңғы 7 күн диаграммасы
new Chart(document.getElementById('dailyChart'), {
    type: 'line',
    data: {
        labels: dailyLabels,
        datasets: [
            {
                label: 'Тест саны',
                data: dailyCounts,
                borderColor: '#0c6460',
                backgroundColor: 'rgba(12,100,96,0.12)',
                fill: true,
                tension: 0.3,
                yAxisID: 'y'
            },
            {
                label: 'Орташа нәтиже (%)',
                data: dailyAverages,
                borderColor: '#e77961',
                backgroundColor: '#e77961',
                tension: 0.3,
                yAxisID: 'y1'
            }
        ]
    },
    options: {
        responsive: true,
        interaction: {
            mode: 'index',
            intersect: false
        },
        scales: {
            y: {
                type: 'linear',
                position: 'left',
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Тест саны'
                }
            },
            y1: {
                type: 'linear',
                position: 'right',
                min: 0,
                max: 100,
                title: {
                    display: true,
                    text: 'Орташа нәтиже (%)'
                },
                grid: {
                    drawOnChartArea: false
                }
            }
        }
    }
});
</script>

<?php require 'includes/footer.php'; ?>