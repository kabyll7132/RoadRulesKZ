<?php
require 'config.php';

// Егер қолданушы жүйеге кіріп қойған болса
if (user()) {
    header('Location: index.php');
    exit;
}

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    check_csrf();

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Email бойынша қолданушыны іздеу
    $s = db()->prepare('SELECT * FROM users WHERE email = ?');
    $s->execute([$email]);

    $u = $s->fetch();

    // Email немесе құпиясөзді тексеру
    if (!$u || !password_verify($password, $u['password'])) {

        $err = 'Email немесе құпиясөз қате.';

    }
    // Клиенттің email-ін тексеру (admin-ге қажет емес)
    elseif (
        $u['role'] === 'client' &&
        (int)$u['is_verified'] !== 1
    ) {

        $err = 'Алдымен email поштаңды раста!';

    }
    // Аккаунт бұғатталған ба?
    elseif ((int)$u['is_blocked'] === 1) {

        $err = 'Сіздің аккаунтыңыз бұғатталған. Әкімшіге хабарласыңыз.';

    }
    else {

        // Қолданушыны жүйеге кіргізу
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => $u['id'],
            'name' => $u['name'],
            'role' => $u['role']
        ];

        header('Location: index.php');
        exit;
    }
}

require 'includes/header.php';
?>

<div class="auth">

    <small>WELCOME BACK</small>

    <h1>Қайта қош келдің!</h1>

    <?php if ($err): ?>
        <p class="error">
            <?= e($err) ?>
        </p>
    <?php endif; ?>

    <form method="post">

        <input
            type="hidden"
            name="csrf"
            value="<?= csrf() ?>"
        >

        <label>
            Email
            <input
                type="email"
                name="email"
                required
            >
        </label>

        <label>
            Құпиясөз
            <input
                type="password"
                name="password"
                required
            >
        </label>

        <button type="submit" class="btn">
            Кіру
        </button>

    </form>

    <p>
        Аккаунтың жоқ па?
        <a href="register.php">Тіркелу</a>
    </p>

</div>

<?php require 'includes/footer.php'; ?>