<?php
// api/take_ticket.php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';

// get max tickets per day from settings
$stmt = $pdo->prepare("SELECT value FROM settings WHERE name = 'max_tickets_per_day' LIMIT 1");
$stmt->execute();
$row = $stmt->fetch();
$maxTickets = $row ? (int)$row['value'] : 100;

$today = date('Y-m-d');

// find last number for today
$stmt = $pdo->prepare("SELECT MAX(number) AS last FROM tickets WHERE `date` = :d");
$stmt->execute([':d' => $today]);
$last = (int)$stmt->fetchColumn();

if ($last >= $maxTickets) {
    echo json_encode(['ok' => false, 'error' => 'sold_out']);
    exit;
}

$next = $last + 1;

// insert new ticket
$stmt = $pdo->prepare("INSERT INTO tickets (number, `date`) VALUES (:n, :d)");
$stmt->execute([':n' => $next, ':d' => $today]);

echo json_encode([
    'ok' => true,
    'number' => $next,
    'created_at' => date('c'),
    'remaining' => max(0, $maxTickets - $next)
]);
