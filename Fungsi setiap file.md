# 📒 Catatan Pribadi — Struktur & Fungsi File AntrianV2

## 🔹 Root
- **index.php**  
  Halaman utama untuk user ambil tiket, lihat informasi antrian, dan reprint.  

- **login.php**  
  Halaman login admin (cek username & password dari DB, pakai session).  

- **admin.php**  
  Dashboard admin (panggil antrian, ulangi panggilan, reset absolut, set max tickets).  

---

## 🔹 Folder `api/`
Semua file di sini adalah **endpoint PHP (JSON)**, dipanggil lewat `fetch()` dari JavaScript.  

- **take_ticket.php** → Tambah tiket baru (insert ke tabel `tickets`) & kembalikan nomor antrian.  
- **call_next.php** → Ambil nomor berikutnya, catat log panggilan di `calls`, kirim nomor + file audio.  
- **repeat_call.php** → Ulangi panggilan terakhir (ambil dari `calls`), kirim nomor + file audio.  
- **stats.php** → Kirim status antrian (lastTaken, lastCalled, remaining, maxTickets).  
- **reset.php** → Reset absolut → kosongkan tabel `tickets` & `calls`, set counter ke `0`.  
- **set_setting.php** → Ubah pengaturan di tabel `settings` (misalnya `max_tickets_per_day`).  
- **logout.php** → Hapus session admin (logout).  

---

## 🔹 Folder `includes/`
Fungsi pendukung backend.  

- **db.php** → Koneksi database (PDO). Semua query pakai ini.  
- **auth.php** → Fungsi login/logout/session:  
  - `login_admin()` → set session admin.  
  - `logout_admin()` → clear session.  
  - `require_admin()` → redirect ke login jika belum login.  

---

## 🔹 Folder `css/`
- **style.css**  
  Styling global (navbar biru, tombol besar, dark/light mode, stat cards, tombol admin, dll).  

---

## 🔹 Folder `js/`
Script frontend untuk setiap halaman.  

- **index.js**  
  Logic user page: ambil tiket (print), reprint, tampilkan info antrian (auto-refresh), toggle dark/light theme.  

- **login.js**  
  Validasi sederhana login (opsional).  

- **admin.js**  
  Logic admin page: panggil antrian, panggil ulang, reset absolut, set max tickets, mainkan audio panggilan (mp3), update statistik real-time.  

---

## 🔹 Folder `sounds/`
Semua file audio MP3 hasil Text-to-Speech.  

- `antrian-nomor.mp3` → “Antrian nomor”  
- `belumadaantrian.mp3` → Jika belum ada tiket diambil  
- `antrianhabis.mp3` → Jika tiket habis  
- `satu.mp3` … `sembilanbelas.mp3`  
- `duapuluh.mp3` … `sembilanpuluh.mp3`  
- `seratus.mp3` … `limaratus.mp3`  
- dst (kombinasi sampai 500).  

---

## 🔹 File lain
- **database.sql**  
  Struktur tabel MySQL:  
  - `tickets` → daftar tiket user (id, nomor, waktu).  
  - `calls` → log panggilan admin (id, nomor, waktu).  
  - `admins` → user admin (username, password hash).  
  - `settings` → pengaturan (contoh: `max_tickets_per_day`).  

---

## ⚡ Tips Debug
- **User side** → cek `index.php` + `js/index.js`.  
- **Admin side** → cek `admin.php` + `js/admin.js` + `api/`.  
- **Auth/db** → cek `includes/`.  

---

## 🔄 Alur Sistem (Flow)

[ User Browser ]
|
v
index.php
|
|--- fetch ---> api/take_ticket.php --- INSERT ---> tickets
|--- fetch ---> api/stats.php -------- SELECT ---> tickets, calls, settings
|
v
[ Ticket Printed ]

[ Admin Browser ]
|
v
login.php --> cek admins (username + password_hash)
|
v
admin.php
|
|--- fetch ---> api/call_next.php ---- INSERT ---> calls
|--- fetch ---> api/repeat_call.php -- SELECT ---> calls
|--- fetch ---> api/reset.php -------- TRUNCATE -> tickets + calls
|--- fetch ---> api/set_setting.php -- UPDATE ---> settings
|--- fetch ---> api/stats.php -------- SELECT ---> tickets, calls, settings
|
v
[ Audio Announcement + Stats Updated ]