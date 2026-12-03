<?php
require_once 'config.php';

// Тек админ кіре алады
if (!user() || user()['role'] !== 'admin') {
    http_response_code(403);
    exit('Бұл бөлім тек әкімшіге арналған.');
}

try {
    $sql = "
        SELECT
            r.id,
            u.name,
            u.email,
            r.category_name,
            r.score,
            r.total,
            r.percentage,
            r.created_at
        FROM test_results r
        LEFT JOIN users u ON r.user_id = u.id
        ORDER BY r.created_at DESC
    ";

    $stmt = db()->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // CSV жүктеу тақырыптары
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="RoadRulesKZ_results.csv"');
    header('Cache-Control: no-cache, no-store, must-revalidate');

    // Қазақша әріптер үшін BOM
    echo "\xEF\xBB\xBF";

    $output = fopen('php://output', 'w');

    // Баған атаулары
    fputcsv($output, [
        'ID',
        'Пайдаланушы',
        'Email',
        'Тест атауы',
        'Дұрыс жауап',
        'Барлық сұрақ',
        'Нәтиже (%)',
        'Тапсырған күні'
    ], ';', '"', '');

    // Деректер
    foreach ($rows as $row) {
        fputcsv($output, [
            $row['id'],
            $row['name'],
            $row['email'],
            $row['category_name'],
            $row['score'],
            $row['total'],
            $row['percentage'],
            $row['created_at']
        ], ';', '"', '');
    }

    fclose($output);
    exit;

} catch (Throwable $e) {
    error_log('CSV Export Error: ' . $e->getMessage());
    http_response_code(500);
    exit('Экспорт қатесі: ' . htmlspecialchars($e->getMessage()));
}