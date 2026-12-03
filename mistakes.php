<?php
require 'config.php';

// Авторизация
login_required();

// Бұл бөлім тек клиенттерге арналған
if (user()['role'] !== 'client') {
    http_response_code(403);
    exit('Бұл бөлім тек клиенттерге арналған!');
}

// CSRF тексеру
check_csrf();

$userId = (int)user()['id'];
$message = '';
$error = '';


// Қателерді қайта тапсыру
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['retry_submit'])) {

    $ids = array_map('intval', $_POST['question_ids'] ?? []);
    $ids = array_values(array_unique(array_filter($ids)));

    if (!$ids) {
        $error = 'Қайта тапсыратын сұрақтар табылмады.';
    } else {

        $in = implode(',', array_fill(0, count($ids), '?'));

        // Тек осы пайдаланушының қате сұрақтарын аламыз
        $stmt = db()->prepare("
            SELECT q.*
            FROM questions q
            INNER JOIN user_mistakes m ON m.question_id = q.id
            WHERE m.user_id = ?
            AND q.id IN ($in)
        ");

        $stmt->execute(array_merge([$userId], $ids));
        $questions = $stmt->fetchAll();

        $answers = $_POST['answers'] ?? [];

        $score = 0;
        $total = count($questions);
        $detail = [];

        foreach ($questions as $q) {

            $id = (int)$q['id'];

            $answer = $answers[$id] ?? '-';

            if (!in_array($answer, ['A', 'B', 'C', 'D'], true)) {
                $answer = '-';
            }

            $correct = $q['correct_option'];
            $ok = ($answer === $correct);

            if ($ok) {
                $score++;

                // Дұрыс жауап болса, қатені өшіру
                $stmt = db()->prepare("
                    DELETE FROM user_mistakes
                    WHERE user_id = ? AND question_id = ?
                ");

                $stmt->execute([$userId, $id]);

            } else {

                // Қате жауап болса, тізімде қалдыру
                $stmt = db()->prepare("
                    UPDATE user_mistakes
                    SET selected_option = ?,
                        created_at = CURRENT_TIMESTAMP
                    WHERE user_id = ? AND question_id = ?
                ");

                $stmt->execute([$answer, $userId, $id]);
            }

            $detail[] = [
                'q' => $q['question_text'],
                'a' => $answer,
                'c' => $correct,
                'ok' => $ok
            ];
        }

        if ($total > 0) {

            $pct = round(100 * $score / $total);

            // Қайта тапсыру нәтижесін сақтау
            $stmt = db()->prepare("
                INSERT INTO test_results
                (user_id, category_name, score, total, percentage)
                VALUES (?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $userId,
                'Қателермен жұмыс',
                $score,
                $total,
                $pct
            ]);

            $_SESSION['last'] = [
                'score' => $score,
                'total' => $total,
                'pct' => $pct,
                'passed' => $pct >= 80,
                'is_exam' => false,
                'detail' => $detail
            ];

            header('Location: result.php');
            exit;
        }

        $message = 'Қайта тапсыратын сұрақтар қалмады!';
    }
}


// Пайдаланушының қате сұрақтарын алу
$stmt = db()->prepare("
    SELECT
        m.id AS mistake_id,
        m.selected_option,
        m.created_at AS mistake_date,
        q.*
    FROM user_mistakes m
    INNER JOIN questions q ON q.id = m.question_id
    WHERE m.user_id = ?
    ORDER BY m.created_at DESC
");

$stmt->execute([$userId]);
$mistakes = $stmt->fetchAll();

$totalMistakes = count($mistakes);


// Жауап нұсқаларын дайындау
$options = [
    'A' => 'option_a',
    'B' => 'option_b',
    'C' => 'option_c',
    'D' => 'option_d'
];

require 'includes/header.php';
?>

<style>
.mistake-header {
    background: linear-gradient(120deg, #104c66, #176b87);
    padding: 30px;
    border-radius: 18px;
    color: white;
    margin-bottom: 25px;
}

.mistake-header h1 {
    color: white;
    margin: 12px 0;
}

.mistake-header p {
    color: #d5edf5;
    margin: 0;
}

.mistake-count {
    display: inline-block;
    background: rgba(255,255,255,.15);
    padding: 10px 16px;
    border-radius: 10px;
    margin-top: 18px;
}

.mistake-summary {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    margin-bottom: 25px;
}

.mistake-summary div {
    background: white;
    padding: 20px;
    border-radius: 15px;
    border: 1px solid #e5edf2;
}

.mistake-summary strong {
    display: block;
    color: #176b87;
    font-size: 27px;
    margin-bottom: 5px;
}

.mistake-summary span {
    color: #8294a3;
    font-size: 14px;
}

.mistake-card {
    background: white;
    padding: 23px;
    border-radius: 16px;
    border: 1px solid #e5edf2;
    margin-bottom: 18px;
}

.mistake-card h3 {
    color: #172f40;
    line-height: 1.5;
    margin-top: 0;
}

.mistake-option {
    padding: 12px;
    background: #f5f8fa;
    border-radius: 9px;
    margin: 8px 0;
    color: #30495a;
}

.mistake-option.wrong {
    background: #fff0ed;
    color: #c34f43;
}

.mistake-option.correct {
    background: #e5f7ef;
    color: #23865e;
}

.mistake-info {
    margin-top: 15px;
    padding: 13px;
    border-radius: 10px;
    background: #f3f7fa;
    font-size: 14px;
    line-height: 1.7;
}

.mistake-quiz-option {
    display: block;
    padding: 13px;
    background: #f5f8fa;
    border: 1px solid #e5edf2;
    border-radius: 10px;
    margin: 9px 0;
    cursor: pointer;
}

.mistake-quiz-option:hover {
    border-color: #176b87;
}

.mistake-quiz-option input {
    margin-right: 10px;
}

.mistake-empty {
    background: white;
    text-align: center;
    padding: 55px 20px;
    border-radius: 18px;
    border: 1px solid #e5edf2;
}

.mistake-empty div {
    font-size: 55px;
}

.mistake-empty h2 {
    color: #172f40;
}

.mistake-empty p {
    color: #8294a3;
}

.mistake-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 25px;
}

@media(max-width:600px) {
    .mistake-summary {
        grid-template-columns: 1fr;
    }
}
</style>


<!-- HEADER -->

<section class="mistake-header">

    <small>PERSONAL LEARNING</small>

    <h1>❌ Қателермен жұмыс</h1>

    <p>
        Қате жауап берген сұрақтарыңды қайталап,
        біліміңді жақсарт.
    </p>

    <div class="mistake-count">
        Қателер саны: <?= $totalMistakes ?>
    </div>

</section>


<?php if ($message): ?>
    <div class="panel">
        <?= e($message) ?>
    </div>
<?php endif; ?>


<?php if ($error): ?>
    <div class="panel">
        <?= e($error) ?>
    </div>
<?php endif; ?>


<!-- STATISTICS -->

<section class="mistake-summary">

    <div>
        <strong><?= $totalMistakes ?></strong>
        <span>Жалпы қателер</span>
    </div>

    <div>
        <strong><?= $totalMistakes > 0 ? 'Қайта тапсыру' : 'Дайын' ?></strong>
        <span>Дайындық мәртебесі</span>
    </div>

    <div>
        <strong>🎯</strong>
        <span>Мақсат — қатесіз нәтиже</span>
    </div>

</section>


<?php if ($totalMistakes > 0): ?>


    <!-- RETAKE BUTTON -->

    <div class="panel" style="margin-bottom:25px;">

        <h2>🔄 Қателерді қайта тапсыру</h2>

        <p style="color:#8294a3;">
            Барлық <?= $totalMistakes ?> қате сұрақты қайта орында.
            Дұрыс жауап берген сұрақтарың қателер тізімінен өшеді.
        </p>

        <a href="mistakes.php?retry=1" class="btn">
            Қайта тапсыруды бастау →
        </a>

    </div>


    <?php if (isset($_GET['retry'])): ?>

        <!-- RETAKE QUIZ -->

        <div class="heading">
            <h2>📝 Қате сұрақтарды қайталау</h2>
            <p>Әр сұраққа бір дұрыс жауап таңда.</p>
        </div>

        <form method="POST">

            <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">

            <?php foreach ($mistakes as $index => $q): ?>

                <div class="mistake-card">

                    <input
                        type="hidden"
                        name="question_ids[]"
                        value="<?= (int)$q['id'] ?>"
                    >

                    <h3>
                        <?= $index + 1 ?>.
                        <?= e($q['question_text']) ?>
                    </h3>

                    <?php foreach ($options as $letter => $column): ?>

                        <?php if (!empty($q[$column])): ?>

                            <label class="mistake-quiz-option">

                                <input
                                    type="radio"
                                    name="answers[<?= (int)$q['id'] ?>]"
                                    value="<?= $letter ?>"
                                >

                                <b><?= $letter ?>.</b>
                                <?= e($q[$column]) ?>

                            </label>

                        <?php endif; ?>

                    <?php endforeach; ?>

                </div>

            <?php endforeach; ?>

            <button
                type="submit"
                name="retry_submit"
                class="btn"
            >
                Нәтижені тексеру →
            </button>

        </form>


    <?php else: ?>


        <!-- MISTAKE LIST -->

        <div class="heading">
            <h2>📋 Қате жауаптар тізімі</h2>
            <p>Төменде сенің бұрын қате жауап берген сұрақтарың көрсетілген.</p>
        </div>

        <?php foreach ($mistakes as $index => $q): ?>

            <div class="mistake-card">

                <h3>
                    <?= $index + 1 ?>.
                    <?= e($q['question_text']) ?>
                </h3>

                <?php foreach ($options as $letter => $column): ?>

                    <?php if (!empty($q[$column])): ?>

                        <?php
                        $class = '';

                        if ($letter === $q['correct_option']) {
                            $class = 'correct';
                        } elseif ($letter === $q['selected_option']) {
                            $class = 'wrong';
                        }
                        ?>

                        <div class="mistake-option <?= $class ?>">

                            <b><?= $letter ?>.</b>
                            <?= e($q[$column]) ?>

                            <?php if ($letter === $q['correct_option']): ?>
                                ✓ Дұрыс жауап
                            <?php elseif ($letter === $q['selected_option']): ?>
                                ✕ Сенің жауабың
                            <?php endif; ?>

                        </div>

                    <?php endif; ?>

                <?php endforeach; ?>

                <div class="mistake-info">

                    <b>Сенің жауабың:</b>
                    <?= e($q['selected_option']) ?><br>

                    <b>Дұрыс жауап:</b>
                    <?= e($q['correct_option']) ?><br>

                    <b>Қате тіркелген күн:</b>
                    <?= date('d.m.Y H:i', strtotime($q['mistake_date'])) ?>

                </div>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>


<?php else: ?>


    <!-- EMPTY STATE -->

    <section class="mistake-empty">

        <div>🎉</div>

        <h2>Керемет! Қателер жоқ.</h2>

        <p>
            Сенде сақталған қате сұрақтар жоқ.
            Тест тапсырып, біліміңді әрі қарай жетілдір!
        </p>

        <a href="tests.php" class="btn">
            Тесттерге өту →
        </a>

    </section>

<?php endif; ?>


<div class="mistake-actions">

    <a href="profile.php" class="btn ghost">
        ← Жеке кабинет
    </a>

    <a href="tests.php" class="btn ghost">
        Тесттерге өту
    </a>

</div>


<?php require 'includes/footer.php'; ?>