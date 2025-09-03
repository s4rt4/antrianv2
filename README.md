# 🏢 Queue Management System — AntrianV2
 

An advanced **web-based queue management system** for **a single counter** with voice call support, built using **PHP, MySQL, HTML, CSS, and vanilla JavaScript**.  
This version improves upon **AntrianV1** by adding **database support, authentication, and persistent daily tickets**.  
It is suitable for **thesis projects, real-world deployment, or small-to-medium organizations** (shops, clinics, public offices).  

---

## ✨ Features

### 👤 User Page (`index.php`)
- **Take a queue ticket** with one click → auto-prints a ticket with:
  - Organization name.
  - Logo (supports PNG / base64).
  - Big queue number.
  - Date & time.
- **Reprint** the last ticket from the same device.
- **Real-time queue information** from database:
  - Last number called.
  - Last number taken.
  - Remaining tickets.
- **Dark/Light mode** toggle in navbar.
- Modern **blue navbar**:
  - Left: realtime clock & date.
  - Center: theme toggle with Font Awesome icon.
  - Right: styled **Admin Area** button.

### 🔑 Login Page (`login.php`)
- Secure login with **username & hashed password** stored in MySQL.
- PHP session-based authentication.
- On success → redirects to the Admin Page.

### 🛠 Admin Page (`admin.php`)
- Blue navbar with realtime clock and logout button.
- Queue management controls:
  - **PANGGIL ANTRIAN** → call next queue number (with audio).
  - **PANGGIL ULANG** → repeat last call (same size, bordered blue).
  - **Reset Queue (absolute)** → clears all tickets & calls, resets counters to 0 instantly.
  - **Set maximum tickets per day** (1–500) stored in DB.
- Real-time statistics as **3 responsive stat cards**:
  - Last number called.
  - Last number taken.
  - Remaining tickets.
- **Audio announcements with MP3 files**:
  - No ticket yet → plays `belumadaantrian.mp3`.
  - Tickets exhausted → plays `antrianhabis.mp3`.
  - Otherwise → sequences like:
    - `antrian-nomor.mp3 + tigapuluh.mp3 + lima.mp3` → "Antrian nomor tiga puluh lima".
  - Supports **up to 500 tickets per day**.

---

## 📂 Project Structure

ntrianv2/
│
├── index.php # User page
├── login.php # Admin login
├── admin.php # Admin dashboard
│
├── api/ # Backend API endpoints
│ ├── take_ticket.php
│ ├── call_next.php
│ ├── repeat_call.php
│ ├── stats.php
│ ├── reset.php
│ ├── set_setting.php
│ └── logout.php
│
├── includes/
│ ├── db.php # Database connection (PDO)
│ └── auth.php # Authentication helpers
│
├── css/
│ └── style.css # Styling (navbar, cards, buttons, dark/light mode)
│
├── js/
│ ├── index.js # User page logic
│ ├── login.js # Login logic
│ └── admin.js # Admin controls & audio
│
├── sounds/ # Audio files (MP3 announcements)
│ ├── antrian-nomor.mp3
│ ├── belumadaantrian.mp3
│ ├── antrianhabis.mp3
│ ├── satu.mp3, dua.mp3, ... sembilanbelas.mp3
│ ├── duapuluh.mp3, tigapuluh.mp3 ... sembilanpuluh.mp3
│ ├── seratus.mp3, duaratus.mp3 ... limaratus.mp3
│ └── etc.
│
└── database.sql # MySQL schema (tickets, calls, admins, settings)


---

## ⚙️ Technologies Used
- **Frontend**:
  - [HTML5](https://developer.mozilla.org/en-US/docs/Web/HTML)  
  - [CSS3](https://developer.mozilla.org/en-US/docs/Web/CSS)  
  - [Vanilla JavaScript](https://developer.mozilla.org/en-US/docs/Web/JavaScript)  
  - [Font Awesome](https://fontawesome.com/) for icons  

- **Backend**:
  - [PHP 8+](https://www.php.net/) with PDO  
  - [MySQL/MariaDB](https://www.mysql.com/) database  

- **Audio System**:
  - Modular MP3 files generated using **Text-to-Speech (TTS)** and stored locally.  
  - Works completely offline, no API calls.  

- **Authentication**:
  - PHP Sessions.  
  - Passwords stored as **bcrypt hashes** (`password_hash`, `password_verify`).  

---

## 🔉 Text-to-Speech
All `.mp3` files inside `sounds/` were generated using a TTS engine and downloaded.  

Advantages:
- No external API calls.
- Natural voice.
- Sequential playback for numbers up to 500.

---
