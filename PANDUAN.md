# Panduan Sistem Pendaftaran Ekstrakurikuler

## 📋 Deskripsi
Sistem pendaftaran ekstrakurikuler berbasis web dengan Laravel yang memungkinkan siswa mendaftar ekstrakurikuler dan guru memverifikasi pendaftaran.

## 🚀 Cara Instalasi

### 1. Persiapan Database
Pastikan MySQL sudah berjalan di XAMPP, lalu buat database baru:
```sql
CREATE DATABASE ekstrakurikuler;
```

### 2. Konfigurasi Environment
Edit file `.env` dan sesuaikan konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ekstrakurikuler
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Jalankan Migration & Seeder
Buka terminal/command prompt di folder project, lalu jalankan:
```bash
php artisan migrate:fresh --seed
```

Perintah ini akan:
- Membuat tabel-tabel yang diperlukan
- Mengisi data awal untuk testing

### 4. Jalankan Aplikasi
```bash
php artisan serve
```

Aplikasi akan berjalan di: `http://localhost:8000`

## 👥 Data Login Testing

### Login Guru
- **Email:** guru@sekolah.com
- **Password:** password123

atau

- **Email:** guru2@sekolah.com
- **Password:** password123

### Login Siswa
Contoh akun siswa yang sudah dibuat:

1. **Ahmad Rizki**
   - Email: ahmad@siswa.com
   - NIS: 2024001
   - Kelas: X-A
   - Password: password123

2. **Dewi Lestari**
   - Email: dewi@siswa.com
   - NIS: 2024002
   - Kelas: XI-B
   - Password: password123

3. **Andi Pratama**
   - Email: andi@siswa.com
   - NIS: 2024003
   - Kelas: XII-C
   - Password: password123

4. **Rina Wati**
   - Email: rina@siswa.com
   - NIS: 2024004
   - Kelas: X-B
   - Password: password123

5. **Budi Setiawan**
   - Email: budi@siswa.com
   - NIS: 2024005
   - Kelas: XI-A
   - Password: password123

## 📱 Fitur Aplikasi

### Untuk Siswa:
✅ Login menggunakan Email atau NIS
✅ Mendaftar ekstrakurikuler
✅ Melihat riwayat pendaftaran
✅ Melihat status verifikasi (Pending/Terverifikasi/Ditolak)
✅ Melihat catatan dari guru jika ditolak

### Untuk Guru:
✅ Login menggunakan Email
✅ Melihat semua pendaftaran siswa
✅ Filter pendaftaran berdasarkan status (Pending/Terverifikasi/Ditolak)
✅ Verifikasi pendaftaran siswa
✅ Menolak pendaftaran dengan catatan
✅ Menghapus data pendaftaran

## 🎯 Ekstrakurikuler yang Tersedia

1. Pramuka
2. PMR (Palang Merah Remaja)
3. Paskibra
4. Basket
5. Futsal
6. Voli
7. Badminton
8. Taekwondo
9. Karate
10. Teater
11. Musik
12. Tari
13. Paduan Suara
14. Fotografi
15. Jurnalistik
16. Robotika
17. English Club
18. Science Club

## 🔐 Keamanan

- Password di-hash menggunakan bcrypt
- CSRF protection pada semua form
- Middleware untuk proteksi route berdasarkan role
- Session management untuk autentikasi

## 📊 Struktur Database

### Tabel `users`
- id
- name
- email (unique)
- password
- role (guru/siswa)
- kelas (untuk siswa)
- nis (untuk siswa, unique)
- timestamps

### Tabel `pendaftar_ekstras`
- id
- user_id (foreign key ke users)
- nama
- kelas
- ekstrakurikuler
- alasan
- status (pending/terverifikasi/ditolak)
- catatan_guru
- timestamps

## 🛠️ Troubleshooting

### Error: SQLSTATE[HY000] [1049] Unknown database
**Solusi:** Pastikan sudah membuat database `ekstrakurikuler` di MySQL

### Error: Class "App\Models\User" not found
**Solusi:** Jalankan `composer install` untuk menginstall dependencies

### Error: No application encryption key has been specified
**Solusi:** Jalankan `php artisan key:generate`

### Halaman tidak muncul dengan benar (tanpa styling)
**Solusi:** Pastikan koneksi internet aktif (untuk Tailwind CSS dari CDN)

## 📝 Catatan Penting

- Semua password default adalah: `password123`
- Siswa bisa login menggunakan Email ATAU NIS
- Guru hanya bisa login menggunakan Email
- Setelah login, user akan otomatis diarahkan ke dashboard sesuai role

## 🔄 Reset Database

Jika ingin mereset database dan data:
```bash
php artisan migrate:fresh --seed
```

**Peringatan:** Perintah ini akan menghapus semua data yang ada!

## 📞 Support

Jika ada pertanyaan atau masalah, silakan hubungi administrator sistem.

---

**Dibuat dengan ❤️ menggunakan Laravel 10**
