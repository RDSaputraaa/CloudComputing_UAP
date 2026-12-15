# KosFinder — Pencarian & Manajemen Kos (UAP Cloud Computing)

Aplikasi web **Pencarian dan Manajemen Kos** berbasis **Laravel 12 + MySQL 8 + Nginx** yang dikemas menggunakan **Docker & Docker Compose**.

## Fitur Utama
- **Pencarian & Filter Kos:** Filter berdasarkan kata kunci, lokasi, tipe kos (`Putra`, `Putri`, `Campur`), rentang harga (`min`/`max`), serta pengurutan harga.
- **Detail Kos & Kontak WhatsApp:** Menampilkan informasi lengkap kamar, fasilitas, alamat, dan tombol langsung ke WhatsApp pemilik.
- **Autentikasi Pemilik Kos:** Register, Login, dan Logout.
- **Manajemen Kos (CRUD + Upload Foto):** Pemilik kos dapat menambah, mengedit, dan menghapus listing kos beserta upload foto.

## Arsitektur Container (`compose.yaml`)
| Service | Image | Port | Fungsi |
| :--- | :--- | :--- | :--- |
| `app` | Custom `Dockerfile` (`php:8.3-fpm` + Composer) | `9000` (internal) | Menjalankan aplikasi Laravel |
| `web` | `nginx:alpine` | `8080:80` | Web server, meneruskan request PHP ke `app` |
| `db` | `mysql:8.0` | `3306` (internal) | Database MySQL dengan named volume `mysql_data` |
| `phpmyadmin` | `phpmyadmin:latest` | `8081:80` | Antarmuka web untuk melihat isi database |

## Cara Menjalankan dengan Docker

1. **Clone repository & masuk ke folder project:**
   ```bash
   git clone <url-repo-anda>
   cd CloudComputing_UAP
   ```

2. **Siapkan file `.env` untuk Docker (MySQL):**
   ```bash
   cp .env.example .env
   ```
   Pastikan konfigurasi database di `.env` mengarah ke service `db`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=db
   DB_PORT=3306
   DB_DATABASE=kosfinder
   DB_USERNAME=kosfinder
   DB_PASSWORD=secret
   ```

3. **Build image dan jalankan seluruh container:**
   ```bash
   docker compose up -d --build
   ```

4. **Generate application key, migrasi database + seeder, dan buat storage link:**
   ```bash
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan migrate --seed
   docker compose exec app php artisan storage:link
   ```

5. **Akses Aplikasi:**
   - **Web Aplikasi:** http://localhost:8080
   - **phpMyAdmin:** http://localhost:8081 (User: `kosfinder`, Password: `secret`)

## Akun Demo Pemilik Kos
- **Email:** `pemilik@kos.test`
- **Password:** `password`
