    <?php
    require 'config.php';

    if (!user()) {
        header('Location: login.php');
        exit;
    }

    // Емтихан режимін анықтау
    $exam = isset($_GET['exam']) && $_GET['exam'] == '1';

    if ($exam) {

        // Барлық санаттан 40 сұрақ
        $qs = db()->query("
            SELECT *
            FROM questions
            ORDER BY RAND()
            LIMIT 40
        ")->fetchAll();

        $title = 'Толық емтихан';

    } else {

        // Таңдалған санат
        $id = (int)($_GET['category'] ?? 0);

        $s = db()->prepare("
            SELECT *
            FROM questions
            WHERE category_id = ?
            ORDER BY RAND()
            LIMIT 40
        ");

        $s->execute([$id]);
        $qs = $s->fetchAll();

        // Санат атауы
        $c = db()->prepare("
            SELECT name_kz
            FROM categories
            WHERE id = ?
        ");

        $c->execute([$id]);
        $title = $c->fetchColumn() ?: 'Тақырыптық тест';
    }

    require 'includes/header.php';

    // Сұрақ болмаса
    if (!$qs) {
        echo '<div class="banner">Бұл санатта сұрақ жоқ.</div>';
        require 'includes/footer.php';
        exit;
    }
    ?>

    <div class="quiztop">

        <div>
            <small>EXAMINATION</small>

            <h1><?= e($title) ?></h1>

            <p>Сұрақ саны: <?= count($qs) ?></p>
        </div>

        <div class="timer">
            Қалған уақыт

            <strong id="timer">
                <?= $exam ? '40:00' : '30:00' ?>
            </strong>
        </div>

    </div>

    <form id="quiz" action="submit_test.php" method="post">

        <input type="hidden" name="csrf" value="<?= csrf() ?>">

        <input
            type="hidden"
            name="title"
            value="<?= e($title) ?>"
        >

        <div class="meter">

            <span id="step">
                1 / <?= count($qs) ?>
            </span>

            <div class="bar">
                <i id="fill"></i>
            </div>

        </div>

        <?php foreach ($qs as $i => $q): ?>

            <article
                class="question"
                style="<?= $i === 0 ? 'display:block' : 'display:none' ?>"
                data-i="<?= $i ?>"
            >

                <!-- Сұрақтың ID нөмірі -->
                <input
                    type="hidden"
                    name="question_ids[]"
                    value="<?= (int)$q['id'] ?>"
                >

                <small>СҰРАҚ <?= $i + 1 ?></small>

                <h2>
                    <?= e($q['question_text']) ?>
                </h2>

                <?php
                foreach ([
                    'A' => 'a',
                    'B' => 'b',
                    'C' => 'c',
                    'D' => 'd'
                ] as $letter => $col):

                    if (empty($q['option_' . $col])) {
                        continue;
                    }
                ?>

                    <label class="answer">

                        <input
                            type="radio"
                            name="answers[<?= (int)$q['id'] ?>]"
                            value="<?= $letter ?>"
                        >

                        <b><?= $letter ?></b>

                        <?= e($q['option_' . $col]) ?>

                    </label>

                <?php endforeach; ?>

                <div class="qnav">

                    <?php if ($i > 0): ?>

                        <button
                            type="button"
                            class="btn ghost prev"
                        >
                            ← Артқа
                        </button>

                    <?php else: ?>

                        <span></span>

                    <?php endif; ?>

                    <?php if ($i < count($qs) - 1): ?>

                        <button
                            type="button"
                            class="btn next"
                        >
                            Келесі →
                        </button>

                    <?php else: ?>

                        <button
                            type="submit"
                            class="btn"
                        >
                            Аяқтау
                        </button>

                    <?php endif; ?>

                </div>

            </article>

        <?php endforeach; ?>

    </form>

    <script>
        window.quizN = <?= count($qs) ?>;
        window.quizTime = <?= $exam ? 2400 : 1800 ?>;
    </script>

    <?php require 'includes/footer.php'; ?>
