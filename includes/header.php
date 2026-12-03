<?php
require_once __DIR__ . '/../config.php';

$lang = $_SESSION['lang'] ?? 'KZ';

$labels = [
    'KZ' => [
        'home' => 'Басты бет',
        'tests' => 'Тесттер',
        'docs' => 'Материалдар',
        'results' => 'Нәтижелер',
        'profile' => 'Жеке кабинет',
        'leaderboard' => 'Рейтинг',
        'mistakes' => 'Қателермен жұмыс',
        'signs' => 'Жол белгілері',
        'intersection' => 'Интерактивті қиылыстар',
        'notifications' => 'Хабарландырулар',
        'achievements' => 'Жетістіктер',
        'duel' => 'Жүргізушілер дуэлі',
        'reaction' => 'Реакция тесті',
        'hazard' => 'Қауіпті жағдайлар',
        'admin_notifications' => 'Хабарландыру басқару',
        'admin' => 'Әкімші',
        'statistics' => 'Статистика',
        'analytics' => 'Аналитика',
        'questions' => 'Сұрақтарды басқару',
        'users' => 'Пайдаланушылар',
        'logout' => 'Шығу',
        'login' => 'Кіру'
    ],

    'RU' => [
        'home' => 'Главная',
        'tests' => 'Тесты',
        'docs' => 'Материалы',
        'results' => 'Результаты',
        'profile' => 'Личный кабинет',
        'leaderboard' => 'Рейтинг',
        'mistakes' => 'Работа над ошибками',
        'signs' => 'Дорожные знаки',
        'intersection' => 'Интерактивные перекрёстки',
        'notifications' => 'Уведомления',
        'achievements' => 'Достижения',
        'duel' => 'Водительская дуэль',
        'reaction' => 'Тест на реакцию',
        'hazard' => 'Опасные ситуации',
        'admin_notifications' => 'Управление уведомлениями',
        'admin' => 'Админ',
        'statistics' => 'Статистика',
        'analytics' => 'Аналитика',
        'questions' => 'Управление вопросами',
        'users' => 'Пользователи',
        'logout' => 'Выйти',
        'login' => 'Войти'
    ],

    'EN' => [
        'home' => 'Home',
        'tests' => 'Tests',
        'docs' => 'Materials',
        'results' => 'Results',
        'profile' => 'Profile',
        'leaderboard' => 'Leaderboard',
        'mistakes' => 'Mistake review',
        'signs' => 'Road signs',
        'intersection' => 'Interactive intersections',
        'notifications' => 'Notifications',
        'achievements' => 'Achievements',
        'duel' => 'Driver Duel',
        'reaction' => 'Reaction Test',
        'hazard' => 'Hazard Trainer',
        'admin_notifications' => 'Manage notifications',
        'admin' => 'Admin',
        'statistics' => 'Statistics',
        'analytics' => 'Analytics',
        'questions' => 'Manage questions',
        'users' => 'Users',
        'logout' => 'Log out',
        'login' => 'Login'
    ]
];

$t = $labels[$lang] ?? $labels['KZ'];
?>

<!DOCTYPE html>
<html lang="<?= strtolower(e($lang)) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>RoadRules KZ | Жол қозғалысы ережелері</title>

    <link rel="stylesheet" href="/RoadRulesKZ/assets/style.css?v=4">
    <script defer src="/RoadRulesKZ/assets/app.js?v=4"></script>
</head>

<body>

<aside class="sidebar">

    <a class="logo" href="/RoadRulesKZ/index.php">
        <b>R</b>
        <span>RoadRules <i>KZ</i></span>
    </a>

    <nav>

        <a href="/RoadRulesKZ/index.php">
            <?= $t['home'] ?>
        </a>

        <a href="/RoadRulesKZ/tests.php">
            <?= $t['tests'] ?>
        </a>

        <a href="/RoadRulesKZ/materials.php">
            <?= $t['docs'] ?>
        </a>

        <?php if (user()): ?>

            <a href="/RoadRulesKZ/results.php">
                <?= $t['results'] ?>
            </a>

            <a href="/RoadRulesKZ/profile.php">
                <?= $t['profile'] ?>
            </a>

            <a href="/RoadRulesKZ/leaderboard.php">
                <?= $t['leaderboard'] ?>
            </a>

        <?php endif; ?>

        <!-- Тек клиентке арналған бөлімдер -->
        <?php if (user() && user()['role'] === 'client'): ?>

            <a href="/RoadRulesKZ/mistakes.php">
                <?= $t['mistakes'] ?>
            </a>

            <a href="/RoadRulesKZ/signs.php">
                <?= $t['signs'] ?>
            </a>

            <a href="/RoadRulesKZ/intersection.php">
                <?= $t['intersection'] ?>
            </a>

            <a href="/RoadRulesKZ/notifications.php">
                <?= $t['notifications'] ?>
            </a>

            <a href="/RoadRulesKZ/achievements.php">
                <?= $t['achievements'] ?>
            </a>

            <a href="/RoadRulesKZ/duel.php">
                <?= $t['duel'] ?>
            </a>

            <a href="/RoadRulesKZ/reaction.php">
                <?= $t['reaction'] ?>
            </a>

            <a href="/RoadRulesKZ/hazard_trainer.php">
                <?= $t['hazard'] ?>
            </a>

        <?php endif; ?>

        <!-- Тек админге арналған бөлімдер -->
        <?php if (user() && user()['role'] === 'admin'): ?>

            <div class="sidebar-label">ADMIN PANEL</div>

            <a href="/RoadRulesKZ/admin.php">
                <?= $t['admin'] ?>
            </a>

            <a href="/RoadRulesKZ/admin_statistics.php">
                <?= $t['statistics'] ?>
            </a>

            <a href="/RoadRulesKZ/admin_analytics.php">
                <?= $t['analytics'] ?>
            </a>

            <a href="/RoadRulesKZ/admin_questions.php">
                <?= $t['questions'] ?>
            </a>

            <a href="/RoadRulesKZ/admin_users.php">
                <?= $t['users'] ?>
            </a>

            <a href="/RoadRulesKZ/admin_notifications.php">
                <?= $t['admin_notifications'] ?>
            </a>

        <?php endif; ?>

    </nav>

    <div class="sidefoot">

        <div class="user-avatar">
            <?= user()
                ? mb_strtoupper(mb_substr(user()['name'], 0, 1))
                : 'R' ?>
        </div>

        <div>
            <b>
                <?= user() ? e(user()['name']) : 'RoadRules KZ' ?>
            </b>

            <small>
                <?= user() ? e(user()['role']) : 'Learn safely' ?>
            </small>
        </div>

    </div>

</aside>

<main>

<header class="top">

    <a class="mobilelogo" href="/RoadRulesKZ/index.php">
        RoadRules <i>KZ</i>
    </a>

    <div class="top-right">

        <form action="/RoadRulesKZ/language.php" method="POST" class="inline">

            <input
                type="hidden"
                name="csrf"
                value="<?= e(csrf()) ?>"
            >

            <select name="lang" onchange="this.form.submit()">

                <option value="KZ" <?= $lang === 'KZ' ? 'selected' : '' ?>>
                    KZ
                </option>

                <option value="RU" <?= $lang === 'RU' ? 'selected' : '' ?>>
                    RU
                </option>

                <option value="EN" <?= $lang === 'EN' ? 'selected' : '' ?>>
                    EN
                </option>

            </select>

        </form>

        <?php if (user()): ?>

            <span class="top-user">
                <?= e(user()['name']) ?>
            </span>

            <a class="logout-link" href="/RoadRulesKZ/logout.php">
                <?= $t['logout'] ?>
            </a>

        <?php else: ?>

            <a class="btn" href="/RoadRulesKZ/login.php">
                <?= $t['login'] ?>
            </a>

        <?php endif; ?>

    </div>

</header>

<div class="content">