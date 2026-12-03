<?php
require 'config.php';

$err = '';
$success = '';

$email = $_SESSION['verify_email'] ?? '';

if ($email === '') {
    header('Location: register.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();

    $code = trim($_POST['code'] ?? '');

    if (!preg_match('/^[0-9]{6}$/', $code)) {
        $err = '6 таңбалы код енгіз!';
    } else {
        $pdo = db();

        $s = $pdo->prepare(
            'SELECT ev.*, u.id AS uid
             FROM email_verifications ev
             JOIN users u ON u.id = ev.user_id
             WHERE u.email = ?
             ORDER BY ev.id DESC LIMIT 1'
        );

        $s->execute([$email]);
        $verification = $s->fetch();

        if (
            !$verification ||
            strtotime($verification['expires_at']) < time() ||
            !password_verify($code, $verification['code_hash'])
        ) {
            $err = 'Код қате немесе жарамдылық мерзімі аяқталған';
        } else {
            $pdo->beginTransaction();

            $update = $pdo->prepare(
                'UPDATE users SET is_verified = 1 WHERE id = ?'
            );
            $update->execute([$verification['uid']]);

            $delete = $pdo->prepare(
                'DELETE FROM email_verifications WHERE user_id = ?'
            );
            $delete->execute([$verification['uid']]);

            $pdo->commit();

            unset($_SESSION['verify_email']);

            $success = 'Email сәтті расталды! Енді аккаунтыңа кіре аласың.';
        }
    }
}

require 'includes/header.php';
?>

<div class="auth">
    <small>EMAIL VERIFICATION</small>

    <h1>Email растау</h1>

    <p>Поштаңа жіберілген 6 таңбалы кодты енгіз.</p>

    <p><b><?= e($email) ?></b></p>

    <?php if ($err): ?>
        <p class="error"><?= e($err) ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p style="color:green"><?= e($success) ?></p>
        <a href="login.php" class="btn">Кіру бетіне өту</a>
    <?php else: ?>

        <form method="post">
            <input type="hidden" name="csrf" value="<?= csrf() ?>">

            <label>
                Растау коды
                <input
                    type="text"
                    name="code"
                    maxlength="6"
                    minlength="6"
                    inputmode="numeric"
                    pattern="[0-9]{6}"
                    required
                >
            </label>

            <button class="btn">Растау</button>
        </form>

    <?php endif; ?>
</div>

<?php require 'includes/footer.php'; ?>