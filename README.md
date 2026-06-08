# 🩸 AnemiaPredict — Sistem Prediksi Anemia KNN
**Skripsi: Prediksi Risiko Penyakit Anemia Menggunakan Algoritma KNN Berbasis Web**

---

## 📦 Struktur Folder

```
anemia_system/
├── python/
│   ├── predict_api.py        ← Flask API (Python)
│   ├── knn_model.pkl         ← Model KNN terlatih
│   └── requirements.txt      ← Dependensi Python
├── php/
│   ├── index.php             ← Redirect utama
│   ├── login.php             ← Halaman login
│   ├── register.php          ← Halaman registrasi
│   ├── dashboard.php         ← Dashboard utama
│   ├── prediksi.php          ← Form prediksi
│   ├── api_predict.php       ← Proxy PHP → Python
│   ├── riwayat.php           ← Riwayat prediksi
│   ├── profile.php           ← Profil pengguna
│   ├── logout.php            ← Logout
│   ├── config.php            ← Konfigurasi DB & helper
│   └── includes/
│       └── sidebar.php       ← Layout sidebar/navbar
└── database.sql              ← Schema database MySQL
```

---

## ⚙️ Persyaratan Sistem

- **PHP** 8.0+ dengan ekstensi: `curl`, `mysqli`
- **MySQL** 5.7+ atau MariaDB 10+
- **Python** 3.9+ 
- **Web Server**: Apache/Nginx (XAMPP/WAMP/Laragon)

---

## 🚀 Cara Instalasi

### 1. Setup Database MySQL
```sql
-- Import file database.sql ke MySQL:
mysql -u root -p < database.sql
-- Atau import via phpMyAdmin
```

### 2. Konfigurasi PHP
Edit file `php/config.php`:
```php
define('DB_HOST', 'localhost');     // Host MySQL
define('DB_USER', 'root');          // Username MySQL
define('DB_PASS', '');              // Password MySQL
define('DB_NAME', 'anemia_db');     // Nama database
define('PYTHON_API_URL', 'http://localhost:5000'); // URL Python API
```

### 3. Letakkan di Web Server
Salin folder `php/` ke direktori web:
- XAMPP: `C:/xampp/htdocs/anemia/`
- WAMP: `C:/wamp64/www/anemia/`
- Laragon: `C:/laragon/www/anemia/`

### 4. Install Python Dependencies
```bash
cd python/
pip install -r requirements.txt
```

### 5. Jalankan Python API
```bash
cd python/
python predict_api.py
```
API akan berjalan di: `http://localhost:5000`

### 6. Akses Aplikasi Web
Buka browser: `http://localhost/anemia/`

---

## 🔐 Akun Default
| Username | Password  | Role  |
|----------|-----------|-------|
| admin    | admin123  | Admin |
| budi     | password123 | User |
| siti     | password123 | User |

---

## 🧠 Informasi Model KNN

| Parameter | Nilai |
|-----------|-------|
| Algoritma | K-Nearest Neighbors (KNN) |
| Nilai K   | 5 |
| Akurasi   | 96.14% |
| Dataset   | 1.421 data pasien |
| Fitur     | Gender, Hemoglobin, MCH, MCHC, MCV |
| Output    | Normal (0) / Anemia (1) |
| Scaler    | StandardScaler |

### Fitur Input:
- **Gender**: 0=Perempuan, 1=Laki-laki
- **Hemoglobin**: Kadar hemoglobin darah (g/dL)
- **MCH**: Mean Corpuscular Hemoglobin (pg)
- **MCHC**: Mean Corpuscular Hemoglobin Concentration (g/dL)
- **MCV**: Mean Corpuscular Volume (fL)

---

## 🌐 API Endpoints

| Method | Endpoint    | Deskripsi              |
|--------|-------------|------------------------|
| GET    | /health     | Cek status API         |
| GET    | /model-info | Info model KNN         |
| POST   | /predict    | Prediksi anemia        |

### Contoh Request Prediksi:
```json
POST http://localhost:5000/predict
Content-Type: application/json

{
  "gender": 0,
  "hemoglobin": 10.5,
  "mch": 24.0,
  "mchc": 30.5,
  "mcv": 75.0
}
```

---

## 📄 Halaman Aplikasi

1. **Login** — Masuk dengan username/email dan password
2. **Register** — Daftar akun baru (nama, username, email, password, umur)
3. **Dashboard** — Statistik, grafik, dan ringkasan prediksi
4. **Prediksi** — Input data darah → hasil prediksi real-time
5. **Riwayat** — Daftar semua prediksi dengan filter dan detail
6. **Profil** — Edit data diri dan ganti password

---

## ❓ Troubleshooting

**Python API tidak bisa diakses?**
- Pastikan Flask berjalan: `python predict_api.py`
- Cek port 5000 tidak diblokir firewall
- Pastikan `knn_model.pkl` ada di folder `python/`

**Error database?**
- Pastikan MySQL berjalan
- Cek konfigurasi di `config.php`
- Import ulang `database.sql`

**Prediksi gagal?**
- Periksa log Python di terminal
- Pastikan semua nilai input sesuai range
- Cek ekstensi `curl` PHP aktif
