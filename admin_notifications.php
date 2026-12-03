<?php
require 'config.php';
admin_required();
check_csrf();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $title = trim($_POST['title'] ?? '');
        $text = trim($_POST['message'] ?? '');

        if ($title !== '' && $text !== '') {
            $stmt = db()->prepare(
                'INSERT INTO notifications (title, message) VALUES (?, ?)'
            );
            $stmt->execute([$title, $text]);
            $message = 'Хабарландыру сәтті жарияланды!';
        } else {
            $message = 'Барлық өрісті толтыр!';
        }
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);

        $stmt = db()->prepare('DELETE FROM notifications WHERE id = ?');
        $stmt->execute([$id]);

        $message = 'Хабарландыру өшірілді!';
    }
}

$notifications = db()->query(
    'SELECT * FROM notifications ORDER BY created_at DESC'
)->fetchAll();

require 'includes/header.php';
?>

<section class="panel">
    <h1>Хабарландыруларды басқару</h1>
    <p>Клиенттерге арналған хабарландыру жарияла.</p>

    <?php if ($message): ?>
        <p class="notice"><?= e($message) ?></p>
    <?php endif; ?>

    <form method="POST" class="form">
        <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
        <input type="hidden" name="action" value="add">

        <label>Хабарландыру тақырыбы</label>
        <input type="text" name="title" maxlength="200" required>

        <label>Хабарландыру мәтіні</label>
        <textarea name="message" rows="5" required></textarea>

        <button class="btn" type="submit">Жариялау</button>
    </form>
</section>

<section class="panel">
    <h2>Жарияланған хабарландырулар</h2>

    <?php if (!$notifications): ?>
        <p>Әзірге хабарландыру жоқ.</p>
    <?php endif; ?>

    <?php foreach ($notifications as $item): ?>
        <div class="question" style="margin-bottom:15px">
            <h3><?= e($item['title']) ?></h3>
            <p><?= nl2br(e($item['message'])) ?></p>
            <small><?= e($item['created_at']) ?></small>

            <form method="POST" style="margin-top:12px">
                <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                <button class="btn" type="submit"
                    onclick="return confirm('Осы хабарландыруды өшіресің бе?')">
                    Өшіру
                </button>
            </form>
        </div>
    <?php endforeach; ?>
</section>

<?php require 'includes/footer.php'; ?>