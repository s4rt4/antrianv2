<?php
// api/logout.php
require_once __DIR__ . '/../includes/auth.php';
session_start();
logout_admin();
echo json_encode(['ok'=>true]);
