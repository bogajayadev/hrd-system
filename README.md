# Employee Management System (HRD)

Sistem manajemen karyawan (HRD/HRMS) berbasis Laravel yang menyediakan halaman web dan REST API untuk pengelolaan data karyawan.

## Teknologi

- [Laravel](https://laravel.com) ^13 (PHP ^8.3)
- [Pest](https://pestphp.com) untuk pengujian
- [Tailwind CSS](https://tailwindcss.com) v4 + Vite untuk frontend
- [Laravel Boost](https://laravel.com/docs/ai) (agentic development)
- SQLite sebagai basis data bawaan

## Struktur Aplikasi

- `app/Http/Controllers` — Controller halaman web dan API
- `app/Http/Controllers/Api` — REST API controller
- `app/Http/Resources` — API resources
- `app/Models` — Eloquent model (Employee, Department, Division, Position, Grade, Gender, Regional, WorkLocation, User)
- `app/Repositories` — Repository pattern (EmployeeRepository)
- `app/Services` — Service layer (EmployeeService)
- `routes/web.php` — Route halaman web (CRUD karyawan)
- `routes/api.php` — REST API resource (`/api/employees`)
- `resources/views` — Blade views (employees, layouts)
- `database/migrations` — Skema basis data (baseline skema HRMS yang sudah ada)
- `tests` — Uji fitur dan unit dengan Pest

## Fitur

- Halaman manajemen karyawan (daftar, tambah, edit, hapus)
- REST API karyawan (`GET/POST/PUT/DELETE /api/employees`)
- Cek koneksi basis data (`/db-check`)
- Arsitektur Repository & Service pattern
- Uji otomatis dengan Pest

## Persyaratan

Pastikan PHP dan Composer tersedia:

```sh
php -v
composer -V
```

Jika belum terpasang, unduh dari [php.new](https://php.new) sesuai sistem operasi Anda.

## Instalasi

Clone repositori lalu jalankan setup:

```bash
composer install

# Salin file environment
cp .env.example .env

# Generate application key
php artisan key:generate

# Jalankan migrasi basis data
php artisan migrate

# Instal dependensi frontend dan build
npm install
npm run build
```

Atau gunakan skrip komposer yang disediakan:

```bash
composer run setup
```

## Menjalankan Aplikasi

Jalankan server pengembangan Laravel dan Vite secara bersamaan:

```bash
composer run dev
```

Atau secara terpisah:

```bash
php artisan serve
npm run dev
```

Buka [http://localhost:8000](http://localhost:8000).

## Basis Data

Berkas `.env.example` sudah mengonfigurasi SQLite (`DB_CONNECTION=sqlite`) sehingga aplikasi dapat dijalankan langsung tanpa basis data eksternal. Untuk basis data lain, ubah konfigurasi di `.env` lalu jalankan:

```bash
php artisan migrate
```

## Pengujian

Jalankan seluruh uji dengan Pest:

```bash
composer run test
```

Atau:

```bash
vendor/bin/pest
```

## Pengembangan dengan AI Agent

Proyek ini menggunakan [Laravel Boost](https://laravel.com/docs/ai) untuk mempercepat pengembangan berbasis agen AI:

```bash
composer require laravel/boost --dev
php artisan boost:install
```

## Lisensi

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
