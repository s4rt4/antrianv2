<?php
// index.php
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>WEB BASED ANTRIAN ONLINE</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <header class="navbar">
    <div class="nav-left"><span id="clock">--</span></div>
    <div class="nav-center">
      <button id="themeBtn" class="nav-btn"><i class="fa-solid fa-circle-half-stroke"></i> Pilih Tema</button>
    </div>
    <div class="nav-right">
      <a href="login.php" class="admin-btn" target="_blank"><i class="fa-solid fa-user-shield"></i> Admin Area</a>
    </div>
  </header>

  <main class="container">
    <section class="card">
      <h2>Ambil Tiket</h2>
      <p id="info">Tekan tombol untuk cetak antrian</p>
      <button id="takeBtn" class="primary big"><i class="fa-solid fa-ticket"></i><strong>&nbsp;CETAK TIKET</strong> </button>
      <p id="myTicket" class="highlight">Anda Belum Mempunyai tiket</p>

      <div class="row">
        <button id="reprintBtn" class="secondary"><i class="fa-solid fa-print"></i> Print Ulang</button>
        <button id="showCallBtn" class="secondary"><i class="fa-solid fa-bullhorn"></i> Sedang Dipanggil</button>
      </div>
    </section>

    <section class="card small-stats">
      <h2><i class="fa-solid fa-circle-info"></i> INFORMASI ANTRIAN</h2>
      <div class="stats-row">
  <div class="stat">
    <div class="stat-title">Terakhir Dipanggil</div>
    <div id="lastCalled" class="stat-value">—</div>
  </div>
  <div class="stat">
    <div class="stat-title">Tiket Diambil</div>
    <div id="lastTaken" class="stat-value">—</div>
  </div>
  <div class="stat">
    <div class="stat-title">Sisa Tiket</div>
    <div id="remaining" class="stat-value">—</div>
  </div>
</div>

    </section>
  </main>

  <footer class="footer"><small>Manajemen Antrian Satu loket</small></footer>

  <script src="js/index.js"></script>
</body>
</html>
