<?php
require 'config.php';

// Тек әкімшіге рұқсат
if (!user() || user()['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// Жалпы статистика
$totalUsers = db()->query("
    SELECT COUNT(*) FROM users
    WHERE role = 'client'
")->fetchColumn();

$totalTests = db()->query("
    SELECT COUNT(*) FROM test_results
")->fetchColumn();

$averageScore = db()->query("
    SELECT ROUND(AVG(percentage), 1)
    FROM test_results
")->fetchColumn();

$passedExams = db()->query("
    SELECT COUNT(*)
    FROM test_results
    WHERE category_name = 'Толық емтихан'
    AND score >= 32
    AND total = 40
")->fetchColumn();

// Соңғы нәтижелер
$recentResults = db()->query("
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
    LIMIT 10
")->fetchAll();

require 'includes/header.php';
?>

<div class="heading">
    <small>ADMIN DASHBOARD</small>
    <h1>Әкімші статистикасы</h1>
    <p>RoadRules KZ платформасының жалпы көрсеткіштері.</p>
</div>

<div class="cards">

    <div class="panel">
        <h3>👥 Пайдаланушылар</h3>
        <h1><?= (int)$totalUsers ?></h1>
        <p>Тіркелген клиенттер</p>
    </div>

    <div class="panel">
        <h3>📝 Тесттер</h3>
        <h1><?= (int)$totalTests ?></h1>
        <p>Жалпы тапсырылған тест</p>
    </div>

    <div class="panel">
        <h3> Орташа нәтиже</h3>
        <h1><?= number_format((float)$averageScore, 1) ?>%</h1>
        <p>Барлық тест бойынша</p>
    </div>

    <div class="panel">
        <h3> Өткен емтихандар</h3>
        <h1><?= (int)$passedExams ?></h1>
        <p>32/40 немесе одан жоғары</p>
    </div>

</div>

<div class="panel" style="margin-top:25px;">

    <h2>Соңғы тапсырылған тесттер</h2>

    <?php if (!$recentResults): ?>

        <p>Әзірге тест нәтижелері жоқ.</p>

    <?php else: ?>

        <div style="overflow-x:auto;">

            <table style="width:100%;border-collapse:collapse;">

                <thead>
                    <tr>
                        <th>Пайдаланушы</th>
                        <th>Тест</th>
                        <th>Балл</th>
                        <th>Нәтиже</th>
                        <th>Күні</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($recentResults as $r): ?>

                        <tr style="border-top:1px solid #eee;">

                            <td style="padding:12px;">
                                <?= e($r['name']) ?>
                            </td>

                            <td style="padding:12px;">
                                <?= e($r['category_name']) ?>
                            </td>

                            <td style="padding:12px;">
                                <?= (int)$r['score'] ?>/<?= (int)$r['total'] ?>
                            </td>

                            <td style="padding:12px;">
                                <b><?= number_format((float)$r['percentage'], 1) ?>%</b>
                            </td>

                            <td style="padding:12px;">
                                <?= e($r['created_at']) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</div>

<?php require 'includes/footer.php'; ?>