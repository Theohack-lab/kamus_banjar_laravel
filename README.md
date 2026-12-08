# Bahasa Ulun

Aplikasi web berbasis Laravel untuk tugas kuliah **[nama mata kuliah]**.


## Kebutuhan Sistem

- PHP 8.2 atau lebih baru
- Composer
- Node.js dan NPM
- MySQL (XAMPP/Laragon)

## Cara Menjalankan

1. **Clone repository**
   ```bash
   git clone https://github.com/Theohack-lab/[nama-repo].git
   cd [nama-repo]
   ```

2. **Install dependency**
   ```bash
   composer install
   npm install
   ```

3. **Siapkan file environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   (Di Windows CMD, gunakan `copy .env.example .env`)

4. **Buat database**
   - Buka phpMyAdmin, buat database baru dengan nama `bahasa_ulun`.
   - Import file `bahasa_ulun.sql` ke database tersebut.

5. **Atur koneksi database di file `.env`**


6. **Jalankan aplikasi**
   ```bash
   npm run build
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` di browser.

## Akun Login (jika ada)

| Role  | Email             | Password   |
|-------|-------------------|------------|
| Admin | [email contoh]    | [password] |

## Catatan

- File `.env` tidak disertakan demi keamanan, gunakan `.env.example` sebagai acuan.
- Database tersedia pada file `bahasa_ulun.sql`.
