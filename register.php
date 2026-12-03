<?php
require 'config.php';
require 'mail_config.php';

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pw = $_POST['password'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err = 'Аты-жөніңді және дұрыс email енгіз!';
    } elseif (strlen($pw) < 6) {
        $err = 'Құпиясөз кемінде 6 таңба болуы керек';
    } else {
        try {
            $pdo = db();

            $check = $pdo->prepare(
                'SELECT id FROM users WHERE email = ?'
            );
            $check->execute([$email]);

            if ($check->fetch()) {
                $err = 'Бұл email бұрын тіркелген';
            } else {
                $pdo->beginTransaction();

                $s = $pdo->prepare(
                    'INSERT INTO users(name,email,password,role,is_verified)
                     VALUES(?,?,?,\'client\',0)'
                );

                $s->execute([
                    $name,
                    $email,
                    password_hash($pw, PASSWORD_DEFAULT)
                ]);

                $userId = $pdo->lastInsertId();

                $code = (string) random_int(100000, 999999);

                $v = $pdo->prepare(
                    'INSERT INTO email_verifications
                     (user_id,code_hash,expires_at)
                     VALUES(?,?,DATE_ADD(NOW(), INTERVAL 10 MINUTE))'
                );

                $v->execute([
                    $userId,
                    password_hash($code, PASSWORD_DEFAULT)
                ]);

                $pdo->commit();

                if (sendVerificationEmail($email, $code)) {
                    $_SESSION['verify_email'] = $email;

                    header('Location: verify_email.php');
                    exit;
                } else {
                    $err = 'Email жіберілмеді. Gmail баптауларын тексер.';
                }
            }

        } catch (Throwable $e) {
            if (isset($pdo) && $pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $err = 'Тіркелу кезінде қате пайда болды';
        }
    }
}

require 'includes/header.php';
?>

<div class="auth">
    <small>CREATE ACCOUNT</small>
    <h1>Тіркелу</h1>

    <?php if ($err): ?>
        <p class="error"><?= e($err) ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="csrf" value="<?= csrf() ?>">

        <label>
            Аты-жөні
            <input name="name" required>
        </label>

        <label>
            Email
            <input type="email" name="email" required>
        </label>

        <label>
            Құпиясөз
            <input type="password" name="password"
                   minlength="6" required>
        </label>

        <button class="btn">Аккаунт ашу</button>
    </form>
</div>

<?php require 'includes/footer.php'; ?>