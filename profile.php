<?php
require 'config.php';

// Авторизация
login_required();

$userId = (int)user()['id'];
$isClient = user()['role'] === 'client';

// Жеке ақпарат
$stmt = db()->prepare("
    SELECT name, email, created_at
    FROM users
    WHERE id = ?
");
$stmt->execute([$userId]);
$profile = $stmt->fetch();

// Тест статистикасы
$stmt = db()->prepare("
    SELECT
        COUNT(*) AS total_tests,
        COALESCE(AVG(percentage), 0) AS average_score,
        COALESCE(MAX(percentage), 0) AS best_score
    FROM test_results
    WHERE user_id = ?
");
$stmt->execute([$userId]);
$stats = $stmt->fetch();

// Қателер санын тек клиент үшін есептеу
$mistakeCount = 0;

if ($isClient) {
    $stmt = db()->prepare("
        SELECT COUNT(*)
        FROM user_mistakes
        WHERE user_id = ?
    ");
    $stmt->execute([$userId]);
    $mistakeCount = (int)$stmt->fetchColumn();
}

// Соңғы тест нәтижелері
$stmt = db()->prepare("
    SELECT
        category_name,
        score,
        total,
        percentage,
        created_at
    FROM test_results
    WHERE user_id = ?
    ORDER BY created_at DESC
    LIMIT 10
");
$stmt->execute([$userId]);
$results = $stmt->fetchAll();

$lastTest = $results[0] ?? null;

require 'includes/header.php';
?>

<style>
.profile-page {
    display: flex;
    flex-direction: column;
    gap: 25px;
}

.profile-welcome {
    background: linear-gradient(120deg, #104c66, #176b87);
    padding: 30px;
    border-radius: 18px;
    color: white;
}

.profile-welcome small {
    color: #b5e9f5;
    letter-spacing: 2px;
}

.profile-welcome h1 {
    color: white;
    margin: 12px 0;
}

.profile-welcome p {
    color: #d5edf5;
    margin: 0;
}

.profile-stats {
    display: grid;
    grid-template-columns: repeat(<?= $isClient ? 4 : 3 ?>, 1fr);
    gap: 16px;
}

.profile-stat {
    background: white;
    padding: 22px;
    border-radius: 16px;
    border: 1px solid #e5edf2;
}

.profile-stat span {
    color: #8294a3;
    font-size: 14px;
}

.profile-stat strong {
    display: block;
    color: #176b87;
    font-size: 29px;
    margin-top: 12px;
}

.profile-card {
    background: white;
    padding: 25px;
    border-radius: 17px;
    border: 1px solid #e5edf2;
}

.profile-card h2 {
    color: #172f40;
    margin-top: 0;
}

.profile-info {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.profile-info div {
    padding: 15px;
    background: #f5f8fa;
    border-radius: 10px;
}

.profile-info small {
    display: block;
    color: #8294a3;
    margin-bottom: 7px;
}

.profile-info b {
    color: #172f40;
}

.profile-actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.profile-actions a {
    text-decoration: none;
}

.profile-table-wrap {
    overflow-x: auto;
}

.profile-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
}

.profile-table th,
.profile-table td {
    padding: 14px 12px;
    border-bottom: 1px solid #e5edf2;
    text-align: left;
}

.profile-table th {
    color: #8294a3;
    font-size: 13px;
}

.profile-table td {
    color: #30495a;
    font-size: 14px;
}

.mistake-card-link {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    background: #fff8f5;
    border: 1px solid #ffe4da;
    padding: 20px;
    border-radius: 14px;
}

.mistake-card-link h3 {
    color: #b94d3e;
    margin: 0 0 7px;
}

.mistake-card-link p {
    color: #8294a3;
    margin: 0;
}

@media(max-width:850px) {
    .profile-stats {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width:550px) {
    .profile-stats,
    .profile-info {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="profile-page">

    <!-- WELCOME -->
    <section class="profile-welcome">

        <small>PERSONAL ACCOUNT · ROADRULES KZ</small>

        <h1>
            👋 Қош келдің, <?= e($profile['name'] ?? 'Пайдаланушы') ?>!
        </h1>

        <p>
            Жеке кабинетіңде оқу үлгеріміңді және тест нәтижелеріңді бақылай аласың.
        </p>

    </section>

    <!-- PERSONAL INFORMATION -->
    <section class="profile-card">

        <h2>👤 Жеке ақпарат</h2>

        <div class="profile-info">

            <div>
                <small>Аты-жөні</small>
                <b><?= e($profile['name'] ?? '') ?></b>
            </div>

            <div>
                <small>Email</small>
                <b><?= e($profile['email'] ?? '') ?></b>
            </div>

            <div>
                <small>Аккаунт ашылған күн</small>
                <b>
                    <?= !empty($profile['created_at'])
                        ? date('d.m.Y', strtotime($profile['created_at']))
                        : '-' ?>
                </b>
            </div>

            <div>
                <small>Аккаунт мәртебесі</small>
                <b style="color:#269b75;">● Белсенді</b>
            </div>

        </div>

    </section>

    <!-- STATISTICS -->
    <section>

        <h2>📊 Тест статистикасы</h2>

        <div class="profile-stats">

            <div class="profile-stat">
                <span>📝 Тапсырылған тесттер</span>
                <strong><?= (int)$stats['total_tests'] ?></strong>
            </div>

            <div class="profile-stat">
                <span>📈 Орташа нәтиже</span>
                <strong><?= round((float)$stats['average_score'], 1) ?>%</strong>
            </div>

            <div class="profile-stat">
                <span>🏆 Ең жоғары нәтиже</span>
                <strong><?= round((float)$stats['best_score'], 1) ?>%</strong>
            </div>

            <?php if ($isClient): ?>
                <div class="profile-stat">
                    <span>❌ Қате сұрақтар</span>
                    <strong><?= $mistakeCount ?></strong>
                </div>
            <?php endif; ?>

        </div>

    </section>

    <!-- MISTAKES: CLIENT ONLY -->
    <?php if ($isClient): ?>

        <section class="mistake-card-link">

            <div>
                <h3>❌ Қателермен жұмыс</h3>

                <p>
                    Сенде <?= $mistakeCount ?> сақталған қате сұрақ бар.
                    Оларды қайталап, біліміңді жақсарт.
                </p>
            </div>

            <a href="mistakes.php" class="btn">
                Қателерді қарау →
            </a>

        </section>

    <?php endif; ?>

    <!-- LAST TEST -->
    <section class="profile-card">

        <h2>🕒 Соңғы тапсырылған тест</h2>

        <?php if ($lastTest): ?>

            <h3><?= e($lastTest['category_name']) ?></h3>

            <p>
                <b>Нәтиже:</b>
                <?= (int)$lastTest['score'] ?> /
                <?= (int)$lastTest['total'] ?>
            </p>

            <p>
                <b>Пайыз:</b>
                <?= round((float)$lastTest['percentage'], 1) ?>%
            </p>

            <p>
                <b>Тапсырған күні:</b>
                <?= date('d.m.Y H:i', strtotime($lastTest['created_at'])) ?>
            </p>

        <?php else: ?>

            <p>Әзірге тест тапсырған жоқсың.</p>

        <?php endif; ?>

    </section>

    <!-- TEST HISTORY -->
    <section class="profile-card">

        <h2>📚 Соңғы тест нәтижелері</h2>

        <?php if ($results): ?>

            <div class="profile-table-wrap">

                <table class="profile-table">

                    <thead>
                        <tr>
                            <th>№</th>
                            <th>Тест атауы</th>
                            <th>Нәтиже</th>
                            <th>Пайыз</th>
                            <th>Күні</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($results as $index => $result): ?>

                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td><?= e($result['category_name']) ?></td>

                                <td>
                                    <?= (int)$result['score'] ?> /
                                    <?= (int)$result['total'] ?>
                                </td>

                                <td>
                                    <b style="color:<?= $result['percentage'] >= 80 ? '#269b75' : '#dc5555' ?>">
                                        <?= round((float)$result['percentage'], 1) ?>%
                                    </b>
                                </td>

                                <td>
                                    <?= date('d.m.Y', strtotime($result['created_at'])) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <p>Әзірге тест нәтижелері жоқ.</p>

        <?php endif; ?>

    </section>

    <!-- ACTION BUTTONS -->
    <div class="profile-actions">

        <a href="tests.php" class="btn">
            📝 Тест тапсыру
        </a>

        <a href="results.php" class="btn">
            📊 Барлық нәтижелер
        </a>

        <a href="leaderboard.php" class="btn">
            🏆 Рейтинг
        </a>

        <a href="edit_profile.php" class="btn ghost">
            ⚙️ Жеке ақпаратты өңдеу
        </a>

    </div>

</div>

<?php require 'includes/footer.php'; ?>