<?php
require 'config.php';

if (!user()) {
    header('Location: login.php');
    exit;
}

$userId = (int)user()['id'];
$message = '';
$error = '';

// Қолданушы ақпаратын алу
$stmt = db()->prepare('SELECT name, email FROM users WHERE id = ?');
$stmt->execute([$userId]);
$profile = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    check_csrf();

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';

    if ($name === '' || $email === '') {
        $error = 'Аты-жөнің мен email бос болмауы керек.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email форматы дұрыс емес.';
    } elseif ($currentPassword === '') {
        $error = 'Қазіргі құпиясөзді енгіз.';
    } else {

        // Қазіргі құпиясөзді тексеру
        $stmt = db()->prepare('SELECT password FROM users WHERE id = ?');
        $stmt->execute([$userId]);
        $account = $stmt->fetch();

        if (!$account || !password_verify($currentPassword, $account['password'])) {
            $error = 'Қазіргі құпиясөз қате.';
        } else {

            // Email басқа аккаунтта бар-жоғын тексеру
            $stmt = db()->prepare(
                'SELECT id FROM users WHERE email = ? AND id != ?'
            );
            $stmt->execute([$email, $userId]);

            if ($stmt->fetch()) {
                $error = 'Бұл email басқа аккаунтта тіркелген.';
            } elseif ($newPassword !== '' && strlen($newPassword) < 6) {
                $error = 'Жаңа құпиясөз кемінде 6 таңба болуы керек.';
            } else {

                // Ақпаратты жаңарту
                if ($newPassword !== '') {

                    $hashedPassword = password_hash(
                        $newPassword,
                        PASSWORD_DEFAULT
                    );

                    $stmt = db()->prepare("
                        UPDATE users
                        SET name = ?, email = ?, password = ?
                        WHERE id = ?
                    ");

                    $stmt->execute([
                        $name,
                        $email,
                        $hashedPassword,
                        $userId
                    ]);

                } else {

                    $stmt = db()->prepare("
                        UPDATE users
                        SET name = ?, email = ?
                        WHERE id = ?
                    ");

                    $stmt->execute([
                        $name,
                        $email,
                        $userId
                    ]);
                }

                // Сессиядағы ақпаратты жаңарту
                $_SESSION['user']['name'] = $name;
                $_SESSION['user']['email'] = $email;

                $message = 'Жеке ақпаратың сәтті жаңартылды!';

                $profile['name'] = $name;
                $profile['email'] = $email;
            }
        }
    }
}

require 'includes/header.php';
?>

<div class="container">

    <div class="section-head">
        <small>ACCOUNT SETTINGS</small>
        <h1>⚙️ Жеке ақпаратты өңдеу</h1>
        <p>Аты-жөніңді, email және құпиясөзіңді өзгерте аласың.</p>
    </div>

    <div class="card">

        <?php if ($message): ?>
            <div class="banner" style="color:green;">
                ✓ <?= e($message) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="banner" style="color:#dc5555;">
                ✗ <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">

            <label>Аты-жөнің</label>
            <input
                type="text"
                name="name"
                value="<?= e($profile['name'] ?? '') ?>"
                required
            >

            <label>Email</label>
            <input
                type="email"
                name="email"
                value="<?= e($profile['email'] ?? '') ?>"
                required
            >

            <hr>

            <h3>Құпиясөзді өзгерту</h3>

            <label>Қазіргі құпиясөз</label>
            <input
                type="password"
                name="current_password"
                required
            >

            <label>Жаңа құпиясөз</label>
            <input
                type="password"
                name="new_password"
                placeholder="Өзгерткің келсе ғана толтыр"
            >

            <button type="submit" class="btn">
                💾 Өзгерістерді сақтау
            </button>

            <a href="profile.php" class="btn">
                Артқа қайту
            </a>

        </form>

    </div>

</div>

<?php require 'includes/footer.php'; ?>