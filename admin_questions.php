<?php
require 'config.php';

if (!user() || user()['role'] !== 'admin') {
    exit('Admin only');
}

// Сұрақты өшіру немесе қосу/өңдеу
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    check_csrf();

    // Өшіру
    if (isset($_POST['delete_id'])) {

        $id = (int)$_POST['delete_id'];

        db()->prepare('DELETE FROM questions WHERE id=?')
            ->execute([$id]);

        header('Location: admin_questions.php');
        exit;
    }

    $cat = (int)($_POST['cat'] ?? 0);
    $q = trim($_POST['q'] ?? '');
    $a = trim($_POST['a'] ?? '');
    $b = trim($_POST['b'] ?? '');
    $c = trim($_POST['c'] ?? '');
    $d = trim($_POST['d'] ?? '');
    $correct = $_POST['correct'] ?? '';

    if (
        $cat > 0 &&
        $q !== '' &&
        $a !== '' &&
        $b !== '' &&
        $c !== '' &&
        $d !== '' &&
        in_array($correct, ['A', 'B', 'C', 'D'], true)
    ) {

        // Өңдеу
        if (!empty($_POST['edit_id'])) {

            $id = (int)$_POST['edit_id'];

            $sql = 'UPDATE questions SET
                    category_id=?,
                    question_text=?,
                    option_a=?,
                    option_b=?,
                    option_c=?,
                    option_d=?,
                    correct_option=?
                    WHERE id=?';

            db()->prepare($sql)->execute([
                $cat, $q, $a, $b, $c, $d, $correct, $id
            ]);

        } else {

            // Жаңа сұрақ қосу
            $sql = 'INSERT INTO questions
                    (category_id, question_text, option_a,
                    option_b, option_c, option_d, correct_option)
                    VALUES (?, ?, ?, ?, ?, ?, ?)';

            db()->prepare($sql)->execute([
                $cat, $q, $a, $b, $c, $d, $correct
            ]);
        }
    }

    header('Location: admin_questions.php');
    exit;
}

// Санаттар
$cats = db()->query('SELECT * FROM categories')->fetchAll();

// Өңделетін сұрақ
$edit = null;

if (isset($_GET['edit'])) {

    $id = (int)$_GET['edit'];

    $s = db()->prepare('SELECT * FROM questions WHERE id=?');
    $s->execute([$id]);

    $edit = $s->fetch();
}

// Іздеу және сүзгі
$search = trim($_GET['search'] ?? '');
$filter = (int)($_GET['category'] ?? 0);

$sql = 'SELECT q.*, c.name_kz
        FROM questions q
        JOIN categories c ON c.id=q.category_id
        WHERE 1=1';

$params = [];

if ($search !== '') {
    $sql .= ' AND q.question_text LIKE ?';
    $params[] = '%' . $search . '%';
}

if ($filter > 0) {
    $sql .= ' AND q.category_id=?';
    $params[] = $filter;
}

$sql .= ' ORDER BY q.id DESC';

$stmt = db()->prepare($sql);
$stmt->execute($params);
$qs = $stmt->fetchAll();

require 'includes/header.php';
?>

<div class="heading">
    <h1>Сұрақтарды басқару</h1>
</div>

<div class="panel">

    <h2>
        <?= $edit ? 'Сұрақты өңдеу' : 'Жаңа сұрақ' ?>
    </h2>

    <form method="post" class="gridform">

        <input type="hidden" name="csrf" value="<?= csrf() ?>">

        <?php if ($edit): ?>
            <input type="hidden" name="edit_id"
                   value="<?= (int)$edit['id'] ?>">
        <?php endif; ?>

        <select name="cat" required>

            <?php foreach ($cats as $c): ?>

                <option value="<?= (int)$c['id'] ?>"
                    <?= $edit && $edit['category_id'] == $c['id']
                        ? 'selected' : '' ?>>

                    <?= e($c['name_kz']) ?>

                </option>

            <?php endforeach; ?>

        </select>

        <input name="q"
               placeholder="Сұрақ мәтіні"
               value="<?= e($edit['question_text'] ?? '') ?>"
               required>

        <?php foreach (['a', 'b', 'c', 'd'] as $x): ?>

            <input
                name="<?= $x ?>"
                placeholder="Жауап <?= strtoupper($x) ?>"
                value="<?= e($edit['option_'.$x] ?? '') ?>"
                required>

        <?php endforeach; ?>

        <select name="correct">

            <?php foreach (['A', 'B', 'C', 'D'] as $x): ?>

                <option value="<?= $x ?>"
                    <?= $edit && $edit['correct_option'] === $x
                        ? 'selected' : '' ?>>

                    <?= $x ?>

                </option>

            <?php endforeach; ?>

        </select>

        <button class="btn">
            <?= $edit ? 'Өзгерістерді сақтау' : 'Сақтау' ?>
        </button>

        <?php if ($edit): ?>
            <a href="admin_questions.php" class="btn">
                Болдырмау
            </a>
        <?php endif; ?>

    </form>

</div>


<div class="panel">

    <h2>Сұрақтарды іздеу</h2>

    <form method="get" class="gridform">

        <input
            name="search"
            placeholder="Сұрақты іздеу..."
            value="<?= e($search) ?>">

        <select name="category">

            <option value="0">Барлық санаттар</option>

            <?php foreach ($cats as $c): ?>

                <option value="<?= (int)$c['id'] ?>"
                    <?= $filter == $c['id'] ? 'selected' : '' ?>>

                    <?= e($c['name_kz']) ?>

                </option>

            <?php endforeach; ?>

        </select>

        <button class="btn">Іздеу</button>

        <a href="admin_questions.php" class="btn">
            Тазалау
        </a>

    </form>

</div>


<div class="panel">

    <h2>Сұрақтар (<?= count($qs) ?>)</h2>

    <?php foreach ($qs as $q): ?>

        <div style="padding:15px 0; border-bottom:1px solid #eee;">

            <strong><?= e($q['name_kz']) ?></strong>

            <p><?= e($q['question_text']) ?></p>

            <a class="btn"
               href="?edit=<?= (int)$q['id'] ?>">
                Өңдеу
            </a>

            <form method="post" style="display:inline;"
                  onsubmit="return confirm('Сұрақты өшіргің келе ме?')">

                <input type="hidden" name="csrf"
                       value="<?= csrf() ?>">

                <input type="hidden" name="delete_id"
                       value="<?= (int)$q['id'] ?>">

                <button type="submit" class="delete">
                    Жою
                </button>

            </form>

        </div>

    <?php endforeach; ?>

    <?php if (empty($qs)): ?>
        <p>Сұрақтар табылмады.</p>
    <?php endif; ?>

</div>

<?php require 'includes/footer.php'; ?>