<?php
require 'config.php';

// Статистика
$totalQuestions = (int)db()->query(
    "SELECT COUNT(*) FROM questions"
)->fetchColumn();

$totalCategories = (int)db()->query(
    "SELECT COUNT(*) FROM categories"
)->fetchColumn();

$totalUsers = (int)db()->query(
    "SELECT COUNT(*) FROM users WHERE role = 'client'"
)->fetchColumn();

$totalTests = (int)db()->query(
    "SELECT COUNT(*) FROM test_results"
)->fetchColumn();

// Категориялар
$categories = db()->query("
    SELECT
        c.id,
        c.name_kz,
        c.description,
        COUNT(q.id) AS question_count
    FROM categories c
    LEFT JOIN questions q ON q.category_id = c.id
    GROUP BY c.id, c.name_kz, c.description
    ORDER BY c.id
")->fetchAll();

// Соңғы нәтижелер
$recentResults = db()->query("
    SELECT
        u.name,
        r.category_name,
        r.percentage,
        r.created_at
    FROM test_results r
    JOIN users u ON u.id = r.user_id
    ORDER BY r.created_at DESC
    LIMIT 5
")->fetchAll();

$icons = ['🚦', '🚗', '🚥', '⚡', '🅿️', '↪️'];

require 'includes/header.php';
?>

<!-- HERO SECTION -->

<section class="hero">

    <div class="hero-content">

        <small>ROADRULES KZ · SMART LEARNING PLATFORM</small>

        <h1>
            Жол ережесін үйрен.<br>
            <em>Сенімді емтихан тапсыр.</em>
        </h1>

        <p>
            Қазақстан Республикасының жол қозғалысы ережелерін
            меңгеріп, теориялық біліміңді тексер.
            Емтиханға дайындықты бүгін баста!
        </p>

        <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:25px;">

            <a href="tests.php" class="btn">
                📝 Тестті бастау →
            </a>

            <a href="materials.php" class="btn ghost">
                📚 Материалдарды оқу
            </a>

        </div>

    </div>

    <div class="hero-art">

        <span>🚦</span>

        <h3>ROADRULES KZ</h3>

        <p>
            Бір қадам алға.<br>
            Қауіпсіз жолға бірге!
        </p>

        <div style="
            margin-top:20px;
            background:rgba(255,255,255,.15);
            padding:13px;
            border-radius:12px;
        ">
            <b>240+</b>
            <small style="display:block;color:white;">
                Тест сұрақтары
            </small>
        </div>

    </div>

</section>


<!-- STATISTICS -->

<div class="heading">

    <small>PLATFORM OVERVIEW</small>

    <h2>📊 Платформа статистикасы</h2>

    <p>RoadRules KZ жүйесінің қазіргі көрсеткіштері.</p>

</div>

<section class="stats">

    <div>
        <strong><?= number_format($totalQuestions) ?></strong>
        Тест сұрақтары
    </div>

    <div>
        <strong><?= number_format($totalCategories) ?></strong>
        Тест санаттары
    </div>

    <div>
        <strong><?= number_format($totalUsers) ?></strong>
        Пайдаланушылар
    </div>

    <div>
        <strong><?= number_format($totalTests) ?></strong>
        Тапсырылған тесттер
    </div>

</section>


<!-- TEST CATEGORIES -->

<div class="heading">

    <small>LEARNING CATEGORIES</small>

    <h2>📚 Тест санаттары</h2>

    <p>Өзіңе қажетті тақырыпты таңдап, дайындықты баста.</p>

</div>

<section class="cards">

    <?php foreach ($categories as $index => $category): ?>

        <a href="tests.php?category=<?= (int)$category['id'] ?>">

            <b>
                <?= $icons[$index % count($icons)] ?>
            </b>

            <h3>
                <?= e($category['name_kz']) ?>
            </h3>

            <p>
                <?= e($category['description'] ?: 'Осы тақырып бойынша білімінді тексер.') ?>
            </p>

            <span>
                <?= (int)$category['question_count'] ?> сұрақ →
            </span>

        </a>

    <?php endforeach; ?>

</section>


<!-- EXAM SECTION -->

<div class="panel" style="
    margin-top:35px;
    background:linear-gradient(110deg,#104c66,#176b87);
    color:white;
    padding:35px;
">

    <small style="color:#b5e9f5;letter-spacing:2px;">
        FULL EXAMINATION
    </small>

    <h2 style="font-size:25px;color:white;">
        🏆 Өзіңді толық емтиханда сына!
    </h2>

    <p style="color:#d3e8ef;line-height:1.8;">
        40 сұрақ, уақыт шектеуі және нақты нәтиже.
        Біліміңді тексеріп, сертификат алуға мүмкіндікке ие бол.
    </p>

    <a href="tests.php?exam=1" class="btn" style="
        background:white;
        color:#176b87;
        margin-top:12px;
    ">
        Толық емтиханды бастау →
    </a>

</div>


<!-- ADVANTAGES -->

<div class="heading">

    <small>WHY ROADRULES KZ</small>

    <h2>Неліктен біздің платформаны таңдау керек?</h2>

</div>

<section class="cards">

    <a href="tests.php">

        <b>🎯</b>

        <h3>Тиімді дайындық</h3>

        <p>
            Әртүрлі тақырыптар бойынша тест тапсырып,
            жол ережелерін меңгер.
        </p>

    </a>

    <a href="profile.php">

        <b>📈</b>

        <h3>Нәтижені бақылау</h3>

        <p>
            Жеке кабинеттен тест нәтижелеріңді,
            орташа баллыңды және жетістіктеріңді көр.
        </p>

    </a>

    <a href="leaderboard.php">

        <b>🏆</b>

        <h3>Басқалармен жарыс</h3>

        <p>
            Рейтингке қатысып, басқа пайдаланушылармен
            өз нәтижеңді салыстыр.
        </p>

    </a>

</section>


<!-- RECENT RESULTS -->

<div class="heading">

    <small>RECENT ACTIVITY</small>

    <h2>📋 Соңғы тапсырылған тесттер</h2>

</div>

<div class="panel">

    <?php if ($recentResults): ?>

        <div style="overflow-x:auto;">

            <table>

                <thead>
                    <tr>
                        <th>Пайдаланушы</th>
                        <th>Тест атауы</th>
                        <th>Нәтиже</th>
                        <th>Күні</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($recentResults as $result): ?>

                        <tr>

                            <td><?= e($result['name']) ?></td>

                            <td><?= e($result['category_name']) ?></td>

                            <td>
                                <b style="color:<?= $result['percentage'] >= 80 ? '#269b75' : '#dc6262' ?>;">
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

        <p>Әзірге тапсырылған тесттер жоқ.</p>

    <?php endif; ?>

</div>


<!-- FINAL CTA -->

<div class="heading" style="text-align:center;margin:55px 0;">

    <h2>Дайындықты дәл қазір баста!</h2>

    <p>
        Жол ережелерін білу — қауіпсіз қозғалыстың негізі.
    </p>

    <a href="tests.php" class="btn" style="margin-top:15px;">
        Тесттерге өту →
    </a>

</div>

<?php require 'includes/footer.php'; ?>