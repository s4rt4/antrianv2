<?php
header("Content-Type: application/json");
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

if (!is_logged_in()) {
    echo json_encode(['ok' => false, 'error' => 'unauthorized']);
    exit;
}

try {
    // Hapus SEMUA tickets dan calls (reset absolut)
    $pdo->exec("TRUNCATE TABLE tickets");
    $pdo->exec("TRUNCATE TABLE calls");

    // Set last_called ke 0 di settings (jaga konsistensi)
    $pdo->prepare("
        INSERT INTO settings (name, value) VALUES ('last_called', '0')
        ON DUPLICATE KEY UPDATE value='0'
    ")->execute();

    echo json_encode(['ok' => true]);
} catch (Exception $e) {
    echo json_encode(['ok' => false, 'error' => 'db_error', 'msg' => $e->getMessage()]);
}
