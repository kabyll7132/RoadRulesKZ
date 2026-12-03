<?php
require 'config.php';
login_required();

if (user()['role'] !== 'client') {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();

    $id = (int)($_POST['notification_id'] ?? 0);

    $stmt = db()->prepare(
        'INSERT IGNORE INTO notification_reads (notification_id, user_id)
         SELECT id, ? FROM notifications WHERE id = ?'
    );
    $stmt->execute([user()['id'], $id]);

    header('Location: notifications.php');
    exit;
}

$stmt = db()->prepare(
    'SELECT n.*,
        CASE WHEN nr.id IS NULL THEN 0 ELSE 1 END AS is_read
     FROM notifications n
     LEFT JOIN notification_reads nr
        ON nr.notification_id = n.id AND nr.user_id = ?
     ORDER BY n.created_at DESC'
);

$stmt->execute([user()['id']]);
$notifications = $stmt->fetchAll();

require 'includes/header.php';
?>

<section class="panel">
    <h1>Хабарландырулар</h1>
    <p>Сайт әкімшілігінен келген жаңалықтар мен хабарламалар.</p>

    <?php if (!$notifications): ?>
        <p>Әзірге хабарландыру жоқ.</p>
    <?php endif; ?>

    <?php foreach ($notifications as $item): ?>
        <div class="question" style="margin-bottom:15px">

            <h3><?= e($item['title']) ?></h3>

            <p><?= nl2br(e($item['message'])) ?></p>

            <small><?= e($item['created_at']) ?></small>

            <p>
                <?php if ($item['is_read']): ?>
                    <span>Оқылды</span>
                <?php else: ?>
                    <span>Жаңа хабарландыру</span>

                    <form method="POST" style="margin-top:10px">
                        <input type="hidden" name="csrf"
                            value="<?= e(csrf()) ?>">

                        <input type="hidden" name="notification_id"
                            value="<?= (int)$item['id'] ?>">

                        <button class="btn" type="submit">
                            Оқылды деп белгілеу
                        </button>
                    </form>
                <?php endif; ?>
            </p>

        </div>
    <?php endforeach; ?>
</section>

<?php require 'includes/footer.php'; ?>