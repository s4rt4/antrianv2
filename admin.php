<?php
// admin.php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

// pastikan admin login
require_admin();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Dashboard Admin</title>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <header class="navbar">
    <div class="nav-left"><i class="fa-solid fa-headset"></i> &nbsp;Dashboard Admin</div>
    <div class="nav-right">
      <span id="clockAdmin">--</span>
      <button id="logoutBtn" class="admin-btn"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>

    </div>
  </header>

  <main class="container">
    <section class="card">
      <h1>CONTROL PANEL</h1>
      <p id="callInfo" class="muted">Peringatan : Gunakan tombol reset hanya jika benar-benar diperlukan</p>

      <div class="row">
        <button id="callBtn" class="primary big"><i class="fa-solid fa-bullhorn"></i> PANGGIL ANTRIAN</button>

        <button id="repeatBtn" class="repeat big"><i class="fa-solid fa-volume-high"></i> PANGGIL ULANG</button>

      </div>

      <div class="row small">
        <label for="maxTickets">Batas Maksimum tiket</label>
        <input id="maxTickets" type="number" min="1" step="1" style="width:120px;">
        <button id="saveMaxBtn" class="secondary">
          <i class="fa-solid fa-save"></i> Simpan
        </button>
      </div>

      <div class="stats-row">
  <div class="stat">
    <div class="stat-title">Terakhir Dipanggil</div>
    <div id="adminLastCalled" class="stat-value">—</div>
  </div>
  <div class="stat">
    <div class="stat-title">Tiket Diambil</div>
    <div id="adminLastTaken" class="stat-value">—</div>
  </div>
  <div class="stat">
    <div class="stat-title">Sisa Tiket</div>
    <div id="adminRemaining" class="stat-value">—</div>
  </div>
</div>


      <div class="row small">
        <button id="resetBtn" class="danger"><i class="fa-solid fa-rotate-left"></i> Reset</button>

        <a href="index.php" class="secondary">
          <i class="fa-solid fa-arrow-left"></i> User Page
        </a>
      </div>
    </section>
  </main>

<script src="js/admin.js"></script>
</body>
</html>
