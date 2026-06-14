# Atelier Gallery — PHP + MySQL

Proyek galeri seni berbasis PHP dengan database MySQL.
UI/UX identik dengan versi HTML statis sebelumnya.

---

## 📁 Struktur File

```
atelier/
├── index.php               ← Halaman utama galeri
├── artwork-detail.php      ← Detail satu karya seni
├── login.php               ← Form login (POST ke diri sendiri)
├── signup.php              ← Form registrasi
├── upload.php              ← Upload karya (butuh login)
├── logout.php              ← Hapus session
│
├── api/
│   ├── booking.php         ← Endpoint JSON: booking kunjungan
│   └── delete-artwork.php  ← Hapus artwork milik user
│
├── includes/
│   ├── db.php              ← Koneksi PDO + konfigurasi DB
│   └── auth.php            ← Session, helper login/flash
│
├── uploads/                ← Folder file gambar yang diupload
│   └── .gitkeep
│
├── schema.sql              ← Script buat database & tabel
├── styles.css              ← CSS (tidak berubah dari versi HTML)
└── script.js               ← JS (tidak berubah, sedikit override)
```

---

## 🚀 Cara Setup di Localhost (XAMPP)

### 1. Copy folder ke htdocs
```
C:\xampp\htdocs\atelier\
```

### 2. Buat database
Buka **phpMyAdmin** → tab **SQL** → paste isi `schema.sql` → klik **Go**

Atau via CLI:
```bash
mysql -u root -p < schema.sql
```

### 3. Sesuaikan konfigurasi DB
Edit `includes/db.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');   // user MySQL Anda
define('DB_PASS', '');       // password MySQL Anda (kosong di XAMPP default)
define('DB_NAME', 'atelier_gallery');
```

### 4. Beri izin folder uploads
```bash
chmod 755 uploads/   # Linux/Mac
```
Di Windows dengan XAMPP biasanya sudah otomatis bisa ditulis.

### 5. Akses di browser
```
http://localhost/atelier/
```

---

## 🌐 Cara Deploy ke Hosting

1. Upload semua file ke `public_html/atelier/` via FTP/cPanel File Manager
2. Di **cPanel → MySQL Databases**:
   - Buat database baru, misal: `namauser_atelier`
   - Buat user MySQL dan assign ke database
3. Import `schema.sql` via **phpMyAdmin**
4. Edit `includes/db.php` dengan kredensial hosting Anda
5. Akses via `(https://rosybrown-rhinoceros-489159.hostingersite.com/index.php)`

---

## ✅ Fitur yang Diimplementasikan

| Fitur | Teknologi |
|---|---|
| Galeri grid artwork | PHP + MySQL query |
| Detail artwork | PHP + URL parameter `?id=` |
| Registrasi akun | PHP + `password_hash()` |
| Login / Logout | PHP Session |
| Upload gambar | PHP `move_uploaded_file()` + MySQL |
| Hapus artwork | PHP + file `unlink()` |
| Booking kunjungan | PHP API endpoint + tabel `bookings` |
| Dark mode toggle | JavaScript (localStorage) |
| Flash messages | PHP Session |

---

## 🔒 Keamanan

- Password di-hash menggunakan `password_hash()` (bcrypt)
- Input di-sanitize dengan `htmlspecialchars()`
- Query menggunakan PDO Prepared Statements (anti SQL injection)
- Upload hanya menerima MIME type gambar
- Hapus artwork hanya bisa dilakukan oleh pemiliknya
