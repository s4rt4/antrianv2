<?php
header("Content-Type: application/json");
require_once __DIR__ . '/../includes/db.php';

// lastTaken = tiket terbesar (atau 0)
$stmt = $pdo->query("SELECT MAX(number) FROM tickets");
$lastTaken = (int)($stmt->fetchColumn() ?? 0);

// lastCalled = panggilan terakhir (atau 0)
$stmt = $pdo->query("SELECT MAX(called_number) FROM calls");
$lastCalled = (int)($stmt->fetchColumn() ?? 0);

// max tickets
$stmt = $pdo->prepare("SELECT value FROM settings WHERE name='max_tickets_per_day' LIMIT 1");
$stmt->execute();
$maxTickets = (int)($stmt->fetchColumn() ?? 100);

// remaining
$remaining = max(0, $maxTickets - $lastTaken);

echo json_encode([
    "ok" => true,
    "lastCalled" => $lastCalled,
    "lastTaken" => $lastTaken,
    "remaining" => $remaining,
    "maxTickets" => $maxTickets
]);
