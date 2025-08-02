# 🎯 Aplikasi Manajemen Katalog Buku Perpustakaan - Laravel 11

## 📋 Deskripsi
Aplikasi CRUD untuk manajemen katalog buku perpustakaan yang dibangun dengan Laravel 11.

## 🗃️ Database Configuration
Sebelum menjalankan aplikasi, pastikan untuk mengkonfigurasi database MySQL:

### 1. Buat Database MySQL
```sql
CREATE DATABASE db_perpus;
```

### 2. Konfigurasi File .env
Buat file `.env` di root project dengan konfigurasi berikut:

```env
APP_NAME="Katalog Buku Perpustakaan"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_perpus
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Generate Application Key
```bash
php artisan key:generate
```

### 4. Jalankan Migration
```bash
php artisan migrate
```

## 🚀 Fitur Aplikasi

### ✅ CRUD Buku
- **Create**: Menambahkan buku baru ke katalog
- **Read**: Menampilkan semua buku dalam tabel
- **Update**: Mengedit data buku yang sudah ada
- **Delete**: Menghapus buku dari katalog

### 📊 Kolom Database
- `id` (Primary Key, Auto Increment)
- `judul` (string)
- `penulis` (string)
- `penerbit` (string)
- `tahun_terbit` (year)
- `stok` (integer)

### 🎨 UI/UX Features
- Responsive design dengan Bootstrap 5
- Font Awesome icons
- Form validation
- Success/error messages
- Confirmation dialogs untuk delete
- Modern card-based layout

## 📁 Struktur File

```
app/
├── Http/Controllers/
│   └── BukuController.php
├── Models/
│   └── Buku.php
database/
└── migrations/
    └── 2024_01_01_000000_create_buku_table.php
resources/
└── views/
    ├── layouts/
    │   └── app.blade.php
    └── buku/
        ├── index.blade.php
        ├── create.blade.php
        └── edit.blade.php
routes/
└── web.php
```

## 🔧 Routes

| Method | URL | Action | Description |
|--------|-----|--------|-------------|
| GET | `/` | redirect to buku.index | Home redirect |
| GET | `/buku` | buku.index | Daftar semua buku |
| GET | `/buku/create` | buku.create | Form tambah buku |
| POST | `/buku` | buku.store | Simpan buku baru |
| GET | `/buku/{id}/edit` | buku.edit | Form edit buku |
| PUT | `/buku/{id}` | buku.update | Update buku |
| DELETE | `/buku/{id}` | buku.destroy | Hapus buku |

## 🎯 Validasi Form

### Create & Update Validation Rules:
- `judul`: required, string, max:255
- `penulis`: required, string, max:255
- `penerbit`: required, string, max:255
- `tahun_terbit`: required, integer, min:1900, max:current_year+1
- `stok`: required, integer, min:0

## 🚀 Cara Menjalankan

1. **Setup Database**
   ```bash
   # Buat database MySQL
   CREATE DATABASE db_perpus;
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Environment Setup**
   ```bash
   # Copy .env.example ke .env
   cp .env.example .env
   
   # Edit .env dengan konfigurasi database
   # Generate app key
   php artisan key:generate
   ```

4. **Database Migration**
   ```bash
   php artisan migrate
   ```

5. **Jalankan Server**
   ```bash
   php artisan serve
   ```

6. **Akses Aplikasi**
   ```
   http://localhost:8000
   ```

## 🎨 Screenshots Fitur

### Halaman Utama (Index)
- Tabel responsif dengan daftar buku
- Tombol aksi edit dan delete
- Badge untuk status stok
- Empty state jika belum ada buku

### Form Tambah Buku
- Form yang user-friendly
- Validasi real-time
- Icon untuk setiap field
- Responsive layout

### Form Edit Buku
- Pre-filled form dengan data existing
- Validasi yang sama dengan create
- Tombol update yang jelas

## 🔒 Keamanan
- CSRF protection pada semua form
- Input validation
- SQL injection protection (Eloquent ORM)
- XSS protection (Blade templating)

## 📱 Responsive Design
- Mobile-first approach
- Bootstrap 5 grid system
- Responsive tables
- Touch-friendly buttons

## 🎯 Next Steps (Optional)
- Authentication system
- User roles (admin, staff)
- Book categories/genres
- Search functionality
- Pagination
- Export to PDF/Excel
- Book cover upload
- ISBN validation 