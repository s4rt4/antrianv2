<?php
// api/set_setting.php
header("Content-Type: application/json");
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

if (!is_logged_in()) {
    echo json_encode(["ok"=>false,"error"=>"unauthorized"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$name = $data['name'] ?? '';
$value = $data['value'] ?? '';

if ($name === 'max_tickets_per_day') {
    $num = (int)$value;
    if ($num < 1 || $num > 500) {
        echo json_encode(["ok"=>false,"error"=>"out_of_range"]);
        exit;
    }

    // update or insert if not exists
    $stmt = $pdo->prepare("
        INSERT INTO settings (name,value) VALUES (:n,:v)
        ON DUPLICATE KEY UPDATE value=:v
    ");
    $stmt->execute([":n"=>$name, ":v"=>$num]);

    echo json_encode(["ok"=>true,"value"=>$num]);
    exit;
}

echo json_encode(["ok"=>false,"error"=>"invalid_setting"]);
