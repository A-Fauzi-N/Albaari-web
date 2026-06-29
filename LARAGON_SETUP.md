# Setup Albaari di Laragon

## Prasyarat
- Laragon terinstall
- PHP 8.3+
- Composer
- Node.js 18+

## Langkah-Langkah Setup

### 1. Extract Project ke Laragon
```bash
# Copy project ke folder www
C:\laragon\www\albaari
```

### 2. Buka Terminal di Laragon
```bash
# Klik kanan Laragon → Terminal
cd C:\laragon\www\albaari
```

### 3. Install Dependencies
```bash
composer install
npm install
```

### 4. Setup Environment File
```bash
# Copy .env.example ke .env
copy .env.example .env

# Generate app key
php artisan key:generate
```

### 5. Database Setup

**Opsi A: Gunakan SQLite (Cepat)**
```bash
# Database sudah otomatis di database/database.sqlite
php artisan migrate
```

**Opsi B: Gunakan MySQL (Recommended)**
```bash
# 1. Buka Laragon → Database → MySQL
# 2. Buat database baru: albaari

# 3. Update .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=albaari
DB_USERNAME=root
DB_PASSWORD=

# 4. Run migration
php artisan migrate
```

### 6. Build Frontend Assets
```bash
npm run build
```

### 7. Start Development Server

**Opsi A: Gunakan Laragon GUI**
- Klik tombol "Start All" di Laragon
- Akses: http://albaari.test

**Opsi B: Manual Command**
```bash
# Terminal 1: Laravel Server
php artisan serve

# Terminal 2: Vite Dev Server
npm run dev

# Terminal 3: Queue Worker (optional)
php artisan queue:listen
```

### 8. Access Admin Panel
- URL: `http://albaari.test/admin`
- Atau: `http://localhost:8000/admin`

### 9. Create Admin User (First Time)
```bash
# Buat user admin
php artisan tinker

# Di tinker shell:
>>> $user = new App\Models\User();
>>> $user->name = 'Admin';
>>> $user->email = 'admin@albaari.test';
>>> $user->password = bcrypt('password');
>>> $user->role = 'admin';
>>> $user->save();
>>> exit
```

Atau gunakan seeder jika ada:
```bash
php artisan db:seed
```

## Konfigurasi DBeaver

### 1. Buka DBeaver
- Klik `Database` → `New Database Connection`
- Pilih `MySQL`

### 2. Isi Connection Details
```
Server Host: localhost
Port: 3306
Database: albaari
Username: root
Password: (kosong atau sesuai Laragon)
```

### 3. Test Connection
- Klik "Test Connection"
- Jika berhasil, klik "Finish"

### 4. Browse Database
- Expand `albaari` database
- Lihat tables: donasi_masuk, donasi_keluar, kegiatan, jenis_donasi, users

## Troubleshooting

### Error: "Class not found"
```bash
composer dump-autoload
```

### Error: "SQLSTATE[HY000]"
- Pastikan MySQL running di Laragon
- Check .env database credentials

### Error: "npm command not found"
- Install Node.js dari nodejs.org
- Restart Laragon

### Error: "Port 8000 already in use"
```bash
# Gunakan port lain
php artisan serve --port=8001
```

### Soft Delete Queries di DBeaver

**Lihat semua donasi (termasuk deleted):**
```sql
SELECT * FROM donasi_masuk;
```

**Lihat hanya donasi aktif:**
```sql
SELECT * FROM donasi_masuk WHERE deleted_at IS NULL;
```

**Lihat hanya donasi terhapus:**
```sql
SELECT * FROM donasi_masuk WHERE deleted_at IS NOT NULL;
```

## API Testing

### Gunakan Postman atau cURL

```bash
# Get all donations
curl http://localhost:8000/api/v1/donasi

# Get activities
curl http://localhost:8000/api/v1/kegiatan

# Get statistics
curl http://localhost:8000/api/v1/statistik
```

## Development Commands

```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Database
php artisan migrate:status
php artisan migrate:rollback
php artisan migrate:refresh

# Tinker (Interactive Shell)
php artisan tinker

# Generate Model + Migration + Controller
php artisan make:model ModelName -mcr

# Run Tests
php artisan test
```

## File Penting

- `.env` - Configuration
- `database/migrations/` - Database schemas
- `app/Models/` - Eloquent models
- `app/Filament/Resources/` - Admin panel resources
- `routes/web.php` - Web routes
- `routes/api.php` - API routes
- `resources/views/` - Blade templates

## Dokumentasi Resmi

- Laravel: https://laravel.com/docs
- Filament: https://filamentphp.com/docs
- Laragon: https://laragon.org/docs

---

**Happy Coding! 🚀**
