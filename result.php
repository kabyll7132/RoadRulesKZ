<?php
require 'config.php';

if (!user()) {
    header('Location: login.php');
    exit;
}

$r = $_SESSION['last'] ?? null;

require 'includes/header.php';

if (!$r) {
    echo '<div class="banner">Нәтиже табылмады.</div>';
    require 'includes/footer.php';
    exit;
}

$score = (int)$r['score'];
$total = (int)$r['total'];
$pct = (float)$r['pct'];

$wrong = $total - $score;

$isExam = !empty($r['is_exam']);

$passed = $r['passed'] ?? (
    $isExam
        ? ($score >= 32 && $total == 40)
        : ($pct >= 80)
);
?>

<div class="result">

    <small>TEST COMPLETED</small>

    <div class="score">
        <?= $pct ?>%
    </div>

    <?php if ($passed): ?>

        <h1>Құттықтаймыз! Тесттен өттің! 🎉</h1>

        <p style="color:green;font-weight:bold;">
            ✓ Тест сәтті аяқталды
        </p>

    <?php else: ?>

        <h1>Тест аяқталды</h1>

        <p style="color:#dc5555;font-weight:bold;">
            ✗ Өту баллы жеткіліксіз
        </p>

    <?php endif; ?>

    <p>
        Дұрыс жауап:
        <b><?= $score ?> / <?= $total ?></b>
    </p>

    <p>
        Қате жауап:
        <b><?= $wrong ?></b>
    </p>

    <p>
        Пайыздық нәтиже:
        <b><?= $pct ?>%</b>
    </p>

    <a class="btn" href="tests.php">
        Тағы тест тапсыру →
    </a>

    <a href="results.php">
        Нәтижелер тарихы
    </a>

    <?php if ($isExam && $passed): ?>

        <div style="margin-top:25px;">
            <a class="btn" href="certificate.php">
                🏆 Сертификат алу
            </a>
        </div>

    <?php endif; ?>

</div>

<div class="panel">

    <h2>Жауаптарды талдау</h2>

    <?php foreach ($r['detail'] as $i => $d): ?>

        <div style="
            padding:15px;
            margin-bottom:12px;
            border:1px solid #e5e9ed;
            border-radius:12px;
        ">

            <h3>
                <?= $i + 1 ?>. <?= e($d['q']) ?>
            </h3>

            <?php if ($d['ok']): ?>

                <p style="color:green;">
                    ✓ Дұрыс жауап
                </p>

            <?php else: ?>

                <p style="color:#dc5555;">
                    ✗ Қате жауап
                </p>

            <?php endif; ?>

            <p>
                Сенің жауабың:
                <b><?= e($d['a']) ?></b>
            </p>

            <p>
                Дұрыс жауап:
                <b style="color:green;">
                    <?= e($d['c']) ?>
                </b>
            </p>

        </div>

    <?php endforeach; ?>

</div>

<?php require 'includes/footer.php'; ?>