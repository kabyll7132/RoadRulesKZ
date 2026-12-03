<?php
require 'config.php';

if (!user()) {
    header('Location: login.php');
    exit;
}

$sql = "
    SELECT
        u.id,
        u.name,
        COUNT(r.id) AS tests_count,
        ROUND(AVG(r.percentage), 2) AS average_score,
        MAX(r.percentage) AS best_score
    FROM users u
    INNER JOIN test_results r ON u.id = r.user_id
    WHERE u.role = 'client'
    GROUP BY u.id, u.name
    ORDER BY average_score DESC, best_score DESC, tests_count DESC
    LIMIT 50
";

$users = db()->query($sql)->fetchAll();

require 'includes/header.php';
?>

<div class="heading">
    <small>TOP DRIVERS</small>
    <h1>🏆 Пайдаланушылар рейтингі</h1>
    <p>Ең үздік нәтижелер көрсеткен пайдаланушылар.</p>
</div>

<div class="panel">

    <?php if (!$users): ?>

        <p>Әзірге рейтингте пайдаланушылар жоқ.</p>

    <?php else: ?>

        <table style="width:100%; border-collapse:collapse;">

            <thead>
                <tr>
                    <th>Орын</th>
                    <th>Пайдаланушы</th>
                    <th>Тест саны</th>
                    <th>Орташа балл</th>
                    <th>Үздік нәтиже</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($users as $i => $u): ?>

                    <tr style="border-top:1px solid #eee;">

                        <td style="padding:15px;">
                            <?php
                            if ($i === 0) echo '🥇';
                            elseif ($i === 1) echo '🥈';
                            elseif ($i === 2) echo '🥉';
                            else echo ($i + 1) . '-орын';
                            ?>
                        </td>

                        <td style="padding:15px;">
                            <?= e($u['name']) ?>
                        </td>

                        <td style="padding:15px;">
                            <?= (int)$u['tests_count'] ?>
                        </td>

                        <td style="padding:15px;">
                            <?= number_format((float)$u['average_score'], 1) ?>%
                        </td>

                        <td style="padding:15px;">
                            <?= number_format((float)$u['best_score'], 1) ?>%
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php endif; ?>

</div>

<?php require 'includes/footer.php'; ?>