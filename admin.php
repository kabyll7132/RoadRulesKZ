<?php
require 'config.php';

// Тек әкімші кіре алады
if (!user() || user()['role'] !== 'admin') {
    http_response_code(403);
    exit('Admin only');
}

// Жалпы статистика
$u = (int)db()->query("SELECT COUNT(*) FROM users")->fetchColumn();
$n = (int)db()->query("SELECT COUNT(*) FROM test_results")->fetchColumn();
$q = (int)db()->query("SELECT COUNT(*) FROM questions")->fetchColumn();

$avg = round((float)db()->query(
    "SELECT COALESCE(AVG(percentage), 0) FROM test_results"
)->fetchColumn(), 1);

$passed = (int)db()->query("
    SELECT COUNT(*)
    FROM test_results
    WHERE category_name = 'Толық емтихан'
    AND score >= 32
    AND total = 40
")->fetchColumn();

// Соңғы 7 күндегі тест статистикасы
$daily = db()->query("
    SELECT
        DATE(created_at) AS test_date,
        COUNT(*) AS total_tests,
        ROUND(AVG(percentage), 1) AS average_score
    FROM test_results
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
    GROUP BY DATE(created_at)
    ORDER BY test_date
")->fetchAll();

// Санаттар бойынша статистика
$categoryStats = db()->query("
    SELECT
        category_name,
        COUNT(*) AS total_tests,
        ROUND(AVG(percentage), 1) AS average_score
    FROM test_results
    GROUP BY category_name
    ORDER BY total_tests DESC
")->fetchAll();

// Соңғы нәтижелер
$recent = db()->query("
    SELECT
        u.name,
        r.category_name,
        r.score,
        r.total,
        r.percentage,
        r.created_at
    FROM test_results r
    JOIN users u ON u.id = r.user_id
    ORDER BY r.created_at DESC
    LIMIT 8
")->fetchAll();

$dailyLabels = [];
$dailyCounts = [];
$dailyAverages = [];

foreach ($daily as $day) {
    $dailyLabels[] = date('d.m', strtotime($day['test_date']));
    $dailyCounts[] = (int)$day['total_tests'];
    $dailyAverages[] = (float)$day['average_score'];
}

$categoryLabels = [];
$categoryCounts = [];

foreach ($categoryStats as $category) {
    $categoryLabels[] = $category['category_name'];
    $categoryCounts[] = (int)$category['total_tests'];
}

require 'includes/header.php';
?>

<style>
.admin-dashboard {
    display: flex;
    flex-direction: column;
    gap: 25px;
}

.admin-welcome {
    background: linear-gradient(120deg, #104c66, #176b87);
    color: white;
    padding: 32px;
    border-radius: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.admin-welcome h1 {
    color: white;
    font-size: 30px;
    margin: 12px 0;
}

.admin-welcome p {
    color: #d5edf5;
    margin: 0;
}

.admin-welcome small {
    color: #b5e9f5;
    letter-spacing: 2px;
}

.admin-welcome-icon {
    font-size: 75px;
}

.admin-stat-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
}

.admin-stat {
    background: white;
    padding: 23px;
    border-radius: 17px;
    border: 1px solid #e5edf2;
    box-shadow: 0 5px 20px rgba(20,50,70,.04);
}

.admin-stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.admin-stat-icon {
    width: 45px;
    height: 45px;
    display: grid;
    place-items: center;
    border-radius: 13px;
    background: #e5f4fa;
    font-size: 22px;
}

.admin-stat strong {
    display: block;
    font-size: 30px;
    color: #172f40;
    margin-top: 15px;
}

.admin-stat p {
    color: #8294a3;
    margin: 5px 0 0;
    font-size: 14px;
}

.admin-section-title {
    margin-bottom: 16px;
}

.admin-section-title h2 {
    margin: 0 0 7px;
    color: #172f40;
}

.admin-section-title p {
    color: #8294a3;
    margin: 0;
}

.admin-chart-grid {
    display: grid;
    grid-template-columns: 1.5fr 1fr;
    gap: 20px;
}

.admin-chart-box {
    background: white;
    padding: 23px;
    border-radius: 17px;
    border: 1px solid #e5edf2;
    min-width: 0;
}

.admin-chart-box h3 {
    margin: 0 0 20px;
    color: #172f40;
}

.admin-chart-area {
    height: 280px;
    position: relative;
}

.admin-actions {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
}

.admin-action {
    display: block;
    padding: 22px;
    background: white;
    border: 1px solid #e5edf2;
    border-radius: 17px;
    text-decoration: none;
    transition: .2s;
}

.admin-action:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(20,50,70,.08);
}

.admin-action-icon {
    font-size: 28px;
}

.admin-action h3 {
    color: #172f40;
    margin: 14px 0 7px;
}

.admin-action p {
    color: #8294a3;
    font-size: 14px;
    margin: 0;
}

.admin-table-wrap {
    overflow-x: auto;
}

.admin-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

.admin-table th,
.admin-table td {
    text-align: left;
    padding: 15px 12px;
    border-bottom: 1px solid #e5edf2;
}

.admin-table th {
    color: #8294a3;
    font-size: 13px;
    font-weight: 600;
}

.admin-table td {
    color: #30495a;
    font-size: 14px;
}

.admin-badge {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    background: #e5f7ef;
    color: #23865e;
    font-size: 12px;
    font-weight: 600;
}

.admin-badge.low {
    background: #fff0ed;
    color: #d15c4e;
}

.admin-empty {
    color: #8294a3;
    padding: 20px 0;
}

@media(max-width:1000px) {
    .admin-stat-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .admin-chart-grid {
        grid-template-columns: 1fr;
    }

    .admin-actions {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width:600px) {
    .admin-stat-grid,
    .admin-actions {
        grid-template-columns: 1fr;
    }

    .admin-welcome h1 {
        font-size: 24px;
    }

    .admin-welcome-icon {
        display: none;
    }
}
</style>

<div class="admin-dashboard">

    <!-- WELCOME -->

    <section class="admin-welcome">

        <div>
            <small>ROADRULES KZ · ADMINISTRATION</small>

            <h1>👋 Қош келдің, <?= e(user()['name']) ?>!</h1>

            <p>
                Әкімші басқару панеліне қош келдің.
                Платформаның жұмысын осы жерден бақылай аласың.
            </p>
        </div>

        <div class="admin-welcome-icon">🛡️</div>

    </section>


    <!-- STATISTICS -->

    <section>

        <div class="admin-section-title">
            <h2>📊 Негізгі көрсеткіштер</h2>
            <p>Платформаның жалпы статистикасы</p>
        </div>

        <div class="admin-stat-grid">

            <div class="admin-stat">
                <div class="admin-stat-top">
                    <span>Пайдаланушылар</span>
                    <span class="admin-stat-icon">👥</span>
                </div>
                <strong><?= number_format($u) ?></strong>
                <p>Тіркелген аккаунттар</p>
            </div>

            <div class="admin-stat">
                <div class="admin-stat-top">
                    <span>Тест нәтижелері</span>
                    <span class="admin-stat-icon">📝</span>
                </div>
                <strong><?= number_format($n) ?></strong>
                <p>Тапсырылған тесттер</p>
            </div>

            <div class="admin-stat">
                <div class="admin-stat-top">
                    <span>Орташа нәтиже</span>
                    <span class="admin-stat-icon">📈</span>
                </div>
                <strong><?= $avg ?>%</strong>
                <p>Барлық тест бойынша</p>
            </div>

            <div class="admin-stat">
                <div class="admin-stat-top">
                    <span>Сұрақтар</span>
                    <span class="admin-stat-icon">❓</span>
                </div>
                <strong><?= number_format($q) ?></strong>
                <p>Деректер базасындағы сұрақтар</p>
            </div>

        </div>

    </section>


    <!-- EXTRA STATISTIC -->

    <section class="admin-stat-grid">

        <div class="admin-stat">
            <div class="admin-stat-top">
                <span>🏆 Сәтті емтихандар</span>
            </div>
            <strong><?= number_format($passed) ?></strong>
            <p>40 сұрақтан кемінде 32 дұрыс жауап</p>
        </div>

        <div class="admin-stat">
            <div class="admin-stat-top">
                <span>📅 Бүгінгі тесттер</span>
            </div>
            <strong>
                <?php
                $today = (int)db()->query("
                    SELECT COUNT(*)
                    FROM test_results
                    WHERE DATE(created_at) = CURDATE()
                ")->fetchColumn();

                echo $today;
                ?>
            </strong>
            <p>Бүгін тапсырылған тест саны</p>
        </div>

    </section>


    <!-- CHARTS -->

    <section>

        <div class="admin-section-title">
            <h2>📈 Аналитика және графиктер</h2>
            <p>Пайдаланушылар белсенділігі мен тест нәтижелері</p>
        </div>

        <div class="admin-chart-grid">

            <div class="admin-chart-box">

                <h3>Соңғы 7 күндегі тест белсенділігі</h3>

                <div class="admin-chart-area">
                    <canvas id="dailyChart"></canvas>
                </div>

            </div>

            <div class="admin-chart-box">

                <h3>Санаттар бойынша тесттер</h3>

                <div class="admin-chart-area">
                    <canvas id="categoryChart"></canvas>
                </div>

            </div>

        </div>

    </section>


    <!-- MANAGEMENT -->

    <section>

        <div class="admin-section-title">
            <h2>⚙️ Басқару бөлімдері</h2>
            <p>Платформаның негізгі функциялары</p>
        </div>

        <div class="admin-actions">

            <a href="admin_questions.php" class="admin-action">
                <div class="admin-action-icon">❓</div>
                <h3>Сұрақтарды басқару</h3>
                <p>Сұрақ қосу, өңдеу және жою</p>
            </a>

            <a href="admin_users.php" class="admin-action">
                <div class="admin-action-icon">👥</div>
                <h3>Пайдаланушылар</h3>
                <p>Аккаунттар мен рөлдерді басқару</p>
            </a>

            <a href="admin_documents.php" class="admin-action">
                <div class="admin-action-icon">📚</div>
                <h3>Құжаттарды басқару</h3>
                <p>PDF файлдарды жүктеу және басқару</p>
            </a>

            <a href="admin_statistics.php" class="admin-action">
                <div class="admin-action-icon">📊</div>
                <h3>Статистика</h3>
                <p>Жалпы көрсеткіштерді қарау</p>
            </a>

            <a href="admin_analytics.php" class="admin-action">
                <div class="admin-action-icon">📈</div>
                <h3>Толық аналитика</h3>
                <p>Платформа деректерін талдау</p>
            </a>

            <a href="export.php" class="admin-action">
                <div class="admin-action-icon">📥</div>
                <h3>CSV / Power BI</h3>
                <p>Деректерді экспорттау</p>
            </a>

        </div>

    </section>


    <!-- RECENT RESULTS -->

    <section>

        <div class="admin-section-title">
            <h2>🕒 Соңғы тест нәтижелері</h2>
            <p>Пайдаланушылардың соңғы әрекеттері</p>
        </div>

        <div class="panel">

            <?php if ($recent): ?>

                <div class="admin-table-wrap">

                    <table class="admin-table">

                        <thead>
                            <tr>
                                <th>Пайдаланушы</th>
                                <th>Тест атауы</th>
                                <th>Нәтиже</th>
                                <th>Пайыз</th>
                                <th>Күні</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($recent as $r): ?>

                                <tr>

                                    <td>
                                        <b><?= e($r['name']) ?></b>
                                    </td>

                                    <td>
                                        <?= e($r['category_name']) ?>
                                    </td>

                                    <td>
                                        <?= (int)$r['score'] ?> /
                                        <?= (int)$r['total'] ?>
                                    </td>

                                    <td>
                                        <span class="admin-badge <?= (float)$r['percentage'] < 80 ? 'low' : '' ?>">
                                            <?= round((float)$r['percentage'], 1) ?>%
                                        </span>
                                    </td>

                                    <td>
                                        <?= date('d.m.Y H:i', strtotime($r['created_at'])) ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <p class="admin-empty">
                    Әзірге тест нәтижелері жоқ.
                </p>

            <?php endif; ?>

        </div>

    </section>

</div>


<!-- CHART.JS -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const dailyLabels = <?= json_encode($dailyLabels, JSON_UNESCAPED_UNICODE) ?>;
const dailyCounts = <?= json_encode($dailyCounts) ?>;

const categoryLabels = <?= json_encode($categoryLabels, JSON_UNESCAPED_UNICODE) ?>;
const categoryCounts = <?= json_encode($categoryCounts) ?>;

// Соңғы 7 күн графигі
new Chart(document.getElementById('dailyChart'), {
    type: 'line',

    data: {
        labels: dailyLabels,

        datasets: [{
            label: 'Тест саны',
            data: dailyCounts,
            borderWidth: 3,
            tension: 0.35,
            fill: true
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
            legend: {
                display: true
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


// Санаттар графигі
new Chart(document.getElementById('categoryChart'), {
    type: 'doughnut',

    data: {
        labels: categoryLabels,

        datasets: [{
            data: categoryCounts,
            borderWidth: 2
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>

<?php require 'includes/footer.php'; ?>