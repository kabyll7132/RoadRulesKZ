<?php
require 'config.php';

login_required();

if (user()['role'] !== 'client') {
    http_response_code(403);
    exit('Бұл бөлім тек клиенттерге арналған.');
}

$userId = (int)user()['id'];
$error = '';
$success = '';

/* Дуэль бөлмесін ашу */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create'])) {
    check_csrf();

    $questionIds = db()->query("
        SELECT id FROM questions
        ORDER BY RAND()
        LIMIT 10
    ")->fetchAll(PDO::FETCH_COLUMN);

    if (count($questionIds) < 10) {
        $error = 'Дуэль үшін кемінде 10 сұрақ болуы керек.';
    } else {
        $code = strtoupper(bin2hex(random_bytes(3)));

        $stmt = db()->prepare("
            INSERT INTO duel_rooms
            (room_code, creator_id, question_ids)
            VALUES (?, ?, ?)
        ");

        $stmt->execute([
            $code,
            $userId,
            json_encode($questionIds)
        ]);

        header('Location: duel.php?room=' . $code);
        exit;
    }
}

/* Бөлмеге қосылу */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['join'])) {
    check_csrf();

    $code = strtoupper(trim($_POST['room_code'] ?? ''));

    $stmt = db()->prepare("
        SELECT * FROM duel_rooms
        WHERE room_code = ? AND status = 'waiting'
    ");
    $stmt->execute([$code]);
    $room = $stmt->fetch();

    if (!$room) {
        $error = 'Бөлме табылмады немесе ойын басталып кеткен.';
    } elseif ((int)$room['creator_id'] === $userId) {
        $error = 'Өзің құрған бөлмеге қайта қосыла алмайсың.';
    } else {
        $stmt = db()->prepare("
            UPDATE duel_rooms
            SET opponent_id = ?, status = 'playing'
            WHERE id = ? AND status = 'waiting'
              AND opponent_id IS NULL
        ");
        $stmt->execute([$userId, $room['id']]);

        if ($stmt->rowCount() > 0) {
            header('Location: duel.php?room=' . $code);
            exit;
        } else {
            $error = 'Бұл бөлмеге басқа қолданушы қосылып үлгерді.';
        }
    }
}

/* Бөлмені алу */
$room = null;

if (isset($_GET['room'])) {
    $stmt = db()->prepare("
        SELECT * FROM duel_rooms
        WHERE room_code = ?
    ");
    $stmt->execute([strtoupper(trim($_GET['room']))]);
    $room = $stmt->fetch();

    if (
        $room &&
        (int)$room['creator_id'] !== $userId &&
        (int)$room['opponent_id'] !== $userId
    ) {
        $room = null;
        $error = 'Бұл бөлмеге кіруге рұқсатың жоқ.';
    }
}

/* Жауаптарды жіберу */
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['submit_answers']) &&
    $room
) {
    check_csrf();

    if ($room['status'] !== 'playing') {
        $error = 'Ойын басталмаған немесе аяқталған.';
    } else {
        $questionIds = json_decode($room['question_ids'], true);
        $answers = $_POST['answers'] ?? [];

        $isParticipant =
            (int)$room['creator_id'] === $userId ||
            (int)$room['opponent_id'] === $userId;

        if (!$isParticipant) {
            exit('Рұқсат жоқ.');
        }

        $in = implode(',', array_fill(0, count($questionIds), '?'));

        $stmt = db()->prepare("
            SELECT id, correct_option
            FROM questions
            WHERE id IN ($in)
        ");
        $stmt->execute($questionIds);
        $correctRows = $stmt->fetchAll();

        $correctMap = [];
        foreach ($correctRows as $row) {
            $correctMap[(int)$row['id']] = $row['correct_option'];
        }

        db()->beginTransaction();

        try {
            foreach ($questionIds as $questionId) {
                $questionId = (int)$questionId;
                $selected = $answers[$questionId] ?? '';

                if (!in_array($selected, ['A', 'B', 'C', 'D'], true)) {
                    continue;
                }

                if (!isset($correctMap[$questionId])) {
                    continue;
                }

                $stmt = db()->prepare("
                    INSERT IGNORE INTO duel_answers
                    (room_id, user_id, question_id, selected_option, is_correct)
                    VALUES (?, ?, ?, ?, ?)
                ");

                $stmt->execute([
                    $room['id'],
                    $userId,
                    $questionId,
                    $selected,
                    $selected === $correctMap[$questionId] ? 1 : 0
                ]);
            }

            $stmt = db()->prepare("
                SELECT COUNT(*)
                FROM duel_answers
                WHERE room_id = ? AND user_id = ?
            ");
            $stmt->execute([$room['id'], $userId]);

            $answered = (int)$stmt->fetchColumn();

            if ($answered === count($questionIds)) {
                $stmt = db()->prepare("
                    SELECT
                        (SELECT COUNT(*) FROM duel_answers
                         WHERE room_id = ? AND user_id = ? AND is_correct = 1) AS my_score,
                        (SELECT COUNT(*) FROM duel_answers
                         WHERE room_id = ? AND user_id = ? AND is_correct = 1) AS opponent_score
                ");
                $stmt->execute([
                    $room['id'], $userId,
                    $room['id'], $userId
                ]);
            }

            db()->commit();

            header('Location: duel.php?room=' . urlencode($room['room_code']));
            exit;

        } catch (Exception $e) {
            db()->rollBack();
            $error = 'Жауаптарды сақтау кезінде қате пайда болды.';
        }
    }
}

/* Бөлме деректерін жаңарту */
if ($room) {
    $stmt = db()->prepare("
        SELECT * FROM duel_rooms WHERE id = ?
    ");
    $stmt->execute([$room['id']]);
    $room = $stmt->fetch();

    $questionIds = json_decode($room['question_ids'], true);

    $in = implode(',', array_fill(0, count($questionIds), '?'));

    $stmt = db()->prepare("
        SELECT * FROM questions
        WHERE id IN ($in)
    ");
    $stmt->execute($questionIds);
    $rows = $stmt->fetchAll();

    $questionMap = [];
    foreach ($rows as $row) {
        $questionMap[(int)$row['id']] = $row;
    }

    $questions = [];
    foreach ($questionIds as $id) {
        if (isset($questionMap[(int)$id])) {
            $questions[] = $questionMap[(int)$id];
        }
    }

    $stmt = db()->prepare("
        SELECT COUNT(*)
        FROM duel_answers
        WHERE room_id = ? AND user_id = ?
    ");
    $stmt->execute([$room['id'], $userId]);
    $myAnswered = (int)$stmt->fetchColumn();

    $stmt = db()->prepare("
        SELECT COUNT(*)
        FROM duel_answers
        WHERE room_id = ? AND user_id = ?
    ");
    $stmt->execute([
        $room['id'],
        (int)$room['opponent_id']
    ]);
    $opponentAnswered = (int)$stmt->fetchColumn();

    $mySubmitted = $myAnswered === count($questionIds);

    $stmt = db()->prepare("
        SELECT COUNT(*)
        FROM duel_answers
        WHERE room_id = ? AND user_id = ? AND is_correct = 1
    ");
    $stmt->execute([$room['id'], $userId]);
    $myScore = (int)$stmt->fetchColumn();

    $stmt = db()->prepare("
        SELECT COUNT(*)
        FROM duel_answers
        WHERE room_id = ? AND user_id = ? AND is_correct = 1
    ");
    $stmt->execute([
        $room['id'],
        (int)$room['opponent_id']
    ]);
    $opponentScore = (int)$stmt->fetchColumn();

    if (
        $room['status'] === 'playing' &&
        $myAnswered === count($questionIds) &&
        $opponentAnswered === count($questionIds)
    ) {
        db()->prepare("
            UPDATE duel_rooms SET status = 'finished'
            WHERE id = ?
        ")->execute([$room['id']]);

        $room['status'] = 'finished';
    }
}

require 'includes/header.php';
?>

<style>
.duel-page {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.duel-hero {
    padding: 28px;
    border-radius: 18px;
    color: white;
    background: linear-gradient(120deg, #10243d, #234c69);
}

.duel-hero h1 {
    color: white;
    margin: 0 0 10px;
}

.duel-hero p {
    color: #d7e3ee;
}

.duel-card {
    background: white;
    padding: 24px;
    border-radius: 16px;
    border: 1px solid #e5eaf0;
}

.duel-form {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.duel-form input {
    padding: 12px;
    border: 1px solid #dce5ec;
    border-radius: 9px;
}

.duel-code {
    font-size: 30px;
    font-weight: bold;
    letter-spacing: 5px;
    color: #b68b3c;
}

.duel-question {
    padding: 20px;
    border: 1px solid #e5eaf0;
    border-radius: 13px;
    margin-bottom: 15px;
}

.duel-option {
    display: block;
    padding: 12px;
    border: 1px solid #e5eaf0;
    border-radius: 9px;
    margin-top: 8px;
    cursor: pointer;
}

.duel-result {
    display: grid;
    grid-template-columns: repeat(2,1fr);
    gap: 15px;
}

.duel-score {
    background: #f5f8fa;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
}

.duel-score strong {
    display: block;
    font-size: 35px;
    color: #b68b3c;
}

@media(max-width:600px) {
    .duel-result {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="duel-page">

    <section class="duel-hero">
        <h1>Жүргізушілер дуэлі</h1>
        <p>Басқа қолданушымен білім сайысына түс. Бірдей 10 сұраққа жауап беріп, кімнің мықты екенін анықта.</p>
    </section>

    <?php if ($error): ?>
        <div class="duel-card"><?= e($error) ?></div>
    <?php endif; ?>

    <?php if (!$room): ?>

        <section class="duel-card">
            <h2>Жаңа дуэль бастау</h2>
            <p>Жаңа бөлме ашып, досыңа бөлме кодын жібер.</p>

            <form method="POST">
                <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
                <button class="btn" type="submit" name="create">
                    Дуэль құру
                </button>
            </form>
        </section>

        <section class="duel-card">
            <h2>Дуэльге қосылу</h2>

            <form method="POST" class="duel-form">
                <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
                <input
                    type="text"
                    name="room_code"
                    placeholder="Бөлме кодын енгіз"
                    maxlength="12"
                    required
                >
                <button class="btn" type="submit" name="join">
                    Қосылу
                </button>
            </form>
        </section>

    <?php else: ?>

        <section class="duel-card">
            <h2>Бөлме коды</h2>
            <div class="duel-code"><?= e($room['room_code']) ?></div>

            <?php if ($room['status'] === 'waiting'): ?>
                <p>Екінші ойыншыны күтіп тұрмыз. Досыңа осы кодты жібер.</p>
                <p>Бөлмені жаңарту үшін бетті қайта жүкте.</p>
                <meta http-equiv="refresh" content="5">
            <?php endif; ?>
        </section>

        <?php if ($room['status'] === 'playing' && !$mySubmitted): ?>

            <form method="POST">
                <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">

                <?php foreach ($questions as $index => $q): ?>

                    <section class="duel-question">
                        <h3><?= $index + 1 ?>. <?= e($q['question_text']) ?></h3>

                        <?php foreach (['A','B','C','D'] as $option): ?>
                            <?php $column = 'option_' . strtolower($option); ?>
                            <?php if (!empty($q[$column])): ?>
                                <label class="duel-option">
                                    <input
                                        type="radio"
                                        name="answers[<?= (int)$q['id'] ?>]"
                                        value="<?= $option ?>"
                                    >
                                    <?= $option ?>. <?= e($q[$column]) ?>
                                </label>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </section>

                <?php endforeach; ?>

                <button class="btn" type="submit" name="submit_answers">
                    Жауаптарды жіберу
                </button>
            </form>

        <?php elseif ($room['status'] === 'playing'): ?>

            <section class="duel-card">
                <h2>Жауаптарың қабылданды</h2>
                <p>Сенің нәтижең: <?= $myScore ?> / 10</p>
                <p>Қарсыластың жауабы: <?= $opponentAnswered ?> / 10</p>
                <p>Қарсыласың аяқтағанша күте тұр.</p>
                <meta http-equiv="refresh" content="5">
            </section>

        <?php else: ?>

            <section class="duel-card">
                <h2>Дуэль аяқталды</h2>

                <div class="duel-result">
                    <div class="duel-score">
                        <span>Сенің нәтижең</span>
                        <strong><?= $myScore ?>/10</strong>
                    </div>

                    <div class="duel-score">
                        <span>Қарсыластың нәтижесі</span>
                        <strong><?= $opponentScore ?>/10</strong>
                    </div>
                </div>

                <h2 style="text-align:center;margin-top:25px;">
                    <?php if ($myScore > $opponentScore): ?>
                        Сен жеңдің!
                    <?php elseif ($myScore < $opponentScore): ?>
                        Қарсыласың жеңді.
                    <?php else: ?>
                        Тең нәтиже!
                    <?php endif; ?>
                </h2>
            </section>

        <?php endif; ?>

    <?php endif; ?>

</div>

<?php require 'includes/footer.php'; ?>