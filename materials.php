<?php
require 'config.php';

// Материалдарды алу
$docs = db()->query("
    SELECT *
    FROM documents
    ORDER BY created_at DESC
")->fetchAll();

$totalDocs = count($docs);

require 'includes/header.php';
?>

<style>
.library-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 30px;
}

.library-header h1 {
    font-size: 32px;
    color: #172f40;
    margin: 10px 0;
}

.library-header p {
    color: #8294a3;
}

.library-count {
    background: white;
    border: 1px solid #e5edf2;
    padding: 15px 22px;
    border-radius: 15px;
    color: #8294a3;
}

.library-count strong {
    display: block;
    color: #176b87;
    font-size: 27px;
}

.library-search {
    margin-bottom: 25px;
}

.library-search input {
    width: 100%;
    padding: 15px 18px;
    border: 1px solid #e5edf2;
    border-radius: 13px;
    font-size: 15px;
    outline: none;
    box-sizing: border-box;
    background: white;
}

.library-search input:focus {
    border-color: #176b87;
}

.library-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
}

.library-card {
    background: white;
    border: 1px solid #e5edf2;
    border-radius: 18px;
    padding: 23px;
    transition: .2s;
    display: flex;
    flex-direction: column;
}

.library-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(20,50,70,.08);
}

.library-icon {
    width: 55px;
    height: 55px;
    border-radius: 15px;
    display: grid;
    place-items: center;
    background: #e5f4fa;
    font-size: 27px;
    margin-bottom: 18px;
}

.library-card h3 {
    color: #172f40;
    margin: 0 0 10px;
    font-size: 18px;
}

.library-card p {
    color: #8294a3;
    line-height: 1.6;
    font-size: 14px;
    flex: 1;
}

.library-card small {
    color: #9aaab5;
    margin: 10px 0 17px;
}

.library-buttons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.library-buttons a {
    text-decoration: none;
    padding: 10px 15px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
}

.library-open {
    background: #176b87;
    color: white;
}

.library-download {
    background: #e5f4fa;
    color: #176b87;
}

.library-empty {
    background: white;
    border: 1px solid #e5edf2;
    border-radius: 20px;
    padding: 55px 25px;
    text-align: center;
}

.library-empty-icon {
    font-size: 60px;
    margin-bottom: 15px;
}

.library-empty h2 {
    color: #172f40;
    margin-bottom: 10px;
}

.library-empty p {
    color: #8294a3;
    margin-bottom: 22px;
}

@media(max-width:1000px) {
    .library-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width:600px) {
    .library-grid {
        grid-template-columns: 1fr;
    }

    .library-header h1 {
        font-size: 25px;
    }
}
</style>


<!-- PAGE HEADER -->

<section class="library-header">

    <div>
        <small style="color:#38a6b8;letter-spacing:2px;font-weight:bold;">
            LEARNING LIBRARY
        </small>

        <h1>📚 Оқу материалдары</h1>

        <p>
            Жол жүру ережелерін үйренуге арналған құжаттар мен нұсқаулықтар.
        </p>
    </div>

    <div class="library-count">
        <strong><?= $totalDocs ?></strong>
        Барлық материал
    </div>

</section>


<!-- SEARCH -->

<?php if ($docs): ?>

    <div class="library-search">
        <input
            type="text"
            id="materialSearch"
            placeholder="🔍 Материал атауы бойынша іздеу..."
        >
    </div>

<?php endif; ?>


<!-- MATERIALS -->

<?php if ($docs): ?>

    <section class="library-grid" id="libraryGrid">

        <?php foreach ($docs as $d): ?>

            <article
                class="library-card"
                data-title="<?= e(mb_strtolower($d['title'], 'UTF-8')) ?>"
                data-description="<?= e(mb_strtolower($d['description'] ?? '', 'UTF-8')) ?>"
            >

                <div class="library-icon">
                    📄
                </div>

                <h3><?= e($d['title']) ?></h3>

                <p>
                    <?= e($d['description'] ?: 'Оқу материалы') ?>
                </p>

                <small>
                    📅 <?= date('d.m.Y', strtotime($d['created_at'])) ?>
                </small>

                <div class="library-buttons">

                    <a
                        href="<?= e($d['file_path']) ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="library-open"
                    >
                        Құжатты ашу ↗
                    </a>

                    <a
                        href="<?= e($d['file_path']) ?>"
                        download
                        class="library-download"
                    >
                        ↓ Жүктеу
                    </a>

                </div>

            </article>

        <?php endforeach; ?>

    </section>

    <div id="noSearchResults" class="panel" style="display:none;margin-top:20px;">
        Іздеу бойынша материал табылмады.
    </div>

<?php else: ?>

    <section class="library-empty">

        <div class="library-empty-icon">📚</div>

        <h2>Әзірге материалдар жоқ</h2>

        <p>
            Бұл бөлімге жол жүру ережелеріне арналған PDF құжаттар
            мен оқу нұсқаулықтары әлі жүктелмеген.
        </p>

        <?php if (user() && user()['role'] === 'admin'): ?>

            <a href="admin_documents.php" class="btn">
                ＋ Материал қосу
            </a>

        <?php else: ?>

            <span style="color:#8294a3;">
                Жаңа материалдар жақында қосылады.
            </span>

        <?php endif; ?>

    </section>

<?php endif; ?>


<!-- SEARCH SCRIPT -->

<script>
const searchInput = document.getElementById('materialSearch');

if (searchInput) {

    searchInput.addEventListener('input', function() {

        const value = this.value.toLowerCase().trim();

        const cards = document.querySelectorAll('.library-card');

        let visibleCount = 0;

        cards.forEach(card => {

            const title = card.dataset.title || '';
            const description = card.dataset.description || '';

            const matches =
                title.includes(value) ||
                description.includes(value);

            card.style.display = matches ? 'flex' : 'none';

            if (matches) {
                visibleCount++;
            }

        });

        document.getElementById('noSearchResults').style.display =
            visibleCount === 0 ? 'block' : 'none';

    });

}
</script>

<?php require 'includes/footer.php'; ?>