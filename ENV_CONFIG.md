# 🔧 Konfigurasi Environment (.env)

Buat file `.env` di root project dengan konfigurasi berikut:

## 📝 File .env

```env
APP_NAME="Katalog Buku Perpustakaan"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_perpus
DB_USERNAME=root
DB_PASSWORD=

# Cache & Session
BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

# Redis (Optional)
MEMCACHED_HOST=127.0.0.1
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# Mail Configuration (Optional)
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

# AWS (Optional)
AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

# Pusher (Optional)
PUSHER_APP_ID=
PUSHER_APP_KEY=
PUSHER_APP_SECRET=
PUSHER_HOST=
PUSHER_PORT=443
PUSHER_SCHEME=https
PUSHER_APP_CLUSTER=mt1

# Vite Configuration
VITE_APP_NAME="${APP_NAME}"
VITE_PUSHER_APP_KEY="${PUSHER_APP_KEY}"
VITE_PUSHER_HOST="${PUSHER_HOST}"
VITE_PUSHER_PORT="${PUSHER_PORT}"
VITE_PUSHER_SCHEME="${PUSHER_SCHEME}"
VITE_PUSHER_APP_CLUSTER="${PUSHER_APP_CLUSTER}"
```

## 🗃️ Database Setup

### 1. Buat Database MySQL
```sql
CREATE DATABASE db_perpus;
```

### 2. Konfigurasi Database
Pastikan konfigurasi database di `.env` sesuai dengan setup MySQL Anda:

- `DB_HOST`: Host MySQL (biasanya 127.0.0.1)
- `DB_PORT`: Port MySQL (biasanya 3306)
- `DB_DATABASE`: Nama database (db_perpus)
- `DB_USERNAME`: Username MySQL (biasanya root)
- `DB_PASSWORD`: Password MySQL (kosong jika tidak ada)

## 🔑 Generate Application Key

Setelah membuat file `.env`, jalankan perintah berikut:

```bash
php artisan key:generate
```

## ✅ Verifikasi Konfigurasi

Untuk memverifikasi konfigurasi database, jalankan:

```bash
php artisan config:cache
php artisan migrate:status
```

## 🚨 Troubleshooting

### Error: "No application encryption key has been specified"
```bash
php artisan key:generate
```

### Error: "SQLSTATE[HY000] [1045] Access denied"
- Periksa username dan password MySQL di `.env`
- Pastikan user MySQL memiliki akses ke database

### Error: "SQLSTATE[HY000] [2002] Connection refused"
- Pastikan MySQL server berjalan
- Periksa host dan port di `.env`

### Error: "SQLSTATE[HY000] [1049] Unknown database"
- Buat database terlebih dahulu: `CREATE DATABASE db_perpus;` 