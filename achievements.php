<?php
require 'config.php';

login_required();

$userId = (int)user()['id'];

$stmt = db()->prepare("
    SELECT
        a.*,
        ua.earned_at,
        CASE WHEN ua.id IS NULL THEN 0 ELSE 1 END AS earned
    FROM achievements a
    LEFT JOIN user_achievements ua
        ON a.id = ua.achievement_id
        AND ua.user_id = ?
    ORDER BY earned DESC, a.id ASC
");
$stmt->execute([$userId]);
$achievements = $stmt->fetchAll();

$earnedCount = 0;

foreach ($achievements as $achievement) {
    if ($achievement['earned']) {
        $earnedCount++;
    }
}

require 'includes/header.php';
?>

<style>
.achievement-page {
    display: flex;
    flex-direction: column;
    gap: 22px;
}

.achievement-summary {
    padding: 25px;
    border-radius: 18px;
    background: linear-gradient(120deg, #10243d, #234c69);
    color: white;
}

.achievement-summary h1 {
    color: white;
    margin: 0 0 10px;
}

.achievement-summary p {
    color: #d7e3ee;
    margin: 0;
}

.achievement-progress {
    height: 10px;
    background: rgba(255,255,255,.2);
    border-radius: 20px;
    margin-top: 18px;
    overflow: hidden;
}

.achievement-progress div {
    height: 100%;
    background: #e8bd65;
    border-radius: 20px;
}

.achievement-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
}

.achievement-card {
    background: white;
    border: 1px solid #e5eaf0;
    border-radius: 16px;
    padding: 22px;
}

.achievement-card.locked {
    opacity: .55;
    filter: grayscale(1);
}

.achievement-icon {
    width: 55px;
    height: 55px;
    display: grid;
    place-items: center;
    border-radius: 14px;
    background: #f4ead5;
    color: #9a6d22;
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 15px;
}

.achievement-card h3 {
    margin: 0 0 8px;
    color: #172f40;
}

.achievement-card p {
    color: #8294a3;
    font-size: 14px;
}

.achievement-status {
    color: #269b75;
    font-size: 13px;
    font-weight: bold;
}

@media(max-width:850px) {
    .achievement-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width:550px) {
    .achievement-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="achievement-page">

    <section class="achievement-summary">
        <h1>Жетістіктер</h1>

        <p>
            Сен <?= $earnedCount ?> / <?= count($achievements) ?>
            жетістік жинадың.
        </p>

        <div class="achievement-progress">
            <div style="width:<?= count($achievements) > 0
                ? round($earnedCount / count($achievements) * 100)
                : 0 ?>%">
            </div>
        </div>
    </section>

    <section class="achievement-grid">

        <?php foreach ($achievements as $achievement): ?>

            <article class="achievement-card <?= $achievement['earned'] ? '' : 'locked' ?>">

                <div class="achievement-icon">
                    <?= e($achievement['icon'] ?: 'R') ?>
                </div>

                <h3><?= e($achievement['title']) ?></h3>

                <p><?= e($achievement['description']) ?></p>

                <?php if ($achievement['earned']): ?>

                    <div class="achievement-status">
                        АЛЫНДЫ
                    </div>

                    <small>
                        <?= date('d.m.Y', strtotime($achievement['earned_at'])) ?>
                    </small>

                <?php else: ?>

                    <div class="achievement-status" style="color:#8294a3;">
                        ӘЛІ АЛЫНБАДЫ
                    </div>

                <?php endif; ?>

            </article>

        <?php endforeach; ?>

    </section>

    <a href="profile.php" class="btn">Жеке кабинетке қайту</a>

</div>

<?php require 'includes/footer.php'; ?>