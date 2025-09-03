<?php
// create_admin.php
require_once __DIR__ . '/includes/db.php';

$username = 'admin';   // change as needed
$password = '1234';    // change as needed

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO admins (username, password_hash) VALUES (:u, :h)");
try {
    $stmt->execute([':u' => $username, ':h' => $hash]);
    echo "Admin created. Username: $username\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
