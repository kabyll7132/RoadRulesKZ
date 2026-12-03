```php
<?php
require 'config.php';

if (!user() || user()['role'] !== 'admin') {
    http_response_code(403);
    exit('Admin only');
}

// POST әрекеттері
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    check_csrf();

    $id = (int)($_POST['id'] ?? 0);

    // Өз аккаунтын өзгертуге болмайды
    if ($id > 0 && $id !== (int)user()['id']) {

        // 1. Аккаунтты бұғаттау
        if (isset($_POST['block'])) {

            db()->prepare(
                'UPDATE users SET is_blocked = 1 WHERE id = ?'
            )->execute([$id]);

        }

        // 2. Аккаунтты бұғаттан шығару
        elseif (isset($_POST['unblock'])) {

            db()->prepare(
                'UPDATE users SET is_blocked = 0 WHERE id = ?'
            )->execute([$id]);

        }

        // 3. Қолданушыны өшіру
        elseif (isset($_POST['delete'])) {

            try {

                db()->prepare(
                    'DELETE FROM users WHERE id = ?'
                )->execute([$id]);

            } catch (PDOException $e) {

                $_SESSION['users_error'] =
                    'Қолданушыны өшіру мүмкін болмады. Оған байланысты тест нәтижелері болуы мүмкін.';
            }

        }

        // 4. Рөлді өзгерту
        elseif (isset($_POST['save_role'])) {

            $role = $_POST['role'] ?? '';

            if (in_array($role, ['admin', 'client'], true)) {

                db()->prepare(
                    'UPDATE users SET role = ? WHERE id = ?'
                )->execute([$role, $id]);

            }
        }
    }

    header('Location: admin_users.php');
    exit;
}


// Қолданушыларды іздеу
$search = trim($_GET['search'] ?? '');

$sql = '
SELECT
    u.id,
    u.name,
    u.email,
    u.role,
    u.created_at,
    u.is_blocked,
    COUNT(t.id) AS test_count,
    COALESCE(AVG(t.percentage), 0) AS average_score
FROM users u
LEFT JOIN test_results t ON t.user_id = u.id
';

$params = [];

if ($search !== '') {

    $sql .= ' WHERE u.name LIKE ? OR u.email LIKE ?';

    $params = [
        '%' . $search . '%',
        '%' . $search . '%'
    ];
}

$sql .= '
GROUP BY
    u.id,
    u.name,
    u.email,
    u.role,
    u.created_at,
    u.is_blocked
ORDER BY u.id DESC
';

$stmt = db()->prepare($sql);
$stmt->execute($params);

$users = $stmt->fetchAll();

require 'includes/header.php';
?>

<div class="heading">
    <small>USER MANAGEMENT</small>
    <h1>Қолданушыларды басқару</h1>
</div>


<?php if (!empty($_SESSION['users_error'])): ?>

    <div class="panel">
        <?= e($_SESSION['users_error']) ?>
    </div>

    <?php unset($_SESSION['users_error']); ?>

<?php endif; ?>


<div class="panel">

    <h2>Қолданушыларды іздеу</h2>

    <form method="get" class="gridform">

        <input
            type="text"
            name="search"
            placeholder="Аты немесе email..."
            value="<?= e($search) ?>"
        >

        <button class="btn">Іздеу</button>

        <a href="admin_users.php" class="btn">
            Тазалау
        </a>

    </form>

</div>


<div class="panel">

    <h2>
        Тіркелген қолданушылар (<?= count($users) ?>)
    </h2>


    <?php foreach ($users as $u): ?>

        <div style="
            padding:20px 0;
            border-bottom:1px solid #e5edf3;
        ">

            <h3><?= e($u['name']) ?></h3>

            <p>
                Email:
                <?= e($u['email']) ?>
            </p>

            <p>
                Рөлі:
                <strong><?= e($u['role']) ?></strong>
            </p>

            <p>
                Тіркелген күні:
                <?= e($u['created_at']) ?>
            </p>

            <p>
                Тапсырған тест саны:
                <strong><?= (int)$u['test_count'] ?></strong>
            </p>

            <p>
                Орташа нәтиже:
                <strong>
                    <?= round((float)$u['average_score'], 1) ?>%
                </strong>
            </p>


            <?php if ((int)$u['is_blocked'] === 1): ?>

                <p style="color:#d9534f;">
                    🔒 Аккаунт бұғатталған
                </p>

            <?php else: ?>

                <p style="color:#26966f;">
                    ✓ Аккаунт белсенді
                </p>

            <?php endif; ?>


            <?php if ((int)$u['id'] !== (int)user()['id']): ?>

                <div style="
                    display:flex;
                    gap:10px;
                    flex-wrap:wrap;
                    margin-top:15px;
                ">

                    <!-- Рөлді өзгерту формасы -->
                    <form method="post"
                          style="display:flex;gap:10px;flex-wrap:wrap;">

                        <input
                            type="hidden"
                            name="csrf"
                            value="<?= csrf() ?>"
                        >

                        <input
                            type="hidden"
                            name="id"
                            value="<?= (int)$u['id'] ?>"
                        >

                        <select name="role">

                            <option
                                value="client"
                                <?= $u['role'] === 'client' ? 'selected' : '' ?>
                            >
                                Client
                            </option>

                            <option
                                value="admin"
                                <?= $u['role'] === 'admin' ? 'selected' : '' ?>
                            >
                                Admin
                            </option>

                        </select>

                        <button
                            type="submit"
                            name="save_role"
                            value="1"
                            class="btn"
                        >
                            Рөлді сақтау
                        </button>

                    </form>


                    <!-- Бұғаттау формасы -->
                    <?php if ((int)$u['is_blocked'] === 0): ?>

                        <form method="post">

                            <input
                                type="hidden"
                                name="csrf"
                                value="<?= csrf() ?>"
                            >

                            <input
                                type="hidden"
                                name="id"
                                value="<?= (int)$u['id'] ?>"
                            >

                            <button
                                type="submit"
                                name="block"
                                value="1"
                                class="btn"
                                onclick="return confirm('Аккаунтты бұғаттайсың ба?')"
                            >
                                🔒 Бұғаттау
                            </button>

                        </form>

                    <?php else: ?>

                        <form method="post">

                            <input
                                type="hidden"
                                name="csrf"
                                value="<?= csrf() ?>"
                            >

                            <input
                                type="hidden"
                                name="id"
                                value="<?= (int)$u['id'] ?>"
                            >

                            <button
                                type="submit"
                                name="unblock"
                                value="1"
                                class="btn"
                            >
                                🔓 Бұғаттан шығару
                            </button>

                        </form>

                    <?php endif; ?>


                    <!-- Өшіру формасы -->
                    <form method="post">

                        <input
                            type="hidden"
                            name="csrf"
                            value="<?= csrf() ?>"
                        >

                        <input
                            type="hidden"
                            name="id"
                            value="<?= (int)$u['id'] ?>"
                        >

                        <button
                            type="submit"
                            name="delete"
                            value="1"
                            class="delete"
                            onclick="return confirm('Қолданушыны өшіргің келе ме?')"
                        >
                            🗑 Өшіру
                        </button>

                    </form>

                </div>

            <?php else: ?>

                <p>Бұл — қазіргі әкімші аккаунты.</p>

            <?php endif; ?>

        </div>

    <?php endforeach; ?>


    <?php if (empty($users)): ?>

        <p>Қолданушылар табылмады.</p>

    <?php endif; ?>

</div>

<?php require 'includes/footer.php'; ?>
```