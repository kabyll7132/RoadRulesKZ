
<?php
require 'config.php';

if (!user()) {
    header('Location:login.php');
    exit;
}

require 'includes/header.php';

$cats = db()->query("
    SELECT
        c.*,
        COUNT(q.id) AS question_count
    FROM categories c
    LEFT JOIN questions q ON q.category_id = c.id
    GROUP BY c.id
    ORDER BY c.id
")->fetchAll();
?>

<div class="heading">

    <small>PRACTICE CENTER</small>

    <h1>Тест санаттары</h1>

    <p>Тақырыпты таңда да, біліміңді тексер.</p>

</div>

<section class="cards">

    <?php foreach ($cats as $c): ?>

        <a href="take_test.php?category=<?= (int)$c['id'] ?>">

            <b>✦</b>

            <h3><?= e($c['name_kz']) ?></h3>

            <p><?= e($c['description']) ?></p>

            <p>
                Базадағы сұрақтар:
                <?= (int)$c['question_count'] ?>
            </p>

            <strong>40 сұрақ · 30 минут</strong>

            <span>Тестті бастау →</span>

        </a>

    <?php endforeach; ?>

</section>

<section class="banner">

    <div>

        <h2>Толық емтихан</h2>

        <p>
            40 сұрақ, 40 минут, автоматты нәтиже.
        </p>

        <p>
            Өту үшін кемінде 32 дұрыс жауап қажет.
        </p>

    </div>

    <a class="btn" href="take_test.php?exam=1">
        Бастау →
    </a>

</section>

<?php require 'includes/footer.php'; ?>
