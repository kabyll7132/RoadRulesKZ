<?php
require 'config.php';

login_required();
check_csrf();

$answers = $_POST['answers'] ?? [];

$ids = array_map('intval', $_POST['question_ids'] ?? []);
$ids = array_values(array_unique(array_filter($ids)));

if (!$ids) {
    exit('Сұрақтар табылмады.');
}

$in = implode(',', array_fill(0, count($ids), '?'));

$stmt = db()->prepare("SELECT * FROM questions WHERE id IN ($in)");
$stmt->execute($ids);
$questions = $stmt->fetchAll();

$score = 0;
$total = count($questions);
$detail = [];

$userId = (int)user()['id'];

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

        $stmt = db()->prepare("
            DELETE FROM user_mistakes
            WHERE user_id = ? AND question_id = ?
        ");
        $stmt->execute([$userId, $id]);

    } else {
        $stmt = db()->prepare("
            INSERT INTO user_mistakes
            (user_id, question_id, selected_option)
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE
            selected_option = VALUES(selected_option),
            created_at = CURRENT_TIMESTAMP
        ");
        $stmt->execute([$userId, $id, $answer]);
    }

    $detail[] = [
        'q' => $q['question_text'],
        'a' => $answer,
        'c' => $correct,
        'ok' => $ok
    ];
}

$pct = $total > 0 ? round(100 * $score / $total) : 0;

$isExam = ($_POST['title'] ?? '') === 'Толық емтихан';

$passed = $isExam
    ? ($score >= 32 && $total === 40)
    : ($pct >= 80);

$title = substr($_POST['title'] ?? 'Тест', 0, 150);

// Нәтижені сақтау
$stmt = db()->prepare("
    INSERT INTO test_results
    (user_id, category_name, score, total, percentage)
    VALUES (?, ?, ?, ?, ?)
");
$stmt->execute([$userId, $title, $score, $total, $pct]);

// Жетістіктерді тексеру
$testCountStmt = db()->prepare("
    SELECT COUNT(*)
    FROM test_results
    WHERE user_id = ?
");
$testCountStmt->execute([$userId]);
$testCount = (int)$testCountStmt->fetchColumn();

// Тест санына байланысты жетістіктер
$achievements = db()->query("
    SELECT * FROM achievements
    WHERE condition_type = 'tests'
")->fetchAll();

foreach ($achievements as $achievement) {
    if ($testCount >= (int)$achievement['condition_value']) {
        $stmt = db()->prepare("
            INSERT IGNORE INTO user_achievements
            (user_id, achievement_id)
            VALUES (?, ?)
        ");
        $stmt->execute([$userId, $achievement['id']]);
    }
}

// 100% нәтиже жетістігі
if ($pct === 100 && $total > 0) {
    $stmt = db()->prepare("
        SELECT id FROM achievements
        WHERE condition_type = 'perfect'
    ");
    $stmt->execute();

    foreach ($stmt->fetchAll() as $achievement) {
        $insert = db()->prepare("
            INSERT IGNORE INTO user_achievements
            (user_id, achievement_id)
            VALUES (?, ?)
        ");
        $insert->execute([$userId, $achievement['id']]);
    }
}

// Нәтижені сессияда сақтау
$_SESSION['last'] = [
    'score' => $score,
    'total' => $total,
    'pct' => $pct,
    'passed' => $passed,
    'is_exam' => $isExam,
    'detail' => $detail
];

header('Location: result.php');
exit;
?>