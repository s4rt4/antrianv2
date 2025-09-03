<?php
// login.php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = :u LIMIT 1");
    $stmt->execute([':u' => $u]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($p, $admin['password_hash'])) {
        login_admin($u);
        header("Location: admin.php"); // pakai relative path, bukan "/admin.php"
        exit;
    } else {
        $error = "Invalid credentials.";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Admin Login</title>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="center-page">
  <div class="login-card card">
    <h2><i class="fa-solid fa-user-lock"></i> Admin Login</h2>
    <?php if ($error): ?><p style="color:crimson;"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
    <form method="post">
      <label>Username</label>
      <input name="username" value="" />
      <label>Password</label>
      <input name="password" type="password" />
      <div class="row">
        <button type="submit" class="primary"><i class="fa-solid fa-right-to-bracket"></i> Login</button>
        <a href="index.php" class="secondary"><i class="fa-solid fa-arrow-left"></i> Back</a>
      </div>
    </form>
    <p class="muted small">Default admin can be created with create_admin.php</p>
  </div>
</body>
</html>
