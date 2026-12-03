<?php
require 'config.php';

admin_required();
check_csrf();

$message = '';
$error = '';

// Жаңа материал қосу
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_document'])) {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title === '') {
        $error = 'Материал атауын енгіз!';
    } elseif (!isset($_FILES['pdf']) || $_FILES['pdf']['error'] !== UPLOAD_ERR_OK) {
        $error = 'PDF файлын таңда!';
    } else {

        $file = $_FILES['pdf'];

        if ($file['size'] > 10 * 1024 * 1024) {
            $error = 'Файл көлемі 10 МБ-тан аспауы керек!';
        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if ($mime !== 'application/pdf') {
                $error = 'Тек PDF форматындағы файл қабылданады!';
            } else {

                if (!is_dir(UPLOAD_DIR)) {
                    mkdir(UPLOAD_DIR, 0755, true);
                }

                $filename = bin2hex(random_bytes(16)) . '.pdf';
                $destination = UPLOAD_DIR . $filename;

                if (move_uploaded_file($file['tmp_name'], $destination)) {

                    $filePath = 'uploads/documents/' . $filename;

                    $stmt = db()->prepare("
                        INSERT INTO documents
                        (title, description, file_path)
                        VALUES (?, ?, ?)
                    ");

                    $stmt->execute([
                        $title,
                        $description,
                        $filePath
                    ]);

                    header('Location: admin_documents.php?added=1');
                    exit;

                } else {
                    $error = 'Файлды жүктеу мүмкін болмады!';
                }
            }
        }
    }
}


// Материалды өңдеу
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_document'])) {

    $id = (int)($_POST['document_id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title === '') {
        $error = 'Материал атауын енгіз!';
    } else {

        $stmt = db()->prepare("
            UPDATE documents
            SET title = ?, description = ?
            WHERE id = ?
        ");

        $stmt->execute([$title, $description, $id]);

        header('Location: admin_documents.php?updated=1');
        exit;
    }
}


// Материалды өшіру
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_document'])) {

    $id = (int)($_POST['document_id'] ?? 0);

    $stmt = db()->prepare("
        SELECT file_path FROM documents WHERE id = ?
    ");

    $stmt->execute([$id]);
    $document = $stmt->fetch();

    if ($document) {

        $filePath = UPLOAD_DIR . basename($document['file_path']);

        if (is_file($filePath)) {
            unlink($filePath);
        }

        $stmt = db()->prepare("DELETE FROM documents WHERE id = ?");
        $stmt->execute([$id]);
    }

    header('Location: admin_documents.php?deleted=1');
    exit;
}


// Хабарламалар
if (isset($_GET['added'])) {
    $message = 'Материал сәтті қосылды!';
}

if (isset($_GET['updated'])) {
    $message = 'Материал жаңартылды!';
}

if (isset($_GET['deleted'])) {
    $message = 'Материал өшірілді!';
}


// Материалдарды алу
$documents = db()->query("
    SELECT *
    FROM documents
    ORDER BY created_at DESC
")->fetchAll();


// Өңделетін материал
$editDocument = null;

if (isset($_GET['edit'])) {

    $stmt = db()->prepare("
        SELECT * FROM documents WHERE id = ?
    ");

    $stmt->execute([(int)$_GET['edit']]);
    $editDocument = $stmt->fetch();
}

require 'includes/header.php';
?>

<style>
.document-page {
    display: grid;
    grid-template-columns: 1fr 1.3fr;
    gap: 22px;
}

.document-box {
    background: white;
    padding: 25px;
    border-radius: 18px;
    border: 1px solid #e5edf2;
    box-shadow: 0 5px 20px rgba(20,50,70,.04);
}

.document-box h2 {
    color: #172f40;
    margin-top: 0;
}

.document-box label {
    display: block;
    margin: 16px 0 7px;
    color: #30495a;
    font-weight: 600;
}

.document-box input,
.document-box textarea {
    width: 100%;
    box-sizing: border-box;
    padding: 13px;
    border: 1px solid #e5edf2;
    border-radius: 10px;
    font: inherit;
}

.document-box textarea {
    min-height: 100px;
    resize: vertical;
}

.document-item {
    padding: 18px 0;
    border-bottom: 1px solid #e5edf2;
}

.document-item:last-child {
    border-bottom: none;
}

.document-item h3 {
    color: #172f40;
    margin: 0 0 8px;
}

.document-item p {
    color: #8294a3;
    font-size: 14px;
}

.document-actions {
    display: flex;
    gap: 9px;
    flex-wrap: wrap;
    margin-top: 13px;
}

.document-actions a,
.document-actions button {
    border: none;
    padding: 9px 13px;
    border-radius: 8px;
    text-decoration: none;
    cursor: pointer;
    font-size: 13px;
}

.doc-open,
.doc-edit {
    background: #e5f4fa;
    color: #176b87;
}

.doc-delete {
    background: #fff0ed;
    color: #d15c4e;
}

.doc-message {
    padding: 14px;
    background: #e5f7ef;
    color: #23865e;
    border-radius: 10px;
    margin-bottom: 20px;
}

.doc-error {
    padding: 14px;
    background: #fff0ed;
    color: #d15c4e;
    border-radius: 10px;
    margin-bottom: 20px;
}

.doc-empty {
    color: #8294a3;
    padding: 20px 0;
}

@media(max-width:850px) {
    .document-page {
        grid-template-columns: 1fr;
    }
}
</style>


<div class="heading">
    <small>ADMINISTRATION</small>
    <h1>📚 Материалдарды басқару</h1>
    <p>Оқу құжаттарын қосу, өңдеу және жою.</p>
</div>


<?php if ($message): ?>
    <div class="doc-message">
        ✓ <?= e($message) ?>
    </div>
<?php endif; ?>


<?php if ($error): ?>
    <div class="doc-error">
        <?= e($error) ?>
    </div>
<?php endif; ?>


<div class="document-page">

    <!-- МАТЕРИАЛ ҚОСУ -->

    <section class="document-box">

        <?php if ($editDocument): ?>

            <h2>✏️ Материалды өңдеу</h2>

            <form method="POST">

                <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">

                <input
                    type="hidden"
                    name="document_id"
                    value="<?= (int)$editDocument['id'] ?>"
                >

                <label>Материал атауы</label>

                <input
                    type="text"
                    name="title"
                    value="<?= e($editDocument['title']) ?>"
                    required
                >

                <label>Сипаттамасы</label>

                <textarea name="description"><?= e($editDocument['description']) ?></textarea>

                <button class="btn" type="submit" name="edit_document">
                    Өзгерістерді сақтау
                </button>

                <a href="admin_documents.php" class="btn ghost">
                    Болдырмау
                </a>

            </form>

        <?php else: ?>

            <h2>＋ Жаңа материал қосу</h2>

            <form method="POST" enctype="multipart/form-data">

                <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">

                <label>Материал атауы</label>

                <input
                    type="text"
                    name="title"
                    placeholder="Мысалы: Жол белгілері"
                    required
                >

                <label>Қысқаша сипаттамасы</label>

                <textarea
                    name="description"
                    placeholder="Материал туралы ақпарат..."
                ></textarea>

                <label>PDF файлын таңда</label>

                <input
                    type="file"
                    name="pdf"
                    accept=".pdf,application/pdf"
                    required
                >

                <p style="color:#8294a3;font-size:13px;">
                    PDF форматы, ең көбі 10 МБ.
                </p>

                <button class="btn" type="submit" name="add_document">
                    ＋ Материалды жүктеу
                </button>

            </form>

        <?php endif; ?>

    </section>


    <!-- ЖҮКТЕЛГЕН МАТЕРИАЛДАР -->

    <section class="document-box">

        <h2>📁 Жүктелген материалдар</h2>

        <p style="color:#8294a3;">
            Барлығы: <?= count($documents) ?> материал
        </p>

        <?php if ($documents): ?>

            <?php foreach ($documents as $doc): ?>

                <div class="document-item">

                    <h3>📄 <?= e($doc['title']) ?></h3>

                    <p>
                        <?= e($doc['description']) ?>
                    </p>

                    <small style="color:#8294a3;">
                        <?= date('d.m.Y', strtotime($doc['created_at'])) ?>
                    </small>

                    <div class="document-actions">

                        <a
                            href="<?= e($doc['file_path']) ?>"
                            target="_blank"
                            class="doc-open"
                        >
                            PDF ашу
                        </a>

                        <a
                            href="admin_documents.php?edit=<?= (int)$doc['id'] ?>"
                            class="doc-edit"
                        >
                            ✏️ Өңдеу
                        </a>

                        <form
                            method="POST"
                            onsubmit="return confirm('Бұл материалды өшіресің бе?')"
                        >

                            <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">

                            <input
                                type="hidden"
                                name="document_id"
                                value="<?= (int)$doc['id'] ?>"
                            >

                            <button
                                type="submit"
                                name="delete_document"
                                class="doc-delete"
                            >
                                🗑 Өшіру
                            </button>

                        </form>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p class="doc-empty">
                Әзірге материал жүктелмеген.
            </p>

        <?php endif; ?>

    </section>

</div>

<?php require 'includes/footer.php'; ?>