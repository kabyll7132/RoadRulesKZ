<?php
require_once __DIR__ . '/config.php';

if (!user()) {
    header('Location: login.php');
    exit;
}

$stmt = db()->prepare("
    SELECT *
    FROM test_results
    WHERE user_id = ?
      AND category_name = 'Толық емтихан'
      AND score >= 32
      AND total = 40
    ORDER BY created_at DESC
    LIMIT 1
");

$stmt->execute([user()['id']]);
$result = $stmt->fetch();

require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="max-width: 900px; margin: 30px auto;">

<?php if (!$result): ?>

    <div class="banner">
        <h2>Сертификат әлі қолжетімді емес</h2>
        <p>Сертификат алу үшін толық емтиханнан 40 сұрақтың кемінде 32-сіне дұрыс жауап беру керек.</p>
        <a href="tests.php" class="btn">Тест тапсыру</a>
    </div>

<?php else: ?>

    <div id="certificate" style="
        background: #fff;
        border: 8px double #0c6460;
        padding: 50px 35px;
        text-align: center;
        border-radius: 12px;
        color: #193b3a;
    ">

        <h1 style="font-size: 38px; color: #0c6460;">
            ROAD RULES KZ
        </h1>

        <h2 style="font-size: 30px; margin-top: 35px;">
            СЕРТИФИКАТ
        </h2>

        <p style="font-size: 18px; margin-top: 25px;">
            Осы сертификат
        </p>

        <h2 style="font-size: 32px; margin: 20px 0;">
            <?= htmlspecialchars(user()['name']) ?>
        </h2>

        <p style="font-size: 18px; line-height: 1.7;">
            Қазақстан Республикасының жол қозғалысы ережелері
            бойынша толық емтиханды сәтті тапсырғанын растайды.
        </p>

        <div style="
            display: flex;
            justify-content: space-around;
            margin-top: 40px;
            flex-wrap: wrap;
            gap: 20px;
        ">

            <div>
                <h3>Нәтиже</h3>
                <p style="font-size: 24px;">
                    <?= (int)$result['score'] ?> / <?= (int)$result['total'] ?>
                </p>
            </div>

            <div>
                <h3>Пайыз</h3>
                <p style="font-size: 24px;">
                    <?= round((float)$result['percentage']) ?>%
                </p>
            </div>

            <div>
                <h3>Күні</h3>
                <p style="font-size: 18px;">
                    <?= date('d.m.Y', strtotime($result['created_at'])) ?>
                </p>
            </div>

        </div>

        <h3 style="margin-top: 45px; color: #0c6460;">
            ROAD RULES KZ
        </h3>

        <p>Жол ережелерін білу — қауіпсіз қозғалыстың негізі!</p>

    </div>

    <div style="text-align: center; margin-top: 25px;">
        <button class="btn" onclick="window.print()">
            🖨️ Сертификатты PDF ретінде сақтау
        </button>

        <a href="tests.php" class="btn">
            Тесттерге оралу
        </a>
    </div>

<?php endif; ?>

</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }

    #certificate,
    #certificate * {
        visibility: visible;
    }

    #certificate {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        box-sizing: border-box;
    }

    button, a {
        display: none !important;
    }
}
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>